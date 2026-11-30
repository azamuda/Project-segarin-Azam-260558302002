<?php

test('landing page footer renders all columns, links, and identity properly', function () {
    $response = $this->get(route('home'));

    $response->assertStatus(200);

    // Footer container
    $response->assertSee('id="kontak"', false);

    // Kolom 1 — Identitas SegarIn
    $response->assertSee('Segar');
    $response->assertSee('In');
    $response->assertSee('Aplikasi pengelolaan inventaris bahan dapur dan pencegahan pemborosan makanan.');
    $response->assertSee('Jangan sampai basi sebelum dimakan.');

    // Kolom 2 — Navigasi
    $response->assertSee('Navigasi');
    $response->assertSee('href="#beranda"', false);
    $response->assertSee('href="#fitur"', false);
    $response->assertSee('href="#cara-kerja"', false);
    $response->assertSee('href="#tentang"', false);
    $response->assertSee('Beranda');
    $response->assertSee('Fitur Inventaris');
    $response->assertSee('Cara Kerja');
    $response->assertSee('Tentang SegarIn');

    // Kolom 3 — Informasi Project
    $response->assertSee('Informasi Project');
    $response->assertSee('Final Project Pengembangan Aplikasi Web.');
    $response->assertSee('Laravel');
    $response->assertSee('SQLite');
    $response->assertSee('Tailwind CSS v4');
    $response->assertSee('Livewire');
    $response->assertSee('href="mailto:pengembang@segarin.local"', false);

    // Bagian Copyright & Portal Masuk
    $response->assertSee('Hak cipta dilindungi.');
    $response->assertSee('Versi 1.0');
    $response->assertSee(route('login'));
    $response->assertSee('Portal Masuk');
});
