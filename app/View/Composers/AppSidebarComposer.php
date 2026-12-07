<?php

namespace App\View\Composers;

use App\Models\FoodItem;
use App\Models\ShoppingItem;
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

            $expiringCount = FoodItem::where('user_id', $userId)
                ->active()
                ->whereDate('expiry_date', '<=', now()->addDays(FoodItem::EXPIRING_SOON_DAYS)->toDateString())
                ->count();

            $pendingShoppingCount = ShoppingItem::where('user_id', $userId)
                ->where('is_purchased', false)
                ->count();
        }

        $view->with([
            'expiringCount' => $expiringCount,
            'pendingShoppingCount' => $pendingShoppingCount,
        ]);
    }
}
