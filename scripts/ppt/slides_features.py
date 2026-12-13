# -*- coding: utf-8 -*-
"""Slide 9 sampai 17: Fitur Lanjutan, Admin, Logika, Keamanan, Deployment, Demo, Penutup."""

from pptx.enum.shapes import MSO_SHAPE
from pptx.enum.text import MSO_ANCHOR, PP_ALIGN

from .theme import (
    AMBER,
    CREAM,
    CREAM_2,
    GREEN,
    GREEN_2,
    H,
    HEAD,
    INK,
    LINE,
    M,
    MUTED,
    RED,
    SAGE,
    TERRA,
    TERRA_2,
    W,
    WHITE,
    bullets,
    card,
    head,
    rect,
    rgb,
    slide_new,
    text,
)


def build_feature_and_closing_slides(prs):
    # 9. FITUR USER 2
    s = slide_new(prs)
    head(s, "Fitur Pengguna \u00b7 2", "Belanja terencana, menu anti-basi.", 9)
    rows = [
        ("Daftar Belanja Keluarga", "Tambah, edit, hapus, dan centang item belanja. Bersihkan daftar selesai dengan sekali klik.", SAGE),
        ("Transfer ke Inventaris", "Item yang sudah dibeli dipindahkan otomatis ke stok \u2014 jumlah, satuan, lokasi, dan estimasi masa simpan terisi.", GREEN),
        ("Saran Menu Anti-Basi", "Ide masakan dari stok aktif dengan prioritas bahan hampir kedaluwarsa, lengkap langkah memasak.", TERRA),
        ("Potong Stok Otomatis", "Eksekusi resep langsung memotong stok bahan terkait dan mencatatnya ke riwayat.", TERRA_2),
    ]
    for i, (t, d, c) in enumerate(rows):
        y = 2.35 + i * 1.03
        rect(s, M, y, W - 2 * M, 0.9, fill=WHITE, line=LINE, radius=0.08)
        rect(s, M, y, 0.1, 0.9, fill=c, radius=0.4)
        text(s, M + 0.35, y + 0.24, 3.9, 0.45, t, size=14.5, color=GREEN, bold=True, font=HEAD)
        text(s, M + 4.4, y + 0.18, W - 2 * M - 4.7, 0.6, d, size=11.5, color=MUTED, spacing=1.15, anchor=MSO_ANCHOR.MIDDLE)

    # 10. FITUR USER 3
    s = slide_new(prs)
    head(s, "Fitur Pengguna \u00b7 3", "Asisten dapur AI & panduan penyimpanan.", 10)
    rect(s, M, 2.35, 6.05, 3.95, fill=GREEN, radius=0.06)
    text(s, M + 0.45, 2.65, 5.2, 0.4, "ASISTEN DAPUR AI  \u00b7  /assistant", size=10.5, color=TERRA, bold=True)
    text(s, M + 0.45, 3.0, 5.2, 0.6, "Tanya jawab seputar dapur", size=19, color=CREAM, bold=True, font=HEAD)
    bullets(
        s,
        M + 0.45,
        3.75,
        5.15,
        2.4,
        [
            "Ide resep dadakan dari stok aktif.",
            "Prioritas bahan yang hampir kedaluwarsa.",
            "Tips penyimpanan yang tepat.",
            "Pertanyaan cepat & reset obrolan.",
            "Gemini API + Smart Local Engine fallback.",
        ],
        size=12.5,
        color=rgb("#D6E1DA"),
        gap=9,
        dot=TERRA,
    )
    x2 = M + 6.05 + 0.4
    card(s, x2, 2.35, W - M - x2, 3.95, fill=WHITE)
    text(s, x2 + 0.45, 2.65, 4.5, 0.4, "PANDUAN PENYIMPANAN", size=10.5, color=TERRA_2, bold=True)
    text(s, x2 + 0.45, 3.0, 4.6, 0.6, "Tips per kategori bahan", size=19, color=GREEN, bold=True, font=HEAD)
    bullets(
        s,
        x2 + 0.45,
        3.75,
        4.6,
        2.4,
        [
            "Suhu ideal & durasi simpan.",
            "Anjuran Do & Don't.",
            "Pencarian dan filter kategori.",
            "Katalog: sayur, buah, daging, ikan, susu, bumbu.",
        ],
        size=12.5,
        gap=9,
        dot=SAGE,
    )

    # 11. FITUR USER 4
    s = slide_new(prs)
    head(s, "Fitur Pengguna \u00b7 4", "Riwayat penggunaan & statistik food waste.", 11)
    blocks = [
        (
            "Riwayat Penggunaan",
            [
                ("Log lengkap ", "bahan dikonsumsi maupun terbuang."),
                ("Pencarian ", "dan filter tipe penggunaan."),
                ("Filter waktu ", "7 hari / 30 hari / semua."),
                ("Pencatatan manual ", "yang dapat ditautkan ke stok."),
                ("Ekspor laporan ", "CSV dengan rate limit."),
            ],
            SAGE,
        ),
        (
            "Statistik Food Waste",
            [
                ("Konsumsi vs pemborosan ", "per periode."),
                ("Rasio efisiensi ", "dan total nilai belanja."),
                ("Estimasi kerugian ", "waste per kategori."),
                ("Tren 7 hari ", "terakhir."),
                ("Bahan paling sering ", "terbuang."),
            ],
            TERRA,
        ),
    ]
    for i, (title, items, c) in enumerate(blocks):
        x = M + i * (5.75 + 0.4)
        card(s, x, 2.35, 5.75, 3.95, fill=WHITE)
        rect(s, x, 2.35, 5.75, 0.1, fill=c, radius=0.4)
        text(s, x + 0.4, 2.65, 5.0, 0.45, title, size=18, color=GREEN, bold=True, font=HEAD)
        bullets(s, x + 0.4, 3.2, 5.0, 2.9, items, size=12.5, gap=9, dot=c)

    # 12. ADMIN
    s = slide_new(prs)
    head(s, "Panel Administrator", "Kontrol penuh atas platform dan katalog.", 12, "Area terpisah yang dilindungi middleware khusus admin.")
    blocks = [
        ("Statistik Platform", "Pantau ringkasan keseluruhan pengguna, stok lintas pengguna, dan kategori bahan master.", GREEN),
        ("Manajemen Pengguna", "Ubah peran User/Admin dan hapus akun langsung dari panel.", SAGE),
        ("Katalog Resep & Tips", "CRUD resep terkurasi dan tips penyimpanan untuk seluruh pengguna.", TERRA),
        ("Ekspor Laporan", "Unduh laporan penggunaan & waste seluruh platform dalam format CSV.", TERRA_2),
    ]
    cw = (W - 2 * M - 0.35) / 2
    for i, (t, d, c) in enumerate(blocks):
        col, row = i % 2, i // 2
        x = M + col * (cw + 0.35)
        y = 2.55 + row * 1.85
        card(s, x, y, cw, 1.6, fill=WHITE, accent=c)
        text(s, x + 0.4, y + 0.28, cw - 0.7, 0.4, t, size=15.5, color=GREEN, bold=True, font=HEAD)
        text(s, x + 0.4, y + 0.78, cw - 0.7, 0.7, d, size=11.5, color=MUTED, spacing=1.15)

    # 13. STATUS
    s = slide_new(prs)
    head(s, "Logika Inti", "Status kedaluwarsa dihitung otomatis.", 13, "Sisa hari dihitung dinamis dari tanggal kedaluwarsa setiap kali data dibaca.")
    status = [
        ("STOK AMAN", "> 3 hari", "Bahan masih memiliki masa simpan yang lega.", GREEN, rgb("#E4EFE8")),
        ("HAMPIR KEDALUWARSA", "0 \u2013 3 hari", "Prioritaskan untuk segera diolah.", AMBER, rgb("#F7EBD6")),
        ("KEDALUWARSA", "< 0 hari", "Sudah melewati tanggal, tandai wasted.", RED, rgb("#F5DEDA")),
    ]
    cw = (W - 2 * M - 2 * 0.4) / 3
    for i, (label, range_, desc, c, bg) in enumerate(status):
        x = M + i * (cw + 0.4)
        rect(s, x, 2.5, cw, 2.6, fill=bg, line=c, lw=1.25, radius=0.07)
        rect(s, x + 0.4, 2.85, cw - 0.8, 0.5, fill=c, radius=0.15)
        text(s, x + 0.4, 2.9, cw - 0.8, 0.4, label, size=11, color=WHITE, bold=True, align=PP_ALIGN.CENTER, anchor=MSO_ANCHOR.MIDDLE)
        text(s, x + 0.3, 3.55, cw - 0.6, 0.7, range_, size=30, color=c, bold=True, font=HEAD, align=PP_ALIGN.CENTER)
        text(s, x + 0.4, 4.35, cw - 0.8, 0.6, desc, size=11.5, color=INK, align=PP_ALIGN.CENTER, spacing=1.15)
    rect(s, M, 5.45, W - 2 * M, 1.0, fill=CREAM_2, radius=0.1)
    text(
        s,
        M + 0.35,
        5.58,
        W - 2 * M - 0.7,
        0.75,
        "Konstanta EXPIRING_SOON_DAYS = 3   \u00b7   accessor days_remaining   \u00b7   scope active / expired / expiringSoon / safe",
        size=12.5,
        color=GREEN_2,
        bold=True,
        anchor=MSO_ANCHOR.MIDDLE,
    )

    # 14. KEAMANAN
    s = slide_new(prs)
    head(s, "Keamanan & Kualitas", "Dibangun dengan praktik terbaik Laravel.", 14)
    left = [
        ("Security headers ", "CSP, HSTS, X-Frame-Options, Referrer-Policy."),
        ("Otorisasi berlapis ", "middleware EnsureUserIsAdmin."),
        ("CSRF & hashing ", "proteksi form dan kata sandi."),
        ("Rate limiting ", "pada endpoint ekspor laporan."),
        ("Validasi input ", "di setiap komponen Livewire."),
    ]
    right = [
        ("Pengujian Pest ", "Feature + Unit komprehensif."),
        ("Cakupan ", "auth, inventaris, admin, keamanan, deployment."),
        ("Factories & seeders ", "data uji konsisten."),
        ("Pint ", "format kode otomatis."),
        ("Deployment readiness ", "diuji otomatis."),
    ]
    card(s, M, 2.35, 5.65, 3.95, fill=WHITE)
    text(s, M + 0.4, 2.6, 4.8, 0.4, "HARDENING", size=10.5, color=TERRA_2, bold=True)
    bullets(s, M + 0.4, 3.05, 4.95, 3.0, left, size=12.5, gap=11)
    x2 = M + 5.65 + 0.45
    rect(s, x2, 2.35, 5.65, 3.95, fill=GREEN, radius=0.05)
    text(s, x2 + 0.4, 2.6, 4.8, 0.4, "PENGUJIAN", size=10.5, color=TERRA, bold=True)
    bullets(s, x2 + 0.4, 3.05, 4.95, 3.0, right, size=12.5, color=CREAM, gap=11, dot=TERRA)

    # 15. DEPLOYMENT
    s = slide_new(prs)
    head(s, "Deployment", "Siap berjalan di lingkungan produksi.", 15)
    items = [
        ("Vercel Serverless", "Entrypoint api/index.php dengan runtime vercel-php.", GREEN),
        ("PostgreSQL", "Database produksi, SQLite untuk pengembangan lokal.", SAGE),
        ("Supabase Storage", "Penyimpanan foto bahan opsional berbasis cloud.", TERRA),
        ("Sesi Aman", "Cookie terenkripsi, secure cookie, trusted proxies.", TERRA_2),
        ("Pengingat Harian", "segarin:send-expiry-reminders tiap 07:30 WIB.", GREEN),
        ("Fallback Lokal", "Tanpa API key, AI tetap jalan via Smart Local Engine.", SAGE),
    ]
    cw = (W - 2 * M - 2 * 0.3) / 3
    for i, (t, d, c) in enumerate(items):
        col, row = i % 3, i // 3
        x = M + col * (cw + 0.3)
        y = 2.4 + row * 1.85
        card(s, x, y, cw, 1.6, fill=WHITE, accent=c)
        text(s, x + 0.35, y + 0.3, cw - 0.6, 0.4, t, size=14.5, color=GREEN, bold=True, font=HEAD)
        text(s, x + 0.35, y + 0.8, cw - 0.6, 0.65, d, size=11, color=MUTED, spacing=1.15)

    # 16. DEMO
    s = slide_new(prs)
    head(s, "Menjalankan Aplikasi", "Siap dicoba dengan akun demo.", 16)
    rect(s, M, 2.35, 6.05, 3.95, fill=GREEN, radius=0.06)
    text(s, M + 0.4, 2.6, 5.2, 0.4, "LANGKAH CEPAT", size=10.5, color=TERRA, bold=True)
    cmds = [
        "composer install  &&  npm install",
        "cp .env.example .env  &&  php artisan key:generate",
        "php artisan migrate --seed",
        "php artisan storage:link",
        "npm run build",
        "composer run dev",
    ]
    yy = 3.05
    for c in cmds:
        rect(s, M + 0.4, yy, 5.25, 0.42, fill=rgb("#123026"), radius=0.15)
        text(s, M + 0.6, yy + 0.08, 4.9, 0.3, "$  " + c, size=10.5, color=rgb("#BFE3CE"), bold=True)
        yy += 0.52
    x2 = M + 6.05 + 0.4
    card(s, x2, 2.35, W - M - x2, 3.95, fill=WHITE)
    text(s, x2 + 0.45, 2.6, 4.6, 0.4, "AKUN DEMO", size=10.5, color=TERRA_2, bold=True)
    rows = [
        ("User Keluarga", "demo@segarin.id", "password123", GREEN),
        ("Administrator", "admin@segarin.id", "password123", TERRA),
    ]
    for i, (role, email, pw, c) in enumerate(rows):
        y = 3.1 + i * 1.35
        rect(s, x2 + 0.45, y, 4.6, 1.15, fill=CREAM, line=LINE, radius=0.1)
        rect(s, x2 + 0.45, y, 0.09, 1.15, fill=c, radius=0.4)
        text(s, x2 + 0.75, y + 0.15, 4.1, 0.3, role, size=13, color=GREEN, bold=True, font=HEAD)
        text(s, x2 + 0.75, y + 0.52, 4.1, 0.3, email, size=11.5, color=INK)
        text(s, x2 + 0.75, y + 0.8, 4.1, 0.28, "sandi: " + pw, size=10.5, color=MUTED)
    text(s, x2 + 0.45, 5.75, 4.6, 0.4, "Buka  http://localhost:8000", size=11.5, color=TERRA_2, bold=True)

    # 17. PENUTUP
    s = slide_new(prs, bg=GREEN)
    rect(s, 0, 0, 0.22, H, fill=TERRA)
    rect(s, 9.8, -1.4, 4.6, 4.6, fill=GREEN_2, shape=MSO_SHAPE.OVAL)
    rect(s, 11.4, 5.2, 3.0, 3.0, fill=None, line=TERRA, lw=1.5, shape=MSO_SHAPE.OVAL)
    text(s, M, 2.0, 8.0, 0.35, "TERIMA KASIH", size=12, color=TERRA, bold=True)
    text(s, M, 2.45, 9.2, 1.0, "SegarIn", size=66, color=CREAM, bold=True, font=HEAD)
    rect(s, M + 0.02, 3.6, 2.2, 0.05, fill=TERRA)
    text(s, M, 3.85, 8.6, 1.0, "Dapur lebih rapi, bahan lebih hemat,\nfood waste berkurang.", size=22, color=CREAM, italic=True, font=HEAD, spacing=1.25)
    text(s, M, 5.15, 8.6, 0.6, "SegarIn \u2014 Sistem Manajemen Stok Dapur & Kontrol Kedaluwarsa", size=13, color=rgb("#C9D6CE"))
    text(s, M, 6.4, 6.0, 0.35, "Azamuda  \u00b7  NIM 260558302002", size=14, color=CREAM, bold=True)
    text(s, W - M - 3.0, 6.4, 3.0, 0.35, "Final Project \u00b7 2026", size=11, color=rgb("#9DB3A8"), align=PP_ALIGN.RIGHT)
