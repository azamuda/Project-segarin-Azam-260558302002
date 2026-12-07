<div class="space-y-7">

    {{-- ── 1. Header & Actions ────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5 mb-2">
                <div class="w-5 h-px bg-copper/50"></div>
                <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-copper/70">Audit Konsumsi & Limbah</span>
            </div>
            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-forest leading-tight">
                Riwayat Penggunaan Dapur
            </h2>
            <p class="text-sm text-ink-muted mt-1">
                Catat setiap bahan yang berhasil dimasak dan pantau bahan yang terbuang demi meminimalkan food waste keluarga.
            </p>
        </div>

        <button wire:click="openModal"
                class="btn-press inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold uppercase tracking-wider text-parchment transition-all duration-150 self-start sm:self-auto"
                style="background: linear-gradient(to bottom, var(--color-forest), var(--color-forest-dark)); box-shadow: var(--shadow-btn);">
            <svg class="w-4 h-4 text-copper-pale" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Catat Penggunaan Bahan</span>
        </button>
    </div>

    {{-- ── 2. Stat Cards Ringkasan ───────────────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        {{-- Card: Total Diolah --}}
        <div class="p-5 rounded-2xl bg-parchment border border-line shadow-card flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-800 bg-emerald-100/70 border border-emerald-200 px-2 py-0.5 rounded-full">
                    Sukses Dikonsumsi
                </span>
                <div class="font-serif text-3xl font-bold text-forest mt-2">{{ $totalConsumed }}</div>
                <p class="text-xs text-ink-muted mt-0.5">Bahan Makanan Berhasil Diolah</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
        </div>

        {{-- Card: Total Terbuang --}}
        <div class="p-5 rounded-2xl bg-parchment border border-line shadow-card flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-rose-800 bg-rose-100/70 border border-rose-200 px-2 py-0.5 rounded-full">
                    Food Waste
                </span>
                <div class="font-serif text-3xl font-bold text-rose-800 mt-2">{{ $totalWasted }}</div>
                <p class="text-xs text-ink-muted mt-0.5">Bahan Kedaluwarsa/Rusak</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
        </div>

        {{-- Card: Kerugian Estimasi --}}
        <div class="p-5 rounded-2xl bg-parchment border border-line shadow-card flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-amber-800 bg-amber-100/70 border border-amber-200 px-2 py-0.5 rounded-full">
                    Estimasi Kerugian
                </span>
                <div class="font-serif text-2xl sm:text-3xl font-bold text-amber-800 mt-2">
                    Rp {{ number_format($totalLoss, 0, ',', '.') }}
                </div>
                <p class="text-xs text-ink-muted mt-0.5">Nilai Belanja Terbuang</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- ── 3. Table Log Riwayat ─────────────────────────────────────────── --}}
    <div class="p-6 rounded-2xl bg-parchment border border-line shadow-card space-y-4">
        {{-- Filter bar --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pb-4 border-b border-line-subtle">
            <div class="flex flex-wrap items-center gap-3">
                <div class="relative w-full sm:w-56">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-ink-ghost">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input type="text" wire:model.live.debounce.300ms="search"
                           placeholder="Cari nama bahan..."
                           class="w-full pl-8 pr-3 py-1.5 text-xs rounded-xl bg-linen border border-line-subtle text-ink placeholder:text-ink-ghost outline-none focus:border-sage" />
                </div>

                <div class="flex items-center gap-1 p-1 rounded-xl bg-linen border border-line-subtle">
                    @foreach(['all' => 'Semua', 'consumed' => 'Diolah', 'wasted' => 'Terbuang'] as $key => $label)
                        <button wire:click="$set('typeFilter', '{{ $key }}')"
                                class="px-3 py-1 rounded-lg text-xs font-semibold transition-all {{ $typeFilter === $key ? 'bg-forest text-parchment shadow-xs' : 'text-ink-muted hover:text-forest' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold text-ink">Periode:</span>
                <select wire:model.live="timeRange"
                        class="text-xs rounded-xl bg-linen border border-line-subtle px-3 py-1.5 font-medium text-ink focus:ring-1 focus:ring-forest">
                    <option value="all">Sepanjang Waktu</option>
                    <option value="7_days">7 Hari Terakhir</option>
                    <option value="30_days">30 Hari Terakhir</option>
                </select>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-ink">
                <thead>
                    <tr class="text-[10px] font-bold uppercase tracking-wider text-ink-muted/80 border-b border-line-subtle">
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
                <tbody class="divide-y divide-line-subtle">
                    @forelse($usages as $row)
                        <tr wire:key="usage-{{ $row->id }}" class="hover:bg-linen/60 transition-colors">
                            <td class="py-3 px-3 font-mono text-ink-muted whitespace-nowrap">
                                {{ $row->used_at->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td class="py-3 px-3 font-semibold text-forest">
                                {{ $row->item_name }}
                            </td>
                            <td class="py-3 px-3 text-ink-muted">
                                {{ $row->category }}
                            </td>
                            <td class="py-3 px-3 font-mono">
                                {{ $row->quantity }} {{ $row->unit }}
                            </td>
                            <td class="py-3 px-3">
                                @if($row->type === 'consumed')
                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-800 bg-emerald-100/70 border border-emerald-200 px-2 py-0.5 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Diolah
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-rose-800 bg-rose-100/70 border border-rose-200 px-2 py-0.5 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                        Food Waste
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-ink-muted italic">
                                {{ $row->reason ?: '-' }}
                            </td>
                            <td class="py-3 px-3 text-right font-mono font-medium {{ $row->type === 'wasted' ? 'text-rose-700' : 'text-forest' }}">
                                Rp {{ number_format($row->estimated_cost, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3 text-center">
                                <button wire:click="deleteUsage({{ $row->id }})"
                                        wire:confirm="Hapus baris catatan riwayat ini?"
                                        title="Hapus baris catatan"
                                        class="p-1 text-ink-faint hover:text-rose-600 rounded transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-ink-faint">
                                <svg class="w-10 h-10 text-sage/40 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="font-serif text-base text-forest">Belum ada catatan riwayat penggunaan.</p>
                                <p class="text-xs text-ink-muted mt-1">Gunakan tombol "Catat Penggunaan Bahan" di atas untuk menambah.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-4 border-t border-line-subtle">
            {{ $usages->links() }}
        </div>
    </div>

    {{-- ── 4. Modal Catat Penggunaan ────────────────────────────────────── --}}
    @if($showModal)
        <div wire:click.self="$set('showModal', false)"
             @keydown.escape.window="$wire.set('showModal', false)"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-forest-deep/60 backdrop-blur-sm">
            <div class="w-full max-w-lg rounded-2xl bg-parchment border border-line shadow-raised p-6 space-y-5 animate-in fade-in zoom-in-95 duration-150">
                <div class="flex items-center justify-between pb-3 border-b border-line-subtle">
                    <h3 class="font-serif text-lg font-bold text-forest">Catat Penggunaan / Limbah Dapur</h3>
                    <button wire:click="$set('showModal', false)" class="text-ink-muted hover:text-forest">✕</button>
                </div>

                <form wire:submit="saveUsage" class="space-y-4">
                    {{-- Pilih dari inventaris aktif opsional --}}
                    <div>
                        <label class="block text-xs font-semibold text-forest mb-1">Ambil Cepat dari Inventaris Aktif (Opsional)</label>
                        <select wire:model.live="selectedFoodItemId" class="w-full text-xs rounded-xl bg-linen border border-line px-3 py-2">
                            <option value="">-- Input Bebas atau Pilih dari Inventaris --</option>
                            @foreach($activeInventory as $act)
                                <option value="{{ $act->id }}">{{ $act->name }} (Sisa: {{ $act->quantity }} {{ $act->unit }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-forest mb-1">Nama Bahan <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="itemName" class="w-full text-xs rounded-xl bg-linen border border-line px-3 py-2" placeholder="Contoh: Daging Sapi">
                            @error('itemName') <span class="text-[10px] text-rose-500">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-forest mb-1">Kategori</label>
                            <select wire:model="category" class="w-full text-xs rounded-xl bg-linen border border-line px-3 py-2">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-forest mb-1">Jumlah <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="quantity" class="w-full text-xs rounded-xl bg-linen border border-line px-3 py-2" placeholder="1">
                            @error('quantity') <span class="text-[10px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-forest mb-1">Satuan</label>
                            <input type="text" wire:model="unit" class="w-full text-xs rounded-xl bg-linen border border-line px-3 py-2" placeholder="kg / ikat">
                            @error('unit') <span class="text-[10px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-forest mb-1">Status Penggunaan</label>
                            <select wire:model="type" class="w-full text-xs rounded-xl bg-linen border border-line px-3 py-2 font-semibold">
                                <option value="consumed">✨ Diolah / Dimasak</option>
                                <option value="wasted">🗑️ Dibuang (Waste)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-forest mb-1">Tanggal Penggunaan</label>
                            <input type="date" wire:model="usedDate" class="w-full text-xs rounded-xl bg-linen border border-line px-3 py-2">
                            @error('usedDate') <span class="text-[10px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-forest mb-1">Estimasi Harga (Rp)</label>
                            <input type="number" wire:model="estimatedCost" class="w-full text-xs rounded-xl bg-linen border border-line px-3 py-2" placeholder="0">
                            @error('estimatedCost') <span class="text-[10px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-forest mb-1">Keterangan / Alasan</label>
                        <input type="text" wire:model="reason" class="w-full text-xs rounded-xl bg-linen border border-line px-3 py-2" placeholder="Contoh: Dimasak sop sayur / Berjamur di kulkas">
                        @error('reason') <span class="text-[10px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-line-subtle">
                        <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2 rounded-xl text-xs font-medium text-ink-muted hover:bg-linen">Batal</button>
                        <button type="submit" class="btn-press px-5 py-2 rounded-xl text-xs font-semibold text-parchment bg-forest hover:bg-forest-light">Simpan Catatan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>
