<div class="space-y-6">

    {{-- ── 1. Header & Actions ───────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="w-4 h-px bg-[#7D5312]"></span>
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#7D5312]">Manajemen Persediaan</span>
            </div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#2C3026] leading-tight">
                Inventaris Bahan Dapur
            </h1>
            <p class="text-xs sm:text-sm text-[#5A5952] mt-0.5">
                Catat dan pantau seluruh bahan di kulkas, freezer, maupun rak dapur Anda.
            </p>
        </div>

        <button wire:click="openCreateModal"
                wire:loading.attr="disabled"
                wire:target="openCreateModal"
                class="btn-press px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold tracking-wide text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] flex items-center gap-2 transition-all shadow-btn self-start sm:self-auto disabled:opacity-60">
            <svg class="w-4 h-4 text-[#E8D3B0]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span wire:loading.remove wire:target="openCreateModal">Tambah Stok Bahan</span>
            <span wire:loading wire:target="openCreateModal">Membuka form...</span>
        </button>
    </div>

    {{-- ── 2. Filter & Pencarian Reaktif ─────────────────────────────────── --}}
    <div class="p-4 sm:p-5 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card space-y-3">
        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">

            {{-- Search Input Live Debounce --}}
            <div class="sm:col-span-4 relative">
                <label for="inv-search" class="sr-only">Cari bahan makanan</label>
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#5F5E57]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input id="inv-search"
                       type="text"
                       wire:model.live.debounce.300ms="search"
                       placeholder="Cari sayuran, daging, susu..."
                       class="w-full pl-9 pr-4 py-2.5 text-xs sm:text-sm rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] placeholder:text-[#5F5E57] outline-none focus:border-[#556343] transition-all" />
            </div>

            {{-- Kategori Dropdown --}}
            <div class="sm:col-span-3">
                <label for="inv-filter-category" class="sr-only">Filter kategori</label>
                <select id="inv-filter-category"
                        wire:model.live="category"
                        class="w-full py-2.5 px-3 text-xs sm:text-sm rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] outline-none focus:border-[#556343]">
                    <option value="all">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Lokasi Penyimpanan Dropdown --}}
            <div class="sm:col-span-3">
                <label for="inv-filter-storage" class="sr-only">Filter lokasi penyimpanan</label>
                <select id="inv-filter-storage"
                        wire:model.live="storage"
                        class="w-full py-2.5 px-3 text-xs sm:text-sm rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] outline-none focus:border-[#556343]">
                    <option value="all">Semua Lokasi Simpan</option>
                    @foreach($storageLocations as $loc)
                        <option value="{{ $loc }}">{{ $loc }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Urutkan --}}
            <div class="sm:col-span-2">
                <label for="inv-sort-by" class="sr-only">Urutkan bahan</label>
                <select id="inv-sort-by"
                        wire:model.live="sortBy"
                        class="w-full py-2.5 px-3 text-xs sm:text-sm rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] outline-none focus:border-[#556343]">
                    <option value="expiry_asc">Tercepat Basi</option>
                    <option value="expiry_desc">Terlama Basi</option>
                    <option value="newest">Terbaru</option>
                    <option value="name_asc">Nama A-Z</option>
                </select>
            </div>
        </div>

        {{-- Filter Tabs Status Kondisi --}}
        <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-[#EDE5D8]">
            <div class="flex flex-wrap items-center gap-1.5">
                @foreach([
                    'all' => 'Semua Status',
                    'safe' => 'Kondisi Aman',
                    'expiring_soon' => 'Segera Olah (1-3 Hari)',
                    'expired' => 'Kedaluwarsa'
                ] as $key => $label)
                    <button wire:click="$set('statusFilter', '{{ $key }}')"
                            class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-all {{ $statusFilter === $key ? 'bg-[#556343] text-[#FCFBF7] shadow-xs' : 'text-[#5A5952] hover:text-[#2C3026] bg-[#EFE8DC]' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            @if($hasActiveFilters)
                <button wire:click="resetFilters"
                        class="px-3 py-1.5 rounded-full text-xs font-semibold text-[#7D5312] hover:text-[#2C3026] bg-[#F8EFE0] hover:bg-[#EFE8DC] border border-[#7D5312]/25 whitespace-nowrap transition-all">
                    Reset Filter
                </button>
            @endif
        </div>
    </div>

    {{-- ── 3. Grid Inventaris ────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4" wire:loading.class="opacity-60 transition-opacity">
        @forelse($items as $item)
            @php
                $numericQty = app(\App\Services\FoodInventoryService::class)->parseNumericQuantity((string) $item->quantity);
            @endphp
            <x-ui.food-card :item="$item" :showPrice="true" wireKeyPrefix="inv">
                <x-slot:actions>
                    <div class="flex items-center gap-1">
                        <button wire:click="addToShoppingList({{ $item->id }})"
                                aria-label="Tambah {{ $item->name }} ke Daftar Belanja"
                                title="Tambah ke Daftar Belanja"
                                class="p-2.5 min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-full text-[#5A5952] hover:text-[#7D5312] hover:bg-[#F8EFE0] transition-colors">
                            🛒
                        </button>

                        <button wire:click="openEditModal({{ $item->id }})"
                                aria-label="Edit {{ $item->name }}"
                                title="Edit"
                                class="p-2.5 min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-full text-[#5A5952] hover:text-[#556343] hover:bg-[#E6EFE6] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </button>

                        <button wire:click="deleteItem({{ $item->id }})"
                                wire:confirm="Yakin ingin menghapus bahan ini dari inventaris?"
                                aria-label="Hapus permanen {{ $item->name }}"
                                title="Hapus Permanen"
                                class="p-2.5 min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-full text-[#5F5E57] hover:text-[#A6443A] hover:bg-[#F7E6E4] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>

                    <div class="flex items-center gap-1.5 flex-wrap">
                        @if($numericQty !== null && $numericQty > 1)
                            <button wire:click="openConsumeModal({{ $item->id }})"
                                    title="Kurangi sebagian stok"
                                    class="px-2.5 py-1.5 rounded-full text-xs font-semibold text-[#556343] bg-[#EFE8DC] hover:bg-[#E2D9C8] transition-all">
                                Sebagian
                            </button>
                        @endif

                        <button wire:click="markAsConsumed({{ $item->id }})"
                                title="Tandai Sukses Diolah"
                                class="btn-press px-3 py-1.5 rounded-full text-xs font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] transition-all inline-flex items-center gap-1 shadow-xs">
                            <span>Diolah</span>
                            <svg class="w-3 h-3 text-[#E8D3B0]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </button>

                        <button wire:click="markAsWasted({{ $item->id }})"
                                wire:confirm="Catat bahan ini sebagai food waste (dibuang karena rusak/basi)?"
                                title="Catat Sebagai Food Waste"
                                class="px-2.5 py-1.5 rounded-full text-xs font-semibold text-[#A6443A] bg-[#F7E6E4] hover:bg-[#F0D5D2] border border-[#A6443A]/20 transition-all inline-flex items-center gap-1">
                            <span>Buang</span>
                        </button>
                    </div>
                </x-slot:actions>
            </x-ui.food-card>
        @empty
            <div class="col-span-full py-16 text-center text-[#5F5E57] bg-[#FCFBF7] rounded-3xl border border-[#E5DDD0]">
                <svg class="w-12 h-12 text-[#556343]/40 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <p class="font-serif text-lg text-[#2C3026]">Belum ada bahan makanan yang sesuai kriteria.</p>
                <p class="text-xs text-[#5A5952] mt-1">Coba sesuaikan kata kunci pencarian atau tambahkan stok baru.</p>
                <button wire:click="openCreateModal" class="mt-4 px-5 py-2.5 bg-[#556343] text-[#FCFBF7] rounded-full text-xs font-semibold shadow-btn">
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
        <x-ui.modal id="inventory-item-modal"
                    :title="$editingId ? 'Edit Bahan Persediaan' : 'Tambah Bahan Persediaan Baru'"
                    closeAction="$set('showModal', false)">
            <form wire:submit="saveItem"
                  x-data="{
                      categoryStorageMap: @js($categoryDefaultStorageMap),
                      localPreviewUrl: null,
                      localFileName: '',
                      photoUploading: false,
                      photoUploaded: false,
                      uploadProgress: 0,
                      uploadError: '',
                      syncDefaultStorage(category) {
                          if ($wire.editingId) return;
                          if (Object.prototype.hasOwnProperty.call(this.categoryStorageMap, category)) {
                              $wire.itemStorage = this.categoryStorageMap[category];
                          }
                      },
                      applyExpiryPreset(days) {
                          const raw = ($wire.purchaseDate || '').trim();
                          let base = raw ? new Date(raw + 'T00:00:00') : new Date();
                          if (Number.isNaN(base.getTime())) {
                              base = new Date();
                          }
                          base.setDate(base.getDate() + days);
                          const y = base.getFullYear();
                          const m = String(base.getMonth() + 1).padStart(2, '0');
                          const d = String(base.getDate()).padStart(2, '0');
                          $wire.expiryDate = `${y}-${m}-${d}`;
                      },
                      destroy() {
                          this.revokeLocalPreview();
                      },
                      revokeLocalPreview() {
                          if (this.localPreviewUrl) {
                              URL.revokeObjectURL(this.localPreviewUrl);
                              this.localPreviewUrl = null;
                          }
                      },
                      async compressPhoto(file, maxDim = 1280, quality = 0.82, forceJpeg = false) {
                          if (!forceJpeg && file.size <= 600 * 1024) {
                              return file;
                          }
                          try {
                              const bitmap = await new Promise((resolve, reject) => {
                                  const img = new Image();
                                  const tempUrl = URL.createObjectURL(file);
                                  img.onload = () => {
                                      URL.revokeObjectURL(tempUrl);
                                      resolve(img);
                                  };
                                  img.onerror = () => {
                                      URL.revokeObjectURL(tempUrl);
                                      reject(new Error('Gagal membaca gambar'));
                                  };
                                  img.src = tempUrl;
                              });
                              let width = bitmap.naturalWidth || bitmap.width;
                              let height = bitmap.naturalHeight || bitmap.height;
                              if (width > maxDim || height > maxDim) {
                                  const ratio = Math.min(maxDim / width, maxDim / height);
                                  width = Math.max(1, Math.round(width * ratio));
                                  height = Math.max(1, Math.round(height * ratio));
                              }
                              const canvas = document.createElement('canvas');
                              canvas.width = width;
                              canvas.height = height;
                              const ctx = canvas.getContext('2d');
                              if (!ctx) return file;
                              ctx.drawImage(bitmap, 0, 0, width, height);
                              const targetMime = forceJpeg ? 'image/jpeg' : (file.type === 'image/png' ? 'image/webp' : 'image/jpeg');
                              const blob = await new Promise((resolve) => canvas.toBlob(resolve, targetMime, quality));
                              if (!blob || blob.size >= file.size) {
                                  return file;
                              }
                              const actualMime = blob.type || targetMime;
                              const targetExt = actualMime === 'image/webp' ? 'webp' : (actualMime === 'image/png' ? 'png' : 'jpg');
                              const baseName = (file.name || 'foto-bahan').replace(/\.[^.]+$/, '');
                              return new File([blob], `${baseName}.${targetExt}`, { type: actualMime, lastModified: Date.now() });
                          } catch (e) {
                              return file;
                          }
                      },
                      async handlePhotoSelect(event) {
                          const file = event.target?.files?.[0];
                          this.uploadError = '';
                          this.photoUploaded = false;
                          this.uploadProgress = 0;

                          if (this.photoUploading && typeof $wire.cancelUpload === 'function') {
                              $wire.cancelUpload('photo');
                              this.photoUploading = false;
                          }

                          if (!file) {
                              return;
                          }

                          const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
                          if (file.type && !allowedTypes.includes(file.type)) {
                              this.uploadError = 'Format foto harus JPG, PNG, atau WebP.';
                              if (this.$refs.photoInput) this.$refs.photoInput.value = '';
                              return;
                          }

                          this.revokeLocalPreview();
                          this.localPreviewUrl = URL.createObjectURL(file);
                          this.localFileName = file.name;
                          this.photoUploading = true;

                          let fileToUpload = await this.compressPhoto(file);
                          if (fileToUpload.size > 2 * 1024 * 1024) {
                              fileToUpload = await this.compressPhoto(file, 960, 0.70, true);
                          }

                          if (fileToUpload.size > 2 * 1024 * 1024) {
                              this.photoUploading = false;
                              this.revokeLocalPreview();
                              this.localFileName = '';
                              if (this.$refs.photoInput) this.$refs.photoInput.value = '';
                              this.uploadError = 'Ukuran foto masih melebihi 2 MB setelah kompresi. Pilih foto yang lebih kecil.';
                              return;
                          }

                          $wire.upload(
                              'photo',
                              fileToUpload,
                              () => {
                                  this.photoUploading = false;
                                  this.photoUploaded = true;
                                  this.uploadProgress = 100;
                              },
                              () => {
                                  this.photoUploading = false;
                                  this.photoUploaded = false;
                                  this.uploadProgress = 0;
                                  this.uploadError = 'Gagal mengunggah foto ke server. Periksa koneksi lalu coba pilih ulang.';
                              },
                              (progressEvent) => {
                                  this.uploadProgress = progressEvent?.detail?.progress ?? 0;
                              },
                              () => {
                                  this.photoUploading = false;
                              }
                          );
                      },
                      clearSelectedPhoto() {
                          if (this.photoUploading && typeof $wire.cancelUpload === 'function') {
                              $wire.cancelUpload('photo');
                          }
                          this.revokeLocalPreview();
                          this.localFileName = '';
                          this.photoUploading = false;
                          this.photoUploaded = false;
                          this.uploadProgress = 0;
                          this.uploadError = '';
                          if (this.$refs.photoInput) {
                              this.$refs.photoInput.value = '';
                          }
                          $wire.removePhoto();
                      }
                  }"
                  class="p-4 sm:p-6 space-y-4">
                {{-- Nama Bahan --}}
                <div>
                    <label for="inv-name" class="block text-xs font-semibold uppercase tracking-wider text-[#5A5952] mb-1.5">
                        Nama Bahan Makanan <span class="text-[#A6443A]">*</span>
                    </label>
                    <input id="inv-name" type="text" wire:model="name" placeholder="Misal: Bayam Hijau Organik, Daging Sapi..."
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] outline-none focus:border-[#556343]" />
                    @error('name') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                </div>

                {{-- Upload Foto Opsional --}}
                <div>
                    <label for="inv-photo" class="block text-xs font-semibold uppercase tracking-wider text-[#5A5952] mb-1.5">
                        Foto Barang (Opsional)
                    </label>
                    <input id="inv-photo"
                           x-ref="photoInput"
                           type="file"
                           accept="image/jpeg,image/png,image/webp"
                           @change="handlePhotoSelect($event)"
                           class="w-full text-xs text-[#5A5952] file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#556343] file:text-[#FCFBF7] hover:file:bg-[#445035] cursor-pointer" />

                    <div x-show="photoUploading" x-cloak class="mt-2 space-y-1">
                        <div class="flex items-center justify-between text-xs text-[#7D5312] font-medium">
                            <span>Mengunggah foto ke server...</span>
                            <span class="font-mono" x-text="uploadProgress + '%'"></span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-[#EFE8DC] overflow-hidden border border-[#E2D9C8]">
                            <div class="h-full bg-[#556343] rounded-full transition-all duration-150" :style="`width: ${uploadProgress}%`"></div>
                        </div>
                    </div>

                    <p x-show="uploadError !== ''" x-text="uploadError" x-cloak class="text-xs text-[#A6443A] mt-1.5 font-medium"></p>
                    @error('photo') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror

                    {{-- Pratinjau Instan Klien --}}
                    <div x-show="localPreviewUrl !== null" x-cloak class="mt-2.5 flex items-center gap-3 p-2.5 rounded-2xl bg-[#F7F3EB] border border-[#E5DDD0]">
                        <img :src="localPreviewUrl" alt="Pratinjau foto" class="w-16 h-16 rounded-xl object-cover border border-[#DDD4C6] shrink-0">
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold truncate" :class="photoUploaded ? 'text-[#3A5A40]' : 'text-[#7D5312]'">
                                <span x-show="photoUploaded">✓ Foto siap disimpan:</span>
                                <span x-show="!photoUploaded && photoUploading">Memproses:</span>
                                <span x-show="!photoUploaded && !photoUploading">Dipilih:</span>
                                <span x-text="localFileName"></span>
                            </p>
                            <button type="button" @click="clearSelectedPhoto()" class="text-xs text-[#A6443A] hover:underline mt-0.5 font-medium">
                                Hapus foto
                            </button>
                        </div>
                    </div>

                    @if($photo && method_exists($photo, 'isPreviewable') && $photo->isPreviewable())
                        <div x-show="localPreviewUrl === null" class="mt-2.5 flex items-center gap-3 p-2.5 rounded-2xl bg-[#F7F3EB] border border-[#E5DDD0]">
                            <img src="{{ $photo->temporaryUrl() }}" alt="Preview" class="w-16 h-16 rounded-xl object-cover border border-[#DDD4C6] shrink-0">
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-[#3A5A40] font-medium truncate">✓ {{ $photo->getClientOriginalName() }}</p>
                                <button type="button" @click="clearSelectedPhoto()" class="text-xs text-[#A6443A] hover:underline mt-0.5 font-medium">Hapus foto</button>
                            </div>
                        </div>
                    @elseif($photo)
                        <div x-show="localPreviewUrl === null" class="mt-2 flex items-center gap-3 rounded-xl border border-[#A6443A]/20 bg-[#F7E6E4] px-3 py-2">
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-[#A6443A] font-medium truncate">Berkas {{ $photo->getClientOriginalName() }} tidak mendukung pratinjau gambar.</p>
                                <button type="button" @click="clearSelectedPhoto()" class="text-xs text-[#A6443A] hover:underline mt-0.5">Hapus berkas</button>
                            </div>
                        </div>
                    @elseif($existingPhotoUrl)
                        <div x-show="localPreviewUrl === null" class="mt-2.5 flex items-center gap-3 p-2.5 rounded-2xl bg-[#F7F3EB] border border-[#E5DDD0]">
                            <img src="{{ $existingPhotoUrl }}" alt="Foto tersimpan" class="w-16 h-16 rounded-xl object-cover border border-[#DDD4C6] shrink-0">
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-[#5A5952] font-medium">Foto saat ini tersimpan di server.</p>
                                <button type="button" @click="clearSelectedPhoto()" class="text-xs text-[#A6443A] hover:underline mt-0.5 font-medium">Hapus foto</button>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Kategori & Tempat Penyimpanan --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="inv-category" class="block text-xs font-semibold uppercase tracking-wider text-[#5A5952] mb-1.5">Kategori</label>
                        <select id="inv-category"
                                wire:model="itemCategory"
                                @change="syncDefaultStorage($event.target.value)"
                                class="w-full px-3 py-2.5 text-sm rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] outline-none focus:border-[#556343]">
                            @foreach($categories as $cat) <option value="{{ $cat }}">{{ $cat }}</option> @endforeach
                        </select>
                        @error('itemCategory') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="inv-storage" class="block text-xs font-semibold uppercase tracking-wider text-[#5A5952] mb-1.5">Lokasi Simpan</label>
                        <select id="inv-storage" wire:model="itemStorage" class="w-full px-3 py-2.5 text-sm rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] outline-none focus:border-[#556343]">
                            @foreach($storageLocations as $loc) <option value="{{ $loc }}">{{ $loc }}</option> @endforeach
                        </select>
                        @error('itemStorage') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Jumlah & Satuan --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="inv-quantity" class="block text-xs font-semibold uppercase tracking-wider text-[#5A5952] mb-1.5">
                            Jumlah <span class="text-[#A6443A]">*</span>
                        </label>
                        <input id="inv-quantity" type="number" step="any" min="0.01" wire:model="quantity" placeholder="Misal: 500, 2, 1.5"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] outline-none font-mono focus:border-[#556343]" />
                        @error('quantity') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="inv-unit" class="block text-xs font-semibold uppercase tracking-wider text-[#5A5952] mb-1.5">
                            Satuan <span class="text-[#A6443A]">*</span>
                        </label>
                        <input id="inv-unit" type="text" wire:model="unit" placeholder="gram, ikat, liter, pcs"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] outline-none focus:border-[#556343]" />
                        @error('unit') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Harga Beli & Tanggal Pembelian --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="inv-price" class="block text-xs font-semibold uppercase tracking-wider text-[#5A5952] mb-1.5">Harga Beli (Rp)</label>
                        <input id="inv-price" type="number" min="0" step="any" wire:model="purchasePrice" placeholder="0"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] outline-none font-mono focus:border-[#556343]" />
                        @error('purchasePrice') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="inv-purchase-date" class="block text-xs font-semibold uppercase tracking-wider text-[#5A5952] mb-1.5">Tanggal Pembelian</label>
                        <input id="inv-purchase-date" type="date" wire:model="purchaseDate"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] outline-none focus:border-[#556343]" />
                        @error('purchaseDate') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Tanggal Kedaluwarsa --}}
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                        <label for="inv-expiry-date" class="block text-xs font-semibold uppercase tracking-wider text-[#5A5952]">
                            Estimasi Tanggal Kedaluwarsa <span class="text-[#A6443A]">*</span>
                        </label>
                        <div class="flex flex-wrap items-center gap-1">
                            @foreach([3 => '+3h', 7 => '+7h', 14 => '+14h', 30 => '+30h'] as $days => $label)
                                <button type="button" @click="applyExpiryPreset({{ $days }})"
                                        class="px-2 py-0.5 rounded-full text-xs font-semibold bg-[#EFE8DC] hover:bg-[#556343] hover:text-[#FCFBF7] border border-[#E2D9C8] transition-colors">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                    <input id="inv-expiry-date" type="date" wire:model="expiryDate"
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] outline-none focus:border-[#556343]" />
                    @error('expiryDate') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                </div>

                {{-- Catatan Opsional --}}
                <div>
                    <label for="inv-notes" class="block text-xs font-semibold uppercase tracking-wider text-[#5A5952] mb-1.5">Catatan Tambahan (Opsional)</label>
                    <input id="inv-notes" type="text" wire:model="notes" placeholder="Misal: Beli di pasar induk, baru dibuka..."
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] outline-none focus:border-[#556343]" />
                    @error('notes') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                </div>

                {{-- Submit Footer --}}
                <div class="pt-4 flex items-center justify-end gap-3 border-t border-[#EDE5D8]">
                    <button type="button" wire:click="$set('showModal', false)"
                            class="px-4 py-2 rounded-full text-xs font-semibold text-[#5A5952] hover:text-[#2C3026]">
                        Batal
                    </button>
                    <button type="submit"
                            wire:loading.attr="disabled"
                            wire:target="saveItem"
                            :disabled="photoUploading"
                            class="px-5 py-2.5 rounded-full text-xs font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] shadow-btn btn-press disabled:opacity-60">
                        <span x-show="photoUploading" x-cloak>Mengunggah foto...</span>
                        <span x-show="!photoUploading">
                            <span wire:loading.remove wire:target="saveItem">Simpan ke Inventaris</span>
                            <span wire:loading wire:target="saveItem">Menyimpan...</span>
                        </span>
                    </button>
                </div>
            </form>
        </x-ui.modal>
    @endif

    {{-- ── 5. Modal Potong Stok Parsial / Habiskan ───────────────────────── --}}
    @if($showConsumeModal)
        <x-ui.modal id="inventory-consume-modal"
                    title="Catat Konsumsi: {{ $consumeItemName }}"
                    closeAction="$set('showConsumeModal', false)"
                    maxWidth="max-w-md"
                    headerVariant="light">
            <form wire:submit="confirmConsume"
                  x-data="{ mode: $wire.entangle('consumeMode') }"
                  class="p-4 sm:p-6 space-y-4">
                <p class="text-xs text-[#5A5952] leading-relaxed">
                    Stok tersedia saat ini: <strong class="text-[#2C3026] font-mono">{{ $consumeMaxAmount }} {{ $consumeItemUnit }}</strong>. Pilih apakah ingin mengurangi sebagian porsi atau menghabiskan semuanya.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <button type="button"
                            @click="mode = 'partial'"
                            :class="mode === 'partial' ? 'bg-[#E6EFE6] border-[#3A5A40] text-[#3A5A40]' : 'bg-[#F7F3EB] border-[#E5DDD0] text-[#5A5952]'"
                            class="px-4 py-2.5 rounded-2xl text-xs font-semibold border transition-all text-left">
                        Kurangi Sebagian
                    </button>
                    <button type="button"
                            @click="mode = 'all'"
                            :class="mode === 'all' ? 'bg-[#556343] border-[#556343] text-[#FCFBF7]' : 'bg-[#F7F3EB] border-[#E5DDD0] text-[#5A5952]'"
                            class="px-4 py-2.5 rounded-2xl text-xs font-semibold border transition-all text-left">
                        Habiskan Semua
                    </button>
                </div>

                <div x-show="mode === 'partial'">
                    <label for="consume-amount" class="block text-xs font-semibold text-[#2C3026] mb-1.5">
                        Jumlah yang Diolah ({{ $consumeItemUnit }})
                    </label>
                    <input id="consume-amount"
                           type="number"
                           step="any"
                           min="0.01"
                           max="{{ $consumeMaxAmount }}"
                           wire:model="consumeAmount"
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] outline-none font-mono focus:border-[#556343]" />
                    @error('consumeAmount') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="pt-3 flex items-center justify-end gap-2.5 border-t border-[#EDE5D8]">
                    <button type="button" wire:click="$set('showConsumeModal', false)" class="px-4 py-2 rounded-full text-xs font-semibold text-[#5A5952] hover:bg-[#EFE8DC]">
                        Batal
                    </button>
                    <button type="submit"
                            wire:loading.attr="disabled"
                            wire:target="confirmConsume"
                            class="btn-press px-5 py-2.5 rounded-full text-xs font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] shadow-btn disabled:opacity-60">
                        <span wire:loading.remove wire:target="confirmConsume">Simpan Konsumsi</span>
                        <span wire:loading wire:target="confirmConsume">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </x-ui.modal>
    @endif
</div>
