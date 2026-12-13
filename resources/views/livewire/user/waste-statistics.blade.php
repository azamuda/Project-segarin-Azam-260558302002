<div class="space-y-7">

    {{-- ── 1. Header & Filter Periode ─────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5 mb-2">
                <div class="w-5 h-px bg-[#9C6B21]/60"></div>
                <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#9C6B21]">Wawasan Penghematan</span>
            </div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#2C3026] leading-tight">
                Statistik &amp; Analisis Food Waste
            </h1>
            <p class="text-sm text-[#6B6A62] mt-1">
                Laporan komprehensif efisiensi konsumsi bahan pangan dan reduksi limbah dapur keluarga Anda.
            </p>
        </div>

        {{-- Filter Tab Periode & Ekspor CSV --}}
        <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto">
            <div class="flex flex-wrap items-center gap-1 p-1 rounded-full bg-[#EFE8DC] border border-[#E2D9C8] shadow-xs">
                @foreach([
                    'week' => 'Minggu Ini',
                    'month' => 'Bulan Ini',
                    'year' => 'Tahun Ini',
                    'all' => 'Semua'
                ] as $key => $label)
                    <button wire:click="$set('period', '{{ $key }}')"
                            class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all {{ $period === $key ? 'bg-[#556343] text-[#FCFBF7] shadow-xs' : 'text-[#6B6A62] hover:text-[#2C3026]' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <a href="{{ route('reports.usage.csv', ['period' => $period]) }}"
               class="btn-press inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold text-[#2C3026] bg-[#EFE8DC] hover:bg-[#E5DDD0] border border-[#E2D9C8] transition-all shadow-xs">
                <svg class="w-3.5 h-3.5 text-[#556343]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                <span>Unduh CSV</span>
            </a>
        </div>
    </div>

    {{-- ── 2. Metrik Utama Ringkasan ───────────────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Card 1: Efisiensi Pangan --}}
        <div class="p-5 rounded-2xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card flex flex-col justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#3A5A40] bg-[#E6EFE6] border border-[#3A5A40]/20 px-2.5 py-0.5 rounded-full">
                    Tingkat Efisiensi
                </span>
                <div class="font-serif text-3xl sm:text-4xl font-bold text-[#2C3026] mt-3">
                    {{ $efficiencyRate }}%
                </div>
                <p class="text-xs text-[#6B6A62] mt-1">Bahan pangan berhasil dimakan</p>
            </div>
            <div class="w-full bg-[#EFE8DC] rounded-full h-2 mt-4 overflow-hidden border border-[#E2D9C8]">
                <div class="bg-[#3A5A40] h-2 rounded-full transition-all duration-500" style="width: {{ $efficiencyRate }}%"></div>
            </div>
        </div>

        {{-- Card 2: Total Bahan Terolah --}}
        <div class="p-5 rounded-2xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card flex flex-col justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#556343] bg-[#E6EFE6] border border-[#556343]/20 px-2.5 py-0.5 rounded-full">
                    Terselamatkan
                </span>
                <div class="font-serif text-3xl sm:text-4xl font-bold text-[#2C3026] mt-3">
                    {{ $totalConsumed }} <span class="text-base font-sans font-normal text-[#6B6A62]">item</span>
                </div>
                <p class="text-xs text-[#6B6A62] mt-1">Sukses diolah &amp; disantap</p>
            </div>
            <p class="text-[11px] text-[#3A5A40] font-medium mt-4 flex items-center gap-1">
                <span>🌱 Konsisten menjaga stok</span>
            </p>
        </div>

        {{-- Card 3: Bahan Terbuang (Waste) --}}
        <div class="p-5 rounded-2xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card flex flex-col justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#A6443A] bg-[#F7E6E4] border border-[#A6443A]/20 px-2.5 py-0.5 rounded-full">
                    Terbuang
                </span>
                <div class="font-serif text-3xl sm:text-4xl font-bold text-[#A6443A] mt-3">
                    {{ $totalWasted }} <span class="text-base font-sans font-normal text-[#A6443A]/70">item</span>
                </div>
                <p class="text-xs text-[#6B6A62] mt-1">Kedaluwarsa / rusak</p>
            </div>
            <p class="text-[11px] text-[#A6443A] font-medium mt-4 flex items-center gap-1">
                <span>⚠️ Target 0 limbah dapur</span>
            </p>
        </div>

        {{-- Card 4: Kerugian Finansial --}}
        <div class="p-5 rounded-2xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card flex flex-col justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#9C6B21] bg-[#F8EFE0] border border-[#9C6B21]/20 px-2.5 py-0.5 rounded-full">
                    Nilai Kerugian
                </span>
                <div class="font-serif text-2xl sm:text-3xl font-bold text-[#9C6B21] mt-3">
                    Rp {{ number_format($totalWasteLoss, 0, ',', '.') }}
                </div>
                <p class="text-xs text-[#6B6A62] mt-1">Estimasi belanja hangus</p>
            </div>
            <p class="text-[11px] text-[#6B6A62] mt-4">
                Total belanja masuk: Rp {{ number_format($totalPurchasedValue, 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- ── 3. Visual Bar Chart Tren Mingguan ──────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Grafik Bar Tren 7 Hari --}}
        <div x-data="{
                activeIndex: {{ max(0, $recentDays->count() - 1) }},
                days: @js($recentDays->values()->all())
             }"
             class="lg:col-span-2 p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-[#EDE5D8]">
                <div>
                    <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#9C6B21]">Aktivitas Harian</span>
                    <h2 class="font-serif text-lg font-bold text-[#2C3026]">Perbandingan Konsumsi vs Limbah (7 Hari)</h2>
                </div>
                <div class="flex items-center gap-3 text-xs font-medium">
                    <span class="flex items-center gap-1.5 text-[#3A5A40]">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#3A5A40]"></span> Diolah
                    </span>
                    <span class="flex items-center gap-1.5 text-[#A6443A]">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#A6443A]"></span> Terbuang
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto pb-1">
                <div class="grid grid-cols-7 gap-1.5 sm:gap-3 pt-6 pb-2 items-end h-60 min-w-[290px] text-center">
                    @php
                        $maxVal = max(1, $recentDays->max(fn($d) => max($d['consumed'], $d['wasted'])));
                    @endphp
                    @foreach($recentDays as $idx => $day)
                        @php
                            $cHeight = round(($day['consumed'] / $maxVal) * 100);
                            $wHeight = round(($day['wasted'] / $maxVal) * 100);
                        @endphp
                        <button type="button"
                                wire:key="stat-day-{{ $idx }}"
                                @click="activeIndex = {{ $idx }}"
                                :aria-pressed="activeIndex === {{ $idx }}"
                                aria-label="{{ $day['day'] }} {{ $day['date'] }}: {{ $day['consumed'] }} diolah, {{ $day['wasted'] }} terbuang"
                                :class="activeIndex === {{ $idx }} ? 'bg-[#F7F3EB] ring-2 ring-[#556343]/30' : 'hover:bg-[#F7F3EB]/60'"
                                class="flex flex-col items-center justify-end h-full min-h-[44px] gap-1.5 rounded-2xl px-1 py-2 transition-all cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#556343]">
                            <div class="w-full flex items-end justify-center gap-1 sm:gap-1.5 h-36">
                                {{-- Bar Consumed --}}
                                <div class="w-3 sm:w-5 bg-[#3A5A40] rounded-t-md transition-all duration-300 relative flex justify-center"
                                     style="height: {{ max(6, $cHeight) }}%">
                                    <span class="absolute -top-5 text-[10px] font-mono font-bold text-[#3A5A40]">
                                        {{ $day['consumed'] }}
                                    </span>
                                </div>
                                {{-- Bar Wasted --}}
                                <div class="w-3 sm:w-5 bg-[#A6443A] rounded-t-md transition-all duration-300 relative flex justify-center"
                                     style="height: {{ max(6, $wHeight) }}%">
                                    <span class="absolute -top-5 text-[10px] font-mono font-bold text-[#A6443A]">
                                        {{ $day['wasted'] }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-[11px] font-semibold text-[#2C3026] leading-tight">{{ $day['day'] }}</div>
                            <div class="text-[9px] text-[#8C8A80] font-mono leading-tight">{{ $day['date'] }}</div>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-2.5 rounded-2xl bg-[#F7F3EB] border border-[#EDE5D8] text-xs" aria-live="polite">
                <span class="font-semibold text-[#2C3026]">
                    Detail <span x-text="days[activeIndex]?.day + ' (' + days[activeIndex]?.date + ')'"></span>
                </span>
                <div class="flex items-center gap-3 font-mono text-[11px]">
                    <span class="text-[#3A5A40] font-bold">Diolah: <span x-text="days[activeIndex]?.consumed ?? 0"></span></span>
                    <span class="text-[#B2AFA5]">&bull;</span>
                    <span class="text-[#A6443A] font-bold">Terbuang: <span x-text="days[activeIndex]?.wasted ?? 0"></span></span>
                </div>
            </div>
        </div>

        {{-- Top 5 Bahan Paling Sering Terbuang --}}
        <div class="p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card space-y-4 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-[#EDE5D8]">
                    <div>
                        <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#A6443A]">Audit Limbah</span>
                        <h2 class="font-serif text-lg font-bold text-[#2C3026]">Bahan Sering Terbuang</h2>
                    </div>
                </div>

                <div class="space-y-3 pt-3">
                    @forelse($topWasted as $idx => $w)
                        <div wire:key="top-wasted-{{ $idx }}" class="p-3 rounded-2xl bg-[#F7F3EB] border border-[#EDE5D8] flex items-center justify-between">
                            <div>
                                <h3 class="font-serif font-bold text-xs text-[#2C3026]">{{ $w->item_name }}</h3>
                                <p class="text-[10px] text-[#6B6A62]">{{ $w->category }}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-xs font-bold text-[#A6443A]">{{ $w->total_occurrences }}x terbuang</span>
                                <p class="text-[10px] text-[#8C8A80] font-mono">Rp {{ number_format($w->total_loss, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-xs text-[#8C8A80]">
                            <svg class="w-8 h-8 text-[#3A5A40]/50 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="font-semibold text-[#2C3026]">Bagus sekali!</p>
                            <p class="text-[11px] text-[#6B6A62] mt-0.5">Tidak ada riwayat bahan yang terbuang pada periode ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Saran Anti Food Waste --}}
            <div class="mt-4 p-3.5 rounded-2xl bg-[#F8EFE0] border border-[#9C6B21]/20 text-xs text-[#2C3026]">
                <span class="font-semibold block mb-1 text-[#9C6B21]">💡 Tips Pengurangan Limbah:</span>
                <p class="text-[11px] text-[#6B6A62] leading-relaxed">
                    Prioritaskan mengolah bahan yang hampir kedaluwarsa dengan memanfaatkan menu <strong>Saran Menu Olahan</strong>.
                </p>
            </div>
        </div>

    </div>

    {{-- ── 4. Rincian Efisiensi Per Kategori ─────────────────────────────── --}}
    @if($categoryBreakdown->count() > 0)
        <div class="p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-[#EDE5D8]">
                <div>
                    <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#9C6B21]">Segmentasi Pangan</span>
                    <h2 class="font-serif text-lg font-bold text-[#2C3026]">Efisiensi &amp; Limbah per Kategori</h2>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($categoryBreakdown as $idx => $cat)
                    <div wire:key="stat-cat-{{ $idx }}" class="p-4 rounded-2xl bg-[#F7F3EB] border border-[#EDE5D8] space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-serif font-bold text-sm text-[#2C3026] truncate">{{ $cat['category'] }}</h3>
                            <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full {{ $cat['efficiency'] >= 80 ? 'bg-[#E6EFE6] text-[#3A5A40]' : ($cat['efficiency'] >= 50 ? 'bg-[#F8EFE0] text-[#9C6B21]' : 'bg-[#F7E6E4] text-[#A6443A]') }}">
                                {{ $cat['efficiency'] }}% Efisien
                            </span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-[#FCFBF7] overflow-hidden border border-[#E5DDD0]">
                            <div class="h-full bg-[#3A5A40] rounded-full" style="width: {{ $cat['efficiency'] }}%"></div>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-[#6B6A62]">
                            <span>Diolah: <strong class="text-[#2C3026]">{{ $cat['consumed'] }}</strong></span>
                            <span>Terbuang: <strong class="text-[#A6443A]">{{ $cat['wasted'] }}</strong></span>
                            <span class="font-mono text-[#9C6B21]">Rp {{ number_format($cat['loss'], 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
