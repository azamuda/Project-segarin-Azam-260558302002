<?php

use App\Livewire\User\InventoryManager;
use App\Livewire\User\UsageHistory;
use App\Models\FoodItem;
use App\Models\FoodUsage;
use App\Models\User;
use App\Services\FoodPhotoStorageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

test('inventory and usage history search work case-insensitively', function () {
    $user = User::factory()->create();

    FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Bayam Hijau Organik',
        'category' => 'Sayuran',
        'storage' => 'Kulkas Bawah',
        'quantity' => '2',
        'unit' => 'ikat',
        'expiry_date' => now()->addDays(4)->toDateString(),
        'status' => 'active',
    ]);

    FoodUsage::create([
        'user_id' => $user->id,
        'item_name' => 'Dada Ayam Fillet',
        'category' => 'Daging',
        'quantity' => '500',
        'unit' => 'gram',
        'type' => 'consumed',
        'reason' => 'Dimasak sup',
        'estimated_cost' => 30000,
        'used_at' => now(),
    ]);

    $this->actingAs($user);

    Livewire::test(InventoryManager::class)
        ->set('search', 'bayam')
        ->assertSee('Bayam Hijau Organik');

    Livewire::test(UsageHistory::class)
        ->set('search', 'ayam')
        ->assertSee('Dada Ayam Fillet');
});

test('food item resolves photo_url for both local storage paths and external supabase urls', function () {
    $localItem = new FoodItem([
        'name' => 'Wortel Lokal',
        'photo_path' => 'food-photos/wortel.jpg',
    ]);

    $supabaseUrl = 'https://demo-project.supabase.co/storage/v1/object/public/food-photos/food-photos/tomat.jpg';
    $remoteItem = new FoodItem([
        'name' => 'Tomat Cloud',
        'photo_path' => $supabaseUrl,
    ]);

    $noPhotoItem = new FoodItem([
        'name' => 'Bawang Tanpa Foto',
        'photo_path' => null,
    ]);

    expect($localItem->photo_url)->toEndWith('/storage/food-photos/wortel.jpg')
        ->and($remoteItem->photo_url)->toBe($supabaseUrl)
        ->and($noPhotoItem->photo_url)->toBeNull();
});

test('food photo storage service uploads and deletes objects in supabase storage when configured', function () {
    config()->set('services.supabase.url', 'https://demo-project.supabase.co');
    config()->set('services.supabase.service_key', 'test-service-key');
    config()->set('services.supabase.bucket', 'food-photos');

    Http::fake([
        'https://demo-project.supabase.co/storage/v1/object/food-photos/*' => Http::response(['Key' => 'food-photos/sample.jpg'], 200),
    ]);

    $service = app(FoodPhotoStorageService::class);
    $file = UploadedFile::fake()->image('bayam.jpg');

    $storedUrl = $service->store($file);

    expect($storedUrl)->toStartWith('https://demo-project.supabase.co/storage/v1/object/public/food-photos/food-photos/');

    $service->delete($storedUrl);

    Http::assertSentCount(2);
});

test('inventory manager blocks photo upload cleanly on vercel without supabase storage while still saving items without photos', function () {
    config()->set('services.vercel.enabled', true);
    config()->set('services.supabase.url', null);
    config()->set('services.supabase.service_key', null);

    $user = User::factory()->create();
    $this->actingAs($user);

    $file = UploadedFile::fake()->image('tomat.jpg');

    Livewire::test(InventoryManager::class)
        ->set('name', 'Tomat Ceri')
        ->set('itemCategory', 'Buah-buahan')
        ->set('itemStorage', 'Crisper Box')
        ->set('quantity', '250')
        ->set('unit', 'gram')
        ->set('expiryDate', now()->addDays(3)->toDateString())
        ->set('photo', $file)
        ->call('saveItem')
        ->assertHasErrors(['photo']);

    expect(FoodItem::where('user_id', $user->id)->where('name', 'Tomat Ceri')->exists())->toBeFalse();

    Livewire::test(InventoryManager::class)
        ->set('name', 'Tomat Ceri')
        ->set('itemCategory', 'Buah-buahan')
        ->set('itemStorage', 'Crisper Box')
        ->set('quantity', '250')
        ->set('unit', 'gram')
        ->set('expiryDate', now()->addDays(3)->toDateString())
        ->call('saveItem')
        ->assertHasNoErrors()
        ->assertDispatched('notify');

    expect(FoodItem::where('user_id', $user->id)->where('name', 'Tomat Ceri')->exists())->toBeTrue();
});
