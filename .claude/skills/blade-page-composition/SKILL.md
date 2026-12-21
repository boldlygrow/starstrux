---
name: blade-page-composition
description: Use whenever authoring, editing, OR mocking up a Blade page, Livewire view, or any UI under resources/views/. Trigger on requests like "build a page", "lay out the launchpad", "add a section", "wire up this screen", "sketch a layout", "what should this look like", "mock up X", "draft a design for Y", or any work that arranges or proposes Starstrux <x-strux::*> components or a product's own <x-*> components on a page — including ASCII mockups, design discussions, and screen sketches. Covers the page shell (the product's layout and <x-strux::page-body>), the component-first rule (no raw Tailwind for color/background/typography without approval; propose components by name even in mockups), grid/flex-first layout, the default gap-4 spacing rule outside cards, decomposition into atomic components, the no-foreach-for-literal-arrays rule, Filament tables, and decision points where Claude should stop and ask before reaching for custom utilities. Does NOT cover building new components — that's [[blade-components]].
license: Apache-2.0
metadata:
  author: boldlygrow
  type: authoring
---

# Page Composition with `<x-strux::*>`

You are arranging existing design-system components on a page, not styling raw HTML. Two libraries are the vocabulary:

- **Starstrux** (`boldlygrow/starstrux`), at `vendor/boldlygrow/starstrux/resources/views/components/` in a product: about 135 design-system components, used as `<x-strux::card>`, `<x-strux::button>`, `<x-strux::page-header>`.
- **The product's own components**, at its `resources/views/components/`: the app shell and the parts that know its models, used as `<x-…>` with no namespace (`<x-layouts.app>`). The product lists them in its docs (such as `docs/internal/components.md`); read that list before building anything that shows one of its records.

Tailwind utilities are reserved for **layout containers** (grid/flex) and **spacing** — not for color, typography, borders, or backgrounds.

For the catalog of Starstrux components and their props, see the **Components index** at the bottom of [`blade-components`](../blade-components/SKILL.md) and the grouped catalog with maturity levels in [`component-design`](../component-design/references/catalog.md). For *building* a new component, that's the skill — this one is strictly for *composing* pages from components that already exist. Starstrux's files (`docs/…`, `src/…`) are named from the package root: this repository, or `vendor/boldlygrow/starstrux/` in a product.

Related skills: [[design-language]] (how things should look, and why), [[redesign-page]] (bringing an older page up to the current design), [[component-design]] (when a page needs something the library doesn't have), [[ui-copy]] (every string on the page), [[design-review]] (check the page before merging).

## The page shell

A product wraps `<x-strux::layouts.app>` once in its own layout component (`<x-layouts.app>`, as Starstrux's `docs/installation.mdx` sets it up), which fills the rail and the section nav. Every signed-in page starts with that wrapper and passes a title and its content; pages never use `<x-strux::layouts.app>` directly. Signed-out pages (sign-in, errors) use the product's guest layout.

```blade
<x-layouts.app title="Directory Users">
    <x-strux::page-header title="Directory Users" description="Everyone synced from Okta, with their access.">
        <x-slot:primary>
            <x-strux::button as="a" :href="route('directory.users.create')" variant="secondary-outline" prefix-icon="phosphor-plus" text="Add User" />
        </x-slot:primary>
    </x-strux::page-header>

    <x-strux::page-body>
        <x-strux::card>…</x-strux::card>
    </x-strux::page-body>
</x-layouts.app>
```

A full-page Livewire component follows the same rules as a page.

## Mockups and design discussions also use components

These rules apply during **design conversations and mockups**, not just when writing Blade. When sketching a screen — ASCII layout, prose description, side-by-side option previews, "here's what the launchpad could look like" — describe the design in terms of `<x-strux::*>` and the product's `<x-*>` components, not raw HTML or generic UI nouns. A choice put to the person comes with each option rendered side by side, never as text alone ([[design-review]] has how).

- ❌ "A grey box with a heading and three buttons on the right"
- ✅ "A `<x-strux::card>` with `<x-strux::card.header>` holding the title and a right-aligned `<x-strux::button-group>` of three `<x-strux::button variant="secondary">`s"

- ❌ "A vertical list of items, each with an icon, label, and a chevron"
- ✅ "A `<x-strux::list-group>` of `<x-strux::list-group.item>`s — each item already provides icon + label slots; the chevron may need to be added as a prop or trailing-icon slot (call that out)"

When you propose a design and the right component doesn't exist (or doesn't expose the slot/prop the design needs), name the gap explicitly in the mockup:

> "This row uses `<x-strux::card-radio>` plus a trailing `<x-strux::badge>` — but card-radio doesn't currently expose a trailing-slot. We'd add a `<x-slot:trailing>` slot to the component in Starstrux, then use it here."

This keeps design and implementation aligned: by the time we agree on a mockup, we already know which components compose it and where the library needs to grow. No "the design says X, but the components can't do X" surprises at build time.

If a design absolutely requires custom utilities (e.g. an arbitrary grid template, an unusual aspect ratio), surface that during the mockup phase and get sign-off then, not when typing the Blade.

## The decision rule

Before writing any Tailwind utility on a page, ask: **does this utility describe layout, or appearance?**

| Layout utility — write freely | Appearance utility — STOP and ask |
|---|---|
| `grid`, `flex`, `grid-cols-*`, `col-span-*` | `bg-*`, `text-*` (color), `font-*`, `border-*` |
| `gap-*`, `space-*` (rare) | `rounded-*`, `shadow-*`, `p-*` when it's *card* padding |
| `items-*`, `justify-*`, `place-*` | `hover:bg-*`, focus rings, transitions |
| `w-*`, `h-*`, `max-w-*`, `min-h-*` | Anything `dark:*` (role tokens handle dark mode) |
| `mt-*`, `mb-*` on a section divider | `text-sm`, `text-lg`, `leading-*`, `tracking-*` |

If you find yourself typing an **appearance** utility on a page, that's a signal: a component is missing or being used wrong. Stop and ask, with the option you'd take by default plus the alternative:

> "I was about to add `bg-muted text-default p-4 rounded-xl border` to this `<div>`. That looks like `<x-strux::card>`. Want me to use that, or is there a reason to inline it here?"

Never add custom appearance utilities without confirmation. Never write `dark:` on a page.

## Component-first authoring

Before composing a section, scan the available components. The atomic ones you'll reach for constantly:

- **Containers**: `<x-strux::card>` (+ `.header`, `.title`, `.subtitle`, `.body`, `.footer`, `.link`), `<x-strux::card-empty-state>`, `<x-strux::card-alert>`
- **Form controls**: `<x-strux::input>`, `<x-strux::select>`, `<x-strux::checkbox>`, `<x-strux::radio>`, `<x-strux::switch>`, `<x-strux::textarea>`, `<x-strux::card-radio>`, `<x-strux::card-checkbox>`, `<x-strux::check-button>`
- **Actions**: `<x-strux::button>`, `<x-strux::button-group>`, `<x-strux::dropdown>`
- **Information**: `<x-strux::badge>`, `<x-strux::code-chip>` (an ID to copy), the product's state badge (an enum's state), `<x-strux::avatar>`, `<x-strux::stat>`, `<x-strux::tooltip>`, `<x-strux::popover>`, `<x-strux::card-alert>`, `<x-strux::audit-note>` (`<x-strux::alert>` and `<x-strux::label>` exist only as legacy `.alt` files — never use them)
- **Navigation**: `<x-strux::navs>`, `<x-strux::breadcrumb>`, `<x-strux::tabs>`, `<x-strux::page-header.tab>` (a page's or a list's views), `<x-strux::app-sidebar>` (rail + panel shell, filled by the product's layout), `<x-strux::sidebar>`, `<x-strux::mega-menu>`, `<x-strux::pagination>`
- **Data**: `<x-strux::tables>`, `<x-strux::list-group>`, `<x-strux::lists>`, `<x-strux::timeline>`, `<x-strux::activity-timeline>` (history and feeds), `<x-strux::progress-timeline>` (ordered workflows), `<x-strux::setup-step>` (guided setup pages), `<x-strux::describe-sidebar>` / `<x-strux::describe-card>` (record details), `<x-strux::card-access-metadata>` (an access grant), `<x-strux::kanban>` (status boards with drag and drop)

If a component looks close but not quite right — different layout, missing slot, missing prop — that's a signal to extend the component (add a prop, add a subcomponent) or add a sibling variant, **not** to override with utilities on the page. A Starstrux component changes in the Starstrux repository, never in `vendor/`. Surface the gap:

> "The card-radio is close but doesn't expose a trailing-icon slot. Want me to add one to the component in Starstrux, or work around it on the page?"

## Layout: grid and flex only

Compose every layout with `grid` or `flex` on a wrapper, with a `gap-*` for spacing. Don't reach for margin to space siblings, don't reach for `space-y-*` unless flex/grid won't work, don't hand-position with `mt-4` on every child.

```blade
{{-- GOOD: flex column with gap --}}
<div class="flex flex-col gap-4">
    <x-strux::card>...</x-strux::card>
    <x-strux::card>...</x-strux::card>
</div>

{{-- GOOD: responsive grid --}}
<div class="grid grid-cols-1 gap-4 md:grid-cols-3">
    <x-strux::card>...</x-strux::card>
    <x-strux::card>...</x-strux::card>
    <x-strux::card>...</x-strux::card>
</div>

{{-- BAD: margin to space siblings --}}
<div>
    <x-strux::card class="mb-4">...</x-strux::card>
    <x-strux::card class="mb-4">...</x-strux::card>
</div>
```

## Default gap is `gap-4`

Outside of card borders, the default gap between elements (cards, sections, form rows, button groups inside a footer) is `gap-4`. Deviate only with a reason:

- `gap-2` — tightly related controls (icon + text pair inside a button, label + helper text already handled by component)
- `gap-6` / `gap-8` — major section breaks on a dashboard, page-level rhythm
- Anything else — confirm before using

Inside a card, padding and inter-element spacing are the card's responsibility: the card spaces its sections (`gap-5`, `py-5`) and each section (`<x-strux::card.header>`, `<x-strux::card.body>`, `<x-strux::card.footer>`) owns its side padding (`px-6`). Use `size="sm"` for a tighter card and `flush` on the body for edge-to-edge tables — never padding classes. Don't add `gap` or `space-y` inside `<x-strux::card.body>` to space its children — use the card's subcomponents, or if the body holds a list, give the *list wrapper* a `flex flex-col gap-4`.

## Decomposition

If a section feels complex — many props, deep nesting, lots of conditional classes — break it down. The library has atomic pieces (`<x-strux::badge>`, `<x-strux::avatar>`, `<x-strux::stat>`) that combine into bigger pieces (`<x-strux::list-group.item>`, `<x-strux::timeline.item>`). Reach for the atoms; if you find yourself reinventing a list row, the row probably exists as a subcomponent.

When a page section is reused across two or more pages, promote it to a component (see [[component-design]] for which library it belongs in). Don't copy-paste sections.

- A general design-system part (a usage card, a settings row) goes in **Starstrux**, so every product gets it.
- A part that knows the product's models, enums or routes (a record tile, a state badge) goes in the product's **`resources/views/components/`**, used as `<x-…>`, and into the product's list of its components.

## No `@foreach` for literal inline arrays

Don't write `@foreach` over an inline array literal (nav items, settings tabs, a fixed list of plan tiers). Render the component the literal number of times with explicit props. Reasons: easier to read in a diff, grep finds each route by name, no shared state between iterations, no "where did this label come from?" indirection.

```blade
{{-- BAD --}}
@foreach([
    ['label' => 'Overview', 'href' => route('launchpad.overview'), 'icon' => 'phosphor-house'],
    ['label' => 'Devices',  'href' => route('launchpad.devices'),  'icon' => 'phosphor-devices'],
    ['label' => 'Policies', 'href' => route('launchpad.policies'), 'icon' => 'phosphor-shield'],
] as $item)
    <x-strux::navs.item :href="$item['href']" :icon="$item['icon']">{{ $item['label'] }}</x-strux::navs.item>
@endforeach

{{-- GOOD --}}
<x-strux::navs.item :href="route('launchpad.overview')" icon="phosphor-house">Overview</x-strux::navs.item>
<x-strux::navs.item :href="route('launchpad.devices')"  icon="phosphor-devices">Devices</x-strux::navs.item>
<x-strux::navs.item :href="route('launchpad.policies')" icon="phosphor-shield">Policies</x-strux::navs.item>
```

`@foreach` is appropriate for **data** — collections from the database, paginated results, dynamic filter chips — not for static, hand-authored lists.

## Other authoring rules

- **No `style="..."` attributes.** Ever. If you need a value Tailwind doesn't have, ask.
- **No inline SVG on a page.** Icons go through `<x-icon name="phosphor-..." />` (blade-icons). Components like `<x-strux::button>` accept an `icon` prop that takes the icon name directly.
- **No logic in the view beyond presentation.** Push branching to the controller or Livewire component, an enum method (`getLabel()`, `getTone()`), a view-model, or a computed property. The view should read top-to-bottom as layout.
- **Alpine under the strict CSP.** Starstrux apps run Livewire's CSP-safe Alpine build, which can't evaluate arrow functions, template literals or bracket access in markup. When an expression needs more than a property, a call or a toggle, register an `Alpine.data()` component in the app's `resources/js/app.js` (on `alpine:init`) and call it from the view.
- **Start each app page with `<x-strux::page-header>`, then put everything else in one `<x-strux::page-body>`** (`flush` for a table edge to edge). From `md` up the header sits on the shell, its lines level with the nav panel's, and the page-body fills the rest under it; it draws no surface, so its cards sit on the shell, each with its own edge. A Livewire page puts both in its root, so the header's `wire:` actions and updates stay in the component; never pass a Livewire page's header through the layout's `header` slot, which renders outside the component. The title in Title Case, a one-line description, its main action (an outline button in `primary`) and a "{Title} Actions" `…` menu with every other action, plus the record's identity and its tabs on a record page. A page that is only a Filament table uses the table's own header band instead (`->heading()`, `->description()`, `HeaderActions`), so there's one band, not two, and calls `->pageTitle()` (the same as `->rootHeadingLevel(1)`) so that heading is the page's `<h1>`. A list with saved views is the exception: its `<x-strux::page-header>` holds the views as tabs, and the table runs straight under it, keeping its default `<h2>`.
  - **The title is the page's breadcrumb** ("Okta / Groups / dept-eng"), in `text-h1` (16px) at 600, the parents as text links. The app registers how to work it out (`BoldlyGrow\Starstrux\Breadcrumbs::using(…)` in a service provider, usually from the route): a record page, its tabs and its forms get their list as the parent ("Groups / dept-eng"), and a list page or a home none. When a trail comes out wrong, fix it in the resolver; pass `crumbs` (the parents, outermost first, or `[]` for the title alone) only to override it on one page. No icon tile, no avatar, no section eyebrow: the header no longer shows `icon` or the `avatar` slot, and an `eyebrow` shows only on a page with no crumbs.
  - **The record's IDs go in the `ids` slot**, each as a code chip named by its column, so it can be copied: `<x-strux::code-chip :value="$record->id" prefix="id" />` first, then its `handle` if it has one (`<x-strux::code-chip :value="$record->handle" prefix="handle" label="Handle" />`). Keep it to those two; a vendor's or provider's ID (an Okta group, a Google Cloud project, a Stripe customer) belongs in the page's cards, with its console linked from an action or the `…` menu. **The sync time** goes in `meta`, which ends the description's line; other dates belong in the page's cards. On a page with tabs the IDs and state sit at the right end of the tabs row; without tabs they fill the bar under the title. Anything else (a domain, an owner) belongs in the description.
  - **Almost every page has the bar under the title**: a record its IDs (and tabs if it has views); a list its views, at least one "All" tab with the list's count (`:badge`), more as filters earn them; a wizard form its sections as anchor tabs. Only a simple form has no bar, and a list with nothing to split may have none by exception, its reason noted on the page's brief. Pass nothing and the header draws no bar.
  - **Each section's nav panel has a strip of tabs under its header**: `<x-strux::app-sidebar.tabs>` with Navigate (its nav, the default), Actions, Search (`app-sidebar.search-panel`), Docs, CLI and AI, each `app-sidebar.tab-panel` in the panel's item style (`app-sidebar.item`, `as="button"` for an action). Never dropdown menus or a search field in the row; `app-sidebar.quick-actions` and `app-sidebar.search` are older. A page's bookmark: `page-header.bookmark` in the page header's `trailing` slot.
  - **A record's state is a badge after the IDs**: `status="success" status-label="Connected"`, or from an enum, `:status="$record->state->getTone()" :status-label="$record->state->getLabel()"` (tones: success, warning, danger, info, neutral). A second state (health beside lifecycle) can stay a badge in `badges`, which follow it.
  - **The main action is `variant="secondary-outline"`** in `primary`, and every other action is a `menu` item: the header joins the two in one group, every button 38px. Filled buttons only submit a form or confirm a dialog, so none sits in a header.
- **A form page is a wizard form or a simple form.** A **wizard form** (several sections, such as New Workspace: Hosting, Customer, Silo, Billing) is one `<x-strux::card>` with a `<x-strux::card.body>`, each group a `<x-strux::form-section variant="divider" number="1" id="hosting" title="Hosting" description="…">`, and the page header's `tabs` slot holds an anchor tab per section (`<x-strux::page-header.tab href="#hosting">Hosting</x-strux::page-header.tab>`, `tabs-label="Sections"`, none `active`). A **simple form** (one section) has no tabs and no bar. Its Cancel and Save go in the page header, not on the last section: `<x-strux::page-header form="workspace-form" submit-text="Save Changes" :cancel-href="…">` and `<form id="workspace-form">`, which Save submits from the header. A card per section is the older pattern.
- **Put everything under the header in `<x-strux::page-body>`.** It owns the page gutter (16px) and the `gap-4` between sections, so pages never add `p-6` or their own outer stack, and every page starts at the top, 16px under the header, however short. A list page puts its table in `<x-strux::page-body flush>`, one white surface edge to edge, under the page header and its tabs, with a flash message above the table in the same body while there is one. A page that is only a Filament table (its table's header band is the page's header) can skip page-body: `<main>` is then the inset. Older pages still wrap their content in `<div class="flex flex-col gap-6 p-6">`; replace it with `<x-strux::page-body>` when you touch the page.
- **A light page is `<x-strux::page-body narrow>`.** Use it when the page holds only a little: a confirmation, one card of settings, a simple form of a few fields, an empty section with one action. The content becomes a 42rem column in the middle of the width, starting at the top, and a layout grid straight inside it is one column, so a single larger card fills the view. Don't use it for a list, a record with several cards, or anything that grows with data; those keep the full width. The product decides which of its pages are light; note it on the page's brief.
- **Headings follow the outline, never skip a level.** One `<h1>` per page: the page header's title, or on a table-only page the table's heading (`->pageTitle()`). Cards straight under it are `<h2>`, which is `<x-strux::card.title>`'s default, so most pages pass nothing. A card nested under another heading (a section, a panel, a modal's title) takes the next level: `as="h3"` on the title, or `<x-strux::page-body level="3">` once for a whole body of them. The level never changes the look, so pick it for the outline only (WCAG 1.3.1; axe `heading-order` and `page-has-heading-one`).
- **One semantic landmark per page.** The layout owns `<main>`, `<nav>`, `<header>`, `<footer>`. Pages contribute `<section>` / `<article>` when they help screen readers, never to apply styles. If a page needs to declare `<main>`, the layout is probably wrong.
- **Don't wrap a component just to add a class.** Every `<x-strux::*>` merges `$attributes` on its root — pass `class` (or `wire:*`, `x-data`, etc.) directly to the component. A `<div class="mb-4"><x-strux::button>...</x-strux::button></div>` is wrong: the parent's `gap-*` should be spacing it.
- **Accent spans are `text-highlight`.** The sky accent (sky-800 light, sky-350 dark) for a selective span — a count, a status word, an emphasised phrase. Never whole paragraphs, and never for links (links are `text-primary`, the accent).
- **Uppercase labels are `eyebrow text-xs`.** Stat labels, column headers, "label: value" captions, group titles: one utility (the subtle grey, semibold, wider tracking (0.05em)) instead of `uppercase tracking-* font-* text-*`. It's the one typography utility pages may use directly; prefer a component's own label prop when it has one.
- **`route()` for URLs, named routes only.** No hardcoded paths in `href`. If a route isn't named yet, name it before linking to it.
- **Truthy `@if($x)`** — not `@if($x !== null)` or `@if(! empty($x))`.

## Filament tables

A table that filters, sorts, searches, toggles columns or has bulk actions is a Filament table; Starstrux skins all of it (see Starstrux's `docs/integrations/filament.mdx`). On the page:

- **Place the table component directly in the page body** — no padding wrapper, and no `<x-strux::card>` around it just for an edge. In a `flush` body (a list) the skin is square and edge to edge, against the nav panel and the scrollbar. In a body with a gutter (a settings page, a record tab, a list with metric cards above it) the table is a card of its own, with the card's edge, corners and surface, its toolbar inside; metric cards and a filter card go above it as separate cards. A table inside a card that holds more than the table is square within it.
- **A list's views are tabs with counts** in its `<x-strux::page-header>` (`<x-strux::page-header.tab>` with `badge`), each its own URL, with the table straight under them ([[design-language]] › Opinions).
- **Never restyle Filament from the app** (no `->extraAttributes(['class' => …])` for looks, no app CSS for `.fi-*`). Gaps go into Starstrux: its `components/filament.css` or a `STRUX:` change in its overridden view.
- **Row actions use `->recordActions(RecordActions::menu([$view, $edit, …]), position: BeforeColumns)`** — one "…" menu (a bordered secondary button, 28px in the 32px row), View first, every item with a Phosphor icon. Destructive items get `->color('danger')`. `RecordActions::view()` builds the View {Record} link.
- **A row previews in a drawer** with `RecordActions::preview()` (the record's details, with View {Record} and Copy Link beside its close button), made the row's click with `->recordAction('preview')`, not a slide-over of the table's own.
- **Header actions** use `HeaderActions::style($action, 'primary'|'tertiary'|…)` and `HeaderActions::link($label, $url, icon:, iconOnly:)` — never raw `->color()` / `->outlined()` guesses. `style()` takes primary, secondary, tertiary, their `-outline`s, success, warning and danger (the semantic outlines and ghost aren't there yet). Buttons in the header band are a fixed 32px, and `link()` and the exports default to `secondary`.
- **Toolbar order / selected row**: `->extraAttributes(['class' => 'strux-toolbar-actions-end'], merge: true)` (without `merge: true` it wipes the column-search setting) and `->recordClasses(fn ($r) => … ? 'strux-row-selected' : null)`.
- **Table pages get exports**: `->headerActions([...ExportActions::menu()])` (one Export menu of CSV, JSON and YAML of the rows and columns on screen; `make()` is the older three buttons). Listen for `TableExported` to audit them. A list page with its own `<x-strux::page-header>` puts the one Export menu there instead (the product's own component for it is in its docs), and its table drops its header actions on that page.
- **Column search is on by default**; `->columnSearches(false)` for simple tables.
- **Toasts** work on every page and look the same everywhere: `\BoldlyGrow\Starstrux\Toast::success('Settings Saved')` before a redirect, `$this->dispatch(Toast::EVENT, ...Toast::payload('success', 'Sync Started'))` on the page, or `Notification::make()->…->send()` inside Filament. Modals are action modals, already skinned. Older pages confirm with a flash success notice instead; new work confirms with a toast and keeps the flash for errors that have no field.

## When to stop and ask

Pause and surface the question (rather than guessing) when:

1. A utility from the "appearance" column above is the only way to express what you want.
2. A component is close but missing a prop or slot.
3. The user's mockup implies a layout that doesn't map cleanly to grid/flex.
4. A spacing value other than `gap-4` (or the documented alternatives) seems necessary.
5. The same section appears on multiple pages and you're tempted to copy-paste — ask whether to extract a new component, and whether it belongs in Starstrux or the product.

Frame the question with the option you'd take by default plus the alternative, e.g.:

> "The header row wants a 1-col-then-3-col layout. I'd use `grid grid-cols-1 md:grid-cols-[2fr_1fr_1fr]` — that's an arbitrary value; the alternative is forcing it into thirds (`md:grid-cols-3` with `col-span-2`). Which?"

## Pre-merge checklist for a page

- [ ] The page starts with the product's layout (or its guest layout when signed out), never `<x-strux::layouts.app>`.
- [ ] No raw color, font, border, background, or shadow utilities on the page (role tokens via components only).
- [ ] No `dark:` variants on the page (components handle dark mode).
- [ ] No inline `style=""`.
- [ ] No inline SVG — every icon is `<x-icon>` or an `icon` prop on a component.
- [ ] No Alpine expression with an arrow function, a template literal or bracket access; anything bigger is an `Alpine.data()` component in the app's `resources/js/app.js`.
- [ ] No `@foreach` over hand-written literal arrays.
- [ ] Every container is `grid` or `flex` with explicit `gap-*`.
- [ ] Default gap is `gap-4` unless documented otherwise.
- [ ] Margin is not used to space siblings.
- [ ] Every URL is a named `route()` call.
- [ ] Card padding comes from the card and its `.header` / `.body` / `.footer` (plus the `size` and `flush` props), not page-level utilities.
- [ ] Form layouts use `<x-strux::field.group>` / `<x-strux::field>`; strux inputs inside them get no `label` prop.
- [ ] One `<h1>`, and no skipped heading levels: cards under the header are `h2` (the default); cards under another heading say `as="h3"` or sit in `<x-strux::page-body level="3">`.
- [ ] The page header's title is its breadcrumb (from the app's `Breadcrumbs` resolver, or `crumbs` to override it); no `icon`, avatar or section eyebrow; a record's IDs are code chips in `ids`, then its state badge (`status` + `statusLabel`, from an enum's `getTone()` and `getLabel()`); sync times and dates in the cards or `meta`; header actions are `secondary-outline`.
- [ ] Everything under the header sits in `<x-strux::page-body>` (a table-only list excepted: its views are page-header tabs with counts, one Export menu, and the table edge to edge under them).
- [ ] A long form is one card with `form-section variant="divider"` sections, numbered in order.
- [ ] An enum's state is the product's state badge or a page-header `status`, never a hand-mapped `<x-strux::badge>`.
- [ ] No `<div>` wrappers around components just to apply classes.
- [ ] Pages contribute `<section>` / `<article>` only; `<main>` / `<nav>` belong to the layout.
- [ ] Every string follows [[ui-copy]] (Title Case for titles, buttons, labels and tabs; verb + object buttons; errors say the fix; empty states say why).
- [ ] The design lint reports no errors: `python3 <design-review's folder>/scripts/design-lint.py <page>`, the folder being `.claude/skills/design-review/` in Starstrux and `vendor/boldlygrow/starstrux/.claude/skills/design-review/` in a product.
