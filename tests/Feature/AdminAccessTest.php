<?php

use App\Models\User;

test('landing page can be rendered with clean branding and navigation', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('SegarIn');
    $response->assertSee('Manajemen Stok Dapur');
    $response->assertSee('Kelola Stok Dapur dengan Lebih Teratur.');
    $response->assertSee('Inventaris');
    $response->assertSee('Pengingat');
    $response->assertSee('Saran Menu');
    $response->assertSee('Riwayat');
    $response->assertSee('Cara Kerja SegarIn');
    $response->assertSee('Masuk');
    $response->assertSee('Daftar Akun');
});

test('public registration automatically assigns default user role', function () {
    $response = $this->post('/register', [
        'name' => 'Warga SegarIn',
        'email' => 'warga@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        // Coba injeksi parameter role jika ada pihak tidak berwenang mencoba memanipulasi
        'role' => 'admin',
    ]);

    $this->assertAuthenticated();
    $user = User::where('email', 'warga@example.com')->first();
    expect($user)->not->toBeNull()
        ->and($user->role)->toBe('user')
        ->and($user->isUser())->toBeTrue()
        ->and($user->isAdmin())->toBeFalse();

    $response->assertRedirect(route('dashboard'));
});

test('regular user is redirected to user dashboard upon login', function () {
    $user = User::factory()->create([
        'role' => 'user',
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard'));
});

test('admin user is redirected to admin dashboard upon login', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->post('/login', [
        'email' => $admin->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('admin.dashboard'));
});

test('unauthenticated users cannot access admin dashboard', function () {
    $response = $this->get('/admin/dashboard');

    $response->assertRedirect(route('login'));
});

test('regular user cannot access admin dashboard and receives 403 forbidden', function () {
    $regularUser = User::factory()->create([
        'role' => 'user',
    ]);

    $response = $this->actingAs($regularUser)->get('/admin/dashboard');

    $response->assertStatus(403);
});

test('admin can access admin dashboard and manage resources', function () {
    $admin = User::factory()->admin()->create([
        'name' => 'Super Administrator',
    ]);

    $response = $this->actingAs($admin)->get('/admin/dashboard');

    $response->assertStatus(200);
    $response->assertSee('Panel Manajemen SegarIn');
    $response->assertSee('Statistik Seluruh Aplikasi');
    $response->assertSee('Manajemen Kategori Makanan');
    $response->assertSee('Manajemen Resep Cerdas');
    $response->assertSee('Manajemen Tips Penyimpanan');
    $response->assertSee('Manajemen Akun Pengguna');
    $response->assertSee('Super Administrator');
});

test('artisan command segarin:make-admin safely promotes user to admin', function () {
    $user = User::factory()->create([
        'email' => 'calonadmin@segarin.id',
        'role' => 'user',
    ]);

    expect($user->isAdmin())->toBeFalse();

    $this->artisan('segarin:make-admin', ['email' => 'calonadmin@segarin.id'])
        ->expectsConfirmation('Apakah Anda yakin ingin menetapkan akun ['.$user->name.'] ('.$user->email.') sebagai Administrator SegarIn?', 'yes')
        ->assertExitCode(0);

    $user->refresh();
    expect($user->role)->toBe('admin')
        ->and($user->isAdmin())->toBeTrue();
});
