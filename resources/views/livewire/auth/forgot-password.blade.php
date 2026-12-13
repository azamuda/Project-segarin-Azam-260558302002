<div>
    <div class="mb-7 space-y-2">
        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#556343]">PEMULIHAN AKUN</p>
        <h1 class="font-serif text-3xl font-semibold tracking-tight text-[#2C3026]">
            Lupa Kata Sandi?
        </h1>
        <p class="text-sm leading-relaxed text-[#5A5952]">
            Masukkan alamat email yang terdaftar di SegarIn dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.
        </p>
    </div>

    @if ($statusMessage)
        <div class="mb-5 flex items-center gap-3 rounded-2xl border border-[#CFE0CF] bg-[#E6EFE6] px-4 py-3 text-sm font-medium text-[#3A5A40]">
            <span>{{ $statusMessage }}</span>
        </div>
    @endif

    <form wire:submit="sendResetLink" class="space-y-4">
        <div>
            <label for="forgot-email" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.12em] text-[#2C3026]">
                Alamat Email
            </label>
            <input id="forgot-email"
                   type="email"
                   wire:model="email"
                   required
                   autofocus
                   autocomplete="email"
                   placeholder="nama@email.com"
                   class="w-full rounded-xl border border-[#DDD4C6] bg-[#FCFBF7] px-4 py-3 text-sm text-[#2C3026] placeholder:text-[#5F5E57] focus:border-[#556343] focus:outline-none focus:ring-2 focus:ring-[#556343]/25" />
            @error('email')
                <p class="mt-1.5 text-xs font-medium text-[#A6443A]">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                wire:loading.attr="disabled"
                class="btn-press mt-2 flex w-full items-center justify-center gap-2 rounded-full bg-[#556343] px-6 py-3.5 text-sm font-semibold text-[#FCFBF7] shadow-xs hover:bg-[#445035] disabled:opacity-60">
            <span wire:loading.remove wire:target="sendResetLink">Kirim Tautan Atur Ulang</span>
            <span wire:loading wire:target="sendResetLink">Mengirim...</span>
            <span aria-hidden="true" wire:loading.remove wire:target="sendResetLink">&rarr;</span>
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-[#5A5952]">
        Sudah ingat kata sandi Anda?
        <a href="{{ route('login') }}" wire:navigate class="min-h-[44px] inline-flex items-center px-1 font-semibold text-[#556343] underline decoration-[#556343]/40 underline-offset-4 hover:text-[#39442B]">
            Kembali ke halaman masuk
        </a>
    </p>
</div>
