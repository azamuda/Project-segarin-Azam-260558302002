<?php

namespace App\Livewire\Concerns;

use App\Models\FoodItem;
use Illuminate\Support\Facades\DB;

trait SyncsAppShell
{
    /**
     * Sinkronkan badge sidebar dan nama pengguna di shell aplikasi secara real-time.
     */
    protected function syncAppShell(): void
    {
        $user = auth()->user();

        if (! $user) {
            return;
        }

        $expiryThreshold = now()->addDays(FoodItem::EXPIRING_SOON_DAYS)->toDateString();

        $counts = DB::selectOne(
            'SELECT
                (SELECT COUNT(*) FROM food_items WHERE user_id = ? AND status = ? AND DATE(expiry_date) <= ?) AS urgent_count,
                (SELECT COUNT(*) FROM shopping_items WHERE user_id = ? AND is_purchased = ?) AS shopping_count',
            [$user->id, 'active', $expiryThreshold, $user->id, false]
        );

        $this->dispatch(
            'shell-sync',
            urgentCount: (int) ($counts->urgent_count ?? 0),
            shoppingCount: (int) ($counts->shopping_count ?? 0),
            userName: $user->name,
        );
    }
}
