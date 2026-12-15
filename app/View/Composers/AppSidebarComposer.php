<?php

namespace App\View\Composers;

use App\Models\FoodItem;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AppSidebarComposer
{
    /**
     * Suplai jumlah item mendesak dan item belanja tertunda ke shell aplikasi.
     */
    public function compose(View $view): void
    {
        $expiringCount = 0;
        $pendingShoppingCount = 0;

        if (auth()->check()) {
            $userId = auth()->id();
            $expiryThreshold = now()->addDays(FoodItem::EXPIRING_SOON_DAYS)->toDateString();

            $counts = DB::selectOne(
                'SELECT
                    (SELECT COUNT(*) FROM food_items WHERE user_id = ? AND status = ? AND DATE(expiry_date) <= ?) AS urgent_count,
                    (SELECT COUNT(*) FROM shopping_items WHERE user_id = ? AND is_purchased = ?) AS shopping_count',
                [$userId, 'active', $expiryThreshold, $userId, false]
            );

            $expiringCount = (int) ($counts->urgent_count ?? 0);
            $pendingShoppingCount = (int) ($counts->shopping_count ?? 0);
        }

        $view->with([
            'expiringCount' => $expiringCount,
            'pendingShoppingCount' => $pendingShoppingCount,
        ]);
    }
}
