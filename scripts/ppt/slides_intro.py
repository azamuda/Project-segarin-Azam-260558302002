# -*- coding: utf-8 -*-
"""Slide 1 sampai 8: Cover, Latar Belakang, Solusi, Tujuan, Teknologi, Arsitektur, Alur, Fitur 1."""

from pptx.enum.shapes import MSO_SHAPE
from pptx.enum.text import MSO_ANCHOR, PP_ALIGN

from .theme import (
    CREAM,
    CREAM_2,
    GREEN,
    GREEN_2,
    H,
    HEAD,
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
    num_badge,
    rect,
    rgb,
    slide_new,
    text,
)


def build_intro_slides(prs):
    # 1. COVER
    s = slide_new(prs, bg=GREEN)
    rect(s, 0, 0, 0.22, H, fill=TERRA)
    rect(s, 10.4, -1.2, 4.2, 4.2, fill=GREEN_2, shape=MSO_SHAPE.OVAL)
    rect(s, 11.6, 5.6, 2.6, 2.6, fill=None, line=TERRA, lw=1.5, shape=MSO_SHAPE.OVAL)
    rect(s, 9.7, 4.6, 1.4, 1.4, fill=TERRA, shape=MSO_SHAPE.OVAL)

    text(s, M, 1.35, 8.0, 0.35, "FINAL PROJECT  \u00b7  APLIKASI WEB", size=12, color=TERRA, bold=True)
    text(s, M, 1.85, 9.0, 1.5, "SegarIn", size=84, color=CREAM, bold=True, font=HEAD, spacing=0.95)
    rect(s, M + 0.02, 3.35, 2.2, 0.05, fill=TERRA)
    text(s, M, 3.62, 8.6, 1.1, "\u201cJangan sampai basi sebelum dimakan.\u201d", size=24, color=CREAM, italic=True, font=HEAD)
    text(
        s,
        M,
        4.55,
        8.2,
        1.0,
        "Sistem Manajemen Stok Dapur & Kontrol Kedaluwarsa\nberbasis Laravel 13 dan Livewire 4",
        size=15,
        color=rgb("#C9D6CE"),
        spacing=1.25,
    )
    text(s, M, 6.35, 5.0, 0.3, "Disusun oleh", size=10, color=TERRA, bold=True)
    text(s, M, 6.65, 6.0, 0.35, "Azamuda  \u00b7  NIM 260558302002", size=15, color=CREAM, bold=True)
    text(s, W - M - 3.2, 6.65, 3.2, 0.35, "Teknologi Web  \u00b7  2026", size=11, color=rgb("#9DB3A8"), align=PP_ALIGN.RIGHT)

    # 2. MASALAH
    s = slide_new(prs)
    head(
        s,
        "Latar Belakang",
        "Bahan makanan sering terlewat, lalu terbuang.",
        2,
        "Kulkas, freezer, dan rak dapur menyimpan banyak bahan \u2014 tetapi tanpa catatan, kesegarannya sulit dipantau.",
    )
    cards = [
        ("Stok tidak tercatat", "Bahan tersimpan di banyak tempat dan jumlahnya tidak diketahui, sehingga mudah terlupakan.", TERRA),
        ("Tanggal simpan terlupa", "Masa simpan tiap bahan berbeda; tanpa pengingat, bahan melewati tanggal sebelum diolah.", SAGE),
        ("Belanja berulang & boros", "Bahan yang terbuang memicu pembelian ulang dan pemborosan uang rumah tangga.", RED),
    ]
    cw = (W - 2 * M - 2 * 0.35) / 3
    for i, (t, d, c) in enumerate(cards):
        x = M + i * (cw + 0.35)
        card(s, x, 2.85, cw, 2.35, accent=c)
        text(s, x + 0.35, 3.1, cw - 0.6, 0.45, t, size=17, color=GREEN, bold=True, font=HEAD)
        text(s, x + 0.35, 3.65, cw - 0.6, 1.4, d, size=12.5, color=MUTED, spacing=1.2)

    rect(s, M, 5.55, W - 2 * M, 0.95, fill=CREAM_2, radius=0.1)
    rect(s, M, 5.55, 0.1, 0.95, fill=TERRA, radius=0.4)
    text(
        s,
        M + 0.35,
        5.72,
        W - 2 * M - 0.7,
        0.65,
        "Dampak nyata:  uang belanja terbuang  \u00b7  gizi hilang  \u00b7  sampah pangan rumah tangga bertambah.",
        size=14.5,
        color=GREEN_2,
        bold=True,
        anchor=MSO_ANCHOR.MIDDLE,
    )

    # 3. SOLUSI
    s = slide_new(prs)
    head(
        s,
        "Solusi",
        "SegarIn \u2014 dapur digital yang menjaga bahan tetap segar.",
        3,
        "Satu aplikasi untuk mencatat stok, memantau masa simpan, merencanakan olahan, dan menekan food waste.",
    )
    feats = [
        ("Catat", "Semua bahan, kategori, lokasi, jumlah, harga, dan tanggal kedaluwarsa dalam satu tempat."),
        ("Pantau", "Status kesegaran dihitung otomatis setiap hari: aman, hampir kedaluwarsa, atau kedaluwarsa."),
        ("Olah", "Saran menu anti-basi dan asisten dapur AI membantu menghabiskan bahan tepat waktu."),
        ("Evaluasi", "Statistik konsumsi vs pemborosan menunjukkan efisiensi dan kerugian dapur."),
    ]
    cw = (W - 2 * M - 3 * 0.3) / 4
    for i, (t, d) in enumerate(feats):
        x = M + i * (cw + 0.3)
        dark = i % 2 == 0
        card(s, x, 2.8, cw, 3.1, fill=GREEN if dark else WHITE)
        text(s, x + 0.3, 3.05, cw - 0.6, 0.35, f"0{i + 1}", size=13, color=TERRA if dark else TERRA_2, bold=True)
        text(s, x + 0.3, 3.45, cw - 0.6, 0.45, t, size=22, color=CREAM if dark else GREEN, bold=True, font=HEAD)
        text(s, x + 0.3, 4.05, cw - 0.6, 1.6, d, size=12.5, color=rgb("#C9D6CE") if dark else MUTED, spacing=1.22)

    # 4. TUJUAN
    s = slide_new(prs)
    head(s, "Tujuan & Manfaat", "Mengubah cara rumah tangga mengelola dapur.", 4)
    rect(s, M, 2.35, 5.65, 3.95, fill=WHITE, line=LINE, radius=0.05)
    rect(s, M, 2.35, 5.65, 0.1, fill=GREEN, radius=0.4)
    text(s, M + 0.45, 2.7, 5.0, 0.4, "TUJUAN", size=11, color=TERRA_2, bold=True)
    bullets(
        s,
        M + 0.45,
        3.15,
        4.95,
        3.0,
        [
            ("Membangun aplikasi web ", "pencatatan stok bahan makanan yang terstruktur."),
            ("Mengotomatiskan ", "perhitungan masa simpan dan status kedaluwarsa."),
            ("Menyediakan ", "rekomendasi olahan berbasis stok aktif."),
            ("Menyajikan ", "analisis food waste sebagai dasar evaluasi."),
        ],
        size=13.5,
        gap=13,
    )
    x2 = M + 5.65 + 0.45
    rect(s, x2, 2.35, 5.65, 3.95, fill=GREEN, radius=0.05)
    text(s, x2 + 0.45, 2.7, 5.0, 0.4, "MANFAAT", size=11, color=TERRA, bold=True)
    bullets(
        s,
        x2 + 0.45,
        3.15,
        4.95,
        3.0,
        [
            "Mengurangi bahan yang terbuang sia-sia.",
            "Menghemat pengeluaran belanja rumah tangga.",
            "Membantu memilih menu dari bahan yang mendesak diolah.",
            "Meningkatkan kesadaran akan konsumsi pangan yang bijak.",
        ],
        size=13.5,
        color=CREAM,
        gap=13,
        dot=TERRA,
    )

    # 5. TEKNOLOGI
    s = slide_new(prs)
    head(s, "Teknologi", "Stack modern, ringan, dan siap produksi.", 5)
    tech = [
        ("PHP 8.3+", "Bahasa pemrograman"),
        ("Laravel 13", "Framework backend"),
        ("Livewire 4", "Interaktivitas UI reaktif"),
        ("Alpine.js", "Interaksi sisi klien"),
        ("Tailwind CSS v4", "Styling utility-first"),
        ("Vite 8", "Asset bundler"),
        ("SQLite / PostgreSQL", "Database lokal & produksi"),
        ("Pest 5", "Framework pengujian"),
        ("Google Gemini API", "AI opsional + fallback lokal"),
        ("Vercel Serverless", "Deployment produksi"),
    ]
    cw = (W - 2 * M - 4 * 0.28) / 5
    ch = 1.55
    for i, (name, role) in enumerate(tech):
        col, row = i % 5, i // 5
        x = M + col * (cw + 0.28)
        y = 2.4 + row * (ch + 0.3)
        card(s, x, y, cw, ch, fill=WHITE if row == 0 else CREAM_2)
        text(s, x + 0.25, y + 0.3, cw - 0.5, 0.6, name, size=14.5, color=GREEN, bold=True, font=HEAD, spacing=1.0)
        text(s, x + 0.25, y + 0.95, cw - 0.5, 0.4, role, size=10.5, color=MUTED)

    # 6. ARSITEKTUR
    s = slide_new(prs)
    head(
        s,
        "Arsitektur",
        "Layered architecture ala Laravel.",
        6,
        "Pemisahan tanggung jawab yang jelas antara tampilan, logika aplikasi, domain, dan data.",
    )
    layers = [
        ("Presentation", "Livewire Components \u00b7 Blade Views \u00b7 Tailwind CSS", GREEN),
        ("Application", "Controllers \u00b7 Middleware \u00b7 Console Commands", SAGE),
        ("Domain / Service", "FoodInventoryService \u00b7 KitchenAiService \u00b7 ExpiryReminderService", TERRA_2),
        ("Data", "Eloquent Models \u00b7 Migrations \u00b7 Seeders \u00b7 SQLite / PostgreSQL", TERRA),
    ]
    lw = 6.6
    for i, (name, desc, c) in enumerate(layers):
        y = 2.4 + i * 0.98
        rect(s, M, y, lw, 0.78, fill=WHITE, line=LINE, radius=0.08)
        rect(s, M, y, 0.1, 0.78, fill=c, radius=0.4)
        text(s, M + 0.35, y + 0.14, 2.3, 0.5, name, size=14.5, color=GREEN, bold=True, font=HEAD)
        text(s, M + 2.55, y + 0.2, lw - 2.8, 0.5, desc, size=11, color=MUTED)

    fx = M + lw + 0.4
    rect(s, fx, 2.4, W - M - fx, 3.68, fill=GREEN, radius=0.06)
    text(s, fx + 0.35, 2.65, 4.0, 0.35, "STRUKTUR FOLDER", size=10.5, color=TERRA, bold=True)
    bullets(
        s,
        fx + 0.35,
        3.05,
        W - M - fx - 0.65,
        2.9,
        [
            "app/Livewire  \u2014 komponen UI",
            "app/Services  \u2014 logika bisnis",
            "app/Models  \u2014 model Eloquent",
            "database/  \u2014 migrasi & seeder",
            "tests/  \u2014 Feature & Unit",
        ],
        size=12,
        color=CREAM,
        gap=9,
        dot=TERRA,
    )

    # 7. ALUR
    s = slide_new(prs)
    head(s, "Alur Kerja", "Lima langkah menjaga dapur tetap segar.", 7)
    steps = [
        ("Catat bahan", "Tambah bahan, lokasi, jumlah, dan tanggal kedaluwarsa."),
        ("Pantau status", "Dashboard menghitung kesegaran secara otomatis."),
        ("Rencanakan olah", "Saran menu & asisten AI memprioritaskan bahan mendesak."),
        ("Olah / tandai", "Tandai consumed atau wasted, stok terpotong otomatis."),
        ("Evaluasi", "Statistik food waste menunjukkan efisiensi dapur."),
    ]
    cw = (W - 2 * M - 4 * 0.22) / 5
    for i, (t, d) in enumerate(steps):
        x = M + i * (cw + 0.22)
        rect(s, x, 2.5, cw, 3.35, fill=WHITE, line=LINE, radius=0.07)
        num_badge(s, x + 0.28, 2.78, i + 1, fill=GREEN if i % 2 == 0 else TERRA)
        text(s, x + 0.28, 3.55, cw - 0.56, 0.6, t, size=15, color=GREEN, bold=True, font=HEAD, spacing=1.0)
        text(s, x + 0.28, 4.2, cw - 0.56, 1.4, d, size=11.5, color=MUTED, spacing=1.2)
        if i < 4:
            text(s, x + cw - 0.02, 3.95, 0.25, 0.4, "\u203a", size=26, color=TERRA, bold=True, align=PP_ALIGN.CENTER)

    # 8. FITUR USER 1
    s = slide_new(prs)
    head(s, "Fitur Pengguna \u00b7 1", "Dashboard & inventaris yang informatif.", 8)
    blocks = [
        (
            "Dashboard Persediaan",
            [
                ("Ringkasan otomatis ", "stok aman, hampir kedaluwarsa, dan kedaluwarsa."),
                ("Persentase kesegaran ", "dapur dihitung real-time."),
                ("Simulasi Smart Kitchen ", "suhu & kelembaban kulkas."),
                ("Aksi cepat ", "Consumed / Wasted langsung dari kartu."),
            ],
            GREEN,
        ),
        (
            "CRUD Inventaris",
            [
                ("Kelola penuh ", "tambah, lihat, ubah, hapus bahan."),
                ("Upload foto ", "jpg, png, webp dengan pratinjau."),
                ("Cari, filter, sort, ", "paginasi inventaris."),
                ("Preset tanggal ", "kedaluwarsa & lokasi default per kategori."),
            ],
            TERRA,
        ),
    ]
    for i, (title, items, c) in enumerate(blocks):
        x = M + i * (5.75 + 0.4)
        card(s, x, 2.35, 5.75, 3.95, fill=WHITE)
        rect(s, x, 2.35, 5.75, 0.1, fill=c, radius=0.4)
        text(s, x + 0.4, 2.65, 5.0, 0.45, title, size=18, color=GREEN, bold=True, font=HEAD)
        bullets(s, x + 0.4, 3.2, 5.0, 2.9, items, size=12.5, gap=12, dot=c)
