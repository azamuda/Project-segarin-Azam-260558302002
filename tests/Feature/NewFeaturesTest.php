<?php

use App\Livewire\User\RecipeSuggestions;
use App\Livewire\User\StorageTips;
use App\Livewire\User\UsageHistory;
use App\Livewire\User\UserProfile;
use App\Livewire\User\WasteStatistics;
use App\Models\FoodItem;
use App\Models\FoodUsage;
use App\Models\User;
use App\Services\KitchenAiService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

test('authenticated user can view usage history page and log usage', function () {
    $user = User::factory()->create();

    $item = FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Tahu Sutra',
        'category' => 'Lainnya',
        'storage' => 'Kulkas',
        'quantity' => '2',
        'unit' => 'kotak',
        'purchase_price' => 12000,
        'expiry_date' => now()->addDays(2)->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($user);

    $response = $this->get(route('history'));
    $response->assertStatus(200);

    Livewire::test(UsageHistory::class)
        ->set('selectedFoodItemId', $item->id)
        ->set('itemName', 'Tahu Sutra')
        ->set('category', 'Lainnya')
        ->set('type', 'consumed')
        ->set('quantity', '1')
        ->set('unit', 'kotak')
        ->set('reason', 'Dimasak untuk sarapan')
        ->set('usedDate', now()->toDateString())
        ->call('saveUsage')
        ->assertDispatched('notify');

    expect(FoodUsage::where('user_id', $user->id)->where('type', 'consumed')->exists())->toBeTrue();
});

test('authenticated user can view waste statistics page', function () {
    $user = User::factory()->create();

    FoodUsage::create([
        'user_id' => $user->id,
        'item_name' => 'Roti Tawar',
        'category' => 'Makanan Kemasan',
        'type' => 'wasted',
        'quantity' => '1',
        'unit' => 'bungkus',
        'estimated_cost' => 18000,
        'used_at' => now(),
        'reason' => 'Kedaluwarsa berjamur',
    ]);

    FoodUsage::create([
        'user_id' => $user->id,
        'item_name' => 'Susu Segar',
        'category' => 'Susu & Olahan',
        'type' => 'consumed',
        'quantity' => '1',
        'unit' => 'liter',
        'estimated_cost' => 0,
        'used_at' => now(),
        'reason' => 'Diminum habis',
    ]);

    $this->actingAs($user);

    $response = $this->get(route('statistics'));
    $response->assertStatus(200);

    Livewire::test(WasteStatistics::class)
        ->assertSee('Roti Tawar')
        ->assertSee('Rp 18.000')
        ->assertSee('Terselamatkan');
});

test('authenticated user can view storage tips and filter by category', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('tips'));
    $response->assertStatus(200);

    Livewire::test(StorageTips::class)
        ->set('selectedCategory', 'sayuran')
        ->assertSee('Sayuran')
        ->set('selectedCategory', 'buah')
        ->assertSee('Buah');
});

test('authenticated user can update profile and password', function () {
    $user = User::factory()->create([
        'name' => 'Nama Lama',
        'password' => Hash::make('password123'),
    ]);

    $this->actingAs($user);

    $response = $this->get(route('profile'));
    $response->assertStatus(200);

    Livewire::test(UserProfile::class)
        ->set('name', 'Nama Baru')
        ->call('updateProfile')
        ->assertDispatched('notify');

    $user->refresh();
    expect($user->name)->toBe('Nama Baru');

    Livewire::test(UserProfile::class)
        ->set('currentPassword', 'password123')
        ->set('newPassword', 'passwordBaru123')
        ->set('newPasswordConfirmation', 'passwordBaru123')
        ->call('updatePassword')
        ->assertDispatched('notify');

    $user->refresh();
    expect(Hash::check('passwordBaru123', $user->password))->toBeTrue();
});

test('admin can toggle user role and delete user', function () {
    $admin = User::factory()->admin()->create();
    $targetUser = User::factory()->create(['role' => 'user']);

    $this->actingAs($admin);

    // Toggle role to admin
    $response = $this->patch(route('admin.users.toggle-role', $targetUser));
    $response->assertRedirect();
    $targetUser->refresh();
    expect($targetUser->role)->toBe('admin');

    // Toggle role back to user
    $this->patch(route('admin.users.toggle-role', $targetUser));
    $targetUser->refresh();
    expect($targetUser->role)->toBe('user');

    // Delete user
    $deleteResponse = $this->delete(route('admin.users.destroy', $targetUser));
    $deleteResponse->assertRedirect();
    expect(User::find($targetUser->id))->toBeNull();
});

test('cooking a recipe deducts inventory and records food usage', function () {
    $user = User::factory()->create();

    $bayam = FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Bayam Organik',
        'category' => 'Sayuran',
        'storage' => 'Crisper Box',
        'quantity' => '1',
        'unit' => 'ikat',
        'purchase_price' => 5000,
        'expiry_date' => now()->addDay()->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($user);

    Livewire::test(RecipeSuggestions::class)
        ->call('cookRecipe', ['Bayam', 'Bawang Putih'], 'Tumis Sayur Hijau Bawang Putih')
        ->assertDispatched('notify');

    $bayam->refresh();
    expect($bayam->status)->toBe('consumed')
        ->and(FoodUsage::where('user_id', $user->id)->where('food_item_id', $bayam->id)->where('type', 'consumed')->exists())->toBeTrue();
});

test('recipe suggestions generates personalized smart local plan from active inventory', function () {
    $user = User::factory()->create();

    FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Bayam Hijau Segar',
        'category' => 'Sayuran',
        'storage' => 'Crisper Box',
        'quantity' => '2',
        'unit' => 'ikat',
        'purchase_price' => 10000,
        'expiry_date' => now()->addDay()->toDateString(),
        'status' => 'active',
    ]);

    FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Telur Ayam Kampung',
        'category' => 'Telur & Protein',
        'storage' => 'Rak dapur',
        'quantity' => '6',
        'unit' => 'butir',
        'purchase_price' => 18000,
        'expiry_date' => now()->addDays(2)->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($user);

    Livewire::test(RecipeSuggestions::class)
        ->set('preference', 'sarapan cepat')
        ->call('generateSmartPlan')
        ->assertDispatched('notify')
        ->assertSee('Bayam Hijau Segar')
        ->assertSee('Telur Ayam Kampung');
});

test('kitchen ai service uses gemini api when configured and falls back cleanly on failure', function () {
    $items = collect([
        new FoodItem([
            'name' => 'Tomat Ceri',
            'category' => 'Buah-buahan',
            'storage' => 'Crisper Box',
            'quantity' => '300',
            'unit' => 'gram',
            'purchase_price' => 15000,
            'expiry_date' => now()->addDay(),
            'status' => 'active',
        ]),
    ]);

    config()->set('services.gemini.key', 'test-gemini-key');
    config()->set('services.gemini.model', 'gemini-2.5-flash');

    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [
                [
                    'content' => [
                        'parts' => [
                            [
                                'text' => json_encode([
                                    'summary' => 'Menu AI siap menyelamatkan Tomat Ceri Anda.',
                                    'suggestions' => [
                                        [
                                            'title' => 'Sup Tomat Panggang AI',
                                            'prep_time' => '15 Menit',
                                            'difficulty' => 'Mudah',
                                            'ingredients' => ['Tomat Ceri'],
                                            'steps' => ['Panggang tomat', 'Blender dan didihkan'],
                                            'reason' => 'Menyelamatkan tomat ceri segera kedaluwarsa.',
                                        ],
                                    ],
                                ]),
                            ],
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    $service = app(KitchenAiService::class);
    $result = $service->generateMealPlan($items, 'hangat');

    expect($result['mode'])->toBe('ai')
        ->and($result['suggestions'][0]['title'])->toBe('Sup Tomat Panggang AI');
});

test('kitchen ai service falls back cleanly to local engine when gemini api fails', function () {
    $items = collect([
        new FoodItem([
            'name' => 'Tomat Ceri',
            'category' => 'Buah-buahan',
            'storage' => 'Crisper Box',
            'quantity' => '300',
            'unit' => 'gram',
            'purchase_price' => 15000,
            'expiry_date' => now()->addDay(),
            'status' => 'active',
        ]),
    ]);

    config()->set('services.gemini.key', 'test-gemini-key');
    config()->set('services.gemini.model', 'gemini-2.5-flash');

    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([], 500),
    ]);

    $service = app(KitchenAiService::class);
    $fallbackResult = $service->generateMealPlan($items, 'hangat');

    expect($fallbackResult['mode'])->toBe('local')
        ->and($fallbackResult['suggestions'])->not->toBeEmpty();
});
