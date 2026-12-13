<?php

use App\Livewire\User\Dashboard;
use App\Models\FoodItem;
use App\Models\FoodUsage;
use App\Models\User;
use Livewire\Livewire;

test('unauthenticated users are redirected to login when visiting dashboard', function () {
    $response = $this->get('/dashboard');

    $response->assertRedirect('/login');
});

test('authenticated users can access dashboard and view statistics', function () {
    $user = User::factory()->create([
        'name' => 'Aditya Pratama',
    ]);

    $response = $this->actingAs($user)->get('/dashboard');

    $response->assertStatus(200);
    $response->assertSee('Aditya Pratama');
    $response->assertSee('Jangan sampai basi sebelum dimakan');
    $response->assertSee('Stok Aman');
    $response->assertSee('Hampir Kedaluwarsa');
    $response->assertSee('Sudah Kedaluwarsa');
    $response->assertSee('Total Bahan Makanan');
    $response->assertSee('Pantauan Inventaris Dapur');
});

test('dashboard displays navigation menu ready for development', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/dashboard');

    $response->assertStatus(200);
    $response->assertSee('Dashboard');
    $response->assertSee('Inventaris Stok');
    $response->assertSee('Daftar Belanja');
    $response->assertSee('Riwayat Penggunaan');
    $response->assertSee('Statistik');
    $response->assertSee('Saran Menu Olahan');
    $response->assertSee('Tips Penyimpanan');
});

test('dashboard supports partial and full stock deduction via consume modal', function () {
    $user = User::factory()->create();

    $apples = FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Apel Malang',
        'category' => 'Buah-buahan',
        'storage' => 'Crisper Box',
        'quantity' => '4.5',
        'unit' => 'kg',
        'purchase_price' => 90000,
        'expiry_date' => now()->addDays(2)->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($user);

    Livewire::test(Dashboard::class)
        ->call('openConsumeModal', $apples->id)
        ->assertSet('showConsumeModal', true)
        ->assertSet('consumeMaxAmount', 4.5)
        ->set('consumeMode', 'partial')
        ->set('consumeAmount', '1.5')
        ->call('confirmConsume')
        ->assertSet('showConsumeModal', false)
        ->assertDispatched('notify');

    $apples->refresh();
    $partialUsage = FoodUsage::where('food_item_id', $apples->id)->first();

    expect($apples->status)->toBe('active')
        ->and($apples->quantity)->toBe('3')
        ->and((float) $apples->purchase_price)->toBe(60000.0)
        ->and($partialUsage)->not->toBeNull()
        ->and($partialUsage->quantity)->toBe('1.5');

    Livewire::test(Dashboard::class)
        ->call('openConsumeModal', $apples->id)
        ->set('consumeMode', 'all')
        ->call('confirmConsume')
        ->assertSet('showConsumeModal', false)
        ->assertDispatched('notify');

    $apples->refresh();
    expect($apples->status)->toBe('consumed');
});
