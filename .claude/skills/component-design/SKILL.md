---
name: component-design
description: How to design a new component, or change an existing one, without inventing a new style, whether it belongs in Starstrux (x-strux, the boldlygrow/starstrux package) or in a product's own resources/views/components (x-…, no namespace). Start with the reuse ladder (use, compose, extend, then build), write a short spec, and assemble it from the recipe book of exact class strings the Core components already share. Use this whenever someone asks for a new x-strux or product component, a new variant, prop or slot, "a card/badge/chip/panel/list/tile for X", a widget that will be reused, or a block ported from shadcnblocks that needs a wrapper. Use it too when you're about to write appearance classes inside a component. Pair it with design-language (taste) and blade-components (file mechanics).
---

# Designing a component without inventing a style

Starstrux already has about 135 components and a settled visual language,
and each product adds a few of its own.
The most common way it degrades is a new component that is *almost* like an
existing one: a slightly different tint, radius, padding or prop name. Six
different card recipes once crept in that way.

Your job is to reach the result **with the fewest new decisions**. Every new
decision needs a reason a reviewer would accept.

Read [[design-language]] for taste. This skill is the process and the parts
bin. [[blade-components]] covers file layout, docblocks and
`$attributes`. Starstrux's files (`docs/…`, `resources/…`) are named from the
package root: this repository, or `vendor/boldlygrow/starstrux/` in a
product.

## Where it lives: Starstrux or the product

Decide this first, because it decides the repository:

| It is… | It lives in | Used as |
|---|---|---|
| A design-system part any product could use (a card, a usage meter, a settings row, a new button variant) | **Starstrux**, `boldlygrow/starstrux`: a pull request there, then a Composer update in the product. Never edit `vendor/` | `<x-strux::name>` |
| A part that knows the product's models, enums, routes or gates (a record tile, a state badge, a section nav) | **The product**, `resources/views/components/<name>/index.blade.php` | `<x-name>`, no namespace |

A product's component is built *from* Starstrux components and recipes, the
same as a page. If you find yourself writing a recipe that isn't in Starstrux
yet, the recipe belongs in Starstrux first. When it's unclear, ask, with the
option you'd take.

## Step 1: Climb the reuse ladder

Stop at the first rung that works, and say in your reply which rung you
stopped on and why.

1. **Use** an existing component as it is. Check `references/catalog.md` (in
   this skill's folder), the product's list of its own components, and grep
   the docblocks: `grep -l "<keyword>" resources/views/components/*/index.blade.php`
   in Starstrux; in a product, both libraries:
   `grep -l "<keyword>" vendor/boldlygrow/starstrux/resources/views/components/*/index.blade.php resources/views/components/*/*.blade.php`.
2. **Compose** existing components inside a page or a parent (a card + a stat
   + a progress bar + a badge). No new CSS.
3. **Extend** an existing component with a prop, slot or variant. This is
   usually right when the new thing is the old thing plus one option. Keep
   the existing API working.
4. **Build** a new component **from recipes**: every class comes from
   `references/recipes.md` or from a component it composes.
5. **Design** something genuinely new: a new visual idea with no recipe.
   Write the spec (step 2), propose it with one alternative, and get a yes
   before writing code.

Two warning signs that you've climbed too far:

- You're writing a tint, radius, shadow or height that isn't in the recipe
  book.
- Your component is 80% of an existing one.

Go back down a rung.

Promotion rule: the second time a composition appears on a page, it becomes a
component (rung 4). The first time, it stays a composition.

## Step 2: Write the spec before the markup

Five minutes of spec saves a review round. Put it in your reply (and later in
the docblock):

```text
Component:   <x-strux::name> or <x-name> (folder name = component name, kebab-case)
Library:     Starstrux or the product, and why
Job:         one sentence. What question does it answer for the admin?
Rung:        compose / extend X / new from recipes / new design
Anatomy:     the parts, top to bottom, each mapped to a recipe or component
Props:       name, type, default (reuse the vocabulary below)
Slots:       default + named; content goes in slots, flags in props
Variants:    only the ones a real screen needs today
States:      rest, hover, focus-visible, selected/current, disabled (+ reason),
             loading, error, empty. Which apply, and the recipe for each
Density:     height and padding from the size table; how it behaves at 20rem
             (container queries, not viewport breakpoints)
Modes:       anything that differs in dark mode (hairlines, tint strengths)
A11y:        element and role, name, keyboard path, ARIA state, screen-reader text
Behaviour:   none / CSS / Alpine (Alpine.data: in
             Starstrux a nonce'd .script partial, in a product its
             resources/js/app.js) / Livewire contract
Maturity:    Core or Preliminary, and where it goes in the catalog
```

When the spec goes to a builder (another session or an agent), quote the
person's exact words beside it and name the scope: which components, which
pages. Check what comes back against those words, not against a summary of
them, before showing it.

## Step 3: Use the shared vocabulary

Props mean the same thing everywhere. Before you name one, check that nothing
already has a name for the idea.

| Idea | Prop | Values |
|---|---|---|
| Status or emphasis colour | `tone` | `neutral` (default), `primary`, `info`, `success`, `warning`, `danger` |
| Size | `size` | `sm`, `md` (default), `lg`, and only the ones that exist |
| Structural style | `variant` | Name the styles for what they are (`soft`, `outline`, `plain`; `compact`, `fields`) |
| Element to render | `as` | `div`, `section`, `article`, `li`, `a`… |
| Link target | `href`; `external` for a new tab | |
| Icon | `icon` (leading), `suffixIcon` (trailing) | A Phosphor name, `phosphor-…` |
| Person | `initials`, `avatar` (src) | Renders `<x-strux::avatar shape="circle">` |
| Title and supporting line | `title`, `description` (or a slot) | |
| Small metadata line | `meta` | |
| Count | `count` (with `limit` when a cap matters) | |
| Selected / current | `active` (nav), `current` (steps) | Also set the ARIA state |
| Disabled and why | `disabled`, `disabledTooltip` | |
| Machine id prefix | `id` | Ids must be stable across Livewire renders: derive them from `id` or a slug of a prop, never `uniqid()` |
| An error count | `errorCount` | Never name a prop `errors`: Laravel shares `$errors` with every view and it will win |

Don't introduce `color`, `type`, `kind`, `intent`, `status` or `severity` for
a tone. Those exist only on older components (`card-alert` uses `severity`;
`badge` takes `tone` now and keeps `color` for palette colours that aren't a
status), and new code shouldn't spread them.

## Step 4: Assemble from recipes

`references/recipes.md` has the exact strings for:

- surfaces (card, detail card, tile, well)
- edges and hairlines
- form controls
- selected and current states
- menus, tooltips and overlays
- the tone `match` blocks
- icon tiles and nodes
- chips, count pills and badges
- text roles
- rows
- focus, hover and disabled states
- the size scale

Rules of assembly:

- **Copy, don't paraphrase.** Paste the exact string. If you need a
  variation, it's a design decision (rung 5).
- **Compose components inside components.** A new tile with a status uses
  `<x-strux::badge>`, not a hand-made pill. A person uses `<x-strux::avatar>`.
  An action uses `<x-strux::button>`. A menu uses `<x-strux::dropdown>`.
- **Tone through one `match`.** Use the two blocks in the recipe book
  (fill + text, text only), verbatim.
- **Text is ink.** `text-foreground`, and `text-subtle` for supporting lines.
  Never `text-foreground/60`, `text-gray-*` or `font-light` (every weight is
  400 or above; Libre Franklin loads from 400).
- **Edges** use the role tokens: `border-base` for edges, `border-subtle` (or
  `divide-subtle`) between rows, `border-control` for anything that must be
  found as a control (3:1). They are translucent and already right in both
  modes, so no `dark:` edge override (the older `border-border
  dark:border-line-2` pair resolves to the same line).
- **New code writes role names** (`bg-base`, `text-subtle`, `border-control`);
  the recipe book's mapping table gives the role name for each older one.
- **Heights come from the size table.** If yours isn't there, you're
  inventing.
- **No `style=""`** except for a computed value with no utility (a percentage
  width, a CSS variable for a placement). Note why in a comment.
- **Unlayered CSS beats Tailwind.** Only write a CSS recipe file under
  Starstrux's `resources/css/components/` for things utilities can't express
  (gradient plus border-box, multi-layer glows). Every colour in it is a token
  or a `color-mix` of tokens, and every value says the contrast it was tuned
  to. A product has no component CSS of its own: a product component that
  needs some is a sign the part belongs in Starstrux.
- **Alpine under the strict CSP.** No arrow functions, template literals or
  bracket access in an Alpine expression (Livewire's CSP-safe build rejects
  them). Anything bigger is an `Alpine.data()` component.

## Step 5: Accessibility is part of the design

Decide these in the spec, not after review:

- **Element:** a `<button>` for actions, an `<a>` for navigation, a
  `<section>` labelled by its heading for regions, an `<ol>` for ordered steps,
  an `<li>` inside lists. Don't put `role="button"` on a `<div>`.
- **Name:** visible text, or `aria-label` (icon-only controls also take a
  matching `tooltip`).
- **State:** `aria-current`, `aria-selected`, `aria-expanded`, `checked`, or
  `aria-disabled` when it isn't a native control.
- **Status for screen readers:** an `sr-only` word next to colour or icon
  status ("Step 2, done", "Failed:").
- **Stable ids:** anything `aria-labelledby`, `aria-controls` or `for` points
  at needs an id that survives a Livewire re-render (from a prop or a slug, not
  `uniqid()`), or morphing breaks the association.
- **Live regions:** only for things that update on their own. Choose the
  `card-alert` `role` deliberately (`note` for static content).
- **Keyboard:** everything that works with a pointer works with a keyboard.
  Drag always has a menu alternative.
- **Contrast:** check text 4.5:1, control edges and focus 3:1, both modes.

## Step 6: Prove it

1. Render it in both modes: the page that uses it, the product's local
   design-system page, the design-system sheet, a prototype page, or a
   `resources/views` test page in the app. Look at it next to its closest
   sibling component; they should look related, not merely similar.
2. Run axe (WCAG 2.1 A and AA rules) on it in both modes. The target is zero
   violations.
3. Run the design lint on the component's folder and fix anything it flags:
   `python3 <design-review's folder>/scripts/design-lint.py resources/views/components/<name>`
   (the folder is `.claude/skills/design-review/` in Starstrux, and
   `vendor/boldlygrow/starstrux/.claude/skills/design-review/` in a product).
4. Write the docblock (props, slots, notes, two or three examples). For a
   Starstrux component, add a row to `references/catalog.md`, regenerate the
   component reference from the docblocks (`composer docs:components`, which
   writes `docs/components/`), capture its screenshots
   (`npm run docs:screenshots -- <page>`), and add Core components to the
   design-system sheet.
   For a product's component, add it to the product's own list (such as
   `docs/internal/components.md`).

## Worked example: "warn when a station is over 90% of its quota"

1. **Rung 1: search before you build.** Grep the nouns (`quota`, `usage`,
   `limit`, `capacity`) across the docblocks, *including Preliminary*
   components (in a product, both libraries, as in rung 1):
   `grep -il "quota\|usage\|limit" resources/views/components/*/index.blade.php`.
   Nothing draws usage against a limit. `progress` draws the bar and `stat`
   the number, but neither knows about a limit.
2. **So it's rung 2: compose.** A `<x-strux::card size="sm">` with a title
   and description, a `<x-strux::stat label="In use" value="92" description="of
   100 Cloud Run services · 8 left">`, and `<x-strux::progress variant="bar">`
   with its tone computed on the page: `warning` at 90%+, `danger` over the
   limit. Add one line of text that says the number ("8 services left in this
   station", "3 services over the quota"), because status is never colour
   alone. (`stat` renders its label as an eyebrow above the number, so keep
   the label short.)
3. **New decisions: none.** The warning colour comes from meaning, sizes come
   from the composed components, and the copy follows [[ui-copy]].
4. **The second page that needs it gets a component** (rung 4), say
   `<x-strux::usage-card>` with `used`, `limit`, `unit` and `warnAt` (default
   90) props, built from the same three parts, so every page that shows a
   quota warns the same way. It knows nothing about stations, so it goes in
   Starstrux; the page passes the station's numbers.

What not to do: a new `rounded-2xl bg-gradient-to-br from-amber-50` card with
a 30px number in `text-amber-600` and a custom bar. It works, but it's a
seventh card style, and the next page to show a quota would build an eighth.

## References

- `references/recipes.md`: the exact class strings, by part. Read it
  before writing any appearance class.
- `references/catalog.md`: every Starstrux component by job, with its
  maturity level, plus a "which one do I use" table. A product's own
  components are listed in its docs, not here.
