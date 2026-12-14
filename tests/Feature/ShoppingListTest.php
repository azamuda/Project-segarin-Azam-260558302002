<?php

use App\Livewire\User\ShoppingList;
use App\Models\FoodCategory;
use App\Models\FoodItem;
use App\Models\ShoppingItem;
use App\Models\User;
use Livewire\Livewire;

test('user can view and add shopping items', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(ShoppingList::class)
        ->set('name', 'Bawang Merah')
        ->set('quantity', '250 gram')
        ->set('category', 'Bumbu dapur')
        ->call('addItem')
        ->assertDispatched('notify');

    expect(ShoppingItem::where('user_id', $user->id)->where('name', 'Bawang Merah')->exists())->toBeTrue();
});

test('user can toggle shopping item purchased status', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $item = ShoppingItem::create([
        'user_id' => $user->id,
        'name' => 'Susu UHT',
        'category' => 'Produk Susu',
        'quantity' => '1 liter',
        'is_purchased' => false,
    ]);

    Livewire::test(ShoppingList::class)
        ->call('toggleItem', $item->id);

    $item->refresh();
    expect($item->is_purchased)->toBeTrue()
        ->and($item->purchased_at)->not->toBeNull();
});

test('user can move purchased shopping item to inventory', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $shopItem = ShoppingItem::create([
        'user_id' => $user->id,
        'name' => 'Tomat Segar',
        'category' => 'Buah & Sayur',
        'quantity' => '1 kg',
        'is_purchased' => true,
    ]);

    Livewire::test(ShoppingList::class)
        ->call('moveToInventory', $shopItem->id)
        ->assertDispatched('notify');

    expect(ShoppingItem::find($shopItem->id))->toBeNull()
        ->and(FoodItem::where('user_id', $user->id)->where('name', 'Tomat Segar')->exists())->toBeTrue();

    $moved = FoodItem::where('user_id', $user->id)->where('name', 'Tomat Segar')->first();
    expect($moved->quantity)->toBe('1')
        ->and($moved->unit)->toBe('kg');
});

test('user can move all purchased shopping items to inventory at once', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    ShoppingItem::create([
        'user_id' => $user->id,
        'name' => 'Bayam Hijau',
        'category' => 'Sayuran',
        'quantity' => '2 ikat',
        'is_purchased' => true,
    ]);

    ShoppingItem::create([
        'user_id' => $user->id,
        'name' => 'Ikan Salmon',
        'category' => 'Ikan',
        'quantity' => '500 gram',
        'is_purchased' => true,
    ]);

    ShoppingItem::create([
        'user_id' => $user->id,
        'name' => 'Garam Dapur',
        'category' => 'Bumbu dapur',
        'quantity' => '1 bungkus',
        'is_purchased' => false,
    ]);

    Livewire::test(ShoppingList::class)
        ->call('moveAllPurchasedToInventory')
        ->assertDispatched('notify');

    expect(ShoppingItem::where('user_id', $user->id)->count())->toBe(1)
        ->and(FoodItem::where('user_id', $user->id)->where('name', 'Bayam Hijau')->value('storage'))->toBe('Crisper Box')
        ->and(FoodItem::where('user_id', $user->id)->where('name', 'Ikan Salmon')->value('storage'))->toBe('Freezer');
});

test('transferring shopping item truncates overly long unit and preserves custom admin category', function () {
    $user = User::factory()->create();
    FoodCategory::create([
        'name' => 'Umbi-umbian',
        'slug' => 'umbi-umbian',
        'icon' => '🥔',
        'default_storage' => 'Rak dapur',
        'avg_shelf_life' => '14 Hari',
        'status' => 'Aktif',
    ]);

    $this->actingAs($user);

    $shopItem = ShoppingItem::create([
        'user_id' => $user->id,
        'name' => 'Ubi Cilembu',
        'category' => 'Umbi-umbian',
        'quantity' => '2 bungkus_sangat_panjang_melebihi_batas_kolom',
        'is_purchased' => true,
    ]);

    Livewire::test(ShoppingList::class)
        ->call('moveToInventory', $shopItem->id)
        ->assertDispatched('notify');

    $moved = FoodItem::where('user_id', $user->id)->where('name', 'Ubi Cilembu')->first();

    expect($moved)->not->toBeNull()
        ->and(mb_strlen($moved->unit))->toBeLessThanOrEqual(20)
        ->and($moved->category)->toBe('Umbi-umbian');
});

test('batch move all purchased items preserves custom categories in atomic transaction', function () {
    $user = User::factory()->create();
    FoodCategory::create([
        'name' => 'Kacang-kacangan',
        'slug' => 'kacang-kacangan',
        'icon' => '🥜',
        'default_storage' => 'Rak dapur',
        'avg_shelf_life' => '30 Hari',
        'status' => 'Aktif',
    ]);

    $this->actingAs($user);

    ShoppingItem::create([
        'user_id' => $user->id,
        'name' => 'Kacang Tanah',
        'category' => 'Kacang-kacangan',
        'quantity' => '500 gram',
        'is_purchased' => true,
    ]);

    ShoppingItem::create([
        'user_id' => $user->id,
        'name' => 'Tahu Putih',
        'category' => 'Protein',
        'quantity' => '3 kotak_besar_keluarga_spesial',
        'is_purchased' => true,
    ]);

    ShoppingItem::create([
        'user_id' => $user->id,
        'name' => 'Gula Merah',
        'category' => 'Bumbu dapur',
        'quantity' => '250 gram',
        'is_purchased' => false,
    ]);

    Livewire::test(ShoppingList::class)
        ->call('moveAllPurchasedToInventory')
        ->assertDispatched('notify');

    expect(ShoppingItem::where('user_id', $user->id)->count())->toBe(1)
        ->and(FoodItem::where('user_id', $user->id)->where('name', 'Kacang Tanah')->value('category'))->toBe('Kacang-kacangan')
        ->and(mb_strlen((string) FoodItem::where('user_id', $user->id)->where('name', 'Tahu Putih')->value('unit')))->toBeLessThanOrEqual(20);
});
