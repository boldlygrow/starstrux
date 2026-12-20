---
name: ui-copy
description: The product voice and microcopy rules for Boldly Grow's products. Covers button and link labels, titles, empty states, errors, warnings, disabled-state reasons, toasts, confirmations, help text, tooltips, badges, numbers, dates and capitalisation. Use it whenever you write or edit any user-facing string in a Blade view, Livewire component, Filament table (headings, empty states, notifications, action labels) or component docblock example, including placeholder copy in mockups. Use it too when someone asks to "word this", "write the error message" or "what should the button say".
---

# UI copy

Write like a careful operator explaining something to a colleague: **plain,
specific, calm.** The people reading run their customers' environments and
accounts (in SiloStack: workspaces, their databases, the releases they run)
and are about to act on them. Copy that is vague or alarming makes them hesitate.
Copy that's exact lets them act.

Copy is part of the design, with the same goal as the visuals: one product,
no surprises. Taste lives in [[design-language]].

## Five rules

1. **Specific over general.** Use the real number, the real name and the real
   consequence: "38 workspaces restart", not "this may affect workspaces".
2. **Outcome first, then detail.** "Workspace provisioned. First deploy finished
   in 6 minutes."
3. **Say the fix.** Every error and every disabled control tells the user
   what to do or what unblocks it.
4. **Calm.** No exclamation marks, no alarm words, no jokes and no emoji. A
   failed deploy is reported, not dramatised.
5. **Accountable.** Say what the product did and will do ("Redshirt deletes
   the trial's database 7 days after it expires"). Never blame the user ("You
   entered an invalid…").

## Patterns

| Message | Pattern | Example |
|---|---|---|
| Button | Verb + object | "Export CSV", "Suspend Workspace", "Provision & Start First Deploy" |
| Button that needs more input | Verb + object + `…` | "Move to…", "Assign Owner…" |
| Confirm button | Repeats the verb from the title | Title "Delete Workspace?", button "Delete" |
| Link | Where it goes | "View All Workspaces", "Setup Guide" (inside a sentence, a link keeps the sentence's case) |
| Empty, no data yet | What appears here + how to get it | "Workspaces appear here once a customer redeems a trial link." |
| Empty, filtered | Say it's the filter | "No records found that match your filters or search criteria." |
| Error you can fix | What happened + the fix | "Token must be at least 32 characters." |
| Error you can't fix | What happened + what still worked + what happens next | "The deploy failed 4 times: the station's Cloud Run quota is reached (100 of 100). The other 12 workspaces were updated." |
| Warning | What will happen + when | "Acme Corp's trial expires in 9 days." |
| Disabled reason (tooltip) | Why + what unblocks it | "A deploy is already running (started 4 minutes ago)." |
| Success toast | Past-tense outcome, 2–3 words | "Settings Saved", "Deploy Started" |
| Confirmation modal body | The consequence, in numbers | "38 workspaces move to release 4.2.0. Each database is backed up first." |
| Help text under a field | One sentence about the consequence | "Workspaces on this plan get a dedicated database." |
| Placeholder | An example value, never the label | "e.g. acme-prod" |
| Next-step note by a primary action | What happens when you click | "The first deploy creates the silo's project and database and takes about 10 minutes. Nothing changes for the customer until you switch traffic." |

## Bad → good

| Bad | Good | Why |
|---|---|---|
| "Error!" | "Redshirt can't reach the station's Google Cloud project. Check the service account still has the Owner role." | Says what and how to fix |
| "Invalid input" | "Use lowercase letters, numbers and dashes, like acme-prod." | The fix, with an example |
| "Are you sure?" / "OK" | "Delete 14 Expired Trials?" / "Delete Trials" | Names the action and the scope |
| "No data" | "No releases yet. Push an image tag to the app's registry to create one." | Why it's empty, and what to do |
| "Something went wrong" | "The export timed out. Narrow the filters and try again." | Specific cause, specific fix |
| "Click here to learn more" | "Read the Blueprint Setup Guide" | Link text says where it goes |
| "Success!" | "Release Promoted" | Calm, past tense, names the thing |
| "This may take a while" | "About 10 minutes for 38 workspaces" | A real estimate |
| "Workspaces will be affected" | "6 workspaces lose their custom domain" | Count + consequence |
| "Last updated: 10/13/26 3:20 PM" | "Last deployed 2026-10-13 15:20 UTC" | Unambiguous date, UTC |

## Capitalisation

Decided 2026-11-11:

- **Title Case** for everything that names or labels: navigation items; page,
  card, section and modal titles; tab labels; buttons and menu items; form
  labels; table column headers; badges; toast titles ("Trial Workspaces",
  "Export CSV", "Start Monitoring", "Settings Saved"). Short words stay lower
  case unless they come first or last: a, an, and, as, at, but, by, for, in,
  of, on, or, the, to, via ("Deploy to Production", "Move to…").
- **Sentence case** for everything read as a sentence: descriptions, help
  text, alert and toast bodies, tooltips, empty-state text, errors and
  confirmation bodies.

Older pages may still use sentence case on titles, buttons and labels
("Invite member", "Open app", "Deploy a release"). Bring them to Title Case
when you touch the page.

Write eyebrow labels in normal case in the source; the `eyebrow` utility
uppercases them. Product and vendor names keep their own casing (Redshirt,
Google Cloud, GitHub, Cloud SQL).

## Numbers, dates and names

| Data | Format | Example |
|---|---|---|
| Date | `YYYY-MM-DD` (mono in tables) | `2026-10-14` |
| Date and time | `YYYY-MM-DD HH:MM UTC` | `2026-10-13 11:20 UTC` |
| Relative time | Only where precision doesn't matter, with the exact UTC time available | "Last deployed 4 hours ago" |
| Counts | Thousands separator, real numbers | "1,379 workspaces" |
| Ratios | "*n* of *m*" in prose, `n/m` in tight cells | "2 of 5 stations", `14/16` |
| Percentages | Whole numbers unless decimals matter | "82%" |
| Empty value | An em dash | — |
| Booleans | Words | "On", "Off", "Read only" |

- Write a thing's full name the first time on a page ("Google Cloud
  project"); a short name is fine after that ("project").
- Abbreviations: spell out on first use if an operator might not know it
  ("Cloud SQL instance (database)").
- Use the product's nouns consistently, from its own glossary (its
  `README.md` or `CLAUDE.md` names them).

  Don't swap synonyms on the same screen ("environment" in one place,
  "workspace" in another for the same thing).

## Length and tone by surface

| Surface | Guidance |
|---|---|
| Buttons | Two or three words. Never wrap; if a label needs four words, check the action is right |
| Tooltips | One line, no full stop unless it's a sentence. Never the only place essential information lives |
| Badges | One or two words, a state or type ("Active", "Trial"). Not sentences |
| Card descriptions | One short line: what the card shows or its current state ("Last backup 2026-12-19 02:04 UTC"), not how to use it. Schedules, policies and explanations go in the body |
| Alerts | A title, plus one or two sentences ending with what to do |
| Toasts | Past tense, a few words. Errors that need action aren't toasts: they go in a `card-alert` (or the record's "Needs attention" notices) where the fix is. Don't send a success toast after a partial failure |
| Empty states | Heading (what's missing) + one sentence (why and what next) + one action |
| Confirmations | Title = the question with the object; body = the consequence; buttons = the verb and "Cancel" |

## Filament strings

- `->heading()`: the table's subject in Title Case ("Trial Workspaces").
- `->emptyStateHeading()` / `->emptyStateDescription()`: no data yet, and how
  it arrives. The skin swaps in the filtered-empty sentence for you.
- Action labels: verb + object, with a Phosphor `->icon()`.
- `Notification::make()->title('Settings Saved')->success()`: past tense,
  short, Title Case.
