<div class="space-y-7 max-w-4xl mx-auto">

    {{-- ── 1. Header Profil ────────────────────────────────────────────────── --}}
    <div class="flex items-center gap-2.5 mb-2">
        <div class="w-5 h-px bg-copper/50"></div>
        <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-copper/70">Pengaturan Akun</span>
    </div>
    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-forest leading-tight">
        Profil Pengguna SegarIn
    </h2>

    {{-- ── 2. Kartu Identitas Akun ────────────────────────────────────────── --}}
    <div class="p-6 rounded-2xl bg-parchment border border-line shadow-card flex flex-col sm:flex-row items-center sm:items-start gap-6">
        <div class="w-20 h-20 rounded-2xl flex items-center justify-center text-2xl font-bold text-parchment uppercase flex-shrink-0 shadow-raised"
             style="background: linear-gradient(135deg, var(--color-forest), var(--color-sage));">
            {{ substr($user->name, 0, 2) }}
        </div>
        <div class="flex-1 text-center sm:text-left space-y-2">
            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3">
                <h3 class="font-serif text-xl font-bold text-forest">{{ $user->name }}</h3>
                <span class="inline-flex self-center sm:self-auto items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $user->isAdmin() ? 'bg-amber-100 text-amber-900 border border-amber-300' : 'bg-emerald-100 text-emerald-900 border border-emerald-300' }}">
                    Role: {{ strtoupper($user->role) }}
                </span>
            </div>
            <p class="text-xs text-ink-muted font-mono">{{ $user->email }}</p>
            <p class="text-[11px] text-ink-faint">Bergabung sejak {{ $user->created_at->translatedFormat('d F Y') }}</p>

            <div class="grid grid-cols-3 gap-3 pt-3 border-t border-line-subtle max-w-md">
                <div class="text-center sm:text-left">
                    <span class="block text-base font-bold text-forest font-serif">{{ $totalItems }}</span>
                    <span class="text-[10px] text-ink-muted">Stok Tercatat</span>
                </div>
                <div class="text-center sm:text-left">
                    <span class="block text-base font-bold text-emerald-700 font-serif">{{ $totalConsumed }}</span>
                    <span class="text-[10px] text-ink-muted">Bahan Diolah</span>
                </div>
                <div class="text-center sm:text-left">
                    <span class="block text-base font-bold text-rose-700 font-serif">{{ $totalWasted }}</span>
                    <span class="text-[10px] text-ink-muted">Food Waste</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ── 3. Form Ubah Profil & Ubah Password ────────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Form Ubah Data Profil --}}
        <div class="p-6 rounded-2xl bg-parchment border border-line shadow-card space-y-4">
            <h4 class="font-serif text-base font-bold text-forest pb-2 border-b border-line-subtle">
                Informasi Dasar
            </h4>

            <form wire:submit.prevent="updateProfile" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Nama Lengkap</label>
                    <input type="text" wire:model="name" class="w-full text-xs rounded-xl bg-linen border border-line px-3 py-2.5">
                    @error('name') <span class="text-[10px] text-rose-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Alamat Email (Akun)</label>
                    <input type="email" value="{{ $email }}" disabled class="w-full text-xs rounded-xl bg-linen-warm border border-line px-3 py-2.5 text-ink-muted cursor-not-allowed">
                    <span class="text-[10px] text-ink-faint">Email digunakan sebagai identitas login unik.</span>
                </div>

                <button type="submit" class="btn-press px-5 py-2.5 rounded-xl text-xs font-semibold text-parchment bg-forest hover:bg-forest-light transition-all">
                    Simpan Perubahan Nama
                </button>
            </form>
        </div>

        {{-- Form Ubah Kata Sandi --}}
        <div class="p-6 rounded-2xl bg-parchment border border-line shadow-card space-y-4">
            <h4 class="font-serif text-base font-bold text-forest pb-2 border-b border-line-subtle">
                Keamanan & Kata Sandi
            </h4>

            <form wire:submit.prevent="updatePassword" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Kata Sandi Saat Ini</label>
                    <input type="password" wire:model="currentPassword" class="w-full text-xs rounded-xl bg-linen border border-line px-3 py-2.5">
                    @error('currentPassword') <span class="text-[10px] text-rose-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Kata Sandi Baru (Min. 8 Karakter)</label>
                    <input type="password" wire:model="newPassword" class="w-full text-xs rounded-xl bg-linen border border-line px-3 py-2.5">
                    @error('newPassword') <span class="text-[10px] text-rose-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Ulangi Kata Sandi Baru</label>
                    <input type="password" wire:model="newPasswordConfirmation" class="w-full text-xs rounded-xl bg-linen border border-line px-3 py-2.5">
                    @error('newPasswordConfirmation') <span class="text-[10px] text-rose-500">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="btn-press px-5 py-2.5 rounded-xl text-xs font-semibold text-parchment bg-copper-dark hover:bg-copper transition-all">
                    Perbarui Kata Sandi
                </button>
            </form>
        </div>

    </div>

</div>
