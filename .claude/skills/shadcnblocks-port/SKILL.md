---
name: shadcnblocks-port
description: Use when converting a shadcnblocks (or shadcn/ui) block, page or layout into Blade built from Starstrux (x-strux) components, in Starstrux or a product built on it — "port this shadcnblocks block", "use the layout from settings3", "copy the card design from shadcnblocks", or when the user pastes React/TSX from shadcnblocks. Covers where the result lands (wrapper vs page), the shadcn → x-strux component map, JSX → Blade conversion, token names that collide, Lucide → Phosphor icons, class overrides on components, the known proportion deltas, and the screenshot check. Goal is layout and proportions, no JavaScript.
license: Apache-2.0
metadata:
  author: boldlygrow
  type: authoring
---

# Porting shadcnblocks → `<x-strux::*>`

shadcnblocks is the **layout and proportion reference**. We copy its structure, spacing, grids and type scale. We do not copy its JavaScript, its React state, or its form controls — Starstrux's own controls (`<x-strux::input>`, `<x-strux::select>`, …) replace those.

Read [[blade-page-composition]] and [[blade-components]] first; this skill only adds the porting-specific rules. Starstrux's files (`resources/css/…`) are named from the package root: this repository, or `vendor/boldlygrow/starstrux/` in a product. When a block's *look* disagrees with [[design-language]] — grey secondary text, a blue accent, `rounded-2xl` cards, drop shadows, zebra rows — the design language wins: keep the block's proportions and structure, take colour, weight and depth from our recipes ([[component-design]]).

## Licence first

Starstrux is Apache 2.0 licensed, so a block may become a Starstrux wrapper only if its licence allows redistribution in an open-source component library. shadcn/ui itself is MIT. Paid shadcnblocks blocks (the registry behind `SHADCNBLOCKS_API_KEY`) are licensed for your own projects, not for redistribution: port one only into an app licensed for it (its own pages or its own `resources/views/components/`), never into Starstrux. When unsure, read the block's licence before porting.

## 1. Get the exact source

Port from the block's code as installed in a **throwaway React reference project**, never from a screenshot or memory. The reference project lives outside the app repo (installing into the app would add React to its package.json).

- Its `components.json` uses the `new-york` (Vega) style and the `@shadcnblocks` registry (Bearer `SHADCNBLOCKS_API_KEY`). The app needs no `components.json` of its own; the reference project carries it.
- `npx shadcn@latest add @shadcnblocks/<name>` installs the block **and** the base components it imports. Read both: much of a block's proportion lives in `components/ui/card.tsx`, `field.tsx`, etc., not in the block file.
- Load Libre Franklin in the reference project, or the comparison in step 7 is meaningless.

## 2. Decide where it lands

| What the block is | Lands as |
|---|---|
| A reusable surface (stat card, settings section, empty state, pricing tier) | A new or extended `<x-strux::*>` wrapper in Starstrux, if its licence allows (see Licence first) |
| A reusable part that knows the product's models, or a block whose licence keeps it out of Starstrux | A component of the product's own in its `resources/views/components/`, used as `<x-…>` ([[component-design]] decides) |
| A one-off page arrangement | A page (the product's layout, then `<x-strux::page-header>` and `<x-strux::page-body>`) composed only of existing components plus layout utilities |

Appearance utilities copied from a block (`bg-*`, `text-*` colours, `rounded-*`, `shadow-*`, card padding) belong **inside a wrapper**. Never paste them onto a page — [[blade-page-composition]] forbids that, and it is how six different card recipes ended up in the library.

## 3. Component map

| shadcn | Starstrux |
|---|---|
| `Card`, `CardHeader`, `CardTitle`, `CardDescription`, `CardAction`, `CardContent`, `CardFooter` | `<x-strux::card>`, `.header`, `.title`, `.description`, `.action`, `.body`, `.footer` — `.header icon="phosphor-…-duotone"` adds the 48px accent (primary) tile. Titles are 20px / 600 in Libre Franklin and descriptions 13px / 400 in `text-subtle` by default (Starstrux's `components/card.css`); don't copy a block's title/description size classes unless the design calls for a different size |
| `FieldSet`, `FieldLegend`, `FieldGroup`, `Field`, `FieldContent`, `FieldLabel`, `FieldTitle`, `FieldDescription`, `FieldError`, `FieldSeparator` | `<x-strux::field.set>`, `.legend`, `.group`, `<x-strux::field>`, `.content`, `.label`, `.title`, `.description`, `.error`, `.separator` |
| `Input` | `<x-strux::input>` **without** `label` (that enables the floating label). Label goes in `<x-strux::field.label for="input-{name}">` |
| `Textarea` | `<x-strux::textarea>` without `label` |
| `Select` | `<x-strux::select>` without `label`; pass an explicit `id` (its default id is random) |
| `Checkbox` | `<x-strux::checkbox>` (bare when no label/description/slot is passed) |
| `Switch` | `<x-strux::switch>` — always renders its own `<label>` wrapper, so put it beside `<x-strux::field.content>`, never inside a `<x-strux::field.label>` |
| `RadioGroup` + `RadioGroupItem` | `<x-strux::radio>` (no bare mode yet — see gaps) |
| `Button` default / outline / secondary / ghost / destructive / link | `<x-strux::button>` primary / `secondary-outline` (or `primary-outline` when the outline should carry the brand) / secondary / ghost / danger; links → `<x-strux::text-link>` |
| `Badge` | `<x-strux::badge>` (soft / outline / plain) |
| `Avatar` | `<x-strux::avatar>` |
| `Separator` | `<x-strux::field.separator>` inside forms; `<x-strux::divider-hr-labeled>` elsewhere |
| `Table` | `<x-strux::tables>` for static tables; Filament table for filter/sort/search |
| `Tabs` | `<x-strux::navs variant="bar-underline">` when each tab is a URL (no JS); `<x-strux::tabs>` for in-page panels (Preline JS) |
| `DropdownMenu`, `Dialog`, `Tooltip` | `<x-strux::dropdown>`, `<x-strux::modal>`, `<x-strux::tooltip>` |

No match → stop and ask whether to add a wrapper. Don't inline it.

## 4. JSX → Blade

- `className` → `class`. `cn(a, cond && b)` → `$attributes->class([a, b => $cond])` inside a wrapper.
- `{cond && <X/>}` → `@if`. `.map()` over **data** → `@foreach`; over a literal array in the block (nav items, feature lists) → write each item out (no `@foreach` over literals).
- Prop defaults in the block (`heading = "Pricing"`) are demo copy. Replace with real props/slots or real content.
- Delete `"use client"`, `useState`, `useEffect` and event handlers. Interactivity becomes: a link (navigation), native `<details>`/`<summary>`, CSS (`:has(:checked)`, `peer-*`), or an existing strux component that already has its behaviour. Anything beyond that — stop and ask. If the answer is Alpine, the strict CSP applies: no arrow functions, template literals or bracket access in markup; register an `Alpine.data()` component (in a product, in `resources/js/app.js`).
- Keep `data-slot` attributes on anything that is a card/field part. Layout depends on them (the card header puts the action at the right of the title's line only when it sees `data-slot="card-action"`).

## 5. Tokens

The bridge in Starstrux's `resources/css/theme-shadcn-bridge.css` maps shadcn names we didn't have (`card-foreground`, `popover-foreground`, `accent`, `input`, `ring`, `sidebar-foreground/accent/border/ring`). Everything else shadcn uses already exists. Two names exist with a **different meaning** — rewrite them:

| In the block | Write |
|---|---|
| `bg-secondary` (subtle chip/tab fill) | `bg-muted` |
| `text-secondary-foreground` | `text-foreground` |
| `bg-sidebar-primary` (active item fill) | `bg-primary` |
| `text-sidebar-primary-foreground` | `text-primary-foreground` |

Never introduce raw palette colours (`bg-zinc-100`, `text-gray-500`); if a block uses one, map it to the nearest token and say which.

## 6. Icons

Lucide → Phosphor through `<x-icon name="phosphor-…" />`, keeping the block's `size-*` class and adding `aria-hidden="true"` when decorative. Common pairs:

| Lucide | Phosphor | Lucide | Phosphor |
|---|---|---|---|
| `Check`, `CircleCheck` | `check`, `check-circle` | `ChevronRight`, `ChevronDown` | `caret-right`, `caret-down` |
| `ArrowRight`, `ArrowUpRight` | `arrow-right`, `arrow-up-right` | `X` | `x` |
| `Plus`, `Minus` | `plus`, `minus` | `Search` | `magnifying-glass` |
| `Settings` | `gear` | `User`, `Users` | `user`, `users` |
| `Shield`, `ShieldCheck` | `shield`, `shield-check` | `Key` | `key` |
| `Mail` | `envelope` | `Bell` | `bell` |
| `MoreHorizontal`, `MoreVertical` (a menu) | `dots-three-vertical` | `Trash2` | `trash` |
| `Info`, `AlertTriangle` | `info`, `warning` | `ExternalLink` | `arrow-square-out` |

## 7. Classes on components

Wrapper classes and caller classes are **appended, not merged** (no tailwind-merge). `<x-strux::card class="py-4">` produces both `py-5` and `py-4`, and CSS order picks the winner. So translate overrides instead of passing them:

| Block | Write |
|---|---|
| `<Card className="gap-4 py-4">` | `<x-strux::card size="sm">` |
| `<CardContent className="p-0">` / `px-0` | `<x-strux::card.body flush>` |
| `<CardHeader className="border-b">` | `<x-strux::card.header divider>` |
| `<CardFooter className="border-t">` | `<x-strux::card.footer divider>` |
| `<CardTitle className="text-2xl">` | fine — the title's defaults sit in the components layer, so utilities win |
| Any uppercase label (`text-xs font-medium uppercase tracking-wide text-muted-foreground`, table `<th>`s, eyebrows) | `eyebrow text-xs` — the subtle grey, semibold, wider tracking (0.05em) |
| Layout-only classes (`col-span-2`, `h-full`, `max-w-sm`, `justify-end gap-2`) | pass through |
| Anything else that conflicts with a wrapper's own classes | stop and ask (prop, or add tailwind-merge) |

## 8. Never change proportion classes

Copy `gap-*`, `p*-*`, `m*-*`, `grid-cols-*`, `max-w-*`, `size-*`, `text-*` sizes and `leading-*` exactly. If something looks off, it is one of the known deltas below — don't compensate in the port:

- `text-sm` is 13px and `text-base` 14px here (shadcn: 14px and 16px); `text-xs` is 12px, the same as shadcn.
- The sans is Libre Franklin; if the reference project uses another font, text widths differ unless it loads Libre Franklin too.
- `<x-strux::input>` is 42px tall (54px with floating label); shadcn's is 36px. Buttons are 38px (shadcn: 36px).
- The radius scale is capped: `rounded-lg` is 6px and `rounded-xl` and up are 8px (shadcn: 10px / 14px). Don't add classes to round things further.
- shadcn's `text-muted-foreground` is grey here too (`text-subtle`, 8.3:1), so ported secondary text can keep it.
- Page shell: shadcnblocks admin pages assume `flex flex-col gap-4 md:gap-6 py-4 md:py-6` with `px-4 lg:px-6` children. Here that's `<x-strux::page-header>` plus `<x-strux::page-body>` (24px gutter, `gap-4`) inside the product's layout; don't copy the block's page padding. A max width, when a form needs one, is a layout utility on the page.
- Vertical rhythm runs one step tighter than shadcn, inside the wrappers: card `py-5 gap-5` (sm `py-3.5 gap-3.5`) vs `py-6 gap-6` (sm `py-4 gap-4`); card body `leading-normal` vs `leading-relaxed`; field label-to-control `gap-2` vs `gap-3`; field group `gap-6` vs `gap-7`; field set `gap-5` vs `gap-6`; card header sits 24px above the next section (card gap + 4px). The wrappers already do this — still copy the block's classes exactly.
- Table cells in library tables are `py-2` (rich, top-aligned rows `py-3`/`py-4`); shadcn's `TableCell` is `p-2`, so a ported table's cell classes can be copied as-is.

## 9. Check by looking

Screenshot the reference block and the Blade port at 375, 768 and 1280px wide (Playwright, both in dark mode) and compare side by side. Report any difference that isn't one of the deltas in step 8.

## Known gaps in the library

- `<x-strux::radio>` has no bare mode, so radio choice cards (`<x-strux::field.label>` wrapping a field) can't use it without nesting labels. Add a bare mode like `<x-strux::checkbox>` has.
- Card recipes not yet on the new card: `wizard.card`, `settings-block`, `card.alt`.
