<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Models\User;
use Livewire\Livewire;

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
    Livewire::test(Register::class)
        ->set('name', 'Warga SegarIn')
        ->set('email', 'warga@example.com')
        ->set('password', 'password123')
        ->set('password_confirmation', 'password123')
        ->call('register')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticated();
    $user = User::where('email', 'warga@example.com')->first();
    expect($user)->not->toBeNull()
        ->and($user->role)->toBe('user')
        ->and($user->isUser())->toBeTrue()
        ->and($user->isAdmin())->toBeFalse();
});

test('regular user is redirected to user dashboard upon login', function () {
    $user = User::factory()->create([
        'role' => 'user',
    ]);

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'password')
        ->call('authenticate')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticated();
});

test('admin user is redirected to admin dashboard upon login', function () {
    $admin = User::factory()->admin()->create();

    Livewire::test(Login::class)
        ->set('email', $admin->email)
        ->set('password', 'password')
        ->call('authenticate')
        ->assertHasNoErrors()
        ->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticated();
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

test('admin user role endpoint enforces patch method and numeric route constraint', function () {
    $admin = User::factory()->admin()->create();
    $target = User::factory()->create(['role' => 'user']);

    $this->actingAs($admin);

    $this->post("/admin/users/{$target->id}/role")->assertMethodNotAllowed();
    $this->patch('/admin/users/abc/role')->assertNotFound();
    $this->delete('/admin/users/abc')->assertNotFound();

    $this->patch(route('admin.users.toggle-role', $target))
        ->assertRedirect();

    expect($target->fresh()?->role)->toBe('admin');
});
