#!/usr/bin/env python3
"""Put two to four screenshots side by side, each under a big letter and a one-line caption.

    python3 <this skill's folder>/scripts/contact-sheet.py --out "$SHOTS/sheet.png" \
        --title "Home: gap between the stat cards" \
        "A=$SHOTS/a.png=gap-4 (today)" "B=$SHOTS/b.png=gap-6" "C=$SHOTS/c.png=gap-3"

<this skill's folder> is .claude/skills/optometrist in Starstrux and
vendor/boldlygrow/starstrux/.claude/skills/optometrist in a product.

Each image argument is LETTER=PATH=CAPTION. Two or three images sit in one row; four make a 2x2 grid.
Screenshots are scaled to the same width so spacing differences read at the same zoom. Needs Pillow.
"""
import argparse
import sys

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
    parser = argparse.ArgumentParser(
        description='Put two to four screenshots side by side, each under a big letter and a caption.',
        epilog='Example: contact-sheet.py --out sheet.png --title "Home: gap between sections" '
               '"A=a.png=gap-4 (today)" "B=b.png=gap-6"',
    )
    parser.add_argument('--out', required=True, help='the PNG to write')
    parser.add_argument('--title', default='', help='one line across the top: the page and the lens')
    parser.add_argument('--width', type=int, default=960, help='width of each screenshot on the sheet (default 960)')
    parser.add_argument('--columns', type=int, default=0,
                        help='screenshots per row; 1 stacks wide strips such as a row of tiles '
                             '(default: 2 for four, else all in one row)')
    parser.add_argument('images', nargs='+', metavar='LETTER=PATH=CAPTION')
    args = parser.parse_args()

    if not 2 <= len(args.images) <= 4:
        sys.exit('Give two to four images.')

    try:
        from PIL import Image, ImageDraw
    except ImportError:
        sys.exit('Pillow is missing: install it for this Python (see references/setup.md).')

    panels = []
    for spec in args.images:
        letter, path, caption = (spec.split('=', 2) + ['', ''])[:3]
        try:
            image = Image.open(path).convert('RGB')
        except OSError as error:
            sys.exit(f'{letter}: {error}')
        scale = args.width / image.width
        image = image.resize((args.width, round(image.height * scale)), Image.LANCZOS)
        panels.append((letter, caption, image))

    columns = args.columns or (2 if len(panels) == 4 else len(panels))
    rows = (len(panels) + columns - 1) // columns
    gutter, label_height, title_height = 32, 76, 64 if args.title else 0
    tallest = max(image.height for _, _, image in panels)
    sheet_width = columns * args.width + (columns + 1) * gutter
    sheet_height = title_height + rows * (label_height + tallest + gutter) + gutter
    sheet = Image.new('RGB', (sheet_width, sheet_height), (226, 230, 236))
    draw = ImageDraw.Draw(sheet)

    if args.title:
        draw.text((gutter, 20), args.title, fill=(11, 15, 26), font=font(30))

    for index, (letter, caption, image) in enumerate(panels):
        column, row = index % columns, index // columns
        x = gutter + column * (args.width + gutter)
        y = title_height + gutter + row * (label_height + tallest + gutter)
        draw.text((x, y), letter, fill=(11, 15, 26), font=font(48))
        draw.text((x + 56, y + 16), caption, fill=(22, 82, 120), font=font(24))
        sheet.paste(image, (x, y + label_height))
        draw.rectangle(
            (x - 1, y + label_height - 1, x + image.width, y + label_height + image.height),
            outline=(160, 170, 185),
        )

    sheet.save(args.out, optimize=True)
    print(args.out)


if __name__ == '__main__':
    main()
