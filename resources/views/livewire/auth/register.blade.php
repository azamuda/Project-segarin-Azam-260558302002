<div>
    <div class="mb-7 space-y-2">
        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#556343]">MULAI GRATIS</p>
        <h1 class="font-serif text-3xl font-semibold tracking-tight text-[#2C3026]">
            Mulai Kelola Dapur Anda
        </h1>
        <p class="text-sm leading-relaxed text-[#5A5952]">
            Buat Akun SegarIn Baru untuk mencatat stok kulkas, memantau masa simpan, dan mengurangi food waste.
        </p>
    </div>

    <form wire:submit="register" class="space-y-4">
        <div>
            <label for="name" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.12em] text-[#2C3026]">
                Nama Lengkap / Keluarga
            </label>
            <input id="name"
                   type="text"
                   wire:model="name"
                   required
                   autofocus
                   autocomplete="name"
                   placeholder="Contoh: Keluarga Pratama"
                   class="w-full rounded-xl border border-[#DDD4C6] bg-[#FCFBF7] px-4 py-3 text-sm text-[#2C3026] placeholder:text-[#5F5E57] focus:border-[#556343] focus:outline-none focus:ring-2 focus:ring-[#556343]/25" />
            @error('name')
                <p class="mt-1.5 text-xs font-medium text-[#A6443A]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.12em] text-[#2C3026]">
                Alamat Email
            </label>
            <input id="email"
                   type="email"
                   wire:model="email"
                   required
                   autocomplete="username"
                   placeholder="nama@email.com"
                   class="w-full rounded-xl border border-[#DDD4C6] bg-[#FCFBF7] px-4 py-3 text-sm text-[#2C3026] placeholder:text-[#5F5E57] focus:border-[#556343] focus:outline-none focus:ring-2 focus:ring-[#556343]/25" />
            @error('email')
                <p class="mt-1.5 text-xs font-medium text-[#A6443A]">{{ $message }}</p>
            @enderror
        </div>

        <div x-data="{ show: false }">
            <label for="password" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.12em] text-[#2C3026]">
                Kata Sandi
            </label>
            <div class="relative">
                <input id="password"
                       :type="show ? 'text' : 'password'"
                       wire:model="password"
                       required
                       autocomplete="new-password"
                       placeholder="Minimal 8 karakter"
                       class="w-full rounded-xl border border-[#DDD4C6] bg-[#FCFBF7] py-3 pl-4 pr-11 text-sm text-[#2C3026] placeholder:text-[#5F5E57] focus:border-[#556343] focus:outline-none focus:ring-2 focus:ring-[#556343]/25" />
                <button type="button"
                        @click="show = ! show"
                        :class="show ? 'text-[#556343]' : 'text-[#5A5952]'"
                        aria-label="Tampilkan atau sembunyikan kata sandi"
                        class="absolute inset-y-0 right-0 flex min-w-[44px] items-center justify-center px-3 hover:text-[#2C3026]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-xs font-medium text-[#A6443A]">{{ $message }}</p>
            @enderror
        </div>

        <div x-data="{ show: false }">
            <label for="password_confirmation" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.12em] text-[#2C3026]">
                Konfirmasi Kata Sandi
            </label>
            <div class="relative">
                <input id="password_confirmation"
                       :type="show ? 'text' : 'password'"
                       wire:model="password_confirmation"
                       required
                       autocomplete="new-password"
                       placeholder="Ulangi kata sandi"
                       class="w-full rounded-xl border border-[#DDD4C6] bg-[#FCFBF7] py-3 pl-4 pr-11 text-sm text-[#2C3026] placeholder:text-[#5F5E57] focus:border-[#556343] focus:outline-none focus:ring-2 focus:ring-[#556343]/25" />
                <button type="button"
                        @click="show = ! show"
                        :class="show ? 'text-[#556343]' : 'text-[#5A5952]'"
                        aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi"
                        class="absolute inset-y-0 right-0 flex min-w-[44px] items-center justify-center px-3 hover:text-[#2C3026]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                </button>
            </div>
            @error('password_confirmation')
                <p class="mt-1.5 text-xs font-medium text-[#A6443A]">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                wire:loading.attr="disabled"
                class="btn-press mt-2 flex w-full items-center justify-center gap-2 rounded-full bg-[#556343] px-6 py-3.5 text-sm font-semibold text-[#FCFBF7] shadow-xs hover:bg-[#445035] disabled:opacity-60">
            <span wire:loading.remove wire:target="register">Buat Akun Sekarang</span>
            <span wire:loading wire:target="register">Mendaftarkan...</span>
            <span aria-hidden="true" wire:loading.remove wire:target="register">&rarr;</span>
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-[#5A5952]">
        Sudah punya akun SegarIn?
        <a href="{{ route('login') }}" wire:navigate class="min-h-[44px] inline-flex items-center px-1 font-semibold text-[#556343] underline decoration-[#556343]/40 underline-offset-4 hover:text-[#39442B]">
            Masuk di Sini
        </a>
    </p>
</div>
