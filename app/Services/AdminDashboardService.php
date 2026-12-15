<?php

namespace App\Services;

use App\Models\CuratedRecipe;
use App\Models\FoodItem;
use App\Models\FoodUsage;
use App\Models\StorageTip;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AdminDashboardService
{
    public function __construct(private readonly CatalogService $catalogService) {}

    /**
     * Kumpulkan seluruh data terstruktur untuk halaman Dashboard Administrator.
     *
     * @return array<string, mixed>
     */
    public function getDashboardViewData(string $userSearch, string $galleryStatus): array
    {
        $metrics = $this->getPlatformMetrics();
        $catalog = $this->getCatalogOverview($metrics);
        $gallery = $this->getGalleryData($galleryStatus, 12, $metrics);
        $users = $this->getPaginatedUsers($userSearch);

        return array_merge($metrics, $catalog, $gallery, [
            'users' => $users,
            'userSearch' => $userSearch,
            'tipCategories' => StorageTip::CATEGORY_LABELS,
            'tipPriorities' => StorageTip::PRIORITIES,
            'recipeDifficulties' => CuratedRecipe::DIFFICULTIES,
            'recipeCategorySlugs' => CuratedRecipe::CATEGORY_SLUGS,
        ]);
    }

    /**
     * Hitung metrik agregat pengguna, stok bahan pangan, dan food waste lintas platform.
     *
     * @return array<string, int|float>
     */
    public function getPlatformMetrics(): array
    {
        $userSummary = User::query()
            ->selectRaw(
                'COUNT(*) as total_users, '
                ."COALESCE(SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END), 0) as total_admins, "
                ."COALESCE(SUM(CASE WHEN role = 'user' THEN 1 ELSE 0 END), 0) as regular_users"
            )
            ->first();

        $totalUsers = (int) ($userSummary->total_users ?? 0);
        $totalAdmins = (int) ($userSummary->total_admins ?? 0);
        $regularUsers = (int) ($userSummary->regular_users ?? 0);

        $today = now()->toDateString();
        $threshold = now()->addDays(FoodItem::EXPIRING_SOON_DAYS)->toDateString();

        $inventorySummary = FoodItem::query()
            ->selectRaw(
                'COUNT(*) as total_inventory, '
                ."COALESCE(SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END), 0) as active_count, "
                ."COALESCE(SUM(CASE WHEN status = 'active' AND DATE(expiry_date) > ? THEN 1 ELSE 0 END), 0) as safe_count, "
                ."COALESCE(SUM(CASE WHEN status = 'active' AND DATE(expiry_date) >= ? AND DATE(expiry_date) <= ? THEN 1 ELSE 0 END), 0) as expiring_count, "
                ."COALESCE(SUM(CASE WHEN status = 'active' AND DATE(expiry_date) < ? THEN 1 ELSE 0 END), 0) as expired_count",
                [$threshold, $today, $threshold, $today]
            )
            ->first();

        $totalInventory = (int) ($inventorySummary->total_inventory ?? 0);
        $activeCount = (int) ($inventorySummary->active_count ?? 0);
        $safeCount = (int) ($inventorySummary->safe_count ?? 0);
        $expiringCount = (int) ($inventorySummary->expiring_count ?? 0);
        $expiredCount = (int) ($inventorySummary->expired_count ?? 0);
        $freshRate = $activeCount > 0
            ? (int) round((($safeCount + $expiringCount) / $activeCount) * 100)
            : 100;

        $usageSummary = FoodUsage::query()
            ->selectRaw(
                'COUNT(*) as total_usages, '
                ."COALESCE(SUM(CASE WHEN type = 'wasted' THEN 1 ELSE 0 END), 0) as total_wasted, "
                ."COALESCE(SUM(CASE WHEN type = 'wasted' THEN estimated_cost ELSE 0 END), 0) as total_loss"
            )
            ->first();

        $totalUsages = (int) ($usageSummary->total_usages ?? 0);
        $totalWasted = (int) ($usageSummary->total_wasted ?? 0);
        $totalLoss = (float) ($usageSummary->total_loss ?? 0);

        return [
            'totalUsers' => $totalUsers,
            'totalAdmins' => $totalAdmins,
            'regularUsers' => $regularUsers,
            'totalInventory' => $totalInventory,
            'activeCount' => $activeCount,
            'safeCount' => $safeCount,
            'expiringCount' => $expiringCount,
            'expiredCount' => $expiredCount,
            'freshRate' => $freshRate,
            'totalUsages' => $totalUsages,
            'totalWasted' => $totalWasted,
            'totalLoss' => $totalLoss,
        ];
    }

    /**
     * Susun ringkasan statistik sistem serta katalog kategori, resep, dan tips dari database.
     *
     * @param  array<string, int|float>  $metrics
     * @return array<string, mixed>
     */
    public function getCatalogOverview(array $metrics): array
    {
        $catalogRecipes = $this->catalogService->getRecipes();
        $catalogTips = $this->catalogService->getStorageTips();
        $catalogCategories = $this->catalogService->getCategories();

        $systemStats = [
            'total_users' => [
                'count' => $metrics['totalUsers'],
                'title' => 'Total Pengguna',
                'description' => "{$metrics['regularUsers']} Pengguna Keluarga, {$metrics['totalAdmins']} Administrator",
                'badge' => 'Database Terdaftar',
            ],
            'total_inventory' => [
                'count' => $metrics['activeCount'],
                'title' => 'Bahan Pangan Aktif',
                'description' => "{$metrics['safeCount']} Aman, {$metrics['expiringCount']} Segera Olah, {$metrics['expiredCount']} Kedaluwarsa (dari {$metrics['totalInventory']} riwayat)",
                'badge' => 'Aktif di Seluruh Dapur',
            ],
            'total_recipes' => [
                'count' => count($catalogRecipes),
                'title' => 'Resep Olahan Cerdas',
                'description' => 'Panduan olahan anti-food-waste terverifikasi',
                'badge' => 'Kurasi Admin',
            ],
            'storage_tips' => [
                'count' => count($catalogTips),
                'title' => 'Panduan Preservasi',
                'description' => 'Pedoman penyimpanan di kulkas, freezer & pantry',
                'badge' => 'Edukasi Terbit',
            ],
        ];

        $categoryCounts = [];
        $rawCategoryTotals = FoodItem::active()
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->get();

        $knownCategoryNames = collect($catalogCategories)->pluck('name')->all();

        foreach ($rawCategoryTotals as $row) {
            $rawName = trim((string) $row->category);
            $resolvedName = in_array($rawName, $knownCategoryNames, true)
                ? $rawName
                : FoodItem::normalizeCategory($rawName);
            $categoryCounts[$resolvedName] = ($categoryCounts[$resolvedName] ?? 0) + (int) $row->total;
        }

        $categories = collect($catalogCategories)->map(function (array $cat) use ($categoryCounts): array {
            $cat['items_count'] = (int) ($categoryCounts[$cat['name']] ?? 0);

            return $cat;
        })->all();

        $recipes = collect($catalogRecipes)->map(function (array $rec): array {
            $ingredients = array_values(array_map('strval', (array) ($rec['matched_ingredients'] ?? [])));

            return [
                'id' => (int) ($rec['id'] ?? 0),
                'title' => (string) $rec['title'],
                'category' => (string) $rec['category'],
                'category_slug' => (string) ($rec['category_slug'] ?? CuratedRecipe::inferCategorySlug((string) $rec['category'])),
                'prep_time' => (string) $rec['prep_time'],
                'difficulty' => (string) $rec['difficulty'],
                'keyword' => (string) ($rec['keyword'] ?? ''),
                'matched_ingredients' => $ingredients,
                'target_ingredients' => implode(', ', $ingredients),
                'description' => (string) ($rec['description'] ?? ''),
                'steps' => array_values(array_map('strval', (array) ($rec['steps'] ?? []))),
            ];
        })->all();

        $storageTips = collect($catalogTips)->map(function (array $tip): array {
            return [
                'id' => (int) ($tip['id'] ?? 0),
                'category' => (string) ($tip['category'] ?? 'sayuran'),
                'title' => (string) $tip['title'],
                'target_category' => (string) $tip['category_label'],
                'storage' => (string) ($tip['storage'] ?? ''),
                'icon' => (string) ($tip['icon'] ?? '🥬'),
                'duration' => (string) ($tip['duration'] ?? ''),
                'priority' => (string) ($tip['priority'] ?? 'Standar'),
                'temp' => (string) ($tip['temp'] ?? ''),
                'summary' => (string) $tip['do'],
                'do_guidance' => (string) $tip['do'],
                'dont_guidance' => (string) ($tip['dont'] ?? ''),
            ];
        })->all();

        return [
            'systemStats' => $systemStats,
            'categories' => $categories,
            'recipes' => $recipes,
            'storageTips' => $storageTips,
        ];
    }

    /**
     * Ambil galeri inventaris terpaginasi dengan filter server-side dan hitungan tab akurat dari seluruh DB.
     *
     * @param  array<string, int|float>|null  $metrics
     * @return array{
     *     galleryItems: LengthAwarePaginator,
     *     galleryStatus: string,
     *     galleryCounts: array{all: int, safe: int, expiring_soon: int, expired: int}
     * }
     */
    public function getGalleryData(string $statusFilter, int $perPage = 12, ?array $metrics = null): array
    {
        $normalizedStatus = in_array($statusFilter, ['all', 'safe', 'expiring_soon', 'expired'], true)
            ? $statusFilter
            : 'all';

        if ($metrics !== null && isset($metrics['activeCount'], $metrics['safeCount'], $metrics['expiringCount'], $metrics['expiredCount'])) {
            $galleryCounts = [
                'all' => (int) $metrics['activeCount'],
                'safe' => (int) $metrics['safeCount'],
                'expiring_soon' => (int) $metrics['expiringCount'],
                'expired' => (int) $metrics['expiredCount'],
            ];
        } else {
            $galleryCounts = [
                'all' => FoodItem::active()->count(),
                'safe' => FoodItem::active()->safe()->count(),
                'expiring_soon' => FoodItem::active()->expiringSoon()->count(),
                'expired' => FoodItem::active()->expired()->count(),
            ];
        }

        $galleryItems = FoodItem::with('user')
            ->active()
            ->when($normalizedStatus === 'safe', fn ($q) => $q->safe())
            ->when($normalizedStatus === 'expiring_soon', fn ($q) => $q->expiringSoon())
            ->when($normalizedStatus === 'expired', fn ($q) => $q->expired())
            ->orderBy('expiry_date', 'asc')
            ->paginate($perPage, ['*'], 'gallery_page')
            ->withQueryString();

        return [
            'galleryItems' => $galleryItems,
            'galleryStatus' => $normalizedStatus,
            'galleryCounts' => $galleryCounts,
        ];
    }

    /**
     * Ambil daftar pengguna dengan pencarian server-side dan paginasi.
     */
    public function getPaginatedUsers(string $userSearch, int $perPage = 15): LengthAwarePaginator
    {
        return User::withCount(['foodItems', 'usages'])
            ->when($userSearch !== '', function ($query) use ($userSearch): void {
                $query->where(function ($sub) use ($userSearch): void {
                    $sub->whereLike('name', "%{$userSearch}%")
                        ->orWhereLike('email', "%{$userSearch}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }
}
