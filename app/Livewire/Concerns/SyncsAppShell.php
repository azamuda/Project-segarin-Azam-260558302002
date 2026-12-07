<?php

namespace App\Livewire\Concerns;

use App\Models\FoodItem;
use App\Models\ShoppingItem;

trait SyncsAppShell
{
    /**
     * Sinkronkan badge sidebar dan nama pengguna di shell aplikasi secara real-time.
     */
    protected function syncAppShell(): void
    {
        $user = auth()->user()?->fresh();

        if (! $user) {
            return;
        }

        $urgentCount = FoodItem::where('user_id', $user->id)
            ->active()
            ->whereDate('expiry_date', '<=', now()->addDays(FoodItem::EXPIRING_SOON_DAYS)->toDateString())
            ->count();

        $shoppingCount = ShoppingItem::where('user_id', $user->id)
            ->where('is_purchased', false)
            ->count();

        $this->dispatch(
            'shell-sync',
            urgentCount: $urgentCount,
            shoppingCount: $shoppingCount,
            userName: $user->name,
        );
    }
}
