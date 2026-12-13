<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Models\User;
use Livewire\Livewire;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
    expect($response->getContent())->toMatch('/livewire(\.min)?\.js/');
    $response->assertSee('Masuk ke Akun Anda');
    $response->assertSee('Jangan sampai basi sebelum dimakan');
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'password')
        ->call('authenticate')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('users cannot authenticate with invalid password', function () {
    $user = User::factory()->create();

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'wrong-password')
        ->call('authenticate')
        ->assertHasErrors(['email']);

    $this->assertGuest();
});

test('login demo quick fill populates demo credentials', function () {
    $this->app->detectEnvironment(fn (): string => 'local');

    Livewire::test(Login::class)
        ->call('fillDemo', 'demo@segarin.id', 'Akun Keluarga')
        ->assertSet('email', 'demo@segarin.id')
        ->assertSet('password', 'password123')
        ->assertSee('Akun Keluarga (demo@segarin.id) siap digunakan');
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect(route('login'));
});

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
    expect($response->getContent())->toMatch('/livewire(\.min)?\.js/');
    $response->assertSee('Buat Akun SegarIn Baru');
});

test('new users can register', function () {
    Livewire::test(Register::class)
        ->set('name', 'Keluarga Budi')
        ->set('email', 'budi@example.com')
        ->set('password', 'password123')
        ->set('password_confirmation', 'password123')
        ->call('register')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', [
        'email' => 'budi@example.com',
    ]);
});

test('registration rejects duplicate email address', function () {
    $existing = User::factory()->create([
        'email' => 'terdaftar@example.com',
    ]);

    Livewire::test(Register::class)
        ->set('name', 'Pengguna Baru')
        ->set('email', $existing->email)
        ->set('password', 'password123')
        ->set('password_confirmation', 'password123')
        ->call('register')
        ->assertHasErrors(['email' => 'unique']);

    $this->assertGuest();
});
