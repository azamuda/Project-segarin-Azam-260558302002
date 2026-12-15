<div class="space-y-7 max-w-4xl mx-auto">

    {{-- ── 1. Header Profil ────────────────────────────────────────────────── --}}
    <div>
        <div class="flex items-center gap-2.5 mb-2">
            <div class="w-5 h-px bg-[#7D5312]/60"></div>
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#7D5312]">Pengaturan Akun</span>
        </div>
        <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#2C3026] leading-tight">
            Profil Pengguna SegarIn
        </h1>
    </div>

    {{-- ── 2. Kartu Identitas Akun ────────────────────────────────────────── --}}
    <div class="p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card flex flex-col sm:flex-row items-center sm:items-start gap-6">
        <div class="w-20 h-20 rounded-2xl flex items-center justify-center text-2xl font-bold text-[#FCFBF7] uppercase shrink-0 shadow-raised bg-[#556343]">
            {{ substr($user->name, 0, 2) }}
        </div>
        <div class="flex-1 text-center sm:text-left space-y-2">
            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3">
                <h2 class="font-serif text-xl font-bold text-[#2C3026]">{{ $user->name }}</h2>
                <span class="inline-flex self-center sm:self-auto items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider {{ $user->isAdmin() ? 'bg-[#F8EFE0] text-[#7D5312] border border-[#7D5312]/25' : 'bg-[#E6EFE6] text-[#3A5A40] border border-[#3A5A40]/20' }}">
                    Role: {{ strtoupper($user->role) }}
                </span>
            </div>
            <p class="text-xs text-[#5A5952] font-mono">{{ $user->email }}</p>
            <p class="text-xs text-[#5F5E57]">Bergabung sejak {{ $user->created_at->translatedFormat('d F Y') }}</p>

            <div class="grid grid-cols-3 gap-2 sm:gap-3 pt-3 border-t border-[#EDE5D8] max-w-md mx-auto sm:mx-0">
                <div class="text-center sm:text-left min-w-0">
                    <span class="block text-base font-bold text-[#2C3026] font-serif">{{ $totalItems }}</span>
                    <span class="text-xs text-[#5A5952]">Stok Tercatat</span>
                </div>
                <div class="text-center sm:text-left min-w-0">
                    <span class="block text-base font-bold text-[#3A5A40] font-serif">{{ $totalConsumed }}</span>
                    <span class="text-xs text-[#5A5952]">Bahan Diolah</span>
                </div>
                <div class="text-center sm:text-left min-w-0">
                    <span class="block text-base font-bold text-[#A6443A] font-serif">{{ $totalWasted }}</span>
                    <span class="text-xs text-[#5A5952]">Food Waste</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ── 3. Form Ubah Profil & Ubah Password ────────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Form Ubah Data Profil --}}
        <div class="p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card space-y-4">
            <h3 class="font-serif text-base font-bold text-[#2C3026] pb-2 border-b border-[#EDE5D8]">
                Informasi Dasar
            </h3>

            <form wire:submit.prevent="updateProfile" class="space-y-4">
                <div>
                    <label for="profile-name" class="block text-xs font-semibold text-[#2C3026] mb-1.5">Nama Lengkap</label>
                    <input id="profile-name" type="text" wire:model="name" class="w-full text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                    @error('name') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="profile-email" class="block text-xs font-semibold text-[#2C3026] mb-1.5">Alamat Email (Akun)</label>
                    <input id="profile-email" type="email" value="{{ $email }}" disabled class="w-full text-xs rounded-xl bg-[#EFE8DC] border border-[#E2D9C8] px-3.5 py-2.5 text-[#5A5952] cursor-not-allowed">
                    <span class="text-xs text-[#5F5E57] mt-1 block">Email digunakan sebagai identitas login unik.</span>
                </div>

                <button type="submit"
                        wire:loading.attr="disabled"
                        wire:target="updateProfile"
                        class="btn-press px-5 py-2.5 rounded-full text-xs font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] shadow-btn transition-all disabled:opacity-60">
                    <span wire:loading.remove wire:target="updateProfile">Simpan Perubahan Nama</span>
                    <span wire:loading wire:target="updateProfile">Menyimpan...</span>
                </button>
            </form>
        </div>

        {{-- Form Ubah Kata Sandi --}}
        <div class="p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card space-y-4">
            <h3 class="font-serif text-base font-bold text-[#2C3026] pb-2 border-b border-[#EDE5D8]">
                Keamanan &amp; Kata Sandi
            </h3>

            <form wire:submit.prevent="updatePassword" class="space-y-4">
                <div>
                    <label for="profile-current-password" class="block text-xs font-semibold text-[#2C3026] mb-1.5">Kata Sandi Saat Ini</label>
                    <input id="profile-current-password" type="password" wire:model="currentPassword" class="w-full text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                    @error('currentPassword') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="profile-new-password" class="block text-xs font-semibold text-[#2C3026] mb-1.5">Kata Sandi Baru (Min. 8 Karakter)</label>
                    <input id="profile-new-password" type="password" wire:model="newPassword" class="w-full text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                    @error('newPassword') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="profile-new-password-confirm" class="block text-xs font-semibold text-[#2C3026] mb-1.5">Ulangi Kata Sandi Baru</label>
                    <input id="profile-new-password-confirm" type="password" wire:model="newPasswordConfirmation" class="w-full text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                    @error('newPasswordConfirmation') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <button type="submit"
                        wire:loading.attr="disabled"
                        wire:target="updatePassword"
                        class="btn-press px-5 py-2.5 rounded-full text-xs font-semibold text-[#FCFBF7] bg-[#7D5312] hover:bg-[#7E5518] shadow-copper-btn transition-all disabled:opacity-60">
                    <span wire:loading.remove wire:target="updatePassword">Perbarui Kata Sandi</span>
                    <span wire:loading wire:target="updatePassword">Menyimpan...</span>
                </button>
            </form>
        </div>

    </div>

    {{-- ── 4. Preferensi Pengingat Proaktif Kedaluwarsa ────────────────────── --}}
    <div class="p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-[#EDE5D8]">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#556343]">Notifikasi Otomatis</span>
                <h3 class="font-serif text-base font-bold text-[#2C3026]">Pengingat Proaktif Kedaluwarsa</h3>
                <p class="text-xs text-[#5A5952] mt-0.5">
                    Terima ringkasan email harian setiap pukul 07:30 WIB untuk bahan yang mendekati atau melewati kedaluwarsa.
                </p>
            </div>
            <span class="inline-flex self-start sm:self-auto items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $urgentPreviewCount > 0 ? 'bg-[#F8EFE0] text-[#7D5312] border border-[#7D5312]/20' : 'bg-[#E6EFE6] text-[#3A5A40] border border-[#3A5A40]/20' }}">
                {{ $urgentPreviewCount }} bahan dalam pantauan (H-{{ $expiryReminderDays }})
            </span>
        </div>

        <form wire:submit.prevent="updateReminderPreferences" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
                <label for="profile-expiry-enabled" class="flex items-start gap-3 p-3.5 rounded-2xl bg-[#F7F3EB] border border-[#E5DDD0] cursor-pointer">
                    <input id="profile-expiry-enabled" type="checkbox" wire:model="expiryRemindersEnabled"
                           class="mt-0.5 h-4 w-4 rounded border-[#DDD4C6] text-[#556343] focus:ring-[#556343]">
                    <div>
                        <span class="block text-xs font-semibold text-[#2C3026]">Aktifkan pengingat email harian</span>
                        <span class="block text-xs text-[#5A5952] mt-0.5">Kirim ringkasan otomatis bila ada bahan perlu segera diolah.</span>
                    </div>
                </label>

                <div>
                    <label for="profile-expiry-days" class="block text-xs font-semibold text-[#2C3026] mb-1.5">Ingatkan Sebelum Kedaluwarsa</label>
                    <select id="profile-expiry-days" wire:model.live="expiryReminderDays"
                            class="w-full text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                        @foreach($allowedReminderDays as $dayOption)
                            <option value="{{ $dayOption }}">{{ $dayOption }} hari sebelum kedaluwarsa (H-{{ $dayOption }})</option>
                        @endforeach
                    </select>
                    @error('expiryReminderDays') <span class="text-xs text-[#A6443A] mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2">
                <p class="text-xs text-[#5F5E57]">
                    @if($user->last_expiry_reminded_at)
                        Pengingat terakhir dikirim: {{ $user->last_expiry_reminded_at->translatedFormat('d M Y, H:i') }} WIB
                    @else
                        Belum pernah mengirim ringkasan email pengingat.
                    @endif
                </p>

                <div class="flex flex-wrap items-center gap-2.5">
                    <button type="button" wire:click="sendReminderNow" wire:loading.attr="disabled"
                            class="px-4 py-2.5 rounded-full text-xs font-semibold text-[#2C3026] bg-[#EFE8DC] hover:bg-[#E5DDD0] border border-[#E2D9C8] transition-all disabled:opacity-60">
                        <span wire:loading.remove wire:target="sendReminderNow">Kirim Ringkasan Sekarang</span>
                        <span wire:loading wire:target="sendReminderNow">Mengirim...</span>
                    </button>
                    <button type="submit"
                            wire:loading.attr="disabled"
                            wire:target="updateReminderPreferences"
                            class="btn-press px-5 py-2.5 rounded-full text-xs font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] shadow-btn transition-all disabled:opacity-60">
                        <span wire:loading.remove wire:target="updateReminderPreferences">Simpan Preferensi</span>
                        <span wire:loading wire:target="updateReminderPreferences">Menyimpan...</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

</div>
