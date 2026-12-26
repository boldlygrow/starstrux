---
name: redesign-page
description: Bring an existing page, Livewire view or screen, in Starstrux or a product built on it, up to the 2026-11 design (role tokens, a 14px Libre Franklin body with titles in the same face, 6/8px corners, x-strux::page-header titled by its breadcrumb with the record's IDs as code chips and its state as a badge, x-strux::page-body, list views as tabs, numbered form sections, Title Case, toasts). Use it whenever someone asks to redesign, refresh, modernise, restyle, clean up or "bring up to the new design" a page or view, asks why a page looks old next to the others, or asks to apply the new design language to a screen. Works page by page; pairs with blade-page-composition (how pages are built) and design-review (the check at the end).
---

# Redesign a page to the 2026-11 design

The design system moved to a new look in November 2026: cool grey neutrals
(the `ink` ramp) in both modes, a cool grey dark mode instead of navy, role
tokens, a 14px body (Libre Franklin, titles too, since 2026-12-25), corners capped at 8px, numbered form sections
and a reworked page header, titled by its breadcrumb since 0.2.0. A product's
theme may tint the ink (see [[brand-theme]]). Most of it arrives for free
through the tokens. This skill covers the rest: the page-level patterns a
token can't change, and the older patterns that predate them.

Read these first; this skill doesn't repeat them:

- [[design-language]]: the taste and the rules (DNA, colour, type, shape).
- [[blade-page-composition]]: how a page is built from `<x-strux::*>` and the
  product's own `<x-*>` components, inside the product's layout.
- Starstrux's `docs/internal/light-mode-brief.md` (`vendor/boldlygrow/starstrux/docs/`
  in a product): what was decided and why, if a reason matters.

## The job

Change the page so it matches the patterns below, **using components and
props only**. A redesign is not a restyle with utilities: if the page needs
something the library doesn't do, the library changes ([[component-design]]),
and the page then uses the new prop.

Keep behaviour identical: same routes, same Livewire actions, same data, same
copy unless the copy breaks [[ui-copy]].

## Step 1: See it before you touch it

Render the page in light and dark at its real width (the running app, a dev
route, or the product's local design-system page for components) and note
what looks old. Run the lint on the view:

```bash
python3 <design-review's folder>/scripts/design-lint.py <view> --quiet
```

The folder is `.claude/skills/design-review/` in Starstrux, and
`vendor/boldlygrow/starstrux/.claude/skills/design-review/` in a product.

If you can't render, say so and work from the code; don't claim a visual
result you didn't see.

## Step 2: Walk the page against the patterns

Work top to bottom. Each row is "if you see this, do that".

### Page shell

| You see | Do |
|---|---|
| Content in `<div class="flex flex-col gap-6 p-6">` (or a `<form>` with `p-6`) under the header | `<x-strux::page-body>`, which owns the gutter and `gap-4`. A form goes inside it; a max width (`max-w-4xl`) stays as a layout utility on the form |
| A page not wrapped in the product's layout, or using `<x-strux::layouts.app>` directly | The product's layout component (`<x-layouts.app title="…">`), which fills the rail and section nav |
| `<x-prv::…>` components (ui-blade, which Starstrux forked from) | The Starstrux equivalent, `<x-strux::…>` |
| A flash notice confirming an action that just happened | A toast: `\BoldlyGrow\Starstrux\Toast::success('Settings Saved')` in the controller, before the redirect. Keep the flash for errors that have no field. It touches the controller, so say so in the report |

### Page header

| You see | Do |
|---|---|
| A page under a list (a record's tab, its edit form) titled without its trail, or with a hand-built `breadcrumb` slot | Nothing to pass: the title becomes its breadcrumb ("Groups / dept-eng") through the resolver the product registers with `BoldlyGrow\Starstrux\Breadcrumbs::using()`, so drop the slot. If the trail comes out wrong, fix it in the resolver; pass `crumbs` (`[]` for the title alone) only to override one page |
| An eyebrow naming the sidebar section ("Directory" above "Directory Users") | Remove it. The breadcrumb says where the page sits, and the header shows an eyebrow only on a page with no crumbs. A record type eyebrow ("Okta Group") may stay there |
| `icon="phosphor-…"` or an `avatar` slot on `<x-strux::page-header>` | Drop it. The header no longer shows an icon tile or an avatar (both are still accepted, so nothing breaks) |
| A record's state on the icon tile, or as a badge beside its title (Connected, Failed, Paused) | `status="success\|warning\|danger\|info\|neutral" status-label="Connected"` on `<x-strux::page-header>` (from an enum, `:status="$record->state->getTone()" :status-label="$record->state->getLabel()"`), which shows it as a badge after the IDs, and drop the hand-placed badge. A second state (health beside lifecycle) and non-status badges (a type, a plan) stay in `badges`, after it |
| A record ID, sync time or other mono metadata under the title | IDs go in the `ids` slot, each an `<x-strux::code-chip>` with its column as its `prefix`: `<x-strux::code-chip :value="$record->id" prefix="id" />` first, then a `handle` if it has one. The sync time goes in `meta`, which ends the description's line; other dates go in the page's cards. On a page with tabs the IDs and state sit at the right end of the tabs row; without tabs they fill the bar under the title. Move non-ID context (a domain, an owner) into `description` |
| A page's content not in one `<x-strux::page-body>` after its `<x-strux::page-header>` | Put the header first and everything else in one `page-body` (`flush` for a table), so the header sits on the shell above the inset; give the page tabs or its record's IDs for the bar under the title, and its section's nav panel its tabs (`app-sidebar.tabs`) |
| Header actions as `variant="secondary"`, `size="lg"`, a filled primary, or several buttons | The page's main action as a `secondary-outline` button in `primary`, every other action (Export included, an item per format) in `menu`; the header joins them and sizes them |
| More than two actions | Keep at most two `actions` plus the primary; the rest go in `menu` |
| No `<x-strux::page-header>` at all | Add one: title, one-line description, main action and "…" menu. A Filament-table-only page uses the table's header band instead, unless it's a list with saved views: their tabs need the page header |

### Forms and settings

| You see | Do |
|---|---|
| A card per form section (`<x-strux::form-section title="…">` stacked) | One `<x-strux::card>` with a `<x-strux::card.body>`, holding `<x-strux::form-section variant="divider" number="1" title="…" description="…">` for each section, numbered in order. The footer (Cancel, Save Changes) goes on the last section |
| Hand-built section headings (`<h3 class="text-lg font-semibold">`) inside a form | `<x-strux::divider-hr-labeled variant="section" as="h2">` (or `form-section variant="divider"`) |
| Help text in `text-foreground font-light`, `text-muted-foreground-1`, translucent ink or `text-gray-500` | `<x-strux::field.description>` (it's already `text-subtle`); in new markup `text-subtle` |
| Labels hand-styled bold | `<x-strux::field.label>`; labels are 500 |
| A select, search or input with a grey fill and no edge | The component (`<x-strux::input>`, `<x-strux::select>`, `<x-strux::data-table.search>`): a field has a `border-control` edge and no fill |
| A label beside its control in a long settings list | `<x-strux::settings-row>`, with `label-width` (`1/4`, `1/3` default, `1/2`) set once on the section so the controls line up |

### Tables and lists

| You see | Do |
|---|---|
| A table that filters, sorts or searches built by hand | A Filament table ([[blade-page-composition]] › Filament tables) |
| A static table | `<x-strux::data-table>`; row lines come from the component. A short fixed table can stay `<x-strux::tables>` |
| Zebra stripes, vertical lines | Remove; hairlines only (stripes only for a wide data table that asks for them) |
| Status as coloured text | `<x-strux::data-table.cell-status>`, the product's state badge for an enum, or `<x-strux::badge tone="…">` |
| A list's views as side-nav links or filter chips | `<x-strux::page-header.tab>`s in the list's page header, each with its count as `badge` and its own URL |
| A list's table inside a card or `<x-strux::page-body>` | Straight under the page header and its tabs, edge to edge; only a flash message gets a page body, above it |
| Three export buttons (`ExportActions::make()`) in a table's header band | One Export menu: `ExportActions::menu()` in the table's header band, or the same menu in the page header of a list page that has one |
| A hand-built slide-over to show a table row | `RecordActions::preview()`, the row's click with `->recordAction('preview')`; `RecordActions::view()` for the View link in the row menu |

### Colour, lines and type on the page

| You see | Do |
|---|---|
| Any colour, border or background utility on the page | Find the component or prop that should own it. A page carries layout utilities only |
| `dark:` on the page | Remove; the tokens switch |
| `spacecadet-*`, `slate-*`, `gray-*` used as a grey | The role token for the job: `text-subtle`, `border-base`, `bg-muted` (inside a component) |
| `border-border dark:border-line-2` | `border-base` (inside a component) |
| `text-[15px]`, `text-[13px]` or other pixel sizes | The scale: `text-xs` 12, `text-sm` 13, `text-base` 14 |
| `font-light` | Drop it. Every weight is 400 or above (Libre Franklin loads from 400, so it renders at 400 anyway); secondary text steps back with `text-subtle` alone |
| Type sized for the old scale (`text-base` meant as 16px, `text-sm` as 14px) | Look again: `text-base` is now 14px, the body, and `text-sm` 13px, for tables, forms and controls (`text-lg` is still 18px). A title gets its component (`<x-strux::card.title>`, the page header), not a bigger size |
| `rounded-2xl`, `rounded-3xl`, pill-shaped containers | Nothing rounder than 8px (`rounded-xl` already is 8px) |
| Buttons forced to a height (`[&_.btn]:h-9!`) | `size="sm"` |
| Blue focus outlines, blue or navy hover tints | The component's own states (2px accent focus) |

### Copy

| You see | Do |
|---|---|
| Sentence-case titles, buttons, labels, tabs or column headers ("Invite member", "Deploy a release") | Title Case ("Invite Member", "Deploy a Release"); [[ui-copy]] has the short words that stay lower case |
| A disabled button with no reason | `disabled-tooltip` that says why and what unblocks it |

## Step 3: When the page needs something the library doesn't have

Stop and name it, with the option you'd take:

> "The connector page wants the sync history beside the schedule as a chart.
> There's no chart that shows a run's duration over time. I'd add a `duration`
> series type to `chart` first; the alternative is a plain table for now."

Then build it through [[component-design]] and come back. A Starstrux change
lands in the Starstrux repository, then in the product with `composer update
boldlygrow/starstrux`; a product's own component lands in its
`resources/views/components/`.

## Step 4: Check it

1. Render light and dark again at the same width. Compare with step 1.
2. Run the lint: zero errors on the page.
3. Run axe in both modes: zero violations.
4. Walk [[design-review]]'s checklist and write its report.

## Step 5: Report

Lead with the result, then the list:

```markdown
## Redesign: <page>

Rendered light ✓ dark ✓. axe: 0. Lint: 0 errors.

- Shell: <what changed>
- Header: <what changed>
- Forms: <what changed>
- Tables: <what changed>
- Copy: <what changed>
- Library changes needed: <component + prop>, or none
- Left as is: <anything you chose not to change, and why>
```

Screenshots before and after, in both modes, when you can render them.
