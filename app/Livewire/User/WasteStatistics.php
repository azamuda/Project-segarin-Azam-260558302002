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

        // 1. Metrik Kunci (1 query agregat untuk food_usages + 1 query untuk food_items)
        $usageSummary = FoodUsage::where('user_id', $userId)
            ->where('used_at', '>=', $startDate)
            ->selectRaw(
                "COALESCE(SUM(CASE WHEN type = 'consumed' THEN 1 ELSE 0 END), 0) as total_consumed, "
                ."COALESCE(SUM(CASE WHEN type = 'wasted' THEN 1 ELSE 0 END), 0) as total_wasted, "
                ."COALESCE(SUM(CASE WHEN type = 'wasted' THEN estimated_cost ELSE 0 END), 0) as total_waste_loss"
            )
            ->first();

        $totalConsumed = (int) ($usageSummary->total_consumed ?? 0);
        $totalWasted = (int) ($usageSummary->total_wasted ?? 0);
        $totalWasteLoss = (float) ($usageSummary->total_waste_loss ?? 0);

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

        // 3. Tren 7 Hari Terakhir (1 query GROUP BY menggantikan 14 query loop)
        $sevenDaysAgo = now()->subDays(6)->startOfDay();
        $dailyAggregates = FoodUsage::where('user_id', $userId)
            ->where('used_at', '>=', $sevenDaysAgo)
            ->selectRaw('DATE(used_at) as day, type, COUNT(*) as total_count, SUM(estimated_cost) as total_cost')
            ->groupByRaw('DATE(used_at), type')
            ->get()
            ->groupBy('day');

        $recentDays = collect();
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i);
            $dateKey = $d->toDateString();
            $dayRows = $dailyAggregates->get($dateKey, collect());

            $cCount = (int) ($dayRows->firstWhere('type', 'consumed')->total_count ?? 0);
            $wCount = (int) ($dayRows->firstWhere('type', 'wasted')->total_count ?? 0);

            $recentDays->push([
                'day' => $d->translatedFormat('D'),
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
