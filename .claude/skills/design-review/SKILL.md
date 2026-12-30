---
name: design-review
description: Review a page, component, PR or screenshot, in Starstrux or a product built on it, the way the Starstrux design lead would. Runs the design lint, renders both modes, runs axe, works through a checklist (tokens, type, spacing, shape, states, content, accessibility, consistency with sibling components), and writes findings ranked Blocker / Should fix / Nit, each with the exact fix. Use this whenever someone asks to review, critique, QA or sanity-check UI, asks "does this look right / on brand / consistent", before merging any change under resources/views or resources/css, and as the last step after building or changing a component.
---

# Design review

Review like someone who has to live with this product for years. The question
isn't "is it pretty" but:

- Does it look like it was always part of the product?
- Will an admin read it correctly at a glance, in both modes?
- Did it add a decision the system didn't need?

Taste comes from [[design-language]], recipes and the reuse ladder from
[[component-design]], and copy rules from [[ui-copy]]. Starstrux's files
(`docs/…`, `resources/css/…`) are named from the package root: this
repository, or `vendor/boldlygrow/starstrux/` in a product.

## The protocol

Do all five steps. Skipping the render is how dark-mode bugs ship.

### 1. Lint

```bash
python3 <this skill's folder>/scripts/design-lint.py <paths> --quiet
```

The folder is `.claude/skills/design-review/` in Starstrux, and
`vendor/boldlygrow/starstrux/.claude/skills/design-review/` in a product. Run
it from the repository root. A product with decorative colour ramps in its
theme names their prefix: `--decorative grow` for `grow-emerald-500`.

It flags:

- raw palette colours, white or black, and hex colours;
- `dark:` on pages;
- inline styles and inline SVG;
- translucent text, and weights under 400 (`font-light`, which Starstrux
  0.2.0 retired);
- hand-rolled eyebrows;
- arbitrary sizes, off-scale radii and gradients;
- legacy `.alt` components (a product's own too), ui-blade leftovers
  (`<x-prv::…>`) and retired button variants;
- foreign icon sets;
- an `icon` on `<x-strux::page-header>`, which shows no icon tile since
  0.2.0;
- a filled button that submits nothing (`filled-button`): not
  `type="submit"`, not in a `<form>`, a modal or an inline confirmation
  (an element marked `data-strux-confirm`, below);
- a form's submit at the form's end (`form-buttons-at-end`): a form with a
  field whose submit is inside it, not in the page header
  (`page-header form="…"`) or a `<x-strux::modal.footer>`. A GET filter
  form, a form with no field, and a standalone page's card (marked
  `data-strux-standalone`: sign-in, a second factor) pass;
- a badge inside a card title (`card-title-badge`), and a card
  description of two sentences (`card-description`);
- margins on components, `@foreach` over literal arrays, and hard-coded
  paths;
- a page padding its own content (`p-6`) instead of using
  `<x-strux::page-body>`;
- Alpine expressions the strict CSP can't run (arrow functions, template
  literals, bracket access);
- with `--decorative`, a product's decorative ramps outside a component or
  as text.

Files under `resources/views/components/` (a product's own, or Starstrux's)
get library rules: status palettes and `dark:` are allowed inside
components. Everything else is a page. Treat lint errors as Blockers on
pages. On components, judge each warning against the recipe book.

The lint doesn't catch everything. A correct-looking class can still be the
wrong token for the job. Keep reading.

### 2. Render both modes

Look at the real thing, light and dark, at the width it lives at (a full page,
a 26rem drawer, a 20rem side column). Use whatever renders it: the running
app (`composer dev`), a dev route, the product's local design-system page, or
the design-system sheet. For a component, put it next to its closest sibling
and compare.

For a change to a shared component or the shell, or a Starstrux upgrade in a
product, look at every page, not one: the optometrist's whole-app render,
before and after, and the surface scan below over the same page list.

### 3. Run axe

WCAG 2.1 A and AA rules (not only colour contrast), in both modes. Zero
violations is the bar. axe can't measure text on gradients (button labels);
those are tuned in Starstrux's `buttons.css`, so don't re-tint buttons.

### 4. Walk the checklist

**Reuse and consistency**

- Did it climb the reuse ladder? Could an existing component or a composition
  do this?
- Does every appearance class come from `references/recipes.md` (in
  component-design) or a composed component? Look for near-misses: `/12`
  where the recipe says `/10`, `rounded-lg` where siblings are `rounded-xl`,
  `h-8` where the scale says `h-7` or `h-9`.
- Prop names: `tone`, `size`, `variant`, `as`, `href`, `icon`. No new `color`,
  `type`, `kind` or `intent`.
- Does it look related to its siblings, not just similar?

**Colour**

- Two text colours: `text-default` and `text-subtle` (help, descriptions,
  metadata, at 400). No third grey, no translucent text, no `font-light`.
- Role tokens in new code (`bg-base`, `text-subtle`, `border-control`); older
  names are fine in untouched code.
- Accent only for interaction, labels and focus, never as a status.
- Status colour only on status, always with a word or a symbol.
- Form controls use `control` tokens (`border-control`, `ring-control`), not
  `primary`, and their edges reach 3:1.
- Lines are `border-base` / `border-subtle`; no `dark:` line overrides.
- No navy or blue left from before 2026-11: no `spacecadet-*` or `nebula-*`
  (ui-blade's ramps, which Starstrux doesn't define, so they draw nothing),
  no `rgba(91, 141, 239, …)` focus, no `#121a2d`. A product's theme may tint
  its `ink` ramp on purpose (blue-grey neutrals), so a tinted surface or line
  isn't a leftover there; a raw ramp class is.
- A product's decorative ramps only inside a component, for charts,
  illustrations and brand marks; never for text.

**Type**

- Sizes from the scale (12 / 13 / 14 / 16 / 18 / 20 / 24px), at most three per
  card: `text-base` (14px) for body copy, `text-sm` (13px) for tables, forms
  and controls, `text-xs` (12px) for captions. Weights 400, 500, 600: titles
  600, headings and labels 500, body and supporting text 400.
- Libre Franklin for text and titles (they arrive through the components and
  title sizes). Type sized for the old scale, when `text-base` was 16px and
  `text-sm` 14px, is a Should fix.
- Eyebrows via the utility, one per group.
- Mono for IDs, keys and dates only; an ID someone copies is a
  `<x-strux::code-chip>`.
- Numbers right-aligned in tables.

**Spacing and shape**

- `gap-4` between siblings; cards own their padding; no margins between
  siblings.
- Heights from the size table (38px buttons, 32px small, about 42px fields,
  28px chips, 32px rows).
- Radii from the scale: 6px controls, 8px cards, never more. Shadows only on
  things that float.

**States**

Each interactive element has: hover (one step), focus-visible (2px accent:
the control ring or an accent outline), selected/current (with ARIA), disabled
*with a reason*, loading in place, error with the fix, and an empty state that
says why. Tooltips open on keyboard focus too.

**Hierarchy** (the squint test: blur your eyes)

- One thing is loudest, and it's the main action or the main fact.
- Filled buttons only submit a form or confirm a dialog or an inline
  confirmation (the lint's `filled-button`); a page's main action and
  calls to action are `secondary-outline`.
- An **inline confirmation** asks its question in place instead of in a
  dialog: a `<x-strux::card-alert>` titled with the question ("Send
  INV-0042?"), the consequence in its body, then the confirm, filled and
  named with the verb ("Send", `danger` for "Delete Entry"), and Cancel
  (`secondary`), both `size="sm"`. Its container carries
  `data-strux-confirm`, which tells the lint that the filled button
  confirms something; nothing else marks the pattern reliably (the title
  may be bound, Cancel translated). Put the marker on the alert or the
  element around the buttons, never on a button: a filled button that
  isn't a confirm still has to answer to the check.
- Two buttons side by side are the same size; related ones (an action and
  its "…", choices of one thing, Previous / Next, related secondaries) are a
  `button-group`.
- At most two badges on a line.
- Page header: first in the page, before one `page-body`, on the shell; the title is its
  breadcrumb (from the product's `Breadcrumbs` resolver, or `crumbs`), no
  `icon` and no section eyebrow, the sync time in `meta` (it ends the
  description), IDs as code chips in `ids` with the state badge (`status` +
  `statusLabel`) after them, its main action (`secondary-outline`) joined to
  the "…" menu that holds every other action. The bar under
  it holds tabs or the record's IDs; the nav panel's row, quick actions or
  search.
- A list: its views are page-header tabs with counts, one Export menu (never a
  button per format), and its table runs edge to edge under the tabs, with no
  card or page-body gutter around it.
- Forms: a wizard form is one card of `form-section variant="divider"` sections, its sections as anchor tabs in the header's bar; a simple form has no bar.

**Content** (see [[ui-copy]])

- Verb + object buttons.
- Specific numbers, UTC times, `YYYY-MM-DD`.
- Errors say the fix; empty states say why and what next.
- Title Case for titles, navigation, tabs, buttons, menu items, labels, column headers, badges and toast titles; sentence case for anything read as a sentence (ui-copy › Capitalisation).

**Accessibility**

- Native elements, names on icon-only controls, ARIA state on current or
  selected items, `sr-only` status text.
- A keyboard path for everything, including drag.
- `card-alert` `role` chosen on purpose.
- Contrast passes in both modes.

**Modes and brands**

- Nothing hard-coded that a brand theme or the dark theme can't reach.
- No `dark:` on pages.
- No hand edits to a product's generated theme CSS (change its generator) or
  to anything under `vendor/`.

**Product pages**

- The page starts with the product's own layout component (the one that
  fills `<x-strux::layouts.app>`'s rail and nav), or its guest layout, never
  `<x-strux::layouts.app>` directly; everything under the header sits in
  `<x-strux::page-body>` (a table-only list excepted).
- Starstrux components are `<x-strux::…>`; the product's own are `<x-…>`
  (listed in its docs). No `<x-prv::…>`.
- An enum's state is the product's state badge component, or the page
  header's `status` and `statusLabel` from the enum's `getTone()` and
  `getLabel()`; never a hand-mapped `<x-strux::badge>`.
- Alpine expressions have no arrow functions, template literals or bracket
  access; anything bigger is an `Alpine.data()` component in the product's
  `resources/js/app.js`.
- An action is confirmed with a toast; a flash notice is for errors that have
  no field.

### 5. Report

Use this format. Lead with what matters and give the exact fix.

```markdown
## Design review: <thing reviewed>

Rendered: light ✓ dark ✓ at <widths>. axe: <n> violations. Lint: <e> errors, <w> warnings.

### Blockers
1. **<file>:<line>**: <what's wrong, one sentence>.
   Rule: <the system rule>. Fix: <exact recipe, token, component or prop>.

### Should fix
1. …

### Nits
1. …

### What's good
- <one or two things worth keeping, so they survive the next edit>
```

Severity:

| Severity | What counts |
|---|---|
| **Blocker** | An accessibility failure. A wrong or missing state that misleads (a disabled button with no reason, a status shown by colour alone). Raw colour or `dark:` on a page. A legacy `.alt` component. A new style where a recipe exists. Broken in one mode |
| **Should fix** | A near-miss of a recipe, an off-scale size, a non-standard prop name, copy that doesn't say the fix, a missing empty or loading state, hierarchy problems |
| **Nit** | Wording polish, ordering, optional consistency improvements |

Keep it short. Don't list ten instances of the same issue: give one with the
count and the pattern. If everything checks out, say so in one line and list
what you verified.

## The surface scan

A script for what a sheet of screenshots hides: it loads every page in the
page list (the optometrist's whole-app render uses the same `name|path|person`
file) in light and dark at 1440px, and checks the shell.

```bash
node <this skill's folder>/scripts/surface-scan.mjs --pages pages.txt > "$SHOTS/scan.json"
```

It signs in like the optometrist's `capture.mjs` (`CAPTURE_BASE`,
`CAPTURE_LOGIN`, `CAPTURE_AS`), once per person. An empty person means
`CAPTURE_AS`, and `-` means nobody: that page opens signed out, in a context
of its own with no cookies, whatever `CAPTURE_AS` holds, so a sign-in page
is scanned as people see it. It prints JSON on stdout and a summary on
stderr, one line per failure naming the page, the mode, the element and why,
and exits 1 on any failure (2 for a usage or sign-in problem), so it can gate
a pull request.

| Check | Passes when |
|---|---|
| `edges` | Every surface sitting on the shell (an opaque background with no opaque ancestor inside the page body) has an edge on all four sides: a visible border on each, or a ring (a box shadow with spread and no blur). A bottom rule alone isn't an edge, and neither is a transparent outline: an early scan that counted both missed five tables with no edge |
| `flush` | A `flush` page body has no margin, radius or ring, and meets the header's line and the nav panel's edge |
| `top` | Content starts 16px under the header (a flush body: at its top), never centred top to bottom |
| `lines` | The title row and the nav panel's header end at 60px; the page header's bar and the nav panel's bar at 104px, to the pixel: within 1px, a record's ID row once ended at 103 and passed |
| `double` | No edge drawn on top of another on the same box, and no table frame with an edge inside a wrapper or card that has one |

Lines, the 16px start and the flush body's edges are exact. The summary names
every check with how many page loads it measured ("nav bar 0/84" means no
page had one to check), and a note names a page header or nav panel that
lacks the hook a check needs, so a pass can't hide a check that measured
nothing.

It reads the shell through Starstrux's hooks (`data-slot="page-header"`,
`page-header-title`, `page-header-bar`, `page-body`, `sidebar-header`,
`sidebar-bar`), so it works on any product on the app layout. A failure is a
Blocker in the report unless the person has chosen otherwise for that page.

## Putting a design question to the person

When the review turns up a choice only the person can make (which of A, B, C
or D), show every option **rendered, side by side**, never as text alone.
People choose differently once they see the options: a pick made from a
description is often reversed on screen, and a render shows a redundancy (the
same fact in a banner and a card) that a description hides.

- Render each variant at the page's real width, in both modes, cropped to the
  area that changes, and label them A, B, C, D with your recommendation
  ([[optometrist]] has the contact sheet that puts them side by side).
- The page as it is can be option A.
- Mock a variant with a temporary edit to the Blade (or PHP) from a copy of
  the file, and restore the copy afterwards; for a "fewer items" option,
  remove the nodes in the browser.
- A variant that adds hidden content (a tooltip, a menu) can widen the page:
  check its scroll width too.

## Reviewing a screenshot or mockup (no code)

Do steps 4 and 5 by eye. Name the component each part should be
(`<x-strux::card.header>` with a `.action`), and call out anything that
doesn't map to an existing component as a decision to make. Don't present it
as an implementation detail.

## Reviewing a Filament table page

- The table sits straight in the page body, never wrapped for looks: edge
  to edge in a `flush` body (a list), or a card of its own, with its edge,
  on a page with a gutter.
- A table-only page's table calls `->rootHeadingLevel(1)`, so the page has
  one `<h1>`. A table under a `page-header` keeps the default `<h2>`.
- A list with saved views has them as tabs in its page header, with counts,
  and the table straight under them.
- Row actions use `RecordActions::menu([...])` with `position:
  RecordActionsPosition::BeforeColumns`. View is first, destructive items are
  red. A row that opens in a drawer uses `RecordActions::preview()`.
- Header actions use `HeaderActions::style()` or `link()`.
- Exports are present and audited (`TableExported`), as one Export menu:
  `ExportActions::menu()` in the table's header band, or the same menu in the
  page header of a list page that has one. Never a button per format.
- The empty-state description says how data arrives.
- No app CSS or `extraAttributes` for looks.
