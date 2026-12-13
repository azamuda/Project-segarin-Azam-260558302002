<?php

namespace Database\Seeders;

use App\Models\FoodItem;
use App\Models\FoodUsage;
use App\Models\ShoppingItem;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed database dengan akun percontohan User dan Admin serta data persediaan awal.
     */
    public function run(): void
    {
        // 1. Akun User Reguler (Keluarga)
        $user = User::updateOrCreate(
            ['email' => 'demo@segarin.id'],
            [
                'name' => 'Keluarga SegarIn',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        $user->forceFill(['role' => 'user'])->save();

        // 2. Akun Administrator
        $admin = User::updateOrCreate(
            ['email' => 'admin@segarin.id'],
            [
                'name' => 'Administrator SegarIn',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        $admin->forceFill(['role' => 'admin'])->save();

        // 3. Stok Makanan Awal untuk Akun Demo (menggunakan FoodItem::CATEGORIES & STORAGE_LOCATIONS resmi)
        FoodItem::where('user_id', $user->id)->delete();

        $sampleItems = [
            [
                'name' => 'Bayam Hijau Organik',
                'category' => 'Sayuran',
                'storage' => 'Kulkas Bawah',
                'quantity' => '2',
                'unit' => 'ikat',
                'purchase_price' => 12000,
                'purchase_date' => now()->subDays(2)->toDateString(),
                'expiry_date' => now()->addDays(1)->toDateString(),
                'status' => 'active',
                'notes' => 'Beli di pasar organik, daun segar.',
            ],
            [
                'name' => 'Daging Dada Ayam',
                'category' => 'Daging',
                'storage' => 'Freezer',
                'quantity' => '500',
                'unit' => 'gram',
                'purchase_price' => 35000,
                'purchase_date' => now()->subDays(3)->toDateString(),
                'expiry_date' => now()->addDays(20)->toDateString(),
                'status' => 'active',
                'notes' => 'Kemasan vakum beku.',
            ],
            [
                'name' => 'Susu Sapi Pasteurisasi',
                'category' => 'Susu dan produk olahan',
                'storage' => 'Pintu Kulkas',
                'quantity' => '1',
                'unit' => 'liter',
                'purchase_price' => 24000,
                'purchase_date' => now()->subDays(5)->toDateString(),
                'expiry_date' => now()->subDay()->toDateString(),
                'status' => 'active',
                'notes' => 'Sudah dibuka 3 hari lalu.',
            ],
            [
                'name' => 'Tomat Ceri Merah',
                'category' => 'Buah-buahan',
                'storage' => 'Crisper Box',
                'quantity' => '300',
                'unit' => 'gram',
                'purchase_price' => 15000,
                'purchase_date' => now()->subDays(2)->toDateString(),
                'expiry_date' => now()->addDays(2)->toDateString(),
                'status' => 'active',
                'notes' => 'Bagus untuk salad atau tumis.',
            ],
            [
                'name' => 'Telur Ayam Kampung',
                'category' => 'Telur & Protein',
                'storage' => 'Pantry Rak 2',
                'quantity' => '10',
                'unit' => 'butir',
                'purchase_price' => 28000,
                'purchase_date' => now()->subDays(4)->toDateString(),
                'expiry_date' => now()->addDays(14)->toDateString(),
                'status' => 'active',
                'notes' => 'Simpan di tempat kering dan sejuk.',
            ],
            [
                'name' => 'Wortel Brastagi',
                'category' => 'Sayuran',
                'storage' => 'Crisper Box',
                'quantity' => '4',
                'unit' => 'buah',
                'purchase_price' => 10000,
                'purchase_date' => now()->subDays(1)->toDateString(),
                'expiry_date' => now()->addDays(5)->toDateString(),
                'status' => 'active',
                'notes' => 'Segar dan manis.',
            ],
            [
                'name' => 'Ikan Salmon Fillet',
                'category' => 'Ikan',
                'storage' => 'Freezer',
                'quantity' => '250',
                'unit' => 'gram',
                'purchase_price' => 65000,
                'purchase_date' => now()->subDays(1)->toDateString(),
                'expiry_date' => now()->addDays(2)->toDateString(),
                'status' => 'active',
                'notes' => 'Perlu segera dipanggang besok.',
            ],
            [
                'name' => 'Yogurt Plain Greek',
                'category' => 'Susu dan produk olahan',
                'storage' => 'Kulkas',
                'quantity' => '1',
                'unit' => 'cup',
                'purchase_price' => 18000,
                'purchase_date' => now()->subDays(7)->toDateString(),
                'expiry_date' => now()->subDays(2)->toDateString(),
                'status' => 'active',
                'notes' => 'Cek aroma sebelum dikonsumsi.',
            ],
        ];

        $now = now();

        FoodItem::insert(array_map(
            fn (array $item): array => array_merge($item, [
                'user_id' => $user->id,
                'created_at' => $now,
                'updated_at' => $now,
            ]),
            $sampleItems
        ));

        // 4. Riwayat Penggunaan & Food Waste Awal
        FoodUsage::where('user_id', $user->id)->delete();

        $sampleUsages = [
            [
                'item_name' => 'Dada Ayam Fillet',
                'category' => 'Daging',
                'quantity' => '300',
                'unit' => 'gram',
                'type' => 'consumed',
                'reason' => 'Dimasak Sup Ayam Bening untuk makan malam',
                'estimated_cost' => 21000,
                'used_at' => now()->subDays(1),
            ],
            [
                'item_name' => 'Buncis Baby Organik',
                'category' => 'Sayuran',
                'quantity' => '1',
                'unit' => 'pack',
                'type' => 'consumed',
                'reason' => 'Ditumis bersama bawang putih kilat',
                'estimated_cost' => 8500,
                'used_at' => now()->subDays(2),
            ],
            [
                'item_name' => 'Roti Tawar Gandum',
                'category' => 'Makanan kemasan',
                'quantity' => '3',
                'unit' => 'lembar',
                'type' => 'wasted',
                'reason' => 'Berjamur karena terlewat di pojok rak',
                'estimated_cost' => 6000,
                'used_at' => now()->subDays(3),
            ],
            [
                'item_name' => 'Tahu Sutra Putih',
                'category' => 'Telur & Protein',
                'quantity' => '1',
                'unit' => 'kotak',
                'type' => 'consumed',
                'reason' => 'Goreng tepung krispi camilan sore',
                'estimated_cost' => 7000,
                'used_at' => now()->subDays(4),
            ],
            [
                'item_name' => 'Sawi Hijau',
                'category' => 'Sayuran',
                'quantity' => '1',
                'unit' => 'ikat',
                'type' => 'wasted',
                'reason' => 'Membusuk di crisper box kulkas bawah',
                'estimated_cost' => 5000,
                'used_at' => now()->subDays(6),
            ],
        ];

        FoodUsage::insert(array_map(
            fn (array $usage): array => array_merge($usage, [
                'user_id' => $user->id,
                'created_at' => $now,
                'updated_at' => $now,
            ]),
            $sampleUsages
        ));

        // 5. Daftar Belanja Awal
        ShoppingItem::where('user_id', $user->id)->delete();

        $sampleShopping = [
            ['name' => 'Bawang Putih Kating', 'category' => 'Bumbu dapur', 'quantity' => '250 gram', 'is_purchased' => false, 'purchased_at' => null],
            ['name' => 'Minyak Kelapa Murni', 'category' => 'Bumbu dapur', 'quantity' => '1 liter', 'is_purchased' => false, 'purchased_at' => null],
            ['name' => 'Kecap Asin Jepang', 'category' => 'Bumbu dapur', 'quantity' => '1 botol', 'is_purchased' => true, 'purchased_at' => now()->subDay()],
            ['name' => 'Roti Gandum Utuh', 'category' => 'Makanan kemasan', 'quantity' => '1 pack', 'is_purchased' => false, 'purchased_at' => null],
        ];

        ShoppingItem::insert(array_map(
            fn (array $shop): array => array_merge($shop, [
                'user_id' => $user->id,
                'created_at' => $now,
                'updated_at' => $now,
            ]),
            $sampleShopping
        ));

        $this->call([
            FoodCategorySeeder::class,
            CuratedRecipeSeeder::class,
            StorageTipSeeder::class,
        ]);
    }
}
