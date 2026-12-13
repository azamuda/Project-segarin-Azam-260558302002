            {{-- ── 4. Manajemen Pengguna Terdaftar ─────────────────────────── --}}
            <div id="manajemen-pengguna" x-data="{ userQuery: @js($userSearch) }" class="p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-[#EDE5D8]">
                    <div>
                        <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#556343]">Otoritas Pengguna</span>
                        <h3 class="font-serif text-xl font-bold text-[#2C3026]">Manajemen Akun Pengguna</h3>
                        <p class="text-xs text-[#5A5952] mt-0.5">Kelola hak akses dan pantau keaktifan dapur pengguna terdaftar.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <form method="GET" action="{{ route('admin.dashboard') }}#manajemen-pengguna" class="flex items-center gap-1.5">
                            <input type="text" name="user_search" x-model="userQuery" value="{{ $userSearch }}" placeholder="Cari nama / email..."
                                   aria-label="Cari nama atau email pengguna"
                                   class="px-3.5 py-2 text-xs rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] text-[#2C3026] placeholder:text-[#5F5E57] outline-none focus:border-[#556343] focus:ring-2 focus:ring-[#556343]/15" />
                            <button type="submit"
                                    class="px-3 py-2 text-xs font-semibold rounded-xl bg-[#556343] text-[#FCFBF7] hover:bg-[#445035] transition-colors">
                                Cari
                            </button>
                            @if($userSearch !== '')
                                <a href="{{ route('admin.dashboard') }}#manajemen-pengguna"
                                   class="px-2.5 py-2 text-xs font-semibold rounded-xl border border-[#DDD4C6] text-[#5A5952] hover:text-[#2C3026]">
                                    Reset
                                </a>
                            @endif
                        </form>
                        <span class="text-xs font-semibold px-3.5 py-2 rounded-full bg-[#EFE8DC] border border-[#E2D9C8] text-[#2C3026]">
                            Total {{ $users->total() }} Pengguna
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-[#2C3026]">
                        <thead>
                            <tr class="text-[10px] font-bold uppercase tracking-wider text-[#5A5952] border-b border-[#EDE5D8]">
                                <th class="py-3 px-3">Pengguna</th>
                                <th class="py-3 px-3">Role</th>
                                <th class="py-3 px-3">Bahan Tercatat</th>
                                <th class="py-3 px-3">Riwayat Konsumsi</th>
                                <th class="py-3 px-3">Tanggal Bergabung</th>
                                <th class="py-3 px-3 text-right">Aksi Otoritas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EDE5D8]">
                            @foreach($users as $u)
                                <tr data-user-search="{{ strtolower($u->name . ' ' . $u->email) }}"
                                    x-show="userQuery === '' || $el.dataset.userSearch.includes(userQuery.toLowerCase())"
                                    class="hover:bg-[#F7F3EB]/70 transition-colors">
                                    <td class="py-3 px-3">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-full bg-[#556343] text-[#FCFBF7] flex items-center justify-center font-bold text-xs uppercase shrink-0">
                                                {{ substr($u->name, 0, 2) }}
                                            </div>
                                            <div>
                                                <div class="font-semibold text-[#2C3026]">{{ $u->name }}</div>
                                                <div class="text-[10px] text-[#5A5952] font-mono">{{ $u->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-3">
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full {{ $u->isAdmin() ? 'bg-[#F8EFE0] text-[#7D5312]' : 'bg-[#E6EFE6] text-[#3A5A40]' }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $u->isAdmin() ? 'bg-[#7D5312]' : 'bg-[#3A5A40]' }}"></span>
                                            {{ $u->role }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 font-mono font-medium">
                                        {{ $u->food_items_count }} item
                                    </td>
                                    <td class="py-3 px-3 font-mono font-medium">
                                        {{ $u->usages_count }} aktivitas
                                    </td>
                                    <td class="py-3 px-3 text-[#5A5952]">
                                        {{ $u->created_at->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="py-3 px-3 text-right space-x-1.5">
                                        @if($u->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.toggle-role', $u) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="px-3 py-1 rounded-full text-[11px] font-semibold transition-all border border-[#DDD4C6] bg-[#F7F3EB] hover:bg-[#EFE8DC] text-[#2C3026]">
                                                    Ubah ke {{ $u->isAdmin() ? 'User' : 'Admin' }}
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline"
                                                  data-confirm="Hapus pengguna {{ $u->name }} beserta seluruh data stoknya?"
                                                  onsubmit="return confirm(this.dataset.confirm);">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1 rounded-full text-[11px] font-semibold transition-all bg-[#F7E6E4] hover:bg-[#F0D5D2] text-[#A6443A]">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-[10px] text-[#5F5E57] italic">(Akun Anda)</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($users->hasPages())
                    <div class="pt-3 border-t border-[#EDE5D8]">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>

            {{-- ── 5. Katalog Kurasi Kategori Makanan ──────────────────── --}}
            <div id="kategori-master" class="p-6 rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-[#EDE5D8]">
                    <div>
                        <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#7D5312]">Manajemen Kategori Makanan</span>
                        <h3 class="font-serif text-xl font-bold text-[#2C3026]">Katalog Kurasi Kategori Makanan ({{ count($categories) }})</h3>
                    </div>
                    <button type="button"
                            @click="$dispatch('open-category-modal', { mode: 'create' })"
                            class="btn-press inline-flex items-center gap-1 px-3.5 py-2 rounded-full text-xs font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] transition-colors shadow-xs">
                        <span>+ Tambah Kategori</span>
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pt-2">
                    @foreach($categories as $cat)
                        <div class="p-4 rounded-2xl bg-[#F7F3EB] border border-[#E5DDD0] flex flex-col justify-between space-y-3">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="text-2xl">{{ $cat['icon'] }}</span>
                                    <span class="text-[10px] font-bold text-[#3A5A40] bg-[#E6EFE6] px-2.5 py-0.5 rounded-full">
                                        {{ $cat['items_count'] }} Bahan Terdaftar
                                    </span>
                                </div>
                                <div>
                                    <h4 class="font-serif font-bold text-sm text-[#2C3026]">{{ $cat['name'] }}</h4>
                                    <p class="text-[11px] text-[#7D5312] font-medium mt-0.5">Lokasi: {{ $cat['default_storage'] }}</p>
                                    <p class="text-[10px] text-[#5A5952]">Masa simpan rata-rata: {{ $cat['avg_shelf_life'] }}</p>
                                </div>
                            </div>

                            @if(($cat['id'] ?? 0) > 0)
                                <div class="pt-2 border-t border-[#EDE5D8] flex items-center justify-between gap-2">
                                    <span class="text-[10px] font-semibold {{ ($cat['status'] ?? 'Aktif') === 'Aktif' ? 'text-[#3A5A40]' : 'text-[#A6443A]' }}">
                                        {{ $cat['status'] ?? 'Aktif' }}
                                    </span>
                                    <div class="flex items-center gap-1.5">
                                        <button type="button"
                                                @click="$dispatch('open-category-modal', @js(['mode' => 'edit', 'category' => $cat]))"
                                                class="px-2.5 py-1 rounded-full text-[10px] font-semibold border border-[#DDD4C6] bg-[#FCFBF7] hover:bg-[#EFE8DC] text-[#2C3026] transition-colors">
                                            Edit
                                        </button>
                                        <form method="POST"
                                              action="{{ route('admin.categories.destroy', $cat['id']) }}"
                                              data-confirm="Hapus kategori {{ $cat['name'] }} dari katalog?"
                                              onsubmit="return confirm(this.dataset.confirm);"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-[#F7E6E4] hover:bg-[#F0D5D2] text-[#A6443A] transition-colors">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
