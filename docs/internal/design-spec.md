# Starstrux UI: Design Spec

| | |
|---|---|
| Repo | `boldlygrow/starstrux` (from 0.5.0; `starstrux-ui` before) |
| Package | `boldlygrow/starstrux` |
| Blade prefix | `x-strux::` |
| PHP namespace | `BoldlyGrow\Starstrux` |
| Forked from | Provisionr `ui-blade`, `main` at `b78f4b82` (2026-12-04), which carries the 2026-11 design |
| First consumer | SiloStack |
| Status | Draft, 2026-12-08 |

Starstrux is the UI library for Boldly Grow's skunkworks products. It starts as a copy of ui-blade and keeps its architecture, its design language and its quality bar. It drops everything that belongs to Provisionr and makes the brand a theme, so each product can wear its own colours without forking again.

---

## 1. Goals and non-goals

**Goals**

- One component library for every Boldly Grow product: SiloStack first, then whatever comes out of Daystrom.
- Calm, dense, exact screens for operators and admins, in light and dark mode.
- WCAG 2.2 AA by default, in both modes, in every theme.
- Boring to maintain: Blade components, CSS tokens, Tailwind v4 for layout, no build-time magic beyond Vite.
- Readable by people and by AI: appearance lives in tokens and a recipe book, not in long utility strings.

**Non-goals**

- No React, and no WYSIWYG builder.
- No upstream sync with ui-blade. Fixes move across by hand when they matter (see §12).
- No marketing-site kit beyond the guest and error layouts.
- No per-user text size setting. Browser zoom and the browser's font size do that job.

---

## 2. Design principles

These are ui-blade's ten decisions, kept as they are. Everything else in this spec follows from them.

1. **Two text colours.** `text-default` and one grey, `text-subtle`, for help text, descriptions and metadata. Secondary text steps down in colour and weight together. No third grey, no translucent text.
2. **Hierarchy from size and weight.** Titles 600, headings and labels 500, body and supporting text 400. Supporting text steps down in colour and size, not weight.
3. **One accent with one meaning:** interactive, or ours. Links, focus, checked controls, the current nav item, the primary button. Never a status. Focus is 2px accent everywhere.
4. **Status colours are fixed and universal.** Green success, amber or yellow warning, red danger, sky info. The same in every theme, and always with a word or a symbol.
5. **Flat surfaces, translucent hairlines.** Depth is a step in surface colour plus a 1px line. Cards get `shadow-2xs` and nothing more.
6. **Buttons are the only lit things.** Gradient fill, inner highlight, soft glow in their own colour. Nothing else glows.
7. **Dense by default.** 14px body, 38px buttons, about 42px fields, 32px table rows, `gap-4` between siblings.
8. **Data is exact.** Dates `YYYY-MM-DD`, times UTC, IDs and keys in mono, real counts, empty states that say why.
9. **Components, not utilities.** Pages carry layout utilities only. A page that needs an appearance utility is a missing prop.
10. **Both modes, every time.** Light and dark are first-class. Tokens switch the mode; pages never write `dark:`.

---

## 3. What changes from ui-blade

| Area | ui-blade | Starstrux |
|---|---|---|
| Composer name | `provisionr-internal/ui-blade` | `boldlygrow/starstrux` |
| Blade prefix | `x-prv::` | `x-strux::` |
| View namespace | `prv::` | `strux::` |
| PHP namespace | `Provisionr\Ui` | `BoldlyGrow\Starstrux` |
| Service provider | `UiServiceProvider` | `StarstruxServiceProvider` |
| CSS custom properties | `--prv-*` | `--strux-*` |
| Data attributes | `data-prv-*` | `data-strux-*` |
| Events | `prv-toast` and friends | `strux-toast` and friends |
| Config keys, middleware aliases | `prv.toasts`, `prv.filament-csp` | `strux.toasts`, `strux.filament-csp` |
| Accent ramp | `nebula-*` (Provisionr's purple) | `accent-*`, values set by the theme |
| Brand navy | `spacecadet-*` | Removed from core; a theme may add a brand ramp |
| Neutral ramp | `ink-*` | `ink-*`, unchanged |
| Brand | Baked in | A theme file per product (§5.3) |
| Older token names | Aliased in `theme-aliases.css` | Aliased at the fork, then migrated and deleted (Phase 3) |
| Provisionr components | Billing, plans, `provisionr/*` and others | Dropped (§7.3) |
| Logos | `provisionr-logo-*.svg` | Supplied by the app through a slot or config |

---

## 4. Architecture

Four layers, as in ui-blade:

```
Consumer writes:   <x-strux::button prefix-icon="phosphor-plus" text="Add Tenant" />
                                 |
Blade template:    class="btn btn-primary"  +  layout utilities (flex, gap-2)
                          |                          |
                   components/buttons.css       Tailwind utilities
                   (gradients, glows)           (layout, role-token colours)
                          |
                   role tokens: bg-base, text-subtle, border-control…
                   (theme-light.css, theme-dark.css)
                          |
                   ramps: ink (neutrals), accent (theme), status palettes
```

### 4.1 Repo layout

```
starstrux/
├── CLAUDE.md
├── composer.json
├── docs/
│   ├── design-spec.md          # this file
│   ├── tokens.md
│   ├── architecture.md
│   └── getting-started.md
├── .claude/skills/             # see §11
├── resources/
│   ├── css/
│   │   ├── index.css           # the entry; imports in the order below
│   │   ├── theme-tokens.css    # @theme: ramps, type, radius cap, fonts, role-token bridges
│   │   ├── theme-light.css     # :root role tokens
│   │   ├── theme-dark.css      # .dark role tokens
│   │   ├── theme-aliases.css   # older names → role tokens (deleted in Phase 3)
│   │   ├── themes/
│   │   │   └── starstrux.css   # the default theme; a product's own theme lives in its repo
│   │   ├── theme-filament.css  # optional Filament skin palette
│   │   ├── overrides.css
│   │   ├── custom.css
│   │   └── components/*.css
│   ├── views/components/       # anonymous components, one directory each
│   └── stubs/                  # app.css, app.js, vite.config.js, package.json
├── src/
│   ├── StarstruxServiceProvider.php
│   ├── View/Components/        # class-based components, when needed
│   ├── Filament/               # optional skin, CSP helpers
│   └── Flow/                   # diagram support, if kept (§13)
└── tests/                      # Pest on Orchestra Testbench
```

### 4.2 Rules

- Consumers use Blade props only. They never touch CSS.
- Default to anonymous components: `resources/views/components/<name>/index.blade.php` with `@props`. Use a class only for constructor injection or `shouldRender()`.
- Props carry visual variants (`tone`, `size`, `variant`, `icon`, `status`); sub-files carry structure (`.header`, `.body`, `.footer`, `.group`).
- Interactivity in this order: CSS, Alpine, Preline JS, Livewire, and a JS island only for a complex widget.
- Every file is kebab-case.

---

## 5. Tokens

### 5.1 Ramps

**ink: the one neutral family**, cool grey on hue 267. Chroma peaks around 0.037 in the mid-tones and falls to 0.012 at the dark end, so dark mode reads grey, not tinted.

| Step | Job | Hex |
|---|---|---|
| `ink-25` | Light shell | `#F7F8FB` |
| `ink-300` | Dark secondary text | `#A3ADC5` |
| `ink-400` | Light control border | `#868FA4` |
| `ink-500` | Dark control border | `#636B7E` |
| `ink-600` | Light secondary text | `#454E63` |
| `ink-900` | Dark fields and menus | `#101319` |
| `ink-925` | Dark cards and canvas | `#0E1016` |
| `ink-950` | Dark page | `#06070C` |
| `ink` | Light text colour | `#0B0F1A` |

**accent: set by the theme.** At the fork it takes ui-blade's Nebula values, so nothing changes visually on day one.

| Step | Job (default values) |
|---|---|
| `accent-600` | Light: links, focus, checked fills, primary button (`#B002ED`, 5.2:1 on white) |
| `accent-450` | Dark: links, focus, outlines (`#CD60FF`) |
| `accent-550` | Dark: checked fills (`#BB2BF6`, white mark 4.4:1) |
| `accent-950` | Dark: text on the filled primary (`#44015B`, 4.8:1) |

**Status palettes** are Tailwind's green, yellow, red and sky (plus amber and emerald where a recipe already uses them). Themes never change them.

### 5.2 Role tokens

The name is the job plus a strength. Each lives in one utility namespace, so `bg-base` exists and `text-base` stays Tailwind's 16px font size.

| Utility | Job | Light | Dark |
|---|---|---|---|
| `bg-base` | Cards, the content canvas, panels | white | ink-925 |
| `bg-subtle` | The app shell | ink-25 | ink-950 |
| `bg-muted` | Quiet fills: wells, chips, hover rows | ink-50 | white 6% |
| `bg-field` | Inputs | white | ink-900 |
| `bg-raised` | Menus, popovers, dialogs | white | ink-900 |
| `bg-inverse` | Tooltips | ink | white |
| `text-default` | Body, labels, titles | ink | white |
| `text-subtle` | Help, descriptions, metadata (at the body's 400) | ink-600, 8.3:1 | ink-300, 8.5:1 |
| `text-inactive` | Placeholders, disabled | ink 60%, 5.0:1 | white 55%, 5.4:1 |
| `text-accent` | Accent text | accent-600 | accent-450 |
| `text-inverse` | Text on `bg-inverse` | white | ink |
| `text-icon`, `text-icon-subtle` | Icons | follows text | follows text |
| `border-base` | Card edges, rules, the canvas edge | ink 13% | white 14% |
| `border-subtle` | Between rows, inside tiles | ink 6% | white 6% |
| `border-strong` | A line that has to hold its own | ink 22% | white 22% |
| `border-control` | Field, checkbox and radio edges: 3:1 minimum | ink-400, 3.2:1 | ink-500, 3.5:1 |
| `border-control-hover` | The same, on hover | ink-500 | ink-400 |
| `border-focus` | 2px focus | accent-600, 5.2:1 | accent-450, 5.9:1 |

`divide-base`, `divide-subtle` and `divide-strong` match the border roles. Lines are translucent so they sit right on any surface; control borders are solid because they must reach 3:1.

### 5.3 Themes

A theme changes **values, never roles**. It is one CSS file imported after `index.css`.

| A theme may change | A theme may not change |
|---|---|
| The `accent-*` ramp | Role token names or jobs |
| The `ink-*` ramp, at one hue | Status colours |
| A brand or logo colour | Typefaces, type scale and weights (§5.4) |
| | Geometry and component behaviour |
| | Contrast targets |

Themes set colour only. Every product shares one type system, so a page reads the same in each of them.

Every theme must hold these targets in both modes:

| Pair | Minimum |
|---|---|
| Body text on its surface | 4.5:1 (ink and white clear 15:1) |
| `text-subtle` on `bg-base` and `bg-subtle` | 7:1 |
| `border-control` on `bg-field` | 3:1 |
| `border-focus` on `bg-field` | 3:1 |
| `accent-600` text on white | 4.5:1 |
| Label on the filled primary button | 4.5:1 |

The brand-theme skill's ramp generator builds a luminance-matched accent ramp for a new hue.

### 5.4 Typography

| | |
|---|---|
| Sans | Libre Franklin, 400 to 700: everything in the app (`--font-sans`) |
| Headings | The same face at 600: page, card, table, dialog and drawer titles (`--font-heading`, which is `var(--font-sans)`) |
| Mono | Red Hat Mono, 400 to 600: IDs, keys, scopes, dates |
| Tracking | Text 0.015rem more than the face's default (`--tracking-text`, on `body`); mono keeps its own |
| Display | Red Hat Display, `--font-display`, marketing pages only |
| Scale | `text-xs` 12px on 18px (labels, mono, field help), `text-sm` 13px on 20px (forms, tables, tabs, descriptions), `text-base` 14px on 21px (body, the page default); titles `text-h1` 16px, `text-title` 20px and `text-h2` 24px, each at 600 |
| Weights | Titles 600, headings and labels 500, body and supporting text 400. No 300 |

Sizes are rem. Fonts load in the app through `spatie/laravel-google-fonts`; the library only names the families.

### 5.5 Shape, size and motion

| | |
|---|---|
| Radius | The scale itself is capped: `rounded-lg` 6px (buttons, fields, menus), `rounded-xl` and up 8px (cards, panels, dialogs). Status labels 4px, avatars 6px squares, tables square |
| Buttons | 38px (md), 32px (sm), 44px (lg); 14px text, 16px on lg |
| Fields | About 42px; the table search 38px |
| Table rows | 32px, with 28px row icon buttons |
| Chips, count pills | 28px (`h-7`), 20px (`h-5`) |
| Shell | Icon rail 64px, nav panel 260px, page-header band padded 16px on every side |
| Motion | 120ms micro, 200ms anything larger, never longer |

---

## 6. States

| State | Treatment |
|---|---|
| Hover | One step: a tint, a stronger edge or the accent hover. Never all three |
| Focus-visible | 2px accent. Fields: `focus:ring-1 focus:ring-control focus:border-control`. Anything else: `focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control` |
| Selected, checked, current | Accent, with `aria-current` or `aria-checked` set |
| Disabled | `opacity-50`, no pointer events, and a reason in a tooltip |
| Loading | A spinner in the control that started it; the layout stays put |
| Error | `border-destructive` and a message under the field that says the fix |
| Empty | What will appear, why it's empty, and one action |

Tooltips open on hover **and** keyboard focus: the focusable element carries `hs-tooltip-toggle`, because Preline listens there and focus doesn't bubble.

---

## 7. Components

### 7.1 Carry over as they are

The core of the library. Rename the prefix and namespace; no design change.

- **Actions:** `button`, `button-group`, `check-button`, `dropdown`, `dropdown-item`, `text-link`, `action-links`
- **Forms:** `field` (`.group`, `.label`, `.description`, `.error`, `.content`), `input`, `input-number`, `input-submit`, `textarea`, `select`, `select-search`, `select-tags`, `select-scroll`, `checkbox`, `radio`, `switch`, `tri-toggle`, `choice-list`, `card-checkbox`, `card-radio`, `datepicker`, `range-slider`, `pin-input`, `file-input`, `file-upload-progress`, `form-section`, `form-grid`, `form-control-row`, `form-repeater`, `form-save-bar`, `form-media`, `form-image-picker`, `searchbox`, `label`
- **Layout and surfaces:** `card` (and parts), `card-tabs`, `card-alert`, `card-empty-state`, `page-header`, `page-body`, `page-tabs`, `detail-layout`, `editor-layout`, `describe-card`, `describe-sidebar`, `descriptor-card`, `meta-panel`, `settings-panel`, `settings-block`, `settings-row`, `divider-hr-labeled`, `accordion`, `tabs`, `subnav`, `breadcrumb`, `modal`, `overlay`, `popover`, `tooltip`, `wizard`, `stepper`
- **Data:** `data-table`, `table`, `tables`, `stats-table`, `stat`, `stat-cluster`, `badge`, `avatar`, `avatar-group`, `list-group`, `lists`, `tree-view`, `tree-view-checkbox`, `progress`, `progress-timeline`, `timeline`, `activity-timeline`, `event-log`, `event-timeline`, `kanban`, `chart`, `code-block`, `toggle-count`
- **Feedback:** `alert`, `flash`, `toast`, `loading-spinner`, `empty-state`, `empty-actions`, `empty-data`, `empty-stat`, `empty-illustration`, `success-panel`, `audit-note`
- **Navigation:** `app-sidebar`, `sidebar`, `sidebar-icon`, `sidebar-primary`, `nav-link`, `nav-heading`, `navs`, `pagination`, `command-palette`

### 7.2 Carry over, then de-brand

| Component | Change |
|---|---|
| `logo`, `logomark` | No Provisionr artwork. Render the app's logo from a slot or `config('starstrux.logo')` |
| `layouts.app` | Today it reads `App\Support\Nav\Namespaces` and renders `<x-nav.global>` from the app. Make the rail and the namespace nav slots, so the layout has no app classes in it |
| `layouts.guest`, `layouts.error` | Keep; swap Provisionr copy and links for config values |
| `app-sidebar`, `sidebar-icon`, `org-switcher` | Remove Provisionr names from docblocks and examples |
| `toast`, `code-block`, `button`, `badge`, `onboarding`, `setup-step` | Rename `prv` events, data attributes and JS globals; rewrite examples |
| Filament skin (`src/Filament`, `theme-filament.css`, `components/filament.css`) | Kept: SiloStack uses Filament tables (§14) |

### 7.3 Drop at the fork

Provisionr product components. They stay in ui-blade's history if a product ever needs one.

- `billing-*` (7 components), `plan-card`, `plan-change-modal`
- `provisionr/*` (`auth-gate`, `federation-sector-dropdown`)
- `workspace-export`, `cli-menu`
- `layouts.legal`, `layouts.launch`, `layouts.plt`, `layouts.marketing`, `marketing/*`
- `resources/assets/provisionr-logo-*.svg`

### 7.4 Review before keeping

Demo-style cards from ports and experiments. Keep one only if a Boldly Grow product will use it in the next 90 days.

Reviewed at the fork: all kept, `flow` with its script opt-in page by page (section 14).

`connection-card`, `integration-card`, `location-card`, `marketshare-card`, `member-list`, `mega-menu`, `org-list`, `profile-pane`, `project-card`, `projects-card`, `recipient-detail`, `talent-card`, `team-table`, `transaction-detail`, `video-card`, `video-embed`, `welcome-header`, `logo-vendor`, `flow`

### 7.5 Finish at the fork

ui-blade's brief left these for a component pass. Do them once in Starstrux rather than carrying the debt:

- Card titles and the page-header title from 700 to 600.
- Checkbox labels and active tabs from 600 to 500.
- Card descriptions from `text-xs` (12px) to `text-sm` (14px) in `text-subtle`.
- `badge` defaults to a 4px status rectangle instead of a pill.
- `avatar` becomes a 6px square.
- The inset canvas: page content on a `bg-base` panel with 8px corners and a `border-base` edge, on the `bg-subtle` shell.
- The current sidebar item gets an accent bar plus the accent tint.
- Field help text at 12px.
- `settings-row` gets `label-width` (`1/4`, `1/3` default, `1/2`), set once on the section with a per-row override.
- `card-checkbox` and `card-access-metadata` stop using spacecadet as a grey.
- The chevron button's blue focus becomes the accent.
- Translucent text in `describe-sidebar` items and `kanban` becomes `text-subtle`.
- `tooltip` puts `hs-tooltip-toggle` on its focusable child, so every tooltip opens from the keyboard.

---

## 8. Page patterns

### 8.1 App shell

- A 64px icon rail, a 260px namespace panel, then the page. The rail and panel sit on the shell, each with a hairline on its right edge.
- **The page header sits on the shell too**, first in the page; the page's `page-body` is the inset canvas under it, 8px below its bar, scrolling on its own. Two lines run across the screen: the 60px title row continues the panel header's line (and, with no panel, runs under the rail's logomark), and the 44px bar under it continues the line under the panel's row. Below `md` the header goes back into the inset.
- **Almost every page has the bar**: its tabs, or a record's IDs and state. A list has at least an "All" tab with its count; a wizard form (several sections) shows its sections as anchor tabs. A simple form (one section) has no bar, nor, by exception with a reason on its brief, a list with nothing to split.
- **Each section's panel has a strip of tabs under its header**, the bar's height (`app-sidebar.tabs`), that swap the panel's contents: Navigate, Actions, Search, Docs, CLI, AI. Never dropdown menus, never a search field in the row: search is a tab (⌘K). A page's bookmark is a toggle at the right end of the page header's bar.
- Sidebar group labels are uppercase with a hairline running to the right.

### 8.2 Page header

- **The title is the page's breadcrumb** in `text-h1` (16px): its parents as text links, then the page in ink ("Okta / Groups / dept-eng"). The app registers how to work out a page's parents with `Breadcrumbs::using()`; a page can pass `crumbs` instead. No icon tile, and no section eyebrow when there are crumbs.
- A one-line description, the page's main action as a `secondary-outline` button, joined to a `…` menu named "{Title} Actions" that holds every other action. Filled buttons only submit a form or confirm a dialog.
- **The sync time ends the description's line** (`meta`, in mono, a dot between each fact).
- **A record's IDs and state sit at the right end of the tabs row** (filling the bar when there are no tabs), in that order: the `ids` slot's code chips (`id`, then `handle`, each with its column as a `prefix`), then `status` plus `statusLabel` as a badge with its word, then other badges, on one row that doesn't wrap (except on a phone): the first ID chip shortens first. They give way before the tabs do, and the state never drops to a row of its own.
- The band is 60px with its line, the same as the section panel's header row and a table's header band; in the shell it never grows or wraps.
- No `size="lg"` buttons in the header.

### 8.3 Body

- `<x-strux::page-body>`: 16px gutter inside the inset, `gap-4` between siblings.
- Grid and flex for layout. No appearance utilities on the page.

### 8.4 Forms

- **A long form is one card.** Inside it, each section is `<x-strux::form-section variant="divider" number="1" title="…" description="…">`, numbered in order. The footer (Cancel, Save Changes) goes on the last section.
- Section titles: uppercase 12px at 600, a hairline to the right, an optional step number in a 4px box.
- Labels at 500, help text at 12px in `text-subtle` 300, 10px between checkbox and radio options.
- Settings lists use `settings-row` with `label-width`.

### 8.5 Tables

- Filterable, sortable or searchable data uses the Filament skin when it's present; a static table uses `data-table`.
- Hairline rows (`divide-subtle`). Stripes only for a wide data table that asks for them. No vertical lines unless the table is dense numbers.
- The search field is a plain input with the control border.
- Right-align numbers; mono for IDs and dates.

### 8.6 Overlays and feedback

- Drawers for records, modals for decisions. Modals never stack.
- Toasts confirm something that just happened. Alerts describe a condition that lasts. An error that needs action is never a toast.

---

## 9. Accessibility

WCAG 2.2 AA is the default, not a mode.

- Text 4.5:1; control boundaries 3:1; focus visible at 2px.
- Targets at least 24 × 24px.
- Status never by colour alone.
- Native `<button>` and `<a>`; `aria-disabled` and `aria-busy` where they apply.
- Dropdowns: `aria-haspopup`, `aria-expanded`, `role="menu"`, Escape closes.
- Modals: `role="dialog"`, `aria-modal`, focus trap, Escape closes.
- Forms: linked labels, `aria-required`, `aria-invalid`, `aria-describedby` for errors.
- Tables: semantic markup, `scope="col"`, `aria-sort`.
- Navigation: `aria-current="page"`; headings follow the page outline (cards default to level 2).
- Every component is checked with axe in both modes before it merges.

---

## 10. Consuming app setup

1. `composer require boldlygrow/starstrux`
2. `php artisan vendor:publish --tag=strux-starter --force` writes `app.css`, `app.js`, `vite.config.js` and `package.json`.
3. In `app.css`: `@import 'tailwindcss'`, `@plugin '@tailwindcss/forms'`, Preline's variants, `@import` of the package's `resources/css/index.css`, the theme file, then `@source` for the package's `resources/views` and `resources/css`.
4. `config/google-fonts.php` loads Libre Franklin (400..700) and Red Hat Mono (400..600).
5. The layout `<x-strux::layouts.app>` sets `class="dark"` on `<html>` from the user's mode.
6. Alpine comes from Livewire 4; Preline JS is initialised and re-initialised on Livewire morph.

---

## 11. Docs and skills

Carry ui-blade's guidance over, rename `prv` to `strux`, and drop Provisionr examples:

| Skill | Keep for |
|---|---|
| `design-language` | Taste and rules; regenerate `references/tokens.md` with `scripts/token-table.py` |
| `component-design` | The reuse ladder, catalog and recipe book |
| `blade-components` | File mechanics, docblocks, Preline re-init |
| `blade-page-composition` | Page rules |
| `redesign-page` | Bringing a page up to this design |
| `design-review` | The review checklist and `design-lint.py` (add `accent` to its raw-ramp list) |
| `brand-theme` | Themes and the accent ramp generator |
| `ui-copy` | Microcopy; rewrite the Provisionr voice notes for Boldly Grow |
| `shadcnblocks-port` | Porting blocks |
| `changelog`, `commit-message` | Release notes and commit style |
| `release` | Releasing Starstrux, upgrading the products, confirming their deploys |

`CLAUDE.md` points to this spec and the skills, the way ui-blade's does.

---

## 12. Fork procedure

1. Copy ui-blade at `b78f4b82` into `starstrux-ui` without its git history, or keep the history and add a `forked-from` note. Recommended: no history, a first commit that says where it came from.
2. Delete the components in §7.3 and their tests.
3. Run the rename sweep, in this order, and review the diff by hand:

   | Find | Replace |
   |---|---|
   | `Provisionr\Ui` | `BoldlyGrow\Starstrux` |
   | `UiServiceProvider` | `StarstruxServiceProvider` |
   | `provisionr-internal/ui-blade` | `boldlygrow/starstrux` |
   | `x-prv::` | `x-strux::` |
   | `'prv::` and `"prv::` | `'strux::` and `"strux::` |
   | `--prv-` | `--strux-` |
   | `data-prv-` | `data-strux-` |
   | `prv-` in event names and CSS classes | `strux-` |
   | `prv.` in config keys and middleware aliases | `strux.` |
   | `--color-nebula-` | `--color-accent-` |

4. Move Nebula's values to `themes/starstrux.css` as the `accent` ramp; remove `spacecadet` from `theme-tokens.css`.
5. Search for what the sweep can't catch: `grep -rni "provisionr\|nebula\|spacecadet" resources src docs .claude tests`.
6. `composer test`, `npm run build`, then render a list page and a form page in both modes and compare with ui-blade's.
7. Tag `0.1.0`.

When ui-blade fixes something Starstrux also has (an accessibility fix, a Filament upgrade), port it by hand with a commit that names the ui-blade commit.

---

## 13. Roadmap

| Phase | Scope | Done when |
|---|---|---|
| 0. Fork | Copy, rename, drop Provisionr components | Tests pass; both modes render the same as ui-blade |
| 1. De-brand | §7.2; the accent ramp; the default theme | No Provisionr names or artwork anywhere |
| 2. Finish | §7.5 | The brief's component list is done; axe clean |
| 3. Role names | Migrate every component to role tokens; delete `theme-aliases.css` and the Preline-era tokens (`navbar-*`, `sidebar-*`, `surface-1` to `-5`) that nothing uses | No older token names left; the lint flags any that return |
| 4. SiloStack | SiloStack's theme, in SiloStack's repo; its first pages built only from `x-strux::` | SiloStack's admin shell, a list page and a settings page ship |

---

## 14. Decisions

Settled at the fork, 2026-12-08.

| Decision | Outcome |
|---|---|
| Default accent | Nebula's values under the `accent` name for v0.1. SiloStack chooses its accent in its own theme. Avoid blue |
| Neutral hue | `ink` stays at hue 267 in core; themes may shift it |
| History | A fresh repo, whose first fork commit names `b78f4b82` |
| Filament skin | Stays in core, because SiloStack uses Filament tables |
| Product themes | A product's theme lives in its own repo. Starstrux ships only `themes/starstrux.css`; SiloStack points its own generator at Starstrux's `accent-*` and `ink-*` names |
| Versioning | SemVer from `0.1.0`: products pin a minor |
| `flow` diagrams | Stays in core, opt-in page by page: the app layout doesn't load its script, an explore or edit diagram brings it, and the starter doesn't install the engine (AlpineFlow) |
| Section 7.4 components | All kept |
| Per-organization colours | From `config/starstrux.php`: the publisher's accent and logo colour, and each organization's override, printed as CSS variables per request. Accents come from a library of Tailwind hues that don't mean a status, or from a hex through a luminance-matched ramp generator |
| Chevron triggers | Removed: the breadcrumb-arrow `chevron` triggers on `dropdown` and `mega-menu`, and their dark-mode fuchsia-to-sky edges. No product uses them |
| Type | Libre Franklin for text and titles, on a 12, 13 and 14px scale, with no 300 weight, in every product (2026-12-25), spaced 0.015rem wider than the face's default, chosen on screen (2026-12-28). It replaces Inter with Geist titles (2026-12-16), chosen from renders of a product's busiest pages in both, so a page reads in one face; Inter had replaced Red Hat Text, which read narrow and thin beside other apps. Themes set colour only |
| Page header | Titled by its breadcrumb, with the record's IDs as copyable code chips and its state as a badge, as ui-blade has it since 2026-12-12 (2026-12-16). It replaces the icon tile. It is still being refined; port ui-blade's refinements by hand (§12) |
| Licence | Apache 2.0, copyright Boldly Grow Holdings LLC (`LICENSE`, `NOTICE`). The code forked from ui-blade keeps Provisionr LLC's MIT notice, and the notices for adapted third-party code (Preline UI, shadcn/ui, Filament) are in `THIRD-PARTY-NOTICES.md` |
