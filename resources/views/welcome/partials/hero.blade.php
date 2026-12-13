        {{-- ── HERO SECTION (Warm Organic Editorial + Curved Wave) ───────── --}}
        <section id="beranda" class="relative overflow-hidden bg-[#F7F3EB] pb-24 sm:pb-32 pt-12 sm:pt-16 lg:pt-20">
            {{-- Full-Width Seamless Desktop Kitchen Backdrop (Right-Aligned, Blended into Warm Cream) --}}
            <div class="hidden lg:block absolute inset-y-0 right-0 w-[58%] pointer-events-none overflow-hidden">
                <picture class="block w-full h-full">
                    <source srcset="{{ asset('images/smart-kitchen-3d.webp') }}" type="image/webp" />
                    <img src="{{ asset('images/smart-kitchen-3d.jpg') }}"
                         alt="Dapur Pintar Modern Sage-Green SegarIn"
                         width="1280"
                         height="714"
                         class="w-full h-full object-cover object-center"
                         fetchpriority="high"
                         decoding="async"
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

                        <p class="text-base sm:text-lg leading-relaxed text-[#5A5952] max-w-md">
                            SegarIn membantu Anda memantau bahan makanan, mengetahui tanggal kedaluwarsa, dan mengurangi pemborosan di dapur secara alami.
                        </p>

                        {{-- CTA Pills --}}
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
                            @auth
                                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}"
                                   class="btn-press min-h-[44px] inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full text-sm font-semibold bg-[#556343] hover:bg-[#445035] text-[#FCFBF7] transition-all shadow-btn">
                                    <span>Buka Dashboard</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                            @else
                                <a href="{{ route('register') }}"
                                   class="btn-press min-h-[44px] inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full text-sm font-semibold bg-[#556343] hover:bg-[#445035] text-[#FCFBF7] transition-all shadow-btn">
                                    <span>Mulai Gratis</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                                <a href="#fitur"
                                   class="btn-press min-h-[44px] inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full text-sm font-semibold text-[#2C3026] bg-[#FCFBF7] hover:bg-[#EFE8DC] border border-[#DDD4C6] transition-all">
                                    Pelajari Fitur
                                </a>
                            @endauth
                        </div>

                        {{-- Subtle Editorial Highlights --}}
                        <div class="flex flex-wrap items-center gap-5 pt-4 border-t border-[#E5DDD0] text-xs text-[#5A5952]">
                            @foreach(['Tanpa biaya langganan', 'Multi-lokasi simpan', 'Pengingat masa simpan'] as $point)
                                <div class="flex items-center gap-2">
                                    <span class="w-4 h-4 rounded-full bg-[#E6EFE6] text-[#3A5A40] flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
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
                                <span class="text-[#5F5E57]" aria-hidden="true">·</span>
                                <span class="text-[#5A5952] font-normal">64% Lembab</span>
                            </div>

                            <div class="absolute top-6 right-0 inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold backdrop-blur-md bg-[#F8EFE0]/94 border border-[#E8D3B0] text-[#7D5312] shadow-card">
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
                                         width="1280"
                                         height="714"
                                         class="w-full h-full object-cover"
                                         decoding="async"
                                         loading="eager" />
                                </picture>
                                <div class="absolute inset-0 bg-gradient-to-tr from-[#39442B]/30 via-transparent to-[#F7F3EB]/15 pointer-events-none"></div>

                                <div class="absolute top-3.5 left-3.5 right-3.5 flex flex-wrap items-center justify-between gap-2 z-20">
                                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold backdrop-blur-md bg-[#FCFBF7]/90 border border-[#E5DDD0] text-[#2C3026] shadow-xs">
                                        <span class="w-2 h-2 rounded-full bg-[#3A5A40] animate-pulse"></span>
                                        <span>4°C Kulkas</span>
                                        <span class="text-[#5F5E57]" aria-hidden="true">·</span>
                                        <span class="text-[#5A5952] font-normal">64% Lembab</span>
                                    </div>

                                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold backdrop-blur-md bg-[#F8EFE0]/92 border border-[#E8D3B0] text-[#7D5312] shadow-xs">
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
                <svg class="relative block w-full h-10 sm:h-16 text-[#FCFBF7]" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
                    <path fill="currentColor" d="M0,48 C320,88 720,0 1120,44 C1280,62 1380,58 1440,40 L1440,80 L0,80 Z"></path>
                </svg>
            </div>
        </section>
