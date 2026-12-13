<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $metaDescription ?? 'Masuk atau daftar ke SegarIn untuk mengelola stok dapur, memantau masa simpan bahan makanan, dan mengurangi limbah pangan keluarga.' }}">
    <meta name="theme-color" content="#556343">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="SegarIn">
    <meta property="og:title" content="{{ $title ?? 'SegarIn' }}">
    <meta property="og:description" content="{{ $metaDescription ?? 'Masuk atau daftar ke SegarIn untuk mengelola stok dapur, memantau masa simpan bahan makanan, dan mengurangi limbah pangan keluarga.' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/smart-kitchen-3d.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? 'SegarIn' }}">
    <meta name="twitter:description" content="{{ $metaDescription ?? 'Kelola stok bahan dapur lebih teratur dan bebas mubazir bersama SegarIn.' }}">
    <meta name="twitter:image" content="{{ asset('images/smart-kitchen-3d.jpg') }}">

    <title>{{ $title ?? 'SegarIn' }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:500,600,700|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css'])
    @livewireStyles
</head>
<body class="min-h-screen bg-[#F7F3EB] text-[#2C3026] antialiased">
    <div class="flex min-h-screen flex-col lg:flex-row">

        {{-- SISI KIRI (50% Desktop): Visual Editorial Dapur Hangat tanpa wajah manusia --}}
        <aside class="relative flex min-h-[260px] flex-col justify-between overflow-hidden bg-[#39442B] p-7 text-[#F7F3EB] sm:p-10 lg:w-1/2 lg:min-h-screen lg:p-12">
            <picture class="absolute inset-0 h-full w-full">
                <source srcset="{{ asset('images/editorial-pantry.webp') }}" type="image/webp" />
                <img src="{{ asset('images/editorial-pantry.jpg') }}"
                     alt="Rak pantry dapur yang tertata rapi dengan stoples kaca dan pencahayaan hangat"
                     width="1200"
                     height="896"
                     fetchpriority="high"
                     decoding="async"
                     class="h-full w-full object-cover object-center" />
            </picture>

            {{-- Soft Deep Olive Editorial Gradient Overlay --}}
            <div class="absolute inset-0 bg-gradient-to-t from-[#39442B]/92 via-[#39442B]/65 to-[#39442B]/75"></div>

            {{-- Botanical subtle line-art --}}
            <svg class="pointer-events-none absolute -right-10 bottom-10 h-60 w-60 text-[#FCFBF7]/[0.07]" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                <path d="M25 175 C 60 120, 105 80, 175 25" />
                <path d="M68 122 C 45 100, 48 72, 74 58 C 90 84, 88 108, 68 122 Z" />
                <path d="M110 88 C 134 94, 154 78, 156 54 C 132 56, 114 70, 110 88 Z" />
            </svg>

            <div class="relative z-10 flex items-center justify-between">
                <a href="{{ route('home') }}" class="min-h-[44px] inline-flex items-center focus:outline-none">
                    <x-brand-logo size="md" :inverted="false" :tagline="true" />
                </a>

                <a href="{{ route('home') }}" class="min-h-[44px] inline-flex items-center rounded-full border border-[#FCFBF7]/25 bg-[#FCFBF7]/10 px-4 py-2 text-xs font-semibold text-[#FCFBF7] backdrop-blur-sm transition-colors hover:bg-[#FCFBF7]/20">
                    &larr; Beranda
                </a>
            </div>

            <div class="relative z-10 mt-10 max-w-md space-y-5 lg:mt-0">
                <p class="font-serif text-4xl leading-none text-[#C6D3BF]" aria-hidden="true">&ldquo;</p>
                <p class="font-serif text-2xl font-semibold leading-snug text-[#FCFBF7] sm:text-3xl">
                    Dapur teratur, bahan makanan terjaga, tanpa ada yang terbuang.
                </p>
                <div class="flex flex-wrap gap-2 pt-1 text-xs text-[#EFE8DC]/90">
                    <span class="rounded-full border border-[#FCFBF7]/20 bg-[#FCFBF7]/10 px-3 py-1 backdrop-blur-xs">Pantau Kedaluwarsa</span>
                    <span class="rounded-full border border-[#FCFBF7]/20 bg-[#FCFBF7]/10 px-3 py-1 backdrop-blur-xs">Saran Menu Anti-Basi</span>
                </div>
            </div>
        </aside>

        {{-- SISI KANAN (50% Desktop): Form Area pada Warm Cream --}}
        <main class="relative flex flex-1 flex-col items-center justify-center overflow-hidden bg-[#F7F3EB] px-5 py-10 sm:px-10 lg:w-1/2 lg:px-16">
            {{-- Subtle Botanical Line-Art Corner Ornament --}}
            <svg class="pointer-events-none absolute -bottom-8 -right-8 h-60 w-60 text-[#556343]/[0.06]" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true">
                <path d="M175 180 C130 135, 95 95, 35 25" stroke-linecap="round"/>
                <path d="M118 122 C88 125, 65 106, 62 78 C92 78, 114 96, 118 122 Z"/>
                <path d="M142 146 C158 118, 178 102, 192 108 C184 134, 166 146, 142 146 Z"/>
            </svg>

            <div class="relative z-10 w-full max-w-md space-y-5">
                @if (session('status'))
                    <div class="flex items-center gap-3 rounded-2xl border border-[#CFE0CF] bg-[#E6EFE6] px-4 py-3 text-sm font-medium text-[#3A5A40]">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                <div class="rounded-3xl border border-[#E5DDD0] bg-[#FCFBF7] p-7 shadow-sm sm:p-9">
                    {{ $slot }}
                </div>

                <p class="text-center text-xs text-[#5A5952]">
                    &copy; {{ date('Y') }} SegarIn &bull; Manajemen Stok Dapur Keluarga
                </p>
            </div>
        </main>
    </div>
@livewireScripts
</body>
</html>
