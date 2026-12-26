---
name: brand-theme
description: Create or change a theme for a product built on Starstrux. A theme is one CSS file of colour values (accent ramp, neutrals, logo colour), imported in place of Starstrux's default themes/starstrux.css, that keeps every contrast target. Includes the hue rules and a generator that builds a luminance-matched accent ramp. Use it whenever someone wants another brand or product to use the design system, asks to change the accent or primary colour, "make it green/teal/orange", match a client's brand, adjust the neutral or dark-mode palette, swap logos, asks to change fonts (themes can't), or asks why a recoloured theme fails contrast.
---

# Brand themes

Several products share this design system, each in its own theme. A theme
changes **values, never roles** (Starstrux's `docs/internal/design-spec.md`, section
5.3):

- The accent is still "interactive and ours".
- Status colours still mean success, warning, danger and info.
- Every component behaves and measures the same.

That's what keeps every brand accessible without re-auditing each component.

Starstrux's files here (`docs/…`, `resources/css/…`, `src/…`) are named from
the package root: this repository, or `vendor/boldlygrow/starstrux/` in a
product. Paths to this skill's own files are relative to its folder:
`.claude/skills/brand-theme/` in Starstrux,
`vendor/boldlygrow/starstrux/.claude/skills/brand-theme/` in a product.

## What a brand may change, and what it keeps

| Change | Keep |
|---|---|
| The accent ramp (the `accent-*` values) | Status colours and their meanings (emerald/green, amber/yellow, red/rose, sky) |
| The neutral ramp (`ink-*`), which also gives the dark-mode surfaces | Every role token's job and contrast target (`text-subtle` 8:1, `border-control` 3:1) |
| `--color-brand` (the logo colour) | Geometry: radius, spacing, density |
| Logo, logomark, favicons, product name | Typefaces (Libre Franklin, Red Hat Mono), the type scale and weights |
| | Button hierarchy and recipe structure, the icon set, WCAG 2.1 AA |

If a brand needs different *behaviour* (a new variant, a new layout), that's a
system change for everyone. Go through [[component-design]], not the theme.

## Start from a named accent

Most products and tenants need no theme file for their accent. Starstrux has
a set of named accents, like Tailwind's palette: `pink`, `red`, `orange`,
`green`, `teal`, `blue`, `violet`, `purple` and `gray`, each in both modes,
chosen from rendered rounds and placed beside the status colours rather than
on them. Name one in `config/starstrux.php` (`theme.accent`, or an
organization's `theme.accent`), or give a hex for a palette of one's own.
`docs/theming/accents.mdx` shows each one in both modes and says how they're built
(`Theme\Ramp::blend`, `Theme\Branding::LIBRARY`).

Write a theme file (below) when a product needs what config can't give: its
own neutrals, a ramp from a designer's palette, or a compiled default that
works without the config.

## Procedure

### 1. Choose the accent hue

Stay clear of the hues already reserved for meaning:

| Reserved for | OKLCH hue, approx. |
|---|---|
| Danger (red, rose) | 16–28° |
| Warning (amber buttons, yellow badges) | 49–86° |
| Success (green badges, emerald buttons; Starstrux's green, 168°) | 150–175° |
| Info and the tertiary button (Starstrux's blue, 257°) | 237–264° |
| Neutrals (the `ink` ramp), chroma 0.004 | any (267° in core) |

- The roomiest band is **purple to magenta, about 305–345°**. Starstrux's
  default accent sits at 313°.
- The named accents sit inside some of these bands on purpose, each placed
  beside its status colour rather than on it (red at 10°, orange at 41°,
  green at 153°, blue at 242°), and chosen by eye from renders beside the
  status colours. A hex at those hues still gets a warning from
  `php artisan strux:theme`: render it beside the status colours first.
- A cyan around 200° fits technically, but reads as a cousin of the emerald
  success button. Low chroma keeps it apart (`--chroma-scale` about 0.45
  gives a calm teal); put it beside the status badges and buttons to check.
- Blues collide with info and the tertiary button, greens with success,
  oranges with warning, and reds and hot pinks with danger.
- If the brand colour sits on a reserved hue (a green brand), use it for the
  **logo** (`--color-brand`) and pick a neighbouring free hue for the
  **accent**. Status colours never move.

### 2. Generate the ramp by luminance, not lightness

Every accent contrast in the system (text on cards, white labels on the
primary button, checkmarks on fills, focus rings, in both modes) was tuned
against the default accent's steps (`themes/starstrux.css`, ui-blade's Nebula).
Keep each step's **WCAG luminance** equal to the default's
and all of them carry over.

Don't just match OKLCH lightness. Hues differ in luminance at the same
lightness. A teal ramp built on the default accent's *lightness* dropped
light-mode accent text (eyebrows were accent then) to 3.8–4.2:1, and axe
found 53 failures. Built on its
*luminance*, it had zero violations in both modes.

```bash
python3 <this skill's folder>/scripts/brand-ramp.py <hue> [--chroma-scale 0.8]
```

It prints the 13 `--color-accent-*` declarations (50–950, plus 450 and 550)
with hex values and contrast on white, ready to paste. `--chroma-scale` below
1 gives a calmer accent. If the product generates its theme with a script of
its own, put the result in that script, not in the CSS it writes.

With a designer's palette instead, match each step's contrast against white:

| Step | 50 | 100 | 200 | 300 | 400 | 450 | 500 | 550 | 600 | 700 | 800 | 900 | 950 |
|---|---|---|---|---|---|---|---|---|---|---|---|---|---|
| Contrast with white | 1.07 | 1.17 | 1.37 | 1.76 | 2.64 | 3.14 | 3.76 | 4.39 | 5.15 | 6.75 | 8.61 | 10.51 | 14.95 |

The steps that carry the most:

| Step | Job |
|---|---|
| 600 | Light-mode text, links, focus and checked fills |
| 450 | Dark-mode text and outlines |
| 550 | Dark-mode checked fills, and the light end of the primary button |
| 950 | Text on dark-mode filled accent surfaces |

### 3. Neutrals: leave them neutral

Starstrux's greys are neutral: the `ink` ramp is chroma 0.004 at every step
(since 2026-12-20, when the person chose neutral backgrounds and surfaces over
SiloStack's baltic-blue greys, which made dark mode navy). Every neutral in
both modes comes from that one ramp (light shell, lines, control borders,
secondary text, and the whole dark mode: page 950, cards 925, fields and menus
900), so a theme leaves it alone: the brand shows in the accent and the logo,
not in tinted greys. A theme that already redefines `--color-ink` and
`--color-ink-25` to `--color-ink-950` should drop those lines, or match
core's values. If one ever must, it keeps each step's luminance, so the
steps still hold their contrast:

| Step | Job | Must reach |
|---|---|---|
| 400 | Light control border | 3:1 on white |
| 500 | Dark control border | 3:1 on ink-900 |
| 600 | Light secondary text | 7:1 on white and on ink-25 |
| 300 | Dark secondary text | 7:1 on ink-925 |

Set the unstepped `--color-ink` too, luminance-matched at the same hue. It is
light mode's `text-default`, `bg-inverse` and `text-inactive`, and the base of
the translucent light-mode lines (`border-base`, `border-subtle`,
`border-strong`). A theme that rebuilds only `ink-25` to `ink-950` leaves
light-mode body text and lines in Starstrux's cool `#0B0F1A` while every other
neutral moves.

Lines are translucent ink or white (`--border-base` and friends in the theme
files), so they follow whatever surface they sit on and rarely need a brand
value. A product's brand navy, or any other brand colour that isn't the
accent or the logo colour, is the product's own ramp in its theme, never a
neutral. Name those decorative ramps with a prefix of the product's own
(`grow-emerald-*`, not `emerald-*`), so a palette name never shadows a status
colour. They're for charts, illustrations and brand marks, inside a
component, and never for text: their mid steps sit below the contrast
targets. The design lint checks them with `--decorative <prefix>`
([[design-review]]).

### 4. Identity

| What | Where |
|---|---|
| Logo colour | `--color-brand`. Brand marks only, the same in both modes |
| Logo and logomark | `config/starstrux.php` (`logo.light`, `logo.dark`, `logomark.light`, `logomark.dark`), or a slot on `<x-strux::logo>` / `<x-strux::logomark>`, or the product's own logo components. Starstrux ships no artwork; without any, they show the app's name and its initial |
| App shell | `<x-strux::layouts.app>` takes the app's rail and section nav as its `rail` and `nav` slots, and reads a user's `ui_mode` for dark mode. The product's own layout component fills them |
| Name, meta, favicons | `config/starstrux.php` (`name`, `description`, `og_image`) for the layouts' titles and meta tags; favicons at `/favicon.png`, `/favicon.svg` and `/apple-touch-icon.png` in the app's `public/` |
| Fonts | Not part of a theme. Every product uses Libre Franklin and Red Hat Mono (`theme-tokens.css`), loaded with `@googlefonts` from `config/google-fonts.php`, so a page reads the same in each of them |

### 5. Ship it as one file in the product's repo

A theme lives with its product, not in Starstrux. Copy
`resources/css/themes/starstrux.css` from the package, replace its values, and
import it in `app.css` in place of Starstrux's. A product that generates its
theme with a script writes this file from it; never edit a generated theme
by hand, change the script and regenerate:

```css
/* resources/css/theme.css in the product: the accent, the logo colour and,
   only if the neutrals change, the ink ramp */
@theme {
  /* paste the brand-ramp.py output here: --color-accent-50 … -950 */
  --color-brand: #057983;
  /* brand text: the 700 and 450 steps of a ramp at the logo's hue and
     saturation (`php artisan strux:theme --css` with theme.brand set) */
  --color-brand-strong: oklch(0.464 0.079 205.0);
  --color-brand-bright: oklch(0.650 0.074 205.0);
  /* only if neutrals changed: --color-ink, --color-ink-25 … --color-ink-950 */
}
```

```css
/* resources/css/app.css */
@import '../../vendor/boldlygrow/starstrux/resources/css/index.css';
@import './theme.css';
```

The `@theme` block registers the `accent-*` and `brand` names and sets their
values, so Tailwind generates their utilities and the role tokens read them.
An `ink-*` declaration there replaces core's, since a later `@theme` wins.
Never fork component CSS per product.

### 6. Verify

1. Render the design-system sheet (`design-system-sheet.blade.php`, in the
   export bundle's `extras/`), or the product's own local design-system page
   with its `accent`, `ink`, status and decorative swatches, behind a
   dev-only route, in both modes.
2. Run axe (WCAG 2.1 A and AA) on that page and on the brand's key pages (a
   dashboard, a record, a table page), in both modes. The target is zero
   violations.
3. Look at the button labels. axe can't read text on gradients. A
   luminance-matched ramp keeps the measured worst case (4.59:1 light, 4.6:1
   dark), but check anyway.
4. Put the accent next to the success, warning and danger buttons and badges.
   They must still read as different things at a glance.

## Colours from config instead of a theme file

When only the accent and the logo colour change, and above all when they
change per organization, a theme file isn't needed: set `theme` and
`organizations` in `config/starstrux.php`, and Starstrux builds the same
luminance-matched ramp at runtime (`src/Theme/Ramp.php`, the PHP twin of
`brand-ramp.py`). `docs/theming/custom-themes.mdx` ("Colours from config") has
the config. Run `php artisan strux:theme` to check it: it applies the hue
rules above and warns about an accent that reads as a status or as grey.

A theme file is still the way to change neutrals.

## Everything follows a theme

Every colour in the recipes reads a token, including the gradient spinner,
`page-bg-gradient`, focus outlines, the secondary and gray buttons, the table
toolbar triggers, `surface-secondary`, the dark surfaces and the primary
button's glow. Brand badges and alerts use `brand-strong` and `brand-bright`
for text.
