# -*- coding: utf-8 -*-
"""Entrypoint generator presentasi Final Project SegarIn (19 slide standar Politeknik IDN)."""

from pathlib import Path

from ppt.slides_part1 import build_part1_slides
from ppt.slides_part2 import build_part2_slides
from ppt.slides_part3 import build_part3_slides
from ppt.theme import create_presentation


def main():
    prs = create_presentation()
    build_part1_slides(prs)
    build_part2_slides(prs)
    build_part3_slides(prs)

    out_path = Path(__file__).resolve().parent.parent / "docs" / "SegarIn-Final-Project.pptx"
    out_path.parent.mkdir(parents=True, exist_ok=True)
    prs.save(str(out_path))
    print(f"Saved {out_path} with {len(prs.slides._sldIdLst)} slides")


if __name__ == "__main__":
    main()
