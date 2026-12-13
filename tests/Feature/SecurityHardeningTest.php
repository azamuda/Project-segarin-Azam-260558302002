<?php

use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\User\InventoryManager;
use App\Livewire\User\KitchenAssistant;
use App\Livewire\User\RecipeSuggestions;
use App\Livewire\User\ShoppingList;
use App\Livewire\User\UsageHistory;
use App\Livewire\User\UserProfile;
use App\Models\CuratedRecipe;
use App\Models\FoodCategory;
use App\Models\FoodItem;
use App\Models\FoodUsage;
use App\Models\ShoppingItem;
use App\Models\StorageTip;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;

test('responses include defensive http security headers', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()')
        ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');

    expect((string) $response->headers->get('Content-Security-Policy'))
        ->toContain("default-src 'self'")
        ->toContain("script-src 'self' 'unsafe-inline' 'unsafe-eval'")
        ->toContain("style-src 'self' 'unsafe-inline' https://fonts.bunny.net")
        ->toContain("font-src 'self' data: https://fonts.bunny.net")
        ->toContain("img-src 'self' data: blob:")
        ->toContain("connect-src 'self'")
        ->toContain("frame-ancestors 'self'")
        ->toContain("form-action 'self'");
});

test('gemini api key is sent via header instead of url query string and redacted on exception logs', function () {
    $user = User::factory()->create();
    $secretKey = 'secret-live-gemini-api-key-999';

    config()->set('services.gemini.key', $secretKey);
    config()->set('services.gemini.model', 'gemini-3.5-flash-lite');

    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [
                [
                    'content' => [
                        'parts' => [
                            ['text' => 'Gunakan nasi dingin agar tekstur nasi goreng tidak lembek.'],
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    $this->actingAs($user);

    Livewire::test(KitchenAssistant::class)
        ->set('question', 'Tips membuat nasi goreng?')
        ->call('ask')
        ->assertHasNoErrors();

    Http::assertSent(function (Request $request) use ($secretKey): bool {
        return ! str_contains($request->url(), $secretKey)
            && ! str_contains($request->url(), 'key=')
            && $request->hasHeader('x-goog-api-key', $secretKey)
            && is_array($request->data()['systemInstruction'] ?? null);
    });

    Log::spy();

    Http::fake([
        'generativelanguage.googleapis.com/*' => fn () => throw new RuntimeException(
            "cURL error 28: Operation timed out for https://generativelanguage.googleapis.com/v1beta?key={$secretKey}"
        ),
    ]);

    Livewire::test(KitchenAssistant::class)
        ->set('question', 'Pertanyaan kedua saat koneksi gagal')
        ->call('ask')
        ->assertHasNoErrors();

    Log::shouldHaveReceived('warning')
        ->withArgs(function (string $message, array $context) use ($secretKey): bool {
            $serialized = json_encode($context) ?: '';

            return str_contains($message, 'Gemini')
                && ! str_contains($serialized, $secretKey)
                && str_contains($serialized, '[REDACTED]');
        });
});

test('users cannot modify or delete another users inventory, shopping items, or usage history', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();

    $foreignFood = FoodItem::create([
        'user_id' => $owner->id,
        'name' => 'Salmon Rahasia Pemilik',
        'category' => 'Ikan',
        'storage' => 'Freezer',
        'quantity' => '2',
        'unit' => 'potong',
        'expiry_date' => now()->addDays(5)->toDateString(),
        'status' => 'active',
    ]);

    $foreignShop = ShoppingItem::create([
        'user_id' => $owner->id,
        'name' => 'Belanjaan Pemilik',
        'category' => 'Sayuran',
        'quantity' => '1 ikat',
        'is_purchased' => false,
    ]);

    $foreignUsage = FoodUsage::create([
        'user_id' => $owner->id,
        'food_item_id' => $foreignFood->id,
        'item_name' => 'Salmon Rahasia Pemilik',
        'category' => 'Ikan',
        'quantity' => '1',
        'unit' => 'potong',
        'type' => 'consumed',
        'reason' => 'Makan malam',
        'estimated_cost' => 35000,
        'used_at' => now(),
    ]);

    $this->actingAs($intruder);

    Livewire::test(InventoryManager::class)
        ->call('deleteItem', $foreignFood->id)
        ->call('markAsConsumed', $foreignFood->id)
        ->call('markAsWasted', $foreignFood->id);

    Livewire::test(ShoppingList::class)
        ->call('deleteItem', $foreignShop->id)
        ->call('toggleItem', $foreignShop->id)
        ->call('moveToInventory', $foreignShop->id);

    Livewire::test(UsageHistory::class)
        ->call('deleteUsage', $foreignUsage->id);

    expect(FoodItem::find($foreignFood->id)?->status)->toBe('active')
        ->and(ShoppingItem::find($foreignShop->id))->not->toBeNull()
        ->and(ShoppingItem::find($foreignShop->id)?->is_purchased)->toBeFalse()
        ->and(FoodUsage::find($foreignUsage->id))->not->toBeNull();
});

test('locked livewire properties reject client side state tampering', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    expect(fn () => Livewire::test(KitchenAssistant::class)
        ->set('messages', [['role' => 'assistant', 'content' => 'Injected', 'time' => '00:00']])
    )->toThrow(CannotUpdateLockedPropertyException::class);

    expect(fn () => Livewire::test(UserProfile::class)
        ->set('email', 'hacked@example.com')
    )->toThrow(CannotUpdateLockedPropertyException::class);

    expect(fn () => Livewire::test(InventoryManager::class)
        ->set('editingId', 999)
    )->toThrow(CannotUpdateLockedPropertyException::class);
});

test('recipe cook confirmation validates deduction against database quantity rather than client max_quantity', function () {
    $user = User::factory()->create();

    $item = FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Telur Ayam',
        'category' => 'Telur & Protein',
        'storage' => 'Kulkas',
        'quantity' => '3',
        'unit' => 'butir',
        'expiry_date' => now()->addDays(5)->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($user);

    Livewire::test(RecipeSuggestions::class)
        ->call('openCookModal', ['Telur Ayam'], 'Omelet Telur')
        ->set('cookAdjustments.0.max_quantity', 999)
        ->set('cookAdjustments.0.mode', 'partial')
        ->set('cookAdjustments.0.amount', '10')
        ->call('confirmCook')
        ->assertHasErrors(['cookAdjustments.0.amount']);

    expect($item->fresh()?->quantity)->toBe('3');
});

test('forgot password does not disclose whether an email address is registered', function () {
    Notification::fake();

    $existing = User::factory()->create([
        'email' => 'terdaftar@segarin.id',
    ]);

    $expectedNotice = 'Jika alamat email tersebut terdaftar di SegarIn, tautan pengaturan ulang kata sandi telah dikirimkan.';

    Livewire::test(ForgotPassword::class)
        ->set('email', $existing->email)
        ->call('sendResetLink')
        ->assertHasNoErrors()
        ->assertSet('statusMessage', $expectedNotice);

    Livewire::test(ForgotPassword::class)
        ->set('email', 'tidak-terdaftar@segarin.id')
        ->call('sendResetLink')
        ->assertHasNoErrors()
        ->assertSet('statusMessage', $expectedNotice);
});

test('login resets password after failed attempt and restricts demo quick fill to allowlisted accounts', function () {
    $user = User::factory()->create([
        'email' => 'keluarga@segarin.id',
    ]);

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'sandi-salah-rahasia')
        ->call('authenticate')
        ->assertHasErrors(['email'])
        ->assertSet('password', '');

    $this->app->detectEnvironment(fn (): string => 'local');

    Livewire::test(Login::class)
        ->call('fillDemo', 'arbitrary@attacker.com', 'Super Admin')
        ->assertForbidden();
});

test('demo quick fill is available in staging and strictly blocked in production', function () {
    $this->app->detectEnvironment(fn (): string => 'staging');

    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Akses Uji Coba Cepat')
        ->assertSee('demo@segarin.id');

    Livewire::test(Login::class)
        ->call('fillDemo', 'demo@segarin.id', 'Akun Keluarga')
        ->assertSet('email', 'demo@segarin.id')
        ->assertSet('password', 'password123');

    $this->app->detectEnvironment(fn (): string => 'production');

    $this->get(route('login'))
        ->assertOk()
        ->assertDontSee('Akses Uji Coba Cepat')
        ->assertDontSee('demo@segarin.id');

    Livewire::test(Login::class)
        ->call('fillDemo', 'demo@segarin.id', 'Akun Keluarga')
        ->assertForbidden();
});

test('regular users cannot invoke admin user management actions and mass assignment cannot set admin role', function () {
    $regularUser = User::factory()->create(['role' => 'user']);
    $targetUser = User::factory()->create(['role' => 'user']);

    $this->actingAs($regularUser)
        ->patch(route('admin.users.toggle-role', $targetUser))
        ->assertForbidden();

    $this->actingAs($regularUser)
        ->delete(route('admin.users.destroy', $targetUser))
        ->assertForbidden();

    $massAssigned = User::create([
        'name' => 'Percobaan Escalation',
        'email' => 'escalation@example.com',
        'password' => 'password123',
        'role' => 'admin',
    ]);

    expect($massAssigned->fresh()?->isAdmin())->toBeFalse();
});

test('user supplied food names and notes are html escaped across views', function () {
    $user = User::factory()->create([
        'name' => "Dapur <script>alert('xss-user')</script>",
    ]);

    FoodItem::create([
        'user_id' => $user->id,
        'name' => "Bayam <img src=x onerror=alert('xss')>",
        'category' => 'Sayuran',
        'storage' => 'Kulkas',
        'quantity' => '1',
        'unit' => 'ikat',
        'expiry_date' => now()->addDays(2)->toDateString(),
        'status' => 'active',
        'notes' => "<script>alert('xss-note')</script>",
    ]);

    $response = $this->actingAs($user)->get(route('inventory'));

    $response->assertOk();
    expect($response->getContent())
        ->not->toContain("<script>alert('xss-note')</script>")
        ->not->toContain("<img src=x onerror=alert('xss')>")
        ->toContain('&lt;script&gt;');
});

test('forgot password enforces ip level rate limit across rotating emails', function () {
    Notification::fake();

    for ($i = 1; $i <= 15; $i++) {
        Livewire::test(ForgotPassword::class)
            ->set('email', "user{$i}@example.com")
            ->call('sendResetLink')
            ->assertHasNoErrors();
    }

    Livewire::test(ForgotPassword::class)
        ->set('email', 'user16@example.com')
        ->call('sendResetLink')
        ->assertHasErrors(['email']);
});

test('shopping list edit normalizes legacy category values so updates pass validation', function () {
    $user = User::factory()->create();

    $item = ShoppingItem::create([
        'user_id' => $user->id,
        'name' => 'Keju Cheddar',
        'category' => 'Produk Susu',
        'quantity' => '1 kotak',
        'is_purchased' => false,
    ]);

    $this->actingAs($user);

    Livewire::test(ShoppingList::class)
        ->call('startEdit', $item->id)
        ->assertSet('editCategory', 'Susu dan produk olahan')
        ->set('editName', 'Keju Cheddar Parut')
        ->call('updateItem')
        ->assertHasNoErrors();

    $item->refresh();
    expect($item->name)->toBe('Keju Cheddar Parut')
        ->and($item->category)->toBe('Susu dan produk olahan');
});

test('login blocks open redirect payloads and enforces role safety on intended urls', function (string $maliciousIntended) {
    $user = User::factory()->create([
        'email' => 'safe-redirect-user@segarin.id',
        'password' => 'password123',
        'role' => 'user',
    ]);

    session(['url.intended' => $maliciousIntended]);

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'password123')
        ->call('authenticate')
        ->assertRedirect(route('dashboard'));
})->with([
    'external https host' => ['https://evil.com/phish'],
    'protocol relative' => ['//evil.com/phish'],
    'backslash bypass' => ['/\evil.com'],
    'userinfo authority confusion' => ['https://localhost@evil.com/dashboard'],
    'javascript scheme' => ['javascript:alert(1)'],
    'non-admin targeting admin dashboard' => ['/admin/dashboard'],
]);

test('login mount clears unsafe intended url and preserves valid same-origin intended urls', function () {
    session(['url.intended' => 'https://evil.com/steal']);

    Livewire::test(Login::class);

    expect(session()->has('url.intended'))->toBeFalse();

    $user = User::factory()->create([
        'email' => 'valid-intended@segarin.id',
        'password' => 'password123',
        'role' => 'user',
    ]);

    session(['url.intended' => '/inventory?statusFilter=expired']);

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'password123')
        ->call('authenticate')
        ->assertRedirect('/inventory?statusFilter=expired');

    Auth::logout();
    session(['url.intended' => url('/inventory?statusFilter=expired')]);

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'password123')
        ->call('authenticate')
        ->assertRedirect('/inventory?statusFilter=expired');
});

test('login validates intended urls against X-Forwarded-Port behind a trusted proxy', function () {
    $user = User::factory()->create([
        'email' => 'proxy-port@segarin.id',
        'password' => 'password123',
        'role' => 'user',
    ]);

    $trustedFlags = Symfony\Component\HttpFoundation\Request::HEADER_X_FORWARDED_FOR
        | Symfony\Component\HttpFoundation\Request::HEADER_X_FORWARDED_HOST
        | Symfony\Component\HttpFoundation\Request::HEADER_X_FORWARDED_PORT
        | Symfony\Component\HttpFoundation\Request::HEADER_X_FORWARDED_PROTO;

    Symfony\Component\HttpFoundation\Request::setTrustedProxies(['127.0.0.1'], $trustedFlags);

    try {
        session(['url.intended' => 'https://localhost:8443/inventory?filter=safe']);

        Livewire::withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'localhost',
            'X-Forwarded-Port' => '8443',
        ])
            ->test(Login::class)
            ->set('email', $user->email)
            ->set('password', 'password123')
            ->call('authenticate')
            ->assertRedirect('/inventory?filter=safe');

        Auth::logout();
        session(['url.intended' => 'https://localhost:9443/inventory']);

        Livewire::withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'localhost',
            'X-Forwarded-Port' => '8443',
        ])
            ->test(Login::class)
            ->set('email', $user->email)
            ->set('password', 'password123')
            ->call('authenticate')
            ->assertRedirect(route('dashboard'));
    } finally {
        Symfony\Component\HttpFoundation\Request::setTrustedProxies([], $trustedFlags);
    }
});

test('reset password validation failures do not consume rate limit quota before token reset', function () {
    $user = User::factory()->create([
        'email' => 'quota-reset@segarin.id',
        'password' => Hash::make('oldpassword123'),
    ]);

    $token = Password::createToken($user);

    for ($i = 0; $i < 6; $i++) {
        Livewire::test(ResetPassword::class, ['token' => $token])
            ->set('email', $user->email)
            ->set('password', 'short')
            ->set('password_confirmation', 'mismatch')
            ->call('resetPassword')
            ->assertHasErrors(['password']);
    }

    Livewire::test(ResetPassword::class, ['token' => $token])
        ->set('email', $user->email)
        ->set('password', 'newsecurepassword123')
        ->set('password_confirmation', 'newsecurepassword123')
        ->call('resetPassword')
        ->assertHasNoErrors()
        ->assertRedirect(route('login'))
        ->assertSessionHas('status');

    expect(Hash::check('newsecurepassword123', $user->fresh()->password))->toBeTrue();
});

test('public and auth pages include brand favicon svg link and database seeder uses bulk inserts cleanly', function () {
    foreach (['/', '/login', '/register', '/forgot-password'] as $path) {
        $this->get($path)
            ->assertOk()
            ->assertSee('favicon.svg', false)
            ->assertSee('rel="icon"', false);
    }

    $this->seed(DatabaseSeeder::class);

    expect(FoodItem::count())->toBe(8)
        ->and(FoodUsage::count())->toBe(5)
        ->and(ShoppingItem::count())->toBe(4)
        ->and(FoodCategory::count())->toBeGreaterThan(0)
        ->and(CuratedRecipe::count())->toBeGreaterThan(0)
        ->and(StorageTip::count())->toBeGreaterThan(0);
});

test('reset password resolves email strictly from database token rather than spoofed query string and responses suppress X-Powered-By', function () {
    $user = User::factory()->create([
        'email' => 'token-owner@segarin.id',
    ]);

    $validToken = Password::createToken($user);

    Livewire::withQueryParams(['email' => 'spoofed-attacker@evil.com'])
        ->test(ResetPassword::class, ['token' => $validToken])
        ->assertSet('email', 'token-owner@segarin.id');

    Livewire::withQueryParams(['email' => 'spoofed-attacker@evil.com'])
        ->test(ResetPassword::class, ['token' => 'invalid-random-token'])
        ->assertSet('email', '');

    $response = $this->get('/');
    expect($response->headers->has('X-Powered-By'))->toBeFalse();
});
