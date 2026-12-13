        {{-- Kolom Kanan (1 Kolom): Sidebar Wawasan & Saran Olahan Segera ──── --}}
        <div class="space-y-4">

            {{-- 1. Kartu Aksi Prioritas (Warm Ochre / Earthy Accent) --}}
            <button type="button"
                    wire:click="$set('activeFilter', 'expiring_soon')"
                    class="w-full text-left p-5 rounded-3xl bg-[#EFE8DC] border border-[#E2D9C8] shadow-card hover:shadow-card-hover transition-all flex items-center justify-between cursor-pointer group">
                <div>
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="w-7 h-7 rounded-full bg-[#F8EFE0] text-[#7D5312] border border-[#7D5312]/20 flex items-center justify-center font-serif font-bold text-sm">
                            {{ $stats['expiring_soon'] }}
                        </span>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#7D5312]">
                            Prioritas Segera Olah
                        </span>
                    </div>
                    <div class="text-xs font-semibold text-[#2C3026]">
                        {{ $stats['expiring_soon'] > 0 ? 'Klik untuk lihat bahan hampir kedaluwarsa' : 'Semua stok masih aman terjaga' }}
                    </div>
                    <p class="text-[11px] text-[#5A5952] italic mt-0.5">&ldquo;Jangan sampai basi sebelum dimakan&rdquo;</p>
                </div>
                <svg class="w-6 h-6 text-[#7D5312]/70 group-hover:translate-x-1 transition-transform shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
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
                        <p class="text-[11px] text-[#5A5952]">
                            {{ $pendingShoppingCount > 0 ? "{$pendingShoppingCount} item belum dibeli" : 'Semua belanjaan terpenuhi' }}
                        </p>
                    </div>
                </div>
                <svg class="w-4 h-4 text-[#5F5E57] group-hover:text-[#2C3026] group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            {{-- 3. Saran Olahan Segera (Anti-Food Waste) --}}
            <div class="p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-[#EDE5D8]">
                    <div>
                        <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#7D5312]">Anti-Food Waste</span>
                        <h3 class="font-serif text-lg font-bold text-[#2C3026] leading-tight">Saran Olahan Segera</h3>
                    </div>
                    <span class="text-[10px] font-bold text-[#7D5312] px-2.5 py-0.5 rounded-full bg-[#F8EFE0]">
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
                                    <span class="text-[9px] font-semibold text-[#7D5312] bg-[#F8EFE0] px-2 py-0.5 rounded-full shrink-0">
                                        {{ $recipe['tag'] }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-[#5A5952] leading-relaxed">{{ $recipe['reason'] }}</p>
                            </div>

                            <button wire:click="openQuickCookModal(@js($recipe['ingredient']), @js($recipe['title']))"
                                    class="mt-3 w-full py-2 rounded-full text-xs font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] transition-all flex items-center justify-center gap-1.5 shadow-xs btn-press">
                                <span>Eksekusi &amp; Potong Stok</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </div>
                    @empty
                        <div class="py-6 text-center text-xs text-[#5A5952]">
                            <div class="w-10 h-10 rounded-full bg-[#E6EFE6] text-[#3A5A40] flex items-center justify-center mx-auto mb-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="font-semibold text-[#2C3026]">Semua bahan dalam kondisi aman!</p>
                            <p class="text-[11px] text-[#5A5952] mt-1">Tidak ada bahan pangan yang mendesak diolah hari ini.</p>
                        </div>
                    @endforelse
                </div>

                {{-- 4. Edukasi Cepat --}}
                <div class="p-3.5 rounded-2xl bg-[#E6EFE6]/70 border border-[#3A5A40]/15 text-xs text-[#2C3026]">
                    <div class="font-semibold flex items-center gap-1.5 mb-1 text-[#3A5A40]">
                        <span>💡</span>
                        <span>Tips Mengolah Bahan Layu:</span>
                    </div>
                    <p class="text-[11px] text-[#5A5952] leading-relaxed">
                        Sayuran berdaun yang sedikit layu dapat disegarkan kembali dengan merendam batangnya dalam air es selama 10–15 menit sebelum dimasak.
                    </p>
                </div>
            </div>

        </div>
