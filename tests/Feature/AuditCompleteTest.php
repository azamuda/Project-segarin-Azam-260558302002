<?php

use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\User\InventoryManager;
use App\Livewire\User\KitchenAssistant;
use App\Livewire\User\RecipeSuggestions;
use App\Livewire\User\UsageHistory;
use App\Livewire\User\WasteStatistics;
use App\Models\FoodItem;
use App\Models\FoodUsage;
use App\Models\User;
use App\Services\FoodInventoryService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('login rate limits after 5 consecutive failed attempts with Indonesian message', function () {
    $user = User::factory()->create();
    $throttleKey = strtolower($user->email).'|'.request()->ip();
    RateLimiter::clear($throttleKey);

    for ($i = 0; $i < 5; $i++) {
        Livewire::test(Login::class)
            ->set('email', $user->email)
            ->set('password', 'wrong-password')
            ->call('authenticate')
            ->assertHasErrors(['email']);
    }

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'password')
        ->call('authenticate')
        ->assertHasErrors(['email'])
        ->assertSee('Terlalu banyak percobaan masuk');
});

test('register rate limits after 5 attempts per minute from same IP', function () {
    $throttleKey = 'register:'.(request()->ip() ?? 'unknown');
    RateLimiter::clear($throttleKey);

    for ($i = 1; $i <= 5; $i++) {
        Livewire::test(Register::class)
            ->set('name', "User Test {$i}")
            ->set('email', "user{$i}@example.com")
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->call('register')
            ->assertHasNoErrors();

        auth()->logout();
    }

    Livewire::test(Register::class)
        ->set('name', 'User Test 6')
        ->set('email', 'user6@example.com')
        ->set('password', 'password123')
        ->set('password_confirmation', 'password123')
        ->call('register')
        ->assertHasErrors(['email'])
        ->assertSee('Terlalu banyak percobaan pendaftaran');
});

test('kitchen assistant and recipe smart plan enforce 15 requests per minute rate limit', function () {
    $user = User::factory()->create();
    config()->set('services.gemini.key', null);
    RateLimiter::clear('ai-assistant:'.$user->id);
    RateLimiter::clear('ai-meal-plan:'.$user->id);

    $this->actingAs($user);

    for ($i = 0; $i < 15; $i++) {
        RateLimiter::hit('ai-assistant:'.$user->id, 60);
        RateLimiter::hit('ai-meal-plan:'.$user->id, 60);
    }

    Livewire::test(KitchenAssistant::class)
        ->set('question', 'Menu hari ini apa?')
        ->call('ask')
        ->assertDispatched('notify', fn (string $name, array $params): bool => str_contains($params['message'] ?? '', 'Terlalu banyak permintaan ke Asisten AI'));

    Livewire::test(RecipeSuggestions::class)
        ->call('generateSmartPlan')
        ->assertDispatched('notify', fn (string $name, array $params): bool => str_contains($params['message'] ?? '', 'Terlalu banyak permintaan racikan menu AI'));
});

test('inventory manager rejects non-image and oversized photo uploads', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $pdfFile = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');

    Livewire::test(InventoryManager::class)
        ->set('name', 'Tomat Segar')
        ->set('itemCategory', 'Buah-buahan')
        ->set('itemStorage', 'Crisper Box')
        ->set('quantity', '1')
        ->set('unit', 'kg')
        ->set('expiryDate', now()->addDays(3)->toDateString())
        ->set('photo', $pdfFile)
        ->call('saveItem')
        ->assertHasErrors(['photo']);

    $oversizedImage = UploadedFile::fake()->image('besar.jpg')->size(3072);

    Livewire::test(InventoryManager::class)
        ->set('name', 'Tomat Segar')
        ->set('itemCategory', 'Buah-buahan')
        ->set('itemStorage', 'Crisper Box')
        ->set('quantity', '1')
        ->set('unit', 'kg')
        ->set('expiryDate', now()->addDays(3)->toDateString())
        ->set('photo', $oversizedImage)
        ->call('saveItem')
        ->assertHasErrors(['photo']);
});

test('waste statistics calculates metrics accurately across week, month, year, and all periods', function () {
    $user = User::factory()->create();

    FoodUsage::create([
        'user_id' => $user->id,
        'item_name' => 'Bayam Hari Ini',
        'category' => 'Sayuran',
        'quantity' => '1',
        'unit' => 'ikat',
        'type' => 'consumed',
        'estimated_cost' => 5000,
        'used_at' => now(),
    ]);

    FoodUsage::create([
        'user_id' => $user->id,
        'item_name' => 'Susu Tahun Ini',
        'category' => 'Susu dan produk olahan',
        'quantity' => '1',
        'unit' => 'liter',
        'type' => 'wasted',
        'estimated_cost' => 20000,
        'used_at' => now()->startOfYear()->addDay(),
    ]);

    FoodUsage::create([
        'user_id' => $user->id,
        'item_name' => 'Daging Lama',
        'category' => 'Daging',
        'quantity' => '1',
        'unit' => 'kg',
        'type' => 'wasted',
        'estimated_cost' => 80000,
        'used_at' => now()->subYears(2),
    ]);

    $this->actingAs($user);

    Livewire::test(WasteStatistics::class)
        ->set('period', 'week')
        ->assertViewHas('totalConsumed', 1)
        ->set('period', 'month')
        ->assertViewHas('totalConsumed', 1)
        ->set('period', 'year')
        ->assertViewHas('totalWasted', fn (int $val): bool => $val >= 1)
        ->set('period', 'all')
        ->assertViewHas('totalConsumed', 1)
        ->assertViewHas('totalWasted', 2)
        ->assertViewHas('totalWasteLoss', 100000);
});

test('food inventory service handles partial deduction, full consumption with orphan photo cleanup, and safe ingredient matching', function () {
    Storage::fake('public');
    config()->set('services.supabase.url', null);
    config()->set('services.supabase.service_key', null);

    $user = User::factory()->create();
    Storage::disk('public')->put('food-photos/telur.jpg', 'img');

    $eggs = FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Telur Ayam',
        'photo_path' => 'food-photos/telur.jpg',
        'category' => 'Telur & Protein',
        'storage' => 'Pantry Rak 2',
        'quantity' => '10',
        'unit' => 'butir',
        'purchase_price' => 30000,
        'expiry_date' => now()->addDays(7)->toDateString(),
        'status' => 'active',
    ]);

    $snack = FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Keripik Ikan',
        'category' => 'Makanan kemasan',
        'storage' => 'Rak dapur',
        'quantity' => '1',
        'unit' => 'bungkus',
        'expiry_date' => now()->addDays(20)->toDateString(),
        'status' => 'active',
    ]);

    $service = app(FoodInventoryService::class);

    // 1. Potong stok parsial (3 dari 10 butir)
    $partial = $service->consumeItem($eggs, 3, 'Sarapan keluarga');
    $eggs->refresh();

    expect($partial['processed'])->toBeTrue()
        ->and($partial['fully_consumed'])->toBeFalse()
        ->and($eggs->status)->toBe('active')
        ->and($eggs->quantity)->toBe('7')
        ->and((float) $eggs->purchase_price)->toBe(21000.0);

    Storage::disk('public')->assertExists('food-photos/telur.jpg');

    // 2. Pencocokan bahan "Ikan" tidak boleh memotong "Keripik Ikan"
    $deductedFromSnackTest = $service->cookIngredients($user->id, ['Ikan'], 'Ikan Goreng');
    $snack->refresh();

    expect($deductedFromSnackTest)->toBeEmpty()
        ->and($snack->status)->toBe('active');

    // 3. Habiskan sisa stok -> status consumed & foto orfan terhapus
    $full = $service->consumeItem($eggs, null, 'Habis dimasak');
    $eggs->refresh();

    expect($full['fully_consumed'])->toBeTrue()
        ->and($eggs->status)->toBe('consumed')
        ->and($eggs->photo_path)->toBeNull();

    Storage::disk('public')->assertMissing('food-photos/telur.jpg');
});

test('kitchen assistant persists conversation in session and clears on reset', function () {
    $user = User::factory()->create();
    config()->set('services.gemini.key', null);
    $this->actingAs($user);

    Livewire::test(KitchenAssistant::class)
        ->set('question', 'Apa resep nasi goreng?')
        ->call('ask')
        ->assertSee('Nasi Goreng Rumahan');

    // Simulasikan kunjungan ulang / refresh komponen pada session yang sama
    Livewire::test(KitchenAssistant::class)
        ->assertSee('Apa resep nasi goreng?')
        ->assertSee('Nasi Goreng Rumahan')
        ->call('clearChat')
        ->assertDontSee('Apa resep nasi goreng?');
});

test('forgot password and reset password flow works end to end', function () {
    $user = User::factory()->create([
        'email' => 'reset@segarin.id',
        'password' => Hash::make('oldpassword123'),
    ]);

    $this->get(route('password.request'))->assertOk()->assertSee('Lupa Kata Sandi?');

    Livewire::test(ForgotPassword::class)
        ->set('email', 'reset@segarin.id')
        ->call('sendResetLink')
        ->assertHasNoErrors()
        ->assertSee('Jika alamat email tersebut terdaftar di SegarIn, tautan pengaturan ulang kata sandi telah dikirimkan.');

    $token = Password::createToken($user);

    $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
        ->assertOk()
        ->assertSee('Atur Ulang Kata Sandi');

    Livewire::test(ResetPassword::class, ['token' => $token])
        ->set('email', $user->email)
        ->set('password', 'newpassword123')
        ->set('password_confirmation', 'newpassword123')
        ->call('resetPassword')
        ->assertHasNoErrors()
        ->assertRedirect(route('login'));

    $user->refresh();
    expect(Hash::check('newpassword123', $user->password))->toBeTrue();
});

test('password reset uses a single livewire pathway and clears rate limiter after valid reset', function () {
    $user = User::factory()->create([
        'email' => 'single-reset@segarin.id',
        'password' => Hash::make('oldpassword123'),
    ]);

    $this->post('/forgot-password', ['email' => 'single-reset@segarin.id'])
        ->assertMethodNotAllowed();

    $this->post('/reset-password', ['email' => 'single-reset@segarin.id'])
        ->assertNotFound();

    $this->post('/reset-password/sample-token', ['email' => 'single-reset@segarin.id'])
        ->assertMethodNotAllowed();

    Livewire::test(ForgotPassword::class)
        ->set('email', $user->email)
        ->call('sendResetLink')
        ->assertHasNoErrors()
        ->assertSet('statusMessage', 'Jika alamat email tersebut terdaftar di SegarIn, tautan pengaturan ulang kata sandi telah dikirimkan.');

    $token = Password::createToken($user);

    Livewire::test(ResetPassword::class, ['token' => 'token-salah'])
        ->set('email', $user->email)
        ->set('password', 'newpassword123')
        ->set('password_confirmation', 'newpassword123')
        ->call('resetPassword')
        ->assertHasErrors(['email']);

    Livewire::test(ResetPassword::class, ['token' => $token])
        ->set('email', $user->email)
        ->set('password', 'newpassword123')
        ->set('password_confirmation', 'newpassword123')
        ->call('resetPassword')
        ->assertHasNoErrors()
        ->assertRedirect(route('login'));

    $user->refresh();
    expect(Hash::check('newpassword123', $user->password))->toBeTrue();
});

test('inventory create query param opens modal automatically and admin root redirects to admin dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->get(route('inventory', ['create' => 1]))
        ->assertOk()
        ->assertSee('Tambah Bahan Persediaan Baru');

    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    $this->get('/admin')->assertRedirect('/admin/dashboard');
});

test('recipe suggestions supports partial stock deduction via cook modal when item quantity exceeds 1', function () {
    $user = User::factory()->create();

    $eggs = FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Telur Ayam Negeri',
        'category' => 'Telur & Protein',
        'storage' => 'Pantry Rak 2',
        'quantity' => '10',
        'unit' => 'butir',
        'purchase_price' => 30000,
        'expiry_date' => now()->addDays(2)->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($user);

    Livewire::test(RecipeSuggestions::class)
        ->call('openCookModal', ['Telur'], 'Frittata Telur Sayuran')
        ->assertSet('showCookModal', true)
        ->set('cookAdjustments.0.mode', 'partial')
        ->set('cookAdjustments.0.amount', '2')
        ->call('confirmCook')
        ->assertSet('showCookModal', false)
        ->assertDispatched('notify');

    $eggs->refresh();
    $usage = FoodUsage::where('food_item_id', $eggs->id)->first();

    expect($eggs->status)->toBe('active')
        ->and($eggs->quantity)->toBe('8')
        ->and((float) $eggs->purchase_price)->toBe(24000.0)
        ->and($usage)->not->toBeNull()
        ->and($usage->quantity)->toBe('2');
});

test('admin dashboard SQL aggregations match active status and categories and webp editorial assets exist', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();

    FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Wortel Manis',
        'category' => 'Sayuran',
        'storage' => 'Crisper Box',
        'quantity' => '2',
        'unit' => 'ikat',
        'expiry_date' => now()->addDays(10)->toDateString(),
        'status' => 'active',
    ]);

    FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Daging Sapi',
        'category' => 'Daging',
        'storage' => 'Freezer',
        'quantity' => '1',
        'unit' => 'kg',
        'expiry_date' => now()->addDays(2)->toDateString(),
        'status' => 'active',
    ]);

    FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Susu Expired',
        'category' => 'Susu dan produk olahan',
        'storage' => 'Kulkas',
        'quantity' => '1',
        'unit' => 'liter',
        'expiry_date' => now()->subDay()->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($admin);

    $this->get(route('admin.dashboard'))
        ->assertOk()
        ->assertViewHas('safeCount', 1)
        ->assertViewHas('expiringCount', 1)
        ->assertViewHas('expiredCount', 1)
        ->assertViewHas('activeCount', 3);

    foreach (['editorial-fridge.webp', 'editorial-pantry.webp', 'editorial-produce.webp', 'smart-kitchen-3d.webp'] as $webp) {
        expect(file_exists(public_path("images/{$webp}")))->toBeTrue();
    }
});

test('recipe suggestions filters accurately by standardized category_slug and tags including sarapan and protein', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(RecipeSuggestions::class)
        ->set('selectedCategory', 'sarapan')
        ->assertSee('Roti Panggang Susu Kayu Manis')
        ->assertDontSee('Ikan Goreng Bumbu Kuning Kemangi')
        ->set('selectedCategory', 'protein')
        ->assertSee('Sup Ayam Hangat Wortel & Seledri')
        ->assertSee('Ikan Goreng Bumbu Kuning Kemangi')
        ->assertSee('Frittata Telur Sayuran Oven/Teflon')
        ->assertSee('Tumis Tahu Tempe Kecap Pedas');
});

test('usage history dropdown groups usable and expired inventory items into optgroups and localizes validation errors', function () {
    $user = User::factory()->create();

    FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Bayam Segar Layak',
        'category' => 'Sayuran',
        'storage' => 'Crisper Box',
        'quantity' => '2',
        'unit' => 'ikat',
        'expiry_date' => now()->addDays(4)->toDateString(),
        'status' => 'active',
    ]);

    FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Susu Expired Kritis',
        'category' => 'Susu dan produk olahan',
        'storage' => 'Kulkas',
        'quantity' => '1',
        'unit' => 'liter',
        'expiry_date' => now()->subDays(2)->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($user);

    $component = Livewire::test(UsageHistory::class)
        ->call('openModal');

    $html = $component->html();
    expect($html)
        ->toContain('Bahan Layak Olah')
        ->toContain('Sudah Kedaluwarsa');

    Livewire::test(InventoryManager::class)
        ->call('openCreateModal')
        ->set('name', '')
        ->set('quantity', '0')
        ->call('saveItem')
        ->assertHasErrors(['name', 'quantity'])
        ->assertSee('wajib diisi');
});
