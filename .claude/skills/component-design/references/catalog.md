# Component catalog

Every Starstrux component (in `resources/views/components/` of the package,
`vendor/boldlygrow/starstrux/resources/views/components/` in a product, used
as `<x-strux::name>`), grouped by job, with its maturity level. Open the
component's docblock for props. Keep this file in step with the components
index in [[blade-components]]. A product's own components
(`resources/views/components/`, used as `<x-name>`) are listed in its docs,
such as `docs/internal/components.md`, not here.

## Maturity levels

| Level | Meaning | How to use it |
|---|---|---|
| **Core** | Used in the product, or rendered and accessibility-checked in both modes in the design-system sheet or the product prototypes | Use freely |
| **Preliminary** | Built for dashboards, billing and analytics screens, not yet reviewed against this guide | Allowed. Check the result in both modes with axe, and open an issue to promote it, or fix it first |
| **Legacy** | The `alt.blade.php` files (`<x-strux::button.alt>`, `<x-strux::alert.alt>`…, and any `.alt` among a product's own): the pre-token versions, with raw colours | **Never** in new code. Replace them when you touch a page that uses them |

## Catalog

### Actions

| Component | Use it for | Level |
|---|---|---|
| `button` | Every clickable action, or a link styled as one (`as="a"`) | Core |
| `button-group` | Joined segmented buttons (Day / Week / Month) | Core |
| `dropdown` (`.item`, `.title`, `.divider`) | Action menus, including the "…" row menu | Core |
| `dropdown.command`, `dropdown.endpoint` | Developer rows in a menu: a CLI command written out whole with Docs and copy buttons; an API endpoint's title and request with a Docs button and the app's own buttons | Core |
| `text-link` | An inline link in running text, in the accent colour | Core |
| `check-button` | An icon toggle that looks like a button | Preliminary |
| `action-links` | Large tappable action rows | Preliminary |
| `input-submit` | A single-field form with an icon submit button | Preliminary |

### Forms

| Component | Use it for | Level |
|---|---|---|
| `field` (`.group`, `.set`, `.legend`, `.label`, `.title`, `.description`, `.content`, `.error`, `.separator`) | Form layout: label, control, help and error, stacked or side by side | Core |
| `input` (`type="number"` and `type="date"` for numbers and dates), `textarea`, `select` | Text, long text, choosing from a list, numbers, dates | Core |
| `select-search`, `select-scroll`, `select-expect` | Long lists, scrolling to the selection, searching descriptions | Preliminary |
| `checkbox`, `radio`, `switch` | Selection controls | Core |
| `range-slider` | A number picked on a scale, with labelled stops: a native range input, no script | Preliminary |
| `card-radio` | A choice among a few options that each need a description | Core |
| `card-checkbox`, `choice-list`, `tri-toggle`, `file-input`, `searchbox` | Tiles, grouped toggles, three-state settings, files, a search field with results from the server | Preliminary |
| `form-section` (`variant="divider"` stacks numbered sections in one card), `form-grid` (columns by the form's width; `form-grid.span`), `form-control-row`, `form-save-bar`, `form-repeater`, `form-media`, `form-image-picker`, `settings-block`, `settings-row`, `settings-panel` | Form and settings page scaffolds | Preliminary |

### Containers and structure

| Component | Use it for | Level |
|---|---|---|
| `card` (`.header`, `.title`, `.description`, `.menu`, `.subtitle`, `.action`, `.body`, `.footer`, `.link`) | The default container for a region of content. Every card has a `.menu`: the "…" at its top right, holding its navigation and actions | Core |
| `divider-hr-labeled` | A labelled break ("or sign in with"), or with `variant="section"` (and `number`, `badge`, `spacing`) the title of a form or settings section | Core |
| `list-group`, `lists` | Lists of links or rows, and checked feature lists | Core |
| `descriptor-card` | Introducing a feature or next step | Core |
| `card-tabs` | A card with tabs inside it | Preliminary |
| `accordion` (`.item`) | Questions and answers (an FAQ): rows that open and close, one at a time unless `alwaysOpen` | Core |
| `disclosure.script` | The Alpine components behind show and hide (`struxDisclosure`, `struxAccordion`): the accordion, show more, onboarding steps, the subnav toggle. The layout loads it | Core (internal) |

### Feedback and status

| Component | Use it for | Level |
|---|---|---|
| `card-alert` | A persistent notice in the page: info, success, warning, danger, or a neutral note | Core |
| `toast.container` (`Toast::success()`…) | The result of an action the user just took; on any page, and the same look as Filament's notifications | Core |
| `audit-note` | A quiet "auditor's lens" aside next to the control it explains | Core |
| `badge` | Status, type and count labels | Core |
| `progress` (bar, steps, gauge) | How far through something is | Core |
| `loading-spinner` | An area waiting on a result | Core |
| `tooltip`, `popover` | Short help on hover and focus; richer floating detail | Core (tooltip), Preliminary (popover) |
| `stat`, `stat-cluster` | One number with a label; a cluster with one emphasised | Core |
| `success-panel` | A centred confirmation after a flow completes | Preliminary |
| `dismiss.script` | The Alpine component behind close buttons (`struxDismiss`): it hides a card-alert, a badge or the form save bar and moves focus on. The layout loads it | Core (internal) |

### Data display

| Component | Use it for | Level |
|---|---|---|
| **Filament table** (see blade-page-composition: Filament tables) | Any table that filters, sorts, searches, toggles columns or has bulk actions | Core |
| `tables` | A small static table with no table features | Core |
| `kanban` | Status boards: joiner and leaver runs, requests, reviews, tickets | Core |
| `avatar`, `avatar-group` | People and accounts | Core |
| `code-block` | Commands, config and tokens to copy | Core |
| `card-clipboard` | A prompt or other text to copy, as a card that opens (a stack of AI prompts) | Core |
| `code-chip` | One ID or other short value in a mono box with a copy button, 28px like a badge; `prefix` names its column (`id`, `handle`). A record's IDs in the page header's `ids` slot | Core |
| `chart` | Trends and breakdowns on dashboards: line, area, bar, donut (Chart.js, registered by the app) | Core |
| `flow` (`.legend`, `.palette`) | How things connect: conditions into rules into a group, a group into apps, a path through nested groups. A static SVG with a List view as its text alternative, explored or edited on AlpineFlow (registered by the app); `.legend` names each line style in words, `.palette` offers blocks to add to an edit-mode diagram's lanes | Core |
| `member-list` | Workspace members | Core |
| `data-table`, `stats-table`, `team-table` | Dashboard tables: a header with search and filters, rows, stats beside them, pagination | Preliminary. Prefer a Filament table |

### Record details

| Component | Use it for | Level |
|---|---|---|
| `describe-sidebar` | A record's details in a side column or a slide-over drawer (`overlay`): header, sections of label/value rows, "needs attention" notices, rail tabs | Core |
| `describe-card` (`.profile`, `.item`) | A stack of small detail cards in a side column. The card owns its title row: `meta` (an ID chip, a count, badges) and `menu` (a "…" menu) on the right of it, `aside` for a picture beside the details; `.item` takes a `meta` slot after its label and a `menu` slot at the end of its value | Core |
| `card-access-metadata` | One access grant (app, via, status, metadata) | Core |
| `meta-panel`, `profile-pane`, `detail-layout`, `transaction-detail`, `recipient-detail` | A record's detail page or panel: identity, sections of rows, actions | Preliminary |

### Timelines and progress

| Component | Use it for | Level |
|---|---|---|
| `activity-timeline` | History and feeds: what happened, who did it, when (UTC) | Core |
| `progress-timeline` | The live status of an ordered workflow: a joiner run, a sync job | Core |
| `setup-step` | A guided setup page the user works through: connect an identity provider | Core |
| `timeline`, `event-timeline`, `event-log`, `file-upload-progress` | Feeds and progress lists | Preliminary. Prefer `activity-timeline` |

### Navigation and shell

| Component | Use it for | Level |
|---|---|---|
| `layouts.app` | The authenticated shell: rail, section panel, the page's own page header on the shell, then its page-body as the inset (with `layouts.app.mobile-fallback` for small screens). A product wraps it once in its own `<x-layouts.app>`, which fills the rail and nav, and pages use that | Core |
| `layouts.guest`, `layouts.error` | Signed-out pages; error pages (one view per status code) | Core |
| `theme.style` | The publisher's and the organization's colours, as CSS variables over the theme (`config/starstrux.php`). The Starstrux layouts include it; another layout, such as a Filament panel's, includes it in its `<head>` | Core |
| `app-sidebar` (`.rail`, `.panel`, `.group`, `.item`…) | The rail and section panel | Core |
| `app-sidebar.tabs` (`.tab`, `.tab-panel`, `.search-panel`) | The section panel's strip of tabs under its header, swapping the panel: Navigate, Actions, Search, Docs, CLI, AI. `app-sidebar.quick-actions` and `.search` are older | Core |
| `page-header.bookmark` | A page's bookmark toggle, in the page header's `trailing` slot | Core |
| `app-sidebar.quick-actions`, `app-sidebar.search` (older) | The section panel's one row under its header: the section's quick actions, or a search of its records | Core |
| `page-header` (`.tab`) | The page's header band: a breadcrumb title (`crumbs`, or the app's `Breadcrumbs` resolver), description, its main action joined to a "{Title} Actions" `…` menu, and a row of link tabs for its views (a list's saved views too, with counts), with the record's dates (`meta`), IDs (code chips in `ids`) and state badge (`status` + `statusLabel`) at the tabs row's right end (under the title without tabs) | Core |
| `page-body` | Everything under the header band: the 16px page gutter and the default gap between sections | Core |
| `navs` | Page-to-page links, as pills or a `bar-underline` strip | Core |
| `tabs` | Switching panels within one page | Core |
| `breadcrumb`, `pagination` | Location; paging outside Filament | Core |
| `crumb-trail` | A title written as its breadcrumb inside a heading: the parents as text links, then the page. `page-header` renders it in its `<h1>`; pages pass `crumbs` to the header instead | Core (internal) |
| `sidebar`, `sidebar-icon` | The rows and icon buttons `app-sidebar` renders. Use `app-sidebar` rather than these directly | Core (internal) |
| `page-tabs`, `subnav`, `mega-menu`, `sidebar-primary`, `org-switcher`, `org-list` | Other navigation patterns: page tabs with values, sub-navigation, mega menus, organization switching | Preliminary |

### Overlays

| Component | Use it for | Level |
|---|---|---|
| `modal` | Confirmations and short focused forms | Core |
| `overlay.script` | The dialog engine (`struxDialog`, `struxCollapsible`, `struxMinify`) behind the modal, the drawers and the profile pane, and the `data-strux-open` triggers. The layout loads it | Core (internal) |
| `describe-sidebar` with `overlay` | A record opened from a list or board without leaving it | Core |
| `RecordActions::preview()` (Filament) | A row's preview drawer from a Filament table: the record's details, with View {Record} and Copy Link beside its close button | Core |
| `drawer-tools` | View {Record}, Copy Link and Download icon buttons beside a drawer's close button; the preview action adds it | Core |

### Empty states

| Component | Use it for | Level |
|---|---|---|
| `card-empty-state` | Nothing to show inside a card: what will appear, and how to make it appear | Core |
| `empty-state` | The same, standing on its own | Core |
| A Filament table's own empty state | Empty tables (see blade-page-composition: Filament tables) | Core |
| `empty-stat`, `empty-data`, `empty-actions`, `empty-illustration` | Zero-state KPIs, charts, "get started" strips, large illustrated states | Preliminary |

### Product-specific and marketing

`wizard` (the onboarding flow, Core), `video-embed` (Core), `logo` and
`logomark` (Core), plus `video-card`, `welcome-header`, `integration-card`,
`connection-card`, `onboarding`, `marketshare-card`, `location-card`,
`project-card`, `projects-card`, `talent-card` and `editor-layout` (all
Preliminary).

## Choosing between similar components

| You need to… | Use | Not |
|---|---|---|
| Show a table users filter, sort or search | A Filament table | `tables`, `data-table` |
| Show a short fixed table (five rows of settings) | `tables` | A Filament table |
| Show what happened to a record | `activity-timeline` | `timeline`, `event-log` |
| Show how records connect (conditions into rules, a group into apps) | `flow` | An image or a hand-drawn SVG |
| Show where an automated run is up to | `progress-timeline` | A hand-built list of steps |
| Walk an admin through setting something up | `setup-step` | `progress-timeline` |
| Show progress through a short setup | `onboarding.progress` | `setup-step` |
| Show a record's details beside a list | `describe-sidebar` | A hand-built aside |
| Preview a Filament table's row without leaving the list | `RecordActions::preview()`, made the row's click with `->recordAction('preview')` | A slide-over of the app's own |
| Show an ID someone will copy | `code-chip` (in a page header, its `ids` slot) | Mono text with no copy button |
| Tell the user something about the whole page | `card-alert` at the top of the content | A toast |
| Confirm an action just happened | A toast: `Toast::success()` before a redirect, the `strux-toast` event on the page, or Filament's `Notification` on a Filament page | `card-alert`, a flash success notice (the older pattern) |
| Show an enum's state | The product's state badge component, or on a record's page header `status` from the enum's `getTone()` | A `badge` with a hand-picked colour |
| Export a list | One Export menu: `ExportActions::menu()` in a Filament table's header band | A button per format (`ExportActions::make()`) |
| Explain a control in context | `audit-note` or `field.description` | `card-alert` |
| Explain why something is disabled | The component's `disabledTooltip` | Hidden help text |
| Go to another page | `navs`, `app-sidebar`, a link | `tabs` |
| Switch between a record's views, each its own URL | `page-header.tab` in the page header | `tabs` |
| Switch between a list's saved views (Needs Attention, Past Due) | `page-header.tab` with its count as `badge`, each view its own URL | Side-nav links, filter chips |
| Switch views within one page | `tabs` | `navs` |
