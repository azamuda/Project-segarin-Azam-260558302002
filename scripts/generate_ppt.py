# -*- coding: utf-8 -*-
"""Entrypoint generator presentasi Final Project SegarIn (.pptx)."""

from ppt.slides_features import build_feature_and_closing_slides
from ppt.slides_intro import build_intro_slides
from ppt.theme import create_presentation


def main():
    prs = create_presentation()
    build_intro_slides(prs)
    build_feature_and_closing_slides(prs)
    out = "SegarIn-Final-Project.pptx"
    prs.save(out)
    print("Saved", out, "with", len(prs.slides._sldIdLst), "slides")


if __name__ == "__main__":
    main()
