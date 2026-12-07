<div class="space-y-6">

    {{-- ── 1. Header & Actions ───────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="w-4 h-px bg-copper"></span>
                <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-copper">Manajemen Persediaan</span>
            </div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-forest leading-tight">
                Inventaris Bahan Dapur
            </h1>
            <p class="text-xs sm:text-sm text-ink-muted mt-0.5">
                Catat dan pantau seluruh bahan di kulkas, freezer, maupun rak dapur Anda.
            </p>
        </div>

        <button wire:click="openCreateModal"
                class="btn-press px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold tracking-wide text-parchment bg-forest hover:bg-forest-light flex items-center gap-2 transition-all shadow-btn self-start sm:self-auto">
            <svg class="w-4 h-4 text-copper" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Stok Bahan</span>
        </button>
    </div>

    {{-- ── 2. Filter & Pencarian Reaktif ─────────────────────────────────── --}}
    <div class="p-4 rounded-2xl bg-parchment border border-line shadow-card space-y-3">
        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            
            {{-- Search Input Live Debounce --}}
            <div class="sm:col-span-4 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-ink-ghost">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text"
                       wire:model.live.debounce.300ms="search"
                       placeholder="Cari sayuran, daging, susu..."
                       class="w-full pl-9 pr-4 py-2 text-xs sm:text-sm rounded-xl bg-linen border border-line text-ink placeholder:text-ink-ghost outline-none focus:border-sage transition-all" />
            </div>

            {{-- Kategori Dropdown --}}
            <div class="sm:col-span-3">
                <select wire:model.live="category"
                        class="w-full py-2 px-3 text-xs sm:text-sm rounded-xl bg-linen border border-line text-ink outline-none focus:border-sage">
                    <option value="all">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Lokasi Penyimpanan Dropdown --}}
            <div class="sm:col-span-3">
                <select wire:model.live="storage"
                        class="w-full py-2 px-3 text-xs sm:text-sm rounded-xl bg-linen border border-line text-ink outline-none focus:border-sage">
                    <option value="all">Semua Lokasi Simpan</option>
                    @foreach($storageLocations as $loc)
                        <option value="{{ $loc }}">{{ $loc }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Urutkan --}}
            <div class="sm:col-span-2">
                <select wire:model.live="sortBy"
                        class="w-full py-2 px-3 text-xs sm:text-sm rounded-xl bg-linen border border-line text-ink outline-none focus:border-sage">
                    <option value="expiry_asc">Tercepat Basi</option>
                    <option value="expiry_desc">Terlama Basi</option>
                    <option value="newest">Terbaru</option>
                    <option value="name_asc">Nama A-Z</option>
                </select>
            </div>
        </div>

        {{-- Filter Tabs Status Kondisi --}}
        <div class="flex items-center justify-between gap-2 pt-2 border-t border-line-subtle">
            <div class="flex items-center gap-1.5 overflow-x-auto">
                @foreach([
                    'all' => 'Semua Status',
                    'safe' => 'Kondisi Aman',
                    'expiring_soon' => 'Segera Olah (1-3 Hari)',
                    'expired' => 'Kedaluwarsa'
                ] as $key => $label)
                    <button wire:click="$set('statusFilter', '{{ $key }}')"
                            class="px-3 py-1 rounded-lg text-xs font-semibold whitespace-nowrap transition-all {{ $statusFilter === $key ? 'bg-forest text-linen shadow-xs' : 'text-ink-muted hover:text-forest bg-linen' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            @if($hasActiveFilters)
                <button wire:click="resetFilters"
                        class="px-2.5 py-1 rounded-lg text-xs font-semibold text-copper-dark hover:text-forest bg-copper-glow/30 hover:bg-copper-glow/60 border border-copper/20 whitespace-nowrap transition-all">
                    Reset Filter
                </button>
            @endif
        </div>
    </div>

    {{-- ── 3. Grid Inventaris ────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4" wire:loading.class="opacity-60 transition-opacity">
        @forelse($items as $item)
            @php
                $condition = $item->condition_status;
                $badgeStyle = match($condition) {
                    'expired' => 'bg-rose-100 text-rose-800 border-rose-200',
                    'expiring_soon' => 'bg-amber-100 text-amber-800 border-amber-200',
                    default => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                };
            @endphp
            <div wire:key="inv-{{ $item->id }}"
                 class="p-5 rounded-2xl bg-parchment border border-line shadow-card hover:shadow-card-hover transition-all flex flex-col justify-between group">
                
                <div>
                    {{-- Status Badge & Storage --}}
                    <div class="flex items-start justify-between gap-2 mb-3">
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border {{ $badgeStyle }}">
                            {{ $item->status_label }}
                        </span>
                        <span class="text-[11px] text-ink-faint flex items-center gap-1">
                            <svg class="w-3 h-3 text-copper" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            {{ $item->storage }}
                        </span>
                    </div>

                    {{-- Foto Barang Jika Ada --}}
                    @if($item->photo_url)
                        <div class="mb-3 rounded-xl overflow-hidden h-28 bg-linen border border-line-subtle">
                            <img src="{{ $item->photo_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                        </div>
                    @endif

                    {{-- Name & Quantity --}}
                    <div class="flex items-center gap-2">
                        <span class="text-lg leading-none">{{ $item->category_icon }}</span>
                        <h3 class="font-serif font-bold text-lg text-forest group-hover:text-copper transition-colors">
                            {{ $item->name }}
                        </h3>
                    </div>
                    <p class="text-xs text-ink-muted mt-0.5">
                        <strong class="text-ink font-mono">{{ $item->quantity }} {{ $item->unit }}</strong> · {{ $item->category }}
                    </p>

                    @if($item->purchase_price > 0)
                        <p class="text-[11px] text-copper-dark font-mono mt-1">
                            Beli: Rp {{ number_format($item->purchase_price, 0, ',', '.') }}
                            @if($item->purchase_date)
                                ({{ $item->purchase_date->format('d/m/Y') }})
                            @endif
                        </p>
                    @endif

                    @if($item->notes)
                        <p class="text-xs text-ink-faint italic mt-2 bg-linen p-2 rounded-lg border border-line-subtle">
                            "{{ $item->notes }}"
                        </p>
                    @endif
                </div>

                {{-- Action Buttons Footer --}}
                <div class="mt-4 pt-3 border-t border-line-subtle flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                    <span class="text-[11px] text-ink-faint font-mono whitespace-nowrap">
                        Exp: {{ $item->expiry_date->format('d M Y') }}
                    </span>

                    <div class="flex items-center gap-1.5 self-end sm:self-auto">
                        <button wire:click="addToShoppingList({{ $item->id }})"
                                class="text-ink-muted hover:text-copper p-1 transition-colors" title="Tambah ke Daftar Belanja">
                            🛒
                        </button>

                        <button wire:click="openEditModal({{ $item->id }})"
                                class="text-ink-muted hover:text-forest p-1 transition-colors" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </button>

                        <button wire:click="markAsConsumed({{ $item->id }})"
                                title="Tandai Sukses Diolah"
                                class="px-2.5 py-1 rounded-lg text-xs font-semibold text-linen bg-forest hover:bg-forest-light transition-all flex items-center gap-1 shadow-xs btn-press">
                            <span>Diolah</span>
                            <svg class="w-3 h-3 text-copper" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </button>

                        <button wire:click="markAsWasted({{ $item->id }})"
                                wire:confirm="Catat bahan ini sebagai food waste (dibuang karena rusak/basi)?"
                                title="Catat Sebagai Food Waste"
                                class="px-2 py-1 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition-all flex items-center gap-1">
                            <span>Buang</span>
                        </button>

                        <button wire:click="deleteItem({{ $item->id }})"
                                wire:confirm="Yakin ingin menghapus bahan ini dari inventaris?"
                                class="text-ink-faint hover:text-rose-600 p-1 transition-colors" title="Hapus Permanen">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center text-ink-faint bg-parchment rounded-2xl border border-line">
                <svg class="w-12 h-12 text-sage/40 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <p class="font-serif text-lg text-forest">Belum ada bahan makanan yang sesuai kriteria.</p>
                <p class="text-xs text-ink-muted mt-1">Coba sesuaikan kata kunci pencarian atau tambahkan stok baru.</p>
                <button wire:click="openCreateModal" class="mt-4 px-4 py-2 bg-forest text-linen rounded-xl text-xs font-semibold">
                    + Tambah Bahan Sekarang
                </button>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="pt-2">
        {{ $items->links() }}
    </div>

    {{-- ── 4. Modal Tambah / Edit Bahan Makanan ──────────────────────────── --}}
    @if($showModal)
        <div wire:click.self="$set('showModal', false)"
             @keydown.escape.window="$wire.set('showModal', false)"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-forest-deep/60 backdrop-blur-xs">
            <div class="w-full max-w-lg bg-parchment rounded-2xl border border-line shadow-raised overflow-hidden animate-in fade-in zoom-in-95 duration-150 max-h-[90vh] flex flex-col">
                
                {{-- Modal Header --}}
                <div class="px-6 py-4 bg-forest text-parchment flex items-center justify-between border-b border-white/10 shrink-0">
                    <h3 class="font-serif font-bold text-lg">
                        {{ $editingId ? 'Edit Bahan Persediaan' : 'Tambah Bahan Persediaan Baru' }}
                    </h3>
                    <button wire:click="$set('showModal', false)" class="text-parchment/60 hover:text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                {{-- Modal Form --}}
                <form wire:submit="saveItem" class="p-6 space-y-4 overflow-y-auto flex-1">
                    {{-- Nama Bahan --}}
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Nama Bahan Makanan <span class="text-rose-500">*</span></label>
                        <input type="text" wire:model="name" placeholder="Misal: Bayam Hijau Organik, Daging Sapi..."
                               class="w-full px-3.5 py-2 text-sm rounded-xl bg-linen border border-line text-ink outline-none focus:border-sage" />
                        @error('name') <span class="text-[11px] text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Upload Foto Opsional --}}
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Foto Barang (Opsional)</label>
                        <input type="file" wire:model="photo" accept="image/*"
                               class="w-full text-xs text-ink-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-forest file:text-parchment hover:file:bg-forest-light cursor-pointer" />
                        <div wire:loading wire:target="photo" class="mt-1.5 text-xs text-copper font-medium">
                            Mengunggah pratinjau foto...
                        </div>
                        @error('photo') <span class="text-[11px] text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                        @if($photo && method_exists($photo, 'isPreviewable') && $photo->isPreviewable())
                            <div class="mt-2 flex items-center gap-3">
                                <img src="{{ $photo->temporaryUrl() }}" alt="Preview" class="w-14 h-14 rounded-xl object-cover border border-line">
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs text-emerald-700 font-medium truncate">✓ {{ $photo->getClientOriginalName() }}</p>
                                    <button type="button" wire:click="removePhoto" class="text-[11px] text-rose-600 hover:underline mt-0.5">Hapus foto</button>
                                </div>
                            </div>
                        @elseif($photo)
                            <div class="mt-2 flex items-center gap-3 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2">
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs text-rose-700 font-medium truncate">Berkas {{ $photo->getClientOriginalName() }} tidak mendukung pratinjau gambar.</p>
                                    <button type="button" wire:click="removePhoto" class="text-[11px] text-rose-600 hover:underline mt-0.5">Hapus berkas</button>
                                </div>
                            </div>
                        @elseif($existingPhotoUrl)
                            <div class="mt-2 flex items-center gap-3">
                                <img src="{{ $existingPhotoUrl }}" alt="Foto tersimpan" class="w-14 h-14 rounded-xl object-cover border border-line">
                                <div class="flex-1">
                                    <p class="text-xs text-ink-faint">Foto saat ini tersimpan di server.</p>
                                    <button type="button" wire:click="removePhoto" class="text-[11px] text-rose-600 hover:underline mt-0.5">Hapus foto</button>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Kategori & Tempat Penyimpanan --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Kategori</label>
                            <select wire:model.live="itemCategory" class="w-full px-3 py-2 text-sm rounded-xl bg-linen border border-line text-ink outline-none">
                                @foreach($categories as $cat) <option value="{{ $cat }}">{{ $cat }}</option> @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Lokasi Simpan</label>
                            <select wire:model="itemStorage" class="w-full px-3 py-2 text-sm rounded-xl bg-linen border border-line text-ink outline-none">
                                @foreach($storageLocations as $loc) <option value="{{ $loc }}">{{ $loc }}</option> @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Jumlah & Satuan --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Jumlah <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="quantity" placeholder="Misal: 500, 2, 1"
                                   class="w-full px-3.5 py-2 text-sm rounded-xl bg-linen border border-line text-ink outline-none" />
                            @error('quantity') <span class="text-[11px] text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Satuan <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="unit" placeholder="gram, ikat, liter, pcs"
                                   class="w-full px-3.5 py-2 text-sm rounded-xl bg-linen border border-line text-ink outline-none" />
                            @error('unit') <span class="text-[11px] text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- Harga Beli & Tanggal Pembelian --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Harga Beli (Rp)</label>
                            <input type="number" wire:model="purchasePrice" placeholder="0"
                                   class="w-full px-3.5 py-2 text-sm rounded-xl bg-linen border border-line text-ink outline-none font-mono" />
                            @error('purchasePrice') <span class="text-[11px] text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Tanggal Pembelian</label>
                            <input type="date" wire:model="purchaseDate"
                                   class="w-full px-3.5 py-2 text-sm rounded-xl bg-linen border border-line text-ink outline-none" />
                            @error('purchaseDate') <span class="text-[11px] text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- Tanggal Kedaluwarsa --}}
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted">Estimasi Tanggal Kedaluwarsa <span class="text-rose-500">*</span></label>
                            <div class="flex items-center gap-1">
                                @foreach([3 => '+3h', 7 => '+7h', 14 => '+14h', 30 => '+30h'] as $days => $label)
                                    <button type="button" wire:click="setExpiryPreset({{ $days }})"
                                            class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-linen hover:bg-forest hover:text-parchment border border-line transition-colors">
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                        <input type="date" wire:model="expiryDate"
                               class="w-full px-3.5 py-2 text-sm rounded-xl bg-linen border border-line text-ink outline-none" />
                        @error('expiryDate') <span class="text-[11px] text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Catatan Opsional --}}
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Catatan Tambahan (Opsional)</label>
                        <input type="text" wire:model="notes" placeholder="Misal: Beli di pasar induk, baru dibuka..."
                               class="w-full px-3.5 py-2 text-sm rounded-xl bg-linen border border-line text-ink outline-none" />
                        @error('notes') <span class="text-[11px] text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Submit Footer --}}
                    <div class="pt-4 flex items-center justify-end gap-3 border-t border-line-subtle shrink-0">
                        <button type="button" wire:click="$set('showModal', false)"
                                class="px-4 py-2 rounded-xl text-xs font-semibold text-ink-muted hover:text-ink">
                            Batal
                        </button>
                        <button type="submit"
                                wire:loading.attr="disabled"
                                class="px-5 py-2 rounded-xl text-xs font-semibold text-linen bg-forest hover:bg-forest-light shadow-btn btn-press disabled:opacity-60">
                            <span wire:loading.remove wire:target="saveItem">Simpan ke Inventaris</span>
                            <span wire:loading wire:target="saveItem">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
