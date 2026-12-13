<?php

use App\Models\FoodItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('food item accessors compute days_remaining, condition_status, and status_label accurately', function () {
    $expired = new FoodItem(['expiry_date' => now()->subDays(2)->toDateString()]);
    $today = new FoodItem(['expiry_date' => now()->toDateString()]);
    $tomorrow = new FoodItem(['expiry_date' => now()->addDay()->toDateString()]);
    $soon = new FoodItem(['expiry_date' => now()->addDays(FoodItem::EXPIRING_SOON_DAYS)->toDateString()]);
    $safe = new FoodItem(['expiry_date' => now()->addDays(FoodItem::EXPIRING_SOON_DAYS + 4)->toDateString()]);

    expect($expired->days_remaining)->toBe(-2)
        ->and($expired->condition_status)->toBe('expired')
        ->and($expired->status_label)->toBe('Kedaluwarsa 2 hari lalu')
        ->and($today->days_remaining)->toBe(0)
        ->and($today->condition_status)->toBe('expiring_soon')
        ->and($today->status_label)->toBe('Kedaluwarsa Hari Ini!')
        ->and($tomorrow->days_remaining)->toBe(1)
        ->and($tomorrow->condition_status)->toBe('expiring_soon')
        ->and($tomorrow->status_label)->toBe('Besok Kedaluwarsa')
        ->and($soon->days_remaining)->toBe(FoodItem::EXPIRING_SOON_DAYS)
        ->and($soon->condition_status)->toBe('expiring_soon')
        ->and($soon->status_label)->toBe('Segera Olah ('.FoodItem::EXPIRING_SOON_DAYS.' hari lagi)')
        ->and($safe->days_remaining)->toBe(FoodItem::EXPIRING_SOON_DAYS + 4)
        ->and($safe->condition_status)->toBe('safe')
        ->and($safe->status_label)->toBe('Aman ('.(FoodItem::EXPIRING_SOON_DAYS + 4).' hari lagi)');
});

test('food item normalizeCategory maps legacy aliases and official categories accurately', function () {
    expect(FoodItem::normalizeCategory('Sayuran'))->toBe('Sayuran')
        ->and(FoodItem::normalizeCategory('Daging & Unggas'))->toBe('Daging')
        ->and(FoodItem::normalizeCategory('Seafood Segar'))->toBe('Ikan')
        ->and(FoodItem::normalizeCategory('Keju Cheddar'))->toBe('Susu dan produk olahan')
        ->and(FoodItem::normalizeCategory('Tahu & Tempe'))->toBe('Telur & Protein')
        ->and(FoodItem::normalizeCategory('Rempah Dapur'))->toBe('Bumbu dapur')
        ->and(FoodItem::normalizeCategory('Roti Tawar'))->toBe('Makanan kemasan')
        ->and(FoodItem::normalizeCategory('Kategori Tidak Dikenal'))->toBe('Lainnya');
});

test('food item query scopes filter active, expired, expiringSoon, and safe records accurately', function () {
    $user = User::factory()->create();

    $expired = FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Susu Basi',
        'category' => 'Susu dan produk olahan',
        'storage' => 'Kulkas',
        'quantity' => '1',
        'unit' => 'liter',
        'expiry_date' => now()->subDay()->toDateString(),
        'status' => 'active',
    ]);

    $soon = FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Bayam Segar',
        'category' => 'Sayuran',
        'storage' => 'Crisper Box',
        'quantity' => '1',
        'unit' => 'ikat',
        'expiry_date' => now()->addDays(2)->toDateString(),
        'status' => 'active',
    ]);

    $safe = FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Beras Organik',
        'category' => 'Makanan kemasan',
        'storage' => 'Rak dapur',
        'quantity' => '5',
        'unit' => 'kg',
        'expiry_date' => now()->addDays(30)->toDateString(),
        'status' => 'active',
    ]);

    FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Ayam Sudah Dimasak',
        'category' => 'Daging',
        'storage' => 'Freezer',
        'quantity' => '1',
        'unit' => 'kg',
        'expiry_date' => now()->addDays(5)->toDateString(),
        'status' => 'consumed',
    ]);

    expect(FoodItem::active()->count())->toBe(3)
        ->and(FoodItem::active()->expired()->pluck('id')->all())->toBe([$expired->id])
        ->and(FoodItem::active()->expiringSoon()->pluck('id')->all())->toBe([$soon->id])
        ->and(FoodItem::active()->safe()->pluck('id')->all())->toBe([$safe->id]);
});

test('food item and food usage store numeric decimal quantities accurately and support sql sum', function () {
    $user = User::factory()->create();

    $itemA = FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Gula Pasir',
        'category' => 'Bumbu dapur',
        'storage' => 'Rak dapur',
        'quantity' => '1,5',
        'unit' => 'kg',
        'expiry_date' => now()->addDays(20)->toDateString(),
        'status' => 'active',
    ]);

    $itemB = FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Tepung Terigu',
        'category' => 'Bumbu dapur',
        'storage' => 'Rak dapur',
        'quantity' => '0.25',
        'unit' => 'kg',
        'expiry_date' => now()->addDays(20)->toDateString(),
        'status' => 'active',
    ]);

    expect($itemA->quantity)->toBe('1.5')
        ->and($itemB->quantity)->toBe('0.25')
        ->and((float) FoodItem::where('user_id', $user->id)->sum('quantity'))->toBe(1.75);
});
