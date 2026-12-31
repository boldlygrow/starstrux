# Starstrux — AI Development Instructions

## Package Identity

- **Package**: `boldlygrow/starstrux`
- **Namespace**: `strux` — all components use `<x-strux::component>` syntax (colon separator)
- **Purpose**: Boldly Grow's Blade component library, for SiloStack and the products after it: light and dark mode, both first-class, built on design tokens, with each product's colours in its own theme
- **Registered via**: `Blade::anonymousComponentPath()` and `Blade::componentNamespace()` in `StarstruxServiceProvider`. Both registrations share the `strux` alias — class-based components win when a class match exists, otherwise Laravel falls back to the anonymous path.

## Design spec

[`docs/internal/design-spec.md`](docs/internal/design-spec.md) is what Starstrux is: its goals,
principles, tokens, components, page patterns and roadmap, and what changed
from ui-blade at the fork. Read it before changing a component, a token or a
page pattern.

## Documentation site

`docs/` is the source of the public documentation, built with Mintlify:
`docs/docs.json` is its configuration and navigation, and the pages are MDX
(`.mdx`), written for people and for agents (`<Visibility for="agents">`
holds notes only agents read). `docs/internal/` holds the maintainers'
records (the design spec, the 2026-11 brief, the accessibility audit) and is
left out of the site by `docs/.mintignore`. Examples in the docs name the demo
company, Redshirt Systems. Check a docs change from `docs/` with
`npx mint validate` and `npx mint broken-links`. Each component page shows
the component in both modes, from `npm run docs:screenshots -- <page>`:
capture it again when a component's look changes (CONTRIBUTING.md,
"Documentation Screenshots").

The site wears Starstrux's look: Mintlify's Aspen theme, set in
`docs/docs.json` (the accent, the white page, the fonts, the logo, the top
bar's links and button), dressed by `docs/starstrux.css`, which copies
Starstrux's role tokens as hex values, each commented with the token it comes
from. The copy doesn't follow the tokens by itself: a change to a colour, a
radius or a font in `resources/css/` changes its copy in `docs/starstrux.css`
(and `docs/docs.json` for the accent and the page's colour) in the same pull
request. The top bar's version chip, a link in `docs/docs.json`, is bumped with
every release; `tests/DocsSiteTest.php` fails until it names the newest one.

## Design language (read this before any visual work)

The look changed in **2026-11**: cool grey neutrals (the `ink` ramp) in both
modes, a cool grey dark mode instead of navy, role tokens, a 14px body
(Libre Franklin, titles too, since 2026-12-25), corners capped at 8px, numbered form sections and a reworked page header.
The decisions, with the screenshots and contrast numbers behind them, are in
[`docs/internal/light-mode-brief.md`](docs/internal/light-mode-brief.md).

The skills under `.claude/skills/` hold the detail. They're the shared set
for every Boldly Grow product: a product keeps no skills of its own and reads
these from `vendor/boldlygrow/starstrux/.claude/skills/`, so write them for any
product, with a product's own facts (its components, pages, routes) left to
its docs. Use them:

| Task | Skill |
|---|---|
| Any visual decision: colour, size, weight, radius, "make this look better" | `design-language` |
| Redesign, refresh or modernise an existing page | `redesign-page` |
| Build or arrange a page from `<x-strux::*>` | `blade-page-composition` |
| A new component, variant, prop or slot | `component-design` (reuse ladder, recipe book) |
| File mechanics: folders, docblocks, `$attributes`; interactive components on Alpine | `blade-components` |
| Port a shadcnblocks block | `shadcnblocks-port` |
| Any user-facing string | `ui-copy` |
| Review a page, component or PR | `design-review` |
| Decide what a page is for and what earns its place on it | `psychologist` |
| Tune a page's spacing, sizes and proportions from rendered variants | `optometrist` |
| Another brand's palette or logo | `brand-theme` |
| A commit message, pull request description or Merge Checklist | `commit-message` |
| Take one change to a pull request | `pr` |
| Land a big effort as a sequence of pull requests | `pr-stack` |
| Release notes and the next version | `changelog` |
| Release Starstrux, move the products to it, and confirm their deploys | `release` |

Every design question put to the person (an A/B/C/D choice) comes with the
options rendered side by side, never as text alone.

The short version:

- **Two text colours**: `text-default` (ink / white) and `text-subtle` (one
  grey, at the body's 400) for help text, descriptions and metadata.
- **Weights**: titles 600 (`text-h1`, `text-h2`, `text-title`, and
  `font-semibold`), headings and labels 500, body and supporting text 400.
  Uppercase labels (`eyebrow text-xs`) are 600 in `text-subtle`.
  Body is `text-base` = 14px (the page default); `text-sm` = 13px (forms,
  tables, tabs, descriptions); labels and mono `text-xs` = 12px.
- **Lines are translucent** (`border-base`, `border-subtle`); control edges are
  solid, neutral grey and reach 3:1 (`border-control`). Focus is 2px accent everywhere.
- **Corners**: 6px controls and buttons, 8px cards, never more.
- **Buttons**: 38px default, 32px small; two side by side are the same size
  (the rows Starstrux draws hold it), and related ones join in a
  `<x-strux::button-group>`. Filled buttons only submit a form or confirm a
  dialog (or an inline confirmation, marked `data-strux-confirm`);
  everything else, a page's main action included, is
  `secondary-outline`. The page header shows its main action joined to a
  "…" menu that holds the rest.
- **Page header**: first in the page, then one `<x-strux::page-body>`; from
  `md` up the header sits on the shell and the page-body under it draws no
  surface: its cards sit on the shell, each with its own edge (a Filament
  table is a card of its own; a `flush` body is one white surface, edge to
  edge), every page starts at the top, and a light page passes `narrow` for
  a 42rem column. The title row is 60px, so its line continues the nav panel
  header's: the title is the page's breadcrumb in `text-h1` (16px: "Okta /
  Groups / dept-eng", from `BoldlyGrow\Starstrux\Breadcrumbs`, which the
  app registers), its parents as text links; no icon tile; one line of
  description ending in the sync time (`meta`). Under it a 44px bar, level
  with the nav panel's strip of tabs: its tabs, with the IDs
  (`ids`, each a `<x-strux::code-chip>`), then the state (`status` +
  `statusLabel`) and other badges at the right end, then a bookmark
  toggle (`trailing`), or without tabs those alone. A list's bar holds at least an "All" tab with its count. Only a
  simple form, and a list without views by exception, have no bar.
- **Tablets**: `md` is 744px, so an iPad gets the shell. The nav panel is a
  drawer below `lg` and can be hidden from `lg`, by the rail's toggle; touch
  screens under 1280px are compact (`theme-compact.css`: 80% spacing, text a
  step smaller); a short touch window scrolls the title row away and keeps the
  bar.
- **Phones** (below `md`): the page is full width under a top bar whose menu
  opens the rail and nav panel in one drawer, and the document scrolls.
  Spacing is compact, text isn't, fields are 16px. Grids start at one column
  (`grid sm:grid-cols-3`).
- **Forms**: a **wizard form** (several sections, such as New Workspace)
  is one card, `<x-strux::form-section variant="divider" number="1"
  id="hosting">` per section, with the sections as anchor tabs in the
  page header's bar. A **simple form** (one section) has no bar. Either
  way the form's Cancel and Save sit in the page header
  (`<x-strux::page-header form="…">`), not at its end.

## CSS architecture

| Layer | Where | Holds |
|---|---|---|
| Ramps and tokens | `resources/css/theme-tokens.css` | `ink` (neutrals); type scale; the radius cap; fonts; `@theme inline` bridges |
| Theme | `resources/css/themes/starstrux.css`, imported by the app after `index.css` | The `accent` ramp and `brand` (the logo colour). A product names one of the accents in config instead (`theme.accent`, [`docs/theming/accents.mdx`](docs/theming/accents.mdx)), or imports its own theme (the brand-theme skill) |
| Role tokens per mode | `theme-light.css` (`:root`), `theme-dark.css` (`.dark`) | `--bg-*`, `--text-*`, `--border-*` values, plus the older tokens' per-mode values |
| Compact density | `theme-compact.css` (touch, under `xl`) | `--spacing` and the 24px target floor on phones and tablets, the smaller text sizes on tablets, 16px fields on iPhones |
| Aliases | `theme-aliases.css` (`:root, .dark`) | Older names (`card`, `foreground`, `muted-foreground-1`, `line-2`, `input-line`…) → role tokens |
| Component CSS | `resources/css/components/*.css` | Gradients, glows, the Filament skin: what utilities can't express |
| Utilities | Blade templates | Layout, spacing, and token colour utilities |

`resources/css/index.css` imports them in that order. Consumers interact via
Blade component props only; they never touch CSS. See
[`docs/contributing/architecture.mdx`](docs/contributing/architecture.mdx) and [`docs/design/tokens.mdx`](docs/design/tokens.mdx).

### Role tokens

The name is the job plus a strength, each in one utility namespace:

- `bg-base` (cards, canvas) · `bg-subtle` (shell) · `bg-muted` · `bg-field` · `bg-raised` · `bg-inverse`
- `text-default` · `text-subtle` · `text-inactive` · `text-accent` · `text-inverse` · `text-icon` · `text-icon-subtle` · `text-field-subtle` (a form field's label, help text and icons)
- `border-base` · `border-subtle` · `border-strong` · `border-control` · `border-control-hover` · `border-focus` (and `divide-*`)

The default text colour is `text-default`, because `text-base` is a font
size (14px, the page default). Older names keep working through the aliases; new code uses
role names. Every value in both modes: `.claude/skills/design-language/references/tokens.md`.

### When to use component CSS vs Tailwind

| Component CSS (`resources/css/components/`) | Tailwind utility in the Blade template |
|---|---|
| Multi-layer gradients | `flex`, `grid`, `gap-*` |
| `padding-box` / `border-box` paint areas | `items-center`, `justify-between` |
| Coloured glow box-shadows | `px-6`, `py-4`, `mt-2` |
| Hover states involving gradient changes | `hidden`, `max-lg:hidden` |
| Inset highlight effects | `w-full`, `min-w-0`, `flex-1` |
| Anything > ~80 chars as a utility string | Role-token colours: `bg-base`, `text-subtle`, `border-control` |

Component CSS classes are named for the component (`.btn`, `.btn-primary`,
`.card-alert-soft-info`, `.sidebar-item`). Every colour in them is a token or a
`color-mix` of tokens, with the contrast it was tuned to in a comment.

## Styling Rules

### Use tokens — never raw colours

```
✅ class="bg-base text-default border-base"
✅ class="text-subtle"
✅ class="border-control focus:ring-1 focus:ring-control focus:border-control"
✅ style="color: var(--text-subtle)"   (component CSS only)

❌ text-gray-500, bg-white, border-gray-200, bg-slate-900
❌ accent-* or ink-* steps on a page (role tokens instead)
❌ #08101F, rgb(245,247,251), rgba(91,141,239,…)
❌ text-foreground/60 (translucent text)
```

### Tailwind v4 canonical syntax

```
✅ p-0!                      (important modifier suffix)
✅ rounded-(--my-radius)     (variable reference)
✅ tracking-[0.08em]         (arbitrary value)

❌ !p-0                      (old important prefix)
❌ rounded-[var(--my-radius)] (old arbitrary-variable syntax)
```

### Modes

- `.dark` on `<html>` switches every token: `@custom-variant dark (&:where(.dark, .dark *));` is in `index.css`. The app layout sets it from the user's `ui_mode`.
- Both modes are first-class. Dark is neutral grey (ink-925 cards on an ink-950 page); the `ink` ramp is neutral (chroma 0.004) and themes leave it so.
- Pages never use `dark:`. Inside a component, `dark:` is for a recipe whose shape differs in dark mode, not for colour (tokens handle that).
- Check every visual change in both modes.

### Transitions

- 120ms for micro interactions, 200ms for anything larger; never longer.
- Alpine transitions: `x-transition:enter`, `x-transition:leave`.

## Component Conventions

### File Structure
- Every component is a **directory** with `index.blade.php` as the root
- Sub-parts are sibling files: `button/group.blade.php` → `<x-strux::button.group>`
- All files are **kebab-case**

### Anonymous vs class-based
- **Default to anonymous** — a single `index.blade.php` with `@props([...])`. No PHP class.
- **Promote to class-based** only when the component needs constructor injection (services, current user, computed URLs) or `shouldRender()`. Place the class at `src/View/Components/<Name>.php` with namespace `BoldlyGrow\Starstrux\View\Components`; PSR-4 picks it up automatically.
- A class named `NavBreadcrumbSelector` resolves as `<x-strux::nav-breadcrumb-selector>`. Subdirectories nest into the tag name: `src/View/Components/Forms/Field.php` → `<x-strux::forms.field>`.
- The paired view, if any, lives at `resources/views/components/<name>/index.blade.php` and is reachable via `view('strux::components.<name>')` from `render()`.

### Props vs Sub-files
- **Props** handle visual variants: `tone`, `size`, `variant`, `icon`, `status`
- **Sub-files** handle structural variants: `group`, `section`, `header`, `footer`
- Reuse the system's prop names: `tone` (neutral, primary, info, success, warning, danger), `size` (sm, md, lg), `variant`. Never a new `color`, `type`, `kind` or `intent`.

### Naming
- Component: `<x-strux::button>`, `<x-strux::table.header-cell>`
- Props: camelCase in Blade (`statusLabel`), kebab-case in HTML (`status-label`)
- Files: kebab-case always

## Interactivity Hierarchy

1. **CSS first**: `:hover`, `:focus-within`, transitions, and the browser's own `<dialog>`, `<details>` and `popover`
2. **Alpine.js**: a registered `Alpine.data()` component per widget (menus, dialogs, tabs, tooltips, the select), in a nonced script; no UI JavaScript library. The recipe is in the `blade-components` skill, "Interactive components: building on Alpine"
3. **Livewire**: server state, real-time updates
4. **React island**: complex client-side widgets only

## Icons

Phosphor via `codeat3/blade-phosphor-icons` (on `blade-ui-kit/blade-icons`):

```blade
<x-icon name="phosphor-house" class="size-5" aria-hidden="true" />
<x-strux::button prefix-icon="phosphor-plus" text="Invite User" />
```

Regular weight by default; `-bold`, `-fill`, `-duotone` suffixes exist. Always `aria-hidden="true"` on decorative icons. No other icon set, no inline SVG.

## Fonts

Libre Franklin (400–700) for the app's text and titles, Red Hat Mono
(400–600) for data, Red Hat Display for marketing pages only. The consuming
app loads them via `spatie/laravel-google-fonts` (the `@googlefonts` Blade
directive); this package only names the families in `--font-sans`,
`--font-heading`, `--font-mono` and `--font-display`, and text's letter-spacing in
`--tracking-text` ([`resources/css/theme-tokens.css`](resources/css/theme-tokens.css)).

## WCAG Requirements

Every component must meet WCAG 2.2 AA, by default (there is no accessibility mode).
The audit of the shared patterns, its findings and the rules that keep pages
clean are in [`docs/internal/accessibility-audit.md`](docs/internal/accessibility-audit.md). The rules:

- Text 4.5:1. Control boundaries (field, checkbox, radio, switch edges) 3:1 against their background; `border-control` is tuned for it in both modes.
- Buttons: native `<button>` or `<a>`, `aria-disabled`, `aria-busy` for loading
- Dropdowns: `aria-haspopup`, `aria-expanded`, `role="menu"`, Escape closes
- Modals: `role="dialog"`, `aria-modal`, focus trap (`x-trap.noscroll`), Escape closes
- Forms: linked `<label>`, `aria-required`, `aria-invalid`, `aria-describedby` for errors
- Tables: semantic HTML, `scope="col"`, `aria-sort`
- Navigation: `aria-current="page"`
- Focus: 2px accent. Form controls `focus:ring-1 focus:ring-control focus:border-control`; other controls `focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control`
- Tooltips open on hover **and** keyboard focus: `<x-strux::tooltip>` listens for focus within its trigger and links its bubble with `aria-describedby`. Never build a tooltip by hand
- Status never by colour alone: a word, or a symbol (the page header shows a record's state as a badge with its label)
- Targets at least 24 × 24px

## Consuming App Setup

Consuming apps need:

1. **CSS**: `@import 'tailwindcss'`, `@plugin '@tailwindcss/forms'`, then the package's `resources/css/index.css` (the published `resources/stubs/resources/css/app.css` is canonical)
2. **Source scanning**: `@source` for the package's `resources/views` and `resources/css`
3. **Fonts**: `config/google-fonts.php` loading Libre Franklin and Red Hat Mono
4. **Layout**: `<x-strux::layouts.app>` (sets `class="dark"` from `ui_mode`), with the app's rail and section nav in its `rail` and `nav` slots, and its name, logo and links in `config/starstrux.php` (`--tag=strux-config`)
5. **Alpine** via Livewire 4 (don't import Alpine separately); Starstrux registers its own components
6. **Vite** for CSS processing

`php artisan vendor:publish --tag=strux-starter --force` writes the stubs. See
[`docs/installation.mdx`](docs/installation.mdx) for the walkthrough.

## Deployment

```bash
php artisan icons:cache    # Cache the icon manifest (recommended)
npm run build              # Build frontend assets
php artisan view:cache     # Optional: compile Blade templates
```

## Testing

`composer test` runs the suite in `tests/` (Pest on Orchestra Testbench, with Filament and Livewire booted as the apps
boot them). CI runs it on every pull request and on `main` (`.github/workflows/tests.yml`). It covers three things:

- `ComponentsTest`: every Blade view in the package compiles, and render checks for the components. Assert structure
  (elements, attributes, the class a recipe hangs on), not whole class strings, so restyling doesn't break tests.
- `FilamentTableTest`: a real Filament table through the overridden `filament-tables::index`.
- Anything visual still needs both modes rendered in an app (see the design-review skill).

```php
it('renders a list page header with one primary action', function () {
    expect($this->render('<x-strux::page-header title="Directory Users" :crumbs="[]" />'))
        ->toMatch('/<h1[^>]*>.*?<span data-slot="crumb-trail-title"[^>]*>\s*Directory Users\s*<\/span>/s');
});
```

## Commits and Pull Requests

Commit messages and pull request descriptions follow the format in
[`CONTRIBUTING.md`](CONTRIBUTING.md#commit-messages-and-pull-requests): a
changelog part for the developers of the apps built on Starstrux, then a
technical part. The `commit-message` skill has the procedure and a checker.
Pull requests are merged by a maintainer, never squashed.
