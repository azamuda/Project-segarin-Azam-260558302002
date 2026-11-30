<x-layouts.guest title="Daftar Akun - SegarIn">
    <div class="mb-7 space-y-2">
        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#556343]">MULAI GRATIS</p>
        <h1 class="font-serif text-3xl font-semibold tracking-tight text-[#2C3026]">
            Mulai Kelola Dapur Anda
        </h1>
        <p class="text-sm leading-relaxed text-[#6B6A62]">
            Buat Akun SegarIn Baru untuk mencatat stok kulkas, memantau masa simpan, dan mengurangi food waste.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.12em] text-[#2C3026]">
                Nama Lengkap / Keluarga
            </label>
            <input id="name"
                   type="text"
                   name="name"
                   value="{{ old('name') }}"
                   required
                   autofocus
                   autocomplete="name"
                   placeholder="Contoh: Keluarga Pratama"
                   class="w-full rounded-xl border border-[#DDD4C6] bg-[#FCFBF7] px-4 py-3 text-sm text-[#2C3026] placeholder:text-[#8D8B82] focus:border-[#556343] focus:outline-none focus:ring-2 focus:ring-[#556343]/25" />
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
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autocomplete="username"
                   placeholder="nama@email.com"
                   class="w-full rounded-xl border border-[#DDD4C6] bg-[#FCFBF7] px-4 py-3 text-sm text-[#2C3026] placeholder:text-[#8D8B82] focus:border-[#556343] focus:outline-none focus:ring-2 focus:ring-[#556343]/25" />
            @error('email')
                <p class="mt-1.5 text-xs font-medium text-[#A6443A]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.12em] text-[#2C3026]">
                Kata Sandi
            </label>
            <div class="relative">
                <input id="password"
                       type="password"
                       name="password"
                       required
                       autocomplete="new-password"
                       placeholder="Minimal 8 karakter"
                       class="w-full rounded-xl border border-[#DDD4C6] bg-[#FCFBF7] py-3 pl-4 pr-11 text-sm text-[#2C3026] placeholder:text-[#8D8B82] focus:border-[#556343] focus:outline-none focus:ring-2 focus:ring-[#556343]/25" />
                <button type="button"
                        onclick="toggleRegPassword('password', this)"
                        aria-label="Tampilkan atau sembunyikan kata sandi"
                        class="absolute inset-y-0 right-0 flex items-center px-3.5 text-[#6B6A62] hover:text-[#2C3026]">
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

        <div>
            <label for="password_confirmation" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.12em] text-[#2C3026]">
                Konfirmasi Kata Sandi
            </label>
            <div class="relative">
                <input id="password_confirmation"
                       type="password"
                       name="password_confirmation"
                       required
                       autocomplete="new-password"
                       placeholder="Ulangi kata sandi"
                       class="w-full rounded-xl border border-[#DDD4C6] bg-[#FCFBF7] py-3 pl-4 pr-11 text-sm text-[#2C3026] placeholder:text-[#8D8B82] focus:border-[#556343] focus:outline-none focus:ring-2 focus:ring-[#556343]/25" />
                <button type="button"
                        onclick="toggleRegPassword('password_confirmation', this)"
                        aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi"
                        class="absolute inset-y-0 right-0 flex items-center px-3.5 text-[#6B6A62] hover:text-[#2C3026]">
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
                class="btn-press mt-2 flex w-full items-center justify-center gap-2 rounded-full bg-[#556343] px-6 py-3.5 text-sm font-semibold text-[#FCFBF7] shadow-xs hover:bg-[#445035]">
            <span>Buat Akun Sekarang</span>
            <span aria-hidden="true">&rarr;</span>
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-[#6B6A62]">
        Sudah punya akun SegarIn?
        <a href="{{ route('login') }}" class="font-semibold text-[#556343] underline decoration-[#556343]/40 underline-offset-4 hover:text-[#39442B]">
            Masuk di Sini
        </a>
    </p>

    <script>
        function toggleRegPassword(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) {
                return;
            }
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btn.classList.toggle('text-[#556343]', isPassword);
        }
    </script>
</x-layouts.guest>
