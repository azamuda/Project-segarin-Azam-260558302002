<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaman Tidak Ditemukan (404) — SegarIn</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700|playfair-display:500,600,700&display=swap" rel="stylesheet"/>

    @vite(['resources/css/app.css'])
</head>
<body class="min-h-full font-sans antialiased bg-[#F7F3EB] text-[#2C3026] flex flex-col items-center justify-center px-5 py-12 relative overflow-hidden">
    <svg class="pointer-events-none fixed -bottom-10 -right-10 h-72 w-72 text-[#556343]/[0.07]" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true">
        <path d="M175 180 C130 135, 95 95, 35 25" stroke-linecap="round"/>
        <path d="M118 122 C88 125, 65 106, 62 78 C92 78, 114 96, 118 122 Z"/>
        <path d="M142 146 C158 118, 178 102, 192 108 C184 134, 166 146, 142 146 Z"/>
    </svg>

    <div class="relative z-10 w-full max-w-lg rounded-3xl border border-[#E5DDD0] bg-[#FCFBF7] p-8 sm:p-10 text-center shadow-card space-y-6">
        <div class="flex justify-center">
            <x-brand-logo size="md" :tagline="false" :inverted="true" />
        </div>

        <div class="space-y-2">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F8EFE0] border border-[#7D5312]/25 px-3 py-1 text-xs font-bold uppercase tracking-[0.2em] text-[#7D5312]">
                Galat 404
            </span>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#2C3026]">
                Halaman Tidak Ditemukan
            </h1>
            <p class="text-sm text-[#5A5952] leading-relaxed">
                Maaf, halaman dapur yang Anda cari tidak tersedia atau tautannya sudah berpindah.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                   class="btn-press inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-full bg-[#556343] px-6 py-3 text-xs font-semibold text-[#FCFBF7] shadow-btn hover:bg-[#445035] transition-all">
                    <span>Kembali ke Dashboard</span>
                </a>
            @else
                <a href="{{ route('home') }}"
                   class="btn-press inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-full bg-[#556343] px-6 py-3 text-xs font-semibold text-[#FCFBF7] shadow-btn hover:bg-[#445035] transition-all">
                    <span>Kembali ke Beranda</span>
                </a>
            @endauth

            <a href="{{ route('home') }}"
               class="inline-flex w-full sm:w-auto items-center justify-center rounded-full border border-[#E5DDD0] bg-[#EFE8DC] px-6 py-3 text-xs font-semibold text-[#2C3026] hover:bg-[#E2D9C8] transition-colors">
                Halaman Utama
            </a>
        </div>
    </div>
</body>
</html>
