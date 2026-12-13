<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SegarIn — Sistem Manajemen Stok Dapur dan Pengurangan Pemborosan Pangan Keluarga">
    <title>SegarIn — Manajemen Stok Dapur &amp; Kontrol Kedaluwarsa</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700|playfair-display:500,600,700,700i" rel="stylesheet"/>

    @vite(['resources/css/app.css'])
</head>
<body class="min-h-full font-sans antialiased bg-[#F7F3EB] text-[#2C3026] flex flex-col justify-between selection:bg-[#E6EFE6] selection:text-[#39442B]">

    {{-- ── Seamless Warm Cream Navbar ────────────────────────────────────── --}}
    <header class="sticky top-0 z-40 bg-[#F7F3EB]/92 backdrop-blur-md border-b border-[#E5DDD0]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-[74px]">

                <a href="{{ route('home') }}"
                   class="group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#556343]/40 rounded-full">
                    <x-brand-logo size="md" :tagline="false" :inverted="true" />
                </a>

                {{-- Desktop Nav --}}
                <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-[#6B6A62]">
                    @foreach(['#beranda' => 'Beranda', '#fitur' => 'Fitur', '#cara-kerja' => 'Cara Kerja', '#tentang' => 'Tentang', '#kontak' => 'Kontak'] as $href => $label)
                        <a href="{{ $href }}"
                           class="hover:text-[#2C3026] transition-colors duration-150 relative group py-1">
                            {{ $label }}
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 rounded-full bg-[#556343] transition-all duration-200 group-hover:w-full"></span>
                        </a>
                    @endforeach
                </nav>

                {{-- Auth CTA --}}
                <div class="hidden sm:flex items-center gap-3">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}"
                               class="btn-press inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-semibold uppercase tracking-wider bg-[#556343] hover:bg-[#445035] text-[#FCFBF7] transition-all shadow-btn">
                                <span>Panel Admin</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}"
                               class="btn-press inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-semibold uppercase tracking-wider bg-[#556343] hover:bg-[#445035] text-[#FCFBF7] transition-all shadow-btn">
                                <span>Buka Dashboard</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                           class="px-4 py-2 rounded-full text-sm font-semibold text-[#2C3026]/80 hover:text-[#556343] transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="btn-press px-5 py-2.5 rounded-full text-xs font-semibold uppercase tracking-wider bg-[#556343] hover:bg-[#445035] text-[#FCFBF7] transition-all shadow-btn">
                            Daftar Akun
                        </a>
                    @endauth
                </div>

                {{-- Mobile Toggle --}}
                <button type="button" onclick="toggleMobileMenu()"
                        class="md:hidden min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-full text-[#2C3026] hover:bg-[#EFE8DC] transition-colors"
                        aria-label="Toggle menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden md:hidden px-4 pt-3 pb-5 space-y-1 bg-[#EFE8DC] border-t border-[#E2D9C8]">
            @foreach(['#beranda' => 'Beranda', '#fitur' => 'Fitur', '#cara-kerja' => 'Cara Kerja', '#tentang' => 'Tentang', '#kontak' => 'Kontak'] as $href => $label)
                <a href="{{ $href }}" onclick="toggleMobileMenu()"
                   class="block py-2 px-3 rounded-xl text-sm font-medium text-[#2C3026] hover:bg-[#FCFBF7] transition-colors">
                    {{ $label }}
                </a>
            @endforeach
            <div class="pt-3 flex flex-col gap-2 border-t border-[#E2D9C8]">
                @auth
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}"
                       class="w-full text-center py-2.5 rounded-full text-xs font-semibold uppercase tracking-wider bg-[#556343] text-[#FCFBF7]">
                        {{ auth()->user()->role === 'admin' ? 'Panel Admin' : 'Buka Dashboard' }}
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="w-full text-center py-2.5 rounded-full text-xs font-semibold text-[#2C3026] bg-[#FCFBF7] border border-[#DDD4C6]">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="w-full text-center py-2.5 rounded-full text-xs font-semibold uppercase tracking-wider bg-[#556343] text-[#FCFBF7]">
                        Daftar Akun
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">

        {{-- ── HERO SECTION (Warm Organic Editorial + Curved Wave) ───────── --}}
        <section id="beranda" class="relative overflow-hidden bg-[#F7F3EB] pb-24 sm:pb-32 pt-12 sm:pt-16 lg:pt-20">
            {{-- Full-Width Seamless Desktop Kitchen Backdrop (Right-Aligned, Blended into Warm Cream) --}}
            <div class="hidden lg:block absolute inset-y-0 right-0 w-[58%] pointer-events-none overflow-hidden">
                <picture class="block w-full h-full">
                    <source srcset="{{ asset('images/smart-kitchen-3d.webp') }}" type="image/webp" />
                    <img src="{{ asset('images/smart-kitchen-3d.jpg') }}"
                         alt="Dapur Pintar Modern Sage-Green SegarIn"
                         class="w-full h-full object-cover object-center"
                         loading="eager" />
                </picture>
                {{-- Smooth Horizontal & Vertical Warm Cream Blending --}}
                <div class="absolute inset-0 bg-gradient-to-r from-[#F7F3EB] via-[#F7F3EB]/45 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-[#F7F3EB]/70 via-transparent to-[#F7F3EB]/25"></div>
            </div>

            {{-- Subtle Botanical Line-Art Corner Ornament --}}
            <svg class="absolute -top-6 -left-10 w-64 h-64 text-[#556343]/[0.06] pointer-events-none" viewBox="0 0 240 240" fill="none" aria-hidden="true">
                <path d="M20 220 C50 150, 95 95, 195 35" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <path d="M85 140 C55 110, 50 75, 75 50 C102 68, 108 105, 85 140 Z" stroke="currentColor" stroke-width="1.5"/>
                <path d="M125 100 C150 92, 180 100, 195 125 C165 135, 138 125, 125 100 Z" stroke="currentColor" stroke-width="1.5"/>
            </svg>

            <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                    {{-- Copy Kiri --}}
                    <div class="lg:col-span-6 space-y-6">
                        <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-[#EFE8DC] border border-[#E2D9C8]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#556343]"></span>
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#556343]">
                                Manajemen Stok Dapur
                            </span>
                        </div>

                        <h1 class="font-serif text-4xl sm:text-5xl lg:text-[3.35rem] font-bold leading-[1.1] tracking-tight text-[#2C3026]">
                            Kelola Stok Dapur dengan Lebih Teratur.
                        </h1>

                        <p class="text-base sm:text-lg leading-relaxed text-[#6B6A62] max-w-md">
                            SegarIn membantu Anda memantau bahan makanan, mengetahui tanggal kedaluwarsa, dan mengurangi pemborosan di dapur secara alami.
                        </p>

                        {{-- CTA Pills --}}
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
                            @auth
                                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}"
                                   class="btn-press inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full text-sm font-semibold bg-[#556343] hover:bg-[#445035] text-[#FCFBF7] transition-all shadow-btn">
                                    <span>Buka Dashboard</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                            @else
                                <a href="{{ route('register') }}"
                                   class="btn-press inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full text-sm font-semibold bg-[#556343] hover:bg-[#445035] text-[#FCFBF7] transition-all shadow-btn">
                                    <span>Mulai Gratis</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                                <a href="#fitur"
                                   class="btn-press inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full text-sm font-semibold text-[#2C3026] bg-[#FCFBF7] hover:bg-[#EFE8DC] border border-[#DDD4C6] transition-all">
                                    Pelajari Fitur
                                </a>
                            @endauth
                        </div>

                        {{-- Subtle Editorial Highlights --}}
                        <div class="flex flex-wrap items-center gap-5 pt-4 border-t border-[#E5DDD0] text-xs text-[#6B6A62]">
                            @foreach(['Tanpa biaya langganan', 'Multi-lokasi simpan', 'Pengingat masa simpan'] as $point)
                                <div class="flex items-center gap-2">
                                    <span class="w-4 h-4 rounded-full bg-[#E6EFE6] text-[#3A5A40] flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                    <span>{{ $point }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Visual Kanan: Floating Glassmorphic Badges di Atas Foto Dapur --}}
                    <div class="lg:col-span-6 relative">
                        {{-- Desktop Overlay Badges over Seamless Full-Bleed Backdrop --}}
                        <div class="hidden lg:block relative min-h-[420px]">
                            <div class="absolute top-6 left-4 inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold backdrop-blur-md bg-[#FCFBF7]/92 border border-[#E5DDD0] text-[#2C3026] shadow-card">
                                <span class="w-2 h-2 rounded-full bg-[#3A5A40] animate-pulse"></span>
                                <span>4°C Kulkas</span>
                                <span class="text-[#B2AFA5]">·</span>
                                <span class="text-[#6B6A62] font-normal">64% Lembab</span>
                            </div>

                            <div class="absolute top-6 right-0 inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold backdrop-blur-md bg-[#F8EFE0]/94 border border-[#E8D3B0] text-[#9C6B21] shadow-card">
                                <span>⏱️ Segera Olah: 2 Bahan</span>
                            </div>

                            <div class="absolute bottom-8 right-0 flex items-center gap-3 px-4 py-3.5 rounded-2xl backdrop-blur-md bg-[#FCFBF7]/94 border border-[#E5DDD0] shadow-raised max-w-xs">
                                <div class="w-10 h-10 rounded-full bg-[#E6EFE6] text-[#3A5A40] flex items-center justify-center shrink-0 text-base">
                                    🥬
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-[#2C3026] truncate">Bayam Hijau &amp; Tomat Ceri</p>
                                    <p class="text-[11px] text-[#3A5A40] font-medium">Aman: 2 Bahan · Terpantau rapi</p>
                                </div>
                            </div>
                        </div>

                        {{-- Mobile & Tablet Seamless Kitchen Card --}}
                        <div class="lg:hidden relative rounded-3xl overflow-hidden bg-[#EFE8DC] border border-[#E5DDD0] shadow-raised">
                            <div class="relative aspect-[16/11] overflow-hidden">
                                <picture class="block w-full h-full">
                                    <source srcset="{{ asset('images/smart-kitchen-3d.webp') }}" type="image/webp" />
                                    <img src="{{ asset('images/smart-kitchen-3d.jpg') }}"
                                         alt="Dapur Pintar Modern Sage-Green SegarIn"
                                         class="w-full h-full object-cover"
                                         loading="eager" />
                                </picture>
                                <div class="absolute inset-0 bg-gradient-to-tr from-[#39442B]/30 via-transparent to-[#F7F3EB]/15 pointer-events-none"></div>

                                <div class="absolute top-3.5 left-3.5 right-3.5 flex flex-wrap items-center justify-between gap-2 z-20">
                                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold backdrop-blur-md bg-[#FCFBF7]/90 border border-[#E5DDD0] text-[#2C3026] shadow-xs">
                                        <span class="w-2 h-2 rounded-full bg-[#3A5A40] animate-pulse"></span>
                                        <span>4°C Kulkas</span>
                                        <span class="text-[#B2AFA5]">·</span>
                                        <span class="text-[#6B6A62] font-normal">64% Lembab</span>
                                    </div>

                                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold backdrop-blur-md bg-[#F8EFE0]/92 border border-[#E8D3B0] text-[#9C6B21] shadow-xs">
                                        <span>⏱️ Segera Olah: 2 Bahan</span>
                                    </div>
                                </div>

                                <div class="hidden sm:flex absolute bottom-3.5 right-3.5 z-20 items-center gap-3 px-4 py-3 rounded-2xl backdrop-blur-md bg-[#FCFBF7]/92 border border-[#E5DDD0] shadow-card max-w-xs">
                                    <div class="w-9 h-9 rounded-full bg-[#E6EFE6] text-[#3A5A40] flex items-center justify-center shrink-0 text-sm">
                                        🥬
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-[#2C3026] truncate">Bayam Hijau &amp; Tomat Ceri</p>
                                        <p class="text-[11px] text-[#3A5A40] font-medium">Aman: 2 Bahan · Terpantau rapi</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Organic Curved Wave Bottom Edge --}}
            <div class="absolute bottom-0 left-0 right-0 z-10 w-full overflow-hidden leading-none pointer-events-none">
                <svg class="relative block w-full h-10 sm:h-16 text-[#FCFBF7]" viewBox="0 0 1440 80" preserveAspectRatio="none">
                    <path fill="currentColor" d="M0,48 C320,88 720,0 1120,44 C1280,62 1380,58 1440,40 L1440,80 L0,80 Z"></path>
                </svg>
            </div>
        </section>

        {{-- ── SECTION FITUR ("Solusi Cerdas untuk Dapur Anda.") ─────────── --}}
        <section id="fitur" class="relative overflow-hidden py-16 sm:py-24 bg-[#FCFBF7]">
            {{-- Subtle Botanical Line-Art Corner Ornament --}}
            <svg class="absolute -top-6 -right-8 w-56 h-56 text-[#556343]/[0.05] pointer-events-none" viewBox="0 0 200 200" fill="none" aria-hidden="true">
                <path d="M180 20 C130 60, 95 100, 40 175" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                <path d="M115 80 C145 72, 168 85, 175 112 C145 120, 125 108, 115 80 Z" stroke="currentColor" stroke-width="1.4"/>
                <path d="M85 118 C55 112, 38 92, 42 66 C70 72, 86 92, 85 118 Z" stroke="currentColor" stroke-width="1.4"/>
            </svg>

            <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl mb-12">
                    <div class="inline-flex items-center gap-2 mb-3">
                        <span class="w-5 h-px bg-[#9C6B21]"></span>
                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#9C6B21]">Fitur Utama</span>
                    </div>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold leading-tight text-[#2C3026]">
                        Solusi Cerdas untuk Dapur Anda.
                    </h2>
                    <p class="text-sm sm:text-base mt-3 leading-relaxed text-[#6B6A62]">
                        Pendekatan fungsional dan hangat untuk menjaga bahan makanan tetap terorganisir dan bernilai setiap hari.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach([
                        [
                            'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
                            'title' => 'Pemantau Stok',
                            'tag' => 'Inventaris',
                            'desc' => 'Catat bahan makanan lengkap dengan kategori, lokasi simpan di kulkas atau pantry, dan foto opsional.',
                            'bg' => 'from-[#EFE8DC] to-[#F7F3EB]',
                        ],
                        [
                            'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                            'title' => 'Kalkulator Masa Kedaluwarsa',
                            'tag' => 'Pengingat',
                            'desc' => 'Hitung sisa hari simpan otomatis dengan penanda lembut sebelum bahan melewati batas segar.',
                            'bg' => 'from-[#F8EFE0] to-[#FCFBF7]',
                        ],
                        [
                            'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                            'title' => 'Rencana Masak & Olahan',
                            'tag' => 'Saran Menu',
                            'desc' => 'Racik ide masakan rumahan praktis dari bahan yang tersedia agar tidak terlewat di sudut kulkas.',
                            'bg' => 'from-[#E6EFE6] to-[#FCFBF7]',
                        ],
                        [
                            'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                            'title' => 'Inspirasi Anti-Mubazir',
                            'tag' => 'Riwayat',
                            'desc' => 'Evaluasi riwayat konsumsi dan statistik penghematan belanja dapur keluarga secara berkala.',
                            'bg' => 'from-[#DCE6D8] via-[#E6EFE6]/70 to-[#FCFBF7]',
                        ],
                    ] as $feat)
                        <div class="p-6 rounded-3xl bg-gradient-to-br {{ $feat['bg'] }} border border-[#E5DDD0] shadow-card hover:shadow-card-hover transition-all duration-200 hover:-translate-y-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-5">
                                    <div class="w-11 h-11 rounded-full bg-[#556343] text-[#FCFBF7] flex items-center justify-center shadow-xs">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $feat['icon'] }}"/>
                                        </svg>
                                    </div>
                                    <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-[#FCFBF7] border border-[#E5DDD0] text-[#556343]">
                                        {{ $feat['tag'] }}
                                    </span>
                                </div>
                                <h3 class="font-serif text-lg font-bold mb-2 text-[#2C3026]">{{ $feat['title'] }}</h3>
                                <p class="text-xs leading-relaxed text-[#6B6A62]">{{ $feat['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ── SECTION GALERI ("Galeri Dapur SegarIn") ────────────────────── --}}
        <section class="py-16 sm:py-24 bg-[#F7F3EB] border-y border-[#E5DDD0]">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                    <div>
                        <div class="inline-flex items-center gap-2 mb-2">
                            <span class="w-5 h-px bg-[#9C6B21]"></span>
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#9C6B21]">Visual Ruang Dapur</span>
                        </div>
                        <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#2C3026]">
                            Galeri Dapur SegarIn
                        </h2>
                    </div>
                    <p class="text-sm text-[#6B6A62] max-w-md">
                        Inspirasi tata kelola kulkas, rak pantry kedap udara, dan persiapan bahan harian yang rapi serta bebas mubazir.
                    </p>
                </div>

                {{-- Bento Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
                    <div class="md:col-span-7 relative rounded-3xl overflow-hidden border border-[#E5DDD0] shadow-card group h-72 sm:h-80">
                        <picture class="block w-full h-full">
                            <source srcset="{{ asset('images/editorial-fridge.webp') }}" type="image/webp" />
                            <img src="{{ asset('images/editorial-fridge.jpg') }}"
                                 alt="Kulkas Terorganisir SegarIn"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                 loading="lazy" />
                        </picture>
                        <div class="absolute inset-0 bg-gradient-to-t from-[#39442B]/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-5 left-5 right-5 text-[#FCFBF7]">
                            <span class="text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-full bg-[#FCFBF7]/20 backdrop-blur-xs">Zona Dingin · 2–4°C</span>
                            <h3 class="font-serif text-xl font-bold mt-2">Kulkas Rapi, Kesegaran Terjaga</h3>
                        </div>
                    </div>

                    <div class="md:col-span-5 relative rounded-3xl overflow-hidden border border-[#E5DDD0] shadow-card group h-72 sm:h-80">
                        <picture class="block w-full h-full">
                            <source srcset="{{ asset('images/editorial-pantry.webp') }}" type="image/webp" />
                            <img src="{{ asset('images/editorial-pantry.jpg') }}"
                                 alt="Pantry Minimalis Tertata"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                 loading="lazy" />
                        </picture>
                        <div class="absolute inset-0 bg-gradient-to-t from-[#39442B]/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-5 left-5 right-5 text-[#FCFBF7]">
                            <span class="text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-full bg-[#FCFBF7]/20 backdrop-blur-xs">Pantry Kering</span>
                            <h3 class="font-serif text-xl font-bold mt-2">Wadah Kaca &amp; Label Masa Simpan</h3>
                        </div>
                    </div>

                    <div class="md:col-span-5 relative rounded-3xl overflow-hidden border border-[#E5DDD0] shadow-card group h-64">
                        <picture class="block w-full h-full">
                            <source srcset="{{ asset('images/editorial-produce.webp') }}" type="image/webp" />
                            <img src="{{ asset('images/editorial-produce.jpg') }}"
                                 alt="Bahan Segar Pilihan"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                 loading="lazy" />
                        </picture>
                        <div class="absolute inset-0 bg-gradient-to-t from-[#39442B]/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-5 left-5 right-5 text-[#FCFBF7]">
                            <span class="text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-full bg-[#FCFBF7]/20 backdrop-blur-xs">Prioritas Olah</span>
                            <h3 class="font-serif text-lg font-bold mt-2">Bahan Harian Siap Masak</h3>
                        </div>
                    </div>

                    <div class="md:col-span-7 relative rounded-3xl overflow-hidden border border-[#E5DDD0] shadow-card group h-64">
                        <picture class="block w-full h-full">
                            <source srcset="{{ asset('images/smart-kitchen-3d.webp') }}" type="image/webp" />
                            <img src="{{ asset('images/smart-kitchen-3d.jpg') }}"
                                 alt="Ekosistem Dapur Keluarga"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                 loading="lazy" />
                        </picture>
                        <div class="absolute inset-0 bg-gradient-to-t from-[#39442B]/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-5 left-5 right-5 text-[#FCFBF7]">
                            <span class="text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-full bg-[#FCFBF7]/20 backdrop-blur-xs">Ekosistem Terpadu</span>
                            <h3 class="font-serif text-lg font-bold mt-2">Satu Pantauan untuk Seluruh Dapur</h3>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ── SECTION ALUR KERJA ("Alur Kerja Kami" + Blob Deep Olive) ──── --}}
        <section id="cara-kerja" class="relative overflow-hidden py-16 sm:py-24 bg-[#FCFBF7]">
            {{-- Subtle Botanical Line-Art Corner Ornament --}}
            <svg class="absolute -bottom-8 -left-10 w-56 h-56 text-[#556343]/[0.05] pointer-events-none" viewBox="0 0 200 200" fill="none" aria-hidden="true">
                <path d="M20 180 C65 130, 105 90, 165 25" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                <path d="M72 122 C44 102, 42 74, 66 56 C86 78, 88 104, 72 122 Z" stroke="currentColor" stroke-width="1.4"/>
            </svg>

            <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                    {{-- Kiri: 5 Langkah Alur Kerja --}}
                    <div class="lg:col-span-7 space-y-8">
                        <div>
                            <div class="inline-flex items-center gap-2 mb-2">
                                <span class="w-5 h-px bg-[#9C6B21]"></span>
                                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#9C6B21]">Cara Kerja SegarIn</span>
                            </div>
                            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#2C3026]">
                                Alur Kerja Kami
                            </h2>
                            <p class="text-sm text-[#6B6A62] mt-2">
                                Lima langkah terstruktur dari saat bahan tiba di dapur hingga diolah tepat waktu.
                            </p>
                        </div>

                        <div class="relative grid grid-cols-1 sm:grid-cols-5 gap-4">
                            {{-- Horizontal dashed connector line on desktop --}}
                            <div class="hidden sm:block absolute top-9 left-8 right-8 border-t border-dashed border-[#556343]/30 pointer-events-none" aria-hidden="true"></div>

                            @foreach([
                                ['n' => '1', 'title' => 'Daftar', 'desc' => 'Buat akun dapur keluarga gratis.'],
                                ['n' => '2', 'title' => 'Hubungkan Sensor', 'desc' => 'Atur lokasi kulkas, freezer & pantry.'],
                                ['n' => '3', 'title' => 'Pantau', 'desc' => 'Lihat masa simpan secara real-time.'],
                                ['n' => '4', 'title' => 'Dapatkan Pengingat', 'desc' => 'Sinyal lembut sebelum kedaluwarsa.'],
                                ['n' => '5', 'title' => 'Kurangi Sampah', 'desc' => 'Olah dengan resep cerdas & hemat.'],
                            ] as $step)
                                <div class="relative z-10 p-4 rounded-2xl bg-[#F7F3EB] border border-[#E5DDD0] flex flex-col items-start gap-3">
                                    <div class="w-10 h-10 rounded-full bg-[#556343] text-[#FCFBF7] flex items-center justify-center font-serif font-bold text-sm shadow-xs">
                                        {{ $step['n'] }}
                                    </div>
                                    <div>
                                        <h3 class="font-serif font-bold text-sm text-[#2C3026]">{{ $step['title'] }}</h3>
                                        <p class="text-[11px] text-[#6B6A62] mt-1 leading-relaxed">{{ $step['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Kanan: Organic Deep Olive Highlight Card --}}
                    <div class="lg:col-span-5">
                        <div class="relative p-8 sm:p-10 rounded-[2.25rem] bg-[#39442B] text-[#F7F3EB] shadow-raised overflow-hidden">
                            <svg class="absolute -top-8 -right-8 w-44 h-44 text-[#FCFBF7]/[0.06] pointer-events-none" viewBox="0 0 200 200" fill="none" aria-hidden="true">
                                <path d="M170 20 C110 55, 75 95, 45 170" stroke="currentColor" stroke-width="2"/>
                                <path d="M95 95 C135 80, 165 95, 168 128 C132 136, 106 122, 95 95 Z" stroke="currentColor" stroke-width="1.5"/>
                            </svg>

                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#E8D3B0]">Keunggulan Utama</span>
                            <h3 class="font-serif text-2xl sm:text-3xl font-bold mt-2 leading-snug text-[#FCFBF7]">
                                Mengapa Memilih SegarIn
                            </h3>

                            <ul class="mt-6 space-y-4">
                                @foreach([
                                    ['title' => 'Bebas mubazir', 'desc' => 'Setiap bahan berisiko kedaluwarsa langsung diprioritaskan dengan ide masakan.'],
                                    ['title' => 'Selalu terpantau', 'desc' => 'Status aman, hampir kedaluwarsa, hingga daftar belanja tersinkronisasi otomatis.'],
                                    ['title' => 'Hemat anggaran', 'desc' => 'Cegah pembelian ganda dan pantau nilai rupiah bahan yang berhasil diselamatkan.'],
                                ] as $reason)
                                    <li class="flex items-start gap-3">
                                        <span class="mt-0.5 w-6 h-6 rounded-full bg-[#556343] text-[#E8D3B0] flex items-center justify-center shrink-0">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        </span>
                                        <div>
                                            <p class="font-serif font-bold text-base text-[#FCFBF7]">{{ $reason['title'] }}</p>
                                            <p class="text-xs text-[#EFE8DC]/75 mt-0.5 leading-relaxed">{{ $reason['desc'] }}</p>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- ── SECTION TENTANG & TESTIMONI ("Kisah Dapur Kita" - NO Faces) ── --}}
        <section id="tentang" class="py-16 sm:py-24 bg-[#F7F3EB] border-t border-[#E5DDD0]">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <div class="text-center max-w-2xl mx-auto space-y-3">
                    <div class="inline-flex items-center gap-2">
                        <span class="w-6 h-px bg-[#9C6B21]"></span>
                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#9C6B21]">Tentang &amp; Kisah Nyata</span>
                        <span class="w-6 h-px bg-[#9C6B21]"></span>
                    </div>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#2C3026]">
                        Kisah Dapur Kita
                    </h2>
                    <p class="text-sm text-[#6B6A62] leading-relaxed">
                        SegarIn dirancang untuk membantu keluarga mengorganisasi bahan pangan dengan tenang, hangat, dan terukur.
                    </p>
                </div>

                {{-- 3 Text-Only Testimonial Cards (Strictly No Portraits/Avatars) --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach([
                        [
                            'quote' => 'Sejak mencatat stok sayur dan daging di SegarIn, tidak ada lagi sayuran yang layu terlupakan di rak bawah kulkas.',
                            'author' => 'Dapur Keluarga Pratama',
                            'role' => 'Pengguna Rumah Tangga · Bandung',
                        ],
                        [
                            'quote' => 'Fitur saran menu dari bahan yang hampir kedaluwarsa sangat membantu saat bingung menentukan menu makan malam cepat.',
                            'author' => 'Rumah Tangga Sari & Raka',
                            'role' => 'Pengguna Aktif · Yogyakarta',
                        ],
                        [
                            'quote' => 'Daftar belanja yang langsung terhubung ke stok kulkas membuat belanja mingguan jauh lebih hemat dan tidak dobel beli.',
                            'author' => 'Dapur Ibu Ratna',
                            'role' => 'Pengguna Keluarga · Surabaya',
                        ],
                    ] as $story)
                        <div class="p-7 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card flex flex-col justify-between space-y-6">
                            <div>
                                <div class="font-serif text-5xl leading-none text-[#556343] select-none">&ldquo;</div>
                                <p class="text-sm text-[#2C3026] leading-relaxed -mt-2">
                                    {{ $story['quote'] }}
                                </p>
                            </div>
                            <div class="pt-4 border-t border-[#EDE5D8]">
                                <p class="font-serif font-bold text-sm text-[#2C3026]">{{ $story['author'] }}</p>
                                <p class="text-xs text-[#6B6A62] mt-0.5">{{ $story['role'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ── CTA BANNER (Deep Olive Rounded Card) ─────────────────────── --}}
        <section class="py-12 sm:py-16 bg-[#F7F3EB]">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="relative rounded-3xl bg-[#39442B] text-[#F7F3EB] px-6 py-12 sm:px-12 sm:py-16 text-center overflow-hidden shadow-raised">
                    <svg class="absolute -bottom-10 -left-10 w-52 h-52 text-[#FCFBF7]/[0.05] pointer-events-none" viewBox="0 0 200 200" fill="none" aria-hidden="true">
                        <path d="M20 180 C70 140, 110 95, 170 30" stroke="currentColor" stroke-width="2"/>
                        <path d="M80 120 C50 90, 50 55, 80 42 C102 65, 102 98, 80 120 Z" stroke="currentColor" stroke-width="1.5"/>
                    </svg>

                    <div class="relative z-10 max-w-2xl mx-auto space-y-6">
                        <span class="inline-block text-[10px] font-bold uppercase tracking-[0.2em] text-[#E8D3B0]">
                            Mulai Kebiasaan Baru
                        </span>
                        <h2 class="font-serif text-3xl sm:text-4xl font-bold leading-tight text-[#FCFBF7]">
                            Mari buat dapur Anda lebih teratur dan bebas mubazir.
                        </h2>
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
                            @auth
                                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}"
                                   class="btn-press w-full sm:w-auto px-8 py-3.5 rounded-full text-xs font-bold uppercase tracking-wider bg-[#F7F3EB] hover:bg-[#FCFBF7] text-[#39442B] transition-all shadow-card">
                                    Kembali ke Dashboard
                                </a>
                            @else
                                <a href="{{ route('register') }}"
                                   class="btn-press w-full sm:w-auto px-8 py-3.5 rounded-full text-xs font-bold uppercase tracking-wider bg-[#F7F3EB] hover:bg-[#FCFBF7] text-[#39442B] transition-all shadow-card">
                                    Daftar Sekarang
                                </a>
                                <a href="{{ route('login') }}"
                                   class="btn-press w-full sm:w-auto px-8 py-3.5 rounded-full text-xs font-semibold text-[#FCFBF7] border border-[#FCFBF7]/25 hover:bg-[#FCFBF7]/10 transition-all">
                                    Masuk ke Akun
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    {{-- ── FOOTER ───────────────────────────────────────────────────────── --}}
    <x-footer />

    <script>
        function toggleMobileMenu() {
            document.getElementById('mobile-menu')?.classList.toggle('hidden');
        }
    </script>
</body>
</html>
