<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FoodItem;
use App\Models\FoodUsage;
use App\Models\User;
use App\Services\FoodPhotoStorageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    /**
     * Tampilkan antarmuka Dashboard Administrator SegarIn.
     */
    public function index(Request $request): View
    {
        // 1. Statistik Nyata dari Database
        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $regularUsers = User::where('role', 'user')->count();

        $totalInventory = FoodItem::count();
        $activeInventory = FoodItem::active()->get();

        $safeCount = $activeInventory->filter(fn ($item) => $item->days_remaining > FoodItem::EXPIRING_SOON_DAYS)->count();
        $expiringCount = $activeInventory->filter(fn ($item) => $item->days_remaining >= 0 && $item->days_remaining <= FoodItem::EXPIRING_SOON_DAYS)->count();
        $expiredCount = $activeInventory->filter(fn ($item) => $item->days_remaining < 0)->count();
        $activeCount = $activeInventory->count();
        $freshRate = $activeCount > 0
            ? (int) round((($safeCount + $expiringCount) / $activeCount) * 100)
            : 100;

        $totalUsages = FoodUsage::count();
        $totalWasted = FoodUsage::where('type', 'wasted')->count();
        $totalLoss = FoodUsage::where('type', 'wasted')->sum('estimated_cost');

        // 2. Katalog Terpusat dari config/segarin.php (sinkron 100% dengan halaman User)
        $catalogRecipes = config('segarin.recipes', []);
        $catalogTips = config('segarin.storage_tips', []);
        $catalogCategories = config('segarin.categories', []);

        $systemStats = [
            'total_users' => [
                'count' => $totalUsers,
                'title' => 'Total Pengguna',
                'description' => "{$regularUsers} Pengguna Keluarga, {$totalAdmins} Administrator",
                'badge' => 'Database Terdaftar',
            ],
            'total_inventory' => [
                'count' => $activeCount,
                'title' => 'Bahan Pangan Aktif',
                'description' => "{$safeCount} Aman, {$expiringCount} Segera Olah, {$expiredCount} Kedaluwarsa (dari {$totalInventory} riwayat)",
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

        $categoryCounts = $activeInventory
            ->groupBy(fn (FoodItem $item): string => FoodItem::normalizeCategory((string) $item->category))
            ->map(fn ($group): int => $group->count());

        $categories = collect($catalogCategories)->map(function (array $cat) use ($categoryCounts): array {
            $cat['items_count'] = (int) ($categoryCounts[$cat['name']] ?? 0);

            return $cat;
        })->all();

        $recipes = collect($catalogRecipes)->map(function (array $rec): array {
            return [
                'title' => $rec['title'],
                'category' => $rec['category'],
                'prep_time' => $rec['prep_time'],
                'difficulty' => $rec['difficulty'],
                'target_ingredients' => implode(', ', $rec['matched_ingredients'] ?? []),
            ];
        })->all();

        $storageTips = collect($catalogTips)->map(function (array $tip): array {
            return [
                'title' => $tip['title'],
                'target_category' => $tip['category_label'],
                'priority' => $tip['priority'] ?? 'Standar',
                'summary' => $tip['do'],
            ];
        })->all();

        // 3. Galeri Item Aktif & Hitungan Tab Filter yang Konsisten dengan Item di Galeri
        $galleryItems = FoodItem::with('user')->active()->orderBy('expiry_date', 'asc')->take(12)->get();

        $galleryCounts = [
            'all' => $galleryItems->count(),
            'safe' => $galleryItems->filter(fn (FoodItem $item): bool => $item->condition_status === 'safe')->count(),
            'expiring_soon' => $galleryItems->filter(fn (FoodItem $item): bool => $item->condition_status === 'expiring_soon')->count(),
            'expired' => $galleryItems->filter(fn (FoodItem $item): bool => $item->condition_status === 'expired')->count(),
        ];

        // 4. Data Pengguna dengan Pencarian & Paginasi
        $userSearch = trim((string) $request->query('user_search', ''));
        $users = User::withCount(['foodItems', 'usages'])
            ->when($userSearch !== '', function ($query) use ($userSearch) {
                $query->where(function ($sub) use ($userSearch) {
                    $sub->whereLike('name', "%{$userSearch}%")
                        ->orWhereLike('email', "%{$userSearch}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.dashboard', [
            'admin' => $request->user(),
            'systemStats' => $systemStats,
            'categories' => $categories,
            'recipes' => $recipes,
            'storageTips' => $storageTips,
            'galleryItems' => $galleryItems,
            'galleryCounts' => $galleryCounts,
            'users' => $users,
            'userSearch' => $userSearch,
            'safeCount' => $safeCount,
            'expiringCount' => $expiringCount,
            'expiredCount' => $expiredCount,
            'freshRate' => $freshRate,
            'activeCount' => $activeCount,
            'totalInventory' => $totalInventory,
            'totalUsages' => $totalUsages,
            'totalWasted' => $totalWasted,
            'totalLoss' => $totalLoss,
        ]);
    }

    /**
     * Ubah role pengguna (toggle admin / user).
     */
    public function toggleUserRole(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
        }

        $newRole = $user->role === 'admin' ? 'user' : 'admin';
        $user->forceFill(['role' => $newRole])->save();

        return back()->with('status', "Peran pengguna {$user->name} berhasil diubah menjadi ".strtoupper($newRole).'.');
    }

    /**
     * Hapus akun pengguna beserta foto inventaris terkait.
     */
    public function destroyUser(User $user, FoodPhotoStorageService $photoStorage): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $photoPaths = $user->foodItems()
            ->whereNotNull('photo_path')
            ->pluck('photo_path');

        foreach ($photoPaths as $path) {
            $photoStorage->delete($path);
        }

        $name = $user->name;
        $user->delete();

        return back()->with('status', "Pengguna {$name} berhasil dihapus dari sistem.");
    }
}
