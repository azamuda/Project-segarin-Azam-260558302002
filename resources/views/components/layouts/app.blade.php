<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SegarIn' }} — Manajemen Stok Dapur</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700|playfair-display:500,600,700" rel="stylesheet"/>

    @vite(['resources/css/app.css'])
    @livewireStyles
</head>

@php
    $currentPageTitle = match (request()->route()?->getName()) {
        'dashboard' => 'Dashboard Persediaan',
        'inventory' => 'Inventaris Bahan Dapur',
        'shopping' => 'Daftar Belanja Keluarga',
        'history' => 'Riwayat Penggunaan & Limbah',
        'recipes' => 'Saran Menu Olahan Cerdas',
        'assistant' => 'Tanya Asisten Dapur AI',
        'statistics' => 'Statistik & Analisis Food Waste',
        'tips' => 'Tips Penyimpanan Bahan',
        'profile' => 'Profil & Keamanan Akun',
        default => 'SegarIn Dashboard',
    };
@endphp

<body class="h-full font-sans antialiased bg-[#F7F3EB] text-[#2C3026] selection:bg-[#E8D3B0] selection:text-[#2C3026]"
      x-data="{ sidebarOpen: false, urgentCount: {{ $expiringCount ?? 0 }}, shoppingCount: {{ $pendingShoppingCount ?? 0 }}, userName: @js(auth()->user()->name ?? 'Pengguna') }"
      @shell-sync.window="urgentCount = $event.detail.urgentCount; shoppingCount = $event.detail.shoppingCount; if ($event.detail.userName) userName = $event.detail.userName;">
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
            <a href="{{ route('dashboard') }}" wire:navigate @click="sidebarOpen = false" class="group inline-flex items-center gap-2.5">
                <x-brand-logo size="sm" :tagline="false" :inverted="true" />
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#5A5952] px-2 py-0.5 rounded-full
                             border border-[#DDD4C6] bg-[#FCFBF7]">v1.0</span>
            </a>
            <button type="button" @click="sidebarOpen = false"
                    aria-label="Tutup menu navigasi"
                    class="lg:hidden min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-[#5A5952] hover:text-[#2C3026] rounded-xl hover:bg-[#E2D9C8]/50 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Navigation Menu --}}
        <nav class="flex-1 px-3 py-4 overflow-y-auto space-y-1">

            {{-- Label grup --}}
            <p class="px-3 mb-2 mt-1 text-xs font-bold uppercase tracking-[0.2em] text-[#5A5952]">
                Menu Utama
            </p>

            {{-- 1. Dashboard --}}
            <a href="{{ route('dashboard') }}" wire:navigate @click="sidebarOpen = false"
               class="group flex items-center justify-between px-3.5 py-2.5 rounded-full text-sm font-medium transition-all duration-150
                      {{ request()->routeIs('dashboard')
                          ? 'bg-[#556343] text-[#FCFBF7] shadow-btn font-semibold'
                          : 'text-[#2C3026]/80 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dashboard') ? 'text-[#FCFBF7]' : 'text-[#556343]' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                              d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span>Dashboard</span>
                </div>
            </a>

            {{-- 2. Inventaris Stok --}}
            <a href="{{ route('inventory') }}" wire:navigate @click="sidebarOpen = false"
               class="group flex items-center justify-between px-3.5 py-2.5 rounded-full text-sm font-medium transition-all duration-150
                      {{ request()->routeIs('inventory')
                          ? 'bg-[#556343] text-[#FCFBF7] shadow-btn font-semibold'
                          : 'text-[#2C3026]/80 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('inventory') ? 'text-[#FCFBF7]' : 'text-[#556343]' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span>Inventaris Stok</span>
                </div>
                <span x-show="urgentCount > 0" x-text="urgentCount" x-cloak
                      class="text-xs font-bold px-2 py-0.5 rounded-full {{ request()->routeIs('inventory') ? 'bg-[#FCFBF7] text-[#556343]' : 'bg-[#F8EFE0] text-[#7D5312] border border-[#7D5312]/20' }}">
                    {{ $expiringCount ?? 0 }}
                </span>
            </a>

            {{-- 3. Daftar Belanja --}}
            <a href="{{ route('shopping') }}" wire:navigate @click="sidebarOpen = false"
               class="group flex items-center justify-between px-3.5 py-2.5 rounded-full text-sm font-medium transition-all duration-150
                      {{ request()->routeIs('shopping')
                          ? 'bg-[#556343] text-[#FCFBF7] shadow-btn font-semibold'
                          : 'text-[#2C3026]/80 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('shopping') ? 'text-[#FCFBF7]' : 'text-[#556343]' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    <span>Daftar Belanja</span>
                </div>
                <span x-show="shoppingCount > 0" x-text="shoppingCount" x-cloak
                      class="text-xs font-bold px-2 py-0.5 rounded-full {{ request()->routeIs('shopping') ? 'bg-[#FCFBF7] text-[#556343]' : 'bg-[#FCFBF7] text-[#5A5952] border border-[#E5DDD0]' }}">
                    {{ $pendingShoppingCount ?? 0 }}
                </span>
            </a>

            {{-- 4. Riwayat Penggunaan --}}
            <a href="{{ route('history') }}" wire:navigate @click="sidebarOpen = false"
               class="group flex items-center justify-between px-3.5 py-2.5 rounded-full text-sm font-medium transition-all duration-150
                      {{ request()->routeIs('history')
                          ? 'bg-[#556343] text-[#FCFBF7] shadow-btn font-semibold'
                          : 'text-[#2C3026]/80 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('history') ? 'text-[#FCFBF7]' : 'text-[#556343]' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Riwayat Penggunaan</span>
                </div>
            </a>

            {{-- Label Wawasan & Resep --}}
            <p class="px-3 mb-2 mt-5 text-xs font-bold uppercase tracking-[0.2em] text-[#5A5952]">
                Wawasan &amp; Resep
            </p>

            {{-- 5. Saran Menu Olahan --}}
            <a href="{{ route('recipes') }}" wire:navigate @click="sidebarOpen = false"
               class="group flex items-center justify-between px-3.5 py-2.5 rounded-full text-sm font-medium transition-all duration-150
                      {{ request()->routeIs('recipes')
                          ? 'bg-[#556343] text-[#FCFBF7] shadow-btn font-semibold'
                          : 'text-[#2C3026]/80 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('recipes') ? 'text-[#FCFBF7]' : 'text-[#556343]' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <span>Saran Menu Olahan</span>
                </div>
                <span class="text-xs font-bold px-2 py-0.5 rounded-full tracking-wide {{ request()->routeIs('recipes') ? 'bg-[#FCFBF7] text-[#556343]' : 'bg-[#F8EFE0] text-[#7D5312]' }}">
                    Anti-Basi
                </span>
            </a>

            {{-- 5b. Tanya Asisten AI --}}
            <a href="{{ route('assistant') }}" wire:navigate @click="sidebarOpen = false"
               class="group flex items-center justify-between px-3.5 py-2.5 rounded-full text-sm font-medium transition-all duration-150
                      {{ request()->routeIs('assistant')
                          ? 'bg-[#556343] text-[#FCFBF7] shadow-btn font-semibold'
                          : 'text-[#2C3026]/80 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('assistant') ? 'text-[#FCFBF7]' : 'text-[#556343]' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                              d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                    <span>Tanya Asisten AI</span>
                </div>
                <span class="text-xs font-bold px-2 py-0.5 rounded-full tracking-wide {{ request()->routeIs('assistant') ? 'bg-[#FCFBF7] text-[#556343]' : 'bg-[#E6EFE6] text-[#3A5A40]' }}">
                    AI
                </span>
            </a>

            {{-- 6. Statistik & Food Waste --}}
            <a href="{{ route('statistics') }}" wire:navigate @click="sidebarOpen = false"
               class="group flex items-center justify-between px-3.5 py-2.5 rounded-full text-sm font-medium transition-all duration-150
                      {{ request()->routeIs('statistics')
                          ? 'bg-[#556343] text-[#FCFBF7] shadow-btn font-semibold'
                          : 'text-[#2C3026]/80 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('statistics') ? 'text-[#FCFBF7]' : 'text-[#556343]' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span>Statistik &amp; Food Waste</span>
                </div>
            </a>

            {{-- 7. Tips Penyimpanan --}}
            <a href="{{ route('tips') }}" wire:navigate @click="sidebarOpen = false"
               class="group flex items-center justify-between px-3.5 py-2.5 rounded-full text-sm font-medium transition-all duration-150
                      {{ request()->routeIs('tips')
                          ? 'bg-[#556343] text-[#FCFBF7] shadow-btn font-semibold'
                          : 'text-[#2C3026]/80 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('tips') ? 'text-[#FCFBF7]' : 'text-[#556343]' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                    <span>Tips Penyimpanan</span>
                </div>
            </a>

            {{-- Label Pengaturan --}}
            <p class="px-3 mb-2 mt-5 text-xs font-bold uppercase tracking-[0.2em] text-[#5A5952]">
                Pengaturan
            </p>

            {{-- 8. Profil Pengguna --}}
            <a href="{{ route('profile') }}" wire:navigate @click="sidebarOpen = false"
               class="group flex items-center justify-between px-3.5 py-2.5 rounded-full text-sm font-medium transition-all duration-150
                      {{ request()->routeIs('profile')
                          ? 'bg-[#556343] text-[#FCFBF7] shadow-btn font-semibold'
                          : 'text-[#2C3026]/80 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('profile') ? 'text-[#FCFBF7]' : 'text-[#556343]' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>Profil Pengguna</span>
                </div>
            </a>

            {{-- Panel Administrator (Admin Only) --}}
            @if(auth()->user()?->isAdmin())
            <div class="pt-4 mt-3 border-t border-[#E2D9C8]">
                <p class="px-3 mb-2 text-xs font-bold uppercase tracking-[0.2em] text-[#7D5312]">
                    Otoritas Khusus
                </p>
                <a href="{{ route('admin.dashboard') }}" @click="sidebarOpen = false"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-full text-xs font-semibold
                          text-[#FCFBF7] bg-[#39442B] hover:bg-[#556343] transition-all duration-150 shadow-xs">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2 h-2 rounded-full bg-[#E8D3B0] animate-pulse"></span>
                        <span>Panel Administrator</span>
                    </div>
                    <svg class="w-3.5 h-3.5 text-[#E8D3B0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            @endif
        </nav>

        {{-- User Profile Card (Inisial tanpa foto orang) --}}
        <div class="px-4 py-4 border-t border-[#E2D9C8] bg-[#E8DFCE]/55">
            <div class="flex items-center justify-between gap-2.5">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold text-[#FCFBF7] bg-[#556343] uppercase shrink-0 shadow-xs"
                         x-text="(userName || 'U').slice(0, 2)">
                        {{ substr(auth()->user()->name ?? 'U', 0, 2) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-[#2C3026] truncate leading-tight" x-text="userName">
                            {{ auth()->user()->name ?? 'Pengguna' }}
                        </p>
                        <p class="text-xs text-[#5A5952] truncate mt-0.5">
                            {{ auth()->user()->email ?? '' }}
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="submit" title="Keluar dari akun" aria-label="Keluar dari akun"
                            class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-[#5A5952] hover:text-[#A6443A] rounded-full hover:bg-[#F7E6E4] transition-all duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ── Area Konten Utama (Warm Cream #F7F3EB) ───────────────────────── --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-[#F7F3EB]">

        {{-- Seamless Topbar --}}
        <header class="sticky top-0 z-30 bg-[#F7F3EB]/92 backdrop-blur-md border-b border-[#E5DDD0]">
            <div class="px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">

                {{-- Kiri --}}
                <div class="flex items-center gap-2.5 sm:gap-3 min-w-0 flex-1">
                    <button type="button" @click="sidebarOpen = true"
                            aria-label="Buka menu navigasi"
                            class="lg:hidden shrink-0 min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-xl text-[#5A5952] hover:bg-[#EFE8DC] transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div class="min-w-0 flex-1 flex items-center gap-3">
                        <div class="min-w-0 flex-1">
                            <p class="text-base sm:text-lg font-serif font-bold text-[#2C3026] leading-tight truncate">
                                {{ $currentPageTitle }}
                            </p>
                            <p class="text-xs sm:text-xs text-[#5A5952] flex items-center gap-1.5 min-w-0">
                                <span class="truncate">{{ now()->translatedFormat('l, d F Y') }}</span>
                                <span class="text-[#5F5E57] hidden sm:inline shrink-0">•</span>
                                <span class="text-xs font-medium text-[#556343] hidden sm:inline truncate" x-text="userName">{{ auth()->user()->name }}</span>
                            </p>
                        </div>

                        {{-- Soft Earthy Role Pill --}}
                        <span class="hidden md:inline-flex shrink-0 items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ auth()->user()->isAdmin() ? 'bg-[#F8EFE0] text-[#7D5312] border border-[#7D5312]/20' : 'bg-[#E6EFE6] text-[#3A5A40] border border-[#3A5A40]/20' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ auth()->user()->isAdmin() ? 'bg-[#7D5312]' : 'bg-[#3A5A40]' }}"></span>
                            <span>{{ strtoupper(auth()->user()->role ?? 'USER') }}</span>
                        </span>
                    </div>
                </div>

                {{-- Kanan: Pill Olive "+ Tambah Stok" & Outline Cream "Keluar" --}}
                <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                    @if(!request()->routeIs('inventory'))
                        <a href="{{ route('inventory', ['create' => 1]) }}" wire:navigate
                           aria-label="Tambah Stok"
                           title="Tambah Stok"
                           class="inline-flex min-w-[44px] min-h-[44px] sm:min-w-0 sm:min-h-0 items-center justify-center gap-1.5 px-2.5 sm:px-4 py-2 rounded-full text-xs font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] transition-all shadow-btn btn-press">
                            <svg class="w-4 h-4 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span class="hidden sm:inline">Tambah Stok</span>
                        </a>
                    @endif

                    @if(auth()->user()?->isAdmin() && !request()->routeIs('admin.*'))
                        <a href="{{ route('admin.dashboard') }}"
                           class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-semibold text-[#7D5312] bg-[#F8EFE0] border border-[#7D5312]/25 hover:bg-[#EFE8DC] transition-colors">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#7D5312]"></span>
                            <span>Mode Admin</span>
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="btn-press inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold
                                       text-[#2C3026] hover:text-[#A6443A] bg-[#FCFBF7] hover:bg-[#F7E6E4] border border-[#E5DDD0] hover:border-[#A6443A]/30 transition-all shadow-xs">
                            <svg class="w-3.5 h-3.5 text-[#5A5952]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- Toast Notifikasi Melayang Livewire Event --}}
        <div x-data="{ show: false, message: '', timer: null }"
             @notify.window="message = $event.detail.message; show = true; clearTimeout(timer); timer = setTimeout(() => show = false, 4500)"
             x-show="show"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="-translate-y-4 opacity-0"
             x-transition:enter-end="translate-y-0 opacity-100"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="translate-y-0 opacity-100"
             x-transition:leave-end="-translate-y-4 opacity-0"
             class="fixed top-5 left-4 right-4 sm:left-auto sm:right-5 z-50 sm:max-w-sm bg-[#39442B] text-[#F7F3EB] px-4 py-3 rounded-full shadow-raised border border-[#556343] flex items-center gap-3 backdrop-blur-sm"
             style="display: none;">
            <div class="w-6 h-6 rounded-full bg-[#556343] flex items-center justify-center text-[#FCFBF7] font-bold text-xs shrink-0">
                ✓
            </div>
            <span class="text-xs font-semibold text-[#FCFBF7] leading-snug flex-1" x-text="message"></span>
            <button type="button" @click="show = false" aria-label="Tutup notifikasi" class="ml-1 min-w-[44px] min-h-[44px] -my-2 -mr-2 inline-flex items-center justify-center rounded-full text-[#EFE8DC]/70 hover:text-[#FCFBF7] text-xs shrink-0">✕</button>
        </div>

        {{-- Konten Halaman --}}
        <main class="flex-1 p-4 sm:p-6 lg:p-8 overflow-y-auto bg-[#F7F3EB]">

            @if(session('status'))
                <div class="mb-6 flex items-center gap-3 rounded-2xl px-4 py-3 text-sm bg-[#E6EFE6] border border-[#3A5A40]/20 text-[#3A5A40]">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('status') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</div>

@livewireScripts
</body>
</html>
