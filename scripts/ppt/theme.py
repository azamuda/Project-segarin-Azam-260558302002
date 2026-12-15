# -*- coding: utf-8 -*-
"""Palet warna, konstanta tata letak, dan helper komponen visual slide SegarIn."""

from io import BytesIO
from pathlib import Path

from PIL import Image, ImageOps
from pptx import Presentation
from pptx.dml.color import RGBColor
from pptx.enum.shapes import MSO_CONNECTOR, MSO_SHAPE
from pptx.enum.text import MSO_ANCHOR, PP_ALIGN
from pptx.oxml import parse_xml
from pptx.oxml.ns import nsdecls
from pptx.util import Inches, Pt

# Palet Warm Organic Editorial SegarIn
GREEN = RGBColor(0x14, 0x34, 0x29)
GREEN_2 = RGBColor(0x1F, 0x4A, 0x3B)
GREEN_3 = RGBColor(0x2E, 0x61, 0x4E)
SAGE = RGBColor(0x4E, 0x78, 0x62)
MINT_SOFT = RGBColor(0xE6, 0xF0, 0xEA)

CREAM = RGBColor(0xFA, 0xF6, 0xEF)
CREAM_2 = RGBColor(0xF2, 0xEB, 0xDE)
WHITE = RGBColor(0xFF, 0xFF, 0xFF)

TERRA = RGBColor(0xB5, 0x7C, 0x44)
TERRA_2 = RGBColor(0x8C, 0x5A, 0x2B)
AMBER_SOFT = RGBColor(0xFB, 0xF1, 0xE4)
AMBER = RGBColor(0xC2, 0x7A, 0x1E)

RED = RGBColor(0xA8, 0x3B, 0x2E)
RED_SOFT = RGBColor(0xF8, 0xE5, 0xE2)

INK = RGBColor(0x22, 0x24, 0x20)
MUTED = RGBColor(0x64, 0x65, 0x5C)
LINE = RGBColor(0xDD, 0xD5, 0xC7)
CODE_BG = RGBColor(0x0F, 0x24, 0x1C)

HEAD = "Georgia"
BODY = "Segoe UI"
MONO = "Consolas"

W = 13.333
H = 7.5
M = 0.75
TOTAL_SLIDES = 19

ROOT_DIR = Path(__file__).resolve().parent.parent.parent
IMG_DIR = ROOT_DIR / "public" / "images"
ASSETS_DIR = Path(__file__).resolve().parent / "assets"


def rgb(hex_str: str) -> RGBColor:
    """Konversi kode hex menjadi RGBColor."""
    hex_str = hex_str.lstrip("#")
    return RGBColor(int(hex_str[0:2], 16), int(hex_str[2:4], 16), int(hex_str[4:6], 16))


def create_presentation() -> Presentation:
    """Inisialisasi presentation widescreen 16:9."""
    prs = Presentation()
    prs.slide_width = Inches(W)
    prs.slide_height = Inches(H)
    return prs


def slide_new(prs: Presentation, bg: RGBColor = CREAM):
    """Buat slide kosong dengan latar belakang solid penuh."""
    blank_layout = prs.slide_layouts[6]
    s = prs.slides.add_slide(blank_layout)
    r = s.shapes.add_shape(MSO_SHAPE.RECTANGLE, 0, 0, prs.slide_width, prs.slide_height)
    r.fill.solid()
    r.fill.fore_color.rgb = bg
    r.line.fill.background()
    r.shadow.inherit = False
    return s


def rect(
    s,
    x: float,
    y: float,
    w: float,
    h: float,
    fill: RGBColor | None = None,
    line: RGBColor | None = None,
    lw: float = 1.0,
    radius: float | None = None,
    shape: MSO_SHAPE = MSO_SHAPE.RECTANGLE,
):
    """Tambah shape persegi/bulat/rounded dengan kontrol fill dan border."""
    if radius is not None:
        shape = MSO_SHAPE.ROUNDED_RECTANGLE
    sh = s.shapes.add_shape(shape, Inches(x), Inches(y), Inches(w), Inches(h))
    if radius is not None:
        try:
            sh.adjustments[0] = radius
        except Exception:
            pass
    if fill is None:
        sh.fill.background()
    else:
        sh.fill.solid()
        sh.fill.fore_color.rgb = fill
    if line is None:
        sh.line.fill.background()
    else:
        sh.line.color.rgb = line
        sh.line.width = Pt(lw)
    sh.shadow.inherit = False
    return sh


def text(
    s,
    x: float,
    y: float,
    w: float,
    h: float,
    txt: str,
    size: float = 14,
    color: RGBColor = INK,
    bold: bool = False,
    font: str = BODY,
    align: PP_ALIGN = PP_ALIGN.LEFT,
    anchor: MSO_ANCHOR = MSO_ANCHOR.TOP,
    spacing: float = 1.1,
    italic: bool = False,
):
    """Tambah textbox dengan kontrol tipografi rapi."""
    tb = s.shapes.add_textbox(Inches(x), Inches(y), Inches(w), Inches(h))
    tf = tb.text_frame
    tf.word_wrap = True
    tf.margin_left = tf.margin_right = tf.margin_top = tf.margin_bottom = 0
    tf.vertical_anchor = anchor
    lines = txt.split("\n")
    for idx, line_txt in enumerate(lines):
        p = tf.paragraphs[0] if idx == 0 else tf.add_paragraph()
        p.alignment = align
        p.line_spacing = spacing
        r = p.add_run()
        r.text = line_txt
        r.font.size = Pt(size)
        r.font.bold = bold
        r.font.italic = italic
        r.font.name = font
        r.font.color.rgb = color
    return tb


def bullets(
    s,
    x: float,
    y: float,
    w: float,
    h: float,
    items,
    size: float = 12.5,
    color: RGBColor = INK,
    gap: float = 6,
    dot: RGBColor = TERRA,
    spacing: float = 1.12,
):
    """Tambah daftar poin dengan bullet aksen dan opsi bold prefix."""
    tb = s.shapes.add_textbox(Inches(x), Inches(y), Inches(w), Inches(h))
    tf = tb.text_frame
    tf.word_wrap = True
    tf.margin_left = tf.margin_right = tf.margin_top = tf.margin_bottom = 0
    for idx, it in enumerate(items):
        p = tf.paragraphs[0] if idx == 0 else tf.add_paragraph()
        p.space_after = Pt(gap)
        p.line_spacing = spacing
        rd = p.add_run()
        rd.text = "\u2022  "
        rd.font.size = Pt(size)
        rd.font.bold = True
        rd.font.name = BODY
        rd.font.color.rgb = dot
        if isinstance(it, tuple):
            head_txt, rest = it
            rh = p.add_run()
            rh.text = head_txt
            rh.font.size = Pt(size)
            rh.font.bold = True
            rh.font.name = BODY
            rh.font.color.rgb = color
            rt = p.add_run()
            rt.text = rest
            rt.font.size = Pt(size)
            rt.font.name = BODY
            rt.font.color.rgb = color
        else:
            rt = p.add_run()
            rt.text = it
            rt.font.size = Pt(size)
            rt.font.name = BODY
            rt.font.color.rgb = color
    return tb


def chrome(s, idx: int, label: str = "SEGARIN  \u00b7  FINAL PROJECT TRPL-A  \u00b7  POLITEKNIK IDN"):
    """Render footer konsisten dan nomor halaman slide."""
    rect(s, M, H - 0.56, W - 2 * M, 0.012, fill=LINE)
    text(s, M, H - 0.45, 8.5, 0.28, label, size=8.5, color=MUTED)
    text(
        s,
        W - M - 1.5,
        H - 0.45,
        1.5,
        0.28,
        f"{idx:02d} / {TOTAL_SLIDES:02d}",
        size=8.5,
        color=MUTED,
        bold=True,
        align=PP_ALIGN.RIGHT,
    )


def head(s, kicker: str, title: str, idx: int, sub: str | None = None):
    """Render header slide standar: kicker, judul serif, aksen bar, dan subjudul opsional."""
    text(s, M, 0.45, 9.5, 0.25, kicker.upper(), size=10, color=TERRA_2, bold=True)
    text(s, M, 0.72, W - 2 * M, 0.75, title, size=27, color=GREEN, bold=True, font=HEAD, spacing=1.02)
    rect(s, M, 1.50, 1.35, 0.04, fill=TERRA)
    if sub:
        text(s, M, 1.63, W - 2 * M, 0.38, sub, size=12, color=MUTED)
    chrome(s, idx)


def card(
    s,
    x: float,
    y: float,
    w: float,
    h: float,
    fill: RGBColor = WHITE,
    line: RGBColor | None = LINE,
    accent: RGBColor | None = None,
    top_accent: bool = False,
):
    """Render kartu konten dengan opsi aksen bar di sisi kiri atau atas."""
    rect(s, x, y, w, h, fill=fill, line=line, lw=1.0, radius=0.05)
    if accent:
        if top_accent:
            rect(s, x, y, w, 0.08, fill=accent, radius=0.2)
        else:
            rect(s, x, y, 0.08, h, fill=accent, radius=0.35)


def num_badge(s, x: float, y: float, n: int | str, fill: RGBColor = TERRA, d: float = 0.44, size: float = 13):
    """Render lencana nomor bulat."""
    sh = rect(s, x, y, d, d, fill=fill, shape=MSO_SHAPE.OVAL)
    tf = sh.text_frame
    tf.margin_left = tf.margin_right = tf.margin_top = tf.margin_bottom = 0
    tf.vertical_anchor = MSO_ANCHOR.MIDDLE
    p = tf.paragraphs[0]
    p.alignment = PP_ALIGN.CENTER
    r = p.add_run()
    r.text = str(n)
    r.font.size = Pt(size)
    r.font.bold = True
    r.font.name = BODY
    r.font.color.rgb = WHITE
    return sh


def pill(
    s,
    x: float,
    y: float,
    w: float,
    h: float,
    label: str,
    fill: RGBColor | None = TERRA,
    color: RGBColor = WHITE,
    size: float = 9.5,
    line: RGBColor | None = None,
    bold: bool = True,
    font: str = BODY,
):
    """Render lencana pill terpusat dengan opsi fill atau outline."""
    sh = rect(s, x, y, w, h, fill=fill, line=line, lw=1.1, radius=0.48)
    tf = sh.text_frame
    tf.word_wrap = True
    tf.margin_left = Inches(0.08)
    tf.margin_right = Inches(0.08)
    tf.margin_top = tf.margin_bottom = 0
    tf.vertical_anchor = MSO_ANCHOR.MIDDLE
    p = tf.paragraphs[0]
    p.alignment = PP_ALIGN.CENTER
    r = p.add_run()
    r.text = label
    r.font.size = Pt(size)
    r.font.bold = bold
    r.font.name = font
    r.font.color.rgb = color
    return sh


def add_cropped_image(
    s,
    img_path: Path | str,
    x: float,
    y: float,
    w: float,
    h: float,
    border_color: RGBColor | None = None,
    border_pt: float = 1.25,
):
    """Crop foto ke rasio tepat kotak tujuan lalu sisipkan tanpa distorsi."""
    path = Path(img_path)
    if not path.exists():
        return None
    dpi = 150
    target_px = (max(int(w * dpi), 100), max(int(h * dpi), 100))
    with Image.open(path) as im:
        im_rgb = im.convert("RGB")
        cropped = ImageOps.fit(im_rgb, target_px, method=Image.Resampling.LANCZOS)
        buf = BytesIO()
        cropped.save(buf, format="PNG")
        buf.seek(0)
    pic = s.shapes.add_picture(buf, Inches(x), Inches(y), width=Inches(w), height=Inches(h))
    if border_color is not None:
        rect(s, x, y, w, h, fill=None, line=border_color, lw=border_pt)
    return pic


def add_screenshot(
    s,
    img_path: Path | str,
    x: float,
    y: float,
    w: float,
    h: float,
    border_color: RGBColor | None = LINE,
    border_pt: float = 1.0,
    bg_fill: RGBColor | None = WHITE,
):
    """Sisipkan screenshot UI secara utuh sesuai rasio asli tanpa memotong tepi tampilan."""
    path = Path(img_path)
    if not path.exists():
        return None
    if bg_fill is not None:
        rect(s, x, y, w, h, fill=bg_fill, line=border_color, lw=border_pt)
    with Image.open(path) as im:
        iw, ih = im.size
    ratio_img = iw / ih
    ratio_box = w / h
    if ratio_img >= ratio_box:
        fw = w - 0.08
        fh = fw / ratio_img
    else:
        fh = h - 0.08
        fw = fh * ratio_img
    fx = x + (w - fw) / 2
    fy = y + (h - fh) / 2
    pic = s.shapes.add_picture(str(path), Inches(fx), Inches(fy), width=Inches(fw), height=Inches(fh))
    if border_color is not None:
        rect(s, fx, fy, fw, fh, fill=None, line=border_color, lw=0.75)
    return pic


def _set_cell_border(cell, hex_color: str = "DDD5C7", sz_emu: str = "6350"):
    """Atur border tipis pada sel tabel native PowerPoint."""
    tc_pr = cell._tc.get_or_add_tcPr()
    for edge in ("lnL", "lnR", "lnT", "lnB"):
        existing = tc_pr.find(f"{{http://schemas.openxmlformats.org/drawingml/2006/main}}{edge}")
        if existing is not None:
            tc_pr.remove(existing)
        ln = parse_xml(
            f'<a:{edge} {nsdecls("a")} w="{sz_emu}" cap="flat" cmpd="sng" algn="ctr">'
            f'<a:solidFill><a:srgbClr val="{hex_color}"/></a:solidFill>'
            f'</a:{edge}>'
        )
        tc_pr.append(ln)


def styled_table(
    s,
    x: float,
    y: float,
    w: float,
    h: float,
    headers: list[str],
    rows: list[list[str]],
    col_widths: list[float],
    header_fill: RGBColor = GREEN,
    stripe_fill: RGBColor = CREAM_2,
    font_size: float = 9.5,
    col_aligns: list[PP_ALIGN] | None = None,
):
    """Buat tabel native PowerPoint berdesain editorial."""
    n_rows = 1 + len(rows)
    n_cols = len(headers)
    shape = s.shapes.add_table(n_rows, n_cols, Inches(x), Inches(y), Inches(w), Inches(h))
    tbl = shape.table
    for ci, cw in enumerate(col_widths):
        tbl.columns[ci].width = Inches(cw)

    # Header row
    for ci, h_txt in enumerate(headers):
        cell = tbl.cell(0, ci)
        cell.fill.solid()
        cell.fill.fore_color.rgb = header_fill
        cell.vertical_anchor = MSO_ANCHOR.MIDDLE
        cell.margin_left = Inches(0.1)
        cell.margin_right = Inches(0.1)
        cell.margin_top = Inches(0.05)
        cell.margin_bottom = Inches(0.05)
        _set_cell_border(cell, "1F4A3B")
        p = cell.text_frame.paragraphs[0]
        p.alignment = col_aligns[ci] if col_aligns else PP_ALIGN.LEFT
        r = p.add_run()
        r.text = h_txt
        r.font.size = Pt(font_size)
        r.font.bold = True
        r.font.name = BODY
        r.font.color.rgb = WHITE

    # Data rows
    for ri, row_data in enumerate(rows):
        row_bg = WHITE if ri % 2 == 0 else stripe_fill
        for ci, val in enumerate(row_data):
            cell = tbl.cell(ri + 1, ci)
            cell.fill.solid()
            cell.fill.fore_color.rgb = row_bg
            cell.vertical_anchor = MSO_ANCHOR.MIDDLE
            cell.margin_left = Inches(0.1)
            cell.margin_right = Inches(0.1)
            cell.margin_top = Inches(0.04)
            cell.margin_bottom = Inches(0.04)
            _set_cell_border(cell, "DDD5C7")
            p = cell.text_frame.paragraphs[0]
            p.alignment = col_aligns[ci] if col_aligns else PP_ALIGN.LEFT
            r = p.add_run()
            r.text = str(val)
            r.font.size = Pt(font_size)
            r.font.name = BODY
            val_str = str(val)
            is_green = val_str in {"Lulus", "Ada", "Penuh", "100%", "Pass", "Passed", "Yes", "Full"}
            is_terra = val_str in {"Terbatas", "Sebagian", "Inggris", "Limited", "Partial", "EN Only"}
            is_muted = val_str in {"Tidak", "No"}
            r.font.bold = ci == 0 or is_green or is_terra
            if is_green:
                r.font.color.rgb = GREEN
            elif is_terra:
                r.font.color.rgb = TERRA_2
            elif is_muted:
                r.font.color.rgb = MUTED
            else:
                r.font.color.rgb = INK
    return shape


def connector_line(s, x1: float, y1: float, x2: float, y2: float, color: RGBColor = TERRA, width_pt: float = 1.4):
    """Gambar garis penghubung lurus untuk diagram Use Case & ERD."""
    conn = s.shapes.add_connector(MSO_CONNECTOR.STRAIGHT, Inches(x1), Inches(y1), Inches(x2), Inches(y2))
    conn.line.color.rgb = color
    conn.line.width = Pt(width_pt)
    conn.shadow.inherit = False
    return conn


def kpi_card(
    s,
    x: float,
    y: float,
    w: float,
    h: float,
    value: str,
    label: str,
    sub: str = "",
    accent: RGBColor = GREEN,
    dark: bool = False,
):
    """Kartu statistik KPI dengan angka serif besar."""
    bg = GREEN if dark else WHITE
    card(s, x, y, w, h, fill=bg, line=None if dark else LINE, accent=accent, top_accent=True)
    text(
        s,
        x + 0.22,
        y + 0.22,
        w - 0.44,
        0.55,
        value,
        size=28,
        color=CREAM if dark else GREEN,
        bold=True,
        font=HEAD,
    )
    text(
        s,
        x + 0.22,
        y + 0.80,
        w - 0.44,
        0.32,
        label,
        size=11.5,
        color=TERRA if dark else TERRA_2,
        bold=True,
    )
    if sub:
        text(
            s,
            x + 0.22,
            y + 1.12,
            w - 0.44,
            h - 1.24,
            sub,
            size=9.8,
            color=rgb("#C8D8CE") if dark else MUTED,
            spacing=1.15,
        )
