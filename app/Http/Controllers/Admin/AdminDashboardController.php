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
        $activeInventory = FoodItem::where('status', 'active')->get();

        $safeCount = $activeInventory->filter(fn ($item) => $item->days_remaining > 3)->count();
        $expiringCount = $activeInventory->filter(fn ($item) => $item->days_remaining >= 0 && $item->days_remaining <= 3)->count();
        $expiredCount = $activeInventory->filter(fn ($item) => $item->days_remaining < 0)->count();
        $activeCount = $activeInventory->count();
        $freshRate = $activeCount > 0
            ? (int) round((($safeCount + $expiringCount) / $activeCount) * 100)
            : 100;

        $totalUsages = FoodUsage::count();
        $totalWasted = FoodUsage::where('type', 'wasted')->count();
        $totalLoss = FoodUsage::where('type', 'wasted')->sum('estimated_cost');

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
                'count' => 8,
                'title' => 'Resep Olahan Cerdas',
                'description' => 'Panduan olahan anti-food-waste terverifikasi',
                'badge' => 'Kurasi Admin',
            ],
            'storage_tips' => [
                'count' => 7,
                'title' => 'Panduan Preservasi',
                'description' => 'Pedoman penyimpanan di kulkas, freezer & pantry',
                'badge' => 'Edukasi Terbit',
            ],
        ];

        // 2. Data Manajemen Kategori Bahan Makanan (hitung dari stok aktif)
        $categories = [
            [
                'id' => 1,
                'name' => 'Sayuran',
                'slug' => 'sayuran',
                'icon' => '🥬',
                'items_count' => FoodItem::where('status', 'active')->whereLike('category', '%Sayur%')->count(),
                'default_storage' => 'Kulkas Bawah / Crisper Box',
                'avg_shelf_life' => '4 - 7 Hari',
                'status' => 'Aktif',
            ],
            [
                'id' => 2,
                'name' => 'Buah-buahan',
                'slug' => 'buah',
                'icon' => '🍎',
                'items_count' => FoodItem::where('status', 'active')->whereLike('category', '%Buah%')->count(),
                'default_storage' => 'Crisper Box / Suhu Ruang',
                'avg_shelf_life' => '5 - 10 Hari',
                'status' => 'Aktif',
            ],
            [
                'id' => 3,
                'name' => 'Daging & Ikan',
                'slug' => 'daging',
                'icon' => '🥩',
                'items_count' => FoodItem::where('status', 'active')->where(function ($q) {
                    $q->whereLike('category', '%Daging%')->orWhereLike('category', '%Ikan%');
                })->count(),
                'default_storage' => 'Freezer (-18°C)',
                'avg_shelf_life' => '1 - 3 Bulan',
                'status' => 'Aktif',
            ],
            [
                'id' => 4,
                'name' => 'Susu dan produk olahan',
                'slug' => 'susu',
                'icon' => '🥛',
                'items_count' => FoodItem::where('status', 'active')->whereLike('category', '%Susu%')->count(),
                'default_storage' => 'Rak Tengah Kulkas (1-4°C)',
                'avg_shelf_life' => '5 - 14 Hari',
                'status' => 'Aktif',
            ],
            [
                'id' => 5,
                'name' => 'Telur & Protein',
                'slug' => 'protein',
                'icon' => '🥚',
                'items_count' => FoodItem::where('status', 'active')->where(function ($q) {
                    $q->whereLike('category', '%Telur%')->orWhereLike('category', '%Protein%');
                })->count(),
                'default_storage' => 'Pantry Rak 2 / Rak Sejuk',
                'avg_shelf_life' => '14 - 21 Hari',
                'status' => 'Aktif',
            ],
            [
                'id' => 6,
                'name' => 'Bumbu dapur',
                'slug' => 'bumbu',
                'icon' => '🧄',
                'items_count' => FoodItem::where('status', 'active')->whereLike('category', '%Bumbu%')->count(),
                'default_storage' => 'Rak dapur / Wadah Kedap',
                'avg_shelf_life' => '30 - 90 Hari',
                'status' => 'Aktif',
            ],
        ];

        // 3. Resep Unggulan
        $recipes = [
            [
                'title' => 'Tumis Bayam Bawang Putih Kilat',
                'category' => 'Sayuran',
                'prep_time' => '10 Menit',
                'difficulty' => 'Mudah',
                'target_ingredients' => 'Bayam Hijau, Bawang Putih',
            ],
            [
                'title' => 'Sup Dada Ayam Sayur Bening',
                'category' => 'Daging',
                'prep_time' => '25 Menit',
                'difficulty' => 'Sedang',
                'target_ingredients' => 'Dada Ayam, Wortel',
            ],
            [
                'title' => 'Sambal Tomat Ceri Goreng',
                'category' => 'Buah & Bumbu',
                'prep_time' => '15 Menit',
                'difficulty' => 'Mudah',
                'target_ingredients' => 'Tomat Ceri, Cabai Rawit',
            ],
            [
                'title' => 'Orak-Arik Telur Sayur Praktis',
                'category' => 'Telur & Protein',
                'prep_time' => '12 Menit',
                'difficulty' => 'Mudah',
                'target_ingredients' => 'Telur Ayam, Wortel Parut',
            ],
        ];

        // 4. Tips Penyimpanan Terkurasi
        $storageTips = [
            [
                'title' => 'Bungkus Sayuran Daun dengan Tisu Dapur',
                'target_category' => 'Sayuran',
                'priority' => 'Tinggi',
                'summary' => 'Serap kelembapan berlebih di Crisper Box agar daun hijau tidak cepat berlendir.',
            ],
            [
                'title' => 'Pisahkan Buah Penghasil Gas Etilen',
                'target_category' => 'Buah-buahan',
                'priority' => 'Penting',
                'summary' => 'Jauhkan pisang dan apel dari sayuran hijau untuk mencegah pelayuan dini.',
            ],
            [
                'title' => 'Portioning Daging Sebelum Masuk Freezer',
                'target_category' => 'Daging & Ikan',
                'priority' => 'Sangat Penting',
                'summary' => 'Bagi daging ke porsi sekali masak agar tidak mencairkan-membekukan ulang stok.',
            ],
            [
                'title' => 'Jangan Simpan Susu di Pintu Kulkas',
                'target_category' => 'Susu dan produk olahan',
                'priority' => 'Standar',
                'summary' => 'Taruh produk susu di rak tengah bersuhu stabil (1–4°C), bukan di pintu kulkas.',
            ],
        ];

        // 5. Sample Item Aktif Seluruh Platform untuk Galeri
        $galleryItems = FoodItem::with('user')->where('status', 'active')->orderBy('expiry_date', 'asc')->take(12)->get();

        // 6. Data Pengguna
        $users = User::withCount(['foodItems', 'usages'])->latest()->get();

        return view('admin.dashboard', [
            'admin' => $request->user(),
            'systemStats' => $systemStats,
            'categories' => $categories,
            'recipes' => $recipes,
            'storageTips' => $storageTips,
            'galleryItems' => $galleryItems,
            'users' => $users,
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
