    {{-- ── 5. Modal Potong Stok Parsial / Habiskan ───────────────────────── --}}
    @if($showConsumeModal)
        <x-ui.modal id="dashboard-consume-modal"
                    title="Catat Konsumsi: {{ $consumeItemName }}"
                    closeAction="$set('showConsumeModal', false)"
                    maxWidth="max-w-md"
                    headerVariant="light">
            <form wire:submit="confirmConsume" class="p-6 space-y-4">
                <p class="text-xs text-[#5A5952] leading-relaxed">
                    Stok tersedia saat ini: <strong class="text-[#2C3026] font-mono">{{ $consumeMaxAmount }} {{ $consumeItemUnit }}</strong>. Pilih apakah ingin mengurangi sebagian porsi atau menghabiskan semuanya.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <button type="button"
                            wire:click="$set('consumeMode', 'partial')"
                            class="px-4 py-2.5 rounded-2xl text-xs font-semibold border transition-all text-left {{ $consumeMode === 'partial' ? 'bg-[#E6EFE6] border-[#3A5A40] text-[#3A5A40]' : 'bg-[#F7F3EB] border-[#E5DDD0] text-[#5A5952]' }}">
                        Kurangi Sebagian
                    </button>
                    <button type="button"
                            wire:click="$set('consumeMode', 'all')"
                            class="px-4 py-2.5 rounded-2xl text-xs font-semibold border transition-all text-left {{ $consumeMode === 'all' ? 'bg-[#556343] border-[#556343] text-[#FCFBF7]' : 'bg-[#F7F3EB] border-[#E5DDD0] text-[#5A5952]' }}">
                        Habiskan Semua
                    </button>
                </div>

                @if($consumeMode === 'partial')
                    <div>
                        <label for="dashboard-consume-amount" class="block text-xs font-semibold text-[#2C3026] mb-1.5">
                            Jumlah yang Diolah ({{ $consumeItemUnit }})
                        </label>
                        <input id="dashboard-consume-amount"
                               type="number"
                               step="any"
                               min="0.01"
                               max="{{ $consumeMaxAmount }}"
                               wire:model="consumeAmount"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] outline-none font-mono focus:border-[#556343]" />
                        @error('consumeAmount') <span class="text-[11px] text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                @endif

                <div class="pt-3 flex items-center justify-end gap-2.5 border-t border-[#EDE5D8]">
                    <button type="button" wire:click="$set('showConsumeModal', false)" class="px-4 py-2 rounded-full text-xs font-semibold text-[#5A5952] hover:bg-[#EFE8DC]">
                        Batal
                    </button>
                    <button type="submit" class="btn-press px-5 py-2.5 rounded-full text-xs font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] shadow-btn">
                        Simpan Konsumsi
                    </button>
                </div>
            </form>
        </x-ui.modal>
    @endif
