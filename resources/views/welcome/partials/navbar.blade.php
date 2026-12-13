    {{-- ── Seamless Warm Cream Navbar ────────────────────────────────────── --}}
    <header class="sticky top-0 z-40 bg-[#F7F3EB]/92 backdrop-blur-md border-b border-[#E5DDD0]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-[74px]">

                <a href="{{ route('home') }}"
                   class="group min-h-[44px] inline-flex items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[#556343]/40 rounded-full">
                    <x-brand-logo size="md" :tagline="false" :inverted="true" />
                </a>

                {{-- Desktop Nav --}}
                <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-6 text-sm font-medium text-[#5A5952]">
                    @foreach(['#beranda' => 'Beranda', '#fitur' => 'Fitur', '#cara-kerja' => 'Cara Kerja', '#tentang' => 'Tentang', '#kontak' => 'Kontak'] as $href => $label)
                        <a href="{{ $href }}"
                           class="min-h-[44px] inline-flex items-center px-1 hover:text-[#2C3026] transition-colors duration-150 relative group">
                            {{ $label }}
                            <span class="absolute bottom-2 left-1 right-1 w-0 h-0.5 rounded-full bg-[#556343] transition-all duration-200 group-hover:w-[calc(100%-0.5rem)]"></span>
                        </a>
                    @endforeach
                </nav>

                {{-- Auth CTA --}}
                <div class="hidden sm:flex items-center gap-3">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}"
                               class="btn-press min-h-[44px] inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-semibold uppercase tracking-wider bg-[#556343] hover:bg-[#445035] text-[#FCFBF7] transition-all shadow-btn">
                                <span>Panel Admin</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}"
                               class="btn-press min-h-[44px] inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-semibold uppercase tracking-wider bg-[#556343] hover:bg-[#445035] text-[#FCFBF7] transition-all shadow-btn">
                                <span>Buka Dashboard</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                           class="min-h-[44px] inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold text-[#2C3026] hover:text-[#556343] transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="btn-press min-h-[44px] inline-flex items-center px-5 py-2.5 rounded-full text-xs font-semibold uppercase tracking-wider bg-[#556343] hover:bg-[#445035] text-[#FCFBF7] transition-all shadow-btn">
                            Daftar Akun
                        </a>
                    @endauth
                </div>

                {{-- Mobile Toggle --}}
                <button type="button" onclick="toggleMobileMenu()"
                        class="md:hidden min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-full text-[#2C3026] hover:bg-[#EFE8DC] transition-colors"
                        aria-label="Toggle menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden md:hidden px-4 pt-3 pb-5 space-y-1 bg-[#EFE8DC] border-t border-[#E2D9C8]">
            @foreach(['#beranda' => 'Beranda', '#fitur' => 'Fitur', '#cara-kerja' => 'Cara Kerja', '#tentang' => 'Tentang', '#kontak' => 'Kontak'] as $href => $label)
                <a href="{{ $href }}" onclick="toggleMobileMenu()"
                   class="min-h-[44px] flex items-center py-2.5 px-3 rounded-xl text-sm font-medium text-[#2C3026] hover:bg-[#FCFBF7] transition-colors">
                    {{ $label }}
                </a>
            @endforeach
            <div class="pt-3 flex flex-col gap-2 border-t border-[#E2D9C8]">
                @auth
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}"
                       class="min-h-[44px] w-full inline-flex items-center justify-center py-2.5 rounded-full text-xs font-semibold uppercase tracking-wider bg-[#556343] text-[#FCFBF7]">
                        {{ auth()->user()->role === 'admin' ? 'Panel Admin' : 'Buka Dashboard' }}
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="min-h-[44px] w-full inline-flex items-center justify-center py-2.5 rounded-full text-xs font-semibold text-[#2C3026] bg-[#FCFBF7] border border-[#DDD4C6]">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="min-h-[44px] w-full inline-flex items-center justify-center py-2.5 rounded-full text-xs font-semibold uppercase tracking-wider bg-[#556343] text-[#FCFBF7]">
                        Daftar Akun
                    </a>
                @endauth
            </div>
        </div>
    </header>
