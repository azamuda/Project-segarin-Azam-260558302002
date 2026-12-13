    {{-- ── 1. Hero Banner Dashboard (Rounded-3xl + Floating Glassmorphic Suhu) ── --}}
    @if($showKitchenScene)
        <div class="relative rounded-3xl overflow-hidden shadow-card border border-[#E5DDD0] group min-h-[16rem] sm:min-h-[17rem] flex flex-col justify-between p-5 sm:p-7">
            <picture class="absolute inset-0 w-full h-full">
                <source srcset="{{ asset('images/smart-kitchen-3d.webp') }}" type="image/webp" />
                <img src="{{ asset('images/smart-kitchen-3d.jpg') }}"
                     alt="SegarIn Smart Kitchen"
                     width="1280"
                     height="714"
                     fetchpriority="high"
                     decoding="async"
                     loading="eager"
                     class="w-full h-full object-cover object-center transform group-hover:scale-[1.02] transition-transform duration-700">
            </picture>

            {{-- Warm Dark Olive Gradient Overlay di Kiri --}}
            <div class="absolute inset-0 pointer-events-none"
                 style="background: linear-gradient(90deg, rgba(44, 48, 38, 0.88) 0%, rgba(57, 68, 43, 0.58) 55%, rgba(57, 68, 43, 0.20) 100%);"></div>

            <div class="relative z-10 flex flex-col md:flex-row md:items-end justify-between gap-5 flex-1">
                {{-- Caption Kiri Bawah --}}
                <div class="text-[#FCFBF7] max-w-md md:self-end">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#39442B]/80 backdrop-blur-md border border-[#FCFBF7]/25 text-[#E8D3B0] mb-2.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#C7D3BA] animate-pulse"></span>
                        Smart Kitchen Monitoring
                    </span>
                    <h1 class="font-serif text-xl sm:text-2xl lg:text-[1.7rem] font-bold text-[#FCFBF7] leading-tight">
                        Dapur Anda Teratur, Makanan Tak Terbuang.
                    </h1>
                    <p class="text-xs text-[#EFE8DC]/90 mt-1.5 leading-relaxed">
                        Pantau kondisi persediaan dapur Anda — Jangan sampai basi sebelum dimakan.
                    </p>
                </div>

                {{-- Floating Glassmorphism Widget: Panduan Suhu Ideal (Client-side Alpine Sensor Simulation) --}}
                <div x-data="{
                        temp: {{ $fridgeTemp }},
                        humidity: {{ $humidity }},
                        timer: null,
                        init() {
                            this.timer = setInterval(() => {
                                const t = Date.now() / 1000;
                                this.temp = (3.6 + Math.sin(t / 8) * 0.5).toFixed(1);
                                this.humidity = Math.round(65 + Math.cos(t / 12) * 4);
                            }, 5000);
                        },
                        destroy() {
                            if (this.timer) clearInterval(this.timer);
                        }
                     }"
                     class="w-full md:w-auto md:self-start backdrop-blur-md bg-[#FCFBF7]/90 border border-[#E5DDD0] shadow-raised rounded-2xl p-3.5 sm:p-4 text-[#2C3026] shrink-0">
                    <div class="flex items-center justify-between gap-4 mb-2.5 pb-2 border-b border-[#EDE5D8]">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#3A5A40] animate-pulse"></span>
                            <h2 class="font-serif font-bold text-xs text-[#2C3026]">Panduan Suhu Ideal</h2>
                        </div>
                        <button type="button" wire:click="toggleKitchenScene" title="Sembunyikan Banner Dapur" aria-label="Sembunyikan banner dapur" class="min-w-[44px] min-h-[44px] -my-2 -mr-2 inline-flex items-center justify-center rounded-full text-xs text-[#5A5952] hover:text-[#2C3026] hover:bg-[#EFE8DC] transition-colors">
                            ✕
                        </button>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-2.5 text-left">
                        <div class="p-2.5 rounded-xl bg-[#F7F3EB] border border-[#E5DDD0] min-w-0">
                            <div class="text-[10px] text-[#5A5952] mb-0.5 truncate">Suhu</div>
                            <div class="font-serif text-base font-bold text-[#556343] leading-none">
                                <span x-text="temp">{{ $fridgeTemp }}</span>°C
                            </div>
                        </div>

                        <div class="p-2.5 rounded-xl bg-[#F7F3EB] border border-[#E5DDD0] min-w-0">
                            <div class="text-[10px] text-[#5A5952] mb-0.5 truncate">Kelembaban</div>
                            <div class="font-serif text-base font-bold text-[#7D5312] leading-none">
                                <span x-text="humidity">{{ $humidity }}</span>%
                            </div>
                        </div>

                        <div class="col-span-2 sm:col-span-1 p-2.5 rounded-xl bg-[#F7F3EB] border border-[#E5DDD0] min-w-0">
                            <div class="text-[10px] text-[#5A5952] mb-0.5 truncate">Tanggal</div>
                            <div class="text-[11px] font-semibold text-[#2C3026] leading-tight">
                                {{ now()->translatedFormat('d M Y') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        {{-- Header Ringkasan Alternatif Jika Banner Ditutup --}}
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card">
            <div>
                <div class="flex items-center gap-2.5 mb-2">
                    <div class="w-5 h-px bg-[#7D5312]/60"></div>
                    <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#7D5312]">Ringkasan Hari Ini</span>
                </div>
                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#2C3026] leading-tight">
                    Selamat datang, <span class="text-[#556343]">{{ auth()->user()->name }}</span>.
                </h1>
                <p class="text-sm text-[#5A5952] mt-1">Pantau kondisi persediaan dapur Anda hari ini — Jangan sampai basi sebelum dimakan.</p>
            </div>

            <button type="button" wire:click="toggleKitchenScene" class="min-h-[44px] inline-flex items-center px-4 py-2 rounded-full bg-[#EFE8DC] border border-[#E2D9C8] text-xs font-semibold text-[#2C3026] hover:bg-[#E5DDD0] transition-all self-start sm:self-auto">
                Buka Banner Dapur
            </button>
        </div>
    @endif

    {{-- ── 2. 4 Kartu Statistik Utama (Serif Besar & Palet Earthy) ───────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        {{-- Card 1: Stok Aman (Sage) --}}
        <div wire:click="$set('activeFilter', 'safe')"
             class="group relative rounded-2xl p-5 transition-all duration-200 cursor-pointer bg-[#FCFBF7] border {{ $activeFilter === 'safe' ? 'border-[#3A5A40] ring-2 ring-[#3A5A40]/20' : 'border-[#E5DDD0] hover:border-[#3A5A40]/40' }} shadow-card hover:shadow-card-hover">
            <div class="flex items-start justify-between mb-4">
                <div class="w-10 h-10 rounded-full flex items-center justify-center bg-[#E6EFE6] text-[#3A5A40]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <span class="text-[10px] font-bold tracking-wider bg-[#E6EFE6] text-[#3A5A40] px-3 py-1 rounded-full">
                    Stok Aman
                </span>
            </div>
            <div class="font-serif text-3xl sm:text-4xl font-bold text-[#2C3026] leading-none">
                {{ $stats['safe'] }} <span class="text-sm font-sans font-medium text-[#5A5952]">bahan</span>
            </div>
            <div class="text-xs font-semibold text-[#2C3026] mt-2">Stok Aman</div>
            <p class="text-[11px] text-[#5A5952] mt-0.5 leading-snug">Masa simpan lebih dari 3 hari</p>
        </div>

        {{-- Card 2: Hampir Kedaluwarsa (Warm Ochre) --}}
        <div wire:click="$set('activeFilter', 'expiring_soon')"
             class="group relative rounded-2xl p-5 transition-all duration-200 cursor-pointer bg-[#FCFBF7] border {{ $activeFilter === 'expiring_soon' ? 'border-[#7D5312] ring-2 ring-[#7D5312]/20' : 'border-[#E5DDD0] hover:border-[#7D5312]/40' }} shadow-card hover:shadow-card-hover">
            <div class="flex items-start justify-between mb-4">
                <div class="w-10 h-10 rounded-full flex items-center justify-center bg-[#F8EFE0] text-[#7D5312]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-[10px] font-bold tracking-wider bg-[#F8EFE0] text-[#7D5312] px-3 py-1 rounded-full">
                    Hampir Kedaluwarsa
                </span>
            </div>
            <div class="font-serif text-3xl sm:text-4xl font-bold text-[#7D5312] leading-none">
                {{ $stats['expiring_soon'] }} <span class="text-sm font-sans font-medium text-[#5A5952]">bahan</span>
            </div>
            <div class="text-xs font-semibold text-[#2C3026] mt-2">Hampir Kedaluwarsa</div>
            <p class="text-[11px] text-[#5A5952] mt-0.5 leading-snug">Perlu diolah dalam 1 - 3 hari</p>
        </div>

        {{-- Card 3: Sudah Kedaluwarsa (Muted Terracotta) --}}
        <div wire:click="$set('activeFilter', 'expired')"
             class="group relative rounded-2xl p-5 transition-all duration-200 cursor-pointer bg-[#FCFBF7] border {{ $activeFilter === 'expired' ? 'border-[#A6443A] ring-2 ring-[#A6443A]/20' : 'border-[#E5DDD0] hover:border-[#A6443A]/40' }} shadow-card hover:shadow-card-hover">
            <div class="flex items-start justify-between mb-4">
                <div class="w-10 h-10 rounded-full flex items-center justify-center bg-[#F7E6E4] text-[#A6443A]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>
                <span class="text-[10px] font-bold tracking-wider bg-[#F7E6E4] text-[#A6443A] px-3 py-1 rounded-full">
                    Sudah Kedaluwarsa
                </span>
            </div>
            <div class="font-serif text-3xl sm:text-4xl font-bold text-[#A6443A] leading-none">
                {{ $stats['expired'] }} <span class="text-sm font-sans font-medium text-[#5A5952]">bahan</span>
            </div>
            <div class="text-xs font-semibold text-[#2C3026] mt-2">Sudah Kedaluwarsa</div>
            <p class="text-[11px] text-[#5A5952] mt-0.5 leading-snug">Segera periksa dan bersihkan</p>
        </div>

        {{-- Card 4: Total Bahan Makanan (Deep Olive Highlight #39442B) --}}
        <div wire:click="$set('activeFilter', 'all')"
             class="group relative rounded-2xl p-5 transition-all duration-200 cursor-pointer bg-[#39442B] text-[#F7F3EB] border {{ $activeFilter === 'all' ? 'ring-2 ring-[#556343] border-[#556343]' : 'border-[#4B583A]' }} shadow-raised overflow-hidden">
            {{-- Subtle Botanical Line-Art Corner Ornament --}}
            <svg class="pointer-events-none absolute -bottom-5 -right-5 w-28 h-28 text-[#FCFBF7]/[0.06]" viewBox="0 0 120 120" fill="none" aria-hidden="true">
                <path d="M105 110 C78 82, 56 58, 22 16" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                <path d="M68 72 C46 72, 32 58, 34 38 C54 40, 68 54, 68 72 Z" stroke="currentColor" stroke-width="1.3"/>
                <path d="M84 90 C96 72, 108 62, 118 66 C112 82, 100 90, 84 90 Z" stroke="currentColor" stroke-width="1.3"/>
            </svg>

            <div class="relative z-10 flex items-start justify-between mb-4">
                <div class="w-10 h-10 rounded-full flex items-center justify-center bg-[#FCFBF7]/12 text-[#C7D3BA]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#2B3420]/70 border border-[#FCFBF7]/15">
                    <div class="w-10 h-1.5 bg-[#FCFBF7]/20 rounded-full overflow-hidden">
                        <div class="h-full bg-[#A8C4A4] rounded-full transition-all duration-500" style="width: {{ $stats['fresh_rate'] }}%;"></div>
                    </div>
                    <span class="text-[10px] font-bold text-[#E6EFE6]">Segar {{ $stats['fresh_rate'] }}%</span>
                </div>
            </div>
            <div class="relative z-10 font-serif text-3xl sm:text-4xl font-bold text-[#FCFBF7] leading-none">
                {{ $stats['total'] }} <span class="text-sm font-sans font-medium text-[#EFE8DC]/75">bahan</span>
            </div>
            <div class="relative z-10 text-xs font-semibold text-[#FCFBF7] mt-2">Total Bahan Makanan</div>
            <p class="relative z-10 text-[11px] text-[#EFE8DC]/75 mt-0.5 leading-snug">Tersebar di Kulkas, Freezer &amp; Pantry</p>
        </div>
    </div>
