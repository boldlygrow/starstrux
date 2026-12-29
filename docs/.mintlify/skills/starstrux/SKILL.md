---
name: starstrux
description: Build Laravel pages and components with Starstrux, the Blade component library (<x-strux::*>). Use it when an app depends on boldlygrow/starstrux and you build or change a view, a page, a form, a card or a component, choose a colour, size or spacing, or write user-facing text.
license: Apache-2.0
---

# Building with Starstrux

Starstrux is a Laravel Blade component library. Components are anonymous
Blade components used as `<x-strux::name>` (sub-components with a dot:
`<x-strux::card.header>`), with props as kebab-case attributes.

## Before you write a view

1. Read the docblock of every component you use. It's at the top of
   `vendor/boldlygrow/starstrux/resources/views/components/<name>/index.blade.php`
   (sub-components in sibling files) and lists its props, slots, notes and
   examples. Don't guess prop names: `<x-strux::empty-state>` takes
   `heading`, not `title`.
2. Read the skills that ship with the package, in
   `vendor/boldlygrow/starstrux/.claude/skills/`: `design-language` for any
   visual decision, `blade-page-composition` for a page, `ui-copy` for any
   string, `component-design` before building a component.

## Rules

- Compose pages from components. Pages carry layout utilities only (`grid`,
  `flex`, `gap-4`); appearance comes from components and their props.
- Colours come from role tokens: `bg-base`, `bg-subtle`, `bg-muted`,
  `text-default`, `text-subtle`, `border-base`, `border-subtle`,
  `border-control`. Never raw palette classes (`text-gray-500`), hex values,
  translucent text or `dark:` on a page. `text-base` is a font size (14px).
- A page is `<x-strux::page-header>` first, then one `<x-strux::page-body>`
  (`flush` for a table edge to edge).
- The page header's title is the page's breadcrumb (`crumbs`). Its main
  action is one `secondary-outline` button in `primary`; every other action
  is a `dropdown.item` in `menu`. A record shows its IDs as
  `<x-strux::code-chip>`s in `ids` and its state as `status` and
  `status-label`. A list's views are `page-header.tab`s with counts,
  starting with "All".
- Filled buttons only submit a form or confirm a dialog or an inline
  confirmation (its container marked `data-strux-confirm`). Two buttons side by
  side are the same size; related ones join in `<x-strux::button-group>`, one
  style per group.
- A form's Cancel and Save go in the page header (`form`, `submit-text`,
  `cancel-href`), never at the form's end. Several sections: one card of
  numbered `form-section variant="divider"`s with ids, and anchor tabs in the
  header. One section: no tabs. Side-by-side fields go in
  `<x-strux::form-grid>`, wide ones in `<x-strux::form-grid.span>`.
- Every card has a `<x-strux::card.menu>`. A card's description is one short
  line; its state goes in `card.menu`'s `status`, never in the title.
- Icons are Phosphor (`phosphor-house`), decorative ones `aria-hidden="true"`.
- Copy: Title Case for titles, buttons, tabs, labels and badges; sentence case
  for anything read as a sentence; dates `YYYY-MM-DD`, times UTC; errors say
  the fix; empty states say why and what next.
- JavaScript runs under a strict CSP and Alpine's CSP build: no logic in
  attributes, no `onclick=`; register `Alpine.data()` components on
  `alpine:init` in a nonced script.

## Before you finish

Run the design lint on the views you changed and fix every error:

```bash
python3 vendor/boldlygrow/starstrux/.claude/skills/design-review/scripts/design-lint.py resources/views --quiet
```

Then render the page in light and dark mode, if you can, and run axe on both.
