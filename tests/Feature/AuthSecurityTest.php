<?php

use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\User\UserProfile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;
use Symfony\Component\HttpFoundation\Request as SymfonyRequest;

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

    $trustedFlags = SymfonyRequest::HEADER_X_FORWARDED_FOR
        | SymfonyRequest::HEADER_X_FORWARDED_HOST
        | SymfonyRequest::HEADER_X_FORWARDED_PORT
        | SymfonyRequest::HEADER_X_FORWARDED_PROTO;

    SymfonyRequest::setTrustedProxies(['127.0.0.1'], $trustedFlags);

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
        SymfonyRequest::setTrustedProxies([], $trustedFlags);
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

test('user profile password validation errors do not burn brute-force rate limit quota', function () {
    $user = User::factory()->create([
        'password' => Hash::make('oldpassword123'),
    ]);

    $this->actingAs($user);

    for ($i = 0; $i < 6; $i++) {
        Livewire::test(UserProfile::class)
            ->set('currentPassword', 'oldpassword123')
            ->set('newPassword', 'newpassword123')
            ->set('newPasswordConfirmation', 'tidak-cocok')
            ->call('updatePassword')
            ->assertHasErrors(['newPassword']);
    }

    Livewire::test(UserProfile::class)
        ->set('currentPassword', 'oldpassword123')
        ->set('newPassword', 'newpassword123')
        ->set('newPasswordConfirmation', 'newpassword123')
        ->call('updatePassword')
        ->assertHasNoErrors()
        ->assertDispatched('notify');

    expect(Hash::check('newpassword123', $user->fresh()->password))->toBeTrue();
});
