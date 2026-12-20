# Recipe book

The exact class strings the Core components already use, so a new component
looks native instead of "close". **Copy them character for character.**
`bg-primary/10` and `bg-primary/12` are two different styles, and the second
one is how drift starts.

Each recipe lists where it comes from: a Starstrux component in
`resources/views/components/`, or its CSS in `resources/css/` (both under
`vendor/boldlygrow/starstrux/` in a product). If a recipe here and its source
file disagree, the source wins; fix this file. A product's own components take
their classes from here too; they add no recipes of their own.

**Token names (2026-11).** Many recipes still use the older token names
(`bg-card`, `border-border`, `text-muted-foreground-1`, `border-input-line`)
because that is what the source components say. Those names are aliases of
the role tokens now, so a copied recipe already produces the new look. In a
**new** recipe or component, write the role name instead:

| Older name | Role name |
|---|---|
| `bg-card`, `bg-background` | `bg-base` |
| `bg-background-1` | `bg-subtle` |
| `bg-layer` | `bg-field` |
| `bg-dropdown`, `bg-select`, `bg-popover`, `bg-overlay` | `bg-raised` |
| `text-foreground` | `text-default` |
| `text-muted-foreground`, `-1`, `-2` | `text-subtle` |
| `text-placeholder` | `text-inactive` |
| `border-border`, `border-card-line`, `border-line-2`, `border-layer-line` | `border-base` |
| `border-card-divider`, `border-table-line`, `border-line-1` | `border-subtle` |
| `border-line-3` | `border-strong` |
| `border-input-line`, `border-control-line`, `border-line-4` | `border-control` |
| `border-input-line-hover` | `border-control-hover` |

Where a source splits one element's classes across conditionals (a base
string plus a state string), the recipe shows the parts joined with a space
or a `+`. Each part is verbatim.

Contents:

1. Surfaces
2. Edges and hairlines
3. Form controls
4. Selected, current and checked
5. Menus, tooltips and overlays
6. Tones (status tints)
7. Icon tiles and nodes
8. Chips, counts and badges
9. Text roles
10. Rows and lists
11. Focus, hover and disabled
12. Sizes

---

## 1. Surfaces

| Recipe | Classes | Source |
|---|---|---|
| **Card** (a region of a page) | Use `<x-strux::card>`. Its root is `group/card flex flex-col rounded-xl border bg-card text-foreground` + `shadow-2xs dark:inset-shadow-[0_1px_0_var(--card-highlight)]` | `card/index` |
| **Detail card** (stacked in a side column) | `rounded-xl border border-border bg-card p-4 text-foreground shadow-2xs` | `describe-card/index` |
| **Tile** (a small card inside a list, column or board) | `rounded-lg border border-base bg-base p-3 text-sm text-default shadow-2xs` | `kanban/card` |
| **Plain tile** (no shadow, inside a card) | `rounded-lg border border-border p-3.5 text-foreground` | `card-access-metadata` |
| **Well** (a quiet container for tiles: board columns) | `rounded-xl border border-subtle bg-muted p-2` | `kanban/column` |
| **Quiet fill** (neutral notes, chip backgrounds) | `bg-muted` | tokens |
| **Code surface** | `bg-card shadow-2xs relative overflow-hidden rounded-lg border` | `code-block/index` |
| **Side column / rail** | No surface of its own: `flex w-16 shrink-0 flex-col border-e border-base pt-2` on the `bg-subtle` shell, beside the inset canvas | `app-sidebar/rail` |
| **Nav panel row** (Actions and tools) | `flex h-11 w-full shrink-0 items-center border-b border-base px-3`, level with the page header's bar | `app-sidebar/bar` |
| **Spotlight** (one card in a set) | Use `<x-strux::card glow>`. Never copy its classes elsewhere | `card/index` |

Never build a surface from `bg-white`, `bg-slate-*`, `bg-gray-*`, gradients
or `backdrop-blur`.

## 2. Edges and hairlines

| Recipe | Classes | Use |
|---|---|---|
| Default edge | `border` (the base layer makes it `border-border`) | Cards and most surfaces |
| Hairline | `border-base` (older sources: `border-border dark:border-line-2`; both now resolve to the same line, so the `dark:` half is no longer needed) | Chips, gray badges, connector lines, side columns |
| Softer hairline, between rows or inside a tile | `border-subtle` / `divide-subtle` (older: `border-border … dark:border-line-2/55`) | Row lines, dividers inside kanban cards and tiles |
| Divider inside a card | `border-card-divider`; use `divider` on `card.header` or `card.footer` | Card sections |
| Table row line | `border-table-line` | Static tables (Filament tables already have it) |
| Labelled divider | `<x-strux::divider-hr-labeled>` (its lines use `border-card-line`) | "Or sign in with", grouping inside a column |
| **Section title** | `<x-strux::divider-hr-labeled variant="section" as="h2">`; add `number="1"` for a step box, `badge` to box the label, `spacing="sm\|md\|lg"` (8/6, 16/12, 28/16px). Label: `text-2xs font-semibold uppercase tracking-[0.08em] text-foreground`; number box: `inline-grid size-5 place-content-center rounded border border-card-line` | Form and settings sections (`<x-strux::form-section variant="divider">` renders it) |
| Connector line (steps, timelines) | `w-px grow bg-border dark:bg-line-2` (setup-step) or `w-px bg-line-2` (activity-timeline) | Vertical connectors |

## 3. Form controls

Use the components (`input`, `select`, `textarea`, `checkbox`, `radio`,
`switch`, `card-radio`). Copy these only when a new control genuinely needs
the same surface:

| Part | Classes | Source |
|---|---|---|
| Text field surface | `block w-full rounded-lg bg-layer text-foreground placeholder:text-placeholder border border-input-line hover:border-input-line-hover focus:outline-none focus:ring-1 focus:border-control focus:ring-control` | `textarea`, `input` |
| Field padding | `px-3 py-2.5 text-sm` (`ps-10` with a leading icon) | `input` |
| Error state | `border-destructive focus:border-destructive focus:ring-destructive`; message `mt-2 text-xs text-destructive` | `textarea` |
| Help text under a field | `mt-2 text-xs text-muted-foreground-1` (new code: `text-xs text-subtle`) | `textarea` |
| Search field (no fill) | `py-1.5 sm:py-2 ps-10 pe-8 block w-full rounded-lg text-sm bg-card text-foreground placeholder:text-placeholder border border-input-line hover:border-input-line-hover focus:outline-none focus:ring-1 focus:ring-control focus:border-control` | `data-table/search` |
| Select trigger | `bg-layer border border-input-line hover:border-input-line-hover text-layer-foreground rounded-lg` | `select` |
| Control-like trigger (dropdown button, boxed row) | `rounded-lg bg-layer border border-layer-line text-layer-foreground shadow-2xs hover:bg-layer-hover focus:outline-hidden focus:bg-layer-focus` | `dropdown` |
| Checkbox | `shrink-0 size-4 bg-transparent border-control-line rounded-sm shadow-2xs text-control-checked focus:ring-0 focus:ring-offset-0 checked:bg-control-checked checked:border-control-checked disabled:opacity-50 disabled:pointer-events-none` | `checkbox` |
| Boxed check row | `flex items-center p-3 w-full bg-layer border border-layer-line rounded-lg text-sm focus-within:border-control focus-within:ring-1 focus-within:ring-control` | `checkbox` |
| Switch track | `absolute inset-0 bg-switch-track rounded-full transition-colors duration-200 ease-in-out peer-checked:bg-control-checked peer-disabled:opacity-50 peer-disabled:pointer-events-none` | `switch` |
| Switch thumb | `absolute top-1/2 start-0.5 -translate-y-1/2 size-5 bg-switch rounded-full shadow-sm transition-transform duration-200 ease-in-out peer-checked:translate-x-full` | `switch` |

Form controls use `control`, `control-checked`, `control-line` and
`input-line`. They never use `primary`.

## 4. Selected, current and checked

| Recipe | Classes | Source |
|---|---|---|
| Selected choice card | Base `flex w-full flex-col rounded-md border px-3 py-2.5 text-sm transition-colors border-card-line bg-black/5 aria-pressed:shadow-sm`, plus `hover:border-primary/40 aria-pressed:border-primary/40 aria-pressed:bg-primary/15` (the current sidebar item's look: a 15% accent tint inside a 40% accent edge) | `card-radio` |
| Underline tab or nav, current | `border-b-2 border-primary-active text-primary-active font-semibold`; resting `border-transparent text-muted-foreground-1 hover:text-primary-hover` | `navs/item` (bar-underline) |
| Pill nav, current | `bg-primary-100 text-primary-700` (the badge inside: `bg-primary-foreground/20 text-current` on a filled pill) | `navs/item` |
| Count inside the current tab | `group-aria-selected:bg-primary-100 group-aria-selected:text-primary-700` | `tabs/tab` |
| Current workflow step / node | `border-primary bg-primary/10 text-primary-700 dark:bg-primary/18 dark:text-primary-200` | `progress-timeline/node` |
| Selected table row (Filament) | the `strux-row-selected` class | `filament.css` |
| Unread dot | `size-2.5 rounded-full bg-primary ring-2 ring-card` | `activity-timeline/item` |

Always set the matching ARIA: `aria-current="page"` (nav), `aria-current="step"`
(workflow), `aria-selected` (tabs), `checked` (controls).

## 5. Menus, tooltips and overlays

| Recipe | Classes | Source |
|---|---|---|
| Menu panel | `rounded-lg bg-dropdown border border-dropdown-line shadow-md`, in the top layer (`popover="manual"`) | `dropdown` |
| Menu item | `flex items-center gap-x-3.5 py-1.5 px-3 rounded-lg text-sm text-dropdown-item-foreground hover:bg-dropdown-item-hover focus:outline-hidden focus:bg-dropdown-item-focus` | `dropdown/item` |
| Select list item | `aria-selected:bg-select-item-active [&.disabled]:opacity-50 [&.disabled]:cursor-not-allowed [&.disabled]:pointer-events-none py-2 px-4 w-full text-sm text-select-item-foreground cursor-pointer hover:bg-select-item-hover rounded-lg focus:outline-hidden focus:bg-select-item-focus` | `select` |
| Tooltip | `py-1 px-2 bg-tooltip border border-tooltip-line text-xs font-medium text-tooltip-foreground rounded-md shadow-sm` | `tooltip` |
| Modal dialog | `bg-overlay border-overlay-line pointer-events-auto flex flex-col rounded-xl border shadow-2xs` | `modal` |
| Drawer | Use `<x-strux::describe-sidebar overlay>` or `<x-strux::profile-pane>`: a native `<dialog>` run by `struxDialog`, sliding in from its edge (`overlay-dialog overlay-drawer`, `overlay.css`) | `describe-sidebar` |

Don't build a new floating thing: use `<x-strux::dropdown>`,
`<x-strux::tooltip>`, `<x-strux::popover>` or `<x-strux::modal>`. They open in
the browser's top layer, so no container clips them.

## 6. Tones (status tints)

The one tone vocabulary: `neutral`, `primary`, `info`, `success`, `warning`,
`danger`. Name the prop `tone`.

### Fill + text (icon tiles, notices, timeline nodes, avatar tints)

Identical in `activity-timeline/item`, `describe-sidebar/header` and
`describe-sidebar/notice`. Copy this `match` as is:

```php
$tint = match ($tone) {
    'primary' => 'bg-primary/10 text-primary-700 dark:bg-primary/18 dark:text-primary-200',
    'info'    => 'bg-sky-500/12 text-sky-800 dark:bg-sky-400/14 dark:text-sky-200',
    'success' => 'bg-emerald-500/12 text-emerald-700 dark:bg-emerald-400/12 dark:text-emerald-300',
    'warning' => 'bg-amber-500/15 text-amber-800 dark:bg-amber-400/14 dark:text-amber-200',
    'danger'  => 'bg-red-500/10 text-red-700 dark:bg-red-400/14 dark:text-red-300',
    default   => 'bg-foreground/[0.06] text-foreground', // neutral
};
```

### Text only (column headers, chip text, compact events)

From `kanban/column`, `kanban/chip` and `activity-timeline/event`:

```php
$ink = match ($tone) {
    'primary' => 'text-primary-700 dark:text-primary-300',
    'info'    => 'text-sky-700 dark:text-sky-300',
    'success' => 'text-emerald-700 dark:text-emerald-300',
    'warning' => 'text-amber-700 dark:text-amber-300',
    'danger'  => 'text-red-700 dark:text-red-300',
    default   => 'text-foreground',
};
```

(Neutral is full ink: never a translucent `text-foreground/70`.)

### Strong state (completed and failed nodes)

| State | Classes | Source |
|---|---|---|
| Done (filled) | `border-emerald-600 bg-emerald-600 text-white dark:border-emerald-500 dark:bg-emerald-500 dark:text-emerald-950` | `setup-step` |
| Complete (tinted) | `border-emerald-500 bg-emerald-500/12 text-emerald-700 dark:border-emerald-400 dark:text-emerald-300` | `progress-timeline/node` |
| Failed | `border-red-500 bg-red-500/10 text-red-700 dark:border-red-400 dark:bg-red-400/14 dark:text-red-300` | `progress-timeline/node` |
| To do | `border-border bg-card text-foreground dark:border-line-2` | `setup-step` |
| Pending (dashed) | `border-dashed border-foreground/25 dark:border-line-2` | `progress-timeline/node` |

### Persistent page notices

Use `<x-strux::card-alert>` (`severity`, `variant`, `role`). Don't recreate its
tints. A quiet aside next to a control is `<x-strux::audit-note>`.

## 7. Icon tiles and nodes

| Recipe | Classes | Source |
|---|---|---|
| 48px accent header tile | `flex size-12 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary ring-1 ring-inset ring-primary/25` (40px / `rounded-lg` on small cards). Use `card.header icon="…"` | `card/header` |
| 38px tone tile | `flex size-9.5 items-center justify-center rounded-lg {{ $tint }}` with a `size-5` icon | `activity-timeline/item` |
| Step circle | `flex size-8 shrink-0 items-center justify-center rounded-full border text-sm font-semibold` + a state from §6 | `setup-step` |
| Small event node | `relative z-10 flex size-5 items-center justify-center justify-self-center rounded-full bg-card ring-1 ring-line-2 {{ $ink }}` | `activity-timeline/event` |
| Empty-state circle | `inline-flex items-center justify-center size-12 rounded-full bg-muted text-muted-foreground` | `card-empty-state` |
| Person | `<x-strux::avatar shape="circle">`; things and systems get a rounded tile, not a circle | `avatar` |

## 8. Chips, counts and badges

| Recipe | Classes | Source |
|---|---|---|
| Badge (status, type, ID) | Use `<x-strux::badge>`: `variant` soft/outline/plain, `tone` for a status (`color` only for a palette colour that isn't one), `size`; a 4px rectangle by default (`rounded="pill"` only for a label that isn't a status). Never hand-roll one | `badge` |
| Status you can click (a state with somewhere to go) | `<x-strux::button size="sm" variant="{tone}-soft">`: the soft badge's tint, edge and text as a button (`success-soft`, `warning-soft`, `danger-soft`, `info-soft`, `neutral-soft`). On its own, never joined to a "…"; not a filled button | `button`, `card.menu` (`statusHref`) |
| Chip (metadata, filter, attribute) | `inline-flex h-7 items-center gap-1.5 rounded-lg border border-base px-2 text-xs font-medium` | `kanban/chip` |
| Count pill | `ms-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full px-1.5 text-xs font-semibold` + `bg-surface text-surface-foreground` (rest) or `bg-primary-100 text-primary-700` (current) | `navs/item` |
| Count beside a heading (compact) | `rounded-full bg-surface px-1.5 text-xs font-semibold text-surface-foreground tabular-nums` | `kanban/column` |
| Status pill | `<x-strux::badge variant="plain" :tone="…" dot>` | `badge` |
| Code chip (an ID or short value to copy) | Use `<x-strux::code-chip :value="…" prefix="id">`: 12px mono, a copy button, 28px like a badge so they line up in a row. Never hand-roll one | `code-chip` |

`badge` maps each tone onto its palette recipes: success → `green`, warning →
`yellow`, danger → `red`, info → `sky`, neutral → `gray`, primary →
`primary`. A Filament enum's `getColor()` can go straight into `:tone`; its
`gray` renders neutral.

## 9. Text roles

| Role | Classes |
|---|---|
| Eyebrow label | `eyebrow text-xs` (in sections: `eyebrow flex items-center gap-1.5 text-xs`) |
| Card title / description | `<x-strux::card.title>` / `<x-strux::card.description>`. Don't restyle them |
| Heading in a tile | `text-sm font-semibold` (truncate with `min-w-0 truncate`) |
| Supporting line | `text-xs text-subtle` or `text-sm text-subtle` |
| Label in a label/value row | `text-sm text-subtle` (the source uses `text-foreground/75`; don't copy the opacity) |
| Value | `text-sm font-medium`, with `font-mono` for IDs and times, and `[overflow-wrap:anywhere]` for long values |
| Big number | `<x-strux::stat>` (mono, tabular figures) |
| Inline link | `<x-strux::text-link>`: `inline text-primary decoration-1 underline-offset-3 hover:text-primary-hover hover:underline hover:decoration-dashed` |
| Small "show more" link | `text-xs font-medium text-primary-700 underline underline-offset-4 hover:no-underline dark:text-primary-200` (`describe-card/item`) |
| Emphasised span | `text-highlight font-semibold` |

## 10. Rows and lists

| Recipe | Classes | Source |
|---|---|---|
| Label/value row (side column) | `<x-strux::describe-sidebar.item>`. Label `shrink-0 text-sm font-normal`; value `flex min-w-0 items-center gap-2 text-sm [overflow-wrap:anywhere]` + `justify-end text-end font-medium` | `describe-sidebar/item` |
| Label-above-value | `<x-strux::describe-card.item>` | `describe-card/item` |
| Bordered list | `<x-strux::list-group>` | `list-group` |
| Static table hover | `[&_tbody_tr:hover]:bg-muted/50` | `tables` |
| Clickable tile hover | `relative transition-colors hover:bg-foreground/[0.03]` with a stretched link `after:absolute after:inset-0 after:rounded-lg` | `card-access-metadata` |
| Linked notice hover | `transition hover:brightness-[0.97] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary dark:hover:brightness-110` | `describe-sidebar/notice` |

## 11. Focus, hover and disabled

| State | Classes |
|---|---|
| Focus on a form control | `focus:outline-none focus:ring-1 focus:ring-control focus:border-control` |
| Focus on any other custom control or link | `focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary` (new code: `outline-control`; both are accent) |
| Focus on a tile with a stretched link | `focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-primary` |
| Focus in component CSS | `outline: 2px solid var(--border-focus)` (buttons, sidebar items, kanban). Never the old `rgba(91, 141, 239, 0.6)` blue |
| Tooltip that opens on keyboard focus | Wrap the element in `<x-strux::tooltip>`, which opens on focus within its trigger and links the bubble with `aria-describedby`. Never build a tooltip by hand |
| Hover tint (rows, ghost items) | `hover:bg-muted-hover` (navs), `hover:bg-dropdown-item-hover` (menus) |
| Hover on accent text | `hover:text-primary-hover` |
| Disabled | `disabled:opacity-50 disabled:pointer-events-none` (and give the reason with a tooltip) |

## 12. Sizes

| Thing | Size |
|---|---|
| Buttons | `<x-strux::button>`: md 38px, sm 32px, lg 44px, fixed whatever the icon; 13px text (14px lg); 6px radius; icon-only 38×38 (32, 44). In tight rows use `size="sm"` (`kanban/card`'s actions row) |
| Inputs | About 42px (`px-3 py-2.5 text-sm`); the table search is 38px |
| Table rows | 32px (Filament), 28px row icon buttons |
| Chips | `h-7` |
| Count pills | `h-5 min-w-5` |
| Icons | `size-4` inline and in rows, `size-5` in buttons, tiles and nav, `size-3`/`3.5` in badges |
| Tiles | `size-12` header tile, `size-9.5` tone tile, `size-8` step circle, `size-5` event node |
| Rail / panel / band | 64px (`w-16`), 260px (`w-65`), 60px minimum (`min-h-15`); the page-header band is padded 16px on every side (`p-4`) |
| Card padding | `py-5 gap-5 px-6`; `size="sm"`: `py-3.5 gap-3.5 px-4` |
| Tile padding | `p-3` (kanban card), `p-3.5` (access card), `p-4` (detail card) |
| Menu item padding | `py-1.5 px-3` |
