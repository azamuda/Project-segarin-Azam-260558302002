                {{-- Kolom Kiri: Galeri Pantauan Inventaris Dapur (Filter & Paginasi Server-Side) --}}
                <div class="lg:col-span-2 space-y-4">
                    <div class="p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card">

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-5 border-b border-[#EDE5D8]">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-[#EFE8DC] text-[#556343] flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                </div>
                                <div>
                                    <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#7D5312]">Galeri Inventaris</span>
                                    <h3 class="font-serif text-lg font-bold text-[#2C3026] leading-tight">Pantauan Inventaris Dapur</h3>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-1 p-1 rounded-full bg-[#EFE8DC] border border-[#E2D9C8] self-start sm:self-auto text-xs font-semibold">
                                @foreach([
                                    'all' => 'Semua (' . $galleryCounts['all'] . ')',
                                    'expiring_soon' => 'Segera Olah (' . $galleryCounts['expiring_soon'] . ')',
                                    'expired' => 'Kedaluwarsa (' . $galleryCounts['expired'] . ')',
                                    'safe' => 'Aman (' . $galleryCounts['safe'] . ')',
                                ] as $statusKey => $statusLabel)
                                    <a href="{{ route('admin.dashboard', array_filter(['gallery_status' => $statusKey === 'all' ? null : $statusKey, 'user_search' => $userSearch !== '' ? $userSearch : null])) }}#galeri-dapur"
                                       class="px-2.5 sm:px-3 py-1.5 rounded-full transition-all whitespace-nowrap {{ $galleryStatus === $statusKey ? 'bg-[#556343] text-[#FCFBF7] shadow-xs' : 'text-[#5A5952] hover:text-[#2C3026]' }}">
                                        {{ $statusLabel }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        {{-- Item Cards Grid --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-5">
                            @forelse($galleryItems as $item)
                                <x-ui.food-card :item="$item" :ownerName="$item->user->name ?? 'User'" wireKeyPrefix="admin-gallery">
                                    <x-slot:footer>
                                        <span class="font-mono text-[10px] text-[#5F5E57]">
                                            Pemilik: {{ $item->user->name ?? 'User' }}
                                        </span>
                                        <span class="text-xs font-semibold text-[#3A5A40]">
                                            Stok Terverifikasi
                                        </span>
                                    </x-slot:footer>
                                </x-ui.food-card>
                            @empty
                                <div class="col-span-full py-10 text-center text-xs text-[#5A5952]">
                                    Belum ada bahan pangan aktif yang sesuai filter ini.
                                </div>
                            @endforelse
                        </div>

                        @if($galleryItems->hasPages())
                            <div class="mt-5 pt-4 border-t border-[#EDE5D8]">
                                {{ $galleryItems->fragment('galeri-dapur')->links() }}
                            </div>
                        @endif
                    </div>
                </div>
