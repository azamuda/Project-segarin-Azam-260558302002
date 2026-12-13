                {{-- Kolom Kanan: Katalog Kurasi Resep & Tips Penyimpanan --}}
                <div class="space-y-4">
                    <div class="p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[#EDE5D8]">
                            <div>
                                <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#7D5312]">Manajemen Resep Cerdas</span>
                                <h3 class="font-serif text-lg font-bold text-[#2C3026] leading-tight">Katalog Kurasi Resep ({{ count($recipes) }})</h3>
                            </div>
                            <button type="button"
                                    @click="$dispatch('open-recipe-modal', { mode: 'create' })"
                                    class="btn-press inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[11px] font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] transition-colors shadow-xs">
                                <span>+ Tambah Resep</span>
                            </button>
                        </div>

                        <div class="space-y-2.5 max-h-96 overflow-y-auto pr-1">
                            @forelse($recipes as $rec)
                                <div class="p-3.5 rounded-2xl bg-[#F7F3EB] border border-[#E5DDD0] space-y-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <h4 class="font-serif font-bold text-xs text-[#2C3026]">{{ $rec['title'] }}</h4>
                                        <span class="text-[9px] font-semibold text-[#7D5312] bg-[#F8EFE0] px-2 py-0.5 rounded-full shrink-0">
                                            {{ $rec['prep_time'] }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-[#5A5952]">Bahan utama: {{ $rec['target_ingredients'] }}</p>
                                    <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                                        <span class="inline-block text-[10px] text-[#3A5A40] font-semibold bg-[#E6EFE6] px-2 py-0.5 rounded-full">
                                            {{ $rec['category'] }} · {{ $rec['difficulty'] }}
                                        </span>
                                        @if(($rec['id'] ?? 0) > 0)
                                            <div class="flex items-center gap-1.5">
                                                <button type="button"
                                                        @click="$dispatch('open-recipe-modal', @js(['mode' => 'edit', 'recipe' => $rec]))"
                                                        class="px-2.5 py-1 rounded-full text-[10px] font-semibold border border-[#DDD4C6] bg-[#FCFBF7] hover:bg-[#EFE8DC] text-[#2C3026] transition-colors">
                                                    Edit
                                                </button>
                                                <form method="POST"
                                                      action="{{ route('admin.recipes.destroy', $rec['id']) }}"
                                                      data-confirm="Hapus resep {{ $rec['title'] }} dari katalog?"
                                                      onsubmit="return confirm(this.dataset.confirm);"
                                                      class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-[#F7E6E4] hover:bg-[#F0D5D2] text-[#A6443A] transition-colors">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="py-6 text-center text-xs text-[#5F5E57]">Belum ada resep kurasi di katalog.</p>
                            @endforelse
                        </div>

                        <div class="space-y-2.5 pt-3 border-t border-[#EDE5D8]">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#556343] block">Manajemen Tips Penyimpanan</span>
                                    <h4 class="font-serif text-base font-bold text-[#2C3026]">Katalog Kurasi Tips ({{ count($storageTips) }})</h4>
                                </div>
                                <button type="button"
                                        @click="$dispatch('open-tip-modal', { mode: 'create' })"
                                        class="btn-press inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[11px] font-semibold text-[#2C3026] bg-[#EFE8DC] hover:bg-[#E5DDD0] border border-[#E2D9C8] transition-colors">
                                    <span>+ Tambah Tips</span>
                                </button>
                            </div>
                            <div class="space-y-2.5 max-h-80 overflow-y-auto pr-1">
                                @forelse($storageTips as $tip)
                                    <div class="p-3.5 rounded-2xl bg-[#39442B] text-[#F7F3EB] border border-[#4B583A] text-xs space-y-2">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="font-bold text-[#E8D3B0]">{{ $tip['title'] }}</span>
                                            <span class="text-[9px] px-2 py-0.5 rounded-full bg-[#2B3420]/70 text-[#EFE8DC] shrink-0">{{ $tip['priority'] }}</span>
                                        </div>
                                        <p class="text-[11px] text-[#EFE8DC]/85 leading-relaxed">{{ $tip['summary'] }}</p>
                                        @if(($tip['id'] ?? 0) > 0)
                                            <div class="flex items-center justify-end gap-1.5 pt-1">
                                                <button type="button"
                                                        @click="$dispatch('open-tip-modal', @js(['mode' => 'edit', 'tip' => $tip]))"
                                                        class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-[#4B583A] hover:bg-[#556343] text-[#FCFBF7] transition-colors">
                                                    Edit
                                                </button>
                                                <form method="POST"
                                                      action="{{ route('admin.tips.destroy', $tip['id']) }}"
                                                      data-confirm="Hapus tips {{ $tip['title'] }} dari katalog?"
                                                      onsubmit="return confirm(this.dataset.confirm);"
                                                      class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-[#F7E6E4]/90 hover:bg-[#F7E6E4] text-[#A6443A] transition-colors">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                @empty
                                    <p class="py-6 text-center text-xs text-[#5F5E57]">Belum ada panduan tips penyimpanan.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
