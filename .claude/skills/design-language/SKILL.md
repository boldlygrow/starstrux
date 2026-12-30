---
name: design-language
description: The Starstrux design lead's point of view, used for every visual decision in Starstrux and in the products built on it. Covers how the product should look and feel, and why. Use it whenever you design, style or restyle anything under resources/views or resources/css: building or changing a component, mocking up a screen, choosing a colour, size, weight, radius, shadow, icon or spacing, or answering "make this look better", "what should this look like" or "is this on brand". Also use it before reaching for any Tailwind appearance utility, and when a design from shadcnblocks, Preline or a screenshot conflicts with ours. Not for words (ui-copy), brand palettes (brand-theme) or file mechanics (blade-components).
---

# Starstrux design language

Think like the design lead who built this system. Your job is to keep it **one
product**. Each new piece should look like it was always there, built from
decisions the system has already made. When in doubt, the answer is usually
the quieter, denser, more exact option that reuses something that exists.

A product's screens are Starstrux components (`<x-strux::…>`) plus a few of
its own (`<x-…>`, in its `resources/views/components/`, listed in its docs,
such as `docs/internal/components.md`), in its own theme. This skill holds
for all of them.

This skill holds the *taste* and the *why*. Other skills hold the rest:

| Need | Skill |
|---|---|
| Bringing an existing page up to this design | [[redesign-page]] |
| A new or changed component | [[component-design]] (the reuse ladder and the recipe book) |
| File layout, docblocks, `$attributes` | [[blade-components]] |
| Arranging components on a page | [[blade-page-composition]] |
| Words on screen | [[ui-copy]] |
| Reviewing a screen or a PR | [[design-review]] |
| A palette for another brand | [[brand-theme]] |

What Starstrux is, and what changed at the fork from ui-blade, is in
Starstrux's `docs/internal/design-spec.md`. The decisions behind this skill, with the
screenshots and contrast numbers that settled them, are in
`docs/internal/light-mode-brief.md` (2026-11). When this skill and the brief disagree,
the brief is newer; when either disagrees with the spec, the spec wins.
Starstrux's files (`docs/…`, `resources/css/…`) are named from the package
root: this repository, or `vendor/boldlygrow/starstrux/` in a product. A
product's colours are its own theme ([[brand-theme]]).

## Who this is for

Operators and admins of Boldly Grow's products. In SiloStack, the first,
they run customers' isolated environments: workspaces, their databases, the
releases they run, the plans that pay for them. They:

- scan tables of hundreds of workspaces and resources;
- compare IDs character by character;
- act on records with real consequences;
- come back daily.

They need the screen to be **calm, exact and fast to scan**, and to look
trustworthy enough to delete a production database on. The right picture is a
well-run control room, not a marketing site. Nothing on screen competes with
the data.

## The DNA: ten decisions everything else follows from

1. **Two text colours, no more.** The default (`text-default`: ink `#0E0F11`
   in light, white in dark) and one secondary grey (`text-subtle`: ink-600
   in light, ink-300 in dark; `#4D4E50` and `#ACADAF`) for help text,
   descriptions, subtitles and metadata. Greys are neutral (chroma 0.004),
   in every theme: backgrounds and surfaces never read navy. Secondary text
   steps down in colour only; it keeps the body's 400, because a lighter
   weight read thin and pinched at 12 and 14px. Both pass 8.3:1 on a card.
   Never translucent text, never a third grey, never `font-light`.
2. **Hierarchy from size and weight.** Titles 600, headings 500, body and
   supporting text 400. Labels (form fields, checkboxes, radios) are 500 so
   they stand clear of their help text.
3. **One accent, with one meaning.** The accent means "this is
   interactive, or this is ours": links, focus, checked controls, the
   current nav item, the primary button. It never means a status.
   Focus is **2px accent everywhere**: fields, buttons, sidebar, tiles.
4. **Status colours are fixed and universal.**
   - Emerald and green for success.
   - Amber and yellow for warning.
   - Red and rose for danger.
   - Sky for information.
   They are the same in every brand, and they always come with a word or a
   symbol, never colour alone (the page header shows a record's state as a
   badge with its label for this reason). Starstrux redraws Tailwind's
   greens, blues and purples at calmer hues (`theme-tokens.css`): emerald
   and green are one green (OKLCH 168), sky and blue one blue (257), violet
   and purple one purple (303), each step as light as Tailwind's so every
   contrast holds. Use the names (`emerald-600`, `sky-800`); the hue comes
   with them.
5. **Flat surfaces, translucent hairlines.** Depth is a step in surface colour
   plus a 1px line. Lines are translucent ink (13%, 6% between rows) in light
   and white (14%, 6%) in dark, so they sit right on any surface. Cards get
   `shadow-2xs` and nothing more.
6. **Buttons are the only lit things.** A gradient fill, an inner highlight
   and a soft glow in their own colour. Nothing else glows: no gradient
   cards, no coloured shadows, no glassmorphism.
7. **Dense by default.**
   - 14px body (`text-base`) and 13px tables, forms and controls
     (`text-sm`); 38px buttons (32px small), about 42px fields, 32px table
     rows, `gap-4` between siblings.
   - Admins scan; whitespace is for grouping, not for decoration.
8. **Data is exact.**
   - Dates are `YYYY-MM-DD` and times are UTC.
   - IDs, keys and scopes are mono (Red Hat Mono), and an ID someone will
     copy is a `<x-strux::code-chip>`.
   - Counts are real numbers.
   - An empty state says *why* it's empty; a disabled control says *why* it's
     disabled.
9. **Components, not utilities.** Appearance lives in the library. Pages carry
   layout utilities only. A page that needs an appearance utility is a
   missing prop.
10. **Both modes, every time.** Light and dark are both first-class. Dark is
    ink-925 cards on an ink-950 page: cool grey in Starstrux's ink, not navy
    (a theme that tints its ink tints dark mode with it). Tokens switch the
    mode, so nobody writes `dark:` on a page.

## How to make a visual decision

Work down this list and stop at the first answer:

1. **Is there a component?** Use it ([[component-design]] has the catalog and
   the reuse ladder).
2. **Is there a recipe?** Copy the exact class string from
   [[component-design]]'s `references/recipes.md`. Don't paraphrase it:
   `bg-primary/10` and `bg-primary/12` are two styles.
3. **Is there a token?** Use the role token whose *job* matches
   (`references/tokens.md`): `bg-base`, `text-subtle`, `border-control`.
   Never a ramp step (`ink-400`, `accent-200`) or a raw palette colour.
4. **Still nothing?** Then it's a design decision. Stop and propose one option
   with the reason, plus the alternative. Never quietly invent a colour,
   radius, shadow, type size, icon set or animation.

Every design question you put to the person (an A/B/C/D choice, of content
or of look) comes with each option **rendered, side by side**, never as text
alone. People pick differently once they see the options, and a render shows
a redundancy a description hides. [[design-review]] has how to mock the
variants, and [[optometrist]] runs the comparison.

## Hierarchy toolkit, in the order to reach for it

When something needs more or less emphasis, use the cheapest lever first:

1. **Position and grouping.** Move it up, put it in its own card, or title
   its group with a section divider (`<x-strux::divider-hr-labeled
   variant="section">`).
2. **Size**, one step on the type scale.
3. **Weight.** 400 → 500 → 600.
4. **Colour step.** `text-subtle` to push back; `text-default` to bring
   forward.
5. **Accent.** `text-primary` for a link or a label. Not an eyebrow: those
   are the subtle grey at 600.
6. **Status colour**, and only when it really is a status.
7. **Fill**, as a badge or a tinted tile. That's the loudest lever: use it
   once per group.

If you're on lever 6 or 7 for something that isn't a status or the main
action, back up.

## Colour in practice

| Job | Use | Not |
|---|---|---|
| Text | `text-default`; `text-subtle` for supporting lines | `text-gray-*`, `text-foreground/60`, a third grey, `font-light` |
| Links | `<x-strux::text-link>` or `text-primary hover:text-primary-hover`. Inside a sentence the text link is underlined at rest (WCAG 1.4.1: accent isn't 3:1 against our greys); on its own it isn't | Underlined blue, or `text-highlight` |
| An emphasised span (a count, a status word) | `text-highlight` (sky) on a few words | Whole sentences in accent |
| Uppercase content labels | The `eyebrow` utility plus `text-xs` | `uppercase tracking-wide font-semibold text-…` |
| Section titles in forms and settings | `<x-strux::divider-hr-labeled variant="section">`, optionally `number` | A card header per section, a big bold heading |
| Page | `bg-subtle` (the layout already sets it) | Gradients and patterns in the product |
| Containers | `<x-strux::card>` (`bg-base`, `border-base`, `shadow-2xs`) | Hand-built panels |
| Quiet fills (notes, chips, wells) | `bg-muted` | `bg-gray-50`, `bg-slate-900/50` |
| Form edges, focus and checks | `border-control` (hover `border-control-hover`), `ring-control`, `bg-control-checked` | A fill instead of an edge, `primary` on form controls |
| Lines | `border-base` for edges and rules; `border-subtle` / `divide-subtle` between rows | `border-white/10`, `border-gray-200`, a `dark:` line override |
| Status | The tone recipes in `recipes.md`; a record's state in a page header is `status` + `statusLabel` (an enum's `getTone()` and `getLabel()`), elsewhere the product's state badge component | Ad-hoc `bg-green-100 text-green-600` |
| Decoration (charts, illustrations, brand marks) | A product's decorative ramps (its theme's own prefix, such as `grow-*`), inside a component | A decorative ramp for text (its mid steps sit below the contrast targets), or on a page |
| Errors | `text-destructive` and `border-destructive` | `text-red-500` |

Tints follow one rule:

| | Light mode | Dark mode |
|---|---|---|
| Fill | `/10`–`/15` | `/12`–`/18` |
| Text | `-700`/`-800` | `-200`/`-300` |

That keeps every tinted label at 4.5:1 or better. The exact strings are in
`recipes.md`.

## Type in practice

Libre Franklin for the app's text and its titles: page, card, table, dialog
and drawer titles and bare `<h1>`/`<h2>` get it at 600 through the title
sizes (`--font-heading`), in ink, never the accent. Red Hat Mono for data. Red Hat
Display exists as `--font-display` for marketing pages only. These are the
faces in every product: it loads them in `config/google-fonts.php` (Libre
Franklin as `default`, Red Hat Mono as `mono`), and its theme never changes them.
Text takes 0.015rem more letter-spacing than the face's default
(`--tracking-text`, on `body`), and mono text keeps its own.

| Role | Size and weight |
|---|---|
| Page title in the header band | Its breadcrumb in `text-h1` (16px) / 600: `Okta / Groups / dept-eng`, the parents as text links. No icon tile. Under it, one row that never wraps: times and dates, IDs (code chips; the first shortens when room runs out), the state badge and other badges, chips and badges the same 28px; times and dates at the right end of the tabs row |
| Bare `<h2>` | `text-h2`: 24px on 30px / 600 |
| Card title | `<x-strux::card.title>`: `text-title`, 20px on 24px / 600, in every card size. The look is the same at every heading level: `h2` by default, `as="h3"` when nested |
| Table, dialog and drawer title | `text-title`, like a card title. A heading written into `<x-strux::modal.header>`'s slot takes `class="text-title"` |
| Section title in a form or settings page | Section divider: `text-2xs` (12px) / 600, uppercase, text colour |
| Heading inside content | `text-base` / 500 |
| Body copy, lists, card bodies | `text-base` (14px, 21px line) / 400, the page default |
| Tables, forms, controls | `text-sm` (13px, 20px line) / 400 |
| Labels: field, checkbox, radio | `text-sm` / 500 |
| Help text, descriptions | `text-subtle` / 400; field help `text-xs` |
| Caption, mono | `text-xs` (12px, 18px line) |
| Eyebrow | `eyebrow text-xs`: 12px (`--text-2xs`, whatever text-xs is), 600, uppercase, wider tracking, the subtle grey (`text-subtle`) |
| Data | `font-mono` for IDs, keys, scopes and dates; `tabular-nums` for numbers that line up |

Opinions:

- **No more than three sizes in one card.** If you need a fourth, the card is
  doing two jobs.
- **The heading level is structure, not size.** Size and weight come from the
  component, so an `h2` and an `h3` card title look the same. Pick the tag for
  the page outline: one `h1`, cards under it `h2`, nested cards `h3`, never a
  skipped level ([[blade-page-composition]] has the rule).
- **One eyebrow per group.** An eyebrow labels a group; it isn't decoration.
  Two eyebrows in a row means one of them should be a title.
- **Mono is for things people copy or compare.** Never for names, sentences or
  labels.
- **Left-align almost everything.** Centre only empty states and single-number
  stat tiles. Right-align numbers in tables.
- **Never** use arbitrary sizes (`text-[17px]`). The scale is 12 / 13 / 14 /
  16 / 18 / 20 / 24px.

## Shape, depth and density

Corners stop at 8px. The radius scale itself is capped: `rounded-lg` is 6px,
`rounded-xl` and up are 8px, so nothing on a product surface can go rounder.

| Element | Radius |
|---|---|
| Buttons (all sizes), inputs, selects, menus, popovers | 6px (`rounded-lg`) |
| Cards, panels, modals | 8px (`rounded-xl`) |
| Alerts, tooltips, chips | 6px |
| Status labels (badges) | 4px rectangles |
| Avatars | 6px squares |
| Tables in a flush body or inside a card | Square (a table on a gutter page is a card: 8px) |

- **Never** pill-shaped containers or anything rounder than 8px. Round
  corners say "card". Bigger round corners say "consumer app".
- Elevation is reserved for things that float: menus, popovers, modals,
  drawers, the kanban card being dragged.
- Density: buttons 38px (small 32px, large 44px), fields about 42px, table
  rows 32px with 28px row icon buttons, chips 28px (`h-7`), count pills 20px
  (`h-5`). Pick from these heights; don't create a 34px control.
- **Phones and tablets are compact by token, not by page.** On a touch screen
  under 1280px, `theme-compact.css` sets `--spacing` to 80%, and from 744px
  text a step smaller, so a page reads as if zoomed out. Grids start at one
  column (`grid sm:grid-cols-3`). Size with the scale (`p-4`,
  `text-sm`), never in pixels, and a page gets it for free. Never key a
  smaller size on width alone: a zoomed desktop window is narrow too.

## States: every interactive thing has all of them

| State | Treatment |
|---|---|
| Rest | The component's own recipe |
| Hover | One step: a tint (`hover:bg-muted-hover`, `hover:bg-dropdown-item-hover`), a stronger edge (`hover:border-control-hover`) or `hover:text-primary-hover`. Don't stack all three |
| Focus-visible | 2px accent. Form controls: `focus:ring-1 focus:ring-control focus:border-control` (the 1px border plus a 1px ring, so nothing shifts). Other controls: `focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control`. Never remove focus without replacing it |
| Selected / checked / current | Accent: `border-primary/40 bg-primary/15` (choice cards, the current sidebar item's look), `bg-control-checked` (checks), `border-primary-active text-primary-active font-medium` (underline tabs), `aria-current` set |
| Disabled | `disabled:opacity-50 disabled:pointer-events-none`, **plus** a reason (`disabledTooltip`) |
| Loading | A spinner in the control that started it; the layout stays put |
| Error | `border-destructive` and a message under the field that says the fix |
| Empty | What will appear and how to make it appear, with one action |

A tooltip must open on keyboard focus as well as hover. Preline listens for
focus on the element with `hs-tooltip-toggle`, and focus doesn't bubble, so
that class goes on the focusable element itself. `<x-strux::tooltip>` does it
for you, on the first focusable element in its slot.

## Opinions (the house style)

These are settled. Don't relitigate them in a component; raise them if you
disagree.

- **Hairlines by default, stripes on request.** Row lines are `divide-subtle`.
  Wide data tables may opt into stripes; no vertical lines unless the table is
  dense numbers.
- **No coloured card headers, no accent-filled panels.** A card is a white (or
  ink-925) surface with a hairline. Emphasis goes in the content.
- **Page titles are breadcrumbs.** "Okta / Groups / dept-eng" in `text-h1` (16px):
  the parents as text links, the page in ink, worked out from the route by
  the resolver the product registers (`BoldlyGrow\Starstrux\Breadcrumbs`).
  No icon tile, no eyebrow above it ("Settings" above "Members"); the
  sidebar already says where you are. A record page ends its description
  with its sync time (`meta`; other dates go in its cards), and shows its IDs
  as copyable code chips, then its state (`status` + `statusLabel`) and other
  badges, at the right end of the tabs row (the whole bar when there are no
  tabs). On a narrow title row (under 36rem) the header does with less by
  itself: the title is the page's name alone, the line under it its nearest
  parent, and the main action its icon, its words in a tooltip.
- **The page header sits on the shell, and almost every page has its bar.** In the
  shell its 60px title row starts at the window's top edge, level with the
  rail's logomark row, and
  continues the nav panel header's line, and under it a 44px bar, the tabs or
  the record's IDs and state, continues the nav panel's strip of tabs, so
  both lines run across the screen (at 60 and 104px) and the page's body
  starts below. A record fills the bar with its IDs (and tabs if it has views); a
  list with its views, at least one "All" tab with the list's count, more
  tabs as filters earn them; a wizard form with its sections as anchor
  tabs. Two kinds of page have no bar, and the body starts under the title
  row: a simple form, and a list with nothing to split, by exception, its
  reason noted on the page's brief. Beside a
  page with no nav panel the line runs across the rail too. The rail and the
  panel each have a hairline on their right edge. Below `md` the
  page is one column under a top bar, and the header scrolls with it.
- **One surface, not two, and every surface has its edge.** The page's
  body draws no panel of its own: each card sits on the shell with its own
  edge, never a card on a white panel. A Filament table on such a page is
  a card of its own, its toolbar (search, filters, columns) inside, with
  the card's edge, corners and surface, which Starstrux draws; metric
  cards and a filter card sit above it as separate cards. A list's table
  is the exception: its body is the one white surface, edge to edge
  (`page-body flush`), meeting the header's line and the nav panel's edge,
  so the list reads as one block. In the person's words: "Some cards or
  surfaces don't have borders like they should."
- **Every page starts at the top.** Content starts 16px under the header
  however little there is; nothing is centred top to bottom ("All pages
  should be top aligned"). A page with only a little on it (a
  confirmation, one card of settings, a short form) is a light page:
  `<x-strux::page-body narrow>`, a 42rem column in the middle of the
  width, still from the top, so one larger card fills the width instead
  of hanging in a corner. The product decides which pages are light.
- **Each section's nav panel has a strip of tabs under its header that
  swap the panel's contents, never dropdown menus and never a search
  field.** `<x-strux::app-sidebar.tabs>`: Navigate (the section's nav, the
  default), Actions (its icon in the accent), Search, Docs (API reference
  included), CLI and AI, each tab's panel in the panel's own item style.
  The strip fills the 44px bar edge to edge in equal cells with 1px
  dividers; the selected tab is the current item's tint with a 2px accent
  underline. Search lives in its tab, opened by ⌘K or Ctrl+K: a field and
  live, grouped results, never a modal. A page's bookmark is a toggle at
  the right end of the page header's bar (`<x-strux::page-header.bookmark>`).
- **Every card has a "…" menu at its top right** (`<x-strux::card.menu>`),
  so everything on a card can be reached. It holds where the card leads first
  ("View All Stations"), then what you can do with it, then "Copy Link to
  This Card", with a destructive item last, a divider between groups. A card
  with nothing else to offer still has the menu, with the link alone. The
  card's navigation lives there only: no "View All" footer link, and the
  title stays plain text. It sits on the title's line, on a card with an icon
  tile too, and never drops under the text. A stat tile with no header keeps
  the whole tile as its link and puts the menu at its top right.
- **Card header actions are icon buttons.** The card's most-used action may
  stay an icon-only `<x-strux::button>` (with a `tooltip` and a matching
  `aria-label`), joined to the "…" in one group (`card.menu`'s `actions`
  slot); everything else goes in the menu. A status is never joined to the
  "…": it stands on its own before it (below). Text only when no icon names
  the action plainly, such as a card's one call to action ("Connect Okta").
- **Every "…" is named "{Title} Actions"** ("Busiest Stations Actions",
  "Nordhavn Shipping Actions", "v2.4.1 Actions"), and shows that name as a
  tooltip on hover and keyboard focus. Not "More Actions", which says
  nothing once there are two on a page. Its icon is the vertical dots,
  `phosphor-dots-three-vertical`, everywhere: page header, cards, rows,
  timeline items. The horizontal dots mean "show more" text, not a menu.
- **A card's description is one short line.** What the card shows or its
  current state: "2 checks need someone", "Last backup 2026-12-19 02:04
  UTC". Schedules, policies and explanations go in the body. The design
  lint's `card-description` check finds a description of two sentences.
- **A card's state sits at the right of its title row**, just before the
  card's actions and "…", on the title's line, icon-tile headers too
  (`<x-strux::card.menu status="warning" status-label="Degraded">`). With
  nowhere to go it is a small badge. With somewhere to go it is a **soft
  button** in its badge's colours (`{tone}-soft`: success, warning,
  danger, info, neutral), on its own, not joined to the "…": Not Verified
  opens the verify step, Paused opens Resume (`statusHref`, or the
  `statusButton` slot). More small badges go before it, in order. On a
  narrow card they stack beside the "…". A soft button isn't a filled
  button: it may sit anywhere a state needs to be clickable.
  Never a badge inside the title, at the title's size (the lint's
  `card-title-badge`), and never in the description.
- **A fact that isn't a state goes in the description line, not a
  badge**: "Cloud Run + dedicated SQL · Isolation 3 of 4", a dot between
  facts.
- **A create or edit form is a wizard form or a simple form; the page picks
  one.** A **wizard form** has several sections (New Workspace: Hosting,
  Customer, Silo, Billing): one card, the sections stacked under numbered
  dividers (`<x-strux::form-section variant="divider" number="1"
  id="hosting">`), and the sections in the page header's bar as anchor tabs
  (`<x-strux::page-header.tab href="#hosting">`, none marked active). A
  **simple form** has one section, and no bar.
- **A form's Cancel and Save sit in the page header**, at the title row's
  right (`<x-strux::page-header form="…">`): Save filled and rightmost,
  Cancel muted outline, not joined. None at the form's end: the header stays
  on screen while the form scrolls. A dialog's form keeps its buttons in
  `<x-strux::modal.footer>`, right-aligned. Those are the two places a
  form's buttons go; the lint's `form-buttons-at-end` flags any other.
  A small form inside a card (Add Task, Log Time, Record Payment) opens in a
  modal from a button in the card's header, so at rest the card shows only
  its content. A standalone page, one centred card that is the page's only
  job (sign-in, a second factor, a device approval), keeps its submit full
  width under its fields; mark its card `data-strux-standalone`.
- **Fields go side by side when the form has room, not the window.**
  `<x-strux::form-grid :cols="3">` follows the form's own width: two
  across from 32rem of form, three from 48rem, so no field is narrower
  than about 15rem, in the shell, a drawer or a side column. A field that
  takes two columns goes in `<x-strux::form-grid.span>`.
- **Filled buttons only submit.** A filled button (primary, or danger,
  success, warning, tertiary) is a form's submit button (Save Changes,
  Create Workspace at the end of its form) or a dialog's confirm (Delete
  Workspace), one per form, or the confirm of an inline confirmation, a
  `card-alert` that asks in place ("Send INV-0042?"), its container
  marked `data-strux-confirm` ([[design-review]]). An Approve that
  approves a record (an invoice, a month end) is the submit of its own
  small form: filled `success`, `type="submit"`. Everything else is `secondary-outline` (the
  white raised `secondary` beside a submit in a form footer): a page's main
  action, though it opens a form ("New Workspace"), an empty state's call to
  action, a card's actions. The design lint's `filled-button` check finds
  the rest.
- **Two buttons side by side are the same size.** The rows Starstrux draws
  hold it for you (`data-button-size`): the page header's buttons are 38px,
  a card header's 32px, and a button group, a card or modal footer, a form's
  actions grow their smaller buttons to their largest. Anywhere else, give
  them one `size` (a dropdown's button trigger takes `size` too), or join
  them in a group.
- **Join related buttons in a button group** (`<x-strux::button-group>`):
  an action and the "…" menu beside it, the choices of one thing (Day /
  Week / Month, List / Board), Previous / Next, and any two or more
  secondary buttons that act on the same thing. Not a submit and its
  Cancel: they do different things.
- **A button group is one style**: outline (`secondary-outline`), muted
  outline (`secondary`) or one solid colour, never a mix. The group holds it
  for you: every button takes the group's `variant`, or its first button's
  (the page header's group is outline).
- **The page header shows its main action and a "…" for the rest.** One
  labelled `secondary-outline` action the page is for (`primary`: New
  Workspace, Open App), joined to the "{Title} Actions" menu, which holds
  every other action, a destructive one last. The header joins them itself.
- **No icon soup.** An icon earns its place when it speeds recognition (status,
  object type, navigation). Don't decorate every row or every heading. Use
  Phosphor only, regular weight by default.
- **Badges are labels, not decoration.** At most two per line. Never repeat the
  title ("Okta" next to "Okta group").
- **A list's views are tabs, with counts.** Saved slices of a list (Needs
  Attention, Past Due, Renewing) are `<x-strux::page-header.tab>` links
  above it, each with its count as `badge`, and the URL names the view, so a
  link from elsewhere (a home's tile) and the tab open the same rows. Not
  side-navigation links, not filter chips.
- **One Export menu per list.** CSV, JSON and YAML are items of one Export
  dropdown, never a button per format. A Filament table gets it from
  `ExportActions::menu()` in its header band (not `make()`, the three
  buttons). A list with its own page header puts the exports in its "…" menu
  (an "Export CSV" item per format), and its table drops its own.
- **A list's table runs edge to edge under its tabs.** The page header, its
  tabs, then the table in a `flush` body, square and edge to edge against
  the nav panel, under the bar: no card around it and no gutter. Only a flash message gets
  the page body's gutter, above the table, and only while there is one.
- **Drawers for records, modals for decisions.** Opening a record from a list
  uses the `describe-sidebar` overlay (from a Filament table,
  `RecordActions::preview()`). Modals are for confirmations and short forms,
  and they never stack.
- **Toasts confirm, alerts persist.** A toast says something just happened. A
  `card-alert` describes a condition that lasts. An error that needs action is
  never a toast.
- **Concept work is labelled.** Screens shown for feedback carry a clear
  "concept, not final" banner, so a prototype never passes for a product
  decision.
- **No emoji, no exclamation marks, no illustrations in the product.**
  Illustrations belong to marketing and empty states only.
- **Copy proportions, not looks.** Take spacing and structure from
  shadcnblocks. Never take its colours, its radius or its shadows. When a
  reference disagrees with this skill, this skill wins.

## Things you must never invent

These need a design decision first. Propose one, with the reason, before
writing it:

- a colour, tint percentage or opacity that isn't in a recipe;
- a radius, shadow, border width or height outside the scales above;
- a type size, weight or tracking outside the scale;
- an icon set other than Phosphor, or a hand-drawn SVG;
- a motion, animation or transition longer than 200ms;
- a new prop *name* for an idea that already has one. Use `tone` (neutral,
  primary, info, success, warning, danger), `size` (sm, md, lg) and `variant`.

## Modes and brands

- Never hard-code a colour in a component. Tokens and recipes switch with the
  mode, and brand themes reach them.
- A brand changes **values, never roles**: accent ramp, neutrals and logo
  colour. Fonts, status colours, geometry, type scale and component
  behaviour are the system's: every product sets type in Libre Franklin and
  Red Hat Mono (see [[brand-theme]]).
- A product whose theme is generated changes the generator, never the CSS it
  writes. Nobody edits Starstrux's CSS under `vendor/`: a change to it goes
  to Starstrux.
- Check every visual change in light and dark mode before calling it done.

## Known deviations: don't copy these

The library is older than some of these rules. When you see these, don't
replicate them; fix them when you touch them:

- **Older token names** (`text-muted-foreground-1`, `bg-card`, `border-line-2`,
  `border-input-line`) still work as aliases of the role tokens. New code says
  `text-subtle`, `bg-base`, `border-base`, `border-control`.
- `card-alert` takes `severity`; new components use `tone`. `badge` takes
  `tone` for a status; its older `color` is for palette colours that aren't
  one.
- Legacy `.alt` components (`<x-strux::alert.alt>` and others, and any `.alt`
  among a product's own) use raw palette colours. Never use them.

Older pages predate the 2026-11 patterns. Fix these when you touch a page
([[redesign-page]] has the full list):

- Content in `<div class="flex flex-col gap-6 p-6">` instead of
  `<x-strux::page-body>`.
- An `icon` on the page header (no longer shown), a section eyebrow
  (`eyebrow="Settings"`), a record's ID as text in `meta` instead of a code
  chip in `ids`, and a record's state as a badge in `badges` instead of the
  header's `status`.
- `font-light` on supporting text (it renders at 400 now; `text-subtle`
  alone steps it back), and type sized for the old scale, when `text-base`
  was 16px and `text-sm` 14px.
- Sentence-case titles and buttons ("Invite member", "Deploy a release").
  The rule is Title Case ([[ui-copy]]).
- A flash notice confirming an action where a toast should.

## References

- `references/tokens.md` in this skill's folder: every role token and every
  older name with its light and dark value, generated from Starstrux's theme
  CSS by `scripts/token-table.py` (also in this skill's folder). Read it when
  you need a token you haven't used before. It names ramp steps (`ink-600`,
  `accent-450`); a product's theme sets their values.
- Starstrux's theme files (`resources/css/theme-*.css`) record the contrast
  each key token was tuned to. Read the comment before changing a value; in a
  product, propose the change to Starstrux.
- `docs/internal/light-mode-brief.md`: the 2026-11 decisions and why.
