# Light mode refresh: design brief

> This brief records the 2026-11 design decisions made for ui-blade, before
> Starstrux forked from it at `b78f4b82`. It names Provisionr and its accent,
> Nebula, as they were then: Nebula is Starstrux's default `accent` ramp now
> (`docs/design-spec.md`). The decisions carry over.

Status: draft, decisions from the style-group review on 2026-11-19.
Branch: `feat/refactor-light-mode-design-lang`.
Source material: Jeff's style groups (01, 03 to 08). Shot labels such as `03-17` refer to
`style_groups/_contact_sheets/index.csv` on Jeff's machine.

Provisionr was designed dark first and light mode was derived from it. This brief sets light
mode's own direction. Component structure mostly stays; the CSS, tokens and a few layout
recipes change.

## Decided

### Shell and navigation
- **Inset white canvas.** The app sits on a grey shell. The sidebar sits directly on the shell
  with no container. Page content is a white panel with 8px corners and a hairline edge.
- **Shell tint `#F7F8FB`**: barely there, with a hint of spacecadet. White is too stark and a
  clear grey step reads dingy (08-11).
- **Sidebar**: square and flush; the current item gets an accent bar plus a Nebula tint.
- **Sidebar group labels**: uppercase with a hairline rule running to the right (03-17).
- **Workspace or org switcher** heading the sidebar (03-17, 03-33).
- **Breadcrumb in the top bar** with a star to bookmark the page (03-32, 03-35).
- **Body fills the width** rather than a fixed max width (03-55, 03-57, 03-59).
- **No section eyebrow on page headers.** The sidebar already says where you are, so a list
  page's header is the title and description only ("Directory" above "Directory Users" goes).
- **Page header band: 16px on every side** (it was 16px across, 8px top and bottom).
- **Record ID and sync time sit at the right end of the tabs row** on pages with tabs, in mono
  grey. Without tabs, meta stays under the title.
- **Record state on the icon tile, not a badge** (trial): `status` + `statusLabel` on
  `<x-strux::page-header>` tint the tile (success, warning, danger, info, neutral), put a small
  symbol on its corner (check, !, ×, i, –) so the state doesn't rest on colour alone, and show
  the label as a tooltip on hover and keyboard focus. The tile is focusable with the label as
  its accessible name.
- Complex apps: horizontal category nav plus a vertical tree for record selection (03-05, 03-65).
  Simple apps: a plain grouped sidebar (03-06).

### Buttons and fields
- **Buttons sized to the 14px body**: sm 32px, md (default) 38px, lg 44px tall; 14px text (16px
  for lg); the 6px control radius. They were 46px with 15px text and an 8px radius. The gradient
  fills, lit edge and glow recipes in `buttons.css` are unchanged.
- **Page header actions use `secondary-outline`**, as the page-header docs say; the white
  raised `secondary` is for form footers (Cancel).
- **The table search is a normal input**: no fill, the control border, the same focus ring as
  every field. It had a grey surface fill and no visible edge.

### Shape
| Element | Radius |
|---|---|
| Controls (buttons, inputs, selects, menus) | 6px |
| Cards, modals, the canvas panel, inset side cards | 8px |
| Badges and status labels | 4px rectangles, no pills |
| Avatars (people and apps) | 6px rounded squares |
| Full-bleed tables, sidebar, record drawers | square |
| Filter tabs | none: underline tabs, same as page tabs |

Never larger than 8px on a product surface. The shape scale and the inset canvas apply to dark
mode too (decided 2026-11-19); only colour values differ between modes.

### Colour and text
- **Secondary text: dark cool grey `#454E63` at weight 300.** 8.3:1 on white and 7.8:1 on the
  shell. This replaces "ink at weight 300" for light mode (an earlier pick, `#5B6478` at 400,
  read too faint at 13px).
- **Form field labels, checkbox labels and radio labels all at weight 500**, a notch above the
  body so they stand clear of help text. Description lines stay grey `#454E63` at 300.
- **Field help text (under form labels) at 12px**, grey `#454E63` at 300.
- **Checkbox and radio lists get 10px between options** (4px more than today's 6px stack).
- **Settings rows take a `label-width` prop: `1/4`, `1/3` (default) or `1/2`** of the row for the
  label and help text, the rest for the field. Set it once on the section so every row lines up;
  a row can override it.
- **Focus on form fields: 2px Nebula** (5.2:1), drawn as the 1px border plus a 1px ring so
  nothing shifts. The colour change marks focus apart from the grey hover edge (1px `#5B6478`).
  Dark grey `#454E63` was the runner-up.
- **Control borders: cool grey `#868FA4`** (3.2:1), on spacecadet's hue at low saturation, not
  spacecadet itself. Light mode's neutrals become one low-saturation ramp on spacecadet's hue
  (shell, hairline, control border, grey text, ink); spacecadet stays the brand navy.
- **Lines are translucent: ink at 13% opacity, 6% between rows** (`#DFE0E1` and `#F0F0F1` on
  white). Card edges, section and divider rules, table lines and the canvas edge all use them,
  so they adapt to whatever surface they sit on. Replaces the spacecadet-tinted hairlines.
- **Form sections in one card, titled by numbered dividers**: `<x-strux::form-section
  variant="divider" number="1">` drops the per-section card; sections stack inside one card
  with 16px extra above each one after the first. The description sits under the divider in
  grey at 300.
- **Form section titles: the numbered divider.** Extend `<x-strux::divider-hr-labeled>` (which
  already takes `align`) with an optional `number` and a `badge` variant, where the label sits
  in a 4px bordered box joined to the line. Uppercase 12px at 600, hairline rule. A `spacing`
  prop sets the room around it: `sm` (8px above, 6px below), `md` default (16px above, 12px
  below), `lg` (28px above, 16px below).
- **Status labels**: soft tints, now as 4px rectangles.
- **Accent stays Nebula**; no black active nav item.
- **Token names move to role + strength** (08-24): `bg-base`, `bg-subtle`, `border-base`,
  `border-subtle`, `text-base`, `text-subtle`, `text-inactive`, `icon-base` and so on, with
  aliases from today's names so existing components keep working.

### Dark mode, decided 2026-11-19
Same structure, shape, type and weights as light; only colour values differ.

| Role | Value | Contrast |
|---|---|---|
| Page | cool grey, deep: `oklch(0.130 0.012 267)` `#06070C` | |
| Card / canvas | `oklch(0.175 0.012 267)` `#0E1016` | |
| Field | `oklch(0.187 0.012 267)` `#111319`; affix `#17191F`, disabled `#15171D` | |
| Lines | white at 14% opacity, 6% between rows (`#303137` / `#1C1E24` on the card) | decorative |
| Control borders | cool grey `#626B7E`, hover `#81899E` | 3.5 / 5.3 on the field |
| Focus | 2px Nebula-450 `#CD60FF`, same 1px border + 1px ring | 5.9 |
| Checked fills | Nebula-550 with a white mark (unchanged) | 4.2 |
| Primary button | Nebula-450 with Nebula-950 text (unchanged) | 4.8 |
| Labels, body | white, weights as light (labels 500, body 400) | 18.6 |
| Help and secondary text | soft grey `#A2ADC5` at 300, the twin of light's `#454E63` | 8.4 |
| Placeholder | white at 55% | 5.4 |
| Error text | red-400 `#F87171` | 6.7 |

- **Help text goes soft grey, not white.** Today's dark rule (all text white, hierarchy from
  weight alone) is retired: labels stay white at 500 and help text drops back in colour and
  weight together, matching light mode.
- **Cool grey, deep replaces navy** (`#01020E` page, `#070D1A` card today). It sits on the same
  hue as the light-mode neutrals at chroma 0.012, so the two modes read as one system and
  Nebula no longer competes with a blue. Compared and passed over: navy (today and lifted),
  spacecadet, slate, steel blue, lighter cool greys, graphite, zinc, neutral, black, plum,
  inset cards.
- **Every navy dark token moves to the cool grey ramp** when the tokens are rebuilt: sidebars,
  navbars, dropdowns, selects, popovers, overlays, hover fills (`#18213A`) and the sky
  active state (`#0369A1`), not just page and card.
- **Today's dark field edges fail 1.4.11**: Nebula-450 at 45% is 2.0:1 on the card and only
  passes on hover. The cool grey borders fix it. Checkboxes and radios (spacecadet-550,
  3.7:1) already passed.

### Type and density
- **Every weight one notch (100) below today's, in both modes**: titles and stat values 600;
  headings, column headers, badges, eyebrows, active tabs, buttons and the current sidebar
  item 500; body, table and sidebar text 400; subtitles and supporting text 300.
- **Mono: Red Hat Mono** for IDs, keys and dates (replaces IBM Plex Mono).
- **Sans: Red Hat Text** for everything in the app, headings included. Red Hat Display stays
  available as `--font-display` for marketing pages only.
- **Text size: 14px body** (`--text-sm` = 0.875rem, Tailwind's stock value), labels, mono and
  help text 12px. 13px read small on real pages; 14px matches the sidebar links and Filament
  table cells, which were already 14px. One size for
  everyone, no per-user setting. Sizes stay in rem so a browser's default font size and zoom
  both scale the text.

### Accessibility (WCAG 2.2 AA), checked 2026-11-19
Text contrast passes everywhere checked in light mode:

| Pair | Ratio |
|---|---|
| Grey text `#454E63` on white / on the `#F7F8FB` shell | 8.3 / 7.8 |
| Nebula-600 links on white; white on the Nebula-600 primary button | 5.2 |
| Nebula-700 on its tint (current sidebar item) | 5.8 |
| Danger / success / warning badge text on its tint | 6.8 / 6.5 / 6.4 |
| Placeholder (ink at 60%) on white | 5.0 |

**Must fix: control borders (1.4.11 Non-text contrast).** Text inputs, selects, checkboxes,
radios and switches identified only by their outline need 3:1 against their background.
Today's light `--input-line` (spacecadet-200) is 1.5:1. A cool grey around `#868FA4`
(3.2:1 on white) clears it. Dark mode fails the same rule: its field edges are 2.0:1, fixed
by cool grey `#626B7E` (3.5:1). Card hairlines, table lines and the canvas edge are
decorative and exempt.

**AA by default, no accessibility mode.** WCAG allows a conforming alternate version reached
through a user preference, but the default experience is what customers' accessibility
reviews test, and people who need it may never find the switch. Extra modes (such as high
contrast) can go beyond AA; they are never how we reach it.

**Watch:**
- Weight 300 grey at 12 to 13px passes on colour but reads faint: check subtitles on a
  standard-density monitor.
- 2.5.8 Target size: checkboxes, row icon buttons and the row menu dots keep a 24 x 24px
  hit area even as text shrinks.
- 1.4.1 Use of colour: links inside sentences need an underline, not colour alone.
- 1.4.4 and 1.4.10: with the per-user setting gone, browser zoom to 200% and reflow at
  320px wide are the only path to bigger text, so the layout must survive both.
- Dark mode was checked on the form mock (table above); recheck sidebars, menus and tables
  when the navy tokens move to cool grey.

### Tables
- Hairlines by default. A striped option adds `#F8F9FC` on alternate rows for wide data tables.
- Row menu dots pinned at the right edge (01-35).
- Grouped tables with collapsible status groups (05-20, 03-21) and role groups (05-19).

### Patterns to build or restyle
- **Records**: preview in a side panel from a table row, with a link to the full page (05-06);
  tabbed detail page (05-16); change log with before and after values (05-23); property list
  panel with icon, label and value rows (08-03, 08-20); activity log with inline context (06-44).
- **Reviews**: decisions inbox with a detail pane (06-19); finding detail panel (06-07).
- **Kanban**: view switch between column wells holding rich cards and a grouped list. Cards
  support a progress bar, collapsible subtasks and an inline status select; column headers have
  + and an overflow menu.
- **Settings**: settings rows with label and help on the left and the control on the right
  (03-32, 03-70, 06-11); form fields grouped in bordered areas (03-70); security policy toggles
  (05-07); API keys list (05-10); notification matrix (05-22); settings overview cards (05-21).
- **Connectors**: setup wizard with a left stepper (06-21, 06-37).
- **Automation**: node canvas with branches (06-15, 06-55); node picker and command palette with
  shortcuts (06-22, 06-23, 03-46); trigger then action form (06-43).
- **Filters**: left facet panel (04-05); applied filter chips with Clear all (05-05).
- **Modals**: option cards (08-22, 08-32); snippet modal with tabs (08-33); share and
  permissions (06-54); import summary with errors by type (08-07).
- **States**: empty state with two actions (08-09); live progress checklist (08-05);
  date presets menu (08-08); step timeline (03-73); numbered steps (03-63).
- **Content**: knowledge base article layout (06-32).

### Rejected
Nested icon rail nav (03-13), over-simple shells without breadcrumbs (03-19, 03-20), heavy card
shadows (03-22), black active nav item, coloured icon tiles in feeds, dot-grid canvas, floating
canvas toolbar.

## Implementation (2026-11-19)

- **Tokens.** One neutral ramp, `ink-25` to `ink-950`, on spacecadet's hue (anchors within one
  RGB step of every value above). Role tokens (`bg-base`, `bg-subtle`, `bg-muted`, `bg-field`,
  `bg-raised`, `bg-inverse`; `text-default`, `text-subtle`, `text-inactive`, `text-accent`,
  `text-inverse`; `border-base`, `border-subtle`, `border-strong`, `border-control`,
  `border-control-hover`, `border-focus`) are defined per mode and exposed in namespaced
  utilities. The default text colour is `text-default`, not `text-base`: `text-base` is
  Tailwind's 16px size and a colour of that name took it over.
- **Aliases.** Older names (`card`, `foreground`, `muted-foreground-1`, `line-2`, `input-line`…)
  point at the role tokens in `theme-aliases.css`, on `:root, .dark` so a nested `.dark` section
  resolves them, and every component followed without a class change.
- **Radius.** The scale itself is capped (`rounded-lg` 6px, `rounded-xl` and up 8px) rather than
  editing classes across 100+ components.
- **Stylesheet separation.** Token values split by mode (`theme-light.css`, `theme-dark.css`);
  component CSS stays shared, since it reads tokens. `dark:` stays for recipes whose shape
  differs in dark mode.
- **Hardcoded navy and blue** moved onto tokens: the secondary and gray buttons, the primary
  sidebar's hover, `surface-secondary`, Filament's grey scale, and every focus outline (2px
  Nebula). Left as is: the chevron button's fuchsia-to-blue gradient and its blue focus fill.
- **Components changed:** `page-header` (16px padding, `status` + `statusLabel` icon tile, meta in
  the tabs row), `divider-hr-labeled` (`variant="section"`, `number`, `badge`, `spacing`, `as`),
  `form-section` (`variant="divider"`, `number`), `data-table.search` (a plain bordered input),
  button sizes (38 / 32 / 44px, 14px text, 6px radius).
- **Still to do in components:** weights by role (card and page titles 700 → 600, checkbox labels
  and active tabs 600 → 500), card descriptions 12px → 14px, badges to 4px rectangles, avatars
  to 6px squares, the inset canvas and sidebar accent bar, 12px field help text, the
  `label-width` prop on settings rows, three views that use spacecadet as a grey.

## Changes to the design-language skill
Applied 2026-11-19 (design-language, component-design, blade-page-composition, design-review,
brand-theme, blade-components, shadcnblocks-port, plus a new redesign-page skill):
- Rule 1 (one text colour): both modes get a grey secondary text token (light `#454E63`, dark `#A3ADC5`).
- Shape table: cards 12px to 8px, controls 8px to 6px, badges pill to 4px, avatars to squares.
- "No zebra striping": becomes "hairlines by default, stripes as an opt-in for wide tables".
- "Eyebrow" stays for content; sidebar group labels get their own uppercase-with-rule style.
