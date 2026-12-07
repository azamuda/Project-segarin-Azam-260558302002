<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\User\InventoryManager;
use App\Livewire\User\RecipeSuggestions;
use App\Livewire\User\ShoppingList;
use App\Livewire\User\UsageHistory;
use App\Models\FoodItem;
use App\Models\FoodUsage;
use App\Models\ShoppingItem;
use App\Models\User;
use App\Services\KitchenAiService;
use Illuminate\Support\Facades\Storage;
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

test('inventory manager accepts empty purchase price and ignores duplicate mark as consumed calls', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(InventoryManager::class)
        ->set('name', 'Kangkung Segar')
        ->set('itemCategory', 'Sayuran')
        ->set('itemStorage', 'Crisper Box')
        ->set('quantity', '1')
        ->set('unit', 'ikat')
        ->set('purchasePrice', '')
        ->set('expiryDate', now()->addDays(2)->toDateString())
        ->call('saveItem')
        ->assertHasNoErrors()
        ->assertDispatched('notify');

    $item = FoodItem::where('user_id', $user->id)->where('name', 'Kangkung Segar')->first();
    expect($item)->not->toBeNull()
        ->and((float) $item->purchase_price)->toBe(0.0);

    Livewire::test(InventoryManager::class)
        ->call('markAsConsumed', $item->id)
        ->call('markAsConsumed', $item->id);

    expect(FoodUsage::where('food_item_id', $item->id)->count())->toBe(1);
});

test('usage history ignores cross-tenant food item id and accepts empty estimated cost', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $foreignItem = FoodItem::create([
        'user_id' => $owner->id,
        'name' => 'Ikan Kakap Pemilik Lain',
        'category' => 'Ikan',
        'storage' => 'Freezer',
        'quantity' => '1',
        'unit' => 'ekor',
        'expiry_date' => now()->addDays(4)->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($otherUser);

    Livewire::test(UsageHistory::class)
        ->set('selectedFoodItemId', $foreignItem->id)
        ->set('itemName', 'Catatan Mandiri')
        ->set('category', 'Ikan')
        ->set('quantity', '1')
        ->set('unit', 'porsi')
        ->set('type', 'consumed')
        ->set('estimatedCost', '')
        ->set('usedDate', now()->toDateString())
        ->call('saveUsage')
        ->assertHasNoErrors()
        ->assertDispatched('notify');

    $foreignItem->refresh();
    $usage = FoodUsage::where('user_id', $otherUser->id)->where('item_name', 'Catatan Mandiri')->first();

    expect($foreignItem->status)->toBe('active')
        ->and($usage)->not->toBeNull()
        ->and($usage->food_item_id)->toBeNull()
        ->and((float) $usage->estimated_cost)->toBe(0.0);
});

test('recipe suggestions excludes expired food items from available or expiring badges', function () {
    $user = User::factory()->create();

    FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Bayam Kedaluwarsa',
        'category' => 'Sayuran',
        'storage' => 'Crisper Box',
        'quantity' => '1',
        'unit' => 'ikat',
        'expiry_date' => now()->subDays(2)->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($user);

    $response = $this->get(route('recipes'));
    $response->assertOk()
        ->assertDontSee('Prioritas Bahan Hampir Basi')
        ->assertDontSee('Bahan Tersedia di Dapur');
});

test('shopping list resolves default storage from normalized category when moving to inventory', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $shopItem = ShoppingItem::create([
        'user_id' => $user->id,
        'name' => 'Keju Cheddar',
        'category' => 'Keju',
        'quantity' => '1 blok',
        'is_purchased' => true,
    ]);

    Livewire::test(ShoppingList::class)
        ->call('moveToInventory', $shopItem->id)
        ->assertDispatched('notify');

    $moved = FoodItem::where('user_id', $user->id)->where('name', 'Keju Cheddar')->first();

    expect($moved)->not->toBeNull()
        ->and($moved->category)->toBe('Susu dan produk olahan')
        ->and($moved->storage)->toBe('Kulkas');
});

test('register and login normalize mixed-case email addresses consistently', function () {
    Livewire::test(Register::class)
        ->set('name', 'Keluarga Kapital')
        ->set('email', '  Keluarga.Kapital@Example.COM ')
        ->set('password', 'password123')
        ->set('password_confirmation', 'password123')
        ->call('register')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard'));

    $user = User::where('email', 'keluarga.kapital@example.com')->first();
    expect($user)->not->toBeNull();

    auth()->logout();

    Livewire::test(Login::class)
        ->set('email', 'KELUARGA.KAPITAL@EXAMPLE.COM')
        ->set('password', 'password123')
        ->call('authenticate')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('admin dashboard escapes apostrophe user names in delete confirmation and deletes user food photos', function () {
    Storage::fake('public');
    config()->set('services.supabase.url', null);
    config()->set('services.supabase.service_key', null);

    $admin = User::factory()->admin()->create();
    $targetUser = User::factory()->create(['name' => "Sa'adah Putri"]);

    Storage::disk('public')->put('food-photos/test-saadah.jpg', 'fake-image-content');

    FoodItem::create([
        'user_id' => $targetUser->id,
        'name' => 'Wortel Segar',
        'photo_path' => 'food-photos/test-saadah.jpg',
        'category' => 'Sayuran',
        'storage' => 'Crisper Box',
        'quantity' => '2',
        'unit' => 'ikat',
        'expiry_date' => now()->addDays(5)->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($admin);

    $this->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('data-confirm="Hapus pengguna Sa&#039;adah Putri beserta seluruh data stoknya?"', false)
        ->assertSee('onsubmit="return confirm(this.dataset.confirm);"', false);

    $this->delete(route('admin.users.destroy', $targetUser))
        ->assertRedirect();

    expect(User::find($targetUser->id))->toBeNull();
    Storage::disk('public')->assertMissing('food-photos/test-saadah.jpg');
});
