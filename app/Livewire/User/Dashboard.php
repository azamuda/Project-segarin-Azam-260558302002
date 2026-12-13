<?php

namespace App\Livewire\User;

use App\Livewire\Concerns\SyncsAppShell;
use App\Models\FoodItem;
use App\Models\ShoppingItem;
use App\Services\FoodInventoryService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Dashboard Persediaan — SegarIn')]
class Dashboard extends Component
{
    use SyncsAppShell, WithPagination;

    public string $activeFilter = 'all'; // all, expiring_soon, expired, safe

    #[Locked]
    public float $fridgeTemp = 3.8;

    #[Locked]
    public int $humidity = 64;

    public bool $showKitchenScene = true;

    // State Modal Potong Stok Parsial
    public bool $showConsumeModal = false;

    #[Locked]
    public ?int $consumeItemId = null;

    #[Locked]
    public string $consumeItemName = '';

    #[Locked]
    public string $consumeItemUnit = 'pcs';

    #[Locked]
    public float $consumeMaxAmount = 1;

    public string $consumeAmount = '1';

    public string $consumeMode = 'partial'; // partial, all

    #[Locked]
    public string $consumeReason = 'Diolah sebagian dari Dashboard';

    public function updatingActiveFilter(): void
    {
        $this->resetPage();
    }

    public function toggleKitchenScene(): void
    {
        $this->showKitchenScene = ! $this->showKitchenScene;
    }

    /**
     * Buka modal potong stok parsial untuk bahan di Dashboard (atau langsung habiskan bila stok <= 1).
     */
    public function openConsumeModal(int $itemId, FoodInventoryService $inventoryService, ?string $customReason = null): void
    {
        $item = FoodItem::where('user_id', auth()->id())
            ->active()
            ->find($itemId);

        if (! $item) {
            return;
        }

        $parsedQty = $inventoryService->parseNumericQuantity($item->quantity);
        if ($parsedQty === null || $parsedQty <= 1) {
            $this->markAsConsumed($itemId, $inventoryService);

            return;
        }

        $this->resetValidation();
        $this->consumeItemId = $item->id;
        $this->consumeItemName = $item->name;
        $this->consumeItemUnit = $item->unit;
        $this->consumeMaxAmount = $parsedQty;
        $this->consumeAmount = '1';
        $this->consumeMode = 'partial';
        $this->consumeReason = $customReason ?: 'Diolah sebagian dari Dashboard';
        $this->showConsumeModal = true;
    }

    /**
     * Simpan pengurangan stok parsial atau habiskan seluruh stok dari modal Dashboard.
     */
    public function confirmConsume(FoodInventoryService $inventoryService): void
    {
        if (! $this->consumeItemId) {
            return;
        }

        $item = FoodItem::where('user_id', auth()->id())
            ->active()
            ->find($this->consumeItemId);

        if (! $item) {
            $this->showConsumeModal = false;

            return;
        }

        if ($this->consumeMode === 'all') {
            $this->showConsumeModal = false;
            $this->markAsConsumed($item->id, $inventoryService);

            return;
        }

        $maxAmount = $inventoryService->parseNumericQuantity($item->quantity) ?? 1.0;

        $this->consumeAmount = str_replace(',', '.', trim($this->consumeAmount));

        $this->validate([
            'consumeAmount' => ['required', 'numeric', 'gt:0', 'lte:'.$maxAmount],
        ], [
            'consumeAmount.required' => 'Jumlah yang diolah wajib diisi.',
            'consumeAmount.numeric' => 'Jumlah harus berupa angka.',
            'consumeAmount.gt' => 'Jumlah minimal lebih dari 0.',
            'consumeAmount.lte' => 'Jumlah tidak boleh melebihi stok tersedia.',
        ]);

        $amount = (float) $this->consumeAmount;
        $reason = $this->consumeReason ?: 'Diolah sebagian dari Dashboard';
        $result = $inventoryService->consumeItem($item, $amount, $reason);

        $this->showConsumeModal = false;
        $this->reset(['consumeItemId', 'consumeItemName', 'consumeAmount']);
        $this->consumeReason = 'Diolah sebagian dari Dashboard';

        if ($result['processed']) {
            $this->syncAppShell();
            $message = $result['fully_consumed']
                ? "✨ {$item->name} telah habis diolah/dikonsumsi!"
                : "✨ {$result['used_quantity']} {$item->unit} {$item->name} diolah. Sisa stok: {$result['remaining_quantity']} {$item->unit}.";
            $this->dispatch('notify', message: $message);
        }
    }

    /**
     * Buka modal potong stok untuk kartu Saran Olahan Segera (atau langsung potong bila stok <= 1).
     */
    public function openQuickCookModal(string $ingredientName, FoodInventoryService $inventoryService, string $recipeTitle = 'Resep Pilihan'): void
    {
        $cleanIngredient = mb_substr(trim($ingredientName), 0, 100);
        if ($cleanIngredient === '') {
            return;
        }

        $matched = $inventoryService->matchIngredients((int) auth()->id(), [$cleanIngredient])->first();

        if (! $matched) {
            $this->cookRecipe($cleanIngredient, $inventoryService);

            return;
        }

        $parsedQty = $inventoryService->parseNumericQuantity($matched->quantity);
        if ($parsedQty !== null && $parsedQty > 1) {
            $this->openConsumeModal($matched->id, $inventoryService, "Diolah melalui resep: {$recipeTitle}");

            return;
        }

        $this->cookRecipe($cleanIngredient, $inventoryService);
    }

    public function markAsConsumed(int $itemId, FoodInventoryService $inventoryService): void
    {
        $item = FoodItem::where('user_id', auth()->id())
            ->active()
            ->find($itemId);

        if ($item) {
            $result = $inventoryService->consumeItem(
                $item,
                null,
                'Diolah dari Pantauan Inventaris Dashboard'
            );

            if ($result['processed']) {
                $this->syncAppShell();
                $this->dispatch('notify', message: "✨ {$item->name} berhasil ditandai telah diolah & dicatat!");
            }
        }
    }

    public function markAsWasted(int $itemId, FoodInventoryService $inventoryService): void
    {
        $item = FoodItem::where('user_id', auth()->id())
            ->active()
            ->find($itemId);

        if ($item) {
            $result = $inventoryService->wasteItem(
                $item,
                null,
                'Kedaluwarsa / dibuang dari Dashboard'
            );

            if ($result['processed']) {
                $this->syncAppShell();
                $this->dispatch('notify', message: "🗑️ {$item->name} dicatat sebagai food waste.");
            }
        }
    }

    public function cookRecipe(string $ingredientName, FoodInventoryService $inventoryService): void
    {
        $cleanIngredient = mb_substr(trim($ingredientName), 0, 100);
        if ($cleanIngredient === '') {
            return;
        }

        $deductedNames = $inventoryService->cookIngredients(
            (int) auth()->id(),
            [$cleanIngredient],
            'Eksekusi Resep Olahan Segera'
        );

        if (count($deductedNames) > 0) {
            $this->syncAppShell();
            $this->dispatch('notify', message: "🍳 Resep dimasak! {$deductedNames[0]} telah dipotong dari stok dapur.");
        } else {
            $this->dispatch('notify', message: 'Tidak ada stok layak konsumsi yang cocok untuk resep ini.');
        }
    }

    public function render()
    {
        $userId = auth()->id();
        $today = now()->toDateString();
        $threshold = now()->addDays(FoodItem::EXPIRING_SOON_DAYS)->toDateString();

        $summaryRow = FoodItem::where('user_id', $userId)
            ->active()
            ->selectRaw(
                'COUNT(*) as total_count, '
                .'SUM(CASE WHEN expiry_date < ? THEN 1 ELSE 0 END) as expired_count, '
                .'SUM(CASE WHEN expiry_date >= ? AND expiry_date <= ? THEN 1 ELSE 0 END) as expiring_count, '
                .'SUM(CASE WHEN expiry_date > ? THEN 1 ELSE 0 END) as safe_count',
                [$today, $today, $threshold, $threshold]
            )
            ->first();

        $totalActive = (int) ($summaryRow->total_count ?? 0);
        $expiredCount = (int) ($summaryRow->expired_count ?? 0);
        $expiringCount = (int) ($summaryRow->expiring_count ?? 0);
        $safeCount = (int) ($summaryRow->safe_count ?? 0);

        $filteredItems = FoodItem::where('user_id', $userId)
            ->active()
            ->when($this->activeFilter === 'safe', fn ($q) => $q->safe())
            ->when($this->activeFilter === 'expiring_soon', fn ($q) => $q->expiringSoon())
            ->when($this->activeFilter === 'expired', fn ($q) => $q->expired())
            ->orderBy('expiry_date', 'asc')
            ->paginate(8);

        $stats = [
            'safe' => $safeCount,
            'expiring_soon' => $expiringCount,
            'expired' => $expiredCount,
            'total' => $totalActive,
            'fresh_rate' => $totalActive > 0
                ? (int) round((($safeCount + $expiringCount) / $totalActive) * 100)
                : 100,
        ];

        $urgentItems = FoodItem::where('user_id', $userId)
            ->active()
            ->expiringSoon()
            ->orderBy('expiry_date', 'asc')
            ->limit(3)
            ->get();

        // Buat saran olahan dinamis dari bahan yang segera kedaluwarsa
        $recipes = [];
        foreach ($urgentItems as $expItem) {
            $cat = strtolower($expItem->category);
            $daysText = $expItem->days_remaining === 0 ? 'hari ini' : "dalam {$expItem->days_remaining} hari";

            if (str_contains($cat, 'sayur')) {
                $recipes[] = [
                    'title' => "Tumis {$expItem->name} Bawang Putih",
                    'reason' => "{$expItem->name} Anda perlu diolah {$daysText}.",
                    'tag' => 'Resep Kilat (10 Menit)',
                    'ingredient' => $expItem->name,
                ];
            } elseif (str_contains($cat, 'daging') || str_contains($cat, 'ikan')) {
                $recipes[] = [
                    'title' => "Sup {$expItem->name} Kuah Hangat",
                    'reason' => "Manfaatkan {$expItem->quantity} {$expItem->unit} {$expItem->name} sebelum kualitas menurun.",
                    'tag' => 'Menu Utama Bergizi',
                    'ingredient' => $expItem->name,
                ];
            } elseif (str_contains($cat, 'buah')) {
                $recipes[] = [
                    'title' => "Smoothie & Salad {$expItem->name}",
                    'reason' => "{$expItem->name} siap santap segar {$daysText}.",
                    'tag' => 'Segar & Kaya Vitamin',
                    'ingredient' => $expItem->name,
                ];
            } elseif (str_contains($cat, 'telur') || str_contains($cat, 'susu')) {
                $recipes[] = [
                    'title' => "Omelet / Olahan {$expItem->name}",
                    'reason' => "Segera olah {$expItem->name} ({$expItem->quantity} {$expItem->unit}) {$daysText}.",
                    'tag' => 'Sarapan Praktis',
                    'ingredient' => $expItem->name,
                ];
            } else {
                $recipes[] = [
                    'title' => "Kreasi Olahan {$expItem->name}",
                    'reason' => "Bahan {$expItem->name} disarankan diolah {$daysText}.",
                    'tag' => 'Anti-Food Waste',
                    'ingredient' => $expItem->name,
                ];
            }
        }

        $pendingShoppingCount = ShoppingItem::where('user_id', $userId)
            ->where('is_purchased', false)
            ->count();

        return view('livewire.user.dashboard', [
            'filteredItems' => $filteredItems,
            'stats' => $stats,
            'recipes' => $recipes,
            'totalActive' => $totalActive,
            'pendingShoppingCount' => $pendingShoppingCount,
        ]);
    }
}
