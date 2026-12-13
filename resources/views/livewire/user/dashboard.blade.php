<div class="space-y-7">

    {{-- ── 1. Hero Banner Dashboard (Rounded-3xl + Floating Glassmorphic Suhu) ── --}}
    @if($showKitchenScene)
        <div class="relative rounded-3xl overflow-hidden shadow-card border border-[#E5DDD0] group min-h-[16rem] sm:min-h-[17rem] flex flex-col justify-between p-5 sm:p-7">
            <picture class="absolute inset-0 w-full h-full">
                <source srcset="{{ asset('images/smart-kitchen-3d.webp') }}" type="image/webp" />
                <img src="{{ asset('images/smart-kitchen-3d.jpg') }}"
                     alt="SegarIn Smart Kitchen"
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
                        <button type="button" wire:click="toggleKitchenScene" title="Sembunyikan Banner Dapur" aria-label="Sembunyikan banner dapur" class="min-w-[44px] min-h-[44px] -my-2 -mr-2 inline-flex items-center justify-center rounded-full text-xs text-[#6B6A62] hover:text-[#2C3026] hover:bg-[#EFE8DC] transition-colors">
                            ✕
                        </button>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-2.5 text-left">
                        <div class="p-2.5 rounded-xl bg-[#F7F3EB] border border-[#E5DDD0] min-w-0">
                            <div class="text-[10px] text-[#6B6A62] mb-0.5 truncate">Suhu</div>
                            <div class="font-serif text-base font-bold text-[#556343] leading-none">
                                <span x-text="temp">{{ $fridgeTemp }}</span>°C
                            </div>
                        </div>

                        <div class="p-2.5 rounded-xl bg-[#F7F3EB] border border-[#E5DDD0] min-w-0">
                            <div class="text-[10px] text-[#6B6A62] mb-0.5 truncate">Kelembaban</div>
                            <div class="font-serif text-base font-bold text-[#9C6B21] leading-none">
                                <span x-text="humidity">{{ $humidity }}</span>%
                            </div>
                        </div>

                        <div class="col-span-2 sm:col-span-1 p-2.5 rounded-xl bg-[#F7F3EB] border border-[#E5DDD0] min-w-0">
                            <div class="text-[10px] text-[#6B6A62] mb-0.5 truncate">Tanggal</div>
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
                    <div class="w-5 h-px bg-[#9C6B21]/60"></div>
                    <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#9C6B21]">Ringkasan Hari Ini</span>
                </div>
                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#2C3026] leading-tight">
                    Selamat datang, <span class="text-[#556343]">{{ auth()->user()->name }}</span>.
                </h1>
                <p class="text-sm text-[#6B6A62] mt-1">Pantau kondisi persediaan dapur Anda hari ini — Jangan sampai basi sebelum dimakan.</p>
            </div>

            <button wire:click="toggleKitchenScene" class="px-4 py-2 rounded-full bg-[#EFE8DC] border border-[#E2D9C8] text-xs font-semibold text-[#2C3026] hover:bg-[#E5DDD0] transition-all self-start sm:self-auto">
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
                {{ $stats['safe'] }} <span class="text-sm font-sans font-medium text-[#6B6A62]">bahan</span>
            </div>
            <div class="text-xs font-semibold text-[#2C3026] mt-2">Stok Aman</div>
            <p class="text-[11px] text-[#6B6A62] mt-0.5 leading-snug">Masa simpan lebih dari 3 hari</p>
        </div>

        {{-- Card 2: Hampir Kedaluwarsa (Warm Ochre) --}}
        <div wire:click="$set('activeFilter', 'expiring_soon')"
             class="group relative rounded-2xl p-5 transition-all duration-200 cursor-pointer bg-[#FCFBF7] border {{ $activeFilter === 'expiring_soon' ? 'border-[#9C6B21] ring-2 ring-[#9C6B21]/20' : 'border-[#E5DDD0] hover:border-[#9C6B21]/40' }} shadow-card hover:shadow-card-hover">
            <div class="flex items-start justify-between mb-4">
                <div class="w-10 h-10 rounded-full flex items-center justify-center bg-[#F8EFE0] text-[#9C6B21]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-[10px] font-bold tracking-wider bg-[#F8EFE0] text-[#9C6B21] px-3 py-1 rounded-full">
                    Hampir Kedaluwarsa
                </span>
            </div>
            <div class="font-serif text-3xl sm:text-4xl font-bold text-[#9C6B21] leading-none">
                {{ $stats['expiring_soon'] }} <span class="text-sm font-sans font-medium text-[#6B6A62]">bahan</span>
            </div>
            <div class="text-xs font-semibold text-[#2C3026] mt-2">Hampir Kedaluwarsa</div>
            <p class="text-[11px] text-[#6B6A62] mt-0.5 leading-snug">Perlu diolah dalam 1 - 3 hari</p>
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
                {{ $stats['expired'] }} <span class="text-sm font-sans font-medium text-[#6B6A62]">bahan</span>
            </div>
            <div class="text-xs font-semibold text-[#2C3026] mt-2">Sudah Kedaluwarsa</div>
            <p class="text-[11px] text-[#6B6A62] mt-0.5 leading-snug">Segera periksa dan bersihkan</p>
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
            <p class="relative z-10 text-[11px] text-[#EFE8DC]/70 mt-0.5 leading-snug">Tersebar di Kulkas, Freezer &amp; Pantry</p>
        </div>
    </div>

    {{-- ── 3. 3 Kartu Aksi Cepat (Horizontal Rounded-2xl) ────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <a href="{{ route('inventory') }}" wire:navigate
           class="p-4 rounded-2xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card hover:shadow-card-hover hover:border-[#556343]/40 transition-all flex items-center gap-3.5 group">
            <div class="w-10 h-10 rounded-full bg-[#556343] text-[#FCFBF7] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            </div>
            <div class="min-w-0">
                <div class="text-xs font-bold text-[#2C3026] group-hover:text-[#556343] transition-colors">Kelola &amp; Tambah Stok</div>
                <p class="text-[11px] text-[#6B6A62] truncate">Catat bahan masuk kulkas atau freezer</p>
            </div>
        </a>

        <a href="{{ route('recipes') }}" wire:navigate
           class="p-4 rounded-2xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card hover:shadow-card-hover hover:border-[#9C6B21]/40 transition-all flex items-center gap-3.5 group">
            <div class="w-10 h-10 rounded-full bg-[#F8EFE0] text-[#9C6B21] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <div class="min-w-0">
                <div class="text-xs font-bold text-[#2C3026] group-hover:text-[#9C6B21] transition-colors">Racik Menu Cerdas</div>
                <p class="text-[11px] text-[#6B6A62] truncate">Ide masakan dari bahan hampir basi</p>
            </div>
        </a>

        <a href="{{ route('statistics') }}" wire:navigate
           class="p-4 rounded-2xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card hover:shadow-card-hover hover:border-[#3A5A40]/40 transition-all flex items-center gap-3.5 group">
            <div class="w-10 h-10 rounded-full bg-[#E6EFE6] text-[#3A5A40] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
            <div class="min-w-0">
                <div class="text-xs font-bold text-[#2C3026] group-hover:text-[#3A5A40] transition-colors">Statistik Food Waste</div>
                <p class="text-[11px] text-[#6B6A62] truncate">Pantau efisiensi &amp; penghematan dapur</p>
            </div>
        </a>
    </div>

    {{-- ── 4. Grid Dua Kolom: Galeri Inventaris & Wawasan ────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Kolom Kiri (2 Kolom): Pantauan Galeri Inventaris Reaktif --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card">
                
                {{-- Header Galeri & Filter Pill --}}
                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3 pb-5 border-b border-[#EDE5D8]">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#EFE8DC] text-[#556343] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#9C6B21]">Galeri Inventaris</span>
                            <h3 class="font-serif text-lg font-bold text-[#2C3026] leading-tight">Pantauan Inventaris Dapur</h3>
                        </div>
                    </div>

                    {{-- Live Filter Pill Tabs --}}
                    <div class="flex flex-wrap items-center gap-1 p-1 rounded-full bg-[#EFE8DC] border border-[#E2D9C8] self-start xl:self-auto">
                        @foreach([
                            'all' => 'Semua (' . $stats['total'] . ')',
                            'expiring_soon' => 'Segera Olah (' . $stats['expiring_soon'] . ')',
                            'expired' => 'Kedaluwarsa (' . $stats['expired'] . ')',
                            'safe' => 'Aman (' . $stats['safe'] . ')'
                        ] as $key => $label)
                            <button wire:click="$set('activeFilter', '{{ $key }}')"
                                    class="px-3 py-1.5 text-[11px] font-semibold rounded-full transition-all whitespace-nowrap {{ $activeFilter === $key ? 'bg-[#556343] text-[#FCFBF7] shadow-xs' : 'text-[#6B6A62] hover:text-[#2C3026]' }}">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Grid Cards Bahan Makanan --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-5" wire:loading.class="opacity-60 transition-opacity">
                    @forelse($filteredItems as $item)
                        @php
                            $numericQty = app(\App\Services\FoodInventoryService::class)->parseNumericQuantity($item->quantity);
                        @endphp
                        <x-ui.food-card :item="$item" wireKeyPrefix="food-item">
                            <x-slot:actions>
                                <a href="{{ route('recipes', ['search' => $item->name]) }}" wire:navigate
                                   class="text-xs font-semibold text-[#556343] hover:text-[#445035] transition-colors inline-flex items-center gap-1 whitespace-nowrap">
                                    <span>Cari Resep</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>

                                <div class="flex items-center gap-1.5 flex-wrap">
                                    @if($item->condition_status === 'expired')
                                        <button wire:click="markAsWasted({{ $item->id }})"
                                                wire:confirm="Catat {{ $item->name }} sebagai food waste?"
                                                title="Buang (Catat Waste)"
                                                class="px-2.5 py-1 rounded-full text-[11px] font-semibold text-[#A6443A] bg-[#F7E6E4] hover:bg-[#F1D5D1] transition-all whitespace-nowrap">
                                            Buang
                                        </button>
                                    @endif

                                    @if($numericQty !== null && $numericQty > 1)
                                        <button wire:click="openConsumeModal({{ $item->id }})"
                                                title="Kurangi sebagian stok"
                                                class="px-2.5 py-1 rounded-full text-[11px] font-semibold text-[#556343] bg-[#EFE8DC] hover:bg-[#E2D9C8] transition-all whitespace-nowrap">
                                            Sebagian
                                        </button>
                                    @endif

                                    <button wire:click="markAsConsumed({{ $item->id }})"
                                            class="btn-press px-3 py-1 rounded-full text-[11px] font-semibold text-[#3A5A40] hover:text-[#FCFBF7] bg-[#E6EFE6] hover:bg-[#556343] transition-all inline-flex items-center gap-1 whitespace-nowrap">
                                        <span>Selesai Diolah</span>
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                </div>
                            </x-slot:actions>
                        </x-ui.food-card>
                    @empty
                        @if($totalActive === 0)
                            <div class="col-span-full py-12 px-4 rounded-2xl bg-[#F7F3EB] border border-dashed border-[#DDD4C6] text-center space-y-4">
                                <div class="w-14 h-14 mx-auto rounded-full bg-[#EFE8DC] flex items-center justify-center text-2xl">
                                    🧺
                                </div>
                                <div class="max-w-xs mx-auto">
                                    <h4 class="font-serif text-lg font-bold text-[#2C3026]">Dapur Anda masih kosong.</h4>
                                    <p class="text-xs text-[#6B6A62] mt-1 leading-relaxed">
                                        Tekan tombol di bawah untuk mengisi stok persediaan bahan dapur Anda!
                                    </p>
                                </div>
                                <a href="{{ route('inventory') }}" wire:navigate
                                   class="btn-press inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] transition-all shadow-btn">
                                    <span>Tambah Stok</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                            </div>
                        @else
                            <div class="col-span-full py-10 px-4 rounded-2xl bg-[#F7F3EB] border border-dashed border-[#DDD4C6] text-center space-y-3">
                                <div class="w-12 h-12 mx-auto rounded-full bg-[#EFE8DC] flex items-center justify-center text-xl">
                                    ✨
                                </div>
                                <div class="max-w-xs mx-auto">
                                    <h4 class="font-serif text-base font-bold text-[#2C3026]">Tidak ada bahan pada filter ini.</h4>
                                    <p class="text-xs text-[#6B6A62] mt-1 leading-relaxed">
                                        Anda memiliki {{ $totalActive }} bahan aktif di kategori status lainnya.
                                    </p>
                                </div>
                                <button type="button" wire:click="$set('activeFilter', 'all')"
                                        class="btn-press inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold text-[#2C3026] bg-[#FCFBF7] hover:bg-[#EFE8DC] border border-[#E5DDD0] transition-all">
                                    <span>Lihat Semua Stok ({{ $totalActive }})</span>
                                </button>
                            </div>
                        @endif
                    @endforelse
                </div>

                {{-- Pagination & Shortcut Link ke Inventaris Lengkap --}}
                @if($filteredItems->hasPages())
                    <div class="pt-4 mt-4 border-t border-[#EDE5D8]">
                        {{ $filteredItems->links() }}
                    </div>
                @endif

                <div class="mt-5 pt-4 border-t border-[#EDE5D8] flex items-center justify-between text-xs">
                    <span class="text-[#6B6A62]">Total {{ $totalActive }} bahan pangan aktif termonitor di dapur.</span>
                    <a href="{{ route('inventory') }}" wire:navigate class="font-semibold text-[#556343] hover:text-[#445035] flex items-center gap-1">
                        <span>Buka Kelola Inventaris Lengkap</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan (1 Kolom): Sidebar Wawasan & Saran Olahan Segera ──── --}}
        <div class="space-y-4">

            {{-- 1. Kartu Aksi Prioritas (Warm Ochre / Earthy Accent) --}}
            <button type="button"
                    wire:click="$set('activeFilter', 'expiring_soon')"
                    class="w-full text-left p-5 rounded-3xl bg-[#EFE8DC] border border-[#E2D9C8] shadow-card hover:shadow-card-hover transition-all flex items-center justify-between cursor-pointer group">
                <div>
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="w-7 h-7 rounded-full bg-[#F8EFE0] text-[#9C6B21] border border-[#9C6B21]/20 flex items-center justify-center font-serif font-bold text-sm">
                            {{ $stats['expiring_soon'] }}
                        </span>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#9C6B21]">
                            Prioritas Segera Olah
                        </span>
                    </div>
                    <div class="text-xs font-semibold text-[#2C3026]">
                        {{ $stats['expiring_soon'] > 0 ? 'Klik untuk lihat bahan hampir kedaluwarsa' : 'Semua stok masih aman terjaga' }}
                    </div>
                    <p class="text-[11px] text-[#6B6A62] italic mt-0.5">&ldquo;Jangan sampai basi sebelum dimakan&rdquo;</p>
                </div>
                <svg class="w-6 h-6 text-[#9C6B21]/70 group-hover:translate-x-1 transition-transform shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            {{-- 2. Ringkasan Daftar Belanja --}}
            <a href="{{ route('shopping') }}" wire:navigate
               class="p-4 rounded-2xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card hover:shadow-card-hover transition-all flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#EFE8DC] flex items-center justify-center text-base">
                        🛒
                    </div>
                    <div>
                        <div class="text-xs font-bold text-[#2C3026] group-hover:text-[#556343] transition-colors">Daftar Belanja</div>
                        <p class="text-[11px] text-[#6B6A62]">
                            {{ $pendingShoppingCount > 0 ? "{$pendingShoppingCount} item belum dibeli" : 'Semua belanjaan terpenuhi' }}
                        </p>
                    </div>
                </div>
                <svg class="w-4 h-4 text-[#8C8A80] group-hover:text-[#2C3026] group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            {{-- 3. Saran Olahan Segera (Anti-Food Waste) --}}
            <div class="p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-[#EDE5D8]">
                    <div>
                        <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#9C6B21]">Anti-Food Waste</span>
                        <h3 class="font-serif text-lg font-bold text-[#2C3026] leading-tight">Saran Olahan Segera</h3>
                    </div>
                    <span class="text-[10px] font-bold text-[#9C6B21] px-2.5 py-0.5 rounded-full bg-[#F8EFE0]">
                        Anti-Basi
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse($recipes as $idx => $recipe)
                        <div wire:key="dash-recipe-{{ $idx }}-{{ Str::slug($recipe['title']) }}"
                             class="p-4 rounded-2xl bg-[#F7F3EB] border border-[#E5DDD0] hover:border-[#556343]/30 transition-all flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <h4 class="font-serif font-bold text-xs text-[#2C3026] leading-snug">{{ $recipe['title'] }}</h4>
                                    <span class="text-[9px] font-semibold text-[#9C6B21] bg-[#F8EFE0] px-2 py-0.5 rounded-full shrink-0">
                                        {{ $recipe['tag'] }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-[#6B6A62] leading-relaxed">{{ $recipe['reason'] }}</p>
                            </div>

                            <button wire:click="openQuickCookModal(@js($recipe['ingredient']), @js($recipe['title']))"
                                    class="mt-3 w-full py-2 rounded-full text-xs font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] transition-all flex items-center justify-center gap-1.5 shadow-xs btn-press">
                                <span>Eksekusi &amp; Potong Stok</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </div>
                    @empty
                        <div class="py-6 text-center text-xs text-[#6B6A62]">
                            <div class="w-10 h-10 rounded-full bg-[#E6EFE6] text-[#3A5A40] flex items-center justify-center mx-auto mb-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="font-semibold text-[#2C3026]">Semua bahan dalam kondisi aman!</p>
                            <p class="text-[11px] text-[#6B6A62] mt-1">Tidak ada bahan pangan yang mendesak diolah hari ini.</p>
                        </div>
                    @endforelse
                </div>

                {{-- 4. Edukasi Cepat --}}
                <div class="p-3.5 rounded-2xl bg-[#E6EFE6]/70 border border-[#3A5A40]/15 text-xs text-[#2C3026]">
                    <div class="font-semibold flex items-center gap-1.5 mb-1 text-[#3A5A40]">
                        <span>💡</span>
                        <span>Tips Mengolah Bahan Layu:</span>
                    </div>
                    <p class="text-[11px] text-[#6B6A62] leading-relaxed">
                        Sayuran berdaun yang sedikit layu dapat disegarkan kembali dengan merendam batangnya dalam air es selama 10–15 menit sebelum dimasak.
                    </p>
                </div>
            </div>

        </div>

    </div>

    {{-- ── 5. Modal Potong Stok Parsial / Habiskan ───────────────────────── --}}
    @if($showConsumeModal)
        <x-ui.modal id="dashboard-consume-modal"
                    title="Catat Konsumsi: {{ $consumeItemName }}"
                    closeAction="$set('showConsumeModal', false)"
                    maxWidth="max-w-md"
                    headerVariant="light">
            <form wire:submit="confirmConsume" class="p-6 space-y-4">
                <p class="text-xs text-[#6B6A62] leading-relaxed">
                    Stok tersedia saat ini: <strong class="text-[#2C3026] font-mono">{{ $consumeMaxAmount }} {{ $consumeItemUnit }}</strong>. Pilih apakah ingin mengurangi sebagian porsi atau menghabiskan semuanya.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <button type="button"
                            wire:click="$set('consumeMode', 'partial')"
                            class="px-4 py-2.5 rounded-2xl text-xs font-semibold border transition-all text-left {{ $consumeMode === 'partial' ? 'bg-[#E6EFE6] border-[#3A5A40] text-[#3A5A40]' : 'bg-[#F7F3EB] border-[#E5DDD0] text-[#6B6A62]' }}">
                        Kurangi Sebagian
                    </button>
                    <button type="button"
                            wire:click="$set('consumeMode', 'all')"
                            class="px-4 py-2.5 rounded-2xl text-xs font-semibold border transition-all text-left {{ $consumeMode === 'all' ? 'bg-[#556343] border-[#556343] text-[#FCFBF7]' : 'bg-[#F7F3EB] border-[#E5DDD0] text-[#6B6A62]' }}">
                        Habiskan Semua
                    </button>
                </div>

                @if($consumeMode === 'partial')
                    <div>
                        <label for="dashboard-consume-amount" class="block text-xs font-semibold text-[#2C3026] mb-1.5">
                            Jumlah yang Diolah ({{ $consumeItemUnit }})
                        </label>
                        <input id="dashboard-consume-amount"
                               type="number"
                               step="any"
                               min="0.01"
                               max="{{ $consumeMaxAmount }}"
                               wire:model="consumeAmount"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] outline-none font-mono focus:border-[#556343]" />
                        @error('consumeAmount') <span class="text-[11px] text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                @endif

                <div class="pt-3 flex items-center justify-end gap-2.5 border-t border-[#EDE5D8]">
                    <button type="button" wire:click="$set('showConsumeModal', false)" class="px-4 py-2 rounded-full text-xs font-semibold text-[#6B6A62] hover:bg-[#EFE8DC]">
                        Batal
                    </button>
                    <button type="submit" class="btn-press px-5 py-2.5 rounded-full text-xs font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] shadow-btn">
                        Simpan Konsumsi
                    </button>
                </div>
            </form>
        </x-ui.modal>
    @endif
</div>
