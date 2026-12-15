# -*- coding: utf-8 -*-
"""Slides 8 to 13: System Design (Use Case & ERD), Implementation, Testing, Results, Conclusion."""

from pptx.enum.shapes import MSO_SHAPE
from pptx.enum.text import MSO_ANCHOR, PP_ALIGN
from pptx.util import Inches, Pt

from .theme import (
    AMBER,
    AMBER_SOFT,
    ASSETS_DIR,
    CODE_BG,
    CREAM,
    CREAM_2,
    GREEN,
    GREEN_2,
    HEAD,
    INK,
    LINE,
    M,
    MINT_SOFT,
    MONO,
    MUTED,
    RED,
    RED_SOFT,
    SAGE,
    TERRA,
    TERRA_2,
    W,
    WHITE,
    add_screenshot,
    bullets,
    card,
    connector_line,
    head,
    kpi_card,
    num_badge,
    pill,
    rect,
    rgb,
    slide_new,
    styled_table,
    text,
)


def build_part2_slides(prs):
    # =========================================================================
    # SLIDE 8 — SYSTEM DESIGN: USE CASE DIAGRAM & 4-LAYER ARCHITECTURE
    # =========================================================================
    s = slide_new(prs)
    head(
        s,
        "05  \u00b7  System Design",
        "Use Case Diagram & System Architecture",
        8,
        "How each actor interacts with SegarIn and how the backend and frontend layers connect.",
    )

    card(s, M, 2.12, 8.15, 4.55, fill=WHITE, line=LINE)
    text(s, M + 0.22, 2.26, 4.5, 0.28, "SEGARIN USE CASE DIAGRAM", size=10, color=TERRA_2, bold=True)

    bx, by, bw, bh = M + 1.95, 2.58, 4.25, 3.92
    rect(s, bx, by, bw, bh, fill=CREAM, line=GREEN, lw=1.4, radius=0.04)
    text(s, bx + 0.15, by + 0.08, bw - 0.30, 0.26, "SegarIn Web System", size=10.5, color=GREEN, bold=True, align=PP_ALIGN.CENTER)

    use_cases = [
        ("Landing, Login & Register", 2.94, GREEN_2),
        ("Dashboard & Freshness Status", 3.44, GREEN),
        ("Inventory CRUD & Photos", 3.94, GREEN),
        ("Shopping List & Auto-Transfer", 4.44, GREEN),
        ("Anti-Waste Recipes & AI Chat", 4.94, TERRA_2),
        ("History, Stats & CSV Export", 5.44, TERRA_2),
        ("Manage Users & Master Catalog", 5.94, RED),
    ]
    uc_x = bx + 0.42
    uc_w = bw - 0.84
    uc_h = 0.40
    for label, uy, col in use_cases:
        sh = rect(s, uc_x, uy, uc_w, uc_h, fill=WHITE, line=col, lw=1.2, shape=MSO_SHAPE.OVAL)
        tf = sh.text_frame
        tf.margin_left = tf.margin_right = Inches(0.1)
        tf.margin_top = tf.margin_bottom = 0
        tf.vertical_anchor = MSO_ANCHOR.MIDDLE
        p = tf.paragraphs[0]
        p.alignment = PP_ALIGN.CENTER
        r = p.add_run()
        r.text = label
        r.font.size = Pt(9.2)
        r.font.bold = True
        r.font.name = "Segoe UI"
        r.font.color.rgb = INK

    pill(s, M + 0.18, 2.86, 1.48, 0.48, "Guest", fill=SAGE, color=WHITE, size=10)
    pill(s, M + 0.18, 4.35, 1.48, 0.56, "Family\nUser", fill=GREEN, color=WHITE, size=10)
    pill(s, bx + bw + 0.25, 5.15, 1.48, 0.56, "Admin", fill=TERRA, color=WHITE, size=10)

    connector_line(s, M + 1.66, 3.10, uc_x, 3.14, color=SAGE, width_pt=1.3)
    for uy in (3.14, 3.64, 4.14, 4.64, 5.14, 5.64):
        connector_line(s, M + 1.66, 4.63, uc_x, uy, color=GREEN, width_pt=1.2)
    for uy in (3.14, 5.64, 6.14):
        connector_line(s, bx + bw + 0.25, 5.43, uc_x + uc_w, uy, color=TERRA, width_pt=1.3)

    ax = M + 8.38
    aw = W - M - ax
    card(s, ax, 2.12, aw, 4.55, fill=GREEN, line=None)
    text(s, ax + 0.22, 2.26, aw - 0.44, 0.28, "4-LAYER ARCHITECTURE", size=10, color=TERRA, bold=True)
    layers = [
        ("Presentation", "Livewire 4 \u00b7 Blade \u00b7 Tailwind CSS v4", TERRA),
        ("Application", "Controllers \u00b7 Middleware \u00b7 Commands", SAGE),
        ("Domain / Service", "FoodInventory \u00b7 KitchenAi \u00b7 Catalog", AMBER),
        ("Data Layer", "7 Eloquent Models \u00b7 SQLite / Postgres", CREAM_2),
    ]
    for i, (lname, ldesc, lcol) in enumerate(layers):
        ly = 2.68 + i * 0.96
        rect(s, ax + 0.22, ly, aw - 0.44, 0.82, fill=GREEN_2, line=lcol, lw=1.0, radius=0.08)
        text(s, ax + 0.36, ly + 0.12, aw - 0.72, 0.28, lname, size=12, color=CREAM, bold=True, font=HEAD)
        text(s, ax + 0.36, ly + 0.44, aw - 0.72, 0.28, ldesc, size=9.2, color=rgb("#C9D6CE"))

    # =========================================================================
    # SLIDE 9 — SYSTEM DESIGN: ENTITY RELATIONSHIP DIAGRAM (ERD)
    # =========================================================================
    s = slide_new(prs)
    head(
        s,
        "05  \u00b7  System Design",
        "Entity Relationship Diagram (ERD)",
        9,
        "7 normalized database tables covering user inventory, usage logs, and admin master catalogs.",
    )

    def erd_box(x, y, w, h, title, cols_text, header_col=GREEN):
        card(s, x, y, w, h, fill=WHITE, line=header_col)
        rect(s, x, y, w, 0.38, fill=header_col)
        text(s, x + 0.12, y + 0.06, w - 0.24, 0.28, title, size=10.5, color=WHITE, bold=True, font=MONO)
        text(s, x + 0.14, y + 0.45, w - 0.28, h - 0.52, cols_text, size=8.6, color=INK, font=MONO, spacing=1.18)

    erd_box(
        M,
        2.15,
        2.55,
        2.35,
        "users",
        "PK id\n   name, email, password\n   role (user | admin)\n   expiry_reminder_enabled\n   expiry_reminder_days",
        GREEN,
    )
    erd_box(
        M + 3.05,
        2.15,
        2.95,
        2.55,
        "food_items",
        "PK id\nFK user_id -> users.id\n   name, category, storage\n   quantity (dec), unit\n   purchase_price, purchase_date\n   expiry_date, status, consumed_at",
        TERRA_2,
    )
    erd_box(
        M + 6.50,
        2.15,
        2.65,
        2.35,
        "food_usages",
        "PK id\nFK user_id -> users.id\nFK food_item_id -> food_items\n   item_name, category\n   quantity (dec), type, used_at",
        SAGE,
    )
    erd_box(
        M + 9.60,
        2.15,
        2.23,
        2.35,
        "shopping_items",
        "PK id\nFK user_id -> users.id\n   name, category\n   quantity\n   is_purchased, purchased_at",
        GREEN_2,
    )

    connector_line(s, M + 2.55, 2.95, M + 3.05, 2.95, color=TERRA, width_pt=1.5)
    pill(s, M + 2.60, 2.66, 0.40, 0.24, "1:N", fill=AMBER_SOFT, color=TERRA_2, size=7.5, line=TERRA)

    connector_line(s, M + 6.00, 2.95, M + 6.50, 2.95, color=SAGE, width_pt=1.5)
    pill(s, M + 6.05, 2.66, 0.40, 0.24, "1:N", fill=MINT_SOFT, color=GREEN, size=7.5, line=SAGE)

    connector_line(s, M + 1.27, 4.50, M + 1.27, 4.78, color=GREEN_2, width_pt=1.2)
    connector_line(s, M + 1.27, 4.78, M + 10.71, 4.78, color=GREEN_2, width_pt=1.2)
    connector_line(s, M + 10.71, 4.78, M + 10.71, 4.50, color=GREEN_2, width_pt=1.2)
    pill(s, M + 5.70, 4.65, 1.55, 0.25, "users 1 : N shopping", fill=CREAM_2, color=GREEN, size=7.5, line=GREEN_2)

    text(s, M, 4.98, 8.0, 0.24, "MASTER CATALOG TABLES (SOFT DELETES  \u00b7  MANAGED BY ADMIN)", size=9.2, color=TERRA_2, bold=True)
    cw3 = (W - 2 * M - 2 * 0.30) / 3
    erd_box(
        M,
        5.26,
        cw3,
        1.45,
        "food_categories",
        "PK id  \u00b7  name, slug (unique), icon\n   default_storage, avg_shelf_life, status",
        GREEN,
    )
    erd_box(
        M + cw3 + 0.30,
        5.26,
        cw3,
        1.45,
        "curated_recipes",
        "PK id  \u00b7  title, category_slug, tags (json)\n   matched_ingredients (json), steps (json)",
        TERRA,
    )
    erd_box(
        M + 2 * (cw3 + 0.30),
        5.26,
        cw3,
        1.45,
        "storage_tips",
        "PK id  \u00b7  category, title, storage, temp\n   duration, priority, do_guidance, dont",
        SAGE,
    )

    # =========================================================================
    # SLIDE 10 — IMPLEMENTATION & DISCUSSION (STEPS + DASHBOARD UI + LOGIC)
    # =========================================================================
    s = slide_new(prs)
    head(
        s,
        "06  \u00b7  Implementation",
        "Implementation, Live Dashboard & Expiry Logic",
        10,
        "Build steps, live application screen, and the core freshness calculation in FoodItem.php.",
    )

    # Left column: 4 crisp steps + 3 status cards
    steps = [
        ("1", "Auth & Database", "Login, register, admin role middleware, & 14 migrations."),
        ("2", "Stock & Photos", "CRUD inventory, upload photos, search, & filters."),
        ("3", "Shopping & AI", "One-click transfer to stock, recipes, & Gemini AI."),
        ("4", "Stats & Reminders", "Waste analytics, CSV export, & 07:30 daily emails."),
    ]
    for i, (n, stitle, sdesc) in enumerate(steps):
        sy = 2.10 + i * 0.76
        card(s, M, sy, 5.55, 0.66, fill=WHITE, accent=GREEN if i % 2 == 0 else TERRA)
        num_badge(s, M + 0.18, sy + 0.14, n, fill=GREEN if i % 2 == 0 else TERRA, d=0.36, size=10.5)
        text(s, M + 0.66, sy + 0.08, 4.72, 0.25, stitle, size=11.5, color=GREEN, bold=True, font=HEAD)
        text(s, M + 0.66, sy + 0.34, 4.72, 0.26, sdesc, size=9.4, color=MUTED)

    statuses = [
        ("SAFE", "> 3 days", "Fresh", GREEN, MINT_SOFT),
        ("SOON", "0\u20133 days", "Cook first", AMBER, AMBER_SOFT),
        ("EXPIRED", "< 0 days", "Wasted", RED, RED_SOFT),
    ]
    sw = (5.55 - 2 * 0.16) / 3
    for i, (lbl, rng, sub, col, bg) in enumerate(statuses):
        sx = M + i * (sw + 0.16)
        card(s, sx, 5.20, sw, 1.50, fill=bg, line=col)
        pill(s, sx + 0.14, 5.34, sw - 0.28, 0.28, lbl, fill=col, color=WHITE, size=8.2)
        text(s, sx + 0.10, 5.72, sw - 0.20, 0.44, rng, size=16.5, color=col, bold=True, font=HEAD, align=PP_ALIGN.CENTER)
        text(s, sx + 0.10, 6.20, sw - 0.20, 0.34, sub, size=9.2, color=INK, align=PP_ALIGN.CENTER)

    # Right column: Top real Dashboard screenshot + Bottom compact code block
    rx = M + 5.78
    rw = W - M - rx
    card(s, rx, 2.10, rw, 2.95, fill=WHITE, line=LINE)
    add_screenshot(s, ASSETS_DIR / "screen-dashboard.jpg", rx + 0.12, 2.18, rw - 0.24, 2.48, border_color=LINE)
    text(
        s,
        rx + 0.14,
        4.70,
        rw - 0.28,
        0.28,
        "Live Implementation \u2014 SegarIn Dashboard (/dashboard)",
        size=9.2,
        color=GREEN,
        bold=True,
        align=PP_ALIGN.CENTER,
    )

    card(s, rx, 5.18, rw, 1.52, fill=CODE_BG, line=GREEN_2)
    pill(s, rx + 0.18, 5.28, 2.20, 0.25, "app/Models/FoodItem.php", fill=GREEN_2, color=CREAM, size=8.2, font=MONO)
    code_txt = (
        "public const EXPIRING_SOON_DAYS = 3;\n"
        "FoodItem::active()->safe()          // > 3 days\n"
        "FoodItem::active()->expiringSoon()  // 0..3 days\n"
        "FoodItem::active()->expired()       // < 0 days"
    )
    text(s, rx + 0.20, 5.60, rw - 0.40, 1.02, code_txt, size=9.2, color=rgb("#BFE3CE"), font=MONO, spacing=1.20)

    # =========================================================================
    # SLIDE 11 — TESTING RESULTS (PEST 5 — 133 TESTS / 790 ASSERTIONS)
    # =========================================================================
    s = slide_new(prs)
    head(
        s,
        "07  \u00b7  Testing",
        "Automated Testing Results (Pest 5)",
        11,
        "All Feature and Unit tests pass at 100% across authentication, security, inventory, AI, and admin.",
    )

    card(s, M, 2.15, 3.65, 4.52, fill=GREEN, line=None, accent=TERRA, top_accent=True)
    text(s, M + 0.25, 2.38, 3.15, 0.28, "OVERALL PASS RATE", size=10, color=TERRA, bold=True)
    text(s, M + 0.25, 2.68, 3.15, 0.90, "100%", size=50, color=CREAM, bold=True, font=HEAD)
    text(
        s,
        M + 0.25,
        3.68,
        3.15,
        0.72,
        "133 / 133 Tests Passed\n790 Assertions  \u00b7  0 Failed",
        size=13,
        color=rgb("#D5E2DA"),
        bold=True,
        spacing=1.25,
    )
    rect(s, M + 0.25, 4.55, 3.15, 0.02, fill=GREEN_2)
    text(s, M + 0.25, 4.70, 3.15, 0.26, "SECURITY & CODE CHECKS", size=9.5, color=TERRA, bold=True)

    checks = [
        ("CSP & HSTS", M + 0.25, 5.08),
        ("CSRF & Hash", M + 1.88, 5.08),
        ("Rate Limiting", M + 0.25, 5.56),
        ("Laravel Pint", M + 1.88, 5.56),
    ]
    for clbl, cx, cy in checks:
        pill(s, cx, cy, 1.52, 0.36, clbl, fill=GREEN_2, color=CREAM, size=9, line=SAGE)
    text(s, M + 0.25, 6.12, 3.15, 0.38, "Command: php artisan test --compact", size=8.8, color=rgb("#BFE3CE"), font=MONO)

    tx = M + 3.90
    tw = W - M - tx
    headers = ["Test Module", "What Was Tested", "Tests", "Status"]
    rows = [
        ["Authentication & Session", "Login, Register, Reset Password, Limits", "23", "Pass"],
        ["Security Hardening & Audit", "CSP, Anti-XSS, IDOR, Locked State", "37", "Pass"],
        ["Dashboard, Inventory & Model", "Stock CRUD, Decimals, Expiry Scopes", "13", "Pass"],
        ["Shopping List & CSV Export", "Auto-Transfer to Stock & CSV Report", "12", "Pass"],
        ["AI Assistant, Alerts & Stats", "Gemini + Local AI, 07:30 Mail, Stats", "22", "Pass"],
        ["Admin Panel & Catalog CRUD", "RBAC 403, Gallery, Recipes & Tips", "19", "Pass"],
        ["Deployment, Footer & Base", "Production Readiness & Unit Base", "7", "Pass"],
    ]
    col_widths = [tw * 0.34, tw * 0.42, tw * 0.11, tw * 0.13]
    col_aligns = [PP_ALIGN.LEFT, PP_ALIGN.LEFT, PP_ALIGN.CENTER, PP_ALIGN.CENTER]
    styled_table(s, tx, 2.15, tw, 4.52, headers, rows, col_widths, font_size=9.5, col_aligns=col_aligns)

    # =========================================================================
    # SLIDE 12 — RESULTS & ANALYSIS (KPIs + FOOD WASTE STATISTICS SCREENSHOT)
    # =========================================================================
    s = slide_new(prs)
    head(
        s,
        "08  \u00b7  Results & Analysis",
        "Success Metrics & Live Analytics Output",
        12,
        "Key results achieved by SegarIn alongside the live Food Waste Statistics interface.",
    )

    kpis = [
        ("19 Features", "Active Modules", "Complete kitchen workflow end-to-end.", GREEN, True),
        ("133 / 133", "Passing Tests", "790 assertions with 0 failures.", TERRA, False),
        ("7 Tables", "Core Entities", "Normalized across 14 migrations.", SAGE, False),
        ("2 AI Modes", "Gemini + Local", "Always responds even without API key.", GREEN_2, False),
    ]
    kw = (W - 2 * M - 3 * 0.24) / 4
    for i, (val, lbl, sub, acc, drk) in enumerate(kpis):
        kx = M + i * (kw + 0.24)
        kpi_card(s, kx, 2.08, kw, 1.75, val, lbl, sub, accent=acc, dark=drk)

    # Bottom left: 3 simple analysis takeaways
    card(s, M, 4.00, 5.35, 2.74, fill=WHITE, accent=GREEN)
    text(s, M + 0.24, 4.18, 4.85, 0.30, "HOW THE SYSTEM PERFORMS", size=10.5, color=TERRA_2, bold=True)
    analysis = [
        ("Accurate expiry status: ", "Days remaining is calculated live from the expiry date, so badges are never outdated."),
        ("Faster daily input: ", "Shopping auto-transfer and expiry presets cut manual typing time."),
        ("Clear waste visibility: ", "The statistics page shows efficiency score, rupiah loss, and 7-day trends at a glance."),
    ]
    bullets(s, M + 0.24, 4.58, 4.85, 2.04, analysis, size=10.5, gap=10, dot=GREEN, spacing=1.18)

    # Bottom right: Real Food Waste Statistics screenshot
    vx = M + 5.55
    vw = W - M - vx
    card(s, vx, 4.00, vw, 2.74, fill=WHITE, line=LINE)
    add_screenshot(s, ASSETS_DIR / "screen-statistics.jpg", vx + 0.12, 4.10, vw - 0.24, 2.26, border_color=LINE)
    text(
        s,
        vx + 0.14,
        6.42,
        vw - 0.28,
        0.26,
        "Live UI \u2014 Food Waste Statistics (/statistics): Efficiency Score, 7-Day Chart & CSV Export",
        size=9.2,
        color=GREEN,
        bold=True,
        align=PP_ALIGN.CENTER,
    )

    # =========================================================================
    # SLIDE 13 — CONCLUSION: ACHIEVEMENTS & WORKING FEATURES
    # =========================================================================
    s = slide_new(prs)
    head(
        s,
        "09  \u00b7  Conclusion",
        "Key Achievements & Working Features",
        13,
        "All planned core features work smoothly together and passed automated verification.",
    )

    card(s, M, 2.15, 4.35, 4.52, fill=GREEN, line=None, accent=TERRA, top_accent=True)
    text(s, M + 0.26, 2.38, 3.85, 0.30, "SUMMARY", size=10, color=TERRA, bold=True)
    text(
        s,
        M + 0.26,
        2.74,
        3.85,
        0.85,
        "Every core goal was delivered in one cohesive web app.",
        size=18,
        color=CREAM,
        bold=True,
        font=HEAD,
        spacing=1.18,
    )
    concl = [
        "All kitchen stock and photos are stored in one place.",
        "Automatic expiry tracking warns before food spoils.",
        "Recipes and AI chat help cook urgent items first.",
        "Waste stats turn kitchen habits into clear savings.",
    ]
    bullets(s, M + 0.26, 3.75, 3.85, 2.75, concl, size=10.8, color=rgb("#DCE7E0"), gap=10, dot=TERRA, spacing=1.18)

    wx = M + 4.60
    ww = W - M - wx
    text(s, wx, 2.15, ww, 0.28, "WORKING FEATURES", size=10, color=TERRA_2, bold=True)
    works = [
        ("Freshness Dashboard", "Real-time count of Safe, Expiring Soon, and Expired stock."),
        ("Inventory CRUD & Photos", "Add, edit, delete, preview photos, search, and filter."),
        ("Shopping Auto-Transfer", "Move checked groceries directly into active stock."),
        ("Anti-Waste Recipes & AI", "Urgent-item recipes, stock cut, and Gemini + Local AI."),
        ("Waste Stats & CSV Export", "Efficiency score, 7-day trends, and CSV download."),
        ("Admin Panel & Alerts", "Role control, catalog CRUD, and 07:30 daily emails."),
    ]
    cw2 = (ww - 0.24) / 2
    ch2 = 1.32
    for i, (ftitle, fdesc) in enumerate(works):
        col, row = i % 2, i // 2
        fx = wx + col * (cw2 + 0.24)
        fy = 2.52 + row * (ch2 + 0.16)
        card(s, fx, fy, cw2, ch2, fill=WHITE, accent=SAGE)
        num_badge(s, fx + 0.20, fy + 0.18, "\u2713", fill=GREEN, d=0.34, size=11)
        text(s, fx + 0.64, fy + 0.16, cw2 - 0.80, 0.30, ftitle, size=11.5, color=GREEN, bold=True, font=HEAD)
        text(s, fx + 0.20, fy + 0.58, cw2 - 0.36, 0.65, fdesc, size=9.8, color=MUTED, spacing=1.16)
