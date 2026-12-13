<div class="space-y-6">

    {{-- ── 1. Header ─────────────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="w-4 h-px bg-[#9C6B21]"></span>
                <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#9C6B21]">
                    {{ $isLiveAiConfigured ? 'Asisten Dapur · Gemini AI Aktif' : 'Asisten Dapur · Smart Local Engine' }}
                </span>
            </div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#2C3026] leading-tight">
                Saran Menu Olahan Cerdas
            </h1>
            <p class="text-xs sm:text-sm text-[#6B6A62] mt-0.5">
                Rekomendasi hidangan praktis berbasis bahan makanan nyata di dapur Anda yang mendekati tanggal kedaluwarsa.
            </p>
        </div>

        @if($expiringCount > 0)
            <div class="flex items-center gap-2 px-4 py-2 rounded-full bg-[#F8EFE0] border border-[#9C6B21]/25 text-xs text-[#9C6B21] font-medium self-start sm:self-auto">
                <span class="w-2 h-2 rounded-full bg-[#9C6B21] animate-ping"></span>
                <span>Ada <strong>{{ $expiringCount }} bahan</strong> perlu diselamatkan segera!</span>
            </div>
        @endif
    </div>

    {{-- ── 1a. Panel Asisten Menu Cerdas (Berbasis Stok Nyata Pengguna) ──── --}}
    <div class="rounded-3xl overflow-hidden border border-[#4B583A] shadow-raised"
         style="background: linear-gradient(135deg, #2B3420 0%, #39442B 100%);">
        <div class="p-6 text-[#F7F3EB] space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider px-3 py-0.5 rounded-full {{ ($smartPlan['mode'] ?? 'local') === 'ai' ? 'bg-[#E6EFE6]/20 text-[#C7D3BA] border border-[#C7D3BA]/30' : 'bg-[#F8EFE0]/15 text-[#E8D3B0] border border-[#E8D3B0]/30' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ ($smartPlan['mode'] ?? 'local') === 'ai' ? 'bg-[#A8C4A4] animate-pulse' : 'bg-[#E8D3B0]' }}"></span>
                            <span>{{ $smartPlan['mode_label'] ?? 'Smart Local Engine' }}</span>
                        </span>
                        @if(($smartPlan['saved_value'] ?? 0) > 0)
                            <span class="text-[10px] font-mono font-semibold px-3 py-0.5 rounded-full bg-[#FCFBF7]/10 text-[#EFE8DC] border border-[#FCFBF7]/15">
                                Potensi Penghematan: Rp {{ number_format($smartPlan['saved_value'], 0, ',', '.') }}
                            </span>
                        @endif
                    </div>
                    <h2 class="font-serif text-xl font-bold text-[#FCFBF7]">Racikan Menu Khusus Isi Kulkas Anda</h2>
                    <p class="text-xs text-[#EFE8DC]/80 leading-relaxed max-w-2xl">
                        {{ $smartPlan['summary'] ?? '' }}
                    </p>
                </div>

                {{-- Form Preferensi & Tombol Generate --}}
                <form wire:submit="generateSmartPlan" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full lg:w-auto">
                    <label for="recipe-preference" class="sr-only">Preferensi masakan</label>
                    <input id="recipe-preference"
                           type="text"
                           wire:model="preference"
                           placeholder="Misal: sarapan, kuah, 10 menit"
                           class="w-full sm:w-64 px-3.5 py-2.5 text-xs rounded-xl bg-[#FCFBF7]/10 border border-[#FCFBF7]/20 text-[#FCFBF7] placeholder:text-[#EFE8DC]/55 outline-none focus:border-[#E8D3B0]" />
                    <button type="submit"
                            wire:loading.attr="disabled"
                            class="btn-press px-5 py-2.5 rounded-full text-xs font-semibold text-[#2C3026] bg-[#E8D3B0] hover:bg-[#F8EFE0] transition-all shadow-copper-btn whitespace-nowrap flex items-center justify-center gap-1.5 disabled:opacity-60">
                        <span wire:loading.remove wire:target="generateSmartPlan">✨ Racik Menu Cerdas</span>
                        <span wire:loading wire:target="generateSmartPlan">Meracik...</span>
                    </button>
                </form>
            </div>

            @if(!empty($smartPlan['suggestions']))
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                    @foreach($smartPlan['suggestions'] as $idx => $sug)
                        <div wire:key="smart-sug-{{ $idx }}"
                             class="p-4 rounded-2xl bg-[#FCFBF7] text-[#2C3026] border border-[#E5DDD0] flex flex-col justify-between space-y-3">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2 text-[10px] text-[#6B6A62]">
                                    <span class="font-bold uppercase tracking-wider text-[#9C6B21]">Rekomendasi #{{ $idx + 1 }}</span>
                                    <span>⏱️ {{ $sug['prep_time'] }} · {{ $sug['difficulty'] }}</span>
                                </div>
                                <h3 class="font-serif font-bold text-base text-[#2C3026] leading-snug">{{ $sug['title'] }}</h3>
                                <p class="text-[11px] text-[#6B6A62] leading-relaxed">{{ $sug['reason'] }}</p>

                                <div class="flex flex-wrap gap-1 pt-1">
                                    @foreach($sug['ingredients'] as $ing)
                                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[#E6EFE6] text-[#3A5A40] border border-[#3A5A40]/20">
                                            ✓ {{ $ing }}
                                        </span>
                                    @endforeach
                                </div>

                                <ol class="list-decimal list-inside text-[11px] text-[#6B6A62] space-y-1 pt-1 border-t border-[#EDE5D8]">
                                    @foreach($sug['steps'] as $step)
                                        <li class="leading-snug">{{ $step }}</li>
                                    @endforeach
                                </ol>
                            </div>

                            <button type="button"
                                    wire:click="openCookModal(@js($sug['ingredients']), @js($sug['title']))"
                                    class="btn-press w-full py-2.5 rounded-full text-xs font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] transition-all flex items-center justify-center gap-1.5 shadow-xs">
                                <span>Masak &amp; Potong Stok</span>
                                <svg class="w-3.5 h-3.5 text-[#E8D3B0]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </button>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- ── 1b. Pencarian & Filter Kategori Resep ─────────────────────────── --}}
    <div class="p-4 sm:p-5 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card flex flex-col lg:flex-row gap-3 items-center justify-between">
        <div class="relative w-full lg:w-80">
            <label for="recipe-search" class="sr-only">Cari resep atau bahan</label>
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#8C8A80]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <input id="recipe-search"
                   type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="Cari resep atau bahan (misal: Ayam, Bayam, Telur)..."
                   class="w-full pl-9 pr-4 py-2.5 text-xs sm:text-sm rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] placeholder:text-[#8C8A80] outline-none focus:border-[#556343]" />
        </div>

        <div class="flex flex-wrap items-center gap-1.5 w-full lg:w-auto">
            @foreach([
                'all' => 'Semua',
                'sayuran' => 'Sayuran',
                'daging' => 'Daging',
                'ikan' => 'Ikan',
                'telur' => 'Telur',
                'buah' => 'Buah',
                'protein' => 'Protein',
                'sarapan' => 'Sarapan & Roti',
            ] as $key => $label)
                <button wire:click="$set('selectedCategory', '{{ $key }}')"
                        class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-all {{ ($selectedCategory === $key || ($key === 'sayuran' && $selectedCategory === 'sayur')) ? 'bg-[#556343] text-[#FCFBF7] shadow-xs' : 'bg-[#EFE8DC] text-[#6B6A62] hover:text-[#2C3026]' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- ── 2. Grid Koleksi Resep Penyelamat Pangan ───────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($recipes as $recipe)
            <div wire:key="recipe-{{ Str::slug($recipe['title']) }}"
                 class="p-6 rounded-3xl bg-[#FCFBF7] border {{ count($recipe['expiring_ingredients']) > 0 ? 'border-[#9C6B21]/50 ring-1 ring-[#9C6B21]/20' : 'border-[#E5DDD0]' }} shadow-card hover:shadow-card-hover transition-all flex flex-col justify-between group">

                <div>
                    {{-- Badges --}}
                    <div class="flex items-center justify-between gap-2 mb-3 flex-wrap">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-[#EFE8DC] text-[#556343] border border-[#E2D9C8]">
                                {{ $recipe['category'] }}
                            </span>
                            @if(count($recipe['expiring_ingredients']) > 0)
                                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-[#F8EFE0] text-[#9C6B21] border border-[#9C6B21]/25">
                                    🔥 Prioritas Bahan Hampir Basi
                                </span>
                            @elseif(count($recipe['available_ingredients']) > 0)
                                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-[#E6EFE6] text-[#3A5A40] border border-[#3A5A40]/20">
                                    ✓ Bahan Tersedia di Dapur
                                </span>
                            @endif
                        </div>
                        <div class="flex items-center gap-2 text-xs text-[#6B6A62]">
                            <span>⏱️ {{ $recipe['prep_time'] }}</span>
                            <span>•</span>
                            <span>{{ $recipe['difficulty'] }}</span>
                        </div>
                    </div>

                    <h3 class="font-serif font-bold text-xl text-[#2C3026] group-hover:text-[#556343] transition-colors">
                        {{ $recipe['title'] }}
                    </h3>

                    <p class="text-xs text-[#6B6A62] mt-2 leading-relaxed">
                        {{ $recipe['description'] }}
                    </p>

                    {{-- Target Bahan Yang Diselamatkan --}}
                    <div class="mt-4 pt-3 border-t border-[#EDE5D8]">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#9C6B21]">Bahan Utama:</span>
                        <div class="flex flex-wrap gap-1.5 mt-1.5">
                            @foreach($recipe['matched_ingredients'] as $ing)
                                @php
                                    $isExpiring = in_array($ing, $recipe['expiring_ingredients']);
                                    $isAvailable = in_array($ing, $recipe['available_ingredients']);
                                @endphp
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full border flex items-center gap-1
                                      {{ $isExpiring ? 'bg-[#F8EFE0] border-[#9C6B21]/30 text-[#9C6B21]' : ($isAvailable ? 'bg-[#E6EFE6] border-[#3A5A40]/25 text-[#3A5A40]' : 'bg-[#F7F3EB] border-[#E5DDD0] text-[#2C3026]') }}">
                                    <span>{{ $isExpiring ? '⚠️' : ($isAvailable ? '✓' : '🥬') }}</span>
                                    <span>{{ $ing }}</span>
                                </span>
                            @endforeach
                        </div>
                    </div>

                    {{-- Langkah Singkat --}}
                    <div class="mt-4 p-4 rounded-2xl bg-[#F7F3EB] border border-[#EDE5D8] space-y-1.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#6B6A62]">Langkah Kilat:</span>
                        <ol class="list-decimal list-inside text-xs text-[#6B6A62] space-y-1 pl-1">
                            @foreach($recipe['steps'] as $step)
                                <li class="leading-relaxed">{{ $step }}</li>
                            @endforeach
                        </ol>
                    </div>
                </div>

                {{-- Action Cook Button --}}
                <div class="mt-5 pt-4 border-t border-[#EDE5D8] flex items-center justify-between gap-2 flex-wrap">
                    <span class="text-xs text-[#3A5A40] font-semibold flex items-center gap-1">
                        <svg class="w-4 h-4 text-[#3A5A40]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Mencegah Food-Waste</span>
                    </span>

                    <button wire:click="openCookModal(@js($recipe['matched_ingredients']), @js($recipe['title']))"
                            class="btn-press px-4 py-2 rounded-full text-xs font-semibold tracking-wide text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] transition-all shadow-btn flex items-center gap-1.5">
                        <span>Olah &amp; Potong Stok</span>
                        <svg class="w-3.5 h-3.5 text-[#E8D3B0]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center bg-[#FCFBF7] rounded-3xl border border-[#E5DDD0] text-[#8C8A80]">
                <p class="font-serif text-base text-[#2C3026]">Tidak ada resep yang cocok dengan pencarian Anda.</p>
                <p class="text-xs text-[#6B6A62] mt-1">Coba kata kunci lain atau pilih kategori "Semua".</p>
            </div>
        @endforelse
    </div>

    {{-- ── 3. Modal Konfirmasi Potong Stok Parsial / Habiskan ─────────────── --}}
    @if($showCookModal)
        <x-ui.modal id="recipe-cook-modal"
                    title="Atur Pemotongan Stok: {{ $cookingRecipeTitle }}"
                    closeAction="$set('showCookModal', false)"
                    headerVariant="light">
            <form wire:submit="confirmCook" class="p-6 space-y-4">
                <p class="text-xs text-[#6B6A62] leading-relaxed">
                    Beberapa bahan di dapur memiliki stok lebih dari 1 porsi. Pilih jumlah yang ingin dikurangi untuk resep ini agar sisa bahan tetap tercatat aktif.
                </p>

                <div class="space-y-3">
                    @foreach($cookAdjustments as $idx => $adj)
                        <div wire:key="cook-adj-{{ $adj['id'] }}" class="p-4 rounded-2xl bg-[#F7F3EB] border border-[#E5DDD0] space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-serif font-bold text-sm text-[#2C3026]">{{ $adj['name'] }}</span>
                                <span class="text-[11px] font-mono text-[#6B6A62]">Stok: {{ $adj['quantity_label'] }} {{ $adj['unit'] }}</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-center">
                                <div>
                                    <label for="cook-mode-{{ $idx }}" class="sr-only">Mode potong {{ $adj['name'] }}</label>
                                    <select id="cook-mode-{{ $idx }}"
                                            wire:model.live="cookAdjustments.{{ $idx }}.mode"
                                            class="w-full text-xs rounded-xl bg-[#FCFBF7] border border-[#DDD4C6] px-3 py-2 text-[#2C3026] outline-none focus:border-[#556343]">
                                        @if($adj['max_quantity'] > 1)
                                            <option value="partial">Kurangi Sebagian</option>
                                        @endif
                                        <option value="all">Habiskan Semua</option>
                                        <option value="skip">Jangan Potong Bahan Ini</option>
                                    </select>
                                </div>

                                @if($adj['mode'] === 'partial')
                                    <div>
                                        <label for="cook-amount-{{ $idx }}" class="sr-only">Jumlah terpakai ({{ $adj['unit'] }})</label>
                                        <div class="flex items-center gap-1.5">
                                            <input id="cook-amount-{{ $idx }}"
                                                   type="number"
                                                   step="any"
                                                   min="0.01"
                                                   max="{{ $adj['max_quantity'] }}"
                                                   wire:model="cookAdjustments.{{ $idx }}.amount"
                                                   class="w-full text-xs rounded-xl bg-[#FCFBF7] border border-[#DDD4C6] px-3 py-2 text-[#2C3026] font-mono outline-none focus:border-[#556343]" />
                                            <span class="text-xs text-[#6B6A62] shrink-0">{{ $adj['unit'] }}</span>
                                        </div>
                                        @error("cookAdjustments.{$idx}.amount")
                                            <span class="text-[10px] text-[#A6443A] mt-1 block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pt-3 flex items-center justify-end gap-2.5 border-t border-[#EDE5D8]">
                    <button type="button" wire:click="$set('showCookModal', false)" class="px-4 py-2 rounded-full text-xs font-semibold text-[#6B6A62] hover:bg-[#EFE8DC]">
                        Batal
                    </button>
                    <button type="submit" class="btn-press px-5 py-2.5 rounded-full text-xs font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] shadow-btn">
                        Konfirmasi &amp; Catat Masak
                    </button>
                </div>
            </form>
        </x-ui.modal>
    @endif
</div>
