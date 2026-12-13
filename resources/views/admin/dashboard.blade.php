<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Administrator SegarIn — Sistem Manajemen Stok Dapur</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700|playfair-display:500,600,700" rel="stylesheet"/>

    @vite(['resources/css/app.css'])
    @livewireStyles
</head>

<body class="h-full font-sans antialiased bg-[#F7F3EB] text-[#2C3026] selection:bg-[#E8D3B0] selection:text-[#2C3026]"
      x-data="{ sidebarOpen: false }">
<div class="min-h-full flex flex-col lg:flex-row">

    {{-- ── Mobile Backdrop ────────────────────────────────────────────── --}}
    <div x-show="sidebarOpen"
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-[#39442B]/45 backdrop-blur-sm z-40 lg:hidden"
         style="display: none;"></div>

    {{-- ── Sidebar Soft Sand (#EFE8DC) ─────────────────────────────────── --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed inset-y-0 left-0 z-50 w-64 flex flex-col
                  bg-[#EFE8DC] border-r border-[#E2D9C8] text-[#2C3026]
                  transform transition-transform duration-300 ease-in-out
                  lg:static lg:h-screen lg:sticky lg:top-0 shadow-sidebar">

        {{-- Brand Header --}}
        <div class="px-5 py-4 flex items-center justify-between border-b border-[#E2D9C8]">
            <a href="{{ route('admin.dashboard') }}" class="group inline-flex items-center gap-2.5">
                <x-brand-logo size="sm" :tagline="false" :inverted="true" />
                <span class="text-[9px] font-bold uppercase tracking-[0.18em] text-[#9C6B21] px-2 py-0.5 rounded-full
                             border border-[#9C6B21]/25 bg-[#F8EFE0]">Admin</span>
            </a>
            <button type="button" @click="sidebarOpen = false"
                    aria-label="Tutup menu navigasi admin"
                    class="lg:hidden min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-[#6B6A62] hover:text-[#2C3026] rounded-xl hover:bg-[#E2D9C8]/50 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Navigation Menu --}}
        <nav class="flex-1 px-3 py-4 overflow-y-auto space-y-1">
            <p class="px-3 mb-2 mt-1 text-[10px] font-bold uppercase tracking-[0.2em] text-[#9C6B21]">
                Panel Kontrol Admin
            </p>

            {{-- Dashboard Admin (Aktif — Deep Olive Pill) --}}
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-full text-sm font-semibold
                      text-[#FCFBF7] bg-[#39442B] shadow-btn">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 text-[#E8D3B0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span>Dashboard Admin</span>
                </div>
                <span class="w-2 h-2 rounded-full bg-[#E8D3B0] animate-pulse"></span>
            </a>

            {{-- Quick Anchors --}}
            <a href="#galeri-dapur" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-3.5 py-2 rounded-full text-xs font-medium text-[#2C3026]/80 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60 transition-colors">
                <span>🥬</span>
                <span>Pantauan Stok Dapur</span>
            </a>
            <a href="#manajemen-pengguna" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-3.5 py-2 rounded-full text-xs font-medium text-[#2C3026]/80 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60 transition-colors">
                <span>👥</span>
                <span>Manajemen Pengguna</span>
            </a>
            <a href="#kategori-master" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-3.5 py-2 rounded-full text-xs font-medium text-[#2C3026]/80 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60 transition-colors">
                <span>🏷️</span>
                <span>Kategori Bahan Master</span>
            </a>

            {{-- Label Mode User --}}
            <p class="px-3 mb-2 mt-5 text-[10px] font-bold uppercase tracking-[0.2em] text-[#6B6A62]">
                Beralih ke Dapur User
            </p>

            <a href="{{ route('dashboard') }}"
               class="group flex items-center justify-between px-3.5 py-2.5 rounded-full text-sm font-medium
                      text-[#2C3026]/80 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60 transition-colors">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 text-[#556343]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                              d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span>Dashboard Dapur</span>
                </div>
                <svg class="w-3.5 h-3.5 text-[#6B6A62]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>

            <a href="{{ route('inventory') }}"
               class="flex items-center gap-3 px-3.5 py-2 rounded-full text-xs font-medium text-[#2C3026]/80 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60 transition-colors">
                <svg class="w-4 h-4 text-[#556343]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <span>Inventaris Stok</span>
            </a>

            <a href="{{ route('recipes') }}"
               class="flex items-center gap-3 px-3.5 py-2 rounded-full text-xs font-medium text-[#2C3026]/80 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60 transition-colors">
                <svg class="w-4 h-4 text-[#556343]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <span>Saran Menu Olahan</span>
            </a>
        </nav>

        {{-- Admin Profile Card --}}
        <div class="px-4 py-4 border-t border-[#E2D9C8] bg-[#E8DFCE]/55">
            <div class="flex items-center justify-between gap-2.5">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold text-[#FCFBF7] uppercase shrink-0 bg-[#39442B]">
                        {{ substr($admin->name, 0, 2) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-[#2C3026] truncate leading-tight">
                            {{ $admin->name }}
                        </p>
                        <span class="text-[9px] font-bold uppercase tracking-wider text-[#9C6B21]">
                            Super Admin
                        </span>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="submit" title="Keluar" aria-label="Keluar dari akun admin"
                            class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-[#6B6A62] hover:text-[#A6443A] rounded-full hover:bg-[#F7E6E4] transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ── Area Konten Utama ────────────────────────────────────────────── --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-[#F7F3EB]">

        {{-- Topbar Warm Cream --}}
        <header class="sticky top-0 z-30 bg-[#F7F3EB]/92 backdrop-blur-md border-b border-[#E5DDD0]">
            <div class="px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                <div class="flex items-center gap-2.5 sm:gap-3 min-w-0 flex-1">
                    <button type="button" @click="sidebarOpen = true"
                            aria-label="Buka menu navigasi admin"
                            class="lg:hidden shrink-0 min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-xl text-[#6B6A62] hover:bg-[#EFE8DC] transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div class="min-w-0 flex-1">
                        <h1 class="text-base sm:text-lg font-serif font-bold text-[#2C3026] leading-tight truncate">
                            Panel Kontrol Administrator
                        </h1>
                        <p class="text-[11px] sm:text-xs text-[#6B6A62] truncate">
                            {{ now()->translatedFormat('l, d F Y') }} • {{ $admin->name }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                    <a href="{{ route('admin.reports.usage.csv') }}"
                       aria-label="Ekspor CSV"
                       class="inline-flex items-center gap-1.5 px-3 sm:px-4 py-2 rounded-full text-xs font-semibold text-[#2C3026] bg-[#EFE8DC] hover:bg-[#E5DDD0] border border-[#E2D9C8] transition-colors shadow-xs">
                        <svg class="w-3.5 h-3.5 text-[#556343]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span><span class="hidden sm:inline">Ekspor </span>CSV</span>
                    </a>

                    <a href="{{ route('dashboard') }}"
                       class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] transition-colors shadow-btn">
                        <span>Buka Dashboard Dapur</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="btn-press inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold
                                       text-[#2C3026] hover:text-[#A6443A] bg-[#FCFBF7] hover:bg-[#F7E6E4] border border-[#E5DDD0] hover:border-[#A6443A]/30 transition-all shadow-xs">
                            <svg class="w-3.5 h-3.5 text-[#6B6A62]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- Main Content --}}
        <main class="flex-1 p-4 sm:p-6 lg:p-8 overflow-y-auto bg-[#F7F3EB] space-y-7">

            @if(session('status'))
                <div class="flex items-center gap-3 rounded-2xl p-4 text-xs font-semibold text-[#3A5A40] bg-[#E6EFE6] border border-[#3A5A40]/20">
                    <span>✓</span>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="flex items-center gap-3 rounded-2xl p-4 text-xs font-semibold text-[#A6443A] bg-[#F7E6E4] border border-[#A6443A]/20">
                    <span>✕</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-2xl p-4 text-xs text-[#A6443A] bg-[#F7E6E4] border border-[#A6443A]/20 space-y-1">
                    <p class="font-semibold">Periksa kembali data katalog yang Anda kirimkan:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ── 1. Greeting Banner (Konteks Platform Admin) ── --}}
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card">
                <div>
                    <div class="flex items-center gap-2.5 mb-2">
                        <div class="w-5 h-px bg-[#9C6B21]/60"></div>
                        <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#9C6B21]">Panel Manajemen SegarIn · Kontrol Global</span>
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-[#2C3026] leading-tight">
                        Selamat datang, <span class="text-[#556343]">{{ $admin->name }}</span>.
                    </h2>
                    <p class="text-xs sm:text-sm text-[#6B6A62] mt-1 max-w-2xl">
                        Pantau seluruh data stok dapur pengguna, kurasi resep &amp; tips preservasi, serta kelola otoritas akun dalam satu panel.
                    </p>
                </div>

                <div class="flex items-center gap-2.5 text-xs text-[#6B6A62] px-4 py-2 rounded-full bg-[#EFE8DC] border border-[#E2D9C8] self-start sm:self-auto font-mono">
                    <span class="flex items-center gap-1.5 font-semibold text-[#3A5A40]">
                        <span class="w-2 h-2 rounded-full bg-[#3A5A40] animate-pulse"></span>
                        {{ $totalUsages }} Aktivitas
                    </span>
                    <span class="text-[#B2AFA5]">·</span>
                    <span class="font-medium text-[#A6443A]">Waste: {{ $totalWasted }} (Rp {{ number_format($totalLoss, 0, ',', '.') }})</span>
                </div>
            </div>

            {{-- ── 2. Stat Cards (Warm Organic Editorial) ────────────────── --}}
            <div class="flex items-center justify-between pb-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#556343]">Statistik Seluruh Aplikasi</span>
                <span class="text-[11px] text-[#8C8A80]">Pembaruan Real-Time dari Database</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                {{-- Card 1: Stok Aman --}}
                <div class="group relative rounded-2xl p-5 bg-[#FCFBF7] border border-[#E5DDD0] shadow-card">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center bg-[#E6EFE6] text-[#3A5A40]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-bold tracking-wider text-[#3A5A40] bg-[#E6EFE6] px-2.5 py-0.5 rounded-full">
                            Kondisi Baik
                        </span>
                    </div>
                    <div class="font-serif text-3xl sm:text-4xl font-bold text-[#2C3026] leading-none">{{ $safeCount }} <span class="text-sm font-sans font-medium text-[#6B6A62]">bahan</span></div>
                    <div class="text-xs font-semibold text-[#2C3026] mt-2">Stok Aman</div>
                    <p class="text-[11px] text-[#6B6A62] mt-0.5 leading-snug">Masa simpan lebih dari 3 hari</p>
                </div>

                {{-- Card 2: Hampir Kedaluwarsa --}}
                <div class="group relative rounded-2xl p-5 bg-[#FCFBF7] border border-[#E5DDD0] shadow-card">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center bg-[#F8EFE0] text-[#9C6B21]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-bold tracking-wider text-[#9C6B21] bg-[#F8EFE0] px-2.5 py-0.5 rounded-full">
                            Perhatian Khusus
                        </span>
                    </div>
                    <div class="font-serif text-3xl sm:text-4xl font-bold text-[#9C6B21] leading-none">{{ $expiringCount }} <span class="text-sm font-sans font-medium text-[#6B6A62]">bahan</span></div>
                    <div class="text-xs font-semibold text-[#2C3026] mt-2">Hampir Kedaluwarsa</div>
                    <p class="text-[11px] text-[#6B6A62] mt-0.5 leading-snug">Perlu diolah dalam 1 - 3 hari</p>
                </div>

                {{-- Card 3: Sudah Kedaluwarsa --}}
                <div class="group relative rounded-2xl p-5 bg-[#FCFBF7] border border-[#E5DDD0] shadow-card">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center bg-[#F7E6E4] text-[#A6443A]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-bold tracking-wider text-[#A6443A] bg-[#F7E6E4] px-2.5 py-0.5 rounded-full">
                            Tindakan Segera
                        </span>
                    </div>
                    <div class="font-serif text-3xl sm:text-4xl font-bold text-[#A6443A] leading-none">{{ $expiredCount }} <span class="text-sm font-sans font-medium text-[#6B6A62]">bahan</span></div>
                    <div class="text-xs font-semibold text-[#2C3026] mt-2">Sudah Kedaluwarsa</div>
                    <p class="text-[11px] text-[#6B6A62] mt-0.5 leading-snug">Segera periksa dan bersihkan</p>
                </div>

                {{-- Card 4: Total Bahan Makanan Aktif (Deep Olive Highlight) --}}
                <div class="group relative rounded-2xl p-5 bg-[#39442B] text-[#F7F3EB] border border-[#4B583A] shadow-raised">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center bg-[#FCFBF7]/12 text-[#C7D3BA]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#2B3420]/70 border border-[#FCFBF7]/15">
                            <div class="w-10 h-1.5 bg-[#FCFBF7]/20 rounded-full overflow-hidden">
                                <div class="h-full bg-[#A8C4A4] rounded-full transition-all duration-500" style="width: {{ $freshRate }}%;"></div>
                            </div>
                            <span class="text-[10px] font-bold text-[#E6EFE6]">Segar {{ $freshRate }}%</span>
                        </div>
                    </div>
                    <div class="font-serif text-3xl sm:text-4xl font-bold text-[#FCFBF7] leading-none">{{ $activeCount }} <span class="text-sm font-sans font-medium text-[#EFE8DC]/75">bahan</span></div>
                    <div class="text-xs font-semibold text-[#FCFBF7] mt-2">Bahan Aktif Terpantau</div>
                    <p class="text-[11px] text-[#EFE8DC]/70 mt-0.5 leading-snug">Total {{ $users->total() }} akun · {{ $totalInventory }} riwayat stok</p>
                </div>
            </div>

            {{-- ── 3. Dua Kolom: Pantauan Inventaris & Kurasi Resep/Tips ───── --}}
            <div id="galeri-dapur" class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Kolom Kiri: Galeri Pantauan Inventaris Dapur (Filter & Paginasi Server-Side) --}}
                <div class="lg:col-span-2 space-y-4">
                    <div class="p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card">
                        
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-5 border-b border-[#EDE5D8]">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-[#EFE8DC] text-[#556343] flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                </div>
                                <div>
                                    <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#9C6B21]">Galeri Inventaris</span>
                                    <h3 class="font-serif text-lg font-bold text-[#2C3026] leading-tight">Pantauan Inventaris Dapur</h3>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-1 p-1 rounded-full bg-[#EFE8DC] border border-[#E2D9C8] self-start sm:self-auto text-xs font-semibold">
                                @foreach([
                                    'all' => 'Semua (' . $galleryCounts['all'] . ')',
                                    'expiring_soon' => 'Segera Olah (' . $galleryCounts['expiring_soon'] . ')',
                                    'expired' => 'Kedaluwarsa (' . $galleryCounts['expired'] . ')',
                                    'safe' => 'Aman (' . $galleryCounts['safe'] . ')',
                                ] as $statusKey => $statusLabel)
                                    <a href="{{ route('admin.dashboard', array_filter(['gallery_status' => $statusKey === 'all' ? null : $statusKey, 'user_search' => $userSearch !== '' ? $userSearch : null])) }}#galeri-dapur"
                                       class="px-2.5 sm:px-3 py-1.5 rounded-full transition-all whitespace-nowrap {{ $galleryStatus === $statusKey ? 'bg-[#556343] text-[#FCFBF7] shadow-xs' : 'text-[#6B6A62] hover:text-[#2C3026]' }}">
                                        {{ $statusLabel }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        {{-- Item Cards Grid --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-5">
                            @forelse($galleryItems as $item)
                                <x-ui.food-card :item="$item" :ownerName="$item->user->name ?? 'User'" wireKeyPrefix="admin-gallery">
                                    <x-slot:footer>
                                        <span class="font-mono text-[10px] text-[#8C8A80]">
                                            Pemilik: {{ $item->user->name ?? 'User' }}
                                        </span>
                                        <span class="text-xs font-semibold text-[#3A5A40]">
                                            Stok Terverifikasi
                                        </span>
                                    </x-slot:footer>
                                </x-ui.food-card>
                            @empty
                                <div class="col-span-full py-10 text-center text-xs text-[#6B6A62]">
                                    Belum ada bahan pangan aktif yang sesuai filter ini.
                                </div>
                            @endforelse
                        </div>

                        @if($galleryItems->hasPages())
                            <div class="mt-5 pt-4 border-t border-[#EDE5D8]">
                                {{ $galleryItems->fragment('galeri-dapur')->links() }}
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Kolom Kanan: Katalog Kurasi Resep & Tips Penyimpanan --}}
                <div class="space-y-4">
                    <div class="p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[#EDE5D8]">
                            <div>
                                <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#9C6B21]">Manajemen Resep Cerdas</span>
                                <h3 class="font-serif text-lg font-bold text-[#2C3026] leading-tight">Katalog Kurasi Resep ({{ count($recipes) }})</h3>
                            </div>
                            <button type="button"
                                    @click="$dispatch('open-recipe-modal', { mode: 'create' })"
                                    class="btn-press inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[11px] font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] transition-colors shadow-xs">
                                <span>+ Tambah Resep</span>
                            </button>
                        </div>

                        <div class="space-y-2.5 max-h-96 overflow-y-auto pr-1">
                            @forelse($recipes as $rec)
                                <div class="p-3.5 rounded-2xl bg-[#F7F3EB] border border-[#E5DDD0] space-y-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <h4 class="font-serif font-bold text-xs text-[#2C3026]">{{ $rec['title'] }}</h4>
                                        <span class="text-[9px] font-semibold text-[#9C6B21] bg-[#F8EFE0] px-2 py-0.5 rounded-full shrink-0">
                                            {{ $rec['prep_time'] }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-[#6B6A62]">Bahan utama: {{ $rec['target_ingredients'] }}</p>
                                    <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                                        <span class="inline-block text-[10px] text-[#3A5A40] font-semibold bg-[#E6EFE6] px-2 py-0.5 rounded-full">
                                            {{ $rec['category'] }} · {{ $rec['difficulty'] }}
                                        </span>
                                        @if(($rec['id'] ?? 0) > 0)
                                            <div class="flex items-center gap-1.5">
                                                <button type="button"
                                                        @click="$dispatch('open-recipe-modal', @js(['mode' => 'edit', 'recipe' => $rec]))"
                                                        class="px-2.5 py-1 rounded-full text-[10px] font-semibold border border-[#DDD4C6] bg-[#FCFBF7] hover:bg-[#EFE8DC] text-[#2C3026] transition-colors">
                                                    Edit
                                                </button>
                                                <form method="POST"
                                                      action="{{ route('admin.recipes.destroy', $rec['id']) }}"
                                                      data-confirm="Hapus resep {{ $rec['title'] }} dari katalog?"
                                                      onsubmit="return confirm(this.dataset.confirm);"
                                                      class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-[#F7E6E4] hover:bg-[#F0D5D2] text-[#A6443A] transition-colors">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="py-6 text-center text-xs text-[#8C8A80]">Belum ada resep kurasi di katalog.</p>
                            @endforelse
                        </div>

                        <div class="space-y-2.5 pt-3 border-t border-[#EDE5D8]">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#556343] block">Manajemen Tips Penyimpanan</span>
                                    <h4 class="font-serif text-base font-bold text-[#2C3026]">Katalog Kurasi Tips ({{ count($storageTips) }})</h4>
                                </div>
                                <button type="button"
                                        @click="$dispatch('open-tip-modal', { mode: 'create' })"
                                        class="btn-press inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[11px] font-semibold text-[#2C3026] bg-[#EFE8DC] hover:bg-[#E5DDD0] border border-[#E2D9C8] transition-colors">
                                    <span>+ Tambah Tips</span>
                                </button>
                            </div>
                            <div class="space-y-2.5 max-h-80 overflow-y-auto pr-1">
                                @forelse($storageTips as $tip)
                                    <div class="p-3.5 rounded-2xl bg-[#39442B] text-[#F7F3EB] border border-[#4B583A] text-xs space-y-2">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="font-bold text-[#E8D3B0]">{{ $tip['title'] }}</span>
                                            <span class="text-[9px] px-2 py-0.5 rounded-full bg-[#2B3420]/70 text-[#EFE8DC] shrink-0">{{ $tip['priority'] }}</span>
                                        </div>
                                        <p class="text-[11px] text-[#EFE8DC]/85 leading-relaxed">{{ $tip['summary'] }}</p>
                                        @if(($tip['id'] ?? 0) > 0)
                                            <div class="flex items-center justify-end gap-1.5 pt-1">
                                                <button type="button"
                                                        @click="$dispatch('open-tip-modal', @js(['mode' => 'edit', 'tip' => $tip]))"
                                                        class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-[#4B583A] hover:bg-[#556343] text-[#FCFBF7] transition-colors">
                                                    Edit
                                                </button>
                                                <form method="POST"
                                                      action="{{ route('admin.tips.destroy', $tip['id']) }}"
                                                      data-confirm="Hapus tips {{ $tip['title'] }} dari katalog?"
                                                      onsubmit="return confirm(this.dataset.confirm);"
                                                      class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-[#F7E6E4]/90 hover:bg-[#F7E6E4] text-[#A6443A] transition-colors">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                @empty
                                    <p class="py-6 text-center text-xs text-[#8C8A80]">Belum ada panduan tips penyimpanan.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ── 4. Manajemen Pengguna Terdaftar ─────────────────────────── --}}
            <div id="manajemen-pengguna" x-data="{ userQuery: @js($userSearch) }" class="p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-[#EDE5D8]">
                    <div>
                        <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#556343]">Otoritas Pengguna</span>
                        <h3 class="font-serif text-xl font-bold text-[#2C3026]">Manajemen Akun Pengguna</h3>
                        <p class="text-xs text-[#6B6A62] mt-0.5">Kelola hak akses dan pantau keaktifan dapur pengguna terdaftar.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <form method="GET" action="{{ route('admin.dashboard') }}#manajemen-pengguna" class="flex items-center gap-1.5">
                            <input type="text" name="user_search" x-model="userQuery" value="{{ $userSearch }}" placeholder="Cari nama / email..."
                                   aria-label="Cari nama atau email pengguna"
                                   class="px-3.5 py-2 text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] placeholder:text-[#B2AFA5] outline-none focus:border-[#556343] focus:ring-2 focus:ring-[#556343]/15" />
                            <button type="submit"
                                    class="px-3 py-2 text-xs font-semibold rounded-xl bg-[#556343] text-[#FCFBF7] hover:bg-[#445035] transition-colors">
                                Cari
                            </button>
                            @if($userSearch !== '')
                                <a href="{{ route('admin.dashboard') }}#manajemen-pengguna"
                                   class="px-2.5 py-2 text-xs font-semibold rounded-xl border border-[#DDD4C6] text-[#6B6A62] hover:text-[#2C3026]">
                                    Reset
                                </a>
                            @endif
                        </form>
                        <span class="text-xs font-semibold px-3.5 py-2 rounded-full bg-[#EFE8DC] border border-[#E2D9C8] text-[#2C3026]">
                            Total {{ $users->total() }} Pengguna
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-[#2C3026]">
                        <thead>
                            <tr class="text-[10px] font-bold uppercase tracking-wider text-[#6B6A62] border-b border-[#EDE5D8]">
                                <th class="py-3 px-3">Pengguna</th>
                                <th class="py-3 px-3">Role</th>
                                <th class="py-3 px-3">Bahan Tercatat</th>
                                <th class="py-3 px-3">Riwayat Konsumsi</th>
                                <th class="py-3 px-3">Tanggal Bergabung</th>
                                <th class="py-3 px-3 text-right">Aksi Otoritas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EDE5D8]">
                            @foreach($users as $u)
                                <tr data-user-search="{{ strtolower($u->name . ' ' . $u->email) }}"
                                    x-show="userQuery === '' || $el.dataset.userSearch.includes(userQuery.toLowerCase())"
                                    class="hover:bg-[#F7F3EB]/70 transition-colors">
                                    <td class="py-3 px-3">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-full bg-[#556343] text-[#FCFBF7] flex items-center justify-center font-bold text-xs uppercase shrink-0">
                                                {{ substr($u->name, 0, 2) }}
                                            </div>
                                            <div>
                                                <div class="font-semibold text-[#2C3026]">{{ $u->name }}</div>
                                                <div class="text-[10px] text-[#6B6A62] font-mono">{{ $u->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-3">
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full {{ $u->isAdmin() ? 'bg-[#F8EFE0] text-[#9C6B21]' : 'bg-[#E6EFE6] text-[#3A5A40]' }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $u->isAdmin() ? 'bg-[#9C6B21]' : 'bg-[#3A5A40]' }}"></span>
                                            {{ $u->role }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 font-mono font-medium">
                                        {{ $u->food_items_count }} item
                                    </td>
                                    <td class="py-3 px-3 font-mono font-medium">
                                        {{ $u->usages_count }} aktivitas
                                    </td>
                                    <td class="py-3 px-3 text-[#6B6A62]">
                                        {{ $u->created_at->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="py-3 px-3 text-right space-x-1.5">
                                        @if($u->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.toggle-role', $u) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="px-3 py-1 rounded-full text-[11px] font-semibold transition-all border border-[#DDD4C6] bg-[#F7F3EB] hover:bg-[#EFE8DC] text-[#2C3026]">
                                                    Ubah ke {{ $u->isAdmin() ? 'User' : 'Admin' }}
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline"
                                                  data-confirm="Hapus pengguna {{ $u->name }} beserta seluruh data stoknya?"
                                                  onsubmit="return confirm(this.dataset.confirm);">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1 rounded-full text-[11px] font-semibold transition-all bg-[#F7E6E4] hover:bg-[#F0D5D2] text-[#A6443A]">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-[10px] text-[#8C8A80] italic">(Akun Anda)</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($users->hasPages())
                    <div class="pt-3 border-t border-[#EDE5D8]">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>

            {{-- ── 5. Katalog Kurasi Kategori Makanan ──────────────────── --}}
            <div id="kategori-master" class="p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-[#EDE5D8]">
                    <div>
                        <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#9C6B21]">Manajemen Kategori Makanan</span>
                        <h3 class="font-serif text-xl font-bold text-[#2C3026]">Katalog Kurasi Kategori Makanan ({{ count($categories) }})</h3>
                    </div>
                    <button type="button"
                            @click="$dispatch('open-category-modal', { mode: 'create' })"
                            class="btn-press inline-flex items-center gap-1 px-3.5 py-2 rounded-full text-xs font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] transition-colors shadow-xs">
                        <span>+ Tambah Kategori</span>
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pt-2">
                    @foreach($categories as $cat)
                        <div class="p-4 rounded-2xl bg-[#F7F3EB] border border-[#E5DDD0] flex flex-col justify-between space-y-3">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="text-2xl">{{ $cat['icon'] }}</span>
                                    <span class="text-[10px] font-bold text-[#3A5A40] bg-[#E6EFE6] px-2.5 py-0.5 rounded-full">
                                        {{ $cat['items_count'] }} Bahan Terdaftar
                                    </span>
                                </div>
                                <div>
                                    <h4 class="font-serif font-bold text-sm text-[#2C3026]">{{ $cat['name'] }}</h4>
                                    <p class="text-[11px] text-[#9C6B21] font-medium mt-0.5">Lokasi: {{ $cat['default_storage'] }}</p>
                                    <p class="text-[10px] text-[#6B6A62]">Masa simpan rata-rata: {{ $cat['avg_shelf_life'] }}</p>
                                </div>
                            </div>

                            @if(($cat['id'] ?? 0) > 0)
                                <div class="pt-2 border-t border-[#EDE5D8] flex items-center justify-between gap-2">
                                    <span class="text-[10px] font-semibold {{ ($cat['status'] ?? 'Aktif') === 'Aktif' ? 'text-[#3A5A40]' : 'text-[#A6443A]' }}">
                                        {{ $cat['status'] ?? 'Aktif' }}
                                    </span>
                                    <div class="flex items-center gap-1.5">
                                        <button type="button"
                                                @click="$dispatch('open-category-modal', @js(['mode' => 'edit', 'category' => $cat]))"
                                                class="px-2.5 py-1 rounded-full text-[10px] font-semibold border border-[#DDD4C6] bg-[#FCFBF7] hover:bg-[#EFE8DC] text-[#2C3026] transition-colors">
                                            Edit
                                        </button>
                                        <form method="POST"
                                              action="{{ route('admin.categories.destroy', $cat['id']) }}"
                                              data-confirm="Hapus kategori {{ $cat['name'] }} dari katalog?"
                                              onsubmit="return confirm(this.dataset.confirm);"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-[#F7E6E4] hover:bg-[#F0D5D2] text-[#A6443A] transition-colors">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Footer SegarIn --}}
            <x-footer />

        </main>
    </div>
</div>

{{-- ── Modal CRUD Resep Kurasi Admin ────────────────────────────────────── --}}
<div x-data="{
        open: false,
        isEdit: false,
        formAction: '{{ route('admin.recipes.store') }}',
        title: '',
        category: 'Sayuran',
        category_slug: 'sayuran',
        prep_time: '15 Menit',
        difficulty: 'Mudah',
        keyword: '',
        ingredients: '',
        description: '',
        steps: '',
        openModal(payload) {
            this.isEdit = payload?.mode === 'edit' && payload?.recipe?.id;
            if (this.isEdit) {
                const r = payload.recipe;
                this.formAction = '{{ url('/admin/recipes') }}/' + r.id;
                this.title = r.title ?? '';
                this.category = r.category ?? 'Sayuran';
                this.category_slug = r.category_slug ?? 'sayuran';
                this.prep_time = r.prep_time ?? '15 Menit';
                this.difficulty = r.difficulty ?? 'Mudah';
                this.keyword = r.keyword ?? '';
                this.ingredients = Array.isArray(r.matched_ingredients) ? r.matched_ingredients.join(', ') : (r.target_ingredients ?? '');
                this.description = r.description ?? '';
                this.steps = Array.isArray(r.steps) ? r.steps.join('\n') : '';
            } else {
                this.formAction = '{{ route('admin.recipes.store') }}';
                this.title = '';
                this.category = 'Sayuran';
                this.category_slug = 'sayuran';
                this.prep_time = '15 Menit';
                this.difficulty = 'Mudah';
                this.keyword = '';
                this.ingredients = '';
                this.description = '';
                this.steps = '';
            }
            this.open = true;
            this.$nextTick(() => {
                const el = this.$el.querySelector('input:not([type=hidden]), select, textarea, button');
                if (el) el.focus();
            });
        }
     }"
     @open-recipe-modal.window="openModal($event.detail)">
    <x-ui.modal id="admin-recipe-modal"
                mode="alpine"
                alpineTitleExpression="isEdit ? 'Ubah Resep Kurasi' : 'Tambah Resep Kurasi'">
        <form :action="formAction" method="POST" class="p-6 space-y-4 text-xs">
            @csrf
            <template x-if="isEdit">
                <input type="hidden" name="_method" value="PATCH">
            </template>

            <div>
                <label for="admin-recipe-title" class="block font-semibold text-[#2C3026] mb-1">Judul Resep</label>
                <input id="admin-recipe-title" type="text" name="title" x-model="title" required maxlength="150"
                       placeholder="Misal: Tumis Kangkung Terasi"
                       class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="admin-recipe-category" class="block font-semibold text-[#2C3026] mb-1">Label Kategori Menu</label>
                    <input id="admin-recipe-category" type="text" name="category" x-model="category" required maxlength="80"
                           placeholder="Sayuran / Protein Nabati"
                           class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]" />
                </div>
                <div>
                    <label for="admin-recipe-slug" class="block font-semibold text-[#2C3026] mb-1">Tab Filter Standar</label>
                    <select id="admin-recipe-slug" name="category_slug" x-model="category_slug" required
                            class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                        @foreach($recipeCategorySlugs as $slugKey => $slugLabel)
                            <option value="{{ $slugKey }}">{{ $slugLabel }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="admin-recipe-prep" class="block font-semibold text-[#2C3026] mb-1">Waktu Masak</label>
                    <input id="admin-recipe-prep" type="text" name="prep_time" x-model="prep_time" required maxlength="50"
                           placeholder="15 Menit"
                           class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]" />
                </div>
                <div>
                    <label for="admin-recipe-difficulty" class="block font-semibold text-[#2C3026] mb-1">Tingkat Kesulitan</label>
                    <select id="admin-recipe-difficulty" name="difficulty" x-model="difficulty" required
                            class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                        @foreach($recipeDifficulties as $diff)
                            <option value="{{ $diff }}">{{ $diff }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="admin-recipe-ingredients" class="block font-semibold text-[#2C3026] mb-1">Bahan Utama (pisahkan dengan koma)</label>
                    <input id="admin-recipe-ingredients" type="text" name="ingredients" x-model="ingredients" required maxlength="1000"
                           placeholder="Bayam, Bawang Putih"
                           class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]" />
                </div>
                <div>
                    <label for="admin-recipe-keyword" class="block font-semibold text-[#2C3026] mb-1">Kata Kunci Utama (Opsional)</label>
                    <input id="admin-recipe-keyword" type="text" name="keyword" x-model="keyword" maxlength="80"
                           placeholder="Bayam"
                           class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]" />
                </div>
            </div>

            <div>
                <label for="admin-recipe-description" class="block font-semibold text-[#2C3026] mb-1">Deskripsi Singkat</label>
                <textarea id="admin-recipe-description" name="description" x-model="description" rows="2" required maxlength="600"
                          placeholder="Penjelasan manfaat resep untuk menyelamatkan bahan..."
                          class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]"></textarea>
            </div>

            <div>
                <label for="admin-recipe-steps" class="block font-semibold text-[#2C3026] mb-1">Langkah Memasak (1 baris per langkah)</label>
                <textarea id="admin-recipe-steps" name="steps" x-model="steps" rows="4" required maxlength="3000"
                          placeholder="Panaskan minyak zaitun&#10;Tumis bawang putih hingga harum"
                          class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]"></textarea>
            </div>

            <div class="pt-3 flex items-center justify-end gap-2 border-t border-[#EDE5D8]">
                <button type="button" @click="open = false" class="px-4 py-2 rounded-full font-semibold text-[#6B6A62] hover:text-[#2C3026]">Batal</button>
                <button type="submit" class="btn-press px-5 py-2.5 rounded-full font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] shadow-btn">
                    <span x-text="isEdit ? 'Simpan Perubahan' : 'Simpan Resep'"></span>
                </button>
            </div>
        </form>
    </x-ui.modal>
</div>

{{-- ── Modal CRUD Tips Penyimpanan Admin ────────────────────────────────── --}}
<div x-data="{
        open: false,
        isEdit: false,
        formAction: '{{ route('admin.tips.store') }}',
        title: '',
        category: 'sayuran',
        storage: '',
        duration: '',
        priority: 'Standar',
        temp: '',
        do_guidance: '',
        dont_guidance: '',
        openModal(payload) {
            this.isEdit = payload?.mode === 'edit' && payload?.tip?.id;
            if (this.isEdit) {
                const t = payload.tip;
                this.formAction = '{{ url('/admin/tips') }}/' + t.id;
                this.title = t.title ?? '';
                this.category = t.category ?? 'sayuran';
                this.storage = t.storage ?? '';
                this.duration = t.duration ?? '';
                this.priority = t.priority ?? 'Standar';
                this.temp = t.temp ?? '';
                this.do_guidance = t.do_guidance ?? '';
                this.dont_guidance = t.dont_guidance ?? '';
            } else {
                this.formAction = '{{ route('admin.tips.store') }}';
                this.title = '';
                this.category = 'sayuran';
                this.storage = 'Crisper Box';
                this.duration = '5 - 7 Hari';
                this.priority = 'Standar';
                this.temp = '2°C - 5°C';
                this.do_guidance = '';
                this.dont_guidance = '';
            }
            this.open = true;
            this.$nextTick(() => {
                const el = this.$el.querySelector('input:not([type=hidden]), select, textarea, button');
                if (el) el.focus();
            });
        }
     }"
     @open-tip-modal.window="openModal($event.detail)">
    <x-ui.modal id="admin-tip-modal"
                mode="alpine"
                headerVariant="deep"
                alpineTitleExpression="isEdit ? 'Ubah Tips Penyimpanan' : 'Tambah Tips Penyimpanan'">
        <form :action="formAction" method="POST" class="p-6 space-y-4 text-xs">
            @csrf
            <template x-if="isEdit">
                <input type="hidden" name="_method" value="PATCH">
            </template>

            <div>
                <label for="admin-tip-title" class="block font-semibold text-[#2C3026] mb-1">Judul Panduan</label>
                <input id="admin-tip-title" type="text" name="title" x-model="title" required maxlength="150"
                       placeholder="Misal: Cara Menyimpan Daun Kemangi"
                       class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="admin-tip-category" class="block font-semibold text-[#2C3026] mb-1">Kategori</label>
                    <select id="admin-tip-category" name="category" x-model="category" required
                            class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                        @foreach($tipCategories as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="admin-tip-priority" class="block font-semibold text-[#2C3026] mb-1">Prioritas</label>
                    <select id="admin-tip-priority" name="priority" x-model="priority" required
                            class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                        @foreach($tipPriorities as $prio)
                            <option value="{{ $prio }}">{{ $prio }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label for="admin-tip-storage" class="block font-semibold text-[#2C3026] mb-1">Lokasi Simpan</label>
                    <input id="admin-tip-storage" type="text" name="storage" x-model="storage" required maxlength="120"
                           class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]" />
                </div>
                <div>
                    <label for="admin-tip-duration" class="block font-semibold text-[#2C3026] mb-1">Estimasi Tahan</label>
                    <input id="admin-tip-duration" type="text" name="duration" x-model="duration" required maxlength="80"
                           class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]" />
                </div>
                <div>
                    <label for="admin-tip-temp" class="block font-semibold text-[#2C3026] mb-1">Suhu Ideal</label>
                    <input id="admin-tip-temp" type="text" name="temp" x-model="temp" required maxlength="60"
                           class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]" />
                </div>
            </div>

            <div>
                <label for="admin-tip-do" class="block font-semibold text-[#3A5A40] mb-1">Langkah Dianjurkan (Do)</label>
                <textarea id="admin-tip-do" name="do_guidance" x-model="do_guidance" rows="2" required maxlength="1000"
                          class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]"></textarea>
            </div>

            <div>
                <label for="admin-tip-dont" class="block font-semibold text-[#A6443A] mb-1">Hindari Kesalahan (Don't)</label>
                <textarea id="admin-tip-dont" name="dont_guidance" x-model="dont_guidance" rows="2" required maxlength="1000"
                          class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]"></textarea>
            </div>

            <div class="pt-3 flex items-center justify-end gap-2 border-t border-[#EDE5D8]">
                <button type="button" @click="open = false" class="px-4 py-2 rounded-full font-semibold text-[#6B6A62] hover:text-[#2C3026]">Batal</button>
                <button type="submit" class="btn-press px-5 py-2.5 rounded-full font-semibold text-[#FCFBF7] bg-[#39442B] hover:bg-[#2B3420] shadow-btn">
                    <span x-text="isEdit ? 'Simpan Perubahan' : 'Simpan Tips'"></span>
                </button>
            </div>
        </form>
    </x-ui.modal>
</div>

{{-- ── Modal CRUD Kategori Bahan Makanan Admin ──────────────────────────── --}}
<div x-data="{
        open: false,
        isEdit: false,
        formAction: '{{ route('admin.categories.store') }}',
        name: '',
        icon: '🥬',
        default_storage: 'Kulkas',
        avg_shelf_life: '5 - 7 Hari',
        status: 'Aktif',
        openModal(payload) {
            this.isEdit = payload?.mode === 'edit' && payload?.category?.id;
            if (this.isEdit) {
                const c = payload.category;
                this.formAction = '{{ url('/admin/categories') }}/' + c.id;
                this.name = c.name ?? '';
                this.icon = c.icon ?? '🥬';
                this.default_storage = c.default_storage ?? 'Kulkas';
                this.avg_shelf_life = c.avg_shelf_life ?? '5 - 7 Hari';
                this.status = c.status ?? 'Aktif';
            } else {
                this.formAction = '{{ route('admin.categories.store') }}';
                this.name = '';
                this.icon = '🥬';
                this.default_storage = 'Kulkas';
                this.avg_shelf_life = '5 - 7 Hari';
                this.status = 'Aktif';
            }
            this.open = true;
            this.$nextTick(() => {
                const el = this.$el.querySelector('input:not([type=hidden]), select, textarea, button');
                if (el) el.focus();
            });
        }
     }"
     @open-category-modal.window="openModal($event.detail)">
    <x-ui.modal id="admin-category-modal"
                mode="alpine"
                maxWidth="max-w-md"
                alpineTitleExpression="isEdit ? 'Ubah Kategori Bahan' : 'Tambah Kategori Bahan'">
        <form :action="formAction" method="POST" class="p-6 space-y-4 text-xs">
            @csrf
            <template x-if="isEdit">
                <input type="hidden" name="_method" value="PATCH">
            </template>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="sm:col-span-2">
                    <label for="admin-category-name" class="block font-semibold text-[#2C3026] mb-1">Nama Kategori</label>
                    <input id="admin-category-name" type="text" name="name" x-model="name" required maxlength="80"
                           placeholder="Misal: Umbi-umbian"
                           class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]" />
                </div>
                <div>
                    <label for="admin-category-icon" class="block font-semibold text-[#2C3026] mb-1">Ikon Emoji</label>
                    <input id="admin-category-icon" type="text" name="icon" x-model="icon" maxlength="16"
                           placeholder="🥬"
                           class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]" />
                </div>
            </div>

            <div>
                <label for="admin-category-storage" class="block font-semibold text-[#2C3026] mb-1">Lokasi Simpan Default</label>
                <input id="admin-category-storage" type="text" name="default_storage" x-model="default_storage" required maxlength="120"
                       placeholder="Crisper Box / Rak dapur"
                       class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="admin-category-shelf-life" class="block font-semibold text-[#2C3026] mb-1">Rata-rata Masa Simpan</label>
                    <input id="admin-category-shelf-life" type="text" name="avg_shelf_life" x-model="avg_shelf_life" required maxlength="80"
                           placeholder="5 - 10 Hari"
                           class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]" />
                </div>
                <div>
                    <label for="admin-category-status" class="block font-semibold text-[#2C3026] mb-1">Status</label>
                    <select id="admin-category-status" name="status" x-model="status"
                            class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="pt-3 flex items-center justify-end gap-2 border-t border-[#EDE5D8]">
                <button type="button" @click="open = false" class="px-4 py-2 rounded-full font-semibold text-[#6B6A62] hover:text-[#2C3026]">Batal</button>
                <button type="submit" class="btn-press px-5 py-2.5 rounded-full font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] shadow-btn">
                    <span x-text="isEdit ? 'Simpan Perubahan' : 'Simpan Kategori'"></span>
                </button>
            </div>
        </form>
    </x-ui.modal>
</div>

@livewireScripts
</body>
</html>
