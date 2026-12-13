<div class="space-y-7">

    @include('livewire.user.partials.dashboard-hero')

    {{-- ── 3. 3 Kartu Aksi Cepat (Horizontal Rounded-2xl) ────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <a href="{{ route('inventory') }}" wire:navigate
           class="p-4 rounded-2xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card hover:shadow-card-hover hover:border-[#556343]/40 transition-all flex items-center gap-3.5 group">
            <div class="w-10 h-10 rounded-full bg-[#556343] text-[#FCFBF7] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            </div>
            <div class="min-w-0">
                <div class="text-xs font-bold text-[#2C3026] group-hover:text-[#556343] transition-colors">Kelola &amp; Tambah Stok</div>
                <p class="text-[11px] text-[#5A5952] truncate">Catat bahan masuk kulkas atau freezer</p>
            </div>
        </a>

        <a href="{{ route('recipes') }}" wire:navigate
           class="p-4 rounded-2xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card hover:shadow-card-hover hover:border-[#7D5312]/40 transition-all flex items-center gap-3.5 group">
            <div class="w-10 h-10 rounded-full bg-[#F8EFE0] text-[#7D5312] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <div class="min-w-0">
                <div class="text-xs font-bold text-[#2C3026] group-hover:text-[#7D5312] transition-colors">Racik Menu Cerdas</div>
                <p class="text-[11px] text-[#5A5952] truncate">Ide masakan dari bahan hampir basi</p>
            </div>
        </a>

        <a href="{{ route('statistics') }}" wire:navigate
           class="p-4 rounded-2xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card hover:shadow-card-hover hover:border-[#3A5A40]/40 transition-all flex items-center gap-3.5 group">
            <div class="w-10 h-10 rounded-full bg-[#E6EFE6] text-[#3A5A40] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
            <div class="min-w-0">
                <div class="text-xs font-bold text-[#2C3026] group-hover:text-[#3A5A40] transition-colors">Statistik Food Waste</div>
                <p class="text-[11px] text-[#5A5952] truncate">Pantau efisiensi &amp; penghematan dapur</p>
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
                            <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#7D5312]">Galeri Inventaris</span>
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
                                    class="px-3 py-1.5 text-[11px] font-semibold rounded-full transition-all whitespace-nowrap {{ $activeFilter === $key ? 'bg-[#556343] text-[#FCFBF7] shadow-xs' : 'text-[#5A5952] hover:text-[#2C3026]' }}">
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
                                    <p class="text-xs text-[#5A5952] mt-1 leading-relaxed">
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
                                    <p class="text-xs text-[#5A5952] mt-1 leading-relaxed">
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
                    <span class="text-[#5A5952]">Total {{ $totalActive }} bahan pangan aktif termonitor di dapur.</span>
                    <a href="{{ route('inventory') }}" wire:navigate class="font-semibold text-[#556343] hover:text-[#445035] flex items-center gap-1">
                        <span>Buka Kelola Inventaris Lengkap</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>

        @include('livewire.user.partials.dashboard-sidebar')

    </div>

    @include('livewire.user.partials.dashboard-consume-modal')
</div>
