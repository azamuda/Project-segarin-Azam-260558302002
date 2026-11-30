<?php

namespace App\Livewire\User;

use App\Models\FoodItem;
use App\Models\FoodUsage;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Statistik & Food Waste — SegarIn')]
class WasteStatistics extends Component
{
    public string $period = 'month'; // week, month, year, all

    public function render()
    {
        $userId = auth()->id();

        $startDate = match ($this->period) {
            'week' => now()->startOfWeek(),
            'month' => now()->startOfMonth(),
            'year' => now()->startOfYear(),
            default => Carbon::createFromTimestamp(0),
        };

        // 1. Metrik Kunci
        $totalConsumed = FoodUsage::where('user_id', $userId)
            ->where('type', 'consumed')
            ->where('used_at', '>=', $startDate)
            ->count();

        $totalWasted = FoodUsage::where('user_id', $userId)
            ->where('type', 'wasted')
            ->where('used_at', '>=', $startDate)
            ->count();

        $totalWasteLoss = FoodUsage::where('user_id', $userId)
            ->where('type', 'wasted')
            ->where('used_at', '>=', $startDate)
            ->sum('estimated_cost');

        $totalPurchasedValue = FoodItem::where('user_id', $userId)
            ->where('created_at', '>=', $startDate)
            ->sum('purchase_price');

        $efficiencyRate = ($totalConsumed + $totalWasted) > 0
            ? round(($totalConsumed / ($totalConsumed + $totalWasted)) * 100, 1)
            : 100;

        // 2. Breakdown per Kategori
        $categoryRows = FoodUsage::where('user_id', $userId)
            ->where('used_at', '>=', $startDate)
            ->select('category', 'type', DB::raw('count(*) as count'), DB::raw('sum(estimated_cost) as total_loss'))
            ->groupBy('category', 'type')
            ->get();

        $categoryBreakdown = $categoryRows->groupBy('category')->map(function ($rows, $category) {
            $consumed = (int) ($rows->firstWhere('type', 'consumed')->count ?? 0);
            $wasted = (int) ($rows->firstWhere('type', 'wasted')->count ?? 0);
            $loss = (float) ($rows->firstWhere('type', 'wasted')->total_loss ?? 0);
            $total = $consumed + $wasted;

            return [
                'category' => $category ?: 'Lainnya',
                'consumed' => $consumed,
                'wasted' => $wasted,
                'loss' => $loss,
                'efficiency' => $total > 0 ? round(($consumed / $total) * 100) : 100,
            ];
        })->sortByDesc(fn ($row) => $row['consumed'] + $row['wasted'])->values();

        // 3. Tren Mingguan / Bulanan
        $recentDays = collect();
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i);
            $dayName = $d->translatedFormat('D');
            $cCount = FoodUsage::where('user_id', $userId)
                ->where('type', 'consumed')
                ->whereDate('used_at', $d->toDateString())
                ->count();
            $wCount = FoodUsage::where('user_id', $userId)
                ->where('type', 'wasted')
                ->whereDate('used_at', $d->toDateString())
                ->count();

            $recentDays->push([
                'day' => $dayName,
                'date' => $d->format('d/m'),
                'consumed' => $cCount,
                'wasted' => $wCount,
            ]);
        }

        // 4. Makanan yang sering terbuang
        $topWasted = FoodUsage::where('user_id', $userId)
            ->where('type', 'wasted')
            ->where('used_at', '>=', $startDate)
            ->select('item_name', 'category', DB::raw('count(*) as total_occurrences'), DB::raw('sum(estimated_cost) as total_loss'))
            ->groupBy('item_name', 'category')
            ->orderBy('total_occurrences', 'desc')
            ->take(5)
            ->get();

        return view('livewire.user.waste-statistics', [
            'totalConsumed' => $totalConsumed,
            'totalWasted' => $totalWasted,
            'totalWasteLoss' => $totalWasteLoss,
            'totalPurchasedValue' => $totalPurchasedValue,
            'efficiencyRate' => $efficiencyRate,
            'categoryBreakdown' => $categoryBreakdown,
            'recentDays' => $recentDays,
            'topWasted' => $topWasted,
        ]);
    }
}
