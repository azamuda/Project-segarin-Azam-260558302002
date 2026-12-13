# -*- coding: utf-8 -*-
"""Palet warna, konstanta tata letak, dan helper komponen slide SegarIn."""

from pptx import Presentation
from pptx.dml.color import RGBColor
from pptx.enum.shapes import MSO_SHAPE
from pptx.enum.text import MSO_ANCHOR, PP_ALIGN
from pptx.util import Inches, Pt

CREAM = RGBColor(0xFA, 0xF6, 0xEF)
CREAM_2 = RGBColor(0xF2, 0xEB, 0xDE)
GREEN = RGBColor(0x1A, 0x3D, 0x30)
GREEN_2 = RGBColor(0x24, 0x4D, 0x3D)
SAGE = RGBColor(0x4E, 0x78, 0x62)
TERRA = RGBColor(0xB0, 0x7D, 0x48)
TERRA_2 = RGBColor(0x8C, 0x61, 0x36)
INK = RGBColor(0x2A, 0x2A, 0x25)
MUTED = RGBColor(0x6B, 0x6A, 0x60)
AMBER = RGBColor(0xC2, 0x7A, 0x1E)
RED = RGBColor(0xA3, 0x3B, 0x2E)
WHITE = RGBColor(0xFF, 0xFF, 0xFF)
LINE = RGBColor(0xDE, 0xD5, 0xC5)

HEAD = "Georgia"
BODY = "Segoe UI"

W = 13.333
H = 7.5
M = 0.9


def rgb(hex_str):
    hex_str = hex_str.lstrip("#")
    return RGBColor(int(hex_str[0:2], 16), int(hex_str[2:4], 16), int(hex_str[4:6], 16))


def create_presentation():
    prs = Presentation()
    prs.slide_width = Inches(W)
    prs.slide_height = Inches(H)
    return prs


def slide_new(prs, bg=CREAM):
    blank_layout = prs.slide_layouts[6]
    s = prs.slides.add_slide(blank_layout)
    r = s.shapes.add_shape(MSO_SHAPE.RECTANGLE, 0, 0, prs.slide_width, prs.slide_height)
    r.fill.solid()
    r.fill.fore_color.rgb = bg
    r.line.fill.background()
    r.shadow.inherit = False
    return s


def rect(s, x, y, w, h, fill=None, line=None, lw=1.0, radius=None, shape=MSO_SHAPE.RECTANGLE):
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
    x,
    y,
    w,
    h,
    txt,
    size=14,
    color=INK,
    bold=False,
    font=BODY,
    align=PP_ALIGN.LEFT,
    anchor=MSO_ANCHOR.TOP,
    spacing=1.05,
    italic=False,
):
    tb = s.shapes.add_textbox(Inches(x), Inches(y), Inches(w), Inches(h))
    tf = tb.text_frame
    tf.word_wrap = True
    tf.margin_left = tf.margin_right = tf.margin_top = tf.margin_bottom = 0
    tf.vertical_anchor = anchor
    p = tf.paragraphs[0]
    p.alignment = align
    p.line_spacing = spacing
    r = p.add_run()
    r.text = txt
    r.font.size = Pt(size)
    r.font.bold = bold
    r.font.italic = italic
    r.font.name = font
    r.font.color.rgb = color
    return tb


def bullets(s, x, y, w, h, items, size=13.5, color=INK, gap=7, dot=TERRA, spacing=1.08):
    tb = s.shapes.add_textbox(Inches(x), Inches(y), Inches(w), Inches(h))
    tf = tb.text_frame
    tf.word_wrap = True
    tf.margin_left = tf.margin_right = tf.margin_top = tf.margin_bottom = 0
    first = True
    for it in items:
        p = tf.paragraphs[0] if first else tf.add_paragraph()
        first = False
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


def chrome(s, idx, label="SEGARIN  \u00b7  FINAL PROJECT"):
    rect(s, M, H - 0.62, W - 2 * M, 0.012, fill=LINE)
    text(s, M, H - 0.5, 7.0, 0.3, label, size=9, color=MUTED)
    text(s, W - M - 1.2, H - 0.5, 1.2, 0.3, f"{idx:02d} / 17", size=9, color=MUTED, align=PP_ALIGN.RIGHT)


def head(s, kicker, title, idx, sub=None):
    text(s, M, 0.62, 8.0, 0.3, kicker.upper(), size=10.5, color=TERRA_2, bold=True)
    text(s, M, 0.92, W - 2 * M, 1.0, title, size=32, color=GREEN, bold=True, font=HEAD, spacing=1.0)
    rect(s, M, 1.95, 1.5, 0.045, fill=TERRA)
    if sub:
        text(s, M, 2.12, W - 2 * M - 1.0, 0.5, sub, size=14, color=MUTED)
    chrome(s, idx)


def card(s, x, y, w, h, fill=WHITE, line=LINE, accent=None):
    rect(s, x, y, w, h, fill=fill, line=line, lw=1.0, radius=0.06)
    if accent:
        rect(s, x, y, 0.09, h, fill=accent, radius=0.4)


def num_badge(s, x, y, n, fill=TERRA, d=0.52):
    sh = rect(s, x, y, d, d, fill=fill, shape=MSO_SHAPE.OVAL)
    tf = sh.text_frame
    tf.margin_left = tf.margin_right = tf.margin_top = tf.margin_bottom = 0
    tf.vertical_anchor = MSO_ANCHOR.MIDDLE
    p = tf.paragraphs[0]
    p.alignment = PP_ALIGN.CENTER
    r = p.add_run()
    r.text = str(n)
    r.font.size = Pt(15)
    r.font.bold = True
    r.font.name = BODY
    r.font.color.rgb = WHITE
