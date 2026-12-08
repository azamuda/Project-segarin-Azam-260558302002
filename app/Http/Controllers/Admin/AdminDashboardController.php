<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CuratedRecipe;
use App\Models\FoodItem;
use App\Models\FoodUsage;
use App\Models\StorageTip;
use App\Models\User;
use App\Services\CatalogService;
use App\Services\FoodPhotoStorageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminDashboardController extends Controller
{
    /**
     * Tampilkan antarmuka Dashboard Administrator SegarIn.
     */
    public function index(Request $request, CatalogService $catalogService): View
    {
        // 1. Statistik Nyata dari Database
        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $regularUsers = User::where('role', 'user')->count();

        $totalInventory = FoodItem::count();
        $activeCount = FoodItem::active()->count();
        $safeCount = FoodItem::active()->safe()->count();
        $expiringCount = FoodItem::active()->expiringSoon()->count();
        $expiredCount = FoodItem::active()->expired()->count();
        $freshRate = $activeCount > 0
            ? (int) round((($safeCount + $expiringCount) / $activeCount) * 100)
            : 100;

        $totalUsages = FoodUsage::count();
        $totalWasted = FoodUsage::where('type', 'wasted')->count();
        $totalLoss = FoodUsage::where('type', 'wasted')->sum('estimated_cost');

        // 2. Katalog Dinamis dari Database (sinkron 100% dengan halaman User)
        $catalogRecipes = $catalogService->getRecipes();
        $catalogTips = $catalogService->getStorageTips();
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

        $categoryCounts = [];
        $rawCategoryTotals = FoodItem::active()
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->get();

        foreach ($rawCategoryTotals as $row) {
            $normalized = FoodItem::normalizeCategory((string) $row->category);
            $categoryCounts[$normalized] = ($categoryCounts[$normalized] ?? 0) + (int) $row->total;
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

        // 3. Galeri Item Aktif & Hitungan Tab Filter yang Konsisten dengan Item di Galeri
        $galleryItems = FoodItem::with('user')->active()->orderBy('expiry_date', 'asc')->take(12)->get();

        $galleryCounts = [
            'all' => $galleryItems->count(),
            'safe' => $galleryItems->filter(fn (FoodItem $item): bool => $item->condition_status === 'safe')->count(),
            'expiring_soon' => $galleryItems->filter(fn (FoodItem $item): bool => $item->condition_status === 'expiring_soon')->count(),
            'expired' => $galleryItems->filter(fn (FoodItem $item): bool => $item->condition_status === 'expired')->count(),
        ];

        // 4. Data Pengguna dengan Pencarian & Paginasi
        $userSearch = mb_substr(trim((string) $request->query('user_search', '')), 0, 100);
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
            'tipCategories' => StorageTip::CATEGORY_LABELS,
            'tipPriorities' => StorageTip::PRIORITIES,
            'recipeDifficulties' => CuratedRecipe::DIFFICULTIES,
        ]);
    }

    /**
     * Ubah role pengguna (toggle admin / user).
     */
    public function toggleUserRole(Request $request, User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
        }

        $previousRole = $user->role;
        $newRole = $previousRole === 'admin' ? 'user' : 'admin';

        $user->forceFill([
            'role' => $newRole,
            'remember_token' => Str::random(60),
        ])->save();

        if ($newRole === 'user') {
            $this->invalidateUserSessions($user->id);
        }

        Log::info('Admin updated user role', [
            'admin_id' => auth()->id(),
            'target_user_id' => $user->id,
            'from_role' => $previousRole,
            'to_role' => $newRole,
            'ip' => $request->ip(),
        ]);

        return back()->with('status', "Peran pengguna {$user->name} berhasil diubah menjadi ".strtoupper($newRole).'.');
    }

    /**
     * Hapus akun pengguna beserta foto inventaris terkait.
     */
    public function destroyUser(Request $request, User $user, FoodPhotoStorageService $photoStorage): RedirectResponse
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

        $targetId = $user->id;
        $name = $user->name;

        $this->invalidateUserSessions($targetId);
        $user->delete();

        Log::info('Admin deleted user account', [
            'admin_id' => auth()->id(),
            'target_user_id' => $targetId,
            'ip' => $request->ip(),
        ]);

        return back()->with('status', "Pengguna {$name} berhasil dihapus dari sistem.");
    }

    /**
     * Hapus sesi database aktif milik pengguna yang dicabut aksesnya atau dihapus.
     */
    private function invalidateUserSessions(int $userId): void
    {
        $sessionTable = (string) config('session.table', 'sessions');

        if (Schema::hasTable($sessionTable)) {
            DB::table($sessionTable)->where('user_id', $userId)->delete();
        }
    }
}
