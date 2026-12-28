# Token reference

Generated from Starstrux's `resources/css/theme-tokens.css`,
`theme-light.css`, `theme-dark.css`, `theme-aliases.css` and
`theme-shadcn-bridge.css` (`vendor/boldlygrow/starstrux/resources/css/` in a
product) by `scripts/token-table.py` in this skill's folder. Regenerate it
after changing a theme file. If this file and the CSS disagree, the CSS wins.

How to read it:

- **Role tokens come first, and new code uses them**: `bg-base`, `text-subtle`,
  `border-control`, `divide-subtle`. The name is the job plus a strength. The
  default text colour is `text-default`, because `text-base` is a font size
  (14px since Starstrux 0.2.0, the page's body).
- **The table covers colours only.** Type has its own tokens in
  `theme-tokens.css`: the faces (`--font-sans` Libre Franklin, `--font-heading` the same face,
  `--font-mono` Red Hat Mono, `--font-display` Red Hat Display), text's
  letter-spacing (`--tracking-text`, 0.015rem, on `body`) and the sizes
  (`text-xs` 12px, `text-sm` 13px, `text-base` 14px, `text-2xs` 12px for
  uppercase labels, `text-title` 20px, `text-h2` 24px and `text-h1` 16px, the
  last three at 600). [[design-language]] has which to use where.
- **Older names** (`card`, `muted-foreground-1`, `line-2`...) still work. Most
  are aliases of a role token, shown as "→ `role` (value)". Swap them for the
  role name when you touch a component.
- **Neutrals are the `ink` ramp** (`ink-25` to `ink-950`), and `accent` is
  the accent ramp. The table names their steps; the theme sets their values.
  Starstrux's own are cool greys on hue 267 at low saturation (core) and a
  purple accent at 313 (`themes/starstrux.css`, its default theme). A
  product's theme may set others ([[brand-theme]]).
- "at N%" is a translucent mix; "Same" means dark mode doesn't change it.
- Pick a token by its **job**, never by the colour it resolves to today. Brand
  themes change the colours.

#### Role tokens (use these)

| Utility | Light | Dark |
|---|---|---|
| `bg-base` | white | ink-925 |
| `bg-subtle` | ink-25 | ink-950 |
| `bg-muted` | ink-50 | white at 6% |
| `bg-field` | white | ink-900 |
| `bg-raised` | white | ink-900 |
| `bg-inverse` | ink | white |
| `text-default` | ink | white |
| `text-subtle` | ink-600 | ink-300 |
| `text-inactive` | ink at 60% | white at 55% |
| `text-field-subtle` | neutral grey, oklch(0.470 0.005 241.6) | oklch(0.760 0.005 241.6) |
| `text-field-placeholder` | neutral grey, oklch(0.600 0.005 241.6) | oklch(0.620 0.005 241.6) |
| `text-accent` | accent-600 | accent-450 |
| `text-inverse` | white | ink |
| `text-on-accent` | white | white (dark for the gray accent) |
| `text-icon` | → `text-default` (ink) | → `text-default` (white) |
| `text-icon-subtle` | → `text-subtle` (ink-600) | → `text-subtle` (ink-300) |
| `border-base` | ink at 13% | white at 14% |
| `border-subtle` | ink at 6% | white at 6% |
| `border-strong` | ink at 22% | white at 22% |
| `border-control` | neutral grey, oklch(0.649 0.005 241.6), 3.2:1 | oklch(0.505 0.005 241.6), 3.2:1 |
| `border-control-hover` | oklch(0.527 0.005 241.6) | oklch(0.600 0.005 241.6) |
| `border-focus` | accent-600 | accent-450 |
| `divide-base` | ink at 13% | white at 14% |
| `divide-subtle` | ink at 6% | white at 6% |
| `divide-strong` | ink at 22% | white at 22% |

### Older names

Still valid; most are aliases of a role token. Prefer the role name in new code.

#### Page, text and lines

| Utility suffix | Light | Dark |
|---|---|---|
| `background` | → `bg-base` (white) | → `bg-base` (ink-925) |
| `background-1` | → `bg-subtle` (ink-25) | → `bg-subtle` (ink-950) |
| `background-2` | ink-100 | ink-900 |
| `plain` | white | Same |
| `foreground` | → `text-default` (ink) | → `text-default` (white) |
| `foreground-inverse` | white | Same |
| `inverse` | ink-800 | ink-950 |
| `border` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `line-inverse` | white | Same |
| `line-1` | → `border-subtle` (ink at 6%) | → `border-subtle` (white at 6%) |
| `line-2` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `line-3` | → `border-strong` (ink at 22%) | → `border-strong` (white at 22%) |
| `line-4` | → `border-control` (neutral grey) | → `border-control` (neutral grey) |
| `line-5` | ink-500 | ink-400 |
| `line-6` | ink-600 | ink-300 |
| `line-7` | ink-700 | ink-200 |
| `line-8` | ink-800 | ink-100 |
| `eyebrow` | same as `text-subtle` | Same |
| `placeholder` | → `text-field-placeholder` | → `text-field-placeholder` |
| `highlight` | sky-800 | halfway sky-300–sky-400 |
| `muted` | → `bg-muted` (ink-50) | → `bg-muted` (white at 6%) |
| `muted-foreground` | → `text-subtle` (ink-600) | → `text-subtle` (ink-300) |
| `muted-foreground-1` | → `text-subtle` (ink-600) | → `text-subtle` (ink-300) |
| `muted-foreground-2` | → `text-subtle` (ink-600) | → `text-subtle` (ink-300) |
| `muted-hover` | ink-100 | white at 10% |
| `muted-focus` | ink-100 | white at 10% |
| `muted-active` | ink-100 | white at 10% |

#### Accent and form controls

| Utility suffix | Light | Dark |
|---|---|---|
| `primary` | accent-600 | accent-450 |
| `control` | accent-600 | same as `primary` |
| `control-checked` | accent-600 | accent-550 |
| `input-line` | → `border-control` | → `border-control` |
| `input-line-hover` | → `border-control-hover` | → `border-control-hover` |
| `control-line` | → `border-control` (ink-400) | → `border-control` (ink-500) |
| `switch-track` | same as `border-control` | same as `surface-1` |
| `primary-line` | transparent | Same |
| `primary-foreground` | white | accent-950 |
| `primary-hover` | accent-700 | accent-400 |
| `primary-focus` | accent-700 | accent-400 |
| `primary-active` | accent-700 | accent-400 |
| `primary-checked` | accent-600 | accent-550 |
| `switch` | white | Same |

#### Secondary (inverted) and destructive

| Utility suffix | Light | Dark |
|---|---|---|
| `secondary` | ink | white |
| `secondary-line` | transparent | Same |
| `secondary-foreground` | white | ink |
| `secondary-hover` | ink-800 | ink-100 |
| `secondary-focus` | ink-800 | ink-100 |
| `secondary-active` | ink-800 | ink-100 |
| `destructive` | red-700 | red-500 |
| `destructive-foreground` | white | Same |
| `destructive-hover` | red-800 | red-600 |
| `destructive-focus` | red-800 | red-600 |

#### Surfaces

| Utility suffix | Light | Dark |
|---|---|---|
| `layer` | → `bg-field` (white) | → `bg-field` (ink-900) |
| `layer-line` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `layer-foreground` | → `text-default` (ink) | → `text-default` (white) |
| `layer-hover` | ink-50 | ink-850 |
| `layer-focus` | ink-50 | ink-850 |
| `layer-active` | ink-50 | ink-850 |
| `surface` | ink-100 | ink-800 |
| `surface-1` | ink-200 | ink-300 at 18% |
| `surface-2` | ink-300 | ink-600 |
| `surface-3` | ink-400 | ink-700 |
| `surface-4` | ink-500 | ink-600 |
| `surface-5` | ink-600 | ink-500 |
| `surface-line` | transparent | Same |
| `surface-foreground` | ink | ink-200 |
| `surface-hover` | ink-200 | ink-850 |
| `surface-focus` | ink-200 | ink-850 |
| `surface-active` | ink-200 | ink-800 |
| `card` | → `bg-base` (white) | → `bg-base` (ink-925) |
| `card-line` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `card-divider` | → `border-subtle` (ink at 6%) | → `border-subtle` (white at 6%) |
| `card-header` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `card-footer` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `card-inverse` | accent-950 | black |
| `overlay` | → `bg-raised` (white) | → `bg-raised` (ink-900) |
| `overlay-line` | transparent | Same |
| `overlay-divider` | → `border-subtle` (ink at 6%) | → `border-subtle` (white at 6%) |
| `overlay-header` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `overlay-footer` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `overlay-inverse` | accent-950 | black |
| `popover` | → `bg-raised` (white) | → `bg-raised` (ink-900) |
| `popover-line` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `tooltip` | → `bg-inverse` (ink) | → `bg-inverse` (white) |
| `tooltip-line` | transparent | Same |
| `tooltip-foreground` | → `text-inverse` (white) | → `text-inverse` (ink) |
| `table-line` | → `border-subtle` (ink at 6%) | → `border-subtle` (white at 6%) |

#### Menus and selects

| Utility suffix | Light | Dark |
|---|---|---|
| `dropdown` | → `bg-raised` (white) | → `bg-raised` (ink-900) |
| `dropdown-1` | white | ink-925 |
| `dropdown-line` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `dropdown-divider` | → `border-subtle` (ink at 6%) | → `border-subtle` (white at 6%) |
| `dropdown-header` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `dropdown-footer` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `dropdown-item-foreground` | ink | ink-100 |
| `dropdown-item-hover` | ink-50 | ink-800 |
| `dropdown-item-focus` | ink-50 | ink-800 |
| `dropdown-item-active` | ink-50 | ink-800 |
| `dropdown-inverse` | accent-950 | black |
| `select` | → `bg-raised` (white) | → `bg-raised` (ink-900) |
| `select-1` | white | ink-925 |
| `select-line` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `select-item-foreground` | ink | ink-100 |
| `select-item-hover` | ink-50 | ink-800 |
| `select-item-focus` | ink-50 | ink-800 |
| `select-item-active` | ink-50 | ink-800 |
| `select-inverse` | accent-950 | black |

#### Navigation chrome

| Utility suffix | Light | Dark |
|---|---|---|
| `navbar` | white | ink-925 |
| `navbar-line` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `navbar-divider` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `navbar-nav-foreground` | ink | ink-100 |
| `navbar-nav-hover` | ink-50 | ink-850 |
| `navbar-nav-focus` | ink-50 | ink-850 |
| `navbar-nav-active` | ink-100 | ink-800 |
| `navbar-nav-list-divider` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `navbar-inverse` | accent-950 | black |
| `navbar-1` | ink-25 | ink-950 |
| `navbar-1-line` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `navbar-1-divider` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `navbar-1-nav-foreground` | ink | ink-100 |
| `navbar-1-nav-hover` | ink-100 | ink-850 |
| `navbar-1-nav-focus` | ink-100 | ink-850 |
| `navbar-1-nav-active` | ink-100 | ink-800 |
| `navbar-1-nav-list-divider` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `navbar-2` | ink-50 | ink-950 |
| `navbar-2-line` | transparent | Same |
| `navbar-2-divider` | → `border-strong` (ink at 22%) | → `border-strong` (white at 22%) |
| `navbar-2-nav-foreground` | ink | ink-100 |
| `navbar-2-nav-hover` | ink-100 | ink-850 |
| `navbar-2-nav-focus` | ink-100 | ink-850 |
| `navbar-2-nav-active` | ink-100 | ink-850 |
| `navbar-2-nav-list-divider` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `sidebar` | white | ink-925 |
| `sidebar-line` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `sidebar-divider` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `sidebar-nav-foreground` | ink | ink-100 |
| `sidebar-nav-hover` | ink-50 | ink-850 |
| `sidebar-nav-focus` | ink-50 | ink-850 |
| `sidebar-nav-active` | ink-100 | ink-800 |
| `sidebar-nav-list-divider` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `sidebar-inverse` | accent-950 | black |
| `sidebar-1` | ink-25 | ink-950 |
| `sidebar-1-line` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `sidebar-1-divider` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `sidebar-1-nav-foreground` | ink | ink-100 |
| `sidebar-1-nav-hover` | ink-100 | ink-850 |
| `sidebar-1-nav-focus` | ink-100 | ink-850 |
| `sidebar-1-nav-active` | ink-100 | ink-800 |
| `sidebar-1-nav-list-divider` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `sidebar-primary` | ink-50 | ink-950 |
| `sidebar-primary-line` | transparent | Same |
| `sidebar-primary-divider` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `sidebar-primary-nav-foreground` | ink | ink-100 |
| `sidebar-primary-nav-hover` | ink-100 | ink-850 |
| `sidebar-primary-nav-focus` | ink-100 | ink-850 |
| `sidebar-primary-nav-active` | ink-100 | ink-850 |
| `sidebar-primary-nav-list-divider` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `footer` | white | ink-925 |
| `footer-line` | → `border-base` (ink at 13%) | → `border-base` (white at 14%) |
| `footer-inverse` | accent-950 | black |

#### Scrollbars and charts

| Utility suffix | Light | Dark |
|---|---|---|
| `scrollbar-track` | ink-50 | ink-850 |
| `scrollbar-thumb` | ink-200 | ink-600 |
| `scrollbar-track-inverse` | transparent | ink-600 |
| `scrollbar-thumb-inverse` | white | ink-850 |
| `chart-primary` | accent-600 | accent-400 |
| `chart-1` | accent-50 | Same |
| `chart-2` | accent-200 | Same |
| `chart-3` | accent-500 | accent-400 |
| `chart-4` | accent-800 | accent-600 |
| `chart-5` | blue-800 | blue-600 |
| `chart-6` | sky-600 | sky-400 |
| `chart-7` | violet-800 | violet-600 |
| `chart-8` | ink-400 | ink-500 |
| `chart-9` | ink-500 | ink-400 |
| `chart-10` | ink-400 | ink-500 |

`primary-50` to `primary-950` map to the accent ramp (`accent-50` to `accent-950`) in both modes.

**shadcn/ui names**, added by `theme-shadcn-bridge.css` so ported markup resolves:

| Utility suffix | Resolves to |
|---|---|
| `card-foreground` | `foreground` |
| `popover-foreground` | `foreground` |
| `accent` | `muted` |
| `accent-foreground` | `foreground` |
| `input` | `input-line` |
| `ring` | `control` |
| `sidebar-foreground` | `sidebar-nav-foreground` |
| `sidebar-accent` | `sidebar-nav-hover` |
| `sidebar-accent-foreground` | `foreground` |
| `sidebar-border` | `sidebar-line` |
| `sidebar-ring` | `primary` |
