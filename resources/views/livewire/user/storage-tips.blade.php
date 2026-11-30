<div class="space-y-7">

    {{-- ── 1. Header ──────────────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5 mb-2">
                <div class="w-5 h-px bg-copper/50"></div>
                <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-copper/70">Panduan Preservasi</span>
            </div>
            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-forest leading-tight">
                Tips Penyimpanan Bahan Makanan
            </h2>
            <p class="text-sm text-ink-muted mt-1">
                Panduan praktis memperpanjang masa simpan dan menjaga nutrisi bahan dapur agar tidak cepat membusuk.
            </p>
        </div>
    </div>

    {{-- ── 2. Pencarian & Filter Kategori ─────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="relative w-full sm:w-72">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-ink-ghost">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <input type="text" wire:model.live.debounce.300ms="search"
                   placeholder="Cari tips penyimpanan..."
                   class="w-full pl-9 pr-4 py-2 text-xs rounded-xl bg-parchment border border-line text-ink placeholder:text-ink-ghost outline-none focus:border-sage" />
        </div>

        <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
            @foreach([
                'all' => 'Semua Panduan',
                'sayuran' => '🥬 Sayuran',
                'buah' => '🍎 Buah-buahan',
                'daging' => '🥩 Daging',
                'ikan' => '🐟 Ikan',
                'minuman' => '🥛 Minuman & Susu',
                'pantry' => '🧄 Bumbu & Pantry'
            ] as $key => $label)
                <button wire:click="$set('selectedCategory', '{{ $key }}')"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition-all {{ $selectedCategory === $key ? 'bg-forest text-parchment shadow-xs' : 'bg-parchment border border-line text-ink-muted hover:text-forest' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- ── 3. Grid Kartu Tips Penyimpanan ─────────────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($tips as $idx => $tip)
            <div wire:key="tip-{{ $idx }}-{{ Str::slug($tip['title']) }}" class="p-6 rounded-2xl bg-parchment border border-line shadow-card flex flex-col justify-between hover:shadow-card-hover transition-all">
                <div class="space-y-4">
                    {{-- Header Kartu --}}
                    <div class="flex items-start justify-between">
                        <span class="text-2xl p-2.5 rounded-xl bg-linen border border-line-subtle">{{ $tip['icon'] }}</span>
                        <div class="text-right">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-copper bg-copper-glow/40 border border-copper/30 px-2 py-0.5 rounded-full">
                                {{ $tip['duration'] }}
                            </span>
                            <span class="block text-[10px] text-ink-faint font-mono mt-1">Suhu: {{ $tip['temp'] }}</span>
                        </div>
                    </div>

                    <div>
                        <span class="text-[9px] font-bold uppercase tracking-[0.18em] text-sage">{{ $tip['category_label'] }}</span>
                        <h3 class="font-serif text-base font-bold text-forest leading-snug mt-0.5">
                            {{ $tip['title'] }}
                        </h3>
                        <p class="text-[11px] text-copper-dark font-medium mt-1 flex items-center gap-1">
                            <span>📍 Lokasi:</span>
                            <span class="underline underline-offset-2">{{ $tip['storage'] }}</span>
                        </p>
                    </div>

                    {{-- Panduan Yang Dianjurkan --}}
                    <div class="p-3 rounded-xl bg-emerald-50/70 border border-emerald-200/80 text-xs text-emerald-950">
                        <div class="font-bold flex items-center gap-1 mb-1 text-emerald-800">
                            <span>✓ Langkah Dianjurkan (Do):</span>
                        </div>
                        <p class="text-[11px] leading-relaxed text-emerald-900/90">{{ $tip['do'] }}</p>
                    </div>

                    {{-- Larangan / Kesalahan Umum --}}
                    <div class="p-3 rounded-xl bg-rose-50/70 border border-rose-200/80 text-xs text-rose-950">
                        <div class="font-bold flex items-center gap-1 mb-1 text-rose-800">
                            <span>✕ Hindari Kesalahan (Don't):</span>
                        </div>
                        <p class="text-[11px] leading-relaxed text-rose-900/90">{{ $tip['dont'] }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-ink-faint">
                <p class="font-serif text-base text-forest">Tidak ada tips untuk kategori ini.</p>
            </div>
        @endforelse
    </div>

</div>
