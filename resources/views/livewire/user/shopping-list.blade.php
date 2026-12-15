<div class="space-y-6">

    {{-- ── 1. Header ─────────────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="w-4 h-px bg-[#7D5312]"></span>
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#7D5312]">Kolaborasi Keluarga</span>
            </div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#2C3026] leading-tight">
                Daftar Belanja Kebutuhan Dapur
            </h1>
            <p class="text-xs sm:text-sm text-[#5A5952] mt-0.5">
                Rencanakan belanjaan sebelum ke pasar/supermarket agar tidak membeli bahan berlebih.
            </p>
        </div>

        @if($completed->count() > 0)
            <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto">
                <button wire:click="moveAllPurchasedToInventory"
                        wire:loading.attr="disabled"
                        wire:target="moveAllPurchasedToInventory"
                        class="btn-press text-xs text-[#FCFBF7] font-semibold px-4 py-2.5 rounded-full bg-[#556343] hover:bg-[#445035] transition-all shadow-btn flex items-center gap-1.5 disabled:opacity-60">
                    <span wire:loading.remove wire:target="moveAllPurchasedToInventory">+ Semua Masuk Kulkas ({{ $completed->count() }})</span>
                    <span wire:loading wire:target="moveAllPurchasedToInventory">Memindahkan...</span>
                </button>
                <button wire:click="clearPurchased"
                        wire:confirm="Bersihkan seluruh item yang sudah dibeli?"
                        wire:loading.attr="disabled"
                        wire:target="clearPurchased"
                        class="text-xs text-[#A6443A] hover:bg-[#F0D5D2] font-semibold px-4 py-2.5 rounded-full border border-[#A6443A]/20 bg-[#F7E6E4] transition-all disabled:opacity-60">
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
        <div class="p-4 sm:p-5 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card flex items-center justify-between gap-4">
            <div class="flex-1">
                <div class="flex items-center justify-between text-xs mb-1.5">
                    <span class="font-semibold text-[#2C3026]">Progres Belanja</span>
                    <span class="font-mono font-bold text-[#7D5312]">{{ $completed->count() }} / {{ $totalShop }} item ({{ $shopProgress }}%)</span>
                </div>
                <div class="w-full h-2 rounded-full bg-[#EFE8DC] overflow-hidden border border-[#E2D9C8]">
                    <div class="h-full bg-[#3A5A40] rounded-full transition-all duration-500" style="width: {{ $shopProgress }}%"></div>
                </div>
            </div>
        </div>
    @endif

    {{-- ── 2. Quick Add Bar ──────────────────────────────────────────────── --}}
    <div class="p-4 sm:p-5 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card">
        <form wire:submit="addItem" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <label for="shop-add-name" class="sr-only">Nama bahan belanjaan</label>
                <input id="shop-add-name" type="text" wire:model="name" placeholder="Mau beli apa? (Misal: Bawang Bombay, Telur Ayam...)"
                       class="w-full px-4 py-2.5 text-sm rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] outline-none focus:border-[#556343] placeholder:text-[#5F5E57]" />
                @error('name') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="w-full sm:w-36">
                <label for="shop-add-qty" class="sr-only">Jumlah belanjaan</label>
                <input id="shop-add-qty" type="text" wire:model="quantity" placeholder="Jumlah (1 kg, 2 pack)"
                       class="w-full px-3 py-2.5 text-sm rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] outline-none focus:border-[#556343] placeholder:text-[#5F5E57]" />
                @error('quantity') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="w-full sm:w-48">
                <label for="shop-add-cat" class="sr-only">Kategori belanjaan</label>
                <select id="shop-add-cat" wire:model="category" class="w-full px-3 py-2.5 text-sm rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] outline-none focus:border-[#556343]">
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
                @error('category') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
            </div>

            <button type="submit"
                    wire:loading.attr="disabled"
                    wire:target="addItem"
                    class="btn-press px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold tracking-wide text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] transition-all shadow-btn whitespace-nowrap flex items-center justify-center gap-1.5 disabled:opacity-60">
                <svg class="w-4 h-4 text-[#E8D3B0]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span wire:loading.remove wire:target="addItem">Tambah ke Daftar</span>
                <span wire:loading wire:target="addItem">Menambah...</span>
            </button>
        </form>
    </div>

    {{-- ── 3. List Belanjaan (Dua Bagian: Perlu Dibeli & Sudah Selesai) ──── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Kolom Kiri: Rencana Belanja (Belum Dibeli) --}}
        <div class="space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-[#E5DDD0]">
                <h2 class="font-serif font-bold text-lg text-[#2C3026] flex items-center gap-2">
                    <span>Perlu Dibeli</span>
                    <span class="text-xs font-mono font-bold px-2.5 py-0.5 rounded-full bg-[#F8EFE0] text-[#7D5312]">
                        {{ $pending->count() }}
                    </span>
                </h2>
            </div>

            <div class="space-y-2.5">
                @forelse($pending as $item)
                    <div wire:key="shop-pending-{{ $item->id }}"
                         class="p-4 rounded-2xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-xs hover:border-[#556343]/40 transition-all flex items-center justify-between gap-3 group">

                        <div class="flex items-center gap-2 min-w-0">
                            <button wire:click="toggleItem({{ $item->id }})"
                                    aria-label="Tandai {{ $item->name }} sudah dibeli"
                                    title="Tandai sudah dibeli"
                                    class="min-w-[44px] min-h-[44px] -ml-2 inline-flex items-center justify-center rounded-full shrink-0 hover:bg-[#E6EFE6]/60 transition-colors">
                                <span class="w-6 h-6 rounded-lg border-2 border-[#DDD4C6] group-hover:border-[#556343] flex items-center justify-center transition-colors bg-[#F7F3EB]"></span>
                            </button>
                            <div class="min-w-0">
                                <h3 class="font-bold text-sm text-[#2C3026] truncate">{{ $item->name }}</h3>
                                <span class="text-xs text-[#5A5952]">{{ $item->quantity }} · {{ $item->category }}</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-1 shrink-0">
                            <button wire:click="startEdit({{ $item->id }})"
                                    aria-label="Ubah {{ $item->name }}"
                                    title="Ubah item"
                                    class="p-2.5 min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-full text-[#5A5952] hover:text-[#556343] hover:bg-[#E6EFE6] transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>

                            <button wire:click="deleteItem({{ $item->id }})"
                                    aria-label="Hapus {{ $item->name }}"
                                    title="Hapus"
                                    class="p-2.5 min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-full text-[#5F5E57] hover:text-[#A6443A] hover:bg-[#F7E6E4] transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-[#5F5E57] bg-[#FCFBF7] rounded-2xl border border-[#E5DDD0]">
                        <svg class="w-8 h-8 text-[#556343]/40 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="font-serif text-sm text-[#2C3026]">Belum ada daftar belanjaan baru.</p>
                        <p class="text-xs text-[#5A5952] mt-0.5">Semua kebutuhan dapur telah terbeli!</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Kolom Kanan: Sudah Dibeli (Siap Masuk Kulkas) --}}
        <div class="space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-[#E5DDD0]">
                <h2 class="font-serif font-bold text-lg text-[#5A5952] flex items-center gap-2">
                    <span>Sudah Dibeli</span>
                    <span class="text-xs font-mono font-bold px-2.5 py-0.5 rounded-full bg-[#E6EFE6] text-[#3A5A40]">
                        {{ $completed->count() }}
                    </span>
                </h2>
            </div>

            <div class="space-y-2.5">
                @forelse($completed as $item)
                    <div wire:key="shop-completed-{{ $item->id }}"
                         class="p-4 rounded-2xl bg-[#EFE8DC]/70 border border-[#E2D9C8] transition-all flex flex-wrap sm:flex-nowrap items-center justify-between gap-3">

                        <div class="flex items-center gap-2 min-w-0">
                            <button wire:click="toggleItem({{ $item->id }})"
                                    aria-label="Batalkan status beli {{ $item->name }}"
                                    class="min-w-[44px] min-h-[44px] -ml-2 inline-flex items-center justify-center rounded-full shrink-0 hover:bg-[#E6EFE6]/60 transition-colors">
                                <span class="w-6 h-6 rounded-lg bg-[#3A5A40] border border-[#3A5A40] flex items-center justify-center text-[#FCFBF7] shadow-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </span>
                            </button>
                            <div class="min-w-0">
                                <h3 class="font-medium text-sm text-[#5A5952] line-through truncate">{{ $item->name }}</h3>
                                <span class="text-xs text-[#5F5E57]">{{ $item->quantity }} · Selesai dibeli</span>
                            </div>
                        </div>

                        {{-- Action: Pindahkan ke Stok Kulkas --}}
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button wire:click="moveToInventory({{ $item->id }})"
                                    title="Pindahkan langsung ke inventaris kulkas"
                                    class="btn-press px-3 py-1.5 rounded-full text-xs font-semibold text-[#3A5A40] bg-[#FCFBF7] hover:bg-[#556343] hover:text-[#FCFBF7] border border-[#E5DDD0] transition-all flex items-center gap-1 shadow-xs">
                                <span>+ Masuk Kulkas</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                            <button wire:click="deleteItem({{ $item->id }})"
                                    aria-label="Hapus {{ $item->name }}"
                                    title="Hapus"
                                    class="p-2.5 min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-full text-[#5F5E57] hover:text-[#A6443A] hover:bg-[#F7E6E4] transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-[#5F5E57] bg-[#FCFBF7]/70 rounded-2xl border border-[#EDE5D8]">
                        <p class="text-xs">Centang belanjaan yang telah dibeli untuk memindahkannya ke stok kulkas.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- ── 4. Modal Edit Item Belanja ────────────────────────────────────── --}}
    @if($editingId)
        <x-ui.modal id="shopping-edit-modal"
                    title="Edit Rencana Belanja"
                    closeAction="cancelEdit"
                    maxWidth="max-w-md"
                    headerVariant="light">
            <form wire:submit="updateItem" class="p-6 space-y-4">
                <div>
                    <label for="shop-edit-name" class="block text-xs font-semibold text-[#2C3026] mb-1.5">Nama Barang</label>
                    <input id="shop-edit-name" type="text" wire:model="editName" class="w-full text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                    @error('editName') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="shop-edit-qty" class="block text-xs font-semibold text-[#2C3026] mb-1.5">Jumlah</label>
                        <input id="shop-edit-qty" type="text" wire:model="editQuantity" class="w-full text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                        @error('editQuantity') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="shop-edit-cat" class="block text-xs font-semibold text-[#2C3026] mb-1.5">Kategori</label>
                        <select id="shop-edit-cat" wire:model="editCategory" class="w-full text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                        @error('editCategory') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-[#EDE5D8]">
                    <button type="button" wire:click="cancelEdit" class="px-4 py-2 rounded-full text-xs font-medium text-[#5A5952] hover:bg-[#EFE8DC]">Batal</button>
                    <button type="submit" class="btn-press px-5 py-2 rounded-full text-xs font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] shadow-btn">Simpan Perubahan</button>
                </div>
            </form>
        </x-ui.modal>
    @endif

</div>
