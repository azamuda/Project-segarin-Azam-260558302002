            {{-- ── 1. Greeting Banner (Konteks Platform Admin) ── --}}
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card">
                <div>
                    <div class="flex items-center gap-2.5 mb-2">
                        <div class="w-5 h-px bg-[#7D5312]/60"></div>
                        <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#7D5312]">Panel Manajemen SegarIn · Kontrol Global</span>
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-[#2C3026] leading-tight">
                        Selamat datang, <span class="text-[#556343]">{{ $admin->name }}</span>.
                    </h2>
                    <p class="text-xs sm:text-sm text-[#5A5952] mt-1 max-w-2xl">
                        Pantau seluruh data stok dapur pengguna, kurasi resep &amp; tips preservasi, serta kelola otoritas akun dalam satu panel.
                    </p>
                </div>

                <div class="flex items-center gap-2.5 text-xs text-[#5A5952] px-4 py-2 rounded-full bg-[#EFE8DC] border border-[#E2D9C8] self-start sm:self-auto font-mono">
                    <span class="flex items-center gap-1.5 font-semibold text-[#3A5A40]">
                        <span class="w-2 h-2 rounded-full bg-[#3A5A40] animate-pulse"></span>
                        {{ $totalUsages }} Aktivitas
                    </span>
                    <span class="text-[#5F5E57]" aria-hidden="true">·</span>
                    <span class="font-medium text-[#A6443A]">Waste: {{ $totalWasted }} (Rp {{ number_format($totalLoss, 0, ',', '.') }})</span>
                </div>
            </div>

            {{-- ── 2. Stat Cards (Warm Organic Editorial) ────────────────── --}}
            <div class="flex items-center justify-between pb-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#556343]">Statistik Seluruh Aplikasi</span>
                <span class="text-[11px] text-[#5F5E57]">Pembaruan Real-Time dari Database</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                {{-- Card 1: Stok Aman --}}
                <div class="group relative rounded-2xl p-5 bg-[#FCFBF7] border border-[#E5DDD0] shadow-card">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center bg-[#E6EFE6] text-[#3A5A40]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-bold tracking-wider text-[#3A5A40] bg-[#E6EFE6] px-2.5 py-0.5 rounded-full">
                            Kondisi Baik
                        </span>
                    </div>
                    <div class="font-serif text-3xl sm:text-4xl font-bold text-[#2C3026] leading-none">{{ $safeCount }} <span class="text-sm font-sans font-medium text-[#5A5952]">bahan</span></div>
                    <div class="text-xs font-semibold text-[#2C3026] mt-2">Stok Aman</div>
                    <p class="text-[11px] text-[#5A5952] mt-0.5 leading-snug">Masa simpan lebih dari 3 hari</p>
                </div>

                {{-- Card 2: Hampir Kedaluwarsa --}}
                <div class="group relative rounded-2xl p-5 bg-[#FCFBF7] border border-[#E5DDD0] shadow-card">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center bg-[#F8EFE0] text-[#7D5312]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-bold tracking-wider text-[#7D5312] bg-[#F8EFE0] px-2.5 py-0.5 rounded-full">
                            Perhatian Khusus
                        </span>
                    </div>
                    <div class="font-serif text-3xl sm:text-4xl font-bold text-[#7D5312] leading-none">{{ $expiringCount }} <span class="text-sm font-sans font-medium text-[#5A5952]">bahan</span></div>
                    <div class="text-xs font-semibold text-[#2C3026] mt-2">Hampir Kedaluwarsa</div>
                    <p class="text-[11px] text-[#5A5952] mt-0.5 leading-snug">Perlu diolah dalam 1 - 3 hari</p>
                </div>

                {{-- Card 3: Sudah Kedaluwarsa --}}
                <div class="group relative rounded-2xl p-5 bg-[#FCFBF7] border border-[#E5DDD0] shadow-card">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center bg-[#F7E6E4] text-[#A6443A]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-bold tracking-wider text-[#A6443A] bg-[#F7E6E4] px-2.5 py-0.5 rounded-full">
                            Tindakan Segera
                        </span>
                    </div>
                    <div class="font-serif text-3xl sm:text-4xl font-bold text-[#A6443A] leading-none">{{ $expiredCount }} <span class="text-sm font-sans font-medium text-[#5A5952]">bahan</span></div>
                    <div class="text-xs font-semibold text-[#2C3026] mt-2">Sudah Kedaluwarsa</div>
                    <p class="text-[11px] text-[#5A5952] mt-0.5 leading-snug">Segera periksa dan bersihkan</p>
                </div>

                {{-- Card 4: Total Bahan Makanan Aktif (Deep Olive Highlight) --}}
                <div class="group relative rounded-2xl p-5 bg-[#39442B] text-[#F7F3EB] border border-[#4B583A] shadow-raised">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center bg-[#FCFBF7]/12 text-[#C7D3BA]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#2B3420]/70 border border-[#FCFBF7]/15">
                            <div class="w-10 h-1.5 bg-[#FCFBF7]/20 rounded-full overflow-hidden">
                                <div class="h-full bg-[#A8C4A4] rounded-full transition-all duration-500" style="width: {{ $freshRate }}%;"></div>
                            </div>
                            <span class="text-[10px] font-bold text-[#E6EFE6]">Segar {{ $freshRate }}%</span>
                        </div>
                    </div>
                    <div class="font-serif text-3xl sm:text-4xl font-bold text-[#FCFBF7] leading-none">{{ $activeCount }} <span class="text-sm font-sans font-medium text-[#EFE8DC]/75">bahan</span></div>
                    <div class="text-xs font-semibold text-[#FCFBF7] mt-2">Bahan Aktif Terpantau</div>
                    <p class="text-[11px] text-[#EFE8DC]/75 mt-0.5 leading-snug">Total {{ $users->total() }} akun · {{ $totalInventory }} riwayat stok</p>
                </div>
            </div>
