# Psychologist ledger

Every verdict the person made, in every product built on Starstrux, newest
first. Read it before a session. When the same kind of verdict wins on two
pages, or in two products, propose a principle for `principles.md` (see
SKILL.md, "Getting better over time").

Each heading is the date, the **product**, the page (its route and name) and
the element. A verdict from your own product sets your recommendation; one
from another product is a precedent, not an answer.

Write entries in a Starstrux checkout, never in a product's `vendor/` copy
(SKILL.md, "The ledger").

## Verdicts

### 2026-12-20 · SiloStack · security settings · what a setting's nested card holds
- Asked: each of SiloStack's security settings had a nested card with
  text on its left. In the person's words: "On security settings, use a
  badge to indicate state, then just have an action button. The left text
  in that nested card isn't needed."
- Chose: the nested card shows only the setting's state, as a badge, and
  its action button. Relayed by SiloStack's session.
- Lesson: inside a setting's nested card, only the state and the action
  earn their place.
- Principle: candidate, "a settings row shows its state and its action,
  nothing else".

### 2026-12-20 · SiloStack · consent page · how its permissions are grouped
- Chose: the consent page groups the permissions it asks for under an
  uppercase label (an eyebrow) per category, rather than one long list.
  Relayed by SiloStack's session without a rendered comparison.
- Lesson: a long list someone has to approve is read by category; the
  eyebrow names each one.

### 2026-12-20 · SiloStack · every card header · where a card's state and facts go
- Asked: with the "…" menu holding the header's right side (0.2.3),
  SiloStack had put state badges inside card titles, at the title's size,
  which looked broken. Rendered on SiloStack's cards: a small badge beside
  the title, centred on its line; the badge inside the title at full size;
  a small badge leading the description; a dot and word leading the
  description. The person first chose the small badge beside the title,
  then moved it, in their words: "I want to move the state badges to be on
  the right side before the action buttons, still in the title row."
- Then, over rendered options for a state with somewhere to go (a small
  badge; a see-through button joined to the "…"; a see-through button on
  its own), the person asked, "I wonder if state badges should become
  buttons. We have solid buttons, but maybe we need the badge style
  transparent button colors too where they are useful?", and chose the
  see-through button on its own
- Chose: the state at the right of the title row, just before the card's
  actions and "…", icon-tile headers too: a small badge when it has
  nowhere to go, a soft button in its badge's colours, on its own, when it
  has somewhere to go (Not Verified opens the verify step, Paused opens
  Resume). More small badges go before it, in order. And a
  fact that isn't a state goes in the description line, not a badge: the
  Silo card's "Isolation 3 of 4" now reads "Cloud Run + dedicated SQL ·
  Isolation 3 of 4"
- Lesson: a card's state reads with its controls, at the edge the eye
  checks for what the card needs; a fact is part of what the card says
  about itself. SiloStack's review also found about 30 descriptions that
  wrap, which the one-short-line rule already forbids
- Status: house rule → the `{tone}-soft` button variants, `card.menu`
  `status`, `statusLabel`, `statusHref`, `statusButton` and `badges`, the
  lint's `card-title-badge` and `card-description`, design-language

### 2026-12-19 · SiloStack · create forms · what the bar under the title holds
- Options (rendered on SiloStack's create forms, with the page header on
  the shell): A the form's sections as anchor tabs in the bar; C no bar,
  the inset under the title row; and others
- Chose, in the person's own words: "A, with C for simpler pages. We can
  call it a wizard form or simple form."
- Lesson: a form with several sections earns a map of them where the page's
  views would be; a one-section form has nothing to map, and an empty bar
  says nothing.
- Status: house rule → design-language (forms), blade-page-composition

### 2026-12-19 · SiloStack · plain lists · a bar with nothing to split
- Options (rendered on SiloStack's plain lists): A one "All" tab with the
  list's count; C no bar; and others
- Chose, in the person's own words: "A, but option for C on case by case
  basis."
- Lesson: the bar names what the list holds and how many, even before
  there's anything to filter; a list may drop it when it earns nothing
  there, with the reason on its brief.
- Status: house rule → design-language, blade-page-composition

### 2026-12-19 · SiloStack · every page header · what shows beside the "…"
- Options (rendered): every action in the "…"; the page's main action and
  the "…"; two actions and the "…"; two icon buttons and the "…"
- Chose: the main action and the "…", after the person's own words: "Can we
  move more things to the dot menu? I only want to use the filled buttons
  for form submit buttons."
- Lesson: a page shows the one thing it's for and hides the rest one click
  away, and a filled button means "this sends what you've entered", so it
  appears only where something is entered.
- Status: house rule → design-language, Opinions

### 2026-12-19 · SiloStack · every page and every section's nav · what the bar under the title holds
- Asked: with the page header moved onto the shell (see the optometrist's
  ledger), whether the bar under the title is decoration or part of the
  page
- Chose, in the person's own words: "Every page now gets either tabs or the
  ID and handle/slug code blocks so that bar is part of the information
  architecture." And the nav panel gets "a quick actions dropdown or search
  bar (case by case basis)".
- Lesson: a page says what it is in two places, the title (where you are)
  and the bar (which record, or which view of it). A section's nav says what
  you came to do there, its quick actions, or how you find what you came
  for, its search.
- Status: house rule → design-language, Opinions

### 2026-12-19 · SiloStack · every question (both skills) · options in words or rendered
- The person asked, "what benefit are we getting… I thought we'd see more
  A/B/C/D renderings", then chose: every question, content or look, comes
  with rendered A/B/C/D variants; no text-only options.
- Evidence: on Billing Accounts the person picked one Collection column in
  text, then the two badges once rendered. On the Deployments tab the text
  options gave way to the person's own design, a timeline of versions, once
  two renders were side by side. (Both entries below.)
- Mock techniques that worked: temporary Blade and PHP edits, restored from
  copies; removing DOM nodes in the browser for "fewer items" options;
  rendering a paused build as option A; cropping to the area that changes.
- Status: house rule → "Every option is rendered" in this skill and the
  optometrist; also in [[design-language]] and [[design-review]]

### 2026-12-19 · SiloStack · card descriptions (every card; first the Backups card) · what the description says
- Chose, from rendered options: a card's description is one short line, what
  the card shows or its current state ("Last backup 2026-12-19 02:04 UTC").
  Schedules, policies and explanations go in the body.
- Options: the Backups card as built (its schedule as the description, its
  last run in the body) · flipped (its last run, "Last backup 2026-12-19
  02:04 UTC", as the description, the schedule in the body). The person
  chose flipped, and asked for it as a rule.
- Status: promoted → design-language Opinions and the card docblocks
  (`docs/components/card.mdx`, Starstrux 0.2.1); `principles.md`, learned 1
  (2026-12-19)

### 2026-12-19 · SiloStack · /admin/workspaces/{workspace}/deployments (Deployments tab) · its design, rendered
- Once two renders were side by side, the person replaced the text options
  (the entry further down) with their own design:
  - every version in one activity timeline, each with a state badge
    (Current, Deployed, Ready to Deploy, Outdated) and the time that
    matters;
  - only the latest version of each pre-release channel;
  - a three-dot menu per version (changelog, deploy log, events since the
    deploy), in the version's timeline node.
- Replaces the brief's one line plus a history table.
- Promoted: the menu in a timeline node → Starstrux 0.2.0,
  `activity-timeline.item`'s `menu` slot.
- Learned: renders draw out designs that no text option offers.

### 2026-12-19 · SiloStack · /admin/revenue/accounts (Billing Accounts) · contested elements, rendered
- The text pass's questions (the entry further down), rendered side by side.
- Views: four tabs (A), as recommended.
- Provider and Collection: the two badges kept (C), reversing the single
  plain-text Collection column picked in text.
- Account: hidden by default (C), as picked in text.
- Default Method column: removed, as before (the person's unprompted call).
- Learned: a column chosen from a description can lose to what it replaces
  once both are on screen.

### 2026-12-19 · SiloStack · customer portal, a workspace's pages · where the automatic-update controls live
- Options: three placements on the workspace page, rendered, against a tab
  of their own; then, rendered A against B, whether Recent Deployments
  moves with them
- Chose, in the person's own words: "On a different page for Updates." The
  workspace gets an Updates tab (Overview | Updates) holding the
  automatic-update controls and Recent Deployments. Overview is the
  workspace and its subscription, with a one-line automatic-updates summary
  that links to Updates.
- Lesson: settings about what's coming and the history of what happened
  belong together, on one page.

### 2026-12-19 · SiloStack · Rollouts page · where the fleet-wide automatic-updates pause lives
- Options (rendered, A against B): the top of the Rollouts page · Settings
- Chose: the top of the Rollouts page, where staff watch rollouts. Settings
  keeps a card that points there.
- Lesson: an operational switch sits where the people who flip it are
  watching, not in Settings.

### 2026-12-19 · SiloStack · /admin/revenue/accounts (Billing Accounts) · contested elements
- House rules applied without asking: one Export menu, views as tabs,
  edge-to-edge table, and the header's icon and description.
- Views: All, Owed, No Method, Invoiced (recommended).
- Provider and Collection badges: merged into one plain-text Collection
  column (the person chose this over plain text in two columns, the
  recommendation).
- Account ("Main" on nearly every row): hidden by default, still toggleable
  (the person's call; the recommendation was to show it under the
  organization only when it isn't Main).
- Default Method column: removed. In the person's own words, unprompted: "We
  don't need the card number in the table." The No Method tab covers the case
  that needs someone.
- Reversed in part once rendered: the badges came back ("contested elements,
  rendered", above).

### 2026-12-19 · SiloStack · /admin/workspaces/{workspace}/deployments (Deployments tab) · contested elements
- Deploy form: one line saying what's running and what's latest, with the
  latest one click away and "Choose a Release…" in a modal (recommended;
  offered a header button with a modal, or keeping the card).
- Who chip: shown only when a person started the deploy (recommended).
- History: a table instead of a timeline (recommended).
- Principle: candidate, "make the usual action one click, with the facts that
  justify it beside it; put the full form behind it".
- Replaced once rendered by the person's own design ("its design, rendered",
  above).

### 2026-12-18 · SiloStack · /admin/fleet (Fleet home) · its overview cards, once Reports existed
- Offered side by side: A tiles only, the three cards moved to Reports › Fleet
  (recommended) · B keep the cards (as merged).
- Chose: B. The Fleet home stays the fleet overview.
- Refines the principle below: trends over time go to reports, but a live
  snapshot of spread and capacity stays on the home it describes.

### 2026-12-18 · SiloStack · /admin/revenue/subscriptions (Subscriptions, its PR #341 rendered) · its trend cards
- Once they were rendered, the person moved the charts off the list into a
  new Reports namespace (/admin/reports/subscriptions): a week-one verdict
  reversed after rendering, like the overview's banner.
- Principle: candidate, "lists are for working; trends over time go to
  reports".

### 2026-12-18 · SiloStack · /admin/workspaces/{workspace} (workspace overview, its PR #339 rendered) · the problem banner
- Offered: name the most upstream cause, the first in order, or all of them in
  one banner.
- Chose, in the person's own words: "No banner. It's obvious in the card."
- Reverses the earlier choice of "banner and Health card" once both were on
  screen: two places saying the same thing is one too many.
- Learned: after rendering, ask again about anything chosen as "both". Seeing
  the page shows a redundancy that a description of it hides.

### 2026-12-18 · SiloStack · /admin/revenue/subscriptions (Subscriptions) · redesign
- Stat tiles: in the person's own words, "Redesign. We want to see trend over
  time. We want to see new customers to check in with them. See customers in
  renewal. See customers expiring. See failed payments. We should have page nav
  tabs with counts, and then cards or trends under each before the table."
  So: tabs All, New, Renewing, Expiring, Failed Payments, each with a trend
  card over the narrowed table. ARR goes (MRR × 12).
- By Provider card: removed (offered moving it to Billing Accounts).
- Columns: Billing Account and Version hidden by default; "cancels at term end"
  folded into an Ending badge shown only when true (recommended).
- Exports: one Export menu, and promoted to a house rule (the person's call).
- Promoted: "a list's views are tabs with counts", chosen unprompted on the
  Workspaces list and here; now in design-language's Opinions.
- Learned: when the person answers a trim question with "redesign", the page's
  jobs were wrong. Ask the jobs question before the inventory on list pages too.

### 2026-12-18 · SiloStack · /admin/workspaces (Workspaces list) · contested elements
- Exports: one Export menu (recommended), over three buttons.
- Columns: Region and the second lines under Blueprint and Station removed
  (recommended), so the table fits 1440px.
- Status: one Status column, the bay badge toned by health (recommended).
- Side nav "By bay state": in the person's own words, "Can we do tabs above the
  table instead? Page sub nav." The views move to tabs above the table; the
  brief picks All plus the Fleet home's four views, so a tile and its tab match.
- Principle: candidate, "a list's saved views are tabs above it, not side-nav
  links", paired with the homes' choice of tabs for sibling pages.

### 2026-12-18 · SiloStack · /admin/workspaces/{workspace} (workspace overview) · who, jobs, broken state
- Who: everyone who can open the fleet, equally. Jobs: all four (find what's
  wrong, ship a release, answer a customer's question, change its setup).
- So the overview answers each role's first question and the side tabs carry
  each job in full.
- When broken: both a problem banner (what's wrong, since when, the fix) and an
  always-shown Health card, green when fine. (The banner went once rendered:
  see "the problem banner" above.)
- Principle: candidate, "a state badge never stands alone; the page says why".

### 2026-12-18 · SiloStack · /admin/workspaces/{workspace} (workspace overview) · contested elements
- Deploy a release form: moved to the Deployments tab (offered: header button
  and modal, which was recommended; keep inline; Deployments tab).
- Cloud resources table: kept, with health icons added. In the person's own
  words: "Keep the table, add more health check icons." (Recommended was one
  line in the Silo card.) Learned: a table repeating a tab can earn its place
  by adding what the tab's count doesn't say, here health.
- Plan and Subscription: one card, Change Plan in a modal (recommended).
- Recent deployments: removed (recommended); the Health card shows the last one.

### 2026-12-18 · SiloStack · Workspace Plan card · Change Plan (moving a paying workspace to a free plan)
- Options offered: A refuse until the subscription ends · B schedule for renewal ·
  C move now, end now
- Chose, in the person's own words: "Cancel, with card radio options of when to
  downgrade, default end of term (show the date), and a telephone icon with a
  modal of what to tell the customer."
- Elements added: radio cards for when it happens (end of term, the default, with
  its date; now), and a phone icon that opens a talk track for staff on a call.
- Principle: candidate, "where staff act for a customer on a call, give them the
  words to say". A talk-track modal may become a Starstrux block if it recurs.

### 2026-12-18 · SiloStack · Workspace Plan card · re-choosing a waiting plan
- Chose: refuse and explain (as built). Cancelling a waiting move stays its own
  explicit button, so nobody cancels one by accident.

### 2026-12-17 · SiloStack · /admin (console home) · one home per area, with a switcher
- The person's own idea, given instead of the offered options: a home per area at
  `/admin/{area}`, with a switcher in the navigation listing only the areas the
  person can open. Each person lands on the home they used last; a first visit
  picks it from their built-in role.
- Paths: B, `/admin/fleet`, `/admin/revenue`, `/admin/support`, `/admin/sales`. The
  fleet home doubles as the fleet overview, so the three browse charts live under
  its tiles.
- A count of zero: A, keep the tile and show a calm "All clear".
- Principle: candidate, "give each role its own front door rather than one page for
  everyone".

### 2026-12-17 · SiloStack · /admin (console home) · who, job and visits
- Chose: each role sees its own home; all four jobs are primary (fix what's broken,
  the business, starting something, rollouts); people open it rarely, because they
  go straight to their lists.
- Consequence: the home is an entry point, not a destination. It should be quick to
  read and send people on.

### 2026-12-17 · SiloStack · /admin (console home) · shape of the page
- Options: A short role-aware summary · B launch pad · C today's dashboard filtered
  by role · D no home page
- Chose: B, a launch pad. A tile per list, showing the count of what needs attention
  there, linking into the filtered list. No summaries or embedded tables.
- Principle: candidate, "a page people rarely open should hand them on, not hold
  them".

### 2026-12-17 · SiloStack · /admin (console home) · sections by role
- Chose: one section per job:
  - Engineer: the fleet;
  - Billing: revenue;
  - Support: tickets;
  - Sales: the pipeline;
  - Viewer: the fleet, read-only;
  - Owners and admins: every section.

### 2026-12-17 · SiloStack · /admin (console home) · Bays by blueprint, Release spread, Busiest stations
- Options: A move to the Fleet pages (Recommended) · B keep lower for engineers ·
  C remove
- Chose: A. They show how the fleet is spread out, which answers no "what needs me
  now" question.
- Principle: candidate, "browse charts live with the list they describe, not on the
  home".

### 2026-12-17 · SiloStack · /admin (console home) · stat tiles
- Options: A only numbers that lead to action (Recommended) · B all six by role ·
  C none
- Chose: A.
  - Need attention, In progress and Behind latest stay, each linking to its filtered
    list.
  - MRR and cloud cost move to the billing section.
  - The total (Workspaces 42) goes.
- Principle applied: 2 (a number has to lead to an action).
