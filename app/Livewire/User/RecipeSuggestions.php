<?php

namespace App\Livewire\User;

use App\Livewire\Concerns\SyncsAppShell;
use App\Models\FoodItem;
use App\Services\CatalogService;
use App\Services\FoodInventoryService;
use App\Services\KitchenAiService;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Saran Menu Olahan — SegarIn')]
class RecipeSuggestions extends Component
{
    use SyncsAppShell;

    #[Url]
    public string $search = '';

    #[Url]
    public string $selectedCategory = 'all';

    public string $preference = '';

    /** @var array<string, mixed>|null */
    #[Locked]
    public ?array $smartPlan = null;

    // State Modal Konfirmasi Potong Stok Resep (Parsial vs Habiskan)
    public bool $showCookModal = false;

    #[Locked]
    public string $cookingRecipeTitle = '';

    /** @var array<int, string> */
    #[Locked]
    public array $cookingIngredientNames = [];

    /** @var array<int, array{id: int, name: string, max_quantity: float, quantity_label: string, unit: string, mode: string, amount: string}> */
    public array $cookAdjustments = [];

    public function mount(KitchenAiService $aiService): void
    {
        $activeItems = FoodItem::where('user_id', auth()->id())
            ->active()
            ->orderBy('expiry_date', 'asc')
            ->limit(100)
            ->get();

        $this->smartPlan = $aiService->generateLocalPlan($activeItems);
    }

    public function generateSmartPlan(KitchenAiService $aiService): void
    {
        $this->validate([
            'preference' => ['nullable', 'string', 'max:200'],
        ]);

        $throttleKey = 'ai-meal-plan:'.auth()->id();
        if (RateLimiter::tooManyAttempts($throttleKey, 15)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->dispatch('notify', message: "Terlalu banyak permintaan racikan menu AI. Silakan tunggu {$seconds} detik lagi.");

            return;
        }

        RateLimiter::hit($throttleKey, 60);

        $activeItems = FoodItem::where('user_id', auth()->id())
            ->active()
            ->orderBy('expiry_date', 'asc')
            ->limit(100)
            ->get();

        $this->smartPlan = $aiService->generateMealPlan($activeItems, trim($this->preference));

        $modeText = $this->smartPlan['mode'] === 'ai' ? 'Gemini AI' : 'Smart Local Engine';
        $this->dispatch('notify', message: "✨ Rekomendasi menu berhasil diracik ulang ({$modeText})!");
    }

    public function openCookModal(array $ingredientNames, FoodInventoryService $inventoryService, string $recipeTitle = 'Resep Pilihan'): void
    {
        $validator = Validator::make([
            'ingredients' => $ingredientNames,
            'recipeTitle' => $recipeTitle,
        ], [
            'ingredients' => ['required', 'array', 'min:1'],
            'ingredients.*' => ['required', 'string', 'max:100'],
            'recipeTitle' => ['required', 'string', 'max:120'],
        ]);

        if ($validator->fails()) {
            $this->dispatch('notify', message: 'Daftar bahan resep tidak valid untuk diproses.');

            return;
        }

        $matchedItems = $inventoryService->matchIngredients((int) auth()->id(), $ingredientNames);

        $hasPartialCandidate = $matchedItems->contains(function (FoodItem $item) use ($inventoryService): bool {
            $qty = $inventoryService->parseNumericQuantity((string) $item->quantity);

            return $qty !== null && $qty > 1;
        });

        if (! $hasPartialCandidate) {
            $this->cookRecipe($ingredientNames, $inventoryService, $recipeTitle);

            return;
        }

        $this->resetValidation();
        $this->cookingRecipeTitle = $recipeTitle;
        $this->cookingIngredientNames = array_values($ingredientNames);
        $this->cookAdjustments = $matchedItems->map(function (FoodItem $item) use ($inventoryService): array {
            $parsed = $inventoryService->parseNumericQuantity((string) $item->quantity) ?? 1.0;
            $isMulti = $parsed > 1;

            return [
                'id' => $item->id,
                'name' => $item->name,
                'max_quantity' => $parsed,
                'quantity_label' => (string) $item->quantity,
                'unit' => $item->unit,
                'mode' => $isMulti ? 'partial' : 'all',
                'amount' => '1',
            ];
        })->values()->all();

        $this->showCookModal = true;
    }

    public function confirmCook(FoodInventoryService $inventoryService): void
    {
        $customDeductions = [];
        $requestedIds = collect($this->cookAdjustments)
            ->map(fn (mixed $adj): int => is_array($adj) ? (int) ($adj['id'] ?? 0) : 0)
            ->filter(fn (int $id): bool => $id > 0)
            ->unique()
            ->values()
            ->all();

        $ownedItems = FoodItem::where('user_id', auth()->id())
            ->active()
            ->whereIn('id', $requestedIds)
            ->get()
            ->keyBy('id');

        foreach ($this->cookAdjustments as $idx => $adj) {
            if (! is_array($adj)) {
                continue;
            }

            $itemId = (int) ($adj['id'] ?? 0);
            $dbItem = $ownedItems->get($itemId);
            if (! $dbItem) {
                continue;
            }

            $mode = (string) ($adj['mode'] ?? 'all');

            if ($mode === 'skip') {
                $customDeductions[$itemId] = 0.0;

                continue;
            }

            if ($mode === 'partial') {
                $max = $inventoryService->parseNumericQuantity((string) $dbItem->quantity) ?? 1.0;
                $rawAmount = str_replace(',', '.', (string) ($adj['amount'] ?? '0'));

                if (! is_numeric($rawAmount) || (float) $rawAmount <= 0 || (float) $rawAmount > $max) {
                    $this->addError("cookAdjustments.{$idx}.amount", "Masukkan jumlah antara 0.01 hingga {$max}.");

                    return;
                }

                $customDeductions[$itemId] = (float) $rawAmount;

                continue;
            }

            $customDeductions[$itemId] = null;
        }

        $recipeTitle = $this->cookingRecipeTitle ?: 'Resep Pilihan';
        $ingredientNames = $this->cookingIngredientNames;

        $this->showCookModal = false;
        $this->reset(['cookingRecipeTitle', 'cookingIngredientNames', 'cookAdjustments']);

        $this->cookRecipe($ingredientNames, $inventoryService, $recipeTitle, $customDeductions);
    }

    public function cookRecipe(
        array $ingredientNames,
        FoodInventoryService $inventoryService,
        string $recipeTitle = 'Resep Pilihan',
        array $customDeductions = []
    ): void {
        $validator = Validator::make([
            'ingredients' => $ingredientNames,
            'recipeTitle' => $recipeTitle,
        ], [
            'ingredients' => ['required', 'array', 'min:1'],
            'ingredients.*' => ['required', 'string', 'max:100'],
            'recipeTitle' => ['required', 'string', 'max:120'],
        ]);

        if ($validator->fails()) {
            $this->dispatch('notify', message: 'Daftar bahan resep tidak valid untuk diproses.');

            return;
        }

        $userId = (int) auth()->id();
        $deductedNames = $inventoryService->cookIngredients($userId, $ingredientNames, $recipeTitle, $customDeductions);

        if (count($deductedNames) > 0) {
            $activeItems = FoodItem::where('user_id', $userId)
                ->active()
                ->orderBy('expiry_date', 'asc')
                ->limit(100)
                ->get();
            $this->smartPlan = app(KitchenAiService::class)->generateLocalPlan($activeItems, trim($this->preference));
            $this->syncAppShell();

            $list = implode(', ', $deductedNames);
            $this->dispatch('notify', message: "🎉 {$recipeTitle} selesai diolah! Stok dipotong: {$list}.");
        } else {
            $this->dispatch('notify', message: "🍳 {$recipeTitle} ditandai selesai dimasak (tidak ada stok aktif layak konsumsi yang cocok untuk dipotong).");
        }
    }

    public function render()
    {
        $userId = auth()->id();
        $activeItems = FoodItem::where('user_id', $userId)
            ->active()
            ->orderBy('expiry_date', 'asc')
            ->limit(100)
            ->get();

        $usableItems = $activeItems->filter(fn (FoodItem $item): bool => $item->days_remaining >= 0);

        $expiringItems = $usableItems->filter(fn ($item) => $item->days_remaining <= FoodItem::EXPIRING_SOON_DAYS);

        $inventoryService = app(FoodInventoryService::class);
        $recipeTemplates = app(CatalogService::class)->getRecipes();

        $enrichedRecipes = collect($recipeTemplates)->map(function ($recipe) use ($usableItems, $inventoryService) {
            $available = [];
            $expiring = [];

            foreach ($recipe['matched_ingredients'] as $ing) {
                $match = $inventoryService->findMatchingItem($usableItems, $ing);
                if ($match) {
                    $available[] = $ing;
                    if ($match->days_remaining <= FoodItem::EXPIRING_SOON_DAYS) {
                        $expiring[] = $ing;
                    }
                }
            }

            $recipe['available_ingredients'] = $available;
            $recipe['expiring_ingredients'] = $expiring;
            $recipe['match_score'] = (count($expiring) * 10) + count($available);

            return $recipe;
        });

        if ($this->selectedCategory !== 'all') {
            $selected = strtolower(trim($this->selectedCategory));
            if ($selected === 'sayur') {
                $selected = 'sayuran';
            }

            $enrichedRecipes = $enrichedRecipes->filter(function (array $recipe) use ($selected): bool {
                $slug = strtolower((string) ($recipe['category_slug'] ?? ''));
                $tags = array_map('strtolower', (array) ($recipe['tags'] ?? []));

                if ($slug === $selected || in_array($selected, $tags, true)) {
                    return true;
                }

                $categoryLower = strtolower((string) ($recipe['category'] ?? ''));

                return str_contains($categoryLower, $selected);
            });
        }

        if ($this->search !== '') {
            $q = strtolower($this->search);
            $enrichedRecipes = $enrichedRecipes->filter(
                fn ($r) => str_contains(strtolower($r['title']), $q)
                    || str_contains(strtolower($r['description']), $q)
                    || collect($r['matched_ingredients'])->contains(fn ($i) => str_contains(strtolower($i), $q))
            );
        }

        $sortedRecipes = $enrichedRecipes->sortByDesc('match_score')->values();

        return view('livewire.user.recipe-suggestions', [
            'recipes' => $sortedRecipes,
            'expiringCount' => $expiringItems->count(),
            'isLiveAiConfigured' => app(KitchenAiService::class)->isLiveAiConfigured(),
        ]);
    }
}
