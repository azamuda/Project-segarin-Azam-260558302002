<?php

use App\Livewire\User\InventoryManager;
use App\Models\FoodCategory;
use App\Models\FoodItem;
use App\Models\User;
use App\Services\CatalogService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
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

test('user can upload, view, replace, and remove food photo in inventory manager', function () {
    Storage::fake('public');
    config()->set('services.vercel.enabled', false);
    config()->set('services.supabase.url', null);
    config()->set('services.supabase.service_key', null);

    $user = User::factory()->create();
    $this->actingAs($user);

    $initialPhoto = UploadedFile::fake()->image('bayam-segar.jpg', 400, 300);

    Livewire::test(InventoryManager::class)
        ->call('openCreateModal')
        ->set('name', 'Bayam Merah Segar')
        ->set('itemCategory', 'Sayuran')
        ->set('itemStorage', 'Crisper Box')
        ->set('quantity', '2')
        ->set('unit', 'ikat')
        ->set('expiryDate', now()->addDays(4)->toDateString())
        ->set('photo', $initialPhoto)
        ->call('saveItem')
        ->assertHasNoErrors()
        ->assertDispatched('notify');

    $item = FoodItem::where('user_id', $user->id)
        ->where('name', 'Bayam Merah Segar')
        ->firstOrFail();

    expect($item->photo_path)->not->toBeNull()
        ->and($item->photo_path)->toStartWith('food-photos/')
        ->and($item->photo_url)->toBe('/storage/'.$item->photo_path);

    Storage::disk('public')->assertExists($item->photo_path);

    // Pastikan komponen merender tag img dengan photo_url yang jelas (bukan opacity-55 pudar)
    Livewire::test(InventoryManager::class)
        ->assertSee($item->photo_url)
        ->assertDontSee('opacity-55');

    // Pastikan fallback route /storage/food-photos/{filename} mengembalikan HTTP 200
    $filename = basename($item->photo_path);
    $this->get(route('storage.food-photos.show', ['filename' => $filename]))
        ->assertOk();

    // Hapus foto saat edit
    $oldPath = $item->photo_path;

    Livewire::test(InventoryManager::class)
        ->call('openEditModal', $item->id)
        ->call('removePhoto')
        ->call('saveItem')
        ->assertHasNoErrors();

    $item->refresh();
    expect($item->photo_path)->toBeNull()
        ->and($item->photo_url)->toBeNull();

    Storage::disk('public')->assertMissing($oldPath);
});

test('catalog service flushes cached catalog entries when category is created or updated', function () {
    $store = Cache::store('file');
    $store->put(CatalogService::CACHE_KEY_CATEGORIES, [['name' => 'Stale Cache']], 600);

    $category = FoodCategory::create([
        'name' => 'Kacang & Biji',
        'slug' => 'kacang-dan-biji',
        'icon' => '🥜',
        'default_storage' => 'Rak dapur',
        'avg_shelf_life' => '60 Hari',
        'status' => 'Aktif',
    ]);

    expect($store->get(CatalogService::CACHE_KEY_CATEGORIES))->toBeNull();

    $store->put(CatalogService::CACHE_KEY_CATEGORIES, [['name' => 'Stale Again']], 600);
    $category->update(['avg_shelf_life' => '90 Hari']);

    expect($store->get(CatalogService::CACHE_KEY_CATEGORIES))->toBeNull();
});
