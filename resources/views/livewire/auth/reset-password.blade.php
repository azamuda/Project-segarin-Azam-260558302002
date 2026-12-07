<div>
    <div class="mb-7 space-y-2">
        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#556343]">KEAMANAN AKUN</p>
        <h1 class="font-serif text-3xl font-semibold tracking-tight text-[#2C3026]">
            Atur Ulang Kata Sandi
        </h1>
        <p class="text-sm leading-relaxed text-[#6B6A62]">
            Buat kata sandi baru minimal 8 karakter untuk mengamankan akun dapur SegarIn Anda.
        </p>
    </div>

    <form wire:submit="resetPassword" class="space-y-4">
        <div>
            <label for="reset-email" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.12em] text-[#2C3026]">
                Alamat Email
            </label>
            <input id="reset-email"
                   type="email"
                   wire:model="email"
                   required
                   autocomplete="email"
                   placeholder="nama@email.com"
                   class="w-full rounded-xl border border-[#DDD4C6] bg-[#FCFBF7] px-4 py-3 text-sm text-[#2C3026] placeholder:text-[#8D8B82] focus:border-[#556343] focus:outline-none focus:ring-2 focus:ring-[#556343]/25" />
            @error('email')
                <p class="mt-1.5 text-xs font-medium text-[#A6443A]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="reset-password" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.12em] text-[#2C3026]">
                Kata Sandi Baru
            </label>
            <input id="reset-password"
                   type="password"
                   wire:model="password"
                   required
                   autocomplete="new-password"
                   placeholder="Minimal 8 karakter"
                   class="w-full rounded-xl border border-[#DDD4C6] bg-[#FCFBF7] px-4 py-3 text-sm text-[#2C3026] placeholder:text-[#8D8B82] focus:border-[#556343] focus:outline-none focus:ring-2 focus:ring-[#556343]/25" />
            @error('password')
                <p class="mt-1.5 text-xs font-medium text-[#A6443A]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="reset-password-confirmation" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.12em] text-[#2C3026]">
                Konfirmasi Kata Sandi Baru
            </label>
            <input id="reset-password-confirmation"
                   type="password"
                   wire:model="password_confirmation"
                   required
                   autocomplete="new-password"
                   placeholder="Ulangi kata sandi baru"
                   class="w-full rounded-xl border border-[#DDD4C6] bg-[#FCFBF7] px-4 py-3 text-sm text-[#2C3026] placeholder:text-[#8D8B82] focus:border-[#556343] focus:outline-none focus:ring-2 focus:ring-[#556343]/25" />
        </div>

        <button type="submit"
                wire:loading.attr="disabled"
                class="btn-press mt-2 flex w-full items-center justify-center gap-2 rounded-full bg-[#556343] px-6 py-3.5 text-sm font-semibold text-[#FCFBF7] shadow-xs hover:bg-[#445035] disabled:opacity-60">
            <span wire:loading.remove wire:target="resetPassword">Simpan Kata Sandi Baru</span>
            <span wire:loading wire:target="resetPassword">Memproses...</span>
            <span aria-hidden="true" wire:loading.remove wire:target="resetPassword">&rarr;</span>
        </button>
    </form>
</div>
