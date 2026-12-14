<?php

use App\Livewire\User\InventoryManager;
use App\Models\FoodItem;
use App\Models\User;
use Livewire\Livewire;

test('authenticated user can view inventory and food items', function () {
    $user = User::factory()->create();

    FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Wortel Organik',
        'category' => 'Sayuran',
        'storage' => 'Crisper Box',
        'quantity' => '500',
        'unit' => 'gram',
        'expiry_date' => now()->addDays(5)->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($user);

    Livewire::test(InventoryManager::class)
        ->assertSee('Wortel Organik')
        ->assertSee('Sayuran')
        ->assertSee('Crisper Box');
});

test('user can add new food item through inventory manager', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(InventoryManager::class)
        ->set('name', 'Bayam Segar')
        ->set('itemCategory', 'Sayuran')
        ->set('itemStorage', 'Kulkas Bawah')
        ->set('quantity', '2')
        ->set('unit', 'ikat')
        ->set('expiryDate', now()->addDays(3)->toDateString())
        ->call('saveItem')
        ->assertDispatched('notify');

    expect(FoodItem::where('user_id', $user->id)->where('name', 'Bayam Segar')->exists())->toBeTrue();
});

test('user can mark item as consumed in inventory', function () {
    $user = User::factory()->create();

    $item = FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Dada Ayam Fillet',
        'category' => 'Daging & Unggas',
        'storage' => 'Freezer Utama',
        'quantity' => '500',
        'unit' => 'gram',
        'expiry_date' => now()->addDays(10)->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($user);

    Livewire::test(InventoryManager::class)
        ->call('markAsConsumed', $item->id)
        ->assertDispatched('notify');

    $item->refresh();
    expect($item->status)->toBe('consumed')
        ->and($item->consumed_at)->not->toBeNull();
});

test('user can reset filters and use expiry preset in inventory manager', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(InventoryManager::class)
        ->set('search', 'Bayam')
        ->set('category', 'Sayuran')
        ->set('statusFilter', 'expiring_soon')
        ->call('resetFilters')
        ->assertSet('search', '')
        ->assertSet('category', 'all')
        ->assertSet('statusFilter', 'all')
        ->set('purchaseDate', '2026-11-25')
        ->call('setExpiryPreset', 7)
        ->assertSet('expiryDate', '2026-12-02');
});

test('user can partially consume item using comma decimal and avoid float drift', function () {
    $user = User::factory()->create();

    $item = FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Gula Pasir',
        'category' => 'Bumbu dapur',
        'storage' => 'Rak dapur',
        'quantity' => '1.1',
        'unit' => 'kg',
        'purchase_price' => 18000,
        'expiry_date' => now()->addDays(30)->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($user);

    Livewire::test(InventoryManager::class)
        ->call('openConsumeModal', $item->id)
        ->set('consumeMode', 'partial')
        ->set('consumeAmount', '0,1')
        ->call('confirmConsume')
        ->assertHasNoErrors()
        ->assertDispatched('notify');

    $item->refresh();
    expect($item->status)->toBe('active')
        ->and($item->quantity)->toBe('1');
});
