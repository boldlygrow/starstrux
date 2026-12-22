#!/usr/bin/env python3
"""Tile any number of screenshots into labelled sheets, nine to a sheet by default: the whole-app render's
sheets, where contact-sheet.py compares two to four options.

    python3 <this skill's folder>/scripts/grid-sheet.py --out "$SHOTS/after-light.png" \\
        --title "Every page, light" "workspaces=$SHOTS/after/light/workspaces.png" ...
    python3 <this skill's folder>/scripts/grid-sheet.py --out "$SHOTS/after-dark.png" \\
        --title "Every page, dark" --dir "$SHOTS/after/dark"

<this skill's folder> is .claude/skills/optometrist in Starstrux and
vendor/boldlygrow/starstrux/.claude/skills/optometrist in a product.

Each image argument is LABEL=PATH (or pass --dir for every PNG in a folder, by name). Images are numbered
across sheets, so "17 billing" means the same page on every sheet of the run. Each tile shows the top of
the shot at the viewport's proportions (a full-page shot is cropped to its first screen). One sheet is
written as --out; several as --out with -1, -2… before the extension. Needs Pillow.
"""
import argparse
import math
import sys
from pathlib import Path

FONT_PATHS = [
    '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
    '/usr/share/fonts/truetype/liberation/LiberationSans-Bold.ttf',
    '/System/Library/Fonts/Supplemental/Arial Bold.ttf',
    '/Library/Fonts/Arial Bold.ttf',
]


def font(size):
    from PIL import ImageFont

    for path in FONT_PATHS:
        try:
            return ImageFont.truetype(path, size)
        except OSError:
            continue
    try:
        return ImageFont.load_default(size)
    except TypeError:  # Pillow before 10.1 has only the small bitmap font
        return ImageFont.load_default()


def main():
    parser = argparse.ArgumentParser(description='Tile screenshots into labelled sheets.')
    parser.add_argument('--out', required=True, help='the sheet to write, e.g. $SHOTS/after-light.png')
    parser.add_argument('--title', default='', help='a line at the top of every sheet')
    parser.add_argument('--dir', help='take every PNG in this folder, sorted by name, labelled by file name')
    parser.add_argument('--columns', type=int, default=3)
    parser.add_argument('--per-sheet', type=int, default=9)
    parser.add_argument('--tile-width', type=int, default=720, help='each tile, in pixels (default 720)')
    parser.add_argument('--ratio', type=float, default=1440 / 900, help='width / height of a tile (default 1.6)')
    parser.add_argument('images', nargs='*', help='LABEL=PATH')
    args = parser.parse_args()

    try:
        from PIL import Image, ImageDraw
    except ImportError:
        sys.exit('Pillow is missing: python3 -m pip install --user Pillow')

    items = []
    if args.dir:
        items += [(p.stem, p) for p in sorted(Path(args.dir).glob('*.png'))]
    for arg in args.images:
        label, sep, path = arg.partition('=')
        if not sep or not path:
            sys.exit(f'"{arg}" is not LABEL=PATH')
        items.append((label, Path(path)))
    missing = [str(p) for _, p in items if not p.is_file()]
    if missing:
        sys.exit('No such image: ' + ', '.join(missing))
    if not items:
        sys.exit('No images: pass LABEL=PATH arguments or --dir')
    if args.columns < 1 or args.per_sheet < 1:
        sys.exit('--columns and --per-sheet are at least 1')

    tw = args.tile_width
    th = round(tw / args.ratio)
    pad, head, caption = 24, 64 if args.title else 24, 32
    big, small = font(28), font(18)
    sheets = math.ceil(len(items) / args.per_sheet)
    out = Path(args.out)
    written = []
    for s in range(sheets):
        chunk = items[s * args.per_sheet:(s + 1) * args.per_sheet]
        cols = min(args.columns, len(chunk))
        rows = math.ceil(len(chunk) / cols)
        sheet = Image.new('RGB', (pad + cols * (tw + pad), head + rows * (caption + th + pad)), (232, 234, 238))
        draw = ImageDraw.Draw(sheet)
        if args.title:
            title = args.title if sheets == 1 else f'{args.title} ({s + 1} of {sheets})'
            draw.text((pad, 18), title, fill=(20, 22, 26), font=big)
        for i, (label, path) in enumerate(chunk):
            r, c = divmod(i, cols)
            x, y = pad + c * (tw + pad), head + r * (caption + th + pad)
            draw.text((x, y + 4), f'{s * args.per_sheet + i + 1}  {label}', fill=(20, 22, 26), font=small)
            im = Image.open(path).convert('RGB')
            im = im.crop((0, 0, im.width, min(im.height, round(im.width / args.ratio))))
            im = im.resize((tw, max(1, round(im.height * tw / im.width))))
            sheet.paste(im, (x, y + caption))
            draw.rectangle([x - 1, y + caption - 1, x + tw, y + caption + im.height], outline=(150, 154, 162))
        target = out if sheets == 1 else out.with_name(f'{out.stem}-{s + 1}{out.suffix}')
        sheet.save(target)
        written.append(str(target))
    print('\n'.join(written))


if __name__ == '__main__':
    main()
