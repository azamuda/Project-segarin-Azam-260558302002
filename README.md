# SegarIn — Sistem Manajemen Stok Dapur & Kontrol Kedaluwarsa

> **"Jangan sampai basi sebelum dimakan."**

**SegarIn** adalah aplikasi web manajemen stok bahan makanan dapur keluarga yang dirancang untuk membantu pengguna mencatat persediaan, memantau masa simpan bahan makanan secara terstruktur, merencanakan olahan menu sebelum bahan kedaluwarsa, serta menekan pemborosan pangan (*food waste*) di rumah tangga.

---

## Deskripsi Singkat Aplikasi

Bahan makanan yang tersimpan di kulkas, *freezer*, maupun rak dapur (*pantry*) sering kali terlewat hingga melewati masa simpannya, sehingga menimbulkan pemborosan makanan dan pengeluaran belanja berulang. **SegarIn** menghadirkan sistem pencatatan dapur digital dengan antarmuka bertema **Warm Organic Editorial** yang rapi, responsif, dan reaktif untuk memantau kondisi kesegaran bahan makanan setiap hari.

---

## Fitur Utama

1. **Landing Page Responsif**
   Halaman depan informatif yang menampilkan pengenalan aplikasi, sorotan fitur utama, galeri inspirasi tata kelola dapur, alur kerja 5 langkah, kisah pengguna, serta navigasi responsif untuk perangkat desktop maupun mobile.
2. **Autentikasi & Proteksi Sesi**
   Sistem registrasi, login dengan opsi *Remember Me*, tampilan/sembunyikan kata sandi, dan logout aman menggunakan sesi Laravel serta pembagian peran **User** dan **Admin**.
3. **Dashboard Persediaan & Kalkulasi Masa Simpan Otomatis**
   Menghitung otomatis kondisi stok menjadi **Stok Aman** (> 3 hari), **Hampir Kedaluwarsa** (0–3 hari), **Sudah Kedaluwarsa** (< 0 hari), total bahan aktif, serta persentase tingkat kesegaran dapur secara langsung.
4. **Simulasi Smart Kitchen Monitoring**
   Panel pemantauan suhu kulkas dan tingkat kelembaban yang diperbarui secara periodik pada dashboard, lengkap dengan opsi menampilkan atau menyembunyikan banner dapur.
5. **CRUD Inventaris Bahan Makanan**
   Pengelolaan data stok bahan (tambah, lihat, ubah, dan hapus) meliputi nama bahan, kategori, lokasi penyimpanan default otomatis (*Kulkas*, *Freezer*, *Crisper Box*, *Pantry*), jumlah & satuan, harga beli, tanggal beli, preset cepat tanggal kedaluwarsa, serta catatan.
6. **Upload & Manajemen Foto Bahan**
   Mendukung pengunggahan foto bahan makanan (`jpg`, `jpeg`, `png`, `webp`) beserta pratinjau, penggantian gambar saat penyuntingan, dan penghapusan foto.
7. **Pencarian, Multi-Filter, Sorting & Paginasi Inventaris**
   Pencarian nama bahan, penyaringan berdasarkan kategori, lokasi penyimpanan, dan status kedaluwarsa, pengurutan (*terdekat kedaluwarsa*, *terlama*, *nama A–Z*, *terbaru*), reset filter cepat, serta paginasi.
8. **Aksi Cepat Status Bahan (*Consumed* / *Wasted*)**
   Menandai bahan telah selesai diolah atau dibuang langsung dari Dashboard maupun Inventaris, sehingga stok aktif otomatis diperbarui dan dicatat ke log riwayat beserta estimasi nilainya.
9. **Daftar Belanja Keluarga**
   Pencatatan kebutuhan belanja dapur (tambah, edit, hapus, dan centang item yang sudah dibeli), tombol bersihkan daftar belanja selesai, serta pintasan menambah bahan inventaris langsung ke daftar belanja.
10. **Transfer Belanjaan ke Inventaris Otomatis**
    Memindahkan item belanja yang sudah dibeli (satuan maupun sekaligus) ke dalam inventaris stok lengkap dengan pemisahan otomatis jumlah/satuan, penentuan lokasi penyimpanan, dan estimasi masa simpan per kategori.
11. **Saran Menu Olahan *Anti-Basi* & Potong Stok Otomatis**
    Menyajikan daftar ide masakan berdasarkan kecocokan stok aktif dengan prioritas bahan yang hampir kedaluwarsa, lengkap dengan langkah memasak dan tombol eksekusi yang otomatis memotong stok bahan terkait.
12. **Perencana Menu Cerdas Sesuai Preferensi**
    Meracik rekomendasi menu olahan harian berdasarkan ketersediaan bahan di dapur dan preferensi masakan yang dimasukkan pengguna, beserta ringkasan bahan mendesak dan estimasi nilai bahan yang diselamatkan.
13. **Riwayat Penggunaan & Pencatatan Manual**
    Menampilkan log lengkap bahan yang dikonsumsi maupun terbuang dengan pencarian, filter tipe penggunaan, filter rentang waktu (7 hari / 30 hari / semua), penghapusan entri, serta formulir pencatatan manual yang dapat ditautkan ke stok aktif.
14. **Statistik & Analisis *Food Waste***
    Visualisasi ringkasan konsumsi vs pemborosan berdasarkan periode (mingguan, bulanan, tahunan, keseluruhan), rasio efisiensi dapur, total nilai belanja, estimasi kerugian *waste*, rincian per kategori, tren 7 hari terakhir, dan daftar bahan yang paling sering terbuang.
15. **Panduan & Tips Penyimpanan Bahan**
    Katalog panduan penyimpanan bahan makanan per kategori (sayuran, buah, daging, ikan, susu/minuman, bumbu & pantry) berisi suhu ideal, durasi simpan, serta anjuran *Do & Don't* dilengkapi fitur pencarian dan filter kategori.
16. **Manajemen Profil & Keamanan Kata Sandi**
    Halaman pengaturan akun untuk memperbarui nama pengguna, mengganti kata sandi secara aman dengan verifikasi sandi lama, serta melihat ringkasan aktivitas dapur pribadi.
17. **Panel Administrator & Manajemen Peran Pengguna**
    Halaman khusus admin yang dilindungi middleware untuk memantau statistik keseluruhan platform, galeri stok lintas pengguna, ringkasan kategori bahan master, serta mengelola akun pengguna (mengubah peran User/Admin dan menghapus akun).
18. **Sinkronisasi Real-Time Sidebar & Toast Notifikasi**
    Pembaruan otomatis angka badge pada menu Inventaris dan Daftar Belanja, sinkronisasi nama pengguna di tata letak aplikasi, serta notifikasi *toast* interaktif tanpa memuat ulang halaman.
19. **Tanya Asisten Dapur AI Interaktif (`/assistant`)**
    Antarmuka obrolan tanya-jawab seputar pengelolaan dapur, ide resep dadakan, prioritas bahan hampir kedaluwarsa, dan tips penyimpanan yang menjawab berdasarkan stok aktif pengguna serta mendukung pertanyaan cepat dan reset obrolan.

---

## Teknologi yang Digunakan

| Lapisan | Teknologi |
|---|---|
| **Bahasa Pemrograman** | PHP 8.3+ |
| **Backend Framework** | Laravel 13 |
| **Interaktivitas UI** | Livewire 4 & Alpine.js |
| **Styling** | Tailwind CSS v4 (`@tailwindcss/vite`) |
| **Asset Bundler** | Vite 8 |
| **Database** | SQLite (Lokal) / PostgreSQL (Produksi) |
| **Testing** | Pest 5 |
| **Integrasi AI (Opsional)** | Google Gemini API (dengan fallback *Smart Local Engine*) |
| **Deployment & Storage Produksi (Opsional)** | Vercel Serverless, PostgreSQL & Supabase Storage |

---

## Struktur Folder Project

```text
Project-segarin-Azam-260558302002/
├── api/
│   └── index.php                   # Entrypoint serverless Vercel
├── app/
│   ├── Console/Commands/           # Command Artisan kustom (segarin:make-admin, send-expiry-reminders)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/              # AdminDashboardController & AdminCatalogController
│   │   │   ├── Auth/               # LogoutController
│   │   │   ├── FoodWasteReportController.php
│   │   │   └── PublicFoodPhotoController.php
│   │   └── Middleware/             # EnsureUserIsAdmin & SecurityHeaders
│   ├── Livewire/
│   │   ├── Auth/                   # Login, Register, ForgotPassword & ResetPassword
│   │   ├── Concerns/               # Trait sinkronisasi badge & shell aplikasi
│   │   └── User/                   # Komponen Livewire pengguna (Dashboard, InventoryManager, dll.)
│   ├── Models/                     # User, FoodItem, FoodUsage, ShoppingItem, FoodCategory, CuratedRecipe, StorageTip
│   ├── Notifications/              # ExpiryDigestNotification (email pengingat kedaluwarsa)
│   ├── Providers/                  # Service provider aplikasi
│   ├── Services/                   # FoodInventoryService, CatalogService, KitchenAiService, Export, dll.
│   └── View/Composers/             # AppSidebarComposer untuk badge navigasi
├── bootstrap/                      # Inisialisasi aplikasi, trustProxies & SecurityHeaders
├── config/                         # File konfigurasi Laravel & katalog bawaan segarin.php
├── database/
│   ├── factories/                  # Model factory untuk pengujian
│   ├── migrations/                 # Skema 14 tabel (users, food_items, katalog, jobs, cache, dll.)
│   └── seeders/                    # Seeder data awal aplikasi (akun demo, admin, katalog, stok contoh)
├── lang/id/                        # File lokalisasi Bahasa Indonesia (auth, validation, passwords, pagination)
├── public/
│   ├── favicon.svg                 # Ikon brand SegarIn
│   └── images/                     # Aset gambar WebP antarmuka
├── resources/
│   ├── css/app.css                 # Konfigurasi tema Tailwind CSS v4
│   └── views/
│       ├── admin/                  # Tampilan panel administrator
│       ├── components/             # Layout utama (app, guest), reusable UI modal/card, dan footer
│       ├── errors/                 # Halaman error kustom (404)
│       ├── livewire/
│       │   ├── auth/               # Tampilan Livewire login, registrasi, forgot & reset password
│       │   └── user/               # Tampilan seluruh komponen Livewire pengguna
│       └── welcome.blade.php       # Halaman landing page SegarIn
├── routes/
│   ├── console.php                 # Definisi jadwal konsol Artisan (daily expiry reminders)
│   └── web.php                     # Definisi seluruh rute web, autentikasi, user, dan admin
├── scripts/                        # Utilitas skrip presentasi proyek
├── tests/
│   ├── Feature/                    # Feature tests aplikasi (Pest)
│   └── Unit/                       # Unit tests
├── .env.example                    # Template konfigurasi environment
├── composer.json                   # Daftar dependensi PHP / Laravel
├── package.json                    # Daftar dependensi Node.js / Vite / Tailwind CSS
├── phpunit.xml                     # Konfigurasi runner pengujian Pest / PHPUnit
├── vercel.json                     # Konfigurasi deployment & security headers Vercel
├── vite.config.js                  # Konfigurasi Vite & Tailwind CSS
└── README.md                       # Dokumentasi project
```

---

## Cara Instalasi

Pastikan perangkat Anda sudah terpasang **PHP >= 8.3**, **Composer**, serta **Node.js >= 20.19 (disarankan 22+) & NPM**.

1. **Clone repository**
   ```bash
   git clone https://github.com/azamuda/Project-segarin-Azam-260558302002.git
   cd Project-segarin-Azam-260558302002
   ```

2. **Install dependensi backend dan frontend**
   ```bash
   composer install
   npm install
   ```

3. **Siapkan file environment (`.env`) dan Application Key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Pada Windows PowerShell, gunakan `Copy-Item .env.example .env`. Pastikan konfigurasi `DB_CONNECTION=sqlite` aktif di dalam `.env`. Variabel `GEMINI_API_KEY`, `GEMINI_MODEL`, dan `SUPABASE_*` bersifat **opsional** — jika dibiarkan kosong, fitur Perencana Menu & Asisten Dapur AI tetap berjalan menggunakan Smart Local Engine dan unggah foto tersimpan ke disk `public` lokal.)*

4. **Siapkan database SQLite, jalankan migrasi & seeder, serta tautkan storage**
   - Linux / macOS:
     ```bash
     touch database/database.sqlite
     ```
   - Windows PowerShell:
     ```powershell
     New-Item -ItemType File -Path database/database.sqlite -Force
     ```
   Kemudian jalankan:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
   *(Perintah `php artisan storage:link` menautkan `public/storage` ke `storage/app/public` untuk unggahan foto di lingkungan lokal. Pada deployment serverless Vercel, penyimpanan foto otomatis ditangani oleh `FoodPhotoStorageService` melalui Supabase Storage sehingga tidak bergantung pada filesystem lokal.)*

5. **Build aset frontend**
   ```bash
   npm run build
   ```

---

## Akun Demo & Administrator

Perintah `php artisan migrate --seed` otomatis membuat dua akun uji siap pakai beserta contoh stok awal dapur:

| Peran | Email | Kata Sandi |
|---|---|---|
| **User Keluarga** | `demo@segarin.id` | `password123` |
| **Administrator** | `admin@segarin.id` | `password123` |

Untuk menetapkan akun terdaftar lainnya sebagai Administrator melalui CLI, gunakan perintah Artisan kustom:

```bash
php artisan segarin:make-admin email@contoh.com
```

---

## Cara Menjalankan Project

Jalankan server pengembangan Laravel dengan perintah:

```bash
php artisan serve
```

Atau jalankan server Laravel, queue listener, dan Vite secara bersamaan:

```bash
composer run dev
```

Setelah server aktif, buka browser dan akses:

```text
http://localhost:8000
```

### Menjalankan Pengujian Otomatis

Untuk memverifikasi seluruh suite pengujian Pest (`Feature` & `Unit`), jalankan:

```bash
php artisan test
```
