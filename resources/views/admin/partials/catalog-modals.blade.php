{{-- ── Modal CRUD Resep Kurasi Admin ────────────────────────────────────── --}}
<div x-data="{
        open: false,
        isEdit: false,
        formAction: '{{ route('admin.recipes.store') }}',
        title: '',
        category: 'Sayuran',
        category_slug: 'sayuran',
        prep_time: '15 Menit',
        difficulty: 'Mudah',
        keyword: '',
        ingredients: '',
        description: '',
        steps: '',
        openModal(payload) {
            this.isEdit = payload?.mode === 'edit' && payload?.recipe?.id;
            if (this.isEdit) {
                const r = payload.recipe;
                this.formAction = '{{ url('/admin/recipes') }}/' + r.id;
                this.title = r.title ?? '';
                this.category = r.category ?? 'Sayuran';
                this.category_slug = r.category_slug ?? 'sayuran';
                this.prep_time = r.prep_time ?? '15 Menit';
                this.difficulty = r.difficulty ?? 'Mudah';
                this.keyword = r.keyword ?? '';
                this.ingredients = Array.isArray(r.matched_ingredients) ? r.matched_ingredients.join(', ') : (r.target_ingredients ?? '');
                this.description = r.description ?? '';
                this.steps = Array.isArray(r.steps) ? r.steps.join('\n') : '';
            } else {
                this.formAction = '{{ route('admin.recipes.store') }}';
                this.title = '';
                this.category = 'Sayuran';
                this.category_slug = 'sayuran';
                this.prep_time = '15 Menit';
                this.difficulty = 'Mudah';
                this.keyword = '';
                this.ingredients = '';
                this.description = '';
                this.steps = '';
            }
            this.open = true;
            this.$nextTick(() => {
                const el = this.$el.querySelector('input:not([type=hidden]), select, textarea, button');
                if (el) el.focus();
            });
        }
     }"
     @open-recipe-modal.window="openModal($event.detail)">
    <x-ui.modal id="admin-recipe-modal"
                mode="alpine"
                alpineTitleExpression="isEdit ? 'Ubah Resep Kurasi' : 'Tambah Resep Kurasi'">
        <form :action="formAction" method="POST" class="p-6 space-y-4 text-xs">
            @csrf
            <template x-if="isEdit">
                <input type="hidden" name="_method" value="PATCH">
            </template>

            <div>
                <label for="admin-recipe-title" class="block font-semibold text-[#2C3026] mb-1">Judul Resep</label>
                <input id="admin-recipe-title" type="text" name="title" x-model="title" required maxlength="150"
                       placeholder="Misal: Tumis Kangkung Terasi"
                       class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] placeholder:text-[#5F5E57] outline-none focus:border-[#556343]" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="admin-recipe-category" class="block font-semibold text-[#2C3026] mb-1">Label Kategori Menu</label>
                    <input id="admin-recipe-category" type="text" name="category" x-model="category" required maxlength="80"
                           placeholder="Sayuran / Protein Nabati"
                           class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] placeholder:text-[#5F5E57] outline-none focus:border-[#556343]" />
                </div>
                <div>
                    <label for="admin-recipe-slug" class="block font-semibold text-[#2C3026] mb-1">Tab Filter Standar</label>
                    <select id="admin-recipe-slug" name="category_slug" x-model="category_slug" required
                            class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                        @foreach($recipeCategorySlugs as $slugKey => $slugLabel)
                            <option value="{{ $slugKey }}">{{ $slugLabel }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="admin-recipe-prep" class="block font-semibold text-[#2C3026] mb-1">Waktu Masak</label>
                    <input id="admin-recipe-prep" type="text" name="prep_time" x-model="prep_time" required maxlength="50"
                           placeholder="15 Menit"
                           class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] placeholder:text-[#5F5E57] outline-none focus:border-[#556343]" />
                </div>
                <div>
                    <label for="admin-recipe-difficulty" class="block font-semibold text-[#2C3026] mb-1">Tingkat Kesulitan</label>
                    <select id="admin-recipe-difficulty" name="difficulty" x-model="difficulty" required
                            class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                        @foreach($recipeDifficulties as $diff)
                            <option value="{{ $diff }}">{{ $diff }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="admin-recipe-ingredients" class="block font-semibold text-[#2C3026] mb-1">Bahan Utama (pisahkan dengan koma)</label>
                    <input id="admin-recipe-ingredients" type="text" name="ingredients" x-model="ingredients" required maxlength="1000"
                           placeholder="Bayam, Bawang Putih"
                           class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] placeholder:text-[#5F5E57] outline-none focus:border-[#556343]" />
                </div>
                <div>
                    <label for="admin-recipe-keyword" class="block font-semibold text-[#2C3026] mb-1">Kata Kunci Utama (Opsional)</label>
                    <input id="admin-recipe-keyword" type="text" name="keyword" x-model="keyword" maxlength="80"
                           placeholder="Bayam"
                           class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] placeholder:text-[#5F5E57] outline-none focus:border-[#556343]" />
                </div>
            </div>

            <div>
                <label for="admin-recipe-description" class="block font-semibold text-[#2C3026] mb-1">Deskripsi Singkat</label>
                <textarea id="admin-recipe-description" name="description" x-model="description" rows="2" required maxlength="600"
                          placeholder="Penjelasan manfaat resep untuk menyelamatkan bahan..."
                          class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] placeholder:text-[#5F5E57] outline-none focus:border-[#556343]"></textarea>
            </div>

            <div>
                <label for="admin-recipe-steps" class="block font-semibold text-[#2C3026] mb-1">Langkah Memasak (1 baris per langkah)</label>
                <textarea id="admin-recipe-steps" name="steps" x-model="steps" rows="4" required maxlength="3000"
                          placeholder="Panaskan minyak zaitun&#10;Tumis bawang putih hingga harum"
                          class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] placeholder:text-[#5F5E57] outline-none focus:border-[#556343]"></textarea>
            </div>

            <div class="pt-3 flex items-center justify-end gap-2 border-t border-[#EDE5D8]">
                <button type="button" @click="open = false" class="px-4 py-2 rounded-full font-semibold text-[#5A5952] hover:text-[#2C3026]">Batal</button>
                <button type="submit" class="btn-press px-5 py-2.5 rounded-full font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] shadow-btn">
                    <span x-text="isEdit ? 'Simpan Perubahan' : 'Simpan Resep'"></span>
                </button>
            </div>
        </form>
    </x-ui.modal>
</div>

{{-- ── Modal CRUD Tips Penyimpanan Admin ────────────────────────────────── --}}
<div x-data="{
        open: false,
        isEdit: false,
        formAction: '{{ route('admin.tips.store') }}',
        title: '',
        category: 'sayuran',
        storage: '',
        duration: '',
        priority: 'Standar',
        temp: '',
        do_guidance: '',
        dont_guidance: '',
        openModal(payload) {
            this.isEdit = payload?.mode === 'edit' && payload?.tip?.id;
            if (this.isEdit) {
                const t = payload.tip;
                this.formAction = '{{ url('/admin/tips') }}/' + t.id;
                this.title = t.title ?? '';
                this.category = t.category ?? 'sayuran';
                this.storage = t.storage ?? '';
                this.duration = t.duration ?? '';
                this.priority = t.priority ?? 'Standar';
                this.temp = t.temp ?? '';
                this.do_guidance = t.do_guidance ?? '';
                this.dont_guidance = t.dont_guidance ?? '';
            } else {
                this.formAction = '{{ route('admin.tips.store') }}';
                this.title = '';
                this.category = 'sayuran';
                this.storage = 'Crisper Box';
                this.duration = '5 - 7 Hari';
                this.priority = 'Standar';
                this.temp = '2°C - 5°C';
                this.do_guidance = '';
                this.dont_guidance = '';
            }
            this.open = true;
            this.$nextTick(() => {
                const el = this.$el.querySelector('input:not([type=hidden]), select, textarea, button');
                if (el) el.focus();
            });
        }
     }"
     @open-tip-modal.window="openModal($event.detail)">
    <x-ui.modal id="admin-tip-modal"
                mode="alpine"
                headerVariant="deep"
                alpineTitleExpression="isEdit ? 'Ubah Tips Penyimpanan' : 'Tambah Tips Penyimpanan'">
        <form :action="formAction" method="POST" class="p-6 space-y-4 text-xs">
            @csrf
            <template x-if="isEdit">
                <input type="hidden" name="_method" value="PATCH">
            </template>

            <div>
                <label for="admin-tip-title" class="block font-semibold text-[#2C3026] mb-1">Judul Panduan</label>
                <input id="admin-tip-title" type="text" name="title" x-model="title" required maxlength="150"
                       placeholder="Misal: Cara Menyimpan Daun Kemangi"
                       class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] placeholder:text-[#5F5E57] outline-none focus:border-[#556343]" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="admin-tip-category" class="block font-semibold text-[#2C3026] mb-1">Kategori</label>
                    <select id="admin-tip-category" name="category" x-model="category" required
                            class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                        @foreach($tipCategories as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="admin-tip-priority" class="block font-semibold text-[#2C3026] mb-1">Prioritas</label>
                    <select id="admin-tip-priority" name="priority" x-model="priority" required
                            class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                        @foreach($tipPriorities as $prio)
                            <option value="{{ $prio }}">{{ $prio }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label for="admin-tip-storage" class="block font-semibold text-[#2C3026] mb-1">Lokasi Simpan</label>
                    <input id="admin-tip-storage" type="text" name="storage" x-model="storage" required maxlength="120"
                           class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]" />
                </div>
                <div>
                    <label for="admin-tip-duration" class="block font-semibold text-[#2C3026] mb-1">Estimasi Tahan</label>
                    <input id="admin-tip-duration" type="text" name="duration" x-model="duration" required maxlength="80"
                           class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]" />
                </div>
                <div>
                    <label for="admin-tip-temp" class="block font-semibold text-[#2C3026] mb-1">Suhu Ideal</label>
                    <input id="admin-tip-temp" type="text" name="temp" x-model="temp" required maxlength="60"
                           class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]" />
                </div>
            </div>

            <div>
                <label for="admin-tip-do" class="block font-semibold text-[#3A5A40] mb-1">Langkah Dianjurkan (Do)</label>
                <textarea id="admin-tip-do" name="do_guidance" x-model="do_guidance" rows="2" required maxlength="1000"
                          class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]"></textarea>
            </div>

            <div>
                <label for="admin-tip-dont" class="block font-semibold text-[#A6443A] mb-1">Hindari Kesalahan (Don't)</label>
                <textarea id="admin-tip-dont" name="dont_guidance" x-model="dont_guidance" rows="2" required maxlength="1000"
                          class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]"></textarea>
            </div>

            <div class="pt-3 flex items-center justify-end gap-2 border-t border-[#EDE5D8]">
                <button type="button" @click="open = false" class="px-4 py-2 rounded-full font-semibold text-[#5A5952] hover:text-[#2C3026]">Batal</button>
                <button type="submit" class="btn-press px-5 py-2.5 rounded-full font-semibold text-[#FCFBF7] bg-[#39442B] hover:bg-[#2B3420] shadow-btn">
                    <span x-text="isEdit ? 'Simpan Perubahan' : 'Simpan Tips'"></span>
                </button>
            </div>
        </form>
    </x-ui.modal>
</div>

{{-- ── Modal CRUD Kategori Bahan Makanan Admin ──────────────────────────── --}}
<div x-data="{
        open: false,
        isEdit: false,
        formAction: '{{ route('admin.categories.store') }}',
        name: '',
        icon: '🥬',
        default_storage: 'Kulkas',
        avg_shelf_life: '5 - 7 Hari',
        status: 'Aktif',
        openModal(payload) {
            this.isEdit = payload?.mode === 'edit' && payload?.category?.id;
            if (this.isEdit) {
                const c = payload.category;
                this.formAction = '{{ url('/admin/categories') }}/' + c.id;
                this.name = c.name ?? '';
                this.icon = c.icon ?? '🥬';
                this.default_storage = c.default_storage ?? 'Kulkas';
                this.avg_shelf_life = c.avg_shelf_life ?? '5 - 7 Hari';
                this.status = c.status ?? 'Aktif';
            } else {
                this.formAction = '{{ route('admin.categories.store') }}';
                this.name = '';
                this.icon = '🥬';
                this.default_storage = 'Kulkas';
                this.avg_shelf_life = '5 - 7 Hari';
                this.status = 'Aktif';
            }
            this.open = true;
            this.$nextTick(() => {
                const el = this.$el.querySelector('input:not([type=hidden]), select, textarea, button');
                if (el) el.focus();
            });
        }
     }"
     @open-category-modal.window="openModal($event.detail)">
    <x-ui.modal id="admin-category-modal"
                mode="alpine"
                maxWidth="max-w-md"
                alpineTitleExpression="isEdit ? 'Ubah Kategori Bahan' : 'Tambah Kategori Bahan'">
        <form :action="formAction" method="POST" class="p-6 space-y-4 text-xs">
            @csrf
            <template x-if="isEdit">
                <input type="hidden" name="_method" value="PATCH">
            </template>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="sm:col-span-2">
                    <label for="admin-category-name" class="block font-semibold text-[#2C3026] mb-1">Nama Kategori</label>
                    <input id="admin-category-name" type="text" name="name" x-model="name" required maxlength="80"
                           placeholder="Misal: Umbi-umbian"
                           class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] placeholder:text-[#5F5E57] outline-none focus:border-[#556343]" />
                </div>
                <div>
                    <label for="admin-category-icon" class="block font-semibold text-[#2C3026] mb-1">Ikon Emoji</label>
                    <input id="admin-category-icon" type="text" name="icon" x-model="icon" maxlength="16"
                           placeholder="🥬"
                           class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] placeholder:text-[#5F5E57] outline-none focus:border-[#556343]" />
                </div>
            </div>

            <div>
                <label for="admin-category-storage" class="block font-semibold text-[#2C3026] mb-1">Lokasi Simpan Default</label>
                <input id="admin-category-storage" type="text" name="default_storage" x-model="default_storage" required maxlength="120"
                       placeholder="Crisper Box / Rak dapur"
                       class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] placeholder:text-[#5F5E57] outline-none focus:border-[#556343]" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="admin-category-shelf-life" class="block font-semibold text-[#2C3026] mb-1">Rata-rata Masa Simpan</label>
                    <input id="admin-category-shelf-life" type="text" name="avg_shelf_life" x-model="avg_shelf_life" required maxlength="80"
                           placeholder="5 - 10 Hari"
                           class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3.5 py-2.5 text-[#2C3026] placeholder:text-[#5F5E57] outline-none focus:border-[#556343]" />
                </div>
                <div>
                    <label for="admin-category-status" class="block font-semibold text-[#2C3026] mb-1">Status</label>
                    <select id="admin-category-status" name="status" x-model="status"
                            class="w-full rounded-xl bg-[#F7F3EB] border border-[#DDD4C6] px-3 py-2.5 text-[#2C3026] outline-none focus:border-[#556343]">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="pt-3 flex items-center justify-end gap-2 border-t border-[#EDE5D8]">
                <button type="button" @click="open = false" class="px-4 py-2 rounded-full font-semibold text-[#5A5952] hover:text-[#2C3026]">Batal</button>
                <button type="submit" class="btn-press px-5 py-2.5 rounded-full font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] shadow-btn">
                    <span x-text="isEdit ? 'Simpan Perubahan' : 'Simpan Kategori'"></span>
                </button>
            </div>
        </form>
    </x-ui.modal>
</div>
