<div class="space-y-6">

    {{-- ── 1. Header ─────────────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="w-4 h-px bg-copper"></span>
                <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-copper">
                    {{ $isLiveAiConfigured ? 'Asisten Dapur · Gemini AI Aktif' : 'Asisten Dapur · Smart Local Engine' }}
                </span>
            </div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-forest leading-tight">
                Saran Menu Olahan Cerdas
            </h1>
            <p class="text-xs sm:text-sm text-ink-muted mt-0.5">
                Rekomendasi hidangan praktis berbasis bahan makanan nyata di dapur Anda yang mendekati tanggal kedaluwarsa.
            </p>
        </div>

        @if($expiringCount > 0)
            <div class="flex items-center gap-2 px-3 py-2 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 font-medium">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                <span>Ada <strong>{{ $expiringCount }} bahan</strong> perlu diselamatkan segera!</span>
            </div>
        @endif
    </div>

    {{-- ── 1a. Panel Asisten Menu Cerdas (Berbasis Stok Nyata Pengguna) ──── --}}
    <div class="rounded-2xl overflow-hidden border border-forest/20 shadow-card"
         style="background: linear-gradient(135deg, var(--color-forest-deep) 0%, var(--color-forest) 100%);">
        <div class="p-6 text-parchment space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full {{ ($smartPlan['mode'] ?? 'local') === 'ai' ? 'bg-emerald-400/20 text-emerald-200 border border-emerald-400/30' : 'bg-copper/25 text-copper-pale border border-copper/40' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ ($smartPlan['mode'] ?? 'local') === 'ai' ? 'bg-emerald-400 animate-pulse' : 'bg-copper-pale' }}"></span>
                            <span>{{ $smartPlan['mode_label'] ?? 'Smart Local Engine' }}</span>
                        </span>
                        @if(($smartPlan['saved_value'] ?? 0) > 0)
                            <span class="text-[10px] font-mono font-semibold px-2.5 py-0.5 rounded-full bg-white/10 text-parchment/90 border border-white/15">
                                Potensi Penghematan: Rp {{ number_format($smartPlan['saved_value'], 0, ',', '.') }}
                            </span>
                        @endif
                    </div>
                    <h2 class="font-serif text-xl font-bold text-white">Racikan Menu Khusus Isi Kulkas Anda</h2>
                    <p class="text-xs text-parchment/75 leading-relaxed max-w-2xl">
                        {{ $smartPlan['summary'] ?? '' }}
                    </p>
                </div>

                {{-- Form Preferensi & Tombol Generate --}}
                <form wire:submit="generateSmartPlan" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full lg:w-auto">
                    <input type="text"
                           wire:model="preference"
                           placeholder="Misal: sarapan, kuah, 10 menit"
                           class="w-full sm:w-64 px-3.5 py-2 text-xs rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-parchment/50 outline-none focus:border-copper-pale" />
                    <button type="submit"
                            wire:loading.attr="disabled"
                            class="btn-press px-4 py-2 rounded-xl text-xs font-semibold text-forest bg-copper-pale hover:bg-copper-glow transition-all shadow-copper-btn whitespace-nowrap flex items-center justify-center gap-1.5 disabled:opacity-60">
                        <span wire:loading.remove wire:target="generateSmartPlan">✨ Racik Menu Cerdas</span>
                        <span wire:loading wire:target="generateSmartPlan">Meracik...</span>
                    </button>
                </form>
            </div>

            @if(!empty($smartPlan['suggestions']))
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                    @foreach($smartPlan['suggestions'] as $idx => $sug)
                        <div wire:key="smart-sug-{{ $idx }}"
                             class="p-4 rounded-xl bg-parchment text-ink border border-white/20 flex flex-col justify-between space-y-3">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2 text-[10px] text-ink-muted">
                                    <span class="font-bold uppercase tracking-wider text-copper-dark">Rekomendasi #{{ $idx + 1 }}</span>
                                    <span>⏱️ {{ $sug['prep_time'] }} · {{ $sug['difficulty'] }}</span>
                                </div>
                                <h3 class="font-serif font-bold text-base text-forest leading-snug">{{ $sug['title'] }}</h3>
                                <p class="text-[11px] text-ink-muted leading-relaxed">{{ $sug['reason'] }}</p>

                                <div class="flex flex-wrap gap-1 pt-1">
                                    @foreach($sug['ingredients'] as $ing)
                                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            ✓ {{ $ing }}
                                        </span>
                                    @endforeach
                                </div>

                                <ol class="list-decimal list-inside text-[11px] text-ink-muted space-y-1 pt-1 border-t border-line-subtle">
                                    @foreach($sug['steps'] as $step)
                                        <li class="leading-snug">{{ $step }}</li>
                                    @endforeach
                                </ol>
                            </div>

                            <button type="button"
                                    wire:click="cookRecipe(@js($sug['ingredients']), '{{ addslashes($sug['title']) }}')"
                                    class="btn-press w-full py-2 rounded-lg text-xs font-semibold text-linen bg-forest hover:bg-forest-light transition-all flex items-center justify-center gap-1.5">
                                <span>Masak & Potong Stok</span>
                                <svg class="w-3.5 h-3.5 text-copper-pale" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </button>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- ── 1b. Pencarian & Filter Kategori Resep ─────────────────────────── --}}
    <div class="p-4 rounded-2xl bg-parchment border border-line shadow-card flex flex-col sm:flex-row gap-3 items-center justify-between">
        <div class="relative w-full sm:w-80">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-ink-ghost">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <input type="text" wire:model.live.debounce.300ms="search"
                   placeholder="Cari resep atau bahan (misal: Ayam, Bayam, Telur)..."
                   class="w-full pl-9 pr-4 py-2 text-xs sm:text-sm rounded-xl bg-linen border border-line text-ink placeholder:text-ink-ghost outline-none focus:border-sage" />
        </div>

        <div class="flex items-center gap-1.5 overflow-x-auto w-full sm:w-auto pb-1 sm:pb-0">
            @foreach([
                'all' => 'Semua',
                'sayur' => 'Sayuran',
                'daging' => 'Daging',
                'ikan' => 'Ikan',
                'telur' => 'Telur',
                'buah' => 'Buah',
                'protein' => 'Tahu & Tempe',
            ] as $key => $label)
                <button wire:click="$set('selectedCategory', '{{ $key }}')"
                        class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition-all {{ $selectedCategory === $key ? 'bg-forest text-parchment shadow-xs' : 'bg-linen text-ink-muted hover:text-forest' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- ── 2. Grid Koleksi Resep Penyelamat Pangan ───────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($recipes as $recipe)
            <div wire:key="recipe-{{ Str::slug($recipe['title']) }}"
                 class="p-6 rounded-2xl bg-parchment border {{ count($recipe['expiring_ingredients']) > 0 ? 'border-amber-300 ring-1 ring-amber-200/70' : 'border-line' }} shadow-card hover:shadow-card-hover transition-all flex flex-col justify-between group">
                
                <div>
                    {{-- Badges --}}
                    <div class="flex items-center justify-between gap-2 mb-3 flex-wrap">
                        <div class="flex items-center gap-1.5">
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-sage/15 text-forest border border-sage/30">
                                {{ $recipe['category'] }}
                            </span>
                            @if(count($recipe['expiring_ingredients']) > 0)
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 border border-amber-300">
                                    🔥 Prioritas Bahan Hampir Basi
                                </span>
                            @elseif(count($recipe['available_ingredients']) > 0)
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    ✓ Bahan Tersedia di Dapur
                                </span>
                            @endif
                        </div>
                        <div class="flex items-center gap-2 text-xs text-ink-faint">
                            <span>⏱️ {{ $recipe['prep_time'] }}</span>
                            <span>•</span>
                            <span>{{ $recipe['difficulty'] }}</span>
                        </div>
                    </div>

                    <h3 class="font-serif font-bold text-xl text-forest group-hover:text-copper transition-colors">
                        {{ $recipe['title'] }}
                    </h3>

                    <p class="text-xs text-ink-muted mt-2 leading-relaxed">
                        {{ $recipe['description'] }}
                    </p>

                    {{-- Target Bahan Yang Diselamatkan --}}
                    <div class="mt-4 pt-3 border-t border-line-subtle">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-copper">Bahan Utama:</span>
                        <div class="flex flex-wrap gap-1.5 mt-1.5">
                            @foreach($recipe['matched_ingredients'] as $ing)
                                @php
                                    $isExpiring = in_array($ing, $recipe['expiring_ingredients']);
                                    $isAvailable = in_array($ing, $recipe['available_ingredients']);
                                @endphp
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-md border flex items-center gap-1
                                      {{ $isExpiring ? 'bg-amber-50 border-amber-300 text-amber-900' : ($isAvailable ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-linen border-line text-forest') }}">
                                    <span>{{ $isExpiring ? '⚠️' : ($isAvailable ? '✓' : '🥬') }}</span>
                                    <span>{{ $ing }}</span>
                                </span>
                            @endforeach
                        </div>
                    </div>

                    {{-- Langkah Singkat --}}
                    <div class="mt-4 p-3.5 rounded-xl bg-linen border border-line-subtle space-y-1.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-ink-muted">Langkah Kilat:</span>
                        <ol class="list-decimal list-inside text-xs text-ink-muted space-y-1 pl-1">
                            @foreach($recipe['steps'] as $step)
                                <li class="leading-relaxed">{{ $step }}</li>
                            @endforeach
                        </ol>
                    </div>
                </div>

                {{-- Action Cook Button --}}
                <div class="mt-5 pt-4 border-t border-line-subtle flex items-center justify-between">
                    <span class="text-xs text-emerald-800 font-semibold flex items-center gap-1">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Mencegah Food-Waste</span>
                    </span>

                    <button wire:click="cookRecipe(@js($recipe['matched_ingredients']), '{{ addslashes($recipe['title']) }}')"
                            class="btn-press px-4 py-2 rounded-xl text-xs font-semibold tracking-wide text-linen bg-forest hover:bg-forest-light transition-all shadow-btn flex items-center gap-1.5">
                        <span>Olah & Potong Stok</span>
                        <svg class="w-3.5 h-3.5 text-copper" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center bg-parchment rounded-2xl border border-line text-ink-faint">
                <p class="font-serif text-base text-forest">Tidak ada resep yang cocok dengan pencarian Anda.</p>
                <p class="text-xs text-ink-muted mt-1">Coba kata kunci lain atau pilih kategori "Semua".</p>
            </div>
        @endforelse
    </div>
</div>

