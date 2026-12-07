<div class="space-y-7">

    {{-- ── 1. Header ──────────────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5 mb-2">
                <div class="w-5 h-px bg-[#9C6B21]/60"></div>
                <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#9C6B21]">Panduan Preservasi</span>
            </div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#2C3026] leading-tight">
                Tips Penyimpanan Bahan Makanan
            </h1>
            <p class="text-sm text-[#6B6A62] mt-1">
                Panduan praktis memperpanjang masa simpan dan menjaga nutrisi bahan dapur agar tidak cepat membusuk.
            </p>
        </div>
    </div>

    {{-- ── 2. Pencarian & Filter Kategori ─────────────────────────────────── --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="relative w-full lg:w-72">
            <label for="tips-search" class="sr-only">Cari tips penyimpanan</label>
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#8C8A80]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <input id="tips-search"
                   type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="Cari tips penyimpanan..."
                   class="w-full pl-9 pr-4 py-2.5 text-xs rounded-xl bg-[#FCFBF7] border border-[#DDD4C6] text-[#2C3026] placeholder:text-[#8C8A80] outline-none focus:border-[#556343]" />
        </div>

        <div class="flex flex-wrap items-center gap-2">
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
                        class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-all {{ $selectedCategory === $key ? 'bg-[#556343] text-[#FCFBF7] shadow-xs' : 'bg-[#FCFBF7] border border-[#E5DDD0] text-[#6B6A62] hover:text-[#2C3026]' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- ── 3. Grid Kartu Tips Penyimpanan ─────────────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($tips as $idx => $tip)
            <div wire:key="tip-{{ $idx }}-{{ Str::slug($tip['title']) }}" class="p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card flex flex-col justify-between hover:shadow-card-hover transition-all">
                <div class="space-y-4">
                    {{-- Header Kartu --}}
                    <div class="flex items-start justify-between">
                        <span class="text-2xl p-2.5 rounded-2xl bg-[#F7F3EB] border border-[#EDE5D8]">{{ $tip['icon'] }}</span>
                        <div class="text-right">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#9C6B21] bg-[#F8EFE0] border border-[#9C6B21]/20 px-2.5 py-0.5 rounded-full">
                                {{ $tip['duration'] }}
                            </span>
                            <span class="block text-[10px] text-[#8C8A80] font-mono mt-1">Suhu: {{ $tip['temp'] }}</span>
                        </div>
                    </div>

                    <div>
                        <span class="text-[9px] font-bold uppercase tracking-[0.18em] text-[#556343]">{{ $tip['category_label'] }}</span>
                        <h2 class="font-serif text-base font-bold text-[#2C3026] leading-snug mt-0.5">
                            {{ $tip['title'] }}
                        </h2>
                        <p class="text-[11px] text-[#9C6B21] font-medium mt-1 flex items-center gap-1">
                            <span>📍 Lokasi:</span>
                            <span class="underline underline-offset-2">{{ $tip['storage'] }}</span>
                        </p>
                    </div>

                    {{-- Panduan Yang Dianjurkan --}}
                    <div class="p-3.5 rounded-2xl bg-[#E6EFE6] border border-[#3A5A40]/20 text-xs text-[#2C3026]">
                        <div class="font-bold flex items-center gap-1 mb-1 text-[#3A5A40]">
                            <span>✓ Langkah Dianjurkan (Do):</span>
                        </div>
                        <p class="text-[11px] leading-relaxed text-[#3A5A40]/90">{{ $tip['do'] }}</p>
                    </div>

                    {{-- Larangan / Kesalahan Umum --}}
                    <div class="p-3.5 rounded-2xl bg-[#F7E6E4] border border-[#A6443A]/20 text-xs text-[#2C3026]">
                        <div class="font-bold flex items-center gap-1 mb-1 text-[#A6443A]">
                            <span>✕ Hindari Kesalahan (Don't):</span>
                        </div>
                        <p class="text-[11px] leading-relaxed text-[#A6443A]/90">{{ $tip['dont'] }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-[#8C8A80] bg-[#FCFBF7] rounded-3xl border border-[#E5DDD0]">
                <p class="font-serif text-base text-[#2C3026]">Tidak ada tips untuk kategori ini.</p>
            </div>
        @endforelse
    </div>

</div>
