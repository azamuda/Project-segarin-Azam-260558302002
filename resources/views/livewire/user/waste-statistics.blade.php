<div class="space-y-7">

    {{-- ── 1. Header & Filter Periode ─────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5 mb-2">
                <div class="w-5 h-px bg-copper/50"></div>
                <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-copper/70">Wawasan Penghematan</span>
            </div>
            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-forest leading-tight">
                Statistik & Analisis Food Waste
            </h2>
            <p class="text-sm text-ink-muted mt-1">
                Laporan komprehensif efisiensi konsumsi bahan pangan dan reduksi limbah dapur keluarga Anda.
            </p>
        </div>

        {{-- Filter Tab Periode --}}
        <div class="flex items-center gap-1 p-1 rounded-xl bg-parchment border border-line shadow-xs self-start sm:self-auto">
            @foreach([
                'week' => 'Minggu Ini',
                'month' => 'Bulan Ini',
                'year' => 'Tahun Ini',
                'all' => 'Semua'
            ] as $key => $label)
                <button wire:click="$set('period', '{{ $key }}')"
                        class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all {{ $period === $key ? 'bg-forest text-parchment shadow-xs' : 'text-ink-muted hover:text-forest' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- ── 2. Metrik Utama Ringkasan ───────────────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Card 1: Efisiensi Pangan --}}
        <div class="p-5 rounded-2xl bg-parchment border border-line shadow-card flex flex-col justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-800 bg-emerald-100/70 border border-emerald-200 px-2 py-0.5 rounded-full">
                    Tingkat Efisiensi
                </span>
                <div class="font-serif text-3xl sm:text-4xl font-bold text-forest mt-3">
                    {{ $efficiencyRate }}%
                </div>
                <p class="text-xs text-ink-muted mt-1">Bahan pangan berhasil dimakan</p>
            </div>
            <div class="w-full bg-linen-warm rounded-full h-2 mt-4 overflow-hidden border border-line-subtle">
                <div class="bg-emerald-600 h-2 rounded-full transition-all duration-500" style="width: {{ $efficiencyRate }}%"></div>
            </div>
        </div>

        {{-- Card 2: Total Bahan Terolah --}}
        <div class="p-5 rounded-2xl bg-parchment border border-line shadow-card flex flex-col justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-sage-dark bg-sage/15 border border-sage/30 px-2 py-0.5 rounded-full">
                    Terselamatkan
                </span>
                <div class="font-serif text-3xl sm:text-4xl font-bold text-forest mt-3">
                    {{ $totalConsumed }} <span class="text-base font-sans font-normal text-ink-muted">item</span>
                </div>
                <p class="text-xs text-ink-muted mt-1">Sukses diolah & disantap</p>
            </div>
            <p class="text-[11px] text-sage font-medium mt-4 flex items-center gap-1">
                <span>🌱 Konsisten menjaga stok</span>
            </p>
        </div>

        {{-- Card 3: Bahan Terbuang (Waste) --}}
        <div class="p-5 rounded-2xl bg-parchment border border-line shadow-card flex flex-col justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-rose-800 bg-rose-100/80 border border-rose-200 px-2 py-0.5 rounded-full">
                    Terbuang
                </span>
                <div class="font-serif text-3xl sm:text-4xl font-bold text-rose-800 mt-3">
                    {{ $totalWasted }} <span class="text-base font-sans font-normal text-rose-600/70">item</span>
                </div>
                <p class="text-xs text-ink-muted mt-1">Kedaluwarsa / rusak</p>
            </div>
            <p class="text-[11px] text-rose-700/80 font-medium mt-4 flex items-center gap-1">
                <span>⚠️ Target 0 limbah dapur</span>
            </p>
        </div>

        {{-- Card 4: Kerugian Finansial --}}
        <div class="p-5 rounded-2xl bg-parchment border border-line shadow-card flex flex-col justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-amber-800 bg-amber-100/80 border border-amber-200 px-2 py-0.5 rounded-full">
                    Nilai Kerugian
                </span>
                <div class="font-serif text-2xl sm:text-3xl font-bold text-amber-800 mt-3">
                    Rp {{ number_format($totalWasteLoss, 0, ',', '.') }}
                </div>
                <p class="text-xs text-ink-muted mt-1">Estimasi belanja hangus</p>
            </div>
            <p class="text-[11px] text-ink-muted mt-4">
                Total belanja masuk: Rp {{ number_format($totalPurchasedValue, 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- ── 3. Visual Bar Chart Tren Mingguan ──────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Grafik Bar Tren 7 Hari --}}
        <div class="lg:col-span-2 p-6 rounded-2xl bg-parchment border border-line shadow-card space-y-4">
            <div class="flex items-center justify-between pb-4 border-b border-line-subtle">
                <div>
                    <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-copper">Aktivitas Harian</span>
                    <h3 class="font-serif text-lg font-bold text-forest">Perbandingan Konsumsi vs Limbah (7 Hari)</h3>
                </div>
                <div class="flex items-center gap-3 text-xs font-medium">
                    <span class="flex items-center gap-1.5 text-forest">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span> Diolah
                    </span>
                    <span class="flex items-center gap-1.5 text-rose-700">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Terbuang
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-7 gap-2 sm:gap-4 pt-6 pb-2 items-end h-56 text-center">
                @php
                    $maxVal = max(1, $recentDays->max(fn($d) => max($d['consumed'], $d['wasted'])));
                @endphp
                @foreach($recentDays as $idx => $day)
                    @php
                        $cHeight = round(($day['consumed'] / $maxVal) * 100);
                        $wHeight = round(($day['wasted'] / $maxVal) * 100);
                    @endphp
                    <div wire:key="stat-day-{{ $idx }}" class="flex flex-col items-center justify-end h-full gap-2">
                        <div class="w-full flex items-end justify-center gap-1.5 h-40">
                            {{-- Bar Consumed --}}
                            <div class="w-3 sm:w-5 bg-emerald-600 rounded-t-md transition-all duration-300 relative group"
                                 style="height: {{ max(4, $cHeight) }}%">
                                <span class="opacity-0 group-hover:opacity-100 absolute -top-6 left-1/2 -translate-x-1/2 bg-forest text-parchment text-[10px] py-0.5 px-1 rounded shadow-xs pointer-events-none transition-opacity">
                                    {{ $day['consumed'] }}
                                </span>
                            </div>
                            {{-- Bar Wasted --}}
                            <div class="w-3 sm:w-5 bg-rose-400 rounded-t-md transition-all duration-300 relative group"
                                 style="height: {{ max(4, $wHeight) }}%">
                                <span class="opacity-0 group-hover:opacity-100 absolute -top-6 left-1/2 -translate-x-1/2 bg-rose-800 text-white text-[10px] py-0.5 px-1 rounded shadow-xs pointer-events-none transition-opacity">
                                    {{ $day['wasted'] }}
                                </span>
                            </div>
                        </div>
                        <div class="text-[11px] font-semibold text-forest">{{ $day['day'] }}</div>
                        <div class="text-[9px] text-ink-faint font-mono">{{ $day['date'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Top 5 Bahan Paling Sering Terbuang --}}
        <div class="p-6 rounded-2xl bg-parchment border border-line shadow-card space-y-4 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-line-subtle">
                    <div>
                        <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-rose-700">Audit Limbah</span>
                        <h3 class="font-serif text-lg font-bold text-forest">Bahan Sering Terbuang</h3>
                    </div>
                </div>

                <div class="space-y-3 pt-3">
                    @forelse($topWasted as $idx => $w)
                        <div wire:key="top-wasted-{{ $idx }}" class="p-3 rounded-xl bg-linen border border-line-subtle flex items-center justify-between">
                            <div>
                                <h4 class="font-serif font-bold text-xs text-forest">{{ $w->item_name }}</h4>
                                <p class="text-[10px] text-ink-muted">{{ $w->category }}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-xs font-bold text-rose-700">{{ $w->total_occurrences }}x terbuang</span>
                                <p class="text-[10px] text-ink-faint font-mono">Rp {{ number_format($w->total_loss, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-xs text-ink-faint">
                            <svg class="w-8 h-8 text-emerald-600/50 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="font-semibold text-forest">Bagus sekali!</p>
                            <p class="text-[11px] text-ink-muted mt-0.5">Tidak ada riwayat bahan yang terbuang pada periode ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Saran Anti Food Waste --}}
            <div class="mt-4 p-3.5 rounded-xl bg-copper-glow/30 border border-copper/30 text-xs text-forest">
                <span class="font-semibold block mb-1">💡 Tips Pengurangan Limbah:</span>
                <p class="text-[11px] text-ink-muted leading-relaxed">
                    Prioritaskan mengolah bahan yang hampir kedaluwarsa dengan memanfaatkan menu <strong>Saran Menu Olahan</strong>.
                </p>
            </div>
        </div>

    </div>

    {{-- ── 4. Rincian Efisiensi Per Kategori ─────────────────────────────── --}}
    @if($categoryBreakdown->count() > 0)
        <div class="p-6 rounded-2xl bg-parchment border border-line shadow-card space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-line-subtle">
                <div>
                    <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-copper">Segmentasi Pangan</span>
                    <h3 class="font-serif text-lg font-bold text-forest">Efisiensi & Limbah per Kategori</h3>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($categoryBreakdown as $idx => $cat)
                    <div wire:key="stat-cat-{{ $idx }}" class="p-4 rounded-xl bg-linen border border-line-subtle space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="font-serif font-bold text-sm text-forest truncate">{{ $cat['category'] }}</h4>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $cat['efficiency'] >= 80 ? 'bg-emerald-100 text-emerald-800' : ($cat['efficiency'] >= 50 ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                {{ $cat['efficiency'] }}% Efisien
                            </span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-parchment overflow-hidden border border-line-subtle">
                            <div class="h-full bg-emerald-600 rounded-full" style="width: {{ $cat['efficiency'] }}%"></div>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-ink-muted">
                            <span>Diolah: <strong class="text-forest">{{ $cat['consumed'] }}</strong></span>
                            <span>Terbuang: <strong class="text-rose-700">{{ $cat['wasted'] }}</strong></span>
                            <span class="font-mono text-amber-800">Rp {{ number_format($cat['loss'], 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
