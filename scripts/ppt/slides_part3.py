# -*- coding: utf-8 -*-
"""Slides 14 to 19: Limitations, Recommendations, References, Pure Visual Appendix, Closing."""

from pptx.enum.shapes import MSO_SHAPE
from pptx.enum.text import MSO_ANCHOR, PP_ALIGN

from .theme import (
    ASSETS_DIR,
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
    add_screenshot,
    card,
    head,
    num_badge,
    pill,
    rect,
    rgb,
    slide_new,
    text,
)


def build_part3_slides(prs):
    # =========================================================================
    # SLIDE 14 — CONCLUSION: CURRENT LIMITATIONS
    # =========================================================================
    s = slide_new(prs)
    head(
        s,
        "09  \u00b7  Conclusion & Evaluation",
        "Current Limitations",
        14,
        "Four areas outside the v1.0 scope that define clear opportunities for future versions.",
    )

    limits = [
        (
            "01",
            "Simulated Fridge Sensors",
            "The Smart Kitchen panel displays simulated temperature and humidity instead of real IoT sensors.",
            TERRA,
        ),
        (
            "02",
            "Manual Item Entry",
            "Groceries are added manually or from shopping lists; barcode and receipt scanning are not built yet.",
            RED,
        ),
        (
            "03",
            "Single Account per Kitchen",
            "Each kitchen inventory belongs to one user account without multi-member family sharing yet.",
            SAGE,
        ),
        (
            "04",
            "Web & Email Alerts Only",
            "Reminders appear inside the web app and daily 07:30 emails, without mobile push alerts.",
            TERRA_2,
        ),
    ]

    cw = (W - 2 * M - 0.34) / 2
    ch = 1.96
    for i, (num, title, desc, acc) in enumerate(limits):
        col, row = i % 2, i // 2
        lx = M + col * (cw + 0.34)
        ly = 2.15 + row * (ch + 0.24)
        card(s, lx, ly, cw, ch, fill=WHITE, accent=acc)
        num_badge(s, lx + 0.26, ly + 0.28, num, fill=acc, d=0.46, size=12)
        text(s, lx + 0.86, ly + 0.30, cw - 1.12, 0.38, title, size=15.5, color=GREEN, bold=True, font=HEAD)
        text(s, lx + 0.86, ly + 0.80, cw - 1.12, 0.95, desc, size=11.5, color=MUTED, spacing=1.24)

    card(s, M, 6.36, W - 2 * M, 0.38, fill=CREAM_2, line=LINE)
    text(
        s,
        M + 0.20,
        6.40,
        W - 2 * M - 0.40,
        0.30,
        "Note: None of these limits block daily kitchen tracking; each points directly to our next roadmap phase.",
        size=10,
        color=GREEN,
        bold=True,
        anchor=MSO_ANCHOR.MIDDLE,
    )

    # =========================================================================
    # SLIDE 15 — RECOMMENDATIONS & FUTURE WORK
    # =========================================================================
    s = slide_new(prs)
    head(
        s,
        "10  \u00b7  Recommendations",
        "Future Development Roadmap",
        15,
        "Practical upgrades to make kitchen tracking even faster, smarter, and collaborative.",
    )

    roadmap = [
        (
            "PHASE 1",
            "Barcode & Receipt OCR",
            "Scan barcodes or grocery receipts to fill item names and expiry dates automatically.",
            GREEN,
            True,
        ),
        (
            "PHASE 2",
            "Real IoT Fridge Sensors",
            "Connect the Smart Kitchen panel to live fridge temperature and humidity sensors.",
            TERRA,
            False,
        ),
        (
            "PHASE 3",
            "Shared Family Kitchen",
            "Let multiple family members share one stock list and shopping checklist in real time.",
            SAGE,
            False,
        ),
        (
            "PHASE 4",
            "PWA & Push Alerts",
            "Turn SegarIn into an installable mobile web app with instant push expiry reminders.",
            GREEN_2,
            True,
        ),
    ]

    rw = (W - 2 * M - 3 * 0.24) / 4
    for i, (tag, rtitle, rdesc, acc, dark) in enumerate(roadmap):
        rx = M + i * (rw + 0.24)
        bg = GREEN if dark else WHITE
        card(s, rx, 2.20, rw, 4.35, fill=bg, line=None if dark else LINE, accent=TERRA if dark else acc, top_accent=True)
        pill(s, rx + 0.22, 2.46, 1.15, 0.30, tag, fill=TERRA if dark else acc, color=WHITE, size=8.5)
        text(
            s,
            rx + 0.22,
            2.96,
            rw - 0.44,
            0.70,
            rtitle,
            size=16,
            color=CREAM if dark else GREEN,
            bold=True,
            font=HEAD,
            spacing=1.15,
        )
        text(
            s,
            rx + 0.22,
            3.82,
            rw - 0.44,
            2.40,
            rdesc,
            size=11.5,
            color=rgb("#D2DFD7") if dark else MUTED,
            spacing=1.25,
        )

    # =========================================================================
    # SLIDE 16 — REFERENCES
    # =========================================================================
    s = slide_new(prs)
    head(
        s,
        "10  \u00b7  References",
        "Bibliography & Documentation Sources",
        16,
        "Official framework docs, testing tools, cloud guides, and food waste studies.",
    )

    bibs = [
        ("01", "Laravel 13 Documentation", "laravel.com/docs \u2014 Routing, Eloquent ORM, Validation & Scheduler."),
        ("02", "Livewire 4 Documentation", "livewire.laravel.com \u2014 Reactive components, #[Locked] & wire actions."),
        ("03", "Tailwind CSS v4 & Alpine.js", "tailwindcss.com & alpinejs.dev \u2014 Styling and client interactivity."),
        ("04", "Pest 5 PHP Testing", "pestphp.com \u2014 Feature and Unit automated testing framework."),
        ("05", "Google Gemini API", "ai.google.dev \u2014 AI assistant and personalized meal planning."),
        ("06", "Vercel PHP & Supabase", "vercel.com & supabase.com \u2014 Serverless hosting and cloud storage."),
        ("07", "FAO Food Loss & Waste", "fao.org \u2014 Global guidance on household food waste reduction."),
        ("08", "Bappenas RI FLW Study", "Indonesian Food Loss & Waste study for local context."),
    ]
    bw = (W - 2 * M - 0.30) / 2
    bh = 0.96
    for i, (num, btitle, bdesc) in enumerate(bibs):
        col = i // 4
        row = i % 4
        bx = M + col * (bw + 0.30)
        by = 2.15 + row * (bh + 0.16)
        card(s, bx, by, bw, bh, fill=WHITE if row % 2 == 0 else CREAM_2, line=LINE)
        num_badge(s, bx + 0.18, by + 0.25, num, fill=GREEN if col == 0 else TERRA, d=0.42, size=10.5)
        text(s, bx + 0.74, by + 0.14, bw - 0.90, 0.28, btitle, size=12, color=GREEN, bold=True, font=HEAD)
        text(s, bx + 0.74, by + 0.44, bw - 0.90, 0.44, bdesc, size=9.8, color=MUTED, spacing=1.15)

    # =========================================================================
    # SLIDE 17 — APPENDIX 1: PURE UI SHOWCASE (LANDING & LOGIN)
    # =========================================================================
    s = slide_new(prs)
    head(
        s,
        "11  \u00b7  Appendix 1",
        "Application Screenshots: Landing & Login",
        17,
        "Public landing page and authentication portal of the SegarIn web application.",
    )

    sw = (W - 2 * M - 0.31) / 2
    # Left Card: Landing Page
    card(s, M, 2.22, sw, 4.18, fill=WHITE, line=LINE, accent=GREEN, top_accent=True)
    add_screenshot(s, ASSETS_DIR / "screen-landing.jpg", M + 0.16, 2.42, sw - 0.32, 2.90, border_color=LINE)
    text(s, M + 0.20, 5.44, sw - 0.40, 0.34, "1. Landing Page (/)", size=13.5, color=GREEN, bold=True, font=HEAD)
    text(
        s,
        M + 0.20,
        5.80,
        sw - 0.40,
        0.46,
        "Introduces SegarIn with live fridge temperature preview and quick call-to-action buttons.",
        size=10.2,
        color=MUTED,
        spacing=1.18,
    )

    # Right Card: Login Portal
    sx2 = M + sw + 0.31
    card(s, sx2, 2.22, sw, 4.18, fill=WHITE, line=LINE, accent=TERRA, top_accent=True)
    add_screenshot(s, ASSETS_DIR / "screen-login.jpg", sx2 + 0.16, 2.42, sw - 0.32, 2.90, border_color=LINE)
    text(s, sx2 + 0.20, 5.44, sw - 0.40, 0.34, "2. Login Portal (/login)", size=13.5, color=GREEN, bold=True, font=HEAD)
    text(
        s,
        sx2 + 0.20,
        5.80,
        sw - 0.40,
        0.46,
        "Split-screen login with email/password validation, Remember Me, and password reset.",
        size=10.2,
        color=MUTED,
        spacing=1.18,
    )

    # =========================================================================
    # SLIDE 18 — APPENDIX 2: PURE UI SHOWCASE (DASHBOARD, AI & STATISTICS)
    # =========================================================================
    s = slide_new(prs)
    head(
        s,
        "11  \u00b7  Appendix 2",
        "Application Screenshots: Core Features",
        18,
        "Live views of the Inventory Dashboard, AI Kitchen Assistant, and Food Waste Statistics.",
    )

    # Left Column: 2 Stacked Cards (Dashboard & AI Assistant)
    lw = 5.76
    ch = 2.24
    # Top-left: Dashboard
    card(s, M, 2.08, lw, ch, fill=WHITE, line=LINE)
    add_screenshot(s, ASSETS_DIR / "screen-dashboard.jpg", M + 0.14, 2.20, 3.82, 1.98, border_color=LINE)
    text(s, M + 4.08, 2.34, 1.56, 0.56, "3. Dashboard\n(/dashboard)", size=12, color=GREEN, bold=True, font=HEAD, spacing=1.12)
    text(
        s,
        M + 4.08,
        2.96,
        1.56,
        1.15,
        "Smart Kitchen fridge monitor and real-time freshness summary cards.",
        size=9.6,
        color=MUTED,
        spacing=1.2,
    )

    # Bottom-left: AI Assistant
    card(s, M, 4.48, lw, ch, fill=WHITE, line=LINE)
    add_screenshot(s, ASSETS_DIR / "screen-ai-assistant.jpg", M + 0.14, 4.60, 3.82, 1.98, border_color=LINE)
    text(s, M + 4.08, 4.74, 1.56, 0.56, "4. AI Assistant\n(/assistant)", size=12, color=GREEN, bold=True, font=HEAD, spacing=1.12)
    text(
        s,
        M + 4.08,
        5.36,
        1.56,
        1.15,
        "Stock-aware kitchen chat powered by Gemini AI with local fallback.",
        size=9.6,
        color=MUTED,
        spacing=1.2,
    )

    # Right Column: Featured Food Waste Statistics Card
    rx = M + lw + 0.31
    rw = W - M - rx
    card(s, rx, 2.08, rw, 4.64, fill=WHITE, line=LINE, accent=GREEN, top_accent=True)
    add_screenshot(s, ASSETS_DIR / "screen-statistics.jpg", rx + 0.16, 2.26, rw - 0.32, 3.16, border_color=LINE)
    text(
        s,
        rx + 0.22,
        5.54,
        rw - 0.44,
        0.34,
        "5. Food Waste Statistics (/statistics)",
        size=13.5,
        color=GREEN,
        bold=True,
        font=HEAD,
    )
    text(
        s,
        rx + 0.22,
        5.90,
        rw - 0.44,
        0.65,
        "Displays efficiency score, saved vs wasted items, rupiah loss estimate, 7-day daily chart, top wasted items, and CSV download.",
        size=10,
        color=MUTED,
        spacing=1.2,
    )

    # =========================================================================
    # SLIDE 19 — CLOSING (THANK YOU)
    # =========================================================================
    s = slide_new(prs, bg=GREEN)
    rect(s, 0, 0, 0.22, H, fill=TERRA)
    rect(s, 9.9, -1.3, 4.4, 4.4, fill=GREEN_2, shape=MSO_SHAPE.OVAL)
    rect(s, 11.2, 5.1, 3.0, 3.0, fill=None, line=TERRA, lw=1.5, shape=MSO_SHAPE.OVAL)

    text(s, M, 1.55, 8.5, 0.32, "THANK YOU FOR YOUR ATTENTION", size=11, color=TERRA, bold=True)
    text(s, M, 2.00, 9.0, 1.15, "SegarIn", size=62, color=CREAM, bold=True, font=HEAD)
    rect(s, M, 3.25, 2.2, 0.05, fill=TERRA)
    text(
        s,
        M,
        3.52,
        8.6,
        1.05,
        "\u201cA neater kitchen, smarter spending,\nand less food waste.\u201d",
        size=22,
        color=CREAM,
        italic=True,
        font=HEAD,
        spacing=1.25,
    )
    text(
        s,
        M,
        4.78,
        8.8,
        0.45,
        "Kitchen Stock Management & Expiration Control Web App",
        size=14,
        color=rgb("#C9D6CE"),
    )

    pill(s, M, 5.75, 2.85, 0.44, "Azam Muda Kafilaya", fill=TERRA, color=WHITE, size=10.5)
    pill(s, M + 3.00, 5.75, 1.95, 0.44, "260558302002", fill=GREEN_2, color=CREAM, size=10.5, line=TERRA)
    pill(s, M + 5.10, 5.75, 2.15, 0.44, "TRPL-A  \u00b7  Politeknik IDN", fill=GREEN_2, color=CREAM, size=10.5, line=SAGE)
    text(
        s,
        W - M - 3.6,
        5.82,
        3.6,
        0.35,
        "Final Project Semester 1 2026/2027  \u00b7  Live Demo & Q&A",
        size=10,
        color=rgb("#9DB3A8"),
        align=PP_ALIGN.RIGHT,
    )
