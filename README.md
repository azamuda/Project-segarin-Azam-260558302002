# SegarIn — Sistem Manajemen Stok Dapur & Kontrol Kedaluwarsa

> **"Jangan sampai basi sebelum dimakan."**

**SegarIn** adalah aplikasi web manajemen stok bahan makanan dapur keluarga yang dikembangkan untuk membantu pengguna mencatat persediaan, memantau masa simpan secara terstruktur, mengurangi pemborosan makanan (*food waste*), serta merencanakan olahan menu sebelum bahan kedaluwarsa.

---

## Identitas Pengembang (Final Project Semester 1)

- **Nama Mahasiswa:** `<Nama Lengkap>`
- **NIM:** `<NIM>`
- **Program Studi / Kelas:** `<Program Studi / Kelas>`
- **Nama Aplikasi:** SegarIn
- **Nama Repository GitHub:** `project-segarin-<nama-anda>-<nim>`

---

## Deskripsi Singkat Aplikasi

Banyak rumah tangga mengalami pemborosan bahan makanan karena lupa menyimpan stok di kulkas, *freezer*, atau *pantry* hingga melewati tanggal kedaluwarsa. **SegarIn** hadir sebagai asisten dapur digital dengan desain **Warm Organic Editorial** yang tenang dan mudah digunakan untuk memantau kondisi kesegaran stok setiap hari.

---

## Fitur Utama

1. **Landing Page & Sistem Autentikasi**
   - Halaman depan informatif (*Hero*, *Fitur Utama*, *Galeri Dapur*, *Alur Kerja*, *Kisah Dapur Kita*, dan *Footer*).
   - Registrasi dan Login akun dengan pembagian peran **User (Keluarga)** dan **Admin** serta proteksi *middleware* rute.
2. **Dashboard Persediaan Reaktif**
   - Ringkasan status stok secara *real-time*: **Stok Aman**, **Hampir Kedaluwarsa**, **Sudah Kedaluwarsa**, dan **Total Bahan Makanan** beserta persentase kesegaran.
   - Panel *Smart Kitchen Monitoring* (panduan suhu ideal kulkas dan kelembaban) serta kartu aksi cepat.
   - Galeri inventaris interaktif dengan filter status langsung dan aksi *Selesai Diolah* / *Buang*.
3. **Inventaris Stok Bahan Dapur (`/inventory`)**
   - Tambah, ubah, cari, filter, dan hapus bahan makanan lengkap dengan kategori, lokasi penyimpanan (*Kulkas*, *Freezer*, *Crisper Box*, *Pantry*), jumlah/satuan, harga beli, tanggal kedaluwarsa, catatan, serta foto opsional.
4. **Daftar Belanja Keluarga (`/shopping`)**
   - Mencatat kebutuhan belanja dapur, menandai item yang sudah dibeli, dan menyinkronkan jumlah kebutuhan di sidebar.
5. **Saran Menu Olahan Cerdas — *Anti-Basi* (`/recipes`)**
   - Rekomendasi ide olahan masakan berdasarkan bahan yang tersedia atau hampir kedaluwarsa, disertai tombol eksekusi pemotongan stok otomatis.
6. **Riwayat Penggunaan & Statistik *Food Waste* (`/history`, `/statistics`)**
   - Pencatatan riwayat bahan yang dikonsumsi (*consumed*) vs terbuang (*wasted*) beserta analisis efisiensi dan estimasi nilai rupiah yang berhasil diselamatkan.
7. **Tips Penyimpanan & Profil Pengguna (`/tips`, `/profile`)**
   - Panduan penyimpanan bahan agar lebih tahan lama serta pengaturan profil dan keamanan akun pengguna.
8. **Panel Administrator (`/admin/dashboard`)**
   - Pantauan stok dapur pengguna, manajemen akun pengguna (*toggle role* Admin/User dan hapus akun), serta ringkasan kategori bahan master.

---

## Teknologi yang Digunakan

| Lapisan | Teknologi |
|---|---|
| **Bahasa Pemrograman** | PHP `^8.3` |
| **Backend Framework** | Laravel `^13.17` |
| **Interaktivitas UI** | Livewire `^4.4` (termasuk Alpine.js) |
| **Styling & Design System** | Tailwind CSS `^4.0` (`@tailwindcss/vite`) |
| **Asset Bundler** | Vite `^8.0` |
| **Database** | SQLite |
| **Pengujian Otomatis** | Pest PHP `^5.3` |

---

## Struktur Folder Project

```text
segarin/
├── app/
│   ├── Console/Commands/           # Artisan command kustom (AssignAdminRoleCommand)
│   ├── Http/
│   │   ├── Controllers/            # Controller Auth & AdminDashboardController
│   │   └── Middleware/             # Middleware otorisasi (EnsureUserIsAdmin)
│   ├── Livewire/
│   │   ├── Concerns/               # Trait sinkronisasi badge sidebar (SyncsAppShell)
│   │   └── User/                   # Komponen Livewire (Dashboard, InventoryManager, dll.)
│   ├── Models/                     # Model Eloquent (User, FoodItem, FoodUsage, ShoppingItem)
│   ├── Providers/                  # Service provider aplikasi
│   └── Services/                   # Layanan logika dapur & resep (KitchenAiService)
├── config/                         # Konfigurasi Laravel
├── database/
│   ├── migrations/                 # Skema tabel users, food_items, shopping_items, food_usages
│   └── seeders/                    # DatabaseSeeder (akun demo & data contoh)
├── public/
│   └── images/                     # Aset gambar editorial aplikasi
├── resources/
│   ├── css/app.css                 # Konfigurasi tema Tailwind CSS v4 (Warm Organic Editorial)
│   ├── js/app.js                   # Entry point JavaScript
│   └── views/
│       ├── admin/                  # Tampilan panel admin
│       ├── auth/                   # Halaman login & register
│       ├── components/             # Layout (app, guest), logo, dan footer
│       ├── livewire/user/          # Tampilan Blade seluruh komponen Livewire user
│       └── welcome.blade.php       # Landing page SegarIn
├── routes/
│   └── web.php                     # Definisi seluruh rute web, auth, user, dan admin
├── tests/
│   ├── Feature/                    # Feature tests (Auth, Dashboard, Inventory, Shopping, Admin, dll.)
│   └── Unit/                       # Unit tests
├── .env.example                    # Template konfigurasi environment
├── composer.json                   # Dependensi PHP / Laravel
├── package.json                    # Dependensi Node.js / Vite / Tailwind CSS
└── README.md                       # Dokumentasi project
```

---

## Prasyarat

Pastikan perangkat Anda telah terpasang:
- **PHP** >= 8.3 (ekstensi `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `fileinfo`)
- **Composer**
- **Node.js** & **NPM**

---

## Cara Instalasi

1. **Clone repository ini**
   ```bash
   git clone https://github.com/<username-github>/project-segarin-<nama-anda>-<nim>.git
   cd project-segarin-<nama-anda>-<nim>
   ```

2. **Install dependensi backend (PHP) dan frontend (NPM)**
   ```bash
   composer install
   npm install
   ```

3. **Siapkan file environment (`.env`) dan Application Key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Catatan: Pada Windows PowerShell, gunakan `Copy-Item .env.example .env` jika perintah `cp` tidak tersedia. Pastikan `DB_CONNECTION=sqlite` aktif di `.env`.)*

4. **Siapkan database SQLite, jalankan migrasi & seeder, serta tautkan storage**
   ```bash
   # Buat file SQLite kosong (Linux/macOS: touch database/database.sqlite)
   # Windows PowerShell: New-Item -ItemType File -Path database/database.sqlite -Force
   php artisan migrate --seed
   php artisan storage:link
   ```

5. **Build aset frontend produksi**
   ```bash
   npm run build
   ```

*(Opsional) Jika ingin mengaktifkan integrasi API Gemini untuk saran menu AI, isi variabel `GEMINI_API_KEY` pada file `.env`.*

---

## Cara Menjalankan Project

Jalankan server lokal Laravel:

```bash
php artisan serve
```

Atau jalankan server Laravel, queue listener, dan Vite dev server secara bersamaan dengan satu perintah:

```bash
composer run dev
```

Setelah server berjalan, buka browser dan akses:

```text
http://localhost:8000
```

---

## Akun Demo (Hasil Seeder)

Setelah menjalankan `php artisan migrate --seed`, Anda dapat langsung masuk menggunakan akun berikut (atau melalui tombol **Akses Uji Coba Cepat** di halaman `/login`):

| Peran | Nama | Email | Password |
|---|---|---|---|
| **User (Keluarga)** | Keluarga SegarIn | `demo@segarin.id` | `password123` |
| **Administrator** | Administrator SegarIn | `admin@segarin.id` | `password123` |

---

## Pengujian Otomatis

Aplikasi ini dilengkapi *automated test suite* menggunakan **Pest PHP** untuk memverifikasi autentikasi, dashboard, inventaris, daftar belanja, akses admin, dan fitur utama lainnya:

```bash
php artisan test --compact
```

*(Status pengujian terakhir: **44 passed, 179 assertions**.)*

---

## Preview Tampilan *(Opsional)*

> *Anda dapat menambahkan tangkapan layar aplikasi (Landing Page, Halaman Login/Register, dan Dashboard Persediaan) pada folder `docs/screenshots/` atau langsung menautkannya di bagian ini sebelum presentasi.*

- **Landing Page (`/`):** Hero editorial hangat, fitur utama, galeri dapur, alur kerja, testimoni, dan footer.
- **Autentikasi (`/login`, `/register`):** Layout *split-screen* editorial dengan pengisian demo cepat.
- **Dashboard (`/dashboard`):** Kartu statistik masa simpan, panduan suhu kulkas, galeri inventaris reaktif, dan saran olahan anti-basi.

---

Dibuat untuk memenuhi **Final Project Semester 1 — Pengembangan Aplikasi Web**.
