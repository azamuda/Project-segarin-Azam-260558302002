<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Administrator SegarIn — Sistem Manajemen Stok Dapur</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700|playfair-display:500,600,700" rel="stylesheet"/>

    @vite(['resources/css/app.css'])
    @livewireStyles
</head>

<body class="h-full font-sans antialiased bg-[#F7F3EB] text-[#2C3026] selection:bg-[#E8D3B0] selection:text-[#2C3026]"
      x-data="{ sidebarOpen: false }">
<div class="min-h-full flex flex-col lg:flex-row">

    @include('admin.partials.sidebar')

    {{-- ── Area Konten Utama ────────────────────────────────────────────── --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-[#F7F3EB]">

        {{-- Topbar Warm Cream --}}
        <header class="sticky top-0 z-30 bg-[#F7F3EB]/92 backdrop-blur-md border-b border-[#E5DDD0]">
            <div class="px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                <div class="flex items-center gap-2.5 sm:gap-3 min-w-0 flex-1">
                    <button type="button" @click="sidebarOpen = true"
                            aria-label="Buka menu navigasi admin"
                            class="lg:hidden shrink-0 min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-xl text-[#5A5952] hover:bg-[#EFE8DC] transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div class="min-w-0 flex-1">
                        <h1 class="text-base sm:text-lg font-serif font-bold text-[#2C3026] leading-tight truncate">
                            Panel Kontrol Administrator
                        </h1>
                        <p class="text-xs sm:text-xs text-[#5A5952] truncate">
                            {{ now()->translatedFormat('l, d F Y') }} • {{ $admin->name }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                    <a href="{{ route('admin.reports.usage.csv') }}"
                       aria-label="Ekspor CSV"
                       class="min-h-[44px] inline-flex items-center gap-1.5 px-3 sm:px-4 py-2 rounded-full text-xs font-semibold text-[#2C3026] bg-[#EFE8DC] hover:bg-[#E5DDD0] border border-[#E2D9C8] transition-colors shadow-xs">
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
                                class="btn-press min-h-[44px] inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold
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

            @include('admin.partials.stats-cards')

            {{-- ── 3. Dua Kolom: Pantauan Inventaris & Kurasi Resep/Tips ───── --}}
            <div id="galeri-dapur" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                @include('admin.partials.gallery')
                @include('admin.partials.catalog-panels')
            </div>

            @include('admin.partials.users-and-categories')

            {{-- Footer SegarIn --}}
            <x-footer />

        </main>
    </div>
</div>

@include('admin.partials.catalog-modals')

@livewireScripts
</body>
</html>
