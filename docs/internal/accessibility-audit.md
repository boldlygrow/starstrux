# Accessibility: WCAG 2.2 AA audit

> This audit was made on ui-blade, before Starstrux forked from it at
> `b78f4b82`. The apps, issues and commits it names are Provisionr's. The
> findings, their fixes and the rules at the end carry over to Starstrux.

Starstrux's components have to meet WCAG 2.2 Level AA by default, in light and
dark mode (see the WCAG section of `CLAUDE.md`). This page records the audit
of the shared patterns that wks-app and hq-app are built from, what it found,
and what fixed each finding. It ends with how to keep pages clean.

Issue: prd/src/prv-prd-src-ui-blade#1 (L5). Audited 2026-11-24 and
2026-11-25, on ui-blade `4c9450c3` plus this series, wks-app `7536f0c5` (the
27.01 tail) and hq-app `fe3b8cb4`.

## Method

**Automated.** axe-core 4.10 in headless Chrome (puppeteer), on every page
in light mode and then dark mode (the `dark` class toggled on `<html>`), at
1440 × 900:

- wks-app: the 83 routes that render without parameters, plus 44 record pages
  and open dialogs (an Okta group, app and integration; a Google Workspace
  group and integration; a dimension, an attribute, a Directory User and an
  identity; a ruleset, a rule, a policy role; a workspace role, service
  account and user), with nine `x-strux::modal`s opened (Change Mode, Edit
  Dimension, Add Rule, Add User, Create Role, Issue Token, Edit Service,
  Create Abbreviation, Sync Window) and the Directory Users and Attributes
  preview drawers. 127 pages in all, on a scratch database seeded with the
  demo directory.
- hq-app: the twelve signed-in portal pages and the legal pages.
- The runner is `ship-26.12/ui-tools/shot`'s puppeteer with axe; the reports
  (every node, both modes) were kept with the lane's notes.

axe's `target-size` rule (2.5.8) is off by default, so it ran separately on
six pages.

**Keyboard.** A script tabbed through Ops Center, Directory Users, an Okta
group, a ruleset, Workspace Settings and the Tasks board, up to 70 stops
each, recording for every stop whether a focus indicator showed (2.4.7),
whether anything covered the focused element (2.4.11), and whether focus got
stuck (2.1.2). It also listed interactive targets under 24 × 24 px (2.5.8).

**Contrast by computation.** `tests/ChartTokensTest.php` resolves the chart
tokens through the theme files and computes OKLCH to sRGB contrast for both
modes (1.4.11).

**Not done.** Screen-reader passes with VoiceOver (macOS Safari) and NVDA
(Firefox), and a manual review of redundant entry (3.3.7) in the apps'
multi-step flows. Both need a person; see [Still open](#still-open).

## Findings

Severity is axe's impact where axe found it, and ours otherwise. "Fixed in"
names the ui-blade commit (MR) in this series, or the app MR for markup that
belongs to a page.

| # | Criterion | Component or page | What was wrong | Severity | Status | Fixed in |
|---|---|---|---|---|---|---|
| 1 | 4.1.2 Name, Role, Value (axe `aria-valid-attr`) | `x-strux::modal` (every Preline overlay) | Preline 4.2 sets `aria-overlay="true"` on open, which isn't an ARIA attribute. Every open dialog failed. | Critical | Fixed | `fix(modal): replace Preline's aria-overlay with dialog semantics` |
| 2 | 4.1.2 | `x-strux::modal` | A caller's `aria-labelledby` rendered next to the default one, a duplicate attribute. | Minor | Fixed | same |
| 3 | 1.3.1 Info and Relationships (axe `heading-order`) | `x-strux::card.title` | Defaulted to `h3`, so cards under the page header's `h1` skipped `h2` (Devices › Connect, Workspace › Incident). | Moderate | Fixed | `fix(card): default card titles to level 2, …` |
| 4 | 1.3.1 (`heading-order`) | `x-strux::card-empty-state` | Hard-coded `h3`; under a page header it skipped `h2` (Okta group Activity, attribute Members). | Moderate | Fixed | `fix(card-empty-state): …` |
| 5 | 1.3.1 (`heading-order`) | `x-strux::kanban` | Columns `h3` and cards `h4` regardless of where the board sits (Tasks › Board). | Moderate | Fixed | `fix(kanban): …` |
| 6 | 1.3.1 (`page-has-heading-one`) | Filament table-only pages | Filament renders the table heading as `h2`, so a page that is only a table had no `h1`. | Moderate | Fixed: `Table::pageTitle()`; wks-app Recommendations and Snapshots | `fix(filament): give table-only pages a level-1 heading`, wks-app MR |
| 7 | 1.3.1 (`page-has-heading-one`) | wks-app Your Notifications, Access Explorer (4 views), Support | No page header and no `h1`. | Moderate | Fixed in the app | wks-app MR |
| 8 | 4.1.2 (`button-name`, `link-name`) | Filament table skin, clickable cells | A cell with no value rendered an empty `<button>` or `<a>` (Directory Users' Provisioned At, Dimensions). | Critical | Fixed | `fix(filament): name an empty cell that opens the record` |
| 9 | 1.4.11 Non-text Contrast | `x-strux::chart` | Several series and status colours under 3:1 on the chart surface: light chart-3 2.6, chart-6 2.2, chart-8/10 1.6, success 2.5, warning 2.2, info 2.7; dark chart-4/5/7 2.1 to 2.2, chart-8/10 1.6. | Serious | Fixed | `fix(chart): read the chart tokens the themes define` |
| 10 | 1.4.11 | `x-strux::chart` | Colours were read from `--color-chart-*`, which Tailwind doesn't emit for `@theme inline` tokens, so a series drew black in any app without its own bridge. | Serious | Fixed (confirmed in a browser) | same |
| 11 | 2.1.1 Keyboard, CSP | Mobile fallback | Go Back was `onclick="history.back()"`, blocked by the apps' CSP, so it did nothing. | Serious | Fixed | `fix(layout): a Go Back link that works under strict CSP` |
| 12 | 2.4.7 Focus Visible | `x-strux::navs.item` | `focus:outline-hidden` and nothing in its place (Ops Center and Tasks tabs). | Serious | Fixed | `fix(navs): a visible focus ring on nav items` |
| 13 | 2.4.7 | `x-strux::select` toggle | Focus only turned the 1px border accent. | Moderate | Fixed | `fix(select): …` |
| 14 | 2.4.7 | wks-app and hq-app rail Account button | `focus:outline-hidden` and nothing in its place. | Serious | Fixed in the apps | wks-app MR, hq-app MR |
| 15 | 1.4.1 Use of Color (axe `link-in-text-block`) | `x-strux::text-link` in prose | The accent is 1.4:1 against `text-subtle` (light) and 2.8:1 against white text (dark), under 3:1, with no underline at rest. | Serious | Fixed: underlined inside running text | `fix(text-link): underline a link inside running text` |
| 16 | 1.4.1 (`link-in-text-block`) | wks-app Policy overview | A raw `text-foreground` link in a `text-subtle` sentence. | Serious | Fixed in the app | wks-app MR |
| 17 | 1.3.1 (axe `definition-list`) | wks-app Summary categories | `x-strux::stat`s inside a `<dl>`. | Serious | Fixed in the app | wks-app MR |
| 18 | 1.4.3 Contrast (Minimum) | `x-strux::layouts.app` body | No text colour on `<body>`, so text without its own colour class renders the browser's black: 1.0:1 in dark mode (Google Workspace's connect steps, a ruleset's "Rules (1)" heading). The guest, plt, legal and error layouts use `text-fg-1`, which isn't a token. | Serious | Open: in the light-mode design update | Jeff's Starstrux design update |
| 19 | 1.4.3, 1.3.1 (axe `color-contrast`, `landmark-unique`) | `x-strux::layouts.footer` (guest and legal pages) | Two `x-strux::breadcrumb`s both labelled "Breadcrumb", and footer text at 2.7:1 on `bg-slate-950/10` in light mode. | Serious | Open | Follow-up issue |
| 20 | 1.3.1 (`page-has-heading-one`) | hq-app legal DPA page, guest sign-in page | No `h1`. | Moderate | Open (app content) | Follow-up issue |
| 21 | 1.4.4 Resize Text, 1.4.10 Reflow | `x-strux::layouts.app` | Below 744 CSS px (768 until 2026-12-29) the page is replaced by the mobile fallback, which a 1440 px window reaches at 200% zoom. `responsive` pages show the page instead. | Serious | Open | prd/src/prv-prd-src-wks-app#95 (L1) |
| 22 | 2.3.3 Animation from Interactions (AAA, advisory) | `x-strux::modal` | The overlay fades in over 500 ms and ignores `prefers-reduced-motion`; charts already honour it. | Minor | Open | Follow-up |
| 23 | 2.5.8 Target Size (Minimum) (axe `target-size`) | wks-app Ops Center cards | The "CLI and API" `<summary>` toggles were 16 px tall, with neighbours closer than 24 px. | Serious | Fixed in the app | wks-app MR |
| 24 | 4.1.2 (`aria-allowed-attr`) | Change Mode (`card-radio`) | Reported on 26.12 screenshots; not reproduced on the 27.01 base. `card-radio` is a `<button aria-pressed>`, which is allowed. | Critical (26.12) | Not reproduced | |

Third-party pages were seen but are out of scope: the API reference at
`/docs/api` (Scramble's viewer: `aria-required-attr`, landmarks) and the
public docs site that `/docs` redirects to.

## Shared patterns, criterion by criterion

| Pattern | Checked | Result |
|---|---|---|
| Rail, panel, page header and tabs | axe, keyboard | Rail and panels are labelled `<nav>`s; the skip link is first. Tabs fixed (#12). |
| Filament tables and filters | axe, keyboard | Clean after #6 and #8. Sticky column headers never covered a focused control (2.4.11). Sort buttons in column headers are 16 px tall, inside a 32 px header row, so the 2.5.8 spacing exception holds. |
| Slide-overs (describe-sidebar) | axe with the drawer open | Clean. |
| Dialogs | axe with nine modals open | Clean after #1 and #2: `role="dialog"`, `aria-modal="true"`, a name, no `aria-overlay`. |
| Toasts | Source review | The stack is a labelled region with `aria-live="polite"`; errors that need action aren't toasts. |
| Cards | axe | Clean after #3 and #4. |
| Charts | axe, computed contrast, browser | Labelled canvas, sr-only data table, 3:1 series (#9, #10), animation off under reduced motion. |
| Forms (`x-strux::field`) | axe, keyboard | Linked labels and errors; select focus fixed (#13). |
| Badges | axe | Clean in both modes. |
| Kanban | Source review, axe on Tasks › Board | Headings fixed (#5). The drag handle is pointer-only, and a card's menu is where a board puts its "Move to…" item for keyboard users (2.5.7); the Tasks board doesn't drag at all. |
| Keyboard traps (2.1.2) | Keyboard pass | None found. |
| Consistent help (3.2.6) | Source review | Support is in the same place on the rail on every page. |
| Target size (2.5.8) | axe `target-size` (off by default, run on its own) on Ops Center, Directory Users, an Okta group, a ruleset, Workspace Settings and Tasks › Board | One finding, in app markup (#23). |

## Still open

- Rows 18 to 22 above. Row 18 belongs to the light-mode design update; the
  rest are follow-up issues for the roadmap owner, and row 21 is L1.
- **Screen readers.** A VoiceOver (macOS Safari) and NVDA (Firefox) pass over
  the same shared patterns: the rail and panels, a table with filters, a
  drawer, a dialog, a toast, a form with errors, a chart and the Tasks board.
- **Redundant entry (3.3.7).** A review of the apps' multi-step flows
  (onboarding, the rule designer, the connect pages). No shared component
  asks for the same information twice.
- An Accessibility Conformance Report (VPAT 2.5, WCAG edition) is Open
  Question 3 of the issue, for prd/src/prv-prd-src-hq-doc#1 (J3).

## How to keep it clean

For page authors (the `blade-page-composition` skill has the same rules):

- **One `<h1>` per page.** It's the page header's title. A page that is only a
  Filament table calls `->pageTitle()` (or `->rootHeadingLevel(1)`). A page
  with neither needs one, even if visually hidden.
- **Never skip a heading level.** Card titles and empty states are `h2` under
  the page header. Inside a card that has its own title, or inside a dialog,
  pass `as="h3"`, or set `<x-strux::page-body level="3">` once for a body of
  them. The level never changes the look.
- **Name the dialog.** Use `<x-strux::modal.header title="…">`, or give your own
  heading `id="{modal id}-label"`.
- **Don't remove focus.** No `focus:outline-hidden` or `outline-none` without
  the design system's ring in its place: `focus-visible:outline-2
  focus-visible:outline-offset-2 focus-visible:outline-control` for controls,
  `focus:ring-1 focus:ring-control focus:border-control` for fields. In
  Tailwind 4, `outline-hidden` sets `--tw-outline-style: none`, which cancels
  an `outline-2` on the same element.
- **Links in sentences** are `<x-strux::text-link>`, which underlines itself
  inside running text. Don't hand-build a colour-only link.
- **No inline event handlers** (`onclick=`). The CSP blocks them; use a link,
  a form, Alpine or Livewire.
- **Charts** name their colours by token (`chart-primary`, `chart-3`,
  `success`), never by hex, and don't use `chart-1` or `chart-2` for a series.
- **Text gets a colour.** Give text outside a component `text-default` or
  `text-subtle`; don't rely on what the body inherits.
- **Check both modes.** Run axe on the page in light and dark mode before a
  merge request, and tab through it once.
