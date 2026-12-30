# Optometrist ledger

Every eye-test choice, in every product built on Starstrux, newest first.
Read it before an exam: settled lenses aren't re-examined, and past choices
set the recommendation. When the same choice wins for the same kind of
element on two pages, or in two products, ask whether to make it a rule (see
SKILL.md, "Getting better over time").

Each heading is the date, the **product**, the page (or the Starstrux
component, when the choice was the component's) and the lens. A house rule
holds in every product. A page-specific choice holds for its page; in
another product it's a hint. A candidate rule from any product sets the
recommendation.

Status is one of: `page-specific`, `candidate rule`, `house rule`, or
`promoted → <where> (<date>)`.

Write entries in a Starstrux checkout, never in a product's `vendor/` copy
(SKILL.md, "The ledger").

## House rules (promoted)

Each is in Starstrux now; the entries below say where it was chosen.

- **Render every page, before and after, for any Starstrux upgrade or change
  to a shared component or the shell, and gate it with the surface scan**
  (a product, 2026-12-21). optometrist, "Whole-app render"; design-review,
  "The surface scan".
- **A mock draws its frames from the real component's tokens; a brief to a
  builder quotes the person's words and names its scope** (a product,
  2026-12-21). optometrist, psychologist, component-design.
- **One surface, not two, each with its edge: the page's body draws no
  panel, its cards sit on the shell, a Filament table is a card of its
  own; a list's flush body is one white surface edge to edge** (SiloStack,
  2026-12-20, revised for 0.5.1). `page-body`, `filament.css`;
  design-language, Opinions.
- **The shell's lines start at the window's top: the title row, nav panel
  header and rail meet at 60px, the bars at 104px** (SiloStack,
  2026-12-20). `page-header`, `app-sidebar.panel`, `app-sidebar.rail`.
- **Every page starts at the top; a light page is a 42rem column, centred
  across** (SiloStack, 2026-12-20, revised for 0.5.1: no longer centred
  top to bottom). `page-body`, `narrow`; design-language,
  blade-page-composition.
- **A form's columns follow the form's own width, not the window's** (a
  product's forms, 2026-12-20). `form-grid`, `form-grid.span`;
  design-language, Opinions.
- **A prompt to copy is a card that opens, its title above, its text and
  copy button inside, on code-block's surface, nothing cut off** (a
  product's AI tab, 2026-12-20). `card-clipboard`.
- **The named accents: pink 342, red 10 (two steps darker in light mode),
  orange 41, green 153, teal 197, blue 242, violet 289, purple 307 and a
  gray, each Ramp::blend at 5/6 in light mode and 2/3 in dark mode** (a
  product's accent rounds, 2026-12-20). `Theme\Branding::LIBRARY`,
  `docs/accents.md`.
- **The current nav item is a 10% accent tint, not 15%** (a product's
  accent rounds, 2026-12-20). `sidebar-item.css`.
- **A section's nav panel has a strip of tabs that swap its contents:
  Navigate, Actions, Search, Docs, CLI, AI; never dropdown menus, never a
  search field in the row** (a product's nav reviews, 2026-12-20).
  `app-sidebar.tabs`, `nav-tabs.css`; design-language, Opinions.
- **A page's bookmark is a toggle at the right end of the page header's
  bar** (a product's nav reviews, 2026-12-20). `page-header.bookmark`.
- **A form's Cancel and Save sit in the page header's title row, right
  side, and not at the form's end** (SiloStack, 2026-12-20). `page-header`
  `form`; design-language, Opinions.
- **Greys are neutral, chroma 0.004 at every step**: backgrounds, surfaces
  and text never read navy, and themes leave the ramp alone (SiloStack,
  2026-12-20). `theme-tokens.css`; brand-theme, Neutrals.
- **Form fields are neutral grey**: edges at 3:1, labels, help text and
  placeholders in the same grey, whatever the theme's ink tint (SiloStack,
  2026-12-19). `border-control`, `text-field-subtle`; design-language
  tokens.
- **Starstrux's green, blue and purple are calmer, at OKLCH 168, 257 and
  303** (SiloStack, 2026-12-19). `theme-tokens.css`; design-language,
  principle 4.
- **Two buttons side by side are the same size; related ones join in a
  button group** (SiloStack, 2026-12-19). `data-button-size` on the rows
  Starstrux draws, `button-group` `size`, `dropdown` `size`;
  design-language, Opinions.
- **Filled buttons only submit a form or confirm a dialog; the page header
  shows its main action joined to a "…" with the rest** (SiloStack,
  2026-12-19). `page-header`, the lint's `filled-button`; design-language,
  Opinions. An Approve that approves a record is such a submit, filled
  `success` (a product, 2026-12-29).
- **The page header sits on the shell, its lines continuing the nav
  panel's, with a 44px bar under the title on every page** (tabs, or a
  record's IDs and state), and each section's nav panel has one row of the
  same height, quick actions or search (SiloStack, 2026-12-19).
  `layouts.app` `header` slot, `page-header`, `app-sidebar.quick-actions`
  and `.search`; design-language, Opinions.
- **The sync time ends the description's line** (SiloStack, 2026-12-19).
  `page-header` `meta`.
- **Every card has a "…" menu at its top right, named "{Card Title}
  Actions"**, holding where it leads, then what you can do, then Copy Link
  (SiloStack, 2026-12-19). `card.menu`; design-language, Opinions.
- **A page's title is its whole breadcrumb, at 16px** (SiloStack,
  2026-12-19). `page-header`, 0.2.1; [[design-language]], Type.
- **A record's facts stay on one row under its title; the first ID chip
  shortens before the state wraps** (SiloStack, 2026-12-19). `page-header`,
  0.2.1; design-language, Type.
- **Eyebrows are 600 in the subtle grey**, not 500 in the accent (SiloStack,
  2026-12-19). `eyebrow`, 0.2.1; design-language, Type.
- **A card header's action sits on its title's line** and moves under the
  title only when it doesn't fit (SiloStack, 2026-12-19). `card.action`,
  0.2.1.
- **Card header actions are icon buttons with tooltips; a status there is an
  icon button with `tone`, in a button group with a "…" menu** (SiloStack,
  2026-12-19). design-language, Opinions; the card docblocks
  (`docs/components/card.mdx`).
- **A list's views are tabs, with counts** (SiloStack: Workspaces list and
  Subscriptions, 2026-12-18). design-language, Opinions.
- **One Export menu per list** (SiloStack: Workspaces list, made a rule on
  Subscriptions, 2026-12-18). design-language, Opinions;
  `ExportActions::menu()` for Filament tables.
- **A list's table runs edge to edge under its tabs** (SiloStack: both lists,
  2026-12-18). design-language, Opinions.

The three list rules were first promoted into SiloStack's own copy of
design-language (2026-12-18), and moved into Starstrux's with the shared
skills (2026-12-19). SiloStack builds the tabs and the page-header Export
menu with its own `<x-list-tabs>` and `<x-export-menu>`.

## Choices

### 2026-12-30 · every product · every form · where a form's buttons go
- Asked: a product's agreement editor kept Cancel and Save at the form's
  end. The maintainer said: "Form buttons should stay in top right on the
  page, or be in modal footer right aligned."
- Chose: a form's buttons go top right in the page header
  (`<x-strux::page-header form="…">`), or in a dialog's
  `<x-strux::modal.footer>`, right-aligned; never at the form's end.
- Then, shown three placements rendered for small forms inside a card (in
  place, in the card header, or a modal), chose the modal: the card's
  header gets a button that opens the form in a `<x-strux::modal>`, Cancel
  and the submit in its footer.
- And, shown three placements for signed-out pages (sign-in, a second
  factor), chose to keep them as they are: one centred card, its submit
  full width under its fields, marked `data-strux-standalone`.
- Applies to: every form, in every product
- Status: promoted → design-language Opinions ("A form's Cancel and Save
  sit in the page header"), `docs/patterns/forms.mdx`, and the design
  lint's `form-buttons-at-end` (2026-12-30)

### 2026-12-29 · a product · an invoice and a month end · Approve's fill
- Asked: under "filled buttons only submit", a product's Approve buttons,
  the actions that approve an invoice and a month end, had gone to
  outline. Shown them rendered, the maintainer asked: "Can we use the
  solid gradient success button like we do with other forms?"
- Chose: Approve is the filled `success` button, as a form's submit is.
  It is the submit of its own small form, the record's approval
  (`type="submit"`, or in a `<form>`), one per form, so the rule holds
- Applies to: an action that approves a record, in every product; not a
  page's main action that only opens a form, which stays outline
- Status: promoted → design-language Opinions ("Filled buttons only
  submit"), `docs/patterns/buttons.mdx` (2026-12-29)

### 2026-12-22 · the Starstrux docs site · every page · the accent
- Asked: once the theme was live, the maintainer asked: "Can we switch the
  docs site to use our blue theme color instead of pink?"
- Chose: the named blue accent (hue 242), Starstrux's own, in place of
  the default purple: links, focus, the current nav row, the icon tiles,
  the home band and the logo, step for step from its light and dark
  ramps. Blue was drawn at purple's lightness, so the contrast figures
  barely moved
- Status: page-specific (the docs site); the package's default accent
  stays purple

### 2026-12-22 · the Starstrux docs site · every page · the page, the reading size, the top bar, the character
- Asked: with the docs live on Mintlify, the maintainer said: "It's a not
  boring on the theme and we could use more text paragraphs line height
  and probably bump font size up 1-2px for readability. The top nav is the
  most dead space. O also want the white background instead of gray." The
  white page was decided; the rest went to sheets, each against today on
  white
- Options: reading, A 14px on 21px · B 15px on 26px · C 16px on 27px ·
  D 16px on 29px (1.8). Top bar, A two rows of 56px and 48px · B two
  rows of 52px and 40px · C one 60px row · D one row with the logomark
  lockup, a version chip and an outline "Get Started". Character, A as is
  · B accent icon tiles on cards and steps, a 2px tab underline · C B and
  the home page's header as an accent-950 band · D B and the logomark as
  the logo and favicon
- Chose: the white page, its cards, code blocks and tables keeping their
  border-base edge; reading D over the recommended C, with h3 raised to
  18px so it doesn't tie the body, callouts at the body's size and cards'
  text at 14px; top bar D with the chip, which a test holds to the newest
  release; character C over the recommended D, the band as a docs-only
  exception to "no accent-filled panels"
- Lesson: on a reading site the person took the airiest leading and the
  boldest accent on offer, where the recommendations leaned to the app's
  density and restraint. The docs aren't the app: their front door may
  carry the brand
- Status: page-specific (the docs site); the band stays out of the app

### 2026-12-21 · a product · every page · the whole-app render and the surface scan
- Asked: after a Starstrux upgrade, the person reviewed all 42 of the
  product's pages rendered, then the fixes mocked before and after. In
  their words: "All pages should be top aligned. Some have extra margin or
  padding they shouldn't have. Some cards or surfaces don't have borders
  like they should." Then: "Update the skills" with what the render taught
- Chose: render every page in both modes before and after any Starstrux
  upgrade, or any change to a shared component or the shell, and show the
  person before it merges; run the surface scan over the same page list to
  gate it
- Lesson: a sheet of every page shows what one page hides, and a script
  catches the 1px edge an eye misses on a sheet of nine. A first scan that
  counted a bottom rule or a transparent outline as an edge missed five
  tables with none
- Status: promoted → optometrist "Whole-app render" (`render-app.sh`,
  `grid-sheet.py`), design-review "The surface scan" (`surface-scan.mjs`)

### 2026-12-21 · a product · mocks and briefs · drawn from tokens, quoted in full
- Asked: on the mocked fix, the person said "Let's keep the table in the
  card so we can do metric and filter cards separately. Make sure that has
  a border." The mock had copied a stat card's shadow onto the table, and
  the table's border vanished. Earlier, "Any page with only a small amount
  of content should be centered both vertically and horizontally and not
  top left corner aligned" reached the builder as "every short page
  centres vertically", and the next review asked for every page top
  aligned
- Chose: a mock draws its frames from the real component's tokens, and its
  edges are zoom-checked in both modes before the person sees it; a brief
  to a builder quotes the person's words and names its scope, and the
  result is checked against those words
- Status: promoted → optometrist (steps 3 and 6), psychologist (step 6),
  component-design (step 2)

### 2026-12-20 · SiloStack · every page · top-aligned, flush edge to edge, tables with their edge
- Asked: the person reviewed all 42 of SiloStack's pages on 0.5.0, then
  the fixes mocked before and after: "All pages should be top aligned.
  Some have extra margin or padding they shouldn't have. Some cards or
  surfaces don't have borders like they should." On the mock: "Let's keep
  the table in the card so we can do metric and filter cards separately.
  Make sure that has a border."
- Chose: no vertical centring on any page; content starts 16px under the
  bar, and `narrow` keeps its 42rem column, centred across only. A flush
  body is the white surface edge to edge, meeting the bar's line and the
  nav panel's edge, not an inset panel 8px in. A Filament table on a
  gutter page is a card (the card's border token, `--border-base`, 8px
  corners, surface, shadow), toolbar inside; metric and filter cards stay
  separate cards above it. Five SiloStack tables had sat on the grey with
  only a bottom rule
- Replaces: "light pages, where a little content sits" (its vertical
  centring) and the flush panel 8px in from "every page, the body's
  surface", both below
- Applies to: every page in the shell, every product
- Status: promoted → `page-body`, `filament.css` (0.5.1)

### 2026-12-20 · SiloStack · every page · the body's surface
- Asked: the person said, "The content area currently has a double
  bordered cards or sections or surfaces and we only need single one,
  [so] each card has its own white bordered area." On 0.3.0 the
  page-body was a white inset panel with a hairline edge, and its cards
  sat on it with edges of their own. Rendered on SiloStack's pages with
  the body's panel and without it
- Chose: "A: Yes, build it". The body draws no surface; each card sits on
  the shell grey with its own edge. A flush body (a list's table edge to
  edge) keeps one panel, so the list still reads as one block. The body's
  16px gutter stays
- Applies to: every page in the shell, every product
- Status: promoted → `page-body` (2026-12-20)

### 2026-12-20 · SiloStack · the shell · the title row's top padding
- Asked: the person said, "The page title area has some extra top padding
  … It looked good before and the border aligned with the left nav." The
  page header, the nav panel and the rail each started 8px down from the
  window (`pt-2`), left from when the body was an inset 8px in
- Chose: drop the 8px from all three, so the title row's line meets the
  nav panel header's (and the rail's logomark row) at 60px, and the two
  44px bars meet at 104px
- Applies to: the shell, every product
- Status: promoted → `page-header`, `app-sidebar.panel`, `app-sidebar.rail`
  (2026-12-20)

### 2026-12-20 · SiloStack · light pages · where a little content sits
- Asked: the person said, "Any page with only a small amount of content
  should be centered both vertically and horizontally and not top left
  corner aligned. We should be able to use a larger card or other visual
  elements to spread things out a bit on lighter weight pages." Rendered
  light pages with their content at the top left, and centred in columns
  of different widths
- Chose: a 42rem card. Every page-body centres content shorter than the
  window, top to bottom (`justify-content: safe center`, so a long page
  stays at the top); a light page opts in to a 42rem column in the middle
  of the width (`page-body narrow`), its layout grids one column. The
  product decides which pages are light
- Applies to: every page-body; `narrow` where the product chooses
- Status: promoted → `page-body`, `narrow`; design-language,
  blade-page-composition (2026-12-20)

### 2026-12-20 · a product · every form · when fields go side by side
- Asked: "Are we prepared for form fields with grid cols or similar for 2
  across, 3 across, cold pan, etc", then "Show me examples for forms".
  Rendered a New Workspace form (two across, three across, a field
  spanning two) in the shell at 1440, 1024 and 820px windows: A today's
  form-grid, columns from a window breakpoint, whose three fields shrank
  to 187px and then 119px beside the nav panel; B columns from the form's
  own width
- Chose: B. Two across from 32rem of form, three from 48rem, four from
  64rem; a field never narrower than about 15rem; `form-grid.span` for a
  field that takes two or three columns
- Applies to: every form, every product
- Status: promoted → `form-grid`, `form-grid.span` (2026-12-20)

### 2026-12-20 · a product · the nav panel's AI tab · prompt cards
- Asked: "Just show connect MCP instructions, and one click prompts for
  common workflows that are formatted like card-radio but have a new
  card-clipboard style that's like code-block." Rendered in the AI tab at
  259px, both modes, four questions: a title above the prompt or the
  prompt alone; the copy icon always or on hover; the prompt in full or
  clamped to 3 lines; code-block's surface or a dark terminal
- Chose: the title above, the copy icon always, code-block's surface.
  For length: "Have an expandable accordion, so we can fit more prompts.
  So the click on the card expands, then show the copy button on the
  prompt. Or have a button group with down arrow to expand or clipboard to
  copy." From both rendered: "A: click the card to open". Then "I want the
  prompt to wrap, not cut off": titles and text wrap
- Applies to: any text a person copies into another tool, every product
- Status: promoted → `card-clipboard` (2026-12-20)

### 2026-12-20 · a product · the accent · the named set
- Asked: "I'm not convinced on the teal primary color hue. I want to
  explore similar colors, with various vibrancies while still staying
  calm." Rounds of rendered pages, then just the rail and nav panel, light
  beside dark: hues across the green-blue range at four strengths; then
  into the blues ("D, but keep going into the blues. Leaning away from the
  greens"), at strengths between round 1's 3 and 4 ("some blues are too
  bright"); then hues 2° and 1° apart. Accepting the info blue nearby: "We
  rarely use the info button, so I'm fine with the clash"
- Then the set: "We want Starstrux to support tenant brand colors, so
  similar to Tailwind, we want a pink/magenta, red, orange, yellow, green,
  teal, blue, violet, purple, gray set of colors, so instead of people
  needing to bring their own hex/okch, they choose the human color, and
  there's a custom palette if they want it." Each colour beside its status
  colour, not on it ("Offset from the status hue"); every colour as strong
  as its hue allows ("Relative", over a cap at the blue's chroma); yellow
  dropped (it had to be olive to carry white text); red darker ("Give me
  darker red options... Everything looks pink here"); gray charcoal in
  light mode, inverted in dark ("Let's do inverted colors in dark mode",
  then brighter, "particularly on gradient button")
- Chose: pink 342, red 10 two steps darker in light mode, orange 41, green
  153, teal 197, blue 242, violet 289, purple 307, gray (charcoal #333333,
  white fills in dark mode); light mode 5/6 of the way from calm to the
  gamut's limit, dark mode 2/3
- Lesson: calm comes from how far toward the gamut's limit a colour goes,
  not a fixed chroma: a cap at the blue's chroma made pink, red and purple
  dusty, and the person chose relative strength. Dark mode wants a step
  less than light mode, where solid fills glow
- Status: promoted → `Theme\Ramp::blend`, `Theme\Branding::LIBRARY`,
  `docs/accents.md` (2026-12-20)

### 2026-12-20 · a product's shell · the nav panel · the current item's tint
- Asked: while choosing a product's accent, rendered side by side as the
  rail and nav panel in both modes: the accent as picked; with calmer
  dark-mode fills; with the current item's background at a 10% accent tint
  instead of 15%; and both together
- Chose: both together, "D: both B and C". The 10% tint is Starstrux's
  for every accent: the current item stays quieter than the accent's solid
  fills (the Actions button, the logo tile), and its accent-700 text rises
  from 5.2:1 to 5.7:1
- Applies to: every nav item and rail icon marked current, every product
- Status: promoted → `sidebar-item.css` (2026-12-20)

### 2026-12-20 · a product · every section's nav panel · the row under its header
- Asked: the person replaced the quick-actions-or-search row, in their
  words: "No more search in left nav. Let's change Quick Actions to
  Actions, then add icon only square buttons for Docs, Bookmark Page (with
  open and filled), API, CLI, AI. Each square button should open a
  dropdown menu with related hyperlinks." From spacing options rendered at
  259px: "Closest to B, but don't compromise on spacing. Get rid of Actions
  text and do icon only without dropdown caret. Make Actions button the
  solid CTA color." Then, for the squares, "B: Like Cancel"
- Then, reviewing that row rendered in the product: "I wonder if those
  buttons should become tabs that change the contents of the left nav,
  instead of dropdown menu", choosing "Tabs that swap the panel"; and "Drop
  the API link button. We will have it in the docs." The strip's look came
  from a mock ("What you've built looks great"), with "This is unique to
  this area so create its own class, don't change the global ones."
  Search: "Search in the panel", with ⌘K. The AI tab: "Open it in their AI
  client". The bookmark: "move the bookmark icon to be over on the page
  sub nav next to the state badge, or at the end of that row."
- Chose: a strip of six tabs, Navigate (the default), Actions (its icon in
  the accent, not a solid button), Search, Docs (with the API reference),
  CLI and AI, each swapping the panel's contents into a list in the
  panel's item style; filling the 44px bar edge to edge in equal cells
  (about 43px at 259px) with 1px dividers, a tint on hover, and the
  selected tab the current item's tint with a 2px accent underline; the
  tab remembered for the session. Search: a field and live, grouped
  results in its panel, ⌘K or Ctrl+K to open it, never a modal. The
  bookmark: a toggle at the right end of the page header's bar
- Applies to: every section's nav panel, every product
- Status: promoted → `app-sidebar.tabs`, `.tab`, `.tab-panel`,
  `.search-panel`, `nav-tabs.css`, `page-header.bookmark` (2026-12-20)

### 2026-12-20 · SiloStack · every form page · where Save and Cancel go
- Asked: the person said, "I want the form save and cancel buttons in the
  page header right side." Rendered on New Workspace, a wizard form, both
  modes: A the title row's right, none at the form's end; B the header and
  the form's end; C the right end of the sections bar; D Save alone, the
  breadcrumb as the way back
- Chose: A. Save stays filled (it submits, by the form's id from outside
  it), Cancel muted outline, not a group
- Applies to: every form page
- Status: promoted → `page-header` `form`, `submitText`, `submitTarget`,
  `cancelHref`, `formActions` (2026-12-20)

### 2026-12-20 · SiloStack · the whole shell · backgrounds and surfaces
- Asked: the person said, "With our color changes, I want the background and
  surfaces to use more neutral and not navy." SiloStack's theme redefined
  the `ink` ramp in baltic blue (hue 242, chroma up to 0.087), so its dark
  mode read navy and its light surfaces bluish. Rendered a workspace page in
  both modes, each option at the same luminance per step: A today; B
  Starstrux's tint at SiloStack's hue (chroma 0.004–0.037); C neutral,
  chroma 0.004; D neutral surfaces with the mid greys still blue
- Chose: C. Built in Starstrux's core ramp too, since its own tint was B's,
  and the brand-theme skill now has themes leave the greys neutral
- Applies to: every product; SiloStack drops its `ink` overrides
- Status: promoted → `theme-tokens.css`, brand-theme (2026-12-20)

### 2026-12-19 · SiloStack · every form field · edge and text colour
- Asked: the person said, "The form field borders and colors are not
  right. They should use the gray colors like what we looked at before with
  card eyebrows. Likely a shade or two darker than card borders." In
  SiloStack's theme the fields' edges were ink-400, a mid baltic blue
  (#6794B6, 3.24:1), and the select's label the teal accent. Rendered a New
  Workspace section, both modes: A today; B edges ink-200, two shades over
  a card's border (1.58:1), text in the eyebrows' ink-600; C the same
  lightness in neutral grey (1.58:1); D neutral grey at today's 3:1, its
  labels, help text and placeholders neutral grey too
- Chose: D. Built with the dark edge at L 0.505 (3.17:1) rather than the
  rendered 0.492, which fell to 2.99:1 on the field
- Applies to: every text field, select, textarea and checkbox, every
  product
- Status: promoted → theme-light.css and theme-dark.css (2026-12-19)

### 2026-12-19 · SiloStack · the palette · green, blue and purple
- Asked: the person shared five screenshots of other apps (a speaker
  identifier, a recording queue, a transcript editor, an Android recorder,
  a Cloudflare projects page) and said, "I want to refine our colors by
  using the green, blue, and purple hues from these screenshots." Their
  colours, in OKLCH: greens 165–193 at chroma about 0.10, blues 254–260 at
  0.12–0.14, purples 297–307 at 0.18, and Cloudflare's button an indigo at
  281. Rendered on a sheet of buttons, status badges, colour chips,
  alerts, a list card and chart bars, in SiloStack's theme, both modes: A
  today's Tailwind ramps; B those hues, calm; C those hues at today's
  chroma; D as B with the indigo as the purple. Each redrew Tailwind's
  ramps with every step at Tailwind's luminance; axe passed all eight
- Chose: B. Emerald and green at 168 (chroma 0.105 at 600), sky and blue
  at 257 (0.135), violet and purple at 303 (0.180); indigo and teal stay
- Applies to: every product: every component, badge, status and chart
  colour that names those ramps. SiloStack's teal accent stays its own
- Status: promoted → `theme-tokens.css` (2026-12-19)

### 2026-12-19 · SiloStack · every page header, every row of buttons · button sizes, groups and fills
- Asked: the person saw a small action beside the header's 38px "…" and
  said, "Anytime two buttons are next to each other, they should be the
  same size. I'd also encourage button groups more often." A render of
  every docblock example and of the rows pages build found three mixes: a
  small action beside the header's "…", a 32px "…" joined to a 38px
  button, a dropdown's 32px trigger beside a 38px button. Starstrux
  rendered four ways to join the header's buttons (separate; tools and the
  "…" joined, the primary apart; tools joined, the "…" apart; the "…" as a
  split button)
- Chose:
  - the person answered the header question with a new direction: "Can we
    move more things to the dot menu? I only want to use the filled buttons
    for form submit buttons." Rendered again: only the "…"; the main action
    and the "…" joined; two actions and the "…"; two icon buttons and the
    "…". Chose the main action and the "…" joined (B), on a list page
    (New Workspace) and a record page (Open App)
  - a confirm dialog's button stays filled (it submits); an empty state's
    call to action is outline (it opens a form)
  - groups for an action and its "…", the choices of one thing, Previous /
    Next, and any related secondary buttons
- Applies to: every page header and every row of buttons, in every product
- Status: promoted → buttons.css "One size per row", `button-group` and
  `dropdown` `size`, `page-header` (one group, outline "…"), the design
  lint's `filled-button`, design-language Opinions (2026-12-19)

### 2026-12-19 · SiloStack · the app shell and every page header · where the header sits
- Asked: SiloStack rendered four placements on its Fleet home and a
  workspace page: A as before, the header inside the inset; B the header on
  the shell, its title row the nav header's height so its line continues
  the nav's, the tabs bordered, the inset 8px below; C the tabs on the
  inset's top edge; D a record's facts on the title's line. Then Starstrux
  rendered the open details at 1440 × 900 and on a 390px phone
- Chose:
  - B, with additions, in the person's words: "B, and we add a quick
    actions dropdown or search bar (case by case basis) in the left nav and
    the border lines up. Every page now gets either tabs or the ID and
    handle/slug code blocks so that bar is part of the information
    architecture."
  - quick actions as a full-width "Quick Actions" button (over a quieter
    "New…" row); search as a field searching the section's records (over a
    command palette trigger)
  - the bar, and the nav row level with it, 44px (over 40px and 48px)
  - with no nav panel, the line runs under the rail's logomark too (over
    starting at the rail's edge)
  - below `md`, the header back inside the inset as before (over the shell
    layout squeezed onto the phone)
  - the inset's gutter 16px (over 24px)
  - while reviewing the options: the rail and panel get back the
    right-edge hairlines the inset canvas took away (2026-12-08), and the
    sync time moves from the facts to the end of the description
- Applies to: every page in `layouts.app`, every section's nav panel
- Status: promoted → `layouts.app` `header` slot, `page-header`,
  `app-sidebar.quick-actions`, `.search` and `.bar`, `page-body` (16px),
  design-language Opinions (2026-12-19)
### 2026-12-19 · SiloStack · every card · a "…" menu at the top right
- Asked: the person set the rule ("Put a three button drop down menu in the
  top right corner of each card … so everything is navigable"), then chose
  each detail from rendered options, on Busiest Stations, Members, a chart
  card and a stat tile, at 348px. It came from the 0.2.1 review, where
  Busiest Stations, a card with an icon tile, had its "Stations" link
  dropped under its description as a lone arrow
- Chose:
  - beside the icons, joined: the most-used action stays an icon button,
    joined to the "…" (over the menu alone, or the two apart)
  - on an icon tile's header, on the title's line, never under the text
    (over centred on the tile, or as before)
  - every card has the menu, with "Copy Link to This Card" at least (over no
    menu, or a disabled one)
  - named "{Card Title} Actions" (over "More for {title}" or "{title} Menu"),
    and every "…" in Starstrux the same way, with the name as a tooltip (over
    cards only)
  - items: where the card leads, then what you can do, then Copy Link, a
    destructive item last (over actions first, or titled groups)
  - a stat tile stays a link and has the "…" too (over the "…" alone, or no
    menu)
  - a card's navigation lives in the menu only (over a footer link as well,
    or the title as a link)
- Applies to: every card, the page header's "…", timeline items' menus,
  describe cards
- Status: promoted → `<x-strux::card.menu>`, design-language Opinions,
  the card reference, `docs/components/card.mdx` (2026-12-19)

### 2026-12-19 · SiloStack · card headers (every card) · icon buttons or text
- Options: the question rendered was the space above a text-button action
  that had wrapped under its title (a Members card's Invite People and
  Export): A 4px (as built) · B 8px · C 12px
- Chose: none of them as asked; the person's answer was to lean on icon
  buttons with tooltips over text, which keeps the action on the title's
  line. Icon buttons, each with a `tooltip` and a matching `aria-label`,
  alone or with a "…" menu. Text only for a card's one call to action
  ("Connect Okta"). C, 12px, was applied for the wraps that remain (a long
  title, a phone), as the recommended option.
- Applies to: every card header
- Status: promoted → design-language Opinions and the card docblocks
  (`docs/components/card.mdx`), Starstrux 0.2.1 (2026-12-19)

### 2026-12-19 · SiloStack · workspace overview's Health card · the header's action
- Options, on the title's-line header: 1 the "Needs Attention" text badge ·
  2 an icon-only badge with a tooltip (hover only: a badge can't take focus) ·
  3 a button group of the status in words as a button and a "…" menu ·
  4 the same group with the status as an icon button. 2 and 3 were the
  person's own suggestions when choosing the header layout
- Chose: 4, a button group of an icon status button (the state's icon in its
  `tone`, with a tooltip naming the state, which opens on keyboard focus
  too) and a "…" menu of the card's actions.
- Applies to: a card whose header shows a status and has actions
- Status: promoted → Starstrux 0.2.1 (`tone` on `button`; `button-group`
  holds a tooltip button and a `dropdown`); design-language Opinions
  (2026-12-19)

### 2026-12-19 · SiloStack · `<x-strux::card.header>` (first in the workspace overview's Health card) · where the action sits
- Options: A under the description (as built: below every header narrower
  than 20rem) · B beside the title and description, as in 0.1.0, moving
  under them only below 16rem · C on the title's line, the description full
  width under both, moving under the title only when it doesn't fit beside
  12rem of title (it wraps by content)
- Chose: C. In the narrow Health card (316px inside), the badge had dropped
  under the description.
- Applies to: every card header with an action; headers with an `icon` are
  unchanged
- Status: promoted → Starstrux 0.2.1, `card.action` (2026-12-19)

### 2026-12-19 · SiloStack · `eyebrow` utility (every uppercase label) · weight and colour
- Options: A 500 in the accent (as built in 0.2.0) · B 600 in the accent (as
  in 0.1.0) · C 600 in the subtle grey
- Chose: C. At 500 the labels read weaker than they had in 0.1.0; the grey
  leaves the accent to links and controls.
- Applies to: stat and field labels, describe-card and sidebar section
  titles, table column headers and filter labels (Filament's too)
- Status: promoted → Starstrux 0.2.1, `eyebrow`; design-language, Type
  (2026-12-19). An accent eyebrow on a page adds `text-primary`.

### 2026-12-19 · SiloStack · `<x-strux::page-header>` (record pages) · when the facts row runs out of room
- Options: A wrap, so the state drops to a row of its own (as built) · B the
  state beside the title · C the state first in the row · D one row that
  never wraps: the sync time truncates and the first ID chip shortens
- Chose: D. The first chip shortens to 7rem, with its full value on hover and
  its copy button still copying all of it. The row breaks only when even that
  doesn't fit, and on a phone.
- Applies to: every record page's header
- Status: promoted → Starstrux 0.2.1, `page-header`; design-language, Type
  (2026-12-19)

### 2026-12-19 · SiloStack · `<x-strux::page-header>` (every page) · the title's size
- Options: A the breadcrumb at 13px (`text-sm`, as built in 0.2.0) · B the
  record's name at 16px, its parents at 13px · C the whole breadcrumb at
  16px · D the parents on a line of their own, the name at 20px under them
- Chose: C, the whole breadcrumb, parents included, at 16px (`text-h1`), so
  a record's name stands out.
- Applies to: every page header
- Status: promoted → Starstrux 0.2.1, `page-header`; design-language, Type
  (2026-12-19)

### 2026-12-18 · SiloStack · /admin/reports/subscriptions (Subscriptions report) · one card per row or a grid
- Options: A one card per row (as built, about two and a half screens) · B
  Revenue full width, the other four two per row, charts stacked inside
  (about one screen)
- Chose: B (recommended). A report reads best when its trends compare at a
  glance.
- Applies to: report pages with several trend cards
- Status: candidate rule, "a report fits one screen: the headline trend full
  width, the rest two per row"

### 2026-12-18 · SiloStack · /admin/revenue/subscriptions (Subscriptions) · how a view's trend card sits
- Options: A figure left, charts stacked · B figure on top, charts side by
  side · C B smaller, with 140px charts
- Chose, in the person's own words: "Let's move these charts to a reports
  namespace instead."
- Result: the list keeps its tabs and table; the trends moved to
  /admin/reports/subscriptions, one card per view, laid out as B (the
  recommendation) until that page had its own pass (the entry above).
- Learned: before tuning how something looks, ask whether it belongs on the
  page at all. A list page is for working the list; charts about it belong in
  a report. (The psychologist's ledger has the verdict.)

### 2026-12-18 · SiloStack · every list (Workspaces, Subscriptions) · inset table or edge to edge
- Options: A inset in the page body (the Workspaces list as built) · B edge to
  edge under the tabs (as the lists had been, and Subscriptions as built)
- Chose: B, and made it a house rule for every list.
- Status: house rule → design-language Opinions

### 2026-12-18 · SiloStack · /admin/workspaces/{workspace} (workspace overview) · how the Health card shows its checks
- Options: A six rows in the main column (as built) · B failing rows only,
  healthy on one line · C a compact list in the right column
- Chose, in the person's own words: "C. Less details (no sentences), badge is
  clickable. All health options should show 3 dot dropdown menu for drill
  down."
- Result: a label and a state badge per check; the badge links to the
  drill-down and carries the reason as its title, shown on hover; a three-dot
  menu on every check.
- Applies to: status lists on record pages
- Status: candidate rule, "a status row is a label, a linked badge and a
  three-dot menu; no sentences" (pairs with the home tiles' three-dot menu)
- Found on render: Starstrux's tooltip widens the page when its hidden text
  is long and near the right edge, so the badges use a native title. Measure
  the page's scroll width on every variant that adds hidden content.

### 2026-12-18 · SiloStack · /admin/{area} (console homes) · a tile's icon and "View" link
- Options: A icon square and "View …" link (as built) · B no link words · C no
  icon · D neither
- Chose, in the person's own words: "Replace icon with three dot dropdown
  menu. Get rid of link and icon below to reclaim screen real estate."
- Result: a three-dot menu top right holds the tile's "View …" link and
  related views, and the bottom link row goes. The whole tile is still the
  link, and All Clear moves beside the count.
- Applies to: clickable stat tiles
- Status: candidate rule, "a clickable tile carries no link row; extra
  destinations go in its three-dot menu"

### 2026-12-18 · SiloStack · /admin/revenue (Revenue home) · how its five tiles sit
- Options: A one grid, 3 + 2 (as built) · B the problem counts, then a "The
  Business" section divider with MRR and cloud cost · C all five in one row ·
  D the other homes' 4-column grid (4 + 1)
- Chose: B. What needs someone comes first. The figures sit apart under their
  own label, in columns that line up with the row above.
- Applies to: pages that mix counts of work with business figures
- Status: candidate rule, "separate what needs someone from what the business
  is doing, with a section divider"

### 2026-12-17 · SiloStack · /admin/{area} (console homes) · how big a tile's count is
- Options: A small, 20px semibold (as built, `stat size="sm"`) · B medium,
  24px bold (`stat`'s default) · C large, 36px bold
- Chose: B. The count is what the tile is for, and it reads at a glance at
  the stat's own default.
- Applies to: count tiles that send someone to a list
- Status: candidate rule, "a count that leads to action uses the stat's
  default size"

### 2026-12-17 · SiloStack · /admin/{area} (console homes) · where the home switcher goes
- Options: A side column (as built) · B tabs under the page header · C tabs
  with each home's needs-attention count · D menu button in the header
- Chose: C. The tiles and charts get the full width back, and an owner sees
  which other area needs them without opening it.
- Applies to: sibling pages of the same kind, where a person switches between
  peers (homes, views of one record)
- Status: page-specific
