    {{-- ── Mobile Backdrop ────────────────────────────────────────────── --}}
    <div x-show="sidebarOpen"
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-[#39442B]/45 backdrop-blur-sm z-40 lg:hidden"
         style="display: none;"></div>

    {{-- ── Sidebar Soft Sand (#EFE8DC) ─────────────────────────────────── --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed inset-y-0 left-0 z-50 w-64 flex flex-col
                  bg-[#EFE8DC] border-r border-[#E2D9C8] text-[#2C3026]
                  transform transition-transform duration-300 ease-in-out
                  lg:static lg:h-screen lg:sticky lg:top-0 shadow-sidebar">

        {{-- Brand Header --}}
        <div class="px-5 py-4 flex items-center justify-between border-b border-[#E2D9C8]">
            <a href="{{ route('admin.dashboard') }}" class="group inline-flex items-center gap-2.5">
                <x-brand-logo size="sm" :tagline="false" :inverted="true" />
                <span class="text-[9px] font-bold uppercase tracking-[0.18em] text-[#7D5312] px-2 py-0.5 rounded-full
                             border border-[#7D5312]/25 bg-[#F8EFE0]">Admin</span>
            </a>
            <button type="button" @click="sidebarOpen = false"
                    aria-label="Tutup menu navigasi admin"
                    class="lg:hidden min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-[#5A5952] hover:text-[#2C3026] rounded-xl hover:bg-[#E2D9C8]/50 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Navigation Menu --}}
        <nav class="flex-1 px-3 py-4 overflow-y-auto space-y-1">
            <p class="px-3 mb-2 mt-1 text-[10px] font-bold uppercase tracking-[0.2em] text-[#7D5312]">
                Panel Kontrol Admin
            </p>

            {{-- Dashboard Admin (Aktif — Deep Olive Pill) --}}
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-full text-sm font-semibold
                      text-[#FCFBF7] bg-[#39442B] shadow-btn">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 text-[#E8D3B0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span>Dashboard Admin</span>
                </div>
                <span class="w-2 h-2 rounded-full bg-[#E8D3B0] animate-pulse"></span>
            </a>

            {{-- Quick Anchors --}}
            <a href="#galeri-dapur" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-full text-xs font-medium text-[#2C3026]/85 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60 transition-colors min-h-[44px]">
                <span>🥬</span>
                <span>Pantauan Stok Dapur</span>
            </a>
            <a href="#manajemen-pengguna" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-full text-xs font-medium text-[#2C3026]/85 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60 transition-colors min-h-[44px]">
                <span>👥</span>
                <span>Manajemen Pengguna</span>
            </a>
            <a href="#kategori-master" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-full text-xs font-medium text-[#2C3026]/85 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60 transition-colors min-h-[44px]">
                <span>🏷️</span>
                <span>Kategori Bahan Master</span>
            </a>

            {{-- Label Mode User --}}
            <p class="px-3 mb-2 mt-5 text-[10px] font-bold uppercase tracking-[0.2em] text-[#5A5952]">
                Beralih ke Dapur User
            </p>

            <a href="{{ route('dashboard') }}"
               class="group flex items-center justify-between px-3.5 py-2.5 rounded-full text-sm font-medium
                      text-[#2C3026]/85 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60 transition-colors min-h-[44px]">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 text-[#556343]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                              d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span>Dashboard Dapur</span>
                </div>
                <svg class="w-3.5 h-3.5 text-[#5A5952]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>

            <a href="{{ route('inventory') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-full text-xs font-medium text-[#2C3026]/85 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60 transition-colors min-h-[44px]">
                <svg class="w-4 h-4 text-[#556343]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <span>Inventaris Stok</span>
            </a>

            <a href="{{ route('recipes') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-full text-xs font-medium text-[#2C3026]/85 hover:text-[#2C3026] hover:bg-[#E2D9C8]/60 transition-colors min-h-[44px]">
                <svg class="w-4 h-4 text-[#556343]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <span>Saran Menu Olahan</span>
            </a>
        </nav>

        {{-- Admin Profile Card --}}
        <div class="px-4 py-4 border-t border-[#E2D9C8] bg-[#E8DFCE]/55">
            <div class="flex items-center justify-between gap-2.5">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold text-[#FCFBF7] uppercase shrink-0 bg-[#39442B]">
                        {{ substr($admin->name, 0, 2) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-[#2C3026] truncate leading-tight">
                            {{ $admin->name }}
                        </p>
                        <span class="text-[9px] font-bold uppercase tracking-wider text-[#7D5312]">
                            Super Admin
                        </span>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="submit" title="Keluar" aria-label="Keluar dari akun admin"
                            class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-[#5A5952] hover:text-[#A6443A] rounded-full hover:bg-[#F7E6E4] transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>
