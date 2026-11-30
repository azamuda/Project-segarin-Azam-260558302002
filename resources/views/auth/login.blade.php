<x-layouts.guest title="Masuk - SegarIn">
    <div class="mb-7 space-y-2">
        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#556343]">PORTAL SEGARIN</p>
        <h1 class="font-serif text-3xl font-semibold tracking-tight text-[#2C3026]">
            Selamat Datang Kembali
        </h1>
        <p class="text-sm leading-relaxed text-[#6B6A62]">
            Masuk ke Akun Anda untuk memantau persediaan dapur &mdash; Jangan sampai basi sebelum dimakan.
        </p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.12em] text-[#2C3026]">
                Alamat Email
            </label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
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
                       autocomplete="current-password"
                       placeholder="Masukkan kata sandi"
                       class="w-full rounded-xl border border-[#DDD4C6] bg-[#FCFBF7] py-3 pl-4 pr-11 text-sm text-[#2C3026] placeholder:text-[#8D8B82] focus:border-[#556343] focus:outline-none focus:ring-2 focus:ring-[#556343]/25" />
                <button type="button"
                        onclick="togglePasswordVisibility('password', this)"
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

        <div class="flex items-center justify-between pt-1">
            <label class="inline-flex items-center gap-2 text-xs font-medium text-[#6B6A62]">
                <input type="checkbox"
                       name="remember"
                       class="h-4 w-4 rounded border-[#DDD4C6] text-[#556343] focus:ring-[#556343]/30" />
                <span>Ingat saya di perangkat ini</span>
            </label>
        </div>

        <button id="login-submit-btn"
                type="submit"
                class="btn-press mt-2 flex w-full items-center justify-center gap-2 rounded-full bg-[#556343] px-6 py-3.5 text-sm font-semibold text-[#FCFBF7] shadow-xs hover:bg-[#445035]">
            <span>Masuk ke SegarIn</span>
            <span aria-hidden="true">&rarr;</span>
        </button>
    </form>

    {{-- Demo Quick-Fill --}}
    <div class="mt-6 border-t border-[#EFE8DC] pt-5">
        <p class="mb-2.5 text-[11px] font-semibold uppercase tracking-[0.16em] text-[#6B6A62]">
            Akses Uji Coba Cepat
        </p>
        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
            <button type="button"
                    onclick="fillAccount('demo@segarin.id', 'Akun Keluarga')"
                    class="rounded-2xl border border-[#E2D9C8] bg-[#EFE8DC] px-3.5 py-2.5 text-left transition-colors hover:border-[#556343]/50 hover:bg-[#E6EFE6]/70">
                <span class="block text-xs font-bold text-[#2C3026]">Demo User</span>
                <span class="block text-[11px] text-[#6B6A62]">demo@segarin.id</span>
            </button>
            <button type="button"
                    onclick="fillAccount('admin@segarin.id', 'Akun Admin')"
                    class="rounded-2xl border border-[#E2D9C8] bg-[#EFE8DC] px-3.5 py-2.5 text-left transition-colors hover:border-[#556343]/50 hover:bg-[#E6EFE6]/70">
                <span class="block text-xs font-bold text-[#2C3026]">Demo Admin</span>
                <span class="block text-[11px] text-[#6B6A62]">admin@segarin.id</span>
            </button>
        </div>
        <p id="demo-filled-notice" class="mt-2.5 hidden rounded-xl bg-[#E6EFE6] px-3 py-2 text-xs font-medium text-[#3A5A40]">
            Kredensial demo telah diisi. Klik tombol Masuk di atas untuk melanjutkan.
        </p>
    </div>

    <p class="mt-6 text-center text-sm text-[#6B6A62]">
        Belum punya akun dapur?
        <a href="{{ route('register') }}" class="font-semibold text-[#556343] underline decoration-[#556343]/40 underline-offset-4 hover:text-[#39442B]">
            Daftar Sekarang
        </a>
    </p>

    <script>
        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) {
                return;
            }
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btn.classList.toggle('text-[#556343]', isPassword);
        }

        function fillAccount(email, roleLabel) {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const notice = document.getElementById('demo-filled-notice');
            if (emailInput && passwordInput) {
                emailInput.value = email;
                passwordInput.value = 'password123';
            }
            if (notice) {
                notice.textContent = roleLabel + ' (' + email + ') siap digunakan. Klik Masuk ke SegarIn.';
                notice.classList.remove('hidden');
            }
        }
    </script>
</x-layouts.guest>
