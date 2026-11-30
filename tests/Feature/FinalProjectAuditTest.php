<?php

use App\Livewire\User\InventoryManager;
use App\Livewire\User\RecipeSuggestions;
use App\Livewire\User\ShoppingList;
use App\Models\FoodItem;
use App\Models\FoodUsage;
use App\Models\ShoppingItem;
use App\Models\User;
use App\Services\KitchenAiService;
use Livewire\Livewire;

test('user mass assignment protects role attribute from privilege escalation', function () {
    $user = User::create([
        'name' => 'Attacker Demo',
        'email' => 'attacker@example.com',
        'password' => bcrypt('password123'),
        'role' => 'admin',
    ]);

    $user->refresh();

    expect($user->role)->toBe('user')
        ->and($user->isAdmin())->toBeFalse();
});

test('kitchen ai local engine never recommends expired items when all inventory is expired', function () {
    $expiredItem = new FoodItem([
        'name' => 'Susu Basi',
        'category' => 'Susu dan produk olahan',
        'storage' => 'Kulkas',
        'quantity' => '1',
        'unit' => 'liter',
        'purchase_price' => 24000,
        'expiry_date' => now()->subDays(2),
        'status' => 'active',
    ]);

    $plan = app(KitchenAiService::class)->generateLocalPlan(collect([$expiredItem]));

    expect($plan['suggestions'])->toBeEmpty()
        ->and($plan['summary'])->toContain('kedaluwarsa');
});

test('cooking a recipe ignores expired items and only deducts non-expired active stock', function () {
    $user = User::factory()->create();

    $expiredMilk = FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Susu Sapi Lama',
        'category' => 'Susu dan produk olahan',
        'storage' => 'Kulkas',
        'quantity' => '1',
        'unit' => 'liter',
        'expiry_date' => now()->subDays(2)->toDateString(),
        'status' => 'active',
    ]);

    $freshMilk = FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Susu Sapi Segar',
        'category' => 'Susu dan produk olahan',
        'storage' => 'Kulkas',
        'quantity' => '1',
        'unit' => 'liter',
        'expiry_date' => now()->addDays(2)->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($user);

    Livewire::test(RecipeSuggestions::class)
        ->call('cookRecipe', ['Susu'], 'Roti Panggang Susu Kayu Manis')
        ->assertDispatched('notify');

    $expiredMilk->refresh();
    $freshMilk->refresh();

    expect($expiredMilk->status)->toBe('active')
        ->and($freshMilk->status)->toBe('consumed')
        ->and(FoodUsage::where('food_item_id', $freshMilk->id)->where('type', 'consumed')->exists())->toBeTrue();
});

test('inventory manager can send an item straight to shopping list for closed-loop restocking', function () {
    $user = User::factory()->create();

    $item = FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Telur Ayam Kampung',
        'category' => 'Telur & Protein',
        'storage' => 'Pantry Rak 2',
        'quantity' => '10',
        'unit' => 'butir',
        'expiry_date' => now()->addDays(10)->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($user);

    Livewire::test(InventoryManager::class)
        ->call('addToShoppingList', $item->id)
        ->assertDispatched('notify');

    expect(ShoppingItem::where('user_id', $user->id)->where('name', 'Telur Ayam Kampung')->where('quantity', '10 butir')->exists())->toBeTrue();
});

test('shopping list normalizes categories and sets category-aware shelf life when moving to inventory', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $shopItem = ShoppingItem::create([
        'user_id' => $user->id,
        'name' => 'Daging Sapi Sirloin',
        'category' => 'Daging & Unggas',
        'quantity' => '500 gram',
        'is_purchased' => true,
    ]);

    Livewire::test(ShoppingList::class)
        ->call('moveToInventory', $shopItem->id)
        ->assertDispatched('notify');

    $moved = FoodItem::where('user_id', $user->id)->where('name', 'Daging Sapi Sirloin')->first();

    expect($moved)->not->toBeNull()
        ->and($moved->category)->toBe('Daging')
        ->and($moved->storage)->toBe('Freezer')
        ->and($moved->days_remaining)->toBeGreaterThanOrEqual(29);
});

test('recipe suggestions reads search query parameter from URL', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('recipes', ['search' => 'Bayam']));
    $response->assertOk()
        ->assertSee('Tumis Sayur Hijau Bawang Gurih');
});

test('admin dashboard loads livewire/alpine scripts and displays accurate active inventory metrics', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create(['name' => "Sa'adah Putri"]);

    FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Wortel Segar',
        'category' => 'Sayuran',
        'storage' => 'Crisper Box',
        'quantity' => '2',
        'unit' => 'ikat',
        'expiry_date' => now()->addDays(5)->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($admin);

    $response = $this->get(route('admin.dashboard'));
    $response->assertOk()
        ->assertSee('livewire.js', false)
        ->assertSee('Aman (1)')
        ->assertSee('data-user-search=', false);
});
