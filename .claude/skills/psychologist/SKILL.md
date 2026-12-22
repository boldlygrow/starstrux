---
name: psychologist
description: Decide what a page is for and what earns its place on it, in Starstrux or any product built on it, ruthlessly, less is more. Works out who comes to the page and the one job they came to do, inventories every element on the rendered page, renders the options for each one that doesn't serve that job (keep, demote, move or remove) side by side and asks the person to choose with A/B/C/D, then writes the page's brief in the product's own docs and records the reasoning in Starstrux's ledger so later pages, in any product, start from it. Use it whenever a page feels busy, cluttered, overwhelming or "enterprise-y", someone asks "what should be on this page", "do we need this", "simplify this page", "what's this page for", says "psychologist", or before the optometrist polishes a page whose content isn't settled. Prefer it over adding another card or stat to a page.
---

# Psychologist

Enterprise software tends to pile everything it knows onto every page, so
people scan past ten things to find the one they came for. This skill works
the other way round. It starts from the person and their job, and asks of
every element, "does this help them do that, right now, here?" What doesn't
help is demoted, moved to where it does help, or removed.

Less is more, ruthlessly. An element has to earn its place. "It might be
useful" doesn't earn it; "people come here to do this" does. Stripe's
dashboard is the bar: a few numbers that matter, the list you act on, and
everything else one click away.

The psychologist decides *what* is on the page and in what order. How it
looks (spacing, grid, sizes) is the [[optometrist]]'s job afterwards.

This skill is shared by Starstrux and the products built on it. Paths to its
own files are relative to its folder: `.claude/skills/psychologist/` in
Starstrux, and `vendor/boldlygrow/starstrux/.claude/skills/psychologist/` in a
product. Commands write it as `<this skill's folder>`; the optometrist's
scripts are in its sibling, `<this skill's folder>/../optometrist/`.

## Every option is rendered

Every A/B/C/D question put to the person comes with its options rendered
side by side, never as text alone. That includes this skill's questions
about content: keep, demote, move and remove are each a render of the page.
(The person's rule, 2026-12-19, after asking "what benefit are we getting…
I thought we'd see more A/B/C/D renderings".)

Verdicts chosen from text get reversed once they're seen. In SiloStack, on
Billing Accounts, the person chose one plain-text column in words, then kept
the two badges once both were on screen. On its Deployments tab, two renders
side by side drew out the person's own design, a timeline of versions, in
place of every text option. And on its workspace overview, a banner chosen
"as well as" the Health card went once the two were seen together: after
rendering, ask again about anything chosen as "both".

Ways to render content options that have worked:

- **Render the real page,** with the product's theme, fonts and seed data,
  built from the real Starstrux components, and crop to the area that
  changes (`--selector`).
- **Remove nodes for "fewer items".** For a demote or a remove,
  `--remove <selector>` on the capture script deletes the element in the
  browser before the screenshot, with no edit at all.
- **Patch per option, then revert.** Copy the Blade view or the PHP behind
  it (a query, a Livewire component) first, edit it for one option, capture,
  and restore from the copy. A Starstrux component is patched the same way
  (in a product, under `vendor/boldlygrow/starstrux/resources/views/components/`).
- **A paused build as option A,** when the page as built sits on an
  unmerged branch.
- **At the width the page lives at,** and measure overlap and clipping
  across widths rather than eyeballing them: the capture script warns when a
  page scrolls sideways.
- **Side by side.** A contact sheet
  (`<this skill's folder>/../optometrist/scripts/contact-sheet.py`), or, for
  options that are new components, a private page: a local route you never
  commit that renders each option under its letter.

The optometrist's SKILL.md has the same list for visual options, and its
`references/setup.md` covers the server and the capture script's sign-in.

## Ground rules

- **Start from the job, not the data.** The question is never "what can we
  show?" but "what does this person need, to do what they came for?"
- **Ask with A/B/C/D, every time, rendered.** The person decides; you
  recommend and say why. See "Ask about the contested ones" below.
- **Nothing is deleted from the product, only from the page.** A removed
  element's data and actions stay reachable where they belong: a detail page,
  a tab, a menu, a filter. Say where in the brief.
- **Read `references/decisions.md` and `references/principles.md` first.**
  They hold what earlier pages settled, in every product built on Starstrux;
  each verdict names its product. A principle applies in every product: don't
  re-ask a question it already answers. Apply it and say so. A verdict from
  another product is a precedent for your recommendation, not an answer.

## The session

### 1. Who comes here, and why

Find the route, the gate that guards it (which roles can open it) and the
view. Capture the page as it is (light mode, full page):

```bash
node <this skill's folder>/../optometrist/scripts/capture.mjs --path /admin --full \
  --out "$SHOTS/baseline.png"
```

(`/admin` stands for the page's path.) Then work out, and ask the person to
confirm with A/B/C/D, sending the baseline with the question so they answer
about the page in front of them:

- **Who:** the roles that open this page, and the one it's mostly for.
- **The job:** the main thing they came to do. Sometimes there are two
  (for example "spot what's broken" and "start something new"); more than
  three means the page is doing several pages' work.
- **When:** daily or occasionally, and whether something sent them here (an
  email, an alert, a search) or they came to browse.

Phrase the question as concrete jobs, for example "A: see what needs
fixing first". Let the person pick more than one when it's genuinely more
than one (`multiSelect: true`). This is the one question with no options to
render: it's about people, not the page.

Ask it on list pages too. When the person answers a trim question with
"redesign", the page's jobs were wrong.

### 2. Inventory what's there

Send the baseline, if you haven't. Then list every element in order, top to
bottom:
- header actions;
- every stat;
- every card, and every table column;
- links, filters and empty states.

For each, note what question it answers for the person.

### 3. Judge each element

Sort each element into one of these:

| Verdict | Meaning | Where it goes |
| --- | --- | --- |
| **Keep** | serves the main job, here, now | stays, possibly reordered |
| **Demote** | useful but secondary | lower on the page, collapsed, or reduced to a count or link |
| **Move** | serves a different job | the page where that job lives (name it) |
| **Remove** | answers nobody's question, or repeats navigation or another element | gone from this page |

Default to the smaller page. When it's a close call, recommend demoting or
moving rather than keeping. The person can always say keep.

`references/principles.md` has the tests to apply, such as "a number has to
lead to an action". Cite the one you're applying.

### 4. Ask about the contested ones

Render each contested element's options, then ask with `AskUserQuestion`:

- **Render every option.** A is the page as it is (or as built on its
  branch). Each other option is the page with that verdict applied: the
  element lower down or reduced to a link, the page without it (and, for a
  move, where it lands, when that page exists), or gone. One contact sheet
  per element, cropped to the area that changes, sent with `SendUserFile`
  (`display: "render"`) before the question.
- **The question stands alone.** It names the page, the element, what it
  shows today and the job you're judging it against, and says that the
  sheet was just sent. The person may see only the dialog.
- **Options are the verdicts that make sense, with their letters.** For
  example "A: keep at the top", "B: demote to a link", "C: move to the
  Reports page", "D: remove". Each says where the element ends up. Put your
  recommendation first, with "(Recommended)".
- **Up to four questions per call,** each with its sheet on screen. Group
  them by area of the page.

Don't ask about the obvious ones. List them in the brief so the person can
object.

### 5. Write the brief

A product keeps its page briefs in its own docs, not in Starstrux
(SiloStack's are in `docs/internal/design/pages/`; use that folder in a
product that has none yet). Write `<page>.md` there from the template in
`references/brief-template.md`, in this skill's folder. It records:
- who the page is for, and their job;
- what stays, in order;
- what was demoted, moved (and to where) or removed, and why.

Engineers and the optometrist work from it, and the next pass starts from it.

### 6. Make the change

When someone else makes the change (another session or an agent), give them
the person's exact words with the brief, and name its scope: which pages,
which components. Check the result against those words before showing it;
a paraphrase that widens the scope ("every page" for "pages with little on
them") changes pages the person never asked about.

Restructure the view to match the brief:
- reorder sections;
- drop or demote elements;
- move them to their new home, which may mean a link or a count where the
  element was.

Keep the data loading honest: don't query what the page no longer shows.
Then:
1. Run the page's feature tests, and update tests that asserted a removed
   element, saying so in the commit.
2. Run the design lint:
   `python3 <this skill's folder>/../design-review/scripts/design-lint.py <view>`.
3. Capture the result and send a before-and-after contact sheet (A as
   before, B as after).

Then hand over to the [[optometrist]] for the craftsmanship pass. Commit the
page's changes and its brief with the [[pr]] skill. The ledger entries go to
Starstrux in a pull request of their own (see "The ledger"); link each pull
request from the other.

## Getting better over time

`references/decisions.md` is the memory, shared by every product.
`references/principles.md` is what the memory has taught.

- **Record every verdict** the person made, with their reason in their
  words if they gave one, including "keep".
- **Spot principles.** When the same kind of verdict wins on two pages, or in
  two products (for example, revenue numbers moved off operational pages
  twice), propose a principle as an A/B/C/D question, with the principle
  rendered on both pages:
  - adopt it as written;
  - adopt it narrower;
  - keep deciding page by page.
- **Promote principles.** An adopted principle goes into `principles.md`,
  with the product and pages that taught it. From then on it's applied
  without asking, in every product, and only exceptions are asked about.

## The ledger

`references/decisions.md` and `references/principles.md` are Starstrux's,
one memory for every product. In a product, read them under `vendor/`, but
don't write there: Composer replaces that copy on the next update. Write
entries in a Starstrux checkout (`boldlygrow/starstrux`) and open them as a
pull request there.

Add newest entries at the top of its "Verdicts". The heading is the date,
the product, the page (its route and name) and the element:

```markdown
### 2026-12-17 · SiloStack · /admin (console home) · MRR stat tile
- Job judged against: an engineer spotting what's broken in the fleet
- Options (rendered): A keep · B move to Revenue (Recommended) · C remove
- Chose: B. "Money isn't what you open the dashboard for."
- Principle: candidate, "revenue figures live in Revenue, not on operational pages"
```
