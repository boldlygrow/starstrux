# Lens chart

The properties to examine, biggest first. Each has Starstrux's default and the
values worth putting next to it. Compare a step tighter and a step looser
first; jump further only if both lose to today.

Where a lens is owned by a component, a winning change goes into that
component in Starstrux ([[component-design]]), never as a class on the page.

## 1. Page structure

| Lens | Default | Compare |
| --- | --- | --- |
| Columns of the page body | one column | two columns (main + side, e.g. `grid-cols-3` with `col-span-2`), `detail-layout` |
| Main / side proportion | — | 2:1, 3:1, fixed side (`grid-cols-[1fr_20rem]`) |
| Order of sections | as written | the order the page's job needs (the psychologist's brief) |
| Content width | full width | `max-w-5xl` / `max-w-6xl` centred, for reading-heavy pages |

## 2. Rhythm between sections

| Lens | Default | Compare |
| --- | --- | --- |
| Gap between sections (`page-body`) | `gap-4` | `gap-3`, `gap-6`, `gap-8` |
| Page gutter (`page-body`) | `p-4` | `p-6`, `p-8` (component-owned: changing it changes every page in every product) |
| Grid gap between cards in a row | `gap-4` | `gap-3`, `gap-6` |
| Grouping | flat list of cards | a labelled section divider (`divider-hr-labeled variant="section"`) between groups |

## 3. Inside a card or block

| Lens | Default | Compare |
| --- | --- | --- |
| Card padding | the card's own (`px-6`, component-owned) | only through a card prop or a Starstrux change |
| Columns inside a card | as written | 2, 3, 4, `auto-fit` (`grid-cols-[repeat(auto-fit,minmax(14rem,1fr))]`) |
| Stat strip | one row of tiles | fewer tiles, tiles grouped by meaning, `stat-cluster`, a single headline number |
| List vs table | table | `list-group`, `stats-table`, cards |
| Table density | 32px rows | the table component's dense or comfortable option |

## 4. Type and alignment (last)

| Lens | Default | Compare |
| --- | --- | --- |
| Heading level of card titles | `h2` from `page-body` | one level down (`level="3"`) when a card nests |
| Number alignment | right in tables | tabular, right-aligned, decimals lined up |
| Truncation | wrap | truncate with a tooltip, fixed column widths |
| Fonts | Libre Franklin for text and titles, Red Hat Mono (Starstrux) | never: they are Starstrux's in every product, and a theme leaves them alone |

## Not lenses

These aren't up for comparison on a page; they're the design language:
colours, radii, shadows, the type scale's sizes, icon set, button styles,
status colours, focus rings. If a page seems to need one changed, that's a
[[design-language]] conversation, not an eye test.

Nor are the house rules at the top of `decisions.md` (the page title, the
facts row, eyebrows, card header actions, a list's tabs, Export menu and
edge-to-edge table). They're settled for every product; re-examine one only
when the person asks.
