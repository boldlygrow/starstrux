---
name: optometrist
description: The eye exam for a page's craftsmanship, in Starstrux or any product built on it. Renders two to four variants of one visual property at a time (page padding, gaps between sections, card padding, grid columns and proportions, table density, heading sizes, widths, alignment, where a header's actions sit), shows them side by side on a contact sheet, and asks the person to choose with an A/B/C/D question, then applies the winner and records the decision in Starstrux's ledger so the next page, in any product, starts from it. Use it whenever someone wants to polish, tune, tighten, "make it feel right", compare layouts, asks "which looks better", "is this spacing right", "try a few versions", says "optometrist" or "eye exam", whenever you're about to put a design choice to the person (options are always rendered, never described), or once the psychologist skill has settled what belongs on a page. Prefer it over guessing at spacing or layout values on your own.
---

# Optometrist

At the optometrist you never describe your eyesight. You look through lens
A, then lens B, and say which is sharper. Layout taste works the same way:
it's hard to put into words and easy to choose between. So don't argue for
spacing values. Render them, put them next to each other, and let the person
choose.

Starstrux already fixes the language: the tokens, the components, the type
scale and the density ([[design-language]]). The exam decides how each page
uses that language, one property at a time, and every choice is written
down in one ledger shared by every product built on Starstrux. Choices that
keep winning become house rules.

This skill is shared by Starstrux and the products built on it. Paths to its
own files are relative to its folder: `.claude/skills/optometrist/` in
Starstrux, and `vendor/boldlygrow/starstrux/.claude/skills/optometrist/` in a
product. Commands write it as `<this skill's folder>`.

## Every option is rendered

Every A/B/C/D design question put to the person comes with its options
rendered side by side, never as text alone: a spacing, a layout, what stays
on a page, where a control lives. That holds for this skill, the
[[psychologist]] and any other skill that asks.

Options chosen from text get reversed once they're seen. In SiloStack, on
Billing Accounts, the person picked one plain-text column in words, then
kept the two badges once both were on screen. On its Deployments tab, two
renders side by side drew out the person's own design, a timeline of
versions, that no text option had offered.

Ways to render options that have worked:

- **Render the real thing.** The product's page, with its theme, fonts and
  seed data, built from the real Starstrux components. Not a drawing of
  them.
- **Patch per option, then revert.** Copy the file first, edit it for one
  option, capture, and restore it from the copy. That goes for the page's
  Blade view, its PHP (a query, a Livewire property) and a Starstrux
  component (in a product, under
  `vendor/boldlygrow/starstrux/resources/views/components/`; the product's
  build scans it, so new classes work). Restore from the copy, not with
  `git checkout`, which also drops the winners already applied.
- **Remove nodes for a "fewer items" option.** `--remove <selector>` on the
  capture script deletes them in the browser before the screenshot, with no
  edit at all.
- **A paused build as option A.** When the page as built sits on an
  unmerged branch, render that build as A.
- **At the width the page lives at.** A full page at 1440 (and 1280 for a
  laptop); a drawer or side column at its own width.
- **Crop to what changes.** `--selector` on the region, so the difference
  reads at contact-sheet zoom.
- **Side by side.** A contact sheet (`scripts/contact-sheet.py`), or, when
  the options are whole components, a private page: a local route you never
  commit that renders each option under its letter.
- **Measure overlap and clipping; don't eyeball them.** Capture each option
  at every width the page meets. The capture script warns when the page
  scrolls sideways (hidden content such as a tooltip counts). For overlap or
  a clipped label, compare the elements' boxes in a short Playwright run.

If part of an option can't be shown (a behaviour, a rule), say so in the
question and render the rest.

## Ground rules

- **One lens at a time.** Change one property per comparison, so the person
  can see what differs and the result can be reused. Work from big to small:
  page structure first, then spacing between sections, then inside cards,
  then type.
- **Option A is always today's page** (or the build as it stands on its
  branch). A choice can only improve on what's there, and "leave it" has to
  be one of the answers.
- **Variants stay inside the design language.** A page only gets layout
  utilities (grid, flex, gap, padding, width, order). If a variant needs a
  colour, radius, shadow or type style, that's a missing component or prop:
  stop and use [[component-design]], then put the fix in Starstrux. Fonts
  are Starstrux's in every product; try others only when the person asks.
- **Light mode for the comparison**, unless the person asks for dark.
  Starstrux components handle dark mode themselves; the result gets one dark
  capture (step 6).
- **Ask with A/B/C/D, every time, rendered.** See "Every option is rendered"
  above and "Ask" below.
- **Read `references/decisions.md` first.** It holds every product's
  choices, each under its product's name. Lenses settled by a house rule
  aren't re-examined unless the person asks. A choice from your own product
  sets your recommendation; one from another product is a strong hint.

## Setup (once per session)

Work in a worktree of the product's own, never in one the merge queue or
another agent uses. `references/setup.md` covers what a product needs
(Playwright, Pillow, a one-click local sign-in), the env file, the database,
the server, and the variables the capture script reads. A product that uses
the whole-app render keeps its page list beside its other design notes (see
"Whole-app render"). Then check:

```bash
curl -s -o /dev/null -w '%{http_code}\n' "$CAPTURE_BASE/up"   # 200
```

Screenshots use Playwright's Chromium (chosen in SiloStack, 2026-12-17:
faster and lighter than Firefox, which renders the same). Run one browser at
a time, from the main session only. Subagents never take screenshots:
parallel browsers have run a machine out of memory.

## The exam

### 1. Know the page

Read the page's brief, if the psychologist has written one. A product keeps
its briefs in its own docs (SiloStack's are in `docs/internal/design/pages/`).
If nobody has decided what belongs on the page, run the [[psychologist]]
first: polishing an element that should go is wasted work. Then find the
Blade view behind the route.

### 2. Baseline

```bash
node <this skill's folder>/scripts/capture.mjs --path /admin --full \
  --out "$SHOTS/admin-baseline.png"
```

(`/admin` stands for the page's path.) `--as "<name>"` signs in as someone
else, such as another seeded person on the development sign-in. Use it when
the page looks different by role. `--selector main` captures one region.
`--width 1280` checks a narrower laptop. `--help` lists the rest.

Look at the baseline yourself first. Name the two or three lenses that would
improve the page most. Start with the biggest.

### 3. Make the variants

Choose the lens from `references/lenses.md`. It lists each one, the values
worth comparing, and Starstrux's default. For each variant:

1. Copy the view, then edit its classes for that variant only.
2. `npm run build`: about a second. Vite's file watcher follows `vendor/`
   too, runs into the machine's file-watch limit and then quietly misses
   edits, so build rather than run `npm run dev`.
3. Capture it to its own file.
4. Restore the view from the copy, so every variant starts from today's
   page.

Make two to four variants. Three is usually right: today's, one step tighter,
one step looser. Use four when there's a genuinely different idea, such as a
layout from a reference. Values come from Tailwind's spacing scale and the
grid, never arbitrary values such as `p-[13px]`.

**A mock is drawn from the real component's tokens.** When a variant is
mocked (CSS injected into the rendered page rather than built in the view),
draw its frames from the component it stands for: a card's edge is
`--border-base` with the card's radius and shadow, never a copy of a
sibling's computed style. A mock that copied a stat card's shadow onto a
table lost the table's border, and the person caught it. Before the sheet
goes to the person, zoom-crop the edges and corners at 2–4× and check they're
visible in both modes.

**References are welcome as a variant.** For a layout question, look at how
Stripe's dashboard and docs, Framer's site, Linear, Vercel, shadcnblocks or
Preline handle the same kind of page. Capture a public page with
`--url https://stripe.com/...`, and say what the idea is. Build the variant
from Starstrux components, not by copying their markup.

### 4. Show the contact sheet

```bash
python3 <this skill's folder>/scripts/contact-sheet.py --out "$SHOTS/sheet.png" \
  --title "Home: gap between the dashboard's sections" \
  "A=$SHOTS/a.png=gap-4 (today)" "B=$SHOTS/b.png=gap-6" "C=$SHOTS/c.png=gap-8"
```

Look at the sheet yourself before sending it. If the variants are too alike
to tell apart at this zoom, crop to the region with `--selector` and make
the steps bigger. A wide, short crop (a row of tiles, a toolbar) is
unreadable side by side: stack it with `--columns 1 --width 1400`. Send it
with `SendUserFile` (`display: "render"`), then ask.

A variant that changes behaviour as well as looks (a menu, a link over a
whole tile, a tab) needs one check the screenshot can't give: open or click
it in a short Playwright run, and make sure it still does what it did.

### 5. Ask

Ask with `AskUserQuestion`:

- **The question stands alone.** Name the page and the lens, say that the
  sheet was just sent, and give what each letter changed. The person may see
  only the dialog.
- **Options carry their letters.** For example "B: gap-6", with one line on
  what it does to the page. Put your recommendation first, with
  "(Recommended)", even when it isn't A.
- **Two to four options,** never more. The person can always type an answer
  of their own.
- **Up to four lenses in one call** are fine, but only when each already has
  its own sheet on screen.

Recommend from the design language, from what this page is for, and from
`references/decisions.md`. Say why in the option's description.

### 6. Apply and record

1. Apply the winner to the view, and build. When someone else builds it
   (another session or an agent), the brief quotes the person's exact words
   and names the scope: which pages, which components. Before showing the
   result, check it against those words. "Any page with only a small amount
   of content should be centered" reached a builder as "every short page
   centres vertically", which also centred pages that weren't light, and the
   person had to correct it.
2. Capture the result once in light and once with `--dark`, to confirm it.
3. Add an entry to `references/decisions.md` (see "The ledger"), with the
   person's reason in their own words if they gave one.
4. Move to the next lens.

Stop when the person says the page is done, or after the lenses you named in
step 2.

### 7. Finish

1. Run the design lint on the view; it must report no errors:
   `python3 <this skill's folder>/../design-review/scripts/design-lint.py <view>`.
2. Run the page's feature tests.
3. Commit the page's changes with the [[pr]] skill. The ledger entries go to
   Starstrux in a pull request of their own (see "The ledger"); link each
   pull request from the other.

## Whole-app render

One page at a time misses what changes everywhere at once. Render every page
of the product, in both modes, and look at them together:

- after every Starstrux upgrade;
- on any change to a shared component or the shell, before and after, shown
  to the person before it merges.

One render of a product's 42 pages caught three problems a page-by-page exam
had missed: short pages centred top to bottom, an inset margin around list
tables, and tables with no edge.

1. **A page list** in the product (it names the product's routes and seeded
   people, so it never goes into Starstrux), one page per line as
   `name|path|person`. `person` is who to sign in as for that page; empty
   means `$CAPTURE_AS`, and `-` means nobody: the page opens signed out, in a
   new browser with no cookies, whatever `$CAPTURE_AS` holds (`sign-in|/login|-`,
   which a signed-in capture would never see, since the app sends a signed-in
   person on). Lines starting with `#` are comments. List every page
   kind once: each list, a record and each of its tabs, each form, settings,
   the empty states that matter, and the pages people see signed out.
2. **Render it** before the change and after, into separate folders:
   ```bash
   bash <this skill's folder>/scripts/render-app.sh pages.txt "$SHOTS/before"
   bash <this skill's folder>/scripts/render-app.sh pages.txt "$SHOTS/after"
   ```
   It captures each page in light and dark through `capture.mjs` (the same
   `CAPTURE_*` variables; `RENDER_MODES`, `RENDER_FULL` and `RENDER_PER_SHEET`
   change what it takes) and tiles the shots into numbered sheets of nine with
   `scripts/grid-sheet.py`, so page 17 is page 17 on every sheet. It exits 1 if
   a page failed to capture. One browser at a time: a few seconds a page. For
   the phone, run it again with `RENDER_WIDTH=390 RENDER_HEIGHT=844` into a
   folder of its own: pages show on phones, so check them there too.
3. **Scan it**: run design-review's surface scan over the same page list (see
   that skill, "The surface scan"). It checks what the eye can miss on a sheet
   of nine: edges, the flush body, the 16px start, the 60px and 104px lines.
4. **Show the person** the before and after sheets, light and dark, with the
   scan's summary, before the change merges.

## Getting better over time

`references/decisions.md` is the skill's memory, shared by every product.
It's how the fifth page starts where the fourth left off, and how a second
product starts where the first left off.

- **Record every choice,** including "kept A". A kept default is evidence
  too.
- **Spot rules.** When the same choice wins for the same kind of element on
  two pages, or in two products, it's a candidate rule. Ask the person
  whether to make it one, as an A/B/C/D question with the rule rendered on
  both pages:
  - a rule in [[design-language]]'s Opinions;
  - a default in a Starstrux component;
  - a new prop;
  - stays page-specific (or product-specific).
- **Promote rules.** Once agreed, a rule goes where it does the most work:
  - into the Starstrux component, as its default, so every page in every
    product gets it for free (a pull request in Starstrux; each product
    gets it when it updates the package);
  - otherwise into [[design-language]].

  Mark the ledger entry "promoted", with where it went. Then stop testing
  that lens on later pages.
- **Promote blocks.** When a chosen layout is a reusable block (a stat strip,
  a list-with-detail, a settings section), propose porting it to Starstrux
  with [[component-design]] (or [[shadcnblocks-port]] if it started from a
  block). Pages then use the block instead of repeating the layout.

## The ledger

`references/decisions.md` is Starstrux's, one ledger for every product. In a
product, read it under `vendor/`, but don't write there: Composer replaces
that copy on the next update. Write entries in a Starstrux checkout
(`boldlygrow/starstrux`) and open them as a pull request there.

Add newest entries at the top of its "Choices". The heading is the date, the
product, the page (its route and name, or the Starstrux component when the
choice was the component's) and the lens:

```markdown
### 2026-12-17 · SiloStack · /admin (console home) · gap between sections
- Options: A gap-4 (today) · B gap-6 · C gap-8
- Chose: B. "The cards stop touching; C wastes the first screen."
- Applies to: dashboard-style pages with several cards
- Status: page-specific | candidate rule | promoted → design-language Opinions (2026-12-20)
```
