# -*- coding: utf-8 -*-
"""Slides 1 to 7: Cover, Table of Contents, Introduction, Requirement Analysis, Literature Review."""

from pptx.enum.shapes import MSO_SHAPE
from pptx.enum.text import MSO_ANCHOR, PP_ALIGN
from pptx.util import Inches, Pt

from .theme import (
    AMBER_SOFT,
    CREAM,
    CREAM_2,
    GREEN,
    GREEN_2,
    GREEN_3,
    H,
    HEAD,
    IMG_DIR,
    INK,
    LINE,
    M,
    MINT_SOFT,
    MUTED,
    SAGE,
    TERRA,
    TERRA_2,
    W,
    WHITE,
    add_cropped_image,
    bullets,
    card,
    head,
    num_badge,
    pill,
    rect,
    rgb,
    slide_new,
    styled_table,
    text,
)


def build_part1_slides(prs):
    # =========================================================================
    # SLIDE 1 — COVER (FINAL PROJECT PRESENTATION)
    # =========================================================================
    s = slide_new(prs, bg=GREEN)
    rect(s, 0, 0, 0.22, H, fill=TERRA)
    rect(s, 11.1, -1.0, 3.6, 3.6, fill=GREEN_2, shape=MSO_SHAPE.OVAL)
    rect(s, 10.6, 5.2, 3.4, 3.4, fill=None, line=TERRA, lw=1.4, shape=MSO_SHAPE.OVAL)

    rect(s, 8.35, 0.95, 4.25, 5.6, fill=GREEN_2, line=TERRA, lw=1.2, radius=0.04)
    add_cropped_image(
        s,
        IMG_DIR / "editorial-fridge.jpg",
        8.52,
        1.12,
        3.91,
        4.45,
        border_color=GREEN_3,
        border_pt=1.0,
    )
    text(
        s,
        8.55,
        5.72,
        3.85,
        0.68,
        "Warm Organic Editorial UI\nLaravel 13  \u00b7  Livewire 4  \u00b7  Tailwind CSS v4",
        size=10.5,
        color=rgb("#D5E2DA"),
        spacing=1.25,
    )

    text(
        s,
        M,
        1.10,
        7.3,
        0.32,
        "FINAL PROJECT PRESENTATION  \u00b7  SEMESTER 1 2026/2027  \u00b7  POLITEKNIK IDN",
        size=10,
        color=TERRA,
        bold=True,
    )
    text(s, M, 1.55, 7.3, 1.20, "SegarIn", size=62, color=CREAM, bold=True, font=HEAD, spacing=0.98)
    rect(s, M, 2.82, 2.0, 0.05, fill=TERRA)
    text(
        s,
        M,
        3.10,
        7.3,
        0.58,
        "\u201cDon\u2019t let food spoil before you eat it.\u201d",
        size=20,
        color=CREAM,
        italic=True,
        font=HEAD,
    )
    text(
        s,
        M,
        3.82,
        7.2,
        0.80,
        "Kitchen Stock Management & Expiration Control Web App",
        size=16,
        color=rgb("#C9D6CE"),
        spacing=1.25,
    )

    text(s, M, 5.40, 4.0, 0.28, "PRESENTED BY", size=9.5, color=TERRA, bold=True)
    pill(s, M, 5.76, 2.75, 0.46, "Azam Muda Kafilaya", fill=TERRA, color=WHITE, size=10.5)
    pill(s, M + 2.90, 5.76, 1.95, 0.46, "260558302002", fill=GREEN_2, color=CREAM, size=10.5, line=TERRA)
    pill(s, M + 5.00, 5.76, 1.25, 0.46, "TRPL-A", fill=GREEN_2, color=CREAM, size=10.5, line=SAGE)

    # =========================================================================
    # SLIDE 2 — TABLE OF CONTENTS
    # =========================================================================
    s = slide_new(prs)
    head(
        s,
        "Presentation Outline",
        "Table of Contents",
        2,
        "Eleven structured sections following the Politeknik IDN final project format.",
    )

    toc_left = [
        ("01", "Introduction", "Background & project goals"),
        ("02", "Problem Statement", "Household kitchen challenges"),
        ("03", "Requirement Analysis", "Stakeholders & system needs"),
        ("04", "Literature Review", "Web concepts, tools & peers"),
        ("05", "System Design", "Use Case & 7-table ERD"),
        ("06", "Implementation", "Build steps & live UI logic"),
    ]
    toc_right = [
        ("07", "Testing", "133 automated Pest 5 tests"),
        ("08", "Results & Analysis", "Key metrics & analytics UI"),
        ("09", "Conclusion", "Working features & limits"),
        ("10", "Recommendations & Refs", "Future work & references"),
        ("11", "Appendix", "Live UI screenshot gallery"),
    ]

    for col_idx, items in enumerate((toc_left, toc_right)):
        bx = M + col_idx * 4.25
        for row_idx, (num, title, desc) in enumerate(items):
            by = 2.12 + row_idx * 0.77
            card(s, bx, by, 4.05, 0.66, fill=WHITE, line=LINE)
            num_badge(s, bx + 0.14, by + 0.12, num, fill=GREEN if col_idx == 0 else TERRA, d=0.42, size=11)
            text(s, bx + 0.68, by + 0.08, 3.25, 0.28, title, size=12, color=GREEN, bold=True, font=HEAD)
            text(s, bx + 0.68, by + 0.35, 3.25, 0.24, desc, size=9.5, color=MUTED)

    card(s, 9.40, 2.12, 3.18, 4.52, fill=GREEN, line=None)
    add_cropped_image(s, IMG_DIR / "editorial-produce.jpg", 9.58, 2.30, 2.82, 3.15, border_color=TERRA, border_pt=1.0)
    text(s, 9.58, 5.58, 2.82, 0.32, "Project Snapshot", size=12, color=TERRA, bold=True, font=HEAD)
    text(
        s,
        9.58,
        5.90,
        2.82,
        0.60,
        "19 Slides  \u00b7  19 Core Features\n133 / 133 Passing Tests",
        size=10,
        color=CREAM,
        spacing=1.25,
    )

    # =========================================================================
    # SLIDE 3 — INTRODUCTION (2 CLEAN COLUMNS: BACKGROUND & OBJECTIVES)
    # =========================================================================
    s = slide_new(prs)
    head(
        s,
        "01 \u2014 02  \u00b7  Introduction",
        "Background, Problem & Project Objectives",
        3,
        "Why SegarIn was created and what the web application aims to solve for everyday kitchens.",
    )

    cw = (W - 2 * M - 0.36) / 2
    # Left Card: 01 Background & Problem
    card(s, M, 2.15, cw, 3.88, fill=WHITE, accent=TERRA, top_accent=True)
    num_badge(s, M + 0.28, 2.40, "01", fill=TERRA, d=0.44, size=11.5)
    text(s, M + 0.84, 2.43, cw - 1.10, 0.38, "Background & Problem", size=17, color=GREEN, bold=True, font=HEAD)
    bg_items = [
        ("Scattered food stock: ", "Groceries sit in fridges, freezers, and shelves without clear tracking."),
        ("Forgotten expiry dates: ", "Ingredients often spoil before anyone remembers to cook them."),
        ("Repeated buying: ", "Not knowing what is at home leads to duplicate shopping and waste."),
        ("Why a web app: ", "Laravel + Livewire keeps tracking fast, structured, and accessible anywhere."),
    ]
    bullets(s, M + 0.28, 3.05, cw - 0.56, 2.80, bg_items, size=11.8, gap=12, dot=TERRA, spacing=1.22)

    # Right Card: 02 Project Objectives
    rx = M + cw + 0.36
    card(s, rx, 2.15, cw, 3.88, fill=GREEN, line=None, accent=TERRA, top_accent=True)
    num_badge(s, rx + 0.28, 2.40, "02", fill=TERRA, d=0.44, size=11.5)
    text(s, rx + 0.84, 2.43, cw - 1.10, 0.38, "Project Objectives", size=17, color=CREAM, bold=True, font=HEAD)
    obj_items = [
        ("Record stock neatly: ", "Save items, photos, quantities, and storage spots in one place."),
        ("Monitor expiry automatically: ", "Classify Safe, Expiring Soon, and Expired stock in real time."),
        ("Suggest anti-waste meals: ", "Recommend recipes and AI tips using urgent ingredients first."),
        ("Evaluate food waste: ", "Show consumption vs waste stats so families save money."),
    ]
    bullets(s, rx + 0.28, 3.05, cw - 0.56, 2.80, obj_items, size=11.8, color=CREAM, gap=12, dot=TERRA, spacing=1.22)

    card(s, M, 6.18, W - 2 * M, 0.56, fill=AMBER_SOFT, line=TERRA, accent=TERRA)
    text(
        s,
        M + 0.28,
        6.24,
        W - 2 * M - 0.56,
        0.44,
        "Goal: Turn daily kitchen tracking into a quick habit that cuts food waste and saves household budget.",
        size=11.5,
        color=GREEN,
        bold=True,
        anchor=MSO_ANCHOR.MIDDLE,
    )

    # =========================================================================
    # SLIDE 4 — REQUIREMENT ANALYSIS: STAKEHOLDERS (HUMAN ROLES ONLY)
    # =========================================================================
    s = slide_new(prs)
    head(
        s,
        "03  \u00b7  Requirement Analysis",
        "Stakeholders (System Users)",
        4,
        "The three user roles who interact directly with the SegarIn platform.",
    )

    stakeholders = [
        (
            "FAMILY USER",
            "Primary Kitchen User",
            GREEN,
            True,
            [
                ("Track kitchen stock: ", "Add groceries, photos, storage spots, and expiry dates."),
                ("Use urgent items first: ", "Check expiry alerts, anti-waste recipes, and AI chat."),
                ("Review habits: ", "Move shopping items into stock and view waste stats."),
            ],
        ),
        (
            "ADMINISTRATOR",
            "Platform & Catalog Manager",
            TERRA,
            False,
            [
                ("Monitor platform: ", "View overall user activity and cross-user stock gallery."),
                ("Manage accounts: ", "Switch User or Admin roles and remove inactive users."),
                ("Maintain catalog: ", "Create, edit, and delete categories, recipes, and storage tips."),
            ],
        ),
        (
            "GUEST VISITOR",
            "Public & Prospective User",
            SAGE,
            False,
            [
                ("Explore SegarIn: ", "View the landing page, workflow guide, and key features."),
                ("Create an account: ", "Register safely as a new Family User in seconds."),
                ("Sign in securely: ", "Log in with Remember Me or reset forgotten passwords."),
            ],
        ),
    ]

    sw = (W - 2 * M - 2 * 0.30) / 3
    for i, (badge_txt, title, accent, dark, items) in enumerate(stakeholders):
        sx = M + i * (sw + 0.30)
        bg = GREEN if dark else WHITE
        card(s, sx, 2.20, sw, 4.35, fill=bg, line=None if dark else LINE, accent=accent, top_accent=True)
        pill(s, sx + 0.26, 2.48, sw - 0.52, 0.36, badge_txt, fill=TERRA if dark else accent, color=WHITE, size=9.5)
        text(
            s,
            sx + 0.26,
            2.96,
            sw - 0.52,
            0.40,
            title,
            size=16,
            color=CREAM if dark else GREEN,
            bold=True,
            font=HEAD,
        )
        bullets(
            s,
            sx + 0.26,
            3.52,
            sw - 0.52,
            2.80,
            items,
            size=11.5,
            color=rgb("#DCE7E0") if dark else INK,
            gap=13,
            dot=TERRA if dark else accent,
            spacing=1.22,
        )

    # =========================================================================
    # SLIDE 5 — REQUIREMENT ANALYSIS: FUNCTIONAL & NON-FUNCTIONAL
    # =========================================================================
    s = slide_new(prs)
    head(
        s,
        "03  \u00b7  Requirement Analysis",
        "System Requirements",
        5,
        "Core functional features for users/admins alongside non-functional quality standards.",
    )

    # Left: 8 clean readable Functional lines
    card(s, M, 2.12, 7.15, 4.55, fill=WHITE, accent=TERRA, top_accent=True)
    text(s, M + 0.26, 2.30, 6.60, 0.32, "FUNCTIONAL REQUIREMENTS", size=11, color=TERRA_2, bold=True)

    func_reqs = [
        ("01", "Authentication & Roles: ", "Register, login, password reset, & User/Admin access."),
        ("02", "Freshness Dashboard: ", "Auto-count Safe, Expiring Soon, and Expired stock."),
        ("03", "Inventory CRUD & Photos: ", "Manage items, photos, search, filters, & sorting."),
        ("04", "Shopping & Auto-Transfer: ", "Check off groceries and move them into stock in one click."),
        ("05", "Anti-Waste Recipes: ", "Match active stock and auto-deduct when cooked."),
        ("06", "AI Chat & Storage Tips: ", "Stock-aware kitchen assistant and food storage guide."),
        ("07", "History, Stats & CSV: ", "Track consumed vs wasted value and export CSV reports."),
        ("08", "Admin Control Panel: ", "Manage users, categories, curated recipes, and tips."),
    ]
    for idx, (num, title_p, desc_p) in enumerate(func_reqs):
        fy = 2.70 + idx * 0.48
        num_badge(s, M + 0.26, fy + 0.04, num, fill=GREEN, d=0.32, size=8.8)
        tb = s.shapes.add_textbox(Inches(M + 0.68), Inches(fy + 0.05), Inches(6.28), Inches(0.36))
        tf = tb.text_frame
        tf.word_wrap = True
        tf.margin_left = tf.margin_right = tf.margin_top = tf.margin_bottom = 0
        p = tf.paragraphs[0]
        r1 = p.add_run()
        r1.text = title_p
        r1.font.size = Pt(10.6)
        r1.font.bold = True
        r1.font.name = "Segoe UI"
        r1.font.color.rgb = GREEN
        r2 = p.add_run()
        r2.text = desc_p
        r2.font.size = Pt(10.6)
        r2.font.name = "Segoe UI"
        r2.font.color.rgb = INK

    # Right: 5 Non-Functional Requirements
    nx = M + 7.42
    nw = W - M - nx
    card(s, nx, 2.12, nw, 4.55, fill=GREEN, line=None, accent=TERRA, top_accent=True)
    text(s, nx + 0.26, 2.30, nw - 0.52, 0.32, "NON-FUNCTIONAL REQUIREMENTS", size=11, color=TERRA, bold=True)
    non_func = [
        ("Responsive Design: ", "Clean layout across desktop and mobile screens."),
        ("Zero-Reload UX: ", "Instant updates via Livewire 4 without full reloads."),
        ("Layered Security: ", "CSP, HSTS, CSRF, rate limits, & user data isolation."),
        ("Reliable AI Fallback: ", "Works offline via Smart Local Engine if no API key."),
        ("Automated Testing: ", "Verified end-to-end with 133 Pest 5 test cases."),
    ]
    bullets(s, nx + 0.26, 2.82, nw - 0.52, 3.65, non_func, size=11, color=CREAM, gap=13, dot=TERRA, spacing=1.2)

    # =========================================================================
    # SLIDE 6 — LITERATURE REVIEW: WEB CONCEPTS, FRAMEWORK & TOOLS
    # =========================================================================
    s = slide_new(prs)
    head(
        s,
        "04  \u00b7  Literature Review",
        "Web Concepts, Framework & Tech Stack",
        6,
        "Core web engineering principles and tools used to build SegarIn.",
    )

    text(s, M, 2.08, 6.0, 0.26, "01  CORE WEB CONCEPTS", size=10, color=TERRA_2, bold=True)
    concepts = [
        ("MVC & Service Layer", "Separates views, controllers, and business services so code stays clean and easy to maintain."),
        ("Reactive Server-Driven UI", "Livewire 4 and Alpine.js handle real-time forms and filters without a separate SPA."),
        ("Relational DB & ORM", "Normalized tables with Eloquent models, relationships, and reusable query scopes."),
    ]
    cw = (W - 2 * M - 2 * 0.28) / 3
    for i, (ct, cd) in enumerate(concepts):
        cx = M + i * (cw + 0.28)
        card(s, cx, 2.38, cw, 1.48, fill=WHITE, accent=GREEN if i % 2 == 0 else TERRA)
        text(s, cx + 0.24, 2.52, cw - 0.46, 0.34, ct, size=12.5, color=GREEN, bold=True, font=HEAD)
        text(s, cx + 0.24, 2.90, cw - 0.46, 0.85, cd, size=10.2, color=MUTED, spacing=1.18)

    text(s, M, 4.02, 6.0, 0.26, "02  FRAMEWORKS & TOOLS", size=10, color=TERRA_2, bold=True)
    tech = [
        ("PHP 8.3+", "Backend language"),
        ("Laravel 13", "Web framework"),
        ("Livewire 4", "Reactive UI"),
        ("Alpine.js", "Client interactions"),
        ("Tailwind CSS v4", "UI styling"),
        ("Vite 8", "Asset bundler"),
        ("SQLite / PostgreSQL", "Database"),
        ("Pest 5", "Testing suite"),
        ("Google Gemini API", "AI + Local Engine"),
        ("Vercel & Supabase", "Cloud deployment"),
    ]
    tw = (W - 2 * M - 4 * 0.22) / 5
    th = 1.12
    for i, (tname, trole) in enumerate(tech):
        col, row = i % 5, i // 5
        tx = M + col * (tw + 0.22)
        ty = 4.34 + row * (th + 0.18)
        card(s, tx, ty, tw, th, fill=WHITE if row == 0 else CREAM_2)
        text(s, tx + 0.16, ty + 0.18, tw - 0.32, 0.34, tname, size=12, color=GREEN, bold=True, font=HEAD)
        text(s, tx + 0.16, ty + 0.56, tw - 0.32, 0.42, trole, size=9.8, color=MUTED)

    # =========================================================================
    # SLIDE 7 — LITERATURE REVIEW: REFERENCES & COMPETITOR BENCHMARK
    # =========================================================================
    s = slide_new(prs)
    head(
        s,
        "04  \u00b7  Literature Review",
        "Reference Sources & Competitor Comparison",
        7,
        "Key technical references and how SegarIn improves on existing food-tracking apps.",
    )

    card(s, M, 2.15, 4.35, 4.50, fill=GREEN, line=None, accent=TERRA, top_accent=True)
    text(s, M + 0.24, 2.34, 3.85, 0.30, "03  MAIN REFERENCES", size=10.5, color=TERRA, bold=True)
    refs = [
        ("Laravel 13 & Livewire 4: ", "Official docs for MVC, Eloquent, & reactive UI."),
        ("Tailwind CSS v4 & Vite 8: ", "Responsive layout and fast frontend builds."),
        ("Pest 5 & Laravel Pint: ", "Automated testing and clean code style."),
        ("Google Gemini API: ", "AI assistant and personalized menu planning."),
        ("FAO & Bappenas RI: ", "Studies on household food waste reduction."),
    ]
    bullets(s, M + 0.24, 2.75, 3.85, 3.70, refs, size=10.5, color=CREAM, gap=11, dot=TERRA, spacing=1.2)

    tx = M + 4.60
    tw = W - M - tx
    text(s, tx, 2.15, tw, 0.30, "COMPETITOR BENCHMARK", size=10.5, color=TERRA_2, bold=True)
    headers = ["Feature Criteria", "SegarIn", "NoWaste", "FridgeBuddy", "Kitche"]
    rows = [
        ["Instant Web Access (No Install)", "Yes", "No", "No", "No"],
        ["Anti-Waste Recipes + Stock Cut", "Full", "No", "Limited", "Limited"],
        ["AI Assistant + Local Fallback", "Yes", "No", "No", "No"],
        ["Waste Loss Analytics & CSV", "Yes", "Limited", "No", "Limited"],
        ["Indonesian Language & Catalog", "Full", "EN Only", "EN Only", "EN Only"],
    ]
    col_widths = [tw * 0.40, tw * 0.15, tw * 0.15, tw * 0.15, tw * 0.15]
    col_aligns = [PP_ALIGN.LEFT, PP_ALIGN.CENTER, PP_ALIGN.CENTER, PP_ALIGN.CENTER, PP_ALIGN.CENTER]
    styled_table(s, tx, 2.52, tw, 3.35, headers, rows, col_widths, font_size=10, col_aligns=col_aligns)

    card(s, tx, 6.02, tw, 0.63, fill=MINT_SOFT, line=SAGE)
    text(
        s,
        tx + 0.20,
        6.08,
        tw - 0.40,
        0.50,
        "Key Advantage: SegarIn works in any browser without installation and combines Indonesian context, hybrid AI, and CSV reports.",
        size=10,
        color=GREEN,
        bold=True,
        anchor=MSO_ANCHOR.MIDDLE,
    )
