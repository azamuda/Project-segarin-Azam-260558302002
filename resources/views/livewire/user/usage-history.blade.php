<div class="space-y-7">

    {{-- ── 1. Header & Actions ────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5 mb-2">
                <div class="w-5 h-px bg-[#7D5312]/60"></div>
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#7D5312]">Audit Konsumsi &amp; Limbah</span>
            </div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#2C3026] leading-tight">
                Riwayat Penggunaan Dapur
            </h1>
            <p class="text-sm text-[#5A5952] mt-1">
                Catat setiap bahan yang berhasil dimasak dan pantau bahan yang terbuang demi meminimalkan food waste keluarga.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto">
            <a href="{{ route('reports.usage.csv', array_filter(['period' => $timeRange, 'type' => $typeFilter, 'search' => trim($search) !== '' ? trim($search) : null], fn ($v) => $v !== null)) }}"
               class="btn-press inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full text-xs font-semibold text-[#2C3026] bg-[#EFE8DC] hover:bg-[#E5DDD0] border border-[#E2D9C8] transition-all shadow-xs">
                <svg class="w-4 h-4 text-[#556343]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                <span>Ekspor CSV</span>
            </a>

            <button wire:click="openModal"
                    class="btn-press inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-semibold tracking-wider text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] shadow-btn transition-all duration-150">
                <svg class="w-4 h-4 text-[#E8D3B0]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Catat Penggunaan Bahan</span>
            </button>
        </div>
    </div>

    {{-- ── 2. Stat Cards Ringkasan ───────────────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        {{-- Card: Total Diolah --}}
        <div class="p-5 rounded-2xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#3A5A40] bg-[#E6EFE6] border border-[#3A5A40]/20 px-2.5 py-0.5 rounded-full">
                    Sukses Dikonsumsi
                </span>
                <div class="font-serif text-3xl font-bold text-[#2C3026] mt-2">{{ $totalConsumed }}</div>
                <p class="text-xs text-[#5A5952] mt-0.5">Bahan Makanan Berhasil Diolah</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-[#E6EFE6] text-[#3A5A40] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
        </div>

        {{-- Card: Total Terbuang --}}
        <div class="p-5 rounded-2xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#A6443A] bg-[#F7E6E4] border border-[#A6443A]/20 px-2.5 py-0.5 rounded-full">
                    Food Waste
                </span>
                <div class="font-serif text-3xl font-bold text-[#A6443A] mt-2">{{ $totalWasted }}</div>
                <p class="text-xs text-[#5A5952] mt-0.5">Bahan Kedaluwarsa/Rusak</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-[#F7E6E4] text-[#A6443A] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
        </div>

        {{-- Card: Kerugian Estimasi --}}
        <div class="p-5 rounded-2xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#7D5312] bg-[#F8EFE0] border border-[#7D5312]/20 px-2.5 py-0.5 rounded-full">
                    Estimasi Kerugian
                </span>
                <div class="font-serif text-2xl sm:text-3xl font-bold text-[#7D5312] mt-2">
                    Rp {{ number_format($totalLoss, 0, ',', '.') }}
                </div>
                <p class="text-xs text-[#5A5952] mt-0.5">Nilai Belanja Terbuang</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-[#F8EFE0] text-[#7D5312] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- ── 3. Table Log Riwayat ─────────────────────────────────────────── --}}
    <div class="p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card space-y-4">
        {{-- Filter bar --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pb-4 border-b border-[#EDE5D8]">
            <div class="flex flex-wrap items-center gap-3">
                <div class="relative w-full sm:w-56">
                    <label for="history-search" class="sr-only">Cari riwayat bahan</label>
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#5F5E57]">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input id="history-search" type="text" wire:model.live.debounce.300ms="search"
                           placeholder="Cari nama bahan..."
                           class="w-full pl-8 pr-3 py-2 text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] placeholder:text-[#5F5E57] outline-none focus:border-[#556343]" />
                </div>

                <div class="flex flex-wrap items-center gap-1 p-1 rounded-full bg-[#EFE8DC] border border-[#E2D9C8]">
                    @foreach(['all' => 'Semua', 'consumed' => 'Diolah', 'wasted' => 'Terbuang'] as $key => $label)
                        <button wire:click="$set('typeFilter', '{{ $key }}')"
                                class="px-3 py-1 rounded-full text-xs font-semibold transition-all {{ $typeFilter === $key ? 'bg-[#556343] text-[#FCFBF7] shadow-xs' : 'text-[#5A5952] hover:text-[#2C3026]' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center gap-2">
                <label for="history-time-range" class="text-xs font-semibold text-[#2C3026]">Periode:</label>
                <select id="history-time-range" wire:model.live="timeRange"
                        class="text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2 font-medium text-[#2C3026] focus:border-[#556343] outline-none">
                    <option value="all">Sepanjang Waktu</option>
                    <option value="7_days">7 Hari Terakhir</option>
                    <option value="30_days">30 Hari Terakhir</option>
                </select>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-[#2C3026]">
                <thead>
                    <tr class="text-xs font-bold uppercase tracking-wider text-[#5A5952] border-b border-[#EDE5D8]">
                        <th class="py-3 px-3">Tanggal</th>
                        <th class="py-3 px-3">Nama Bahan</th>
                        <th class="py-3 px-3">Kategori</th>
                        <th class="py-3 px-3">Jumlah</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3">Keterangan</th>
                        <th class="py-3 px-3 text-right">Biaya/Estimasi</th>
                        <th class="py-3 px-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EDE5D8]">
                    @forelse($usages as $row)
                        <tr wire:key="usage-{{ $row->id }}" class="hover:bg-[#F7F3EB]/70 transition-colors">
                            <td class="py-3 px-3 font-mono text-[#5A5952] whitespace-nowrap">
                                {{ $row->used_at->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td class="py-3 px-3 font-semibold text-[#2C3026]">
                                {{ $row->item_name }}
                            </td>
                            <td class="py-3 px-3 text-[#5A5952]">
                                {{ $row->category }}
                            </td>
                            <td class="py-3 px-3 font-mono">
                                {{ $row->quantity }} {{ $row->unit }}
                            </td>
                            <td class="py-3 px-3">
                                @if($row->type === 'consumed')
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-[#3A5A40] bg-[#E6EFE6] border border-[#3A5A40]/20 px-2.5 py-0.5 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#3A5A40]"></span>
                                        Diolah
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-[#A6443A] bg-[#F7E6E4] border border-[#A6443A]/20 px-2.5 py-0.5 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#A6443A]"></span>
                                        Food Waste
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-[#5A5952] italic">
                                {{ $row->reason ?: '-' }}
                            </td>
                            <td class="py-3 px-3 text-right font-mono font-medium {{ $row->type === 'wasted' ? 'text-[#A6443A]' : 'text-[#3A5A40]' }}">
                                Rp {{ number_format($row->estimated_cost, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3 text-center">
                                <button wire:click="deleteUsage({{ $row->id }})"
                                        wire:confirm="Hapus baris catatan riwayat ini?"
                                        aria-label="Hapus catatan {{ $row->item_name }}"
                                        title="Hapus baris catatan"
                                        class="p-2 min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-[#5F5E57] hover:text-[#A6443A] hover:bg-[#F7E6E4] rounded-full transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-[#5F5E57]">
                                <svg class="w-10 h-10 text-[#556343]/40 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="font-serif text-base text-[#2C3026]">Belum ada catatan riwayat penggunaan.</p>
                                <p class="text-xs text-[#5A5952] mt-1">Gunakan tombol "Catat Penggunaan Bahan" di atas untuk menambah.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-4 border-t border-[#EDE5D8]">
            {{ $usages->links() }}
        </div>
    </div>

    {{-- ── 4. Modal Catat Penggunaan ────────────────────────────────────── --}}
    @if($showModal)
        <x-ui.modal id="usage-record-modal"
                    title="Catat Penggunaan / Limbah Dapur"
                    closeAction="$set('showModal', false)"
                    headerVariant="light">
            <form wire:submit="saveUsage" class="p-6 space-y-4">
                {{-- Pilih dari inventaris aktif opsional --}}
                <div>
                    <label for="usage-food-item" class="block text-xs font-semibold text-[#2C3026] mb-1.5">
                        Ambil Cepat dari Inventaris Aktif (Opsional)
                    </label>
                    <select id="usage-food-item" wire:model.live="selectedFoodItemId" class="w-full text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                        <option value="">-- Input Bebas atau Pilih dari Inventaris --</option>
                        @if($usableInventory->isNotEmpty())
                            <optgroup label="Bahan Layak Olah (Aman &amp; Segera Olah)">
                                @foreach($usableInventory as $act)
                                    @php
                                        $statusPrefix = $act->condition_status === 'expiring_soon' ? '[SEGERA OLAH]' : '[AMAN]';
                                    @endphp
                                    <option value="{{ $act->id }}">{{ $statusPrefix }} {{ $act->name }} (Sisa: {{ $act->quantity }} {{ $act->unit }})</option>
                                @endforeach
                            </optgroup>
                        @endif
                        @if($expiredInventory->isNotEmpty())
                            <optgroup label="Sudah Kedaluwarsa (Catat sebagai Food Waste)">
                                @foreach($expiredInventory as $act)
                                    <option value="{{ $act->id }}">[KEDALUWARSA] {{ $act->name }} (Sisa: {{ $act->quantity }} {{ $act->unit }})</option>
                                @endforeach
                            </optgroup>
                        @endif
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="usage-item-name" class="block text-xs font-semibold text-[#2C3026] mb-1.5">
                            Nama Bahan <span class="text-[#A6443A]">*</span>
                        </label>
                        <input id="usage-item-name" type="text" wire:model="itemName" class="w-full text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]" placeholder="Contoh: Daging Sapi">
                        @error('itemName') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="usage-category" class="block text-xs font-semibold text-[#2C3026] mb-1.5">Kategori</label>
                        <select id="usage-category" wire:model="category" class="w-full text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label for="usage-quantity" class="block text-xs font-semibold text-[#2C3026] mb-1.5">
                            Jumlah <span class="text-[#A6443A]">*</span>
                        </label>
                        <input id="usage-quantity" type="number" step="any" min="0.01" wire:model="quantity" class="w-full text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] font-mono outline-none focus:border-[#556343]" placeholder="1">
                        @error('quantity') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="usage-unit" class="block text-xs font-semibold text-[#2C3026] mb-1.5">Satuan</label>
                        <input id="usage-unit" type="text" wire:model="unit" class="w-full text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]" placeholder="kg / ikat">
                        @error('unit') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="usage-type" class="block text-xs font-semibold text-[#2C3026] mb-1.5">Status Penggunaan</label>
                        <select id="usage-type" wire:model="type" class="w-full text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] font-semibold outline-none focus:border-[#556343]">
                            <option value="consumed">✨ Diolah / Dimasak</option>
                            <option value="wasted">🗑️ Dibuang (Waste)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="usage-date" class="block text-xs font-semibold text-[#2C3026] mb-1.5">Tanggal Penggunaan</label>
                        <input id="usage-date" type="date" wire:model="usedDate" class="w-full text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                        @error('usedDate') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="usage-cost" class="block text-xs font-semibold text-[#2C3026] mb-1.5">Estimasi Harga (Rp)</label>
                        <input id="usage-cost" type="number" wire:model="estimatedCost" class="w-full text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] font-mono outline-none focus:border-[#556343]" placeholder="0">
                        @error('estimatedCost') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label for="usage-reason" class="block text-xs font-semibold text-[#2C3026] mb-1.5">Keterangan / Alasan</label>
                    <input id="usage-reason" type="text" wire:model="reason" class="w-full text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]" placeholder="Contoh: Dimasak sop sayur / Berjamur di kulkas">
                    @error('reason') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-[#EDE5D8]">
                    <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2 rounded-full text-xs font-medium text-[#5A5952] hover:bg-[#EFE8DC]">Batal</button>
                    <button type="submit"
                            wire:loading.attr="disabled"
                            wire:target="saveUsage"
                            class="btn-press px-5 py-2.5 rounded-full text-xs font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] shadow-btn disabled:opacity-60">
                        <span wire:loading.remove wire:target="saveUsage">Simpan Catatan</span>
                        <span wire:loading wire:target="saveUsage">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </x-ui.modal>
    @endif

</div>
