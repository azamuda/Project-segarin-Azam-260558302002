<?php

use App\Models\User;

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
