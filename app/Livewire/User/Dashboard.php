<?php

namespace App\Livewire\User;

use App\Livewire\Concerns\SyncsAppShell;
use App\Models\FoodItem;
use App\Models\FoodUsage;
use App\Models\ShoppingItem;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Dashboard Persediaan — SegarIn')]
class Dashboard extends Component
{
    use SyncsAppShell;

    public string $activeFilter = 'all'; // all, expiring_soon, expired, safe

    public float $fridgeTemp = 3.8;

    public int $humidity = 64;

    public bool $showKitchenScene = true;

    public function pollSensors(): void
    {
        // Simulasi pembacaan mikro-sensor IoT kulkas secara periodik
        $this->fridgeTemp = round(3.6 + (sin(now()->timestamp / 8) * 0.5), 1);
        $this->humidity = (int) (65 + (cos(now()->timestamp / 12) * 4));
    }

    public function toggleKitchenScene(): void
    {
        $this->showKitchenScene = ! $this->showKitchenScene;
    }

    public function markAsConsumed(int $itemId): void
    {
        $item = FoodItem::where('user_id', auth()->id())
            ->where('status', 'active')
            ->find($itemId);

        if ($item) {
            $item->update([
                'consumed_at' => now(),
                'status' => 'consumed',
            ]);

            FoodUsage::create([
                'user_id' => auth()->id(),
                'food_item_id' => $item->id,
                'item_name' => $item->name,
                'category' => $item->category,
                'quantity' => $item->quantity,
                'unit' => $item->unit,
                'type' => 'consumed',
                'reason' => 'Diolah dari Pantauan Inventaris Dashboard',
                'estimated_cost' => $item->purchase_price ?? 0,
                'used_at' => now(),
            ]);

            $this->syncAppShell();
            $this->dispatch('notify', message: "✨ {$item->name} berhasil ditandai telah diolah & dicatat!");
        }
    }

    public function markAsWasted(int $itemId): void
    {
        $item = FoodItem::where('user_id', auth()->id())
            ->where('status', 'active')
            ->find($itemId);

        if ($item) {
            $item->update([
                'consumed_at' => now(),
                'status' => 'wasted',
            ]);

            FoodUsage::create([
                'user_id' => auth()->id(),
                'food_item_id' => $item->id,
                'item_name' => $item->name,
                'category' => $item->category,
                'quantity' => $item->quantity,
                'unit' => $item->unit,
                'type' => 'wasted',
                'reason' => 'Kedaluwarsa / dibuang dari Dashboard',
                'estimated_cost' => $item->purchase_price ?? 0,
                'used_at' => now(),
            ]);

            $this->syncAppShell();
            $this->dispatch('notify', message: "🗑️ {$item->name} dicatat sebagai food waste.");
        }
    }

    public function cookRecipe(string $ingredientName): void
    {
        $item = FoodItem::where('user_id', auth()->id())
            ->where('status', 'active')
            ->whereDate('expiry_date', '>=', now()->toDateString())
            ->whereLike('name', "%{$ingredientName}%")
            ->orderBy('expiry_date', 'asc')
            ->first();

        if ($item) {
            $item->update([
                'consumed_at' => now(),
                'status' => 'consumed',
            ]);

            FoodUsage::create([
                'user_id' => auth()->id(),
                'food_item_id' => $item->id,
                'item_name' => $item->name,
                'category' => $item->category,
                'quantity' => $item->quantity,
                'unit' => $item->unit,
                'type' => 'consumed',
                'reason' => 'Eksekusi Resep Olahan Segera',
                'estimated_cost' => $item->purchase_price ?? 0,
                'used_at' => now(),
            ]);

            $this->syncAppShell();
            $this->dispatch('notify', message: "🍳 Resep dimasak! {$item->name} telah dipotong dari stok dapur.");
        } else {
            $this->dispatch('notify', message: 'Tidak ada stok layak konsumsi yang cocok untuk resep ini.');
        }
    }

    public function render()
    {
        $userId = auth()->id();
        $allItems = FoodItem::where('user_id', $userId)
            ->where('status', 'active')
            ->orderBy('expiry_date', 'asc')
            ->get();

        $safeItems = $allItems->filter(fn ($item) => $item->days_remaining > 3);
        $expiringItems = $allItems->filter(fn ($item) => $item->days_remaining >= 0 && $item->days_remaining <= 3);
        $expiredItems = $allItems->filter(fn ($item) => $item->days_remaining < 0);

        $filteredItems = match ($this->activeFilter) {
            'safe' => $safeItems,
            'expiring_soon' => $expiringItems,
            'expired' => $expiredItems,
            default => $allItems,
        };

        $stats = [
            'safe' => $safeItems->count(),
            'expiring_soon' => $expiringItems->count(),
            'expired' => $expiredItems->count(),
            'total' => $allItems->count(),
            'fresh_rate' => $allItems->count() > 0
                ? (int) round((($safeItems->count() + $expiringItems->count()) / $allItems->count()) * 100)
                : 100,
        ];

        // Buat saran olahan dinamis dari bahan yang segera kedaluwarsa
        $recipes = [];
        foreach ($expiringItems->take(3) as $expItem) {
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
            'totalActive' => $allItems->count(),
            'pendingShoppingCount' => $pendingShoppingCount,
        ]);
    }
}
