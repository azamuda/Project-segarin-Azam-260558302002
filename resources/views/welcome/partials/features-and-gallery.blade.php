        {{-- ── SECTION FITUR ("Solusi Cerdas untuk Dapur Anda.") ─────────── --}}
        <section id="fitur" class="relative overflow-hidden py-16 sm:py-24 bg-[#FCFBF7]">
            {{-- Subtle Botanical Line-Art Corner Ornament --}}
            <svg class="absolute -top-6 -right-8 w-56 h-56 text-[#556343]/[0.05] pointer-events-none" viewBox="0 0 200 200" fill="none" aria-hidden="true">
                <path d="M180 20 C130 60, 95 100, 40 175" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                <path d="M115 80 C145 72, 168 85, 175 112 C145 120, 125 108, 115 80 Z" stroke="currentColor" stroke-width="1.4"/>
                <path d="M85 118 C55 112, 38 92, 42 66 C70 72, 86 92, 85 118 Z" stroke="currentColor" stroke-width="1.4"/>
            </svg>

            <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl mb-12">
                    <div class="inline-flex items-center gap-2 mb-3">
                        <span class="w-5 h-px bg-[#7D5312]"></span>
                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#7D5312]">Fitur Utama</span>
                    </div>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold leading-tight text-[#2C3026]">
                        Solusi Cerdas untuk Dapur Anda.
                    </h2>
                    <p class="text-sm sm:text-base mt-3 leading-relaxed text-[#5A5952]">
                        Pendekatan fungsional dan hangat untuk menjaga bahan makanan tetap terorganisir dan bernilai setiap hari.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach([
                        [
                            'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
                            'title' => 'Pemantau Stok',
                            'tag' => 'Inventaris',
                            'desc' => 'Catat bahan makanan lengkap dengan kategori, lokasi simpan di kulkas atau pantry, dan foto opsional.',
                            'bg' => 'from-[#EFE8DC] to-[#F7F3EB]',
                        ],
                        [
                            'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                            'title' => 'Kalkulator Masa Kedaluwarsa',
                            'tag' => 'Pengingat',
                            'desc' => 'Hitung sisa hari simpan otomatis dengan penanda lembut sebelum bahan melewati batas segar.',
                            'bg' => 'from-[#F8EFE0] to-[#FCFBF7]',
                        ],
                        [
                            'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                            'title' => 'Rencana Masak & Olahan',
                            'tag' => 'Saran Menu',
                            'desc' => 'Racik ide masakan rumahan praktis dari bahan yang tersedia agar tidak terlewat di sudut kulkas.',
                            'bg' => 'from-[#E6EFE6] to-[#FCFBF7]',
                        ],
                        [
                            'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                            'title' => 'Inspirasi Anti-Mubazir',
                            'tag' => 'Riwayat',
                            'desc' => 'Evaluasi riwayat konsumsi dan statistik penghematan belanja dapur keluarga secara berkala.',
                            'bg' => 'from-[#DCE6D8] via-[#E6EFE6]/70 to-[#FCFBF7]',
                        ],
                    ] as $feat)
                        <div class="p-6 rounded-3xl bg-gradient-to-br {{ $feat['bg'] }} border border-[#E5DDD0] shadow-card hover:shadow-card-hover transition-all duration-200 hover:-translate-y-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-5">
                                    <div class="w-11 h-11 rounded-full bg-[#556343] text-[#FCFBF7] flex items-center justify-center shadow-xs">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $feat['icon'] }}"/>
                                        </svg>
                                    </div>
                                    <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-[#FCFBF7] border border-[#E5DDD0] text-[#556343]">
                                        {{ $feat['tag'] }}
                                    </span>
                                </div>
                                <h3 class="font-serif text-lg font-bold mb-2 text-[#2C3026]">{{ $feat['title'] }}</h3>
                                <p class="text-xs leading-relaxed text-[#5A5952]">{{ $feat['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ── SECTION GALERI ("Galeri Dapur SegarIn") ────────────────────── --}}
        <section class="py-16 sm:py-24 bg-[#F7F3EB] border-y border-[#E5DDD0]">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                    <div>
                        <div class="inline-flex items-center gap-2 mb-2">
                            <span class="w-5 h-px bg-[#7D5312]"></span>
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#7D5312]">Visual Ruang Dapur</span>
                        </div>
                        <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#2C3026]">
                            Galeri Dapur SegarIn
                        </h2>
                    </div>
                    <p class="text-sm text-[#5A5952] max-w-md">
                        Inspirasi tata kelola kulkas, rak pantry kedap udara, dan persiapan bahan harian yang rapi serta bebas mubazir.
                    </p>
                </div>

                {{-- Bento Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
                    <div class="md:col-span-7 relative rounded-3xl overflow-hidden border border-[#E5DDD0] shadow-card group h-72 sm:h-80">
                        <picture class="block w-full h-full">
                            <source srcset="{{ asset('images/editorial-fridge.webp') }}" type="image/webp" />
                            <img src="{{ asset('images/editorial-fridge.jpg') }}"
                                 alt="Kulkas Terorganisir SegarIn"
                                 width="896"
                                 height="1200"
                                 decoding="async"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                 loading="lazy" />
                        </picture>
                        <div class="absolute inset-0 bg-gradient-to-t from-[#39442B]/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-5 left-5 right-5 text-[#FCFBF7]">
                            <span class="text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-full bg-[#FCFBF7]/20 backdrop-blur-xs">Zona Dingin · 2–4°C</span>
                            <h3 class="font-serif text-xl font-bold mt-2">Kulkas Rapi, Kesegaran Terjaga</h3>
                        </div>
                    </div>

                    <div class="md:col-span-5 relative rounded-3xl overflow-hidden border border-[#E5DDD0] shadow-card group h-72 sm:h-80">
                        <picture class="block w-full h-full">
                            <source srcset="{{ asset('images/editorial-pantry.webp') }}" type="image/webp" />
                            <img src="{{ asset('images/editorial-pantry.jpg') }}"
                                 alt="Pantry Minimalis Tertata"
                                 width="1200"
                                 height="896"
                                 decoding="async"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                 loading="lazy" />
                        </picture>
                        <div class="absolute inset-0 bg-gradient-to-t from-[#39442B]/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-5 left-5 right-5 text-[#FCFBF7]">
                            <span class="text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-full bg-[#FCFBF7]/20 backdrop-blur-xs">Pantry Kering</span>
                            <h3 class="font-serif text-xl font-bold mt-2">Wadah Kaca &amp; Label Masa Simpan</h3>
                        </div>
                    </div>

                    <div class="md:col-span-5 relative rounded-3xl overflow-hidden border border-[#E5DDD0] shadow-card group h-64">
                        <picture class="block w-full h-full">
                            <source srcset="{{ asset('images/editorial-produce.webp') }}" type="image/webp" />
                            <img src="{{ asset('images/editorial-produce.jpg') }}"
                                 alt="Bahan Segar Pilihan"
                                 width="1200"
                                 height="896"
                                 decoding="async"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                 loading="lazy" />
                        </picture>
                        <div class="absolute inset-0 bg-gradient-to-t from-[#39442B]/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-5 left-5 right-5 text-[#FCFBF7]">
                            <span class="text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-full bg-[#FCFBF7]/20 backdrop-blur-xs">Prioritas Olah</span>
                            <h3 class="font-serif text-lg font-bold mt-2">Bahan Harian Siap Masak</h3>
                        </div>
                    </div>

                    <div class="md:col-span-7 relative rounded-3xl overflow-hidden border border-[#E5DDD0] shadow-card group h-64">
                        <picture class="block w-full h-full">
                            <source srcset="{{ asset('images/smart-kitchen-3d.webp') }}" type="image/webp" />
                            <img src="{{ asset('images/smart-kitchen-3d.jpg') }}"
                                 alt="Ekosistem Dapur Keluarga"
                                 width="1280"
                                 height="714"
                                 decoding="async"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                 loading="lazy" />
                        </picture>
                        <div class="absolute inset-0 bg-gradient-to-t from-[#39442B]/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-5 left-5 right-5 text-[#FCFBF7]">
                            <span class="text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-full bg-[#FCFBF7]/20 backdrop-blur-xs">Ekosistem Terpadu</span>
                            <h3 class="font-serif text-lg font-bold mt-2">Satu Pantauan untuk Seluruh Dapur</h3>
                        </div>
                    </div>
                </div>
            </div>
        </section>
