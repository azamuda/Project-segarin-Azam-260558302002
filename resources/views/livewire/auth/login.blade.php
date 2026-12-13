<div>
    <div class="mb-7 space-y-2">
        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#556343]">PORTAL SEGARIN</p>
        <h1 class="font-serif text-3xl font-semibold tracking-tight text-[#2C3026]">
            Selamat Datang Kembali
        </h1>
        <p class="text-sm leading-relaxed text-[#5A5952]">
            Masuk ke Akun Anda untuk memantau persediaan dapur &mdash; Jangan sampai basi sebelum dimakan.
        </p>
    </div>

    <form wire:submit="authenticate" class="space-y-4">
        <div>
            <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.12em] text-[#2C3026]">
                Alamat Email
            </label>
            <input id="email"
                   type="email"
                   wire:model="email"
                   required
                   autofocus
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
                       autocomplete="current-password"
                       placeholder="Masukkan kata sandi"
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

        <div class="flex items-center justify-between gap-2 pt-1">
            <label for="remember" class="min-h-[44px] inline-flex items-center gap-2 text-xs font-medium text-[#5A5952] cursor-pointer">
                <input id="remember"
                       type="checkbox"
                       wire:model="remember"
                       class="h-4 w-4 rounded border-[#DDD4C6] text-[#556343] focus:ring-[#556343]/30" />
                <span>Ingat saya di perangkat ini</span>
            </label>
            <a href="{{ route('password.request') }}" wire:navigate class="min-h-[44px] inline-flex items-center px-1 text-xs font-semibold text-[#556343] underline decoration-[#556343]/40 underline-offset-4 hover:text-[#39442B]">
                Lupa kata sandi?
            </a>
        </div>

        <button id="login-submit-btn"
                type="submit"
                wire:loading.attr="disabled"
                class="btn-press mt-2 flex min-h-[44px] w-full items-center justify-center gap-2 rounded-full bg-[#556343] px-6 py-3.5 text-sm font-semibold text-[#FCFBF7] shadow-xs hover:bg-[#445035] disabled:opacity-60">
            <span wire:loading.remove wire:target="authenticate">Masuk ke SegarIn</span>
            <span wire:loading wire:target="authenticate">Memproses...</span>
            <span aria-hidden="true" wire:loading.remove wire:target="authenticate">&rarr;</span>
        </button>
    </form>

    @if(app()->environment(['local', 'staging']))
        {{-- Demo Quick-Fill --}}
        <div class="mt-6 border-t border-[#EFE8DC] pt-5">
            <p class="mb-2.5 text-[11px] font-semibold uppercase tracking-[0.16em] text-[#5A5952]">
                Akses Uji Coba Cepat
            </p>
            <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                <button type="button"
                        wire:click="fillDemo('demo@segarin.id', 'Akun Keluarga')"
                        class="min-h-[44px] rounded-2xl border border-[#E2D9C8] bg-[#EFE8DC] px-3.5 py-2.5 text-left transition-colors hover:border-[#556343]/50 hover:bg-[#E6EFE6]/70">
                    <span class="block text-xs font-bold text-[#2C3026]">Demo User</span>
                    <span class="block text-[11px] text-[#5A5952]">demo@segarin.id</span>
                </button>
                <button type="button"
                        wire:click="fillDemo('admin@segarin.id', 'Akun Admin')"
                        class="min-h-[44px] rounded-2xl border border-[#E2D9C8] bg-[#EFE8DC] px-3.5 py-2.5 text-left transition-colors hover:border-[#556343]/50 hover:bg-[#E6EFE6]/70">
                    <span class="block text-xs font-bold text-[#2C3026]">Demo Admin</span>
                    <span class="block text-[11px] text-[#5A5952]">admin@segarin.id</span>
                </button>
            </div>
            @if ($demoNotice)
                <p id="demo-filled-notice" class="mt-2.5 rounded-xl bg-[#E6EFE6] px-3 py-2 text-xs font-medium text-[#3A5A40]">
                    {{ $demoNotice }}
                </p>
            @endif
        </div>
    @endif

    <p class="mt-6 text-center text-sm text-[#5A5952]">
        Belum punya akun dapur?
        <a href="{{ route('register') }}" wire:navigate class="min-h-[44px] inline-flex items-center px-1 font-semibold text-[#556343] underline decoration-[#556343]/40 underline-offset-4 hover:text-[#39442B]">
            Daftar Sekarang
        </a>
    </p>
</div>
