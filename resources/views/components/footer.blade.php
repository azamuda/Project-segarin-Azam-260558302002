@props([
    'id' => 'kontak',
])

<footer id="{{ $id }}" class="bg-[#39442B] text-[#F7F3EB] border-t border-[#4B583A] relative overflow-hidden">
    {{-- Subtle botanical line-art accent --}}
    <svg class="absolute -bottom-8 -right-8 w-56 h-56 text-[#FCFBF7]/[0.04] pointer-events-none" viewBox="0 0 200 200" fill="none" aria-hidden="true">
        <path d="M180 180 C120 150, 80 110, 40 20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        <path d="M110 120 C70 115, 45 90, 50 55 C85 60, 108 85, 110 120 Z" stroke="currentColor" stroke-width="1.5"/>
        <path d="M140 148 C155 110, 175 88, 195 92 C188 125, 168 145, 140 148 Z" stroke="currentColor" stroke-width="1.5"/>
    </svg>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-10 sm:pt-16 sm:pb-12 relative z-10">
        {{-- Main 3-Column Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10 lg:gap-14 pb-12 border-b border-[#FCFBF7]/12">

            {{-- Kolom 1 — Identitas SegarIn --}}
            <div class="md:col-span-5 space-y-4">
                <div>
                    <a href="{{ route('home') }}"
                       class="group inline-flex items-center gap-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#E8D3B0] rounded-xl"
                       aria-label="SegarIn - Halaman Utama">
                        <x-brand-logo size="md" :tagline="false" :inverted="false" />
                    </a>
                </div>

                <p class="text-sm leading-relaxed text-[#EFE8DC]/85 max-w-sm">
                    Aplikasi pengelolaan inventaris bahan dapur dan pencegahan pemborosan makanan. Dibuat fungsional, bersih, dan berfokus pada ketepatan data.
                </p>

                <div class="pt-1">
                    <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-[#2B3420]/70 border border-[#FCFBF7]/12 text-xs">
                        <span class="text-[#C7D3BA] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22V10"/>
                                <path d="M12 12C12 6.5 7.5 3.5 3 4c0 6 3.5 9.5 9 8z" fill="currentColor" fill-opacity="0.3"/>
                                <path d="M12 9c2.5-3 6.5-4 9-3.5 0 5-2.5 7.5-9 6.5" fill="currentColor" fill-opacity="0.2"/>
                            </svg>
                        </span>
                        <span class="font-serif italic text-[#F8EFE0] tracking-wide">
                            &ldquo;Jangan sampai basi sebelum dimakan.&rdquo;
                        </span>
                    </div>
                </div>
            </div>

            {{-- Kolom 2 — Navigasi --}}
            <div class="md:col-span-3 space-y-4">
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#C7D3BA]"></span>
                    <h3 class="text-xs font-bold uppercase tracking-[0.2em] text-[#FCFBF7]">
                        Navigasi
                    </h3>
                </div>

                @php
                    $anchorBase = request()->routeIs('home') ? '' : route('home');
                @endphp
                <ul class="space-y-1 text-sm">
                    @foreach([
                        $anchorBase.'#beranda' => 'Beranda',
                        $anchorBase.'#fitur' => 'Fitur Inventaris',
                        $anchorBase.'#cara-kerja' => 'Cara Kerja',
                        $anchorBase.'#tentang' => 'Tentang SegarIn',
                    ] as $href => $label)
                    <li>
                        <a href="{{ $href }}"
                           class="group min-h-[44px] inline-flex items-center gap-2 text-[#EFE8DC]/85 hover:text-[#FCFBF7] transition-all duration-200 py-1.5 pr-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#E8D3B0] rounded">
                            <svg class="w-3.5 h-3.5 text-[#C7D3BA]/70 group-hover:text-[#E8D3B0] group-hover:translate-x-1 transition-all duration-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                            <span class="group-hover:translate-x-0.5 transition-transform duration-200 font-medium">{{ $label }}</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- Kolom 3 — Informasi Project --}}
            <div class="md:col-span-4 space-y-4">
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#E8D3B0]"></span>
                    <h3 class="text-xs font-bold uppercase tracking-[0.2em] text-[#FCFBF7]">
                        Informasi Project
                    </h3>
                </div>

                <p class="text-sm text-[#EFE8DC]/85 leading-relaxed">
                    Final Project Pengembangan Aplikasi Web.
                </p>

                <div class="space-y-1.5">
                    <span class="text-[11px] font-semibold text-[#C7D3BA] uppercase tracking-wider block">
                        Teknologi Utama:
                    </span>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach(['Laravel', 'SQLite', 'Tailwind CSS v4', 'Livewire'] as $tech)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-medium bg-[#2B3420]/70 text-[#EFE8DC] border border-[#FCFBF7]/12">
                            {{ $tech }}
                        </span>
                        @endforeach
                    </div>
                </div>

                <div class="pt-1">
                    <a href="mailto:pengembang@segarin.local"
                       class="group min-h-[44px] inline-flex items-center gap-2.5 px-4 py-2.5 rounded-full bg-[#2B3420]/70 hover:bg-[#556343] border border-[#FCFBF7]/12 text-xs text-[#EFE8DC]/90 hover:text-[#FCFBF7] transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#E8D3B0]">
                        <svg class="w-3.5 h-3.5 text-[#E8D3B0] group-hover:scale-110 transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span class="font-mono">pengembang@segarin.local</span>
                    </a>
                </div>
            </div>

        </div>

        {{-- Bagian Copyright --}}
        <div class="pt-6 sm:pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <p class="text-xs text-[#EFE8DC]/80 text-center sm:text-left">
                &copy; {{ date('Y') }} <span class="text-[#FCFBF7] font-medium">SegarIn</span>. Hak cipta dilindungi.
            </p>

            <div class="flex items-center gap-3 sm:gap-4 flex-wrap justify-center">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#2B3420]/70 border border-[#FCFBF7]/12 text-[11px] font-medium text-[#C7D3BA]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#C7D3BA]"></span>
                    Versi 1.0
                </span>

                <span class="text-[#FCFBF7]/20 select-none" aria-hidden="true">·</span>

                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                       class="group min-h-[44px] inline-flex items-center gap-1.5 text-xs font-semibold text-[#E8D3B0] hover:text-white transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#E8D3B0] rounded px-2 py-1">
                        <span>Buka Dashboard</span>
                        <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="group min-h-[44px] inline-flex items-center gap-1.5 text-xs font-semibold text-[#E8D3B0] hover:text-white transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#E8D3B0] rounded px-2 py-1">
                        <span>Portal Masuk</span>
                        <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                @endauth
            </div>
        </div>
    </div>
</footer>
