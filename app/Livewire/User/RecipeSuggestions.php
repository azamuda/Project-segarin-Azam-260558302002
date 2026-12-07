<?php

namespace App\Livewire\User;

use App\Livewire\Concerns\SyncsAppShell;
use App\Models\FoodItem;
use App\Services\FoodInventoryService;
use App\Services\KitchenAiService;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Layout;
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
    public ?array $smartPlan = null;

    public function mount(KitchenAiService $aiService): void
    {
        $activeItems = FoodItem::where('user_id', auth()->id())
            ->active()
            ->get();

        $this->smartPlan = $aiService->generateLocalPlan($activeItems);
    }

    public function generateSmartPlan(KitchenAiService $aiService): void
    {
        $throttleKey = 'ai-meal-plan:'.auth()->id();
        if (RateLimiter::tooManyAttempts($throttleKey, 15)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->dispatch('notify', message: "Terlalu banyak permintaan racikan menu AI. Silakan tunggu {$seconds} detik lagi.");

            return;
        }

        RateLimiter::hit($throttleKey, 60);

        $activeItems = FoodItem::where('user_id', auth()->id())
            ->active()
            ->get();

        $this->smartPlan = $aiService->generateMealPlan($activeItems, trim($this->preference));

        $modeText = $this->smartPlan['mode'] === 'ai' ? 'Gemini AI' : 'Smart Local Engine';
        $this->dispatch('notify', message: "✨ Rekomendasi menu berhasil diracik ulang ({$modeText})!");
    }

    public function cookRecipe(array $ingredientNames, FoodInventoryService $inventoryService, string $recipeTitle = 'Resep Pilihan'): void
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

        $userId = (int) auth()->id();
        $deductedNames = $inventoryService->cookIngredients($userId, $ingredientNames, $recipeTitle);

        if (count($deductedNames) > 0) {
            $activeItems = FoodItem::where('user_id', $userId)
                ->active()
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
            ->get();

        $usableItems = $activeItems->filter(fn (FoodItem $item): bool => $item->days_remaining >= 0);

        $expiringItems = $usableItems->filter(fn ($item) => $item->days_remaining <= FoodItem::EXPIRING_SOON_DAYS);

        $recipeTemplates = config('segarin.recipes', []);

        $enrichedRecipes = collect($recipeTemplates)->map(function ($recipe) use ($usableItems) {
            $available = [];
            $expiring = [];

            foreach ($recipe['matched_ingredients'] as $ing) {
                $match = $usableItems->first(fn ($item) => str_contains(strtolower($item->name), strtolower($ing)));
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
            $selected = strtolower($this->selectedCategory);
            $enrichedRecipes = $enrichedRecipes->filter(function (array $recipe) use ($selected): bool {
                $categoryLower = strtolower($recipe['category']);

                if ($selected === 'protein') {
                    foreach (['telur', 'daging', 'ikan', 'tahu', 'tempe', 'protein'] as $token) {
                        if (str_contains($categoryLower, $token)) {
                            return true;
                        }
                    }

                    return false;
                }

                if ($selected === 'sarapan') {
                    return str_contains($categoryLower, 'sarapan') || str_contains($categoryLower, 'roti');
                }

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
