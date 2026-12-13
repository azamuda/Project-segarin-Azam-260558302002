        {{-- ── SECTION ALUR KERJA ("Alur Kerja Kami" + Blob Deep Olive) ──── --}}
        <section id="cara-kerja" class="relative overflow-hidden py-16 sm:py-24 bg-[#FCFBF7]">
            {{-- Subtle Botanical Line-Art Corner Ornament --}}
            <svg class="absolute -bottom-8 -left-10 w-56 h-56 text-[#556343]/[0.05] pointer-events-none" viewBox="0 0 200 200" fill="none" aria-hidden="true">
                <path d="M20 180 C65 130, 105 90, 165 25" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                <path d="M72 122 C44 102, 42 74, 66 56 C86 78, 88 104, 72 122 Z" stroke="currentColor" stroke-width="1.4"/>
            </svg>

            <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                    {{-- Kiri: 5 Langkah Alur Kerja --}}
                    <div class="lg:col-span-7 space-y-8">
                        <div>
                            <div class="inline-flex items-center gap-2 mb-2">
                                <span class="w-5 h-px bg-[#7D5312]"></span>
                                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#7D5312]">Cara Kerja SegarIn</span>
                            </div>
                            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#2C3026]">
                                Alur Kerja Kami
                            </h2>
                            <p class="text-sm text-[#5A5952] mt-2">
                                Lima langkah terstruktur dari saat bahan tiba di dapur hingga diolah tepat waktu.
                            </p>
                        </div>

                        <div class="relative grid grid-cols-1 sm:grid-cols-5 gap-4">
                            {{-- Horizontal dashed connector line on desktop --}}
                            <div class="hidden sm:block absolute top-9 left-8 right-8 border-t border-dashed border-[#556343]/30 pointer-events-none" aria-hidden="true"></div>

                            @foreach([
                                ['n' => '1', 'title' => 'Daftar', 'desc' => 'Buat akun dapur keluarga gratis.'],
                                ['n' => '2', 'title' => 'Hubungkan Sensor', 'desc' => 'Atur lokasi kulkas, freezer & pantry.'],
                                ['n' => '3', 'title' => 'Pantau', 'desc' => 'Lihat masa simpan secara real-time.'],
                                ['n' => '4', 'title' => 'Dapatkan Pengingat', 'desc' => 'Sinyal lembut sebelum kedaluwarsa.'],
                                ['n' => '5', 'title' => 'Kurangi Sampah', 'desc' => 'Olah dengan resep cerdas & hemat.'],
                            ] as $step)
                                <div class="relative z-10 p-4 rounded-2xl bg-[#F7F3EB] border border-[#E5DDD0] flex flex-col items-start gap-3">
                                    <div class="w-10 h-10 rounded-full bg-[#556343] text-[#FCFBF7] flex items-center justify-center font-serif font-bold text-sm shadow-xs">
                                        {{ $step['n'] }}
                                    </div>
                                    <div>
                                        <h3 class="font-serif font-bold text-sm text-[#2C3026]">{{ $step['title'] }}</h3>
                                        <p class="text-[11px] text-[#5A5952] mt-1 leading-relaxed">{{ $step['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Kanan: Organic Deep Olive Highlight Card --}}
                    <div class="lg:col-span-5">
                        <div class="relative p-8 sm:p-10 rounded-[2.25rem] bg-[#39442B] text-[#F7F3EB] shadow-raised overflow-hidden">
                            <svg class="absolute -top-8 -right-8 w-44 h-44 text-[#FCFBF7]/[0.06] pointer-events-none" viewBox="0 0 200 200" fill="none" aria-hidden="true">
                                <path d="M170 20 C110 55, 75 95, 45 170" stroke="currentColor" stroke-width="2"/>
                                <path d="M95 95 C135 80, 165 95, 168 128 C132 136, 106 122, 95 95 Z" stroke="currentColor" stroke-width="1.5"/>
                            </svg>

                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#E8D3B0]">Keunggulan Utama</span>
                            <h3 class="font-serif text-2xl sm:text-3xl font-bold mt-2 leading-snug text-[#FCFBF7]">
                                Mengapa Memilih SegarIn
                            </h3>

                            <ul class="mt-6 space-y-4">
                                @foreach([
                                    ['title' => 'Bebas mubazir', 'desc' => 'Setiap bahan berisiko kedaluwarsa langsung diprioritaskan dengan ide masakan.'],
                                    ['title' => 'Selalu terpantau', 'desc' => 'Status aman, hampir kedaluwarsa, hingga daftar belanja tersinkronisasi otomatis.'],
                                    ['title' => 'Hemat anggaran', 'desc' => 'Cegah pembelian ganda dan pantau nilai rupiah bahan yang berhasil diselamatkan.'],
                                ] as $reason)
                                    <li class="flex items-start gap-3">
                                        <span class="mt-0.5 w-6 h-6 rounded-full bg-[#556343] text-[#E8D3B0] flex items-center justify-center shrink-0">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        </span>
                                        <div>
                                            <p class="font-serif font-bold text-base text-[#FCFBF7]">{{ $reason['title'] }}</p>
                                            <p class="text-xs text-[#EFE8DC]/80 mt-0.5 leading-relaxed">{{ $reason['desc'] }}</p>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- ── SECTION TENTANG & TESTIMONI ("Kisah Dapur Kita" - NO Faces) ── --}}
        <section id="tentang" class="py-16 sm:py-24 bg-[#F7F3EB] border-t border-[#E5DDD0]">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <div class="text-center max-w-2xl mx-auto space-y-3">
                    <div class="inline-flex items-center gap-2">
                        <span class="w-6 h-px bg-[#7D5312]"></span>
                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#7D5312]">Tentang &amp; Kisah Nyata</span>
                        <span class="w-6 h-px bg-[#7D5312]"></span>
                    </div>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#2C3026]">
                        Kisah Dapur Kita
                    </h2>
                    <p class="text-sm text-[#5A5952] leading-relaxed">
                        SegarIn dirancang untuk membantu keluarga mengorganisasi bahan pangan dengan tenang, hangat, dan terukur.
                    </p>
                </div>

                {{-- 3 Text-Only Testimonial Cards (Strictly No Portraits/Avatars) --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach([
                        [
                            'quote' => 'Sejak mencatat stok sayur dan daging di SegarIn, tidak ada lagi sayuran yang layu terlupakan di rak bawah kulkas.',
                            'author' => 'Dapur Keluarga Pratama',
                            'role' => 'Pengguna Rumah Tangga · Bandung',
                        ],
                        [
                            'quote' => 'Fitur saran menu dari bahan yang hampir kedaluwarsa sangat membantu saat bingung menentukan menu makan malam cepat.',
                            'author' => 'Rumah Tangga Sari & Raka',
                            'role' => 'Pengguna Aktif · Yogyakarta',
                        ],
                        [
                            'quote' => 'Daftar belanja yang langsung terhubung ke stok kulkas membuat belanja mingguan jauh lebih hemat dan tidak dobel beli.',
                            'author' => 'Dapur Ibu Ratna',
                            'role' => 'Pengguna Keluarga · Surabaya',
                        ],
                    ] as $story)
                        <div class="p-7 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card flex flex-col justify-between space-y-6">
                            <div>
                                <div class="font-serif text-5xl leading-none text-[#556343] select-none">&ldquo;</div>
                                <p class="text-sm text-[#2C3026] leading-relaxed -mt-2">
                                    {{ $story['quote'] }}
                                </p>
                            </div>
                            <div class="pt-4 border-t border-[#EDE5D8]">
                                <p class="font-serif font-bold text-sm text-[#2C3026]">{{ $story['author'] }}</p>
                                <p class="text-xs text-[#5A5952] mt-0.5">{{ $story['role'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ── CTA BANNER (Deep Olive Rounded Card) ─────────────────────── --}}
        <section class="py-12 sm:py-16 bg-[#F7F3EB]">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="relative rounded-3xl bg-[#39442B] text-[#F7F3EB] px-6 py-12 sm:px-12 sm:py-16 text-center overflow-hidden shadow-raised">
                    <svg class="absolute -bottom-10 -left-10 w-52 h-52 text-[#FCFBF7]/[0.05] pointer-events-none" viewBox="0 0 200 200" fill="none" aria-hidden="true">
                        <path d="M20 180 C70 140, 110 95, 170 30" stroke="currentColor" stroke-width="2"/>
                        <path d="M80 120 C50 90, 50 55, 80 42 C102 65, 102 98, 80 120 Z" stroke="currentColor" stroke-width="1.5"/>
                    </svg>

                    <div class="relative z-10 max-w-2xl mx-auto space-y-6">
                        <span class="inline-block text-[10px] font-bold uppercase tracking-[0.2em] text-[#E8D3B0]">
                            Mulai Kebiasaan Baru
                        </span>
                        <h2 class="font-serif text-3xl sm:text-4xl font-bold leading-tight text-[#FCFBF7]">
                            Mari buat dapur Anda lebih teratur dan bebas mubazir.
                        </h2>
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
                            @auth
                                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}"
                                   class="btn-press min-h-[44px] inline-flex items-center justify-center w-full sm:w-auto px-8 py-3.5 rounded-full text-xs font-bold uppercase tracking-wider bg-[#F7F3EB] hover:bg-[#FCFBF7] text-[#39442B] transition-all shadow-card">
                                    Kembali ke Dashboard
                                </a>
                            @else
                                <a href="{{ route('register') }}"
                                   class="btn-press min-h-[44px] inline-flex items-center justify-center w-full sm:w-auto px-8 py-3.5 rounded-full text-xs font-bold uppercase tracking-wider bg-[#F7F3EB] hover:bg-[#FCFBF7] text-[#39442B] transition-all shadow-card">
                                    Daftar Sekarang
                                </a>
                                <a href="{{ route('login') }}"
                                   class="btn-press min-h-[44px] inline-flex items-center justify-center w-full sm:w-auto px-8 py-3.5 rounded-full text-xs font-semibold text-[#FCFBF7] border border-[#FCFBF7]/25 hover:bg-[#FCFBF7]/10 transition-all">
                                    Masuk ke Akun
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </section>
