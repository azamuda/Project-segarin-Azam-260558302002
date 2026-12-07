<div class="space-y-6">

    {{-- ── 1. Header ─────────────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="w-4 h-px bg-copper"></span>
                <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-copper">Kolaborasi Keluarga</span>
            </div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-forest leading-tight">
                Daftar Belanja Kebutuhan Dapur
            </h1>
            <p class="text-xs sm:text-sm text-ink-muted mt-0.5">
                Rencanakan belanjaan sebelum ke pasar/supermarket agar tidak membeli bahan berlebih.
            </p>
        </div>

        @if($completed->count() > 0)
            <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto">
                <button wire:click="moveAllPurchasedToInventory"
                        class="btn-press text-xs text-parchment font-semibold px-3.5 py-2 rounded-xl bg-forest hover:bg-forest-light transition-all shadow-xs flex items-center gap-1.5">
                    <span>+ Semua Masuk Kulkas ({{ $completed->count() }})</span>
                </button>
                <button wire:click="clearPurchased"
                        wire:confirm="Bersihkan seluruh item yang sudah dibeli?"
                        class="text-xs text-rose-700 hover:text-rose-900 font-semibold px-3 py-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 transition-all">
                    Bersihkan Selesai
                </button>
            </div>
        @endif
    </div>

    {{-- Progress Belanja --}}
    @php
        $totalShop = $pending->count() + $completed->count();
        $shopProgress = $totalShop > 0 ? round(($completed->count() / $totalShop) * 100) : 0;
    @endphp
    @if($totalShop > 0)
        <div class="p-4 rounded-2xl bg-parchment border border-line shadow-xs flex items-center justify-between gap-4">
            <div class="flex-1">
                <div class="flex items-center justify-between text-xs mb-1.5">
                    <span class="font-semibold text-forest">Progres Belanja</span>
                    <span class="font-mono font-bold text-copper-dark">{{ $completed->count() }} / {{ $totalShop }} item ({{ $shopProgress }}%)</span>
                </div>
                <div class="w-full h-2 rounded-full bg-linen-warm overflow-hidden border border-line-subtle">
                    <div class="h-full bg-emerald-600 rounded-full transition-all duration-500" style="width: {{ $shopProgress }}%"></div>
                </div>
            </div>
        </div>
    @endif

    {{-- ── 2. Quick Add Bar ──────────────────────────────────────────────── --}}
    <div class="p-4 rounded-2xl bg-parchment border border-line shadow-card">
        <form wire:submit="addItem" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input type="text" wire:model="name" placeholder="Mau beli apa? (Misal: Bawang Bombay, Telur Ayam...)"
                       class="w-full px-4 py-2.5 text-sm rounded-xl bg-linen border border-line text-ink outline-none focus:border-sage placeholder:text-ink-ghost" />
                @error('name') <span class="text-[11px] text-rose-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="w-full sm:w-36">
                <input type="text" wire:model="quantity" placeholder="Jumlah (1 kg, 2 pack)"
                       class="w-full px-3 py-2.5 text-sm rounded-xl bg-linen border border-line text-ink outline-none focus:border-sage placeholder:text-ink-ghost" />
                @error('quantity') <span class="text-[11px] text-rose-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="w-full sm:w-48">
                <select wire:model="category" class="w-full px-3 py-2.5 text-sm rounded-xl bg-linen border border-line text-ink outline-none focus:border-sage">
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit"
                    class="btn-press px-5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold tracking-wide text-linen bg-forest hover:bg-forest-light transition-all shadow-btn whitespace-nowrap flex items-center justify-center gap-1.5">
                <svg class="w-4 h-4 text-copper" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah ke Daftar</span>
            </button>
        </form>
    </div>

    {{-- ── 3. List Belanjaan (Dua Bagian: Perlu Dibeli & Sudah Selesai) ──── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Kolom Kiri: Rencana Belanja (Belum Dibeli) --}}
        <div class="space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-line">
                <h3 class="font-serif font-bold text-lg text-forest flex items-center gap-2">
                    <span>Perlu Dibeli</span>
                    <span class="text-xs font-mono font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">
                        {{ $pending->count() }}
                    </span>
                </h3>
            </div>

            <div class="space-y-2">
                @forelse($pending as $item)
                    <div wire:key="shop-pending-{{ $item->id }}"
                         class="p-4 rounded-xl bg-parchment border border-line shadow-xs hover:border-forest/40 transition-all flex items-center justify-between gap-3 group">
                        
                        <div class="flex items-center gap-3 min-w-0">
                            <button wire:click="toggleItem({{ $item->id }})"
                                    title="Tandai sudah dibeli"
                                    class="w-5 h-5 rounded-md border-2 border-line group-hover:border-forest flex items-center justify-center transition-colors flex-shrink-0 bg-linen">
                            </button>
                            <div class="min-w-0">
                                <h4 class="font-bold text-sm text-forest truncate">{{ $item->name }}</h4>
                                <span class="text-xs text-ink-muted">{{ $item->quantity }} · {{ $item->category }}</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-1.5 flex-shrink-0">
                            <button wire:click="startEdit({{ $item->id }})"
                                    class="text-ink-faint hover:text-forest p-1.5 rounded transition-colors" title="Ubah item">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>

                            <button wire:click="deleteItem({{ $item->id }})"
                                    class="text-ink-faint hover:text-rose-600 p-1.5 rounded transition-colors" title="Hapus">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-ink-faint bg-parchment rounded-xl border border-line">
                        <svg class="w-8 h-8 text-sage/40 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="font-serif text-sm text-forest">Belum ada daftar belanjaan baru.</p>
                        <p class="text-xs text-ink-muted mt-0.5">Semua kebutuhan dapur telah terbeli!</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Kolom Kanan: Sudah Dibeli (Siap Masuk Kulkas) --}}
        <div class="space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-line">
                <h3 class="font-serif font-bold text-lg text-ink-muted flex items-center gap-2">
                    <span>Sudah Dibeli</span>
                    <span class="text-xs font-mono font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                        {{ $completed->count() }}
                    </span>
                </h3>
            </div>

            <div class="space-y-2">
                @forelse($completed as $item)
                    <div wire:key="shop-completed-{{ $item->id }}"
                         class="p-4 rounded-xl bg-linen border border-line-subtle opacity-90 transition-all flex items-center justify-between gap-3">
                        
                        <div class="flex items-center gap-3 min-w-0">
                            <button wire:click="toggleItem({{ $item->id }})"
                                    class="w-5 h-5 rounded-md bg-emerald-600 border border-emerald-700 flex items-center justify-center flex-shrink-0 text-white shadow-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </button>
                            <div class="min-w-0">
                                <h4 class="font-medium text-sm text-ink-muted line-through truncate">{{ $item->name }}</h4>
                                <span class="text-[11px] text-ink-faint">{{ $item->quantity }} · Selesai dibeli</span>
                            </div>
                        </div>

                        {{-- Action: Pindahkan ke Stok Kulkas --}}
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button wire:click="moveToInventory({{ $item->id }})"
                                    title="Pindahkan langsung ke inventaris kulkas"
                                    class="btn-press px-2.5 py-1 rounded-lg text-xs font-semibold text-forest bg-parchment hover:bg-forest hover:text-parchment border border-line transition-all flex items-center gap-1 shadow-xs">
                                <span>+ Masuk Kulkas</span>
                                <svg class="w-3.5 h-3.5 text-copper" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                            <button wire:click="deleteItem({{ $item->id }})" class="text-ink-faint hover:text-rose-600 p-1" title="Hapus">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-ink-faint bg-parchment/60 rounded-xl border border-line-subtle">
                        <p class="text-xs">Centang belanjaan yang telah dibeli untuk memindahkannya ke stok kulkas.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- ── 4. Modal Edit Item Belanja ────────────────────────────────────── --}}
    @if($editingId)
        <div wire:click.self="cancelEdit"
             @keydown.escape.window="$wire.cancelEdit()"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-forest-deep/60 backdrop-blur-xs">
            <div class="w-full max-w-md bg-parchment rounded-2xl border border-line shadow-raised p-6 space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-line-subtle">
                    <h3 class="font-serif font-bold text-base text-forest">Edit Rencana Belanja</h3>
                    <button wire:click="cancelEdit" class="text-ink-muted hover:text-forest">✕</button>
                </div>

                <form wire:submit="updateItem" class="space-y-3">
                    <div>
                        <label class="block text-xs font-semibold text-forest mb-1">Nama Barang</label>
                        <input type="text" wire:model="editName" class="w-full text-xs rounded-xl bg-linen border border-line px-3 py-2">
                        @error('editName') <span class="text-[10px] text-rose-500">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-forest mb-1">Jumlah</label>
                            <input type="text" wire:model="editQuantity" class="w-full text-xs rounded-xl bg-linen border border-line px-3 py-2">
                            @error('editQuantity') <span class="text-[10px] text-rose-500">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-forest mb-1">Kategori</label>
                            <select wire:model="editCategory" class="w-full text-xs rounded-xl bg-linen border border-line px-3 py-2">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-line-subtle">
                        <button type="button" wire:click="cancelEdit" class="px-3.5 py-1.5 rounded-xl text-xs font-medium text-ink-muted hover:bg-linen">Batal</button>
                        <button type="submit" class="btn-press px-4 py-1.5 rounded-xl text-xs font-semibold text-parchment bg-forest hover:bg-forest-light">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>
