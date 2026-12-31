# Changelog

All notable changes to `boldlygrow/starstrux`, Boldly Grow's UI library for Blade, are documented in this file. The format follows [Keep a Changelog 2.0.0](https://keepachangelog.com/en/2.0.0/) with semantic versions, and the file is written by hand.

## [Unreleased]

## [0.8.3] - 2026-12-30

### Fixed

- **An app's own phone drawer no longer shows the Navigation Panel button**
  - In an app that fills `topbar` with a drawer of its own and repeats its `<x-strux::app-sidebar.rail>` in it, the rail's nav panel button showed there since 0.8.0. Tapping it opened the layout's drawer over the app's. The button now shows only on the rail in `layouts.app` itself.

## [0.8.2] - 2026-12-30

### Added

- **The design lint checks where a form's buttons are**
  - `form-buttons-at-end` flags a form someone fills in whose submit is inside it, at its end. A form's buttons go top right in the page header (`<x-strux::page-header form="…">`, Cancel and Save outside the form, joined to it by `form`) or, in a dialog, right-aligned in `<x-strux::modal.footer>`. A GET filter form (Show Month, Search) and a form with no field (an Approve, an inline confirmation) pass.
  - **How:** run `design-lint.py` over your views; move each flagged form's buttons as the next two entries say.
- **`data-strux-standalone` marks a standalone page**
  - A signed-out or single-purpose page that is one centred card, such as sign-in, a second factor or a device approval, keeps its submit full width under its fields. Put the attribute on its card, or on the form, and the lint passes it.

### Changed

- **A small form inside a card opens in a modal**
  - Add Task, Log Time, Record Payment and the like: the card's header gets a button that opens the form in a `<x-strux::modal>`, with Cancel and the submit right-aligned in its footer, so at rest the card shows only its content. A card whose form is the page's only job puts its buttons in the page header instead. The design-language rules, the Forms page and the design-review skill say so.

## [0.8.1] - 2026-12-30

### Added

- **The whole-app render can capture phones**
  - The optometrist's `render-app.sh` takes `RENDER_WIDTH` and `RENDER_HEIGHT`: `RENDER_WIDTH=390 RENDER_HEIGHT=844` captures every page in the list at phone width. Pages show on phones since 0.8.0, so the skill now renders them there too.

### Fixed

- **A select built from `<option>` tags lists them on PHP 8.4**
  - On PHP 8.4, a `<x-strux::select>` given its options as `<option>` and `<optgroup>` tags in its slot showed an empty list: nothing to choose, though the form still submitted the native select's value. It relied on a DOM property PHP 8.5 added. A select given `:options`, or a `native` one, was never affected.
- **A Filament list's toolbar fits a phone**
  - Its search box was a fixed 20rem, so with the filter and column buttons the toolbar came to about 400px and the whole page scrolled sideways on a 390px phone. The search now narrows to fit, and keeps its 20rem where there's room.

## [0.8.0] - 2026-12-30

### Breaking

- **Pages show on phones, and `layouts.app` no longer asks for a wider window**
  - Below 744px, `layouts.app` draws a top bar with your logo and a menu button, which opens the rail and the section's nav panel in one drawer. Fill `topbar` to draw your own. On a phone the whole page scrolls, a form's header stays in view with its Save, and spacing is compact while text keeps its size. The narrow-window message, where a page still asks for it, says to turn the device sideways or use a tablet or computer.
  - **Why:** people open the apps on phones and tablets; a page that refused them was the worst answer.
  - **How:** open your busiest pages at 390px. Grids should start at one column (`grid sm:grid-cols-3`, not `grid-cols-3`). To keep a page off small screens, pass `:responsive="false"` to `layouts.app`; a page that fills the `mobile` slot still shows that.
- **The `md` breakpoint is 744px, from 768px**
  - **Why:** an iPad in portrait is 744 to 834px wide; at 768px the smallest of them got the phone layout.
  - **How:** your `md:` utilities follow by themselves. Change any media query of your own written as `48rem` or `768px` that should match to `theme(--breakpoint-md)`.

### Added

- **Tablets, in portrait and landscape**
  - An iPad in portrait gets the app shell, with the section's nav panel as a drawer below 1024px. On a touch screen from 744 to 1279px wide, spacing is 80% of its usual size and text a step smaller; buttons keep their heights, and nothing you press is under 24px. In a touch window under 800px tall, the page header's title row scrolls away and its tabs stay, except on form pages and flush lists.
- **The nav panel can be hidden, on desktops too**
  - With the button under the logomark on `<x-strux::app-sidebar.rail>`; the browser remembers it, and Ctrl+K or Cmd+K brings the panel back. An app with its own rail adds `<x-strux::layouts.app.nav-toggle />` to it; until then its panel stays docked.
- **`data-strux-confirm` marks an inline confirmation**
  - A question asked in place rather than in a dialog: a `card-alert` titled "Send INV-0042?" with the confirm and Cancel under it. The design lint's `filled-button` check then passes the filled confirm inside it, as it passes a dialog's. Put the attribute on the alert, or the element around the buttons; never on a button.
- **A page list can open a page signed out**
  - In the page list the skills' scripts read (`name|path|person`), a person of `-` opens that page signed out, whatever `CAPTURE_AS` holds: `sign-in|/login|-`. The optometrist's `render-app.sh` and design-review's `surface-scan.mjs` honour it, and `capture.mjs` and `surface-scan.mjs` take `--as=-`. An empty person still means `CAPTURE_AS`.

### Changed

- **A narrow page header shows the page's name, its parent and icons**
  - On a title row under 36rem (a phone, or a window under about 900px with the nav panel docked), the header shows the page's own name alone at 16px, and its nearest parent as a link on the line under it; the description and the sync time are hidden there. Its main action shows its icon alone, a 38px square like the "…" beside it, with its words as its accessible name and in a tooltip on hover and keyboard focus. An action without an icon, and a form's Cancel and Save, keep their words at the small size (32px). Wider headers look as before.
  - **How:** give your page headers' `primary` action a `prefix-icon`, so a narrow header can show it.
- **`<x-strux::crumb-trail>` is one row that fills its heading**, not inline text, its parents shortening before the page's own name.
- **The button rules say where an Approve goes**
  - An action that approves a record, such as an invoice or a month end, is the filled `success` button: the submit of its own small form (`type="submit"`, or in a `<form>`), which the lint passes. A page's main action that only opens a form stays outline.
- **Form fields are 16px on an iPhone**, so Safari doesn't zoom the page in when you tap one.
- **`<x-strux::code-chip>` uses role tokens.** It looks as it did in both modes, except its check after a copy in dark mode, now the same deeper green as in light mode (4.4:1 on a card, above the 3:1 an icon needs).

### Fixed

- **A page header no longer cuts off the page's own name** ("Customers / Northwind Traders / Platfo…"): the parents shorten first, and on a narrow title row the name stands alone.
- **A record's state badge is never cut** when the tabs row is tight, such as at 1024px with the nav panel docked ("ive"). The state, other badges and bookmark always show whole; the IDs give way first, then the tabs scroll. On a phone the row wraps and they take a row of their own. An ID never shows as a sliver: under 20rem of room only the first shows, shortened, and under 7rem none.
- **A desktop window zoomed to 200% shows the page**, not a message asking for a wider window.
- **Screen readers no longer announce the docked navigation as a dialog.**
- **A tap no longer opens a tooltip or a hover popover**, which could make Safari on iPhone and iPad hold the click back.
- **The select's docs say what `id` names in each form**: by default the button, with the hidden `<select>` as `{id}-value`; with `native`, the `<select>` itself. Nothing renders differently.

## [0.7.0] - 2026-12-28

### Breaking

- **Text and titles are set in Libre Franklin**
  - `--font-sans` is Libre Franklin, in place of Inter, and `--font-heading` is `var(--font-sans)`, in place of Geist, so titles are Libre Franklin at 600. Red Hat Mono stays for code and IDs, and Red Hat Display for marketing pages. Every weight is still 400 or above.
  - Text takes 0.015rem more letter-spacing than the face's default, through a new `--tracking-text` token that `body` sets. Red Hat Mono keeps its own spacing: `font-mono`, Filament's `fi-font-mono` and `code`, `kbd`, `samp` and `pre` set `letter-spacing: normal`.
  - With that spacing a sentence comes out about 1% wider than in Inter, so text in a table, a button or a tab can wrap at a different word.
  - **Why:** one face for text and titles reads as one voice. Geist's wider, rounder titles stood apart from the text under them, and an app loads one family fewer.
  - **How:** in `config/google-fonts.php`, set `default` to `https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@400..700&display=swap` (`docs/installation.mdx`, Fonts), and run `php artisan google-fonts:fetch` again wherever you prefetch fonts, such as a Docker build. Until you do, text and titles fall back to the system sans. Render your busiest pages before and after you update. To keep Geist titles, set `--font-heading` in your app's own `@theme` and load Geist beside Libre Franklin. If your app sets its own `--font-sans`, set `--tracking-text: normal` beside it, so your face keeps its own spacing.

## [0.6.2] - 2026-12-23

### Added

- **One placement for everything that floats**
  - `<x-strux::floating.script>` defines `window.struxPlaceFloating(anchor, floating, options)`, the placement that menus, tooltips, popovers and the select now share. The app layout loads it, and so does each of their scripts, so a layout of your own that includes `<x-strux::dropdown.script />`, `<x-strux::tooltip.script />` or `<x-strux::select.script />` gets it with them.
  - **Why:** three copies of the same placement had drifted apart; one of them caused the select bug fixed below.
- **Documentation**
  - A Diagrams page under Page Patterns, for `<x-strux::flow>`: building a graph with `FlowGraph`, the modes, edit mode with Livewire and `InteractsWithFlow`, setting AlpineFlow up, the CSP rules and accessibility.
  - The Chart page shows how to register Chart.js (`npm install chart.js@4.6.1` and `window.struxChartJs`) and which colours a series takes.
  - An Interactive components page under Contributing, for building a menu, a dialog or a picker the way Starstrux builds its own.
  - Every component page shows the component in light and dark, and the home page shows a whole app page.

### Removed

- **`docs/components.md`**, the hand-written component guide
  - **Why:** the reference generated from each component's docblock (`docs/components/`, and the documentation site) replaced it; the two had started to disagree.
  - **How:** read a component's page in `docs/components/` or on the site, or its docblock.

### Fixed

- **A value a component takes from its parent can be passed to the component itself**
  - Before, `level` on `card.title`, `id` on `modal.header` and the like failed with "Undefined variable", `id` on a tab or tab panel was ignored and drawn twice, and `flush` on `list-group.item` landed on the element. Now the passed value wins over the parent's. `<x-strux::app-sidebar.search-panel id="find">` names its field `find-search`.
- **Screen readers and the keyboard in the nav**
  - A tooltip around a tab (`<x-strux::app-sidebar.tab>`, the describe-sidebar rail) is hidden from screen readers; while open it sat inside the tab list.
  - A minified push-mini sidebar keeps each row's label for screen readers, and a collapsible group's toggle hides with its label instead of staying in the tab order as an empty button.
- **A push-mini sidebar without a `header` gives its minify toggle the top row to itself**
  - It sat over the end of the first row, and once minified over the first row's icon. The first group now starts 36px lower.
- **A select with `placement="top"` or `"bottom"` stays on that side**
  - When its list was taller than the room there, it opened on the other side part of the time. It now stays, capped to the room.
- **An open drawer closes on Escape, and focus never drops to the page body**
  - A describe-sidebar drawer rendered with `open` closes on Escape while focus is inside it. Closing any dialog with nothing to return focus to moves focus to the page's `<main>`.
- **The sidebar `mini` example** names its icon-only items with `aria-label`.

### Security

- **An advisory on openspout blocks `composer update`**
  - Packagist's PKSA-fzw3-cjhk-3239 (openspout's ODS and XLSX readers exhaust memory on a crafted file) covers every openspout version Filament 5.12 allows, so Composer refuses to resolve them. Starstrux's own installs ignore it; an app needs the same.
  - **How:** check that your app doesn't read untrusted ODS or XLSX files with openspout (Filament reads CSV for imports and writes XLSX for exports), then add under `config` in your `composer.json`: `"audit": {"ignore": {"PKSA-fzw3-cjhk-3239": "<your reason>"}}`. Remove it once Filament allows openspout 5.16.1 or newer.

## [0.6.1] - 2026-12-21

### Added

- **The whole-app render, in the optometrist skill**
  - `scripts/render-app.sh <pages.txt> <out>` screenshots every page in a product's page list (`name|path|person`) in light and dark through `capture.mjs`, and `scripts/grid-sheet.py` tiles the shots into numbered sheets of nine.
  - **Why:** one render of a product's 42 pages caught what page-by-page review had missed: short pages centred top to bottom, an inset margin around list tables, and tables with no edge.
  - **How:** keep a page list in your product, and render it before and after a Starstrux upgrade or a change to a shared component or the shell; show the sheets before the change merges (optometrist, "Whole-app render").
- **The surface scan, in the design-review skill**
  - `scripts/surface-scan.mjs --pages pages.txt` loads every page in light and dark and checks that every surface on the shell has an edge, a flush page body runs edge to edge, content starts 16px under the header, and the shell's lines meet at 60px and 104px, to the pixel. It prints JSON and a summary naming what each check measured, and exits 1 on any failure.
  - **Why:** a sheet of screenshots hides a 1px edge; a script doesn't, and it can gate a pull request.

### Changed

- **Data hooks on the shell**
  - The page header's title row and bar, and the nav panel's header, carry `data-slot="page-header-title"`, `page-header-bar` and `sidebar-header`, which the surface scan reads. Markup only.
- **The pr skill's upgrade step**
  - Before 1.0 a new minor version needs the constraint raised (`^0.5` to `^0.6`); a `vendor/boldlygrow/starstrux` cloned from the old SHA-256 repository must be installed again ("mismatched algorithms"); and a release that changes how pages look gets the whole-app render and the surface scan, before and after.

### Fixed

- **A record's row of IDs sat 1px high**
  - On a record page with IDs and no tabs, the row holding the IDs and state ended at 103px, while the bar's line, and the nav panel's, are at 104px.

## [0.6.0] - 2026-12-21

### Breaking

- **The `data-hs-overlay` and `data-hs-accordion-always-open` aliases are gone**
  - `data-hs-overlay="#id"` no longer opens or closes a dialog, and `data-hs-accordion-always-open` no longer keeps an accordion's items open together. Both were Preline's attributes, kept working (the trigger with a console warning) since 0.5.0.
  - **Why:** they were there so products could move off Preline at their own pace; Starstrux no longer carries Preline's names.
  - **How:** open a dialog with `data-strux-open="id"`, or the `strux-open-dialog` event (`$this->dispatch('strux-open-dialog', id: 'id')` from Livewire), and close it with `data-strux-close` inside it. Write `<x-strux::accordion always-open>`. Search your views for `data-hs-`: nothing in Starstrux reads it any more.

### Changed

- **The nav panel's Alpine members are prefixed**
  - `struxNavTabs` and `struxNavSearch`, behind the nav panel's tabs and its Search tab, name every member after themselves: `navTabsSelect`, `navTabsMove`, `navTabsShortcut`, `navSearchQuery` and `navSearchNavigate` replace `select`, `move`, `shortcut`, `search` and `navigate`.
  - **Why:** Alpine merges nested scopes, so a tooltip, menu or select inside a panel could answer a call meant for the tabs.
  - **How:** nothing, if your pages use `<x-strux::app-sidebar.tabs>`, `.tab` and `.search-panel`. Markup of your own that binds the old names takes the new ones.

## [0.5.1] - 2026-12-21

### Changed

- **Every page starts at the top**
  - Content starts 16px under the page header however little there is: `<x-strux::page-body>` no longer centres short content top to bottom. `narrow` keeps its 42rem column, centred across only.
  - **Why:** reviewed on every page of a product, short pages floating in the middle of the window read as misplaced.
- **A flush page body runs edge to edge**
  - `<x-strux::page-body flush>` is one white surface filling the content area, meeting the page header's line and the nav panel's edge, instead of a rounded panel 8px in from each.
  - **Why:** a list's table belongs to the page; the margin around it read as extra padding.
- **A Filament table on a page with a gutter is a card**
  - It takes `<x-strux::card>`'s border, 8px corners, surface and shadow, with its search, filters and columns inside; metric and filter cards go above it as separate cards. In a `flush` body or inside an `<x-strux::card>` it stays square.
  - **Why:** tables on settings pages, record tabs and lists with metric cards sat on the shell grey with only a bottom rule, so they had no edge.
  - **How:** nothing to add. If a page wraps a table in a bordered element of its own to give it an edge, remove the wrapper, or the table shows two.

## [0.5.0] - 2026-12-20

Starstrux's history starts again here, as one commit: earlier commits held code from Preline UI, which Starstrux no longer uses. Releases 0.1.0 to 0.3.0 below were tagged in that earlier history, which is no longer published; their notes stay as a record.

### Breaking

- **Starstrux no longer uses Preline UI**
  - Its menus, dialogs, drawers, tabs, accordions, tooltips, popovers and select are its own Alpine components, loaded by `<x-strux::layouts.app>`, under the strict Content Security Policy and following the WAI-ARIA patterns. Menus, tooltips and select lists open in the browser's top layer, so no container clips them; modals and drawers are native `<dialog>` elements.
  - **How:** publish the starter files again (`php artisan vendor:publish --tag=strux-starter --force`), remove `preline` from `package.json`, and delete your own `HSStaticMethods`, `HSOverlay` and `hs.select` code. Open a dialog with `data-strux-open="id"` or the `strux-open-dialog` event (`$this->dispatch('strux-open-dialog', id: 'x')`); the old `data-hs-overlay="#id"` still works, with a console warning. A custom menu trigger carries `data-dropdown-trigger`; style menus by `[data-dropdown]` and `data-state`, not `hs-dropdown`.
- **The select's `id` names its button**; the real `<select>` holding the value is `{id}-value`, and options written in the slot describe themselves with `data-icon`, `data-image`, `data-badge` and `data-description`.
  - **How:** update tests or scripts that find a select by its id. `wire:model` works with no app JavaScript; delete any bridge from Preline's select to Livewire.
- **Removed components**: `datepicker`, `input-number`, `pin-input`, `stepper`, `toggle-count`, `tree-view`, `tree-view-checkbox`, `command-palette`, `select-tags` and every `wizard.*` part.
  - **How:** for a date or a number use `<x-strux::input type="date">` or `type="number"`; for a setup's progress, `<x-strux::onboarding>`; for search, the nav panel's Search tab. To build one of the others, follow the `blade-components` skill's recipe for interactive components.

### Added

- **`<x-strux::page-body narrow>`**: a light page's content as a 42rem column in the middle of the window.
- **Documentation for a Mintlify site** in `docs/`: guides, page patterns, theming, building with AI agents, and a component reference generated from the docblocks (`composer docs:components`).
- **A guide to building interactive components on Alpine**, in the `blade-components` skill (renamed from `preline-blade-components`).

### Changed

- **Licence**: Apache License 2.0, copyright Boldly Grow Holdings LLC, instead of MIT. `NOTICE` and `THIRD-PARTY-NOTICES.md` carry the notices of the code Starstrux began from.
- **One surface in the shell**: `<x-strux::page-body>` draws no panel, so cards sit on the shell with their own edges (a `flush` table is one panel); content shorter than the window sits in the middle; the title row, the nav panel's header and the rail meet at 60px, the bars at 104px.
- **Tooltips** open on hover and keyboard focus, link themselves to their trigger for screen readers, and close on Escape. A disabled button with a reason uses `aria-disabled`, so keyboard and screen-reader users reach the reason.
- **`<x-strux::describe-sidebar overlay>`** is a native `<dialog>`; its rail is a vertical tab list. **`<x-strux::searchbox>`** is a search field whose results come from the server.

### Fixed

- A legacy alert's dismiss button worked and had a name only with an `id`; the dismissible badge had no focus ring and a 16px target; tabs, accordions and nav groups got new random ids on every render.

## [0.3.0] - 2026-12-20

### Breaking

- **A form's columns follow the form's own width, not the window's**
  - `<x-strux::form-grid>` puts fields side by side when the form has room: two across from 32rem of form, three from 48rem, four from 64rem, so no field is narrower than about 15rem, whether the form sits in the shell beside the nav panel, in a drawer or in a side column. Its markup gains an `@container` wrapper (`data-slot="form-grid"`); attributes still go on the grid. Its `from` prop is ignored.
  - **Why:** in the shell the rail and nav panel take 324px, so columns that began at a window breakpoint split narrow forms: three fields were 187px wide at a 1024px window and 119px at 820px, clipping their values.
  - **How:** a field that spans columns with a window class (`md:col-span-2`) now adds a column to a narrow form; put it in `<x-strux::form-grid.span :cols="2">` (or `3`, or `full`) instead. Other forms need nothing.

### Added

- **Tabs that swap the nav panel: `<x-strux::app-sidebar.tabs>`**
  - A strip of icon tabs under a section panel's header (`app-sidebar.tab`), each showing its own `app-sidebar.tab-panel`: Navigate (the section's nav), Actions, Search, Docs, CLI and AI. It fills the 44px bar edge to edge in equal cells with 1px dividers, the selected tab tinted and underlined in the accent. It remembers the tab for the browser session, and ⌘K or Ctrl+K opens Search. ARIA tabs, with Left, Right, Home and End.
  - `<x-strux::app-sidebar.search-panel>` is the Search tab: a field and live results grouped under it, fetched from the product's endpoint (`?q=`, JSON `{"groups": [{"label", "items": [{"title", "subtitle", "url", "icon"}]}]}`), debounced, with Down, Up, Enter and Escape and a live status line. Results are text, never markup.
  - `app-sidebar.item` takes `as="button"`, for an action drawn as a nav row.
  - **How:** under a section's `app-sidebar.header`, put its nav in the Navigate tab's panel, its actions (as `as="button"` items) in Actions, and its guides, API reference, CLI and AI links in the others; point the search panel's `url` at the product's search endpoint.
- **A form's Cancel and Save in the page header**: `<x-strux::page-header>` takes `form`, the id of the page's form. Save sits at the title row's right (filled; it submits the form from outside it, a Livewire `wire:submit` included) and, with `cancelHref`, Cancel before it. `submitText` names Save, `submitTarget` the Livewire action whose spinner it shows, and a `formActions` slot takes custom buttons.
  - **How:** give the form an `id`, pass it as `form` with `submit-text` and `cancel-href`, and drop the buttons from the form's end.
- **A page's bookmark**: the page header's `trailing` slot, at the bar's right end after the state and badges, and `<x-strux::page-header.bookmark>` (`active`, `aria-pressed`), a 28px toggle filled in the accent when on.
- **A card's state at the right of its title row**: `<x-strux::card.menu>` takes `status` and `statusLabel`, and more small badges in a `badges` slot, just before the card's actions and "…". A state with somewhere to go is a soft button (`statusHref`, or the `statusButton` slot for a `wire:click`).
  - **How:** move a badge written inside a card title to the card's `card.menu`; put a fact that isn't a state in the description, after a dot.
- **Soft buttons**: `success-soft`, `warning-soft`, `danger-soft`, `info-soft` and `neutral-soft`, a status in its badge's colours. They aren't filled buttons.
- **Named accents**: `theme.accent` (per deployment, or per organization) takes `pink`, `red`, `orange`, `green`, `teal`, `blue`, `violet`, `purple` or `gray`, each placed beside the status colours rather than on them, with its own dark-mode steps, which `<x-strux::theme.style>` prints as a `.dark` rule. A hex still gives a palette of your own. `docs/accents.md` shows each in both modes.
  - **How:** set `'theme' => ['accent' => 'blue']` in `config/starstrux.php`, drop the accent ramp from your own theme file, and check it with `php artisan strux:theme`.
- **`<x-strux::card-clipboard>`**: a prompt or other text to copy, as a card that opens to its text and a copy button, on code-block's surface; with a `group`, one open at a time. For an AI tab's one-click prompts.
- **`<x-strux::form-grid.span>`**: a field that takes two columns, three or the whole row, once the grid has them.
- **`<x-strux::page-body flush>`**: no gutter, for a table edge to edge in the inset.
- **The `text-on-accent` token** and the `--on-accent-check`, `--on-accent-dot` and `--on-accent-dash` marks: text and marks on a filled accent, white unless an accent's dark-mode fills are light.
  - **How:** on a filled accent of your own, use `text-on-accent` instead of `text-white`.
- **Two design lint checks**: `card-title-badge` (a badge inside a card title) and `card-description` (a card description of two sentences).
- **`Theme\Ramp::blend()` and `Ramp::grey()`**, the named accents' recipes, and `Branding::accentDarkRamp()`, `darkVariables()` and `rules()`.

### Changed

- **A page draws the shell from its own header and body**: in `<x-strux::layouts.app>`, a page's `<x-strux::page-header>` first and its `<x-strux::page-body>` after it put the header on the shell and the body in the inset, scrolling on its own. A Livewire page puts both in its root, so the header's `wire:click`s reach the component. The layout's `header` slot still works.
  - **How:** move each page's header out of `<x-slot:header>` to the top of the page (a Livewire page: its root), and everything else into one `page-body`; a list's table into `<x-strux::page-body flush>`.
- **Neutral greys**: the `ink` ramp, every neutral in both modes, is neutral grey (chroma 0.004 at every step) at the same luminance, so backgrounds, surfaces, lines and text never read navy, and every contrast holds.
  - **How:** a theme that redefines `--color-ink` or `--color-ink-25` to `--color-ink-950` drops those lines.
- **Neutral grey form fields**: edges at the same 3:1 (`border-control`), and a field's floating label, help text and icons (`text-field-subtle`) and placeholder (`text-field-placeholder`) in the same grey, whatever the theme's tint. The select's floating label is grey, not the accent.
- **No bar for a simple form**: a page header with no tabs and no IDs or state draws no bar, so the inset starts under the title row. A wizard form shows its sections as anchor tabs in the bar, and `<x-strux::form-section>`'s `id` is the section's own, so `href="#hosting"` lands on it.
  - **How:** give a wizard form's sections an `id` and a `page-header.tab href="#…"` each (none `active`, `tabs-label="Sections"`); give a plain list an "All" tab with its count.
- **The current nav item** and rail icon are tinted at 10% of the accent instead of 15%; their text rises from 5.2:1 to 5.7:1.
- **The primary button's label, checked marks, a checked switch's knob** and Filament's count badge draw with `text-on-accent` instead of white.
- **`teal`, `violet` and `purple` accents** are the named set's: teal at OKLCH hue 197, violet at 289 and purple at 307, each with dark-mode steps.
- **A card's "…" stays on the title's line** in a narrow card: the title wraps, and only in a card too narrow even for that do the state and "…" move under it.
- **The design rules** (`design-language`, `CLAUDE.md`): the nav panel's tabs; a form's Cancel and Save in the page header; wizard and simple forms; a card's state at its title row's right; fields side by side by the form's width.
- **Examples name a demo company**, Redshirt Systems, in components' docblocks, the docs' code examples and the ui-copy skill's sample messages.

### Deprecated

- **`<x-strux::app-sidebar.quick-actions>` and `<x-strux::app-sidebar.search>`**: use the tabs' Actions and Search.
- **The `fuchsia`, `indigo` and `cyan` accents**: they keep their colours; `php artisan strux:theme` names the replacement (`pink`, `violet`, `teal` or `blue`).
- **`form-grid`'s `from` prop**: ignored, since columns follow the form's width.

### Fixed

- A textarea with both a `label` and a `placeholder` no longer draws the placeholder under the resting label.

## [0.2.4] - 2026-12-19

### Added

- **The page header on the shell: `<x-strux::layouts.app>`'s `header` slot**
  - Passed in the layout's `header` slot, the page header leaves the page's inset and sits on the shell. Its 60px title row continues the nav panel header's line across the screen; a 44px bar under it (the page's tabs, or a record's IDs and state at its right end) continues the line under the nav panel's row; the inset starts 8px below. With no nav panel the line runs under the rail's logomark too. Below `md` the header sits in the inset, as before. A page that leaves its header in the default slot keeps it in the inset at every width.
  - In the shell the title row is exactly 60px and never wraps; the eyebrow and the `breadcrumb` slot aren't shown there.
  - **Why:** the header, the nav and the page's views read as one band across the screen, and the bar under the title (tabs, or a record's IDs) becomes part of every page's information architecture.
  - **How:** move each page's `<x-strux::page-header>` into `<x-slot:header>` (a product layout that wraps `layouts.app` passes the slot through), and give every page tabs or its record's IDs for the bar. Use `crumbs` rather than an eyebrow or a `breadcrumb` slot.
- **The nav panel's row: `<x-strux::app-sidebar.quick-actions>` and `<x-strux::app-sidebar.search>`**
  - A 44px row under the nav panel's header, level with the page header's bar: a full-width "Quick Actions" menu of the section's most-used actions, or a GET search of the section's records ("Search Workspaces"; its attributes go on the `<input>`, so `wire:model` works). Both draw `<x-strux::app-sidebar.bar>`.
  - **How:** give each section's nav panel one of them, under its `app-sidebar.header`.
- **One size and one style per row of buttons**
  - Two buttons side by side are the same size: the page header makes every button in it 38px, a card header's 32px, and a button group, a card or modal footer, a form section's footer, a settings block's and a wizard's actions grow their smaller buttons to their largest.
  - A button group never mixes styles: every button takes the group's new `variant`, or its first button's (outline, muted outline, or one solid colour). `size` on a group sets every button's size; `size` on `<x-strux::dropdown>` sizes its `nav` and icon-only triggers.
- **The design lint's `filled-button` check**: flags a filled `<x-strux::button>` that isn't `type="submit"` and isn't in a `<form>` or a modal.

### Changed

- **The page header shows its main action joined to a "…" with the rest**
  - It joins its main action (`primary`), any other `actions` and its "…" menu in one outline group, every button 38px, so a filled or small button passed to it shows outline and 38px. The "…" is an outline button.
  - **How:** make the main action `variant="secondary-outline"`, and move every other action, Export included (an item per format), into `menu`.
- **The sync time ends the description's line**: `meta` (the sync time and dates) follows the description after a dot, at every width, instead of coming first before the IDs.
- **Filled buttons only submit**: the design rules (`design-language`, `CLAUDE.md`) keep filled buttons for a form's submit and a dialog's confirm; everything else, a page's main action and an empty state's call to action included, is `secondary-outline`. Related buttons join in a button group: an action and its "…", the choices of one thing, Previous / Next, related secondaries.
  - **How:** run the design lint on your views and make each `filled-button` it finds `secondary-outline`, or `type="submit"` if it sends a form.
- **Calmer green, blue and purple**
  - Starstrux redraws Tailwind's emerald and green at OKLCH hue 168, sky and blue at 257, and violet and purple at 303, calmer than Tailwind's, each step as light as Tailwind's so every contrast holds. Success, info, the tertiary button, highlight text, colour chips and charts follow; indigo, teal and each product's own accent stay.
  - **How:** nothing to change; classes such as `bg-emerald-500` take the new hues. A product that hard-codes Tailwind's old hex values (`#059669`, `#0284c7`) keeps the old colours there.
- **Every "…" menu shows the vertical dots** (`phosphor-dots-three-vertical`): the page header's, cards', timeline items', describe cards', kanban's, project and talent cards'. `meta-panel`'s "Show More" keeps the horizontal dots.
  - **How:** give your own "…" menus `icon="phosphor-dots-three-vertical"`.
- **The shell's edges and gutter**: `app-sidebar.rail` and `app-sidebar.panel` have a hairline on their right edge again; `page-body`'s gutter is 16px instead of 24px.
- **From `md` up the page scrolls in the inset inside `<main>`**, so the header stays on screen; `<main>` itself no longer scrolls.
  - **How:** code that scrolls `#main` scrolls its last child instead.

### Fixed

- The current page-header tab's count is one step deeper in light mode, so it reaches 4.5:1 on the shell and in the inset (it was 4.2:1 and 4.49:1 with SiloStack's theme).

## [0.2.3] - 2026-12-19

### Added

- **Every card's "…" menu: `<x-strux::card.menu>`**
  - At the card's top right, on the title's line (a card with an icon tile too, where it never drops under the text), so everything on a card can be reached. Its items go where the card leads first ("View All Stations"), then what you can do, then "Copy Link to This Card", which is added for you and confirms the copy in a toast, with a destructive item last.
  - An `actions` slot joins the card's most-used icon action to the "…". `title` names the menu "{title} Actions"; `label`, `anchor` and `copyLink` override the name, the link target and the link.
  - **Why:** a card's own links (a "Stations" link, a "View All" footer) went missing or dropped under the text in narrow columns; one menu in one place makes every card navigable.
  - **How:** give each card a `card.menu` in its header, move its "View All" links into it, and keep its title plain. A stat tile with no header keeps the whole tile as its link and puts the menu at the top right of its body, with `relative z-10`.
- **A CSP nonce for the `<style>` tags Preline creates**
  - The starter files include `resources/js/csp-nonce.js`, which the starter `app.js` imports before Preline. It stamps the request's nonce on the `<style>` elements Preline makes in JavaScript (its theme switch), which a strict `style-src-elem` otherwise blocks, with a violation on every page.
  - **How:** publish the starter files again (`php artisan vendor:publish --tag=strux-starter --force`), or copy `csp-nonce.js` from the package's `resources/stubs/resources/js/` into your own `app.js` setup and import it before Preline.

### Changed

- **Every "…" is named "{Title} Actions" and shows it as a tooltip**
  - The page header's menu reads "Nordhavn Shipping Actions" instead of "More Actions"; a timeline item's `menuLabel` defaults to "{title} Actions" instead of "More for {title}"; an icon-only `<x-strux::dropdown>` shows its `label` as a tooltip on hover and keyboard focus; describe cards show theirs.
  - **How:** an app test that looks for "More Actions" on a page header or "More for …" on a timeline item finds "{Title} Actions" now.

## [0.2.2] - 2026-12-19

### Added

- **Starstrux's skills are every product's skills**
  - The design and process skills under `.claude/skills/` are written for any product built on Starstrux, and a product keeps no copies of its own. It reads them from `vendor/boldlygrow/starstrux/.claude/skills/`, and their scripts run from there. A product's own components, pages and routes stay in its docs (for example `docs/internal/components.md`), which the skills point to.
  - **Why:** products kept their own copies and added rules to them, so the copies drifted from Starstrux's and from each other.
  - **How:** point the product's `CLAUDE.md` at `vendor/boldlygrow/starstrux/.claude/skills/` and delete its own `.claude/skills`. The package ships `.claude/` in its archives.
- **`optometrist` and `psychologist`**
  - `psychologist` decides what a page is for and what earns its place on it; `optometrist` tunes its spacing, sizes and proportions. Both render the options side by side, ask the person to choose, and record the choice in Starstrux's decisions ledgers, which have a product column. A product keeps its page briefs in its own docs.
  - `optometrist/scripts/capture.mjs` screenshots a page from any product: `--base`, `--login`, and `--as` or `--as-selector` (or `CAPTURE_BASE`, `CAPTURE_LOGIN`, `CAPTURE_AS`) name the app, its sign-in page and the button to press.
- **`pr` and `pr-stack`**
  - `pr` takes one change to a pull request ready for review; `pr-stack` lands a big effort as an ordered sequence of small pull requests. In a product, `pr` also keeps it on Starstrux's newest release.
- **House rules from SiloStack's design work**
  - A list's views are page-header tabs with counts, a list has one Export menu, and a list's table runs edge to edge under its tabs.
  - Every design question put to a person comes with the options rendered side by side, never as text alone.

### Changed

- **The process skills follow each repository's `CONTRIBUTING.md`**
  - `commit-message`, `changelog`, `pr` and `pr-stack` take the message format, the changelog's readers and categories, the version scheme, labels and milestones, the checks and the merge method from the `CONTRIBUTING.md` of the repository they run in, and ask where it says nothing.
  - `commit-message/scripts/check_message.py` takes `--width`, `--title-width`, `--categories` and `--attribution`; its defaults keep the checks as they were.
- **The design lint checks more, and takes a product's decorative ramps as an option**
  - `design-review/scripts/design-lint.py` also flags `font-light`, ui-blade's `x-prv` components, a page gutter around a list's table, a header icon tile and Alpine that the strict CSP blocks.
  - **How:** a product with decorative colour ramps of its own names them with `--decorative PREFIX` (SiloStack: `--decorative grow`); the script no longer has SiloStack's built in.

## [0.2.1] - 2026-12-19

### Added

- **`tone` on `<x-strux::button>`**
  - `primary`, `info`, `success`, `warning` or `danger` colours the button's icons only, for a status on a button, such as a warning icon on a secondary button. The label keeps the variant's colour.
  - **Why:** a card's status belongs with its actions (see the card header rules below), and a status shown by an icon needs its colour without raw palette classes on the page.
- **`<x-strux::button-group>` holds a button with a `tooltip` and an `<x-strux::dropdown>`**
  - The button inside each wrapper takes the group's corners, so a status button and a "…" menu join into one control.
  - **How:** `<x-strux::button-group aria-label="Health">` around `<x-strux::button size="sm" variant="secondary" icon="phosphor-warning" tone="warning" tooltip="Needs Attention" aria-label="Needs Attention" />` and `<x-strux::dropdown icon="phosphor-dots-three" align="end" label="Health Actions">`.

### Changed

- **Page header titles are 16px**
  - The title, the page's breadcrumb, is `text-h1` (16px) instead of 13px, parents included, so a record's name stands out. A header with a description grows by 4px.
- **A record's facts stay on one row under its title**
  - Without tabs, the sync time, ID chips and state share one row. When it runs out of room the sync time truncates and the first ID chip shortens to 7rem (its full value on hover, and its copy button still copies all of it), so the state no longer drops to a row of its own. The row breaks only when even that doesn't fit, and on a phone it wraps.
- **Uppercase labels are semibold, in the subtle grey**
  - The `eyebrow` utility is 600 in `text-subtle` instead of 500 in the accent: stat labels, field labels, describe-card and sidebar section titles, and table column headers and filter labels, Filament's included. Starstrux's own data-table headers drop their `font-medium` to match.
  - **Why:** at 500 the labels read weaker than in 0.1.0, and in the accent they competed with links and controls.
  - **How:** for an accent eyebrow on a page, add `text-primary` beside `eyebrow`.
- **A card header's action sits on the title's line**
  - `<x-strux::card.action>` is at the right of the title's line, with the description at full width under both. It moves under the title (12px below it) only when it doesn't fit beside 12rem of title, instead of below every header narrower than 20rem. Headers with an `icon` are unchanged.
  - **Why:** in a narrow card, such as a workspace page's Health card, a badge dropped under the description.
- **Two card rules**
  - A card header's actions are icon buttons with a `tooltip` and a matching `aria-label`, alone or in a `<x-strux::button-group>` with a "…" menu, so they stay on the title's line. Text is for a card's one call to action.
  - A card's description is one short line: what the card shows or its current state ("Last backup 2026-12-19 02:04 UTC"). Schedules and explanations go in the body.
  - Both are in `docs/components.md` and the design skills.

### Fixed

- A tooltip's script no longer comes before its element, so the first tooltip on a page no longer breaks its parent's `:first-child` rules, such as a button group's corners.

## [0.2.0] - 2026-12-19

### Overview

0.2.0 sets type in Inter and Geist on a 12, 13 and 14px scale, titles each page with its breadcrumb and a record's IDs with copyable chips, and reworks the Filament table skin: a row preview drawer, one Export menu, Title Case labels, and filters, header buttons and linked cells that match the rest of the kit. It needs PHP 8.4 and Laravel 13.46. Every app changes its fonts config, and pages with type of their own render smaller, so read **Breaking** before you update.

### Breaking

- **PHP 8.4 and Laravel 13.46 or later**
  - Laravel 11 and 12, and PHP 8.2 and 8.3, are no longer supported. Starstrux also needs `blade-ui-kit/blade-icons` 1.11 or later and `robertboes/blade-selfhst-icons` 0.4, where any release was allowed, and the README asks for Livewire 4.4.9 or later.
  - **Why:** Laravel before 13.46.0 has the December 2 and December 9, 2026 advisories, among them an open redirect bypass in `RedirectResponse::enforceSameOrigin()` and IP spoofing through `TrustProxies`. Livewire 4.4.9 is the first 4.x release without the October and November 2026 Livewire advisories.
  - **How:** upgrade the app to PHP 8.4 and Laravel 13.46 first, then run `composer update boldlygrow/starstrux --with-all-dependencies`. An app that can't move yet stays on `~0.1.3`.
- **Type is set in Inter and Geist on a 12, 13 and 14px scale**
  - Text is in Inter and titles in Geist, in place of Red Hat Text. Red Hat Mono stays for code and IDs, and Red Hat Display for marketing pages. Every product uses these faces: a theme sets colour only.
  - `text-xs` is 12px on an 18px line, `text-sm` 13px on 20px (it was 14px), and `text-base` 14px on 21px (it was 16px). The page's body is `text-base`, so text without a size class is 14px, not the browser's 16px.
  - Every weight is 400 or above. `font-light` is gone from the components, and in an app's own markup it renders at 400, because Inter loads from 400.
  - **Why:** Red Hat Text read narrow and thin beside other apps, and its supporting text at 300 was hard to read. Inter is a wider face, and Geist gives titles their own line.
  - **How:** in `config/google-fonts.php`, set `default` to `https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400..700&family=Geist:wght@600..700&display=swap` (`docs/getting-started.md`, Fonts). Until you do, text falls back to the system sans.
  - **How:** look over pages with type of their own. Text sized `text-base` for 16px is now 14px (`text-lg` is still 18px), and `text-sm` is 13px. Drop `font-light`: secondary text steps back with `text-subtle` alone.
- **Page headers title the page with its breadcrumb**
  - The title is the page's breadcrumb in `text-sm` at 600 ("Okta / Groups / dept-eng"), with the parents as text links. With no crumbs it's the title alone, and the eyebrow shows only then.
  - A record's dates (`meta`), its ID chips (the new `ids` slot), then its state (`status` and `statusLabel`, a badge with its word) and other `badges` sit at the right end of the tabs row, or under the title when there are no tabs.
  - The header no longer shows the `icon` tile or the `avatar` slot. Both are still accepted, so no page breaks.
  - **Why:** the icon tile and the eyebrow repeated what the sidebar says and crowded record pages, and a record's ID could be read but not copied.
  - **How:** pass `crumbs`, the page's parents (`[]` for the title alone), or register how the app works out a page's parents with `BoldlyGrow\Starstrux\Breadcrumbs::using()` in a service provider, usually from the current route. Put IDs in the `ids` slot as `<x-strux::code-chip prefix="id">` chips.
  - **How:** the `<h1>` holds the crumb trail, with the title in a `<span>`, so a test that matches `<h1>Title</h1>` exactly needs to allow for it.

### Added

#### Filament Tables

- **Preview a row in a drawer: `RecordActions::preview()`**
  - A slide-over with the record's details, View {Record} and Copy Link icon buttons beside its close button, and no footer. Make it the row's click with `->recordAction('preview')`. `RecordActions::view()` builds the matching View {Record} link for the row menu.
  - **Why:** apps built their own slide-over, with the record's full page behind a footer button.
- **One Export menu: `ExportActions::menu()`**
  - A small Export button with a cloud-arrow-down icon, opening a menu of CSV, JSON and YAML. Each item keeps its action name (`exportCsv`, `exportJson`, `exportYaml`) and is named Export {format}. It takes `filename` and `style` as `make()` does, and `authorize:` hides the menu from people who may not export.
  - **Why:** three export buttons crowded a table's header band for a choice most people make once. `make()` still returns the three buttons, and `docs/filament.md` uses the menu for table pages.
- A table that scrolls sideways shows a shadow on each edge that has columns beyond it, and keeps its scrollbar visible in Chrome and Safari.

#### Components

- **`<x-strux::code-chip>`**
  - An ID or other short value in a mono box with a copy button, 28px tall like a badge. The button turns into a check for two seconds, and screen readers hear "Copied".
  - `prefix` names the column the value comes from (`id`, `handle`) in a segment of its own, which isn't copied. When room runs out, the first chip truncates and shows its full value on hover, and the copy button still copies all of it.
- **`<x-strux::crumb-trail>`** writes a title as its breadcrumb inside a heading: the parents as text links, then the page, separated by slashes.
- **`<x-strux::drawer-tools>`** puts View {Record}, Copy Link and Download buttons beside a drawer's close button, with `url`, `record-label`, `download` and `downloadLabel`. `url` is optional, so a drawer that shows a file can offer Download alone. The preview action adds it for you.
- **Describe cards own their title row**
  - `<x-strux::describe-card>` takes `meta` (an ID chip, a count or badges) and `menu` (`<x-strux::dropdown.item>` rows behind a "…" button) on the right of its title row, and `aside` for a picture, such as a person's photo, beside the details.
  - `<x-strux::describe-card.item>` takes a `meta` slot after its label, for a badge saying where the value comes from, and a `menu` slot at the end of its value row.
  - **Why:** pages built their own title rows and "…" menus around describe cards, each a little different.
- **Timelines of people**
  - `<x-strux::activity-timeline.item>` takes `href` (the title becomes a text link), `subtitle` (a second line, such as a job title), `note` (subtle text after the title, outside its link) and a `node` slot for the app's own node, such as an avatar with a photo.
  - `<x-strux::avatar size="3xl">` is 80px, for a record's own card.
- **A timeline row's menu in its node**
  - `<x-strux::activity-timeline.item>` takes a `menu` slot of `<x-strux::dropdown.item>`s. The row's node becomes the menu's button: the same tile in the row's `tone`, with a "…" icon, opening to its right. `menuLabel` names the button for screen readers, "More for {title}" by default.
  - **Why:** in a timeline of records with actions of their own, such as releases, the `actions` slot repeated the same buttons under every row.
- **Developer rows for menus**
  - `<x-strux::dropdown.command>` shows a CLI command written out whole, then a Docs button and a terminal button that copies the command. It takes `command`, `docs` and `name`.
  - `<x-strux::dropdown.endpoint>` shows an API endpoint's `title` and `request`, a Docs button, then any buttons the app puts in its slot.
- **Whole-number axes for counts: `<x-strux::chart integer>`**
  - The value axis starts at 0 and steps in whole numbers, so a short axis reads 0, 1, 2 instead of 0, 0.2, 0.4. On horizontal bars it's the x axis, and it holds when the theme switches.
  - **Why:** Chart.js picks its own steps, and a chart of a few deploys a day showed fractions a count can't have. An app that set Chart.js's `ticks.precision` itself can drop that code.
- **Progress timeline steps can link**
  - `<x-strux::progress-timeline.step>` takes an `href`, which makes the whole row the link, so a timeline can double as a setup wizard's nav.
  - A step without a link takes a `tooltip` and a `tooltipPlacement` (`right` by default) to say why, such as one that can't be opened yet. Its title then takes keyboard focus, so the tooltip opens from the keyboard too.

#### Type

- `text-h1` (16px on 24px), `text-h2` (24px on 30px) and `text-title` (20px on 24px), each at 600 in Geist, and the `--font-heading` token.
- `text-2xs` (12px on 16px) for uppercase labels, so they stay compact: `eyebrow text-xs` renders at it.

### Changed

#### Type

- A bare `<h1>` is `text-h1` (it was `text-2xl` at 500), and a bare `<h2>` is `text-h2` (it was `text-xl` at 500), both in Geist.
- Card titles are 20px at 600 in Geist in every card size (they were 22px, and 18px in a `size="sm"` card). Card descriptions are 13px at 400 in the subtle grey (they were 14px at 300).
- Filament table headings, modal and drawer headings, and `choice-list`, `settings-block` and `setup-step` titles are `text-title`. A table's descriptions, empty states, pagination summary and select messages move from 300 to 400.
- The `eyebrow` utility is medium (500), not semibold, so eyebrow labels read lighter, including Filament's filter labels and headings.
- `<x-strux::lists>`, and the wizard's descriptions and save bar, keep one size at every width instead of stepping up on wide screens.
- Text renders with the platform's default smoothing: `antialiased` is gone from the page, the guest layout and buttons.

#### Filament Tables

- **Filament's own labels are in Title Case**
  - Its short labels, headings and tooltips read Apply Filters, Remove All Filters, Add Rule and Per Page in every app on Starstrux. Starstrux overrides only the strings it changes, and the rest still come from Filament.
  - **How:** an app test that looks for one of Filament's strings sees it in Title Case, such as Apply Filters for Apply filters. For the keys Starstrux overrides, its wording wins over the app's own `lang/vendor/filament-*` files, because its path is added to the translation loader after the app's.
- **Header band buttons match the controls under them**
  - Buttons in a table's header band, such as `HeaderActions` links and menus, the exports and a create button, are a fixed 32px, and an icon-only one is a 32px square.
  - `HeaderActions::link()` and `ExportActions` (`make()`, `csv()`, `json()`, `yaml()`) default to the `secondary` style, not `secondary-outline`.
  - `ExportActions::make()` buttons are small and read CSV, JSON and YAML, with Export CSV (and so on) as each one's tooltip and accessible name.
  - **How:** pass `secondary-outline` as the style to keep the outline. An app test that checks an export action's label gets CSV, not Export CSV.
- **Filters**
  - Every `SelectFilter` and `TernaryFilter` renders as Filament's own select, the one multiple and searchable filters already got, so a filter panel shows one kind of control. Ternary filters read All when nothing is chosen, not "-". A filter that calls `->native()` keeps the browser's select.
  - Filament select lists are up to 30rem tall (60% of the viewport at most), twice Filament's 15rem. A shadow at the top or bottom edge marks options scrolled out of view, and the scrollbar stays visible in Chrome and Safari.
- Column and column-group headers, filter labels, the filters and column manager headings, the active-filter label and the per-page label are 11px, down from 12px.
- Column search boxes are bordered fields that show only the magnifier. The "Search" placeholder is still in the markup for screen readers, but transparent.
- Every "…" menu is a bordered secondary button: a row's actions menu, the page header's More Actions (a ghost button before), and an icon-only `<x-strux::dropdown>` trigger (a 32px square, 36px before).
- A Filament slide-over's scrollbar shows whenever its content is taller than the drawer, in the theme's scrollbar colours.

#### Components

- **Describe sidebar**
  - `<x-strux::describe-sidebar.section>` titles are section dividers: the uppercase title with a hairline running to the edge, and the section's action after it. The sidebar no longer draws lines between sections.
  - `<x-strux::describe-sidebar.item mono>` values stay at the row's `text-sm`.
  - Inside a Filament modal or slide-over, such as the preview drawer, the sidebar has no edge or background, and its text lines up with the drawer's heading.
- **Describe card title rows**
  - A describe card with a title, an `action` or a `menu` starts with a 48px title row with a line under it. The title is an eyebrow (12px uppercase, 500, in the accent), the `action` slot moves into the row after `meta`, and the card's content sits 20px in, where it was 16px.
- A selected `<x-strux::card-radio>` with the default `primary` accent looks like the current sidebar item: a 15% accent tint inside a 40% accent edge, with an accent indicator. The `brand` and `emerald` accents are unchanged.
- The floating label of `<x-strux::select>`, native or not, is in the accent, medium and wide-tracked, like an eyebrow.
- `<x-strux::sidebar.item>` counts (the `badge` prop) are small mono badges: 12px tabular figures on a 4px-cornered badge.
- `<x-strux::progress-timeline>` steps have 28px status circles with tighter spacing, and every step's description is in the subtle grey, not only a pending one's.
- The tooltip on a dropdown's trigger hides while the menu is open, so it doesn't cover the menu's first row.

### Fixed

- `<x-strux::button>` is 38px tall (32px small, 44px large) whatever its icon or label, so a button with a 20px icon no longer stands taller than the one beside it.
- A page header's band and a Filament table's header band are 60px tall with their bottom line, the same as the app sidebar's header row, so the lines meet. A page header with a button was 71px.
- On a page header with tabs and meta, a long meta item no longer pushes tabs out of view. The tabs keep their width, and each meta item truncates with an ellipsis.
- Columns with a column search size to their data, at least 6rem wide. Each was 320px, so a table with a few of them scrolled sideways on a wide screen. The toolbar search stays 20rem.
- Linked table cells look like links. A column with `->url()`, or a value with a link of its own, is in the accent, with `<x-strux::text-link>`'s dashed underline on hover and keyboard focus. Rows linked with `->recordUrl()` keep the plain look.

### Security

- Starstrux requires Laravel 13.46, which has the fixes for the December 2026 Laravel advisories, and asks for Livewire 4.4.9 (see **Breaking**).

## [0.1.3] - 2026-12-09

### Changed

- **The CSP setup makes its nonce before the page renders**
  - With only the nonce generator the guide gave, a page with no `@cspNonce` before the layout's `<head>` sent its fonts, CSS and JavaScript without a nonce, and a strict policy blocked them. `docs/getting-started.md` adds a `UseViteNonce` middleware that makes Vite's nonce first.
  - **How:** under a strict CSP, add the middleware and append it with `AddCspHeaders` to the `web` group, as the guide shows. Keep the `ViteNonce` generator as the fallback.
- **The native select matches an input**
  - Its box has an input's background, which differed in dark mode, and its text inset.
  - It merges a caller's `aria-describedby` and `aria-invalid` with its own instead of printing them twice.
- **`docs/components.md` documents `select` as it is:** its props, including `options` and `native`, its default placeholder, and how it works with `wire:model`. It no longer lists `select.option` and `select.group`, which don't exist.

### Fixed

- **Phones**
  - A card header with an action, such as an "Add Engagement" button, was wider than the screen, so the card ran past the page's edge. When the header is narrow, the action moves to its own line under the title and description.
- **Keyboard and screen readers**
  - In an open drawer, modal or pane whose last control is a dropdown's trigger (an account switcher in a drawer's footer, say), Tab moved focus to the page behind. Tab from the last control now wraps to the first, and closes the dropdown if it's open.
  - A closed dialog kept `aria-modal="true"`.
  - A labelled table's scroll area showed the browser's focus ring instead of the kit's 2px accent ring.
  - An invalid native select had no error border and no `aria-invalid`, so only its label and message turned red, and code that finds the first invalid field skipped it.
- **Native select**
  - It showed two arrows: the forms plugin's under its own chevron.
  - When disabled, its chevron and label didn't dim.
- **Checkbox**
  - A checkbox without a `name` printed `name=""` when it had a label or used the boxed variant.

## [0.1.2] - 2026-12-09

### Added

- **`<x-strux::select native>`**
  - The browser's own select in the same box, with the same floating label, helper text and options, minus the icons, images and badges Preline's dropdown can show.
  - **How:** use it where the browser's control suits better, such as Livewire forms and phones.

### Fixed

- **Selects inside Livewire**
  - The advanced select kept showing its old options after Livewire changed them, and its toggle could show a different option from the one `wire:model` held. It now rebuilds when its options change, and its toggle follows the bound value without losing focus on a pick.
  - A select whose bound or given value matched no option showed its first option as if chosen. It shows the placeholder. A plain select with neither still submits its first option.
  - **How:** nothing to change. `layouts.app` loads the new `select.script`, and the select includes it for other layouts.
- **Ids that changed on every render**
  - `checkbox` and `select` gave themselves a random id unless one was passed, which broke Livewire's morph and the label's `for` after an update. A checkbox now takes its id from its `name` and `value`, its `wire:model`, or its label, and a select from its `name`.
  - **How:** you can drop ids passed only to work around this. Pass one where two checkboxes on a page would get the same id.
- **The badge on an active nav pill** failed contrast: white text on a light tint of the accent. It's a solid chip with accent text now, 5.2:1 in light mode and 4.8:1 in dark.

## [0.1.1] - 2026-12-09

### Added

- **Phone layouts: `layouts.app` takes `responsive`**
  - Below `md` the page shows full width under a new `topbar` slot, with the rail and section nav hidden, instead of the narrow-window fallback. The page renders once, in one `<main>`, at every width, so a Livewire page mounts once.
  - **Why:** the only way to show a page on a phone was to pass it a second time in the `mobile` slot, which mounted a Livewire page twice, with duplicate ids.
  - **How:** pass `responsive` and put a `<header>` with the logomark and a menu button in `<x-slot:topbar>`. With `responsive` the `mobile` slot isn't rendered, so move anything you kept there into `topbar`. Pages without `responsive` work as before.
- **A drawer for phone navigation: `<x-strux::sidebar variant="drawer">`**
  - An overlay at every width with a close button. It never opens by itself, keeps Tab and Shift+Tab inside, and closes itself, backdrop and all, once the window reaches `md`.
  - **How:** open it from a menu button with `data-hs-overlay="#its-id"`, as the example in `layouts.app`'s docblock does.
- **`tables` takes a `label`**
  - The scroll area then takes keyboard focus and is a named region, so keyboard users can scroll a table wider than the screen.
  - **How:** give every table that can scroll on a phone a `label`, such as its caption. Chromium makes a scrolling area a Tab stop either way; without a label it's an unnamed one.
- **`tooltip.script`** moves a shown tooltip back inside the screen when it would hang over the edge. `layouts.app` loads it, and `tooltip` includes it once for other layouts.

### Changed

- **The starter files leave `package.json` alone**
  - `--tag=strux-starter` no longer writes `package.json`. Republishing with `--force` used to replace the app's own, dropping its tooling and adding packages it didn't use.
  - **How:** keep `preline` and `@tailwindcss/forms` in your `package.json` (`npm install preline @tailwindcss/forms`).
- **The setup guide covers installing and the CSP**
  - `docs/getting-started.md` covers installing from the private repository with a GitHub token, and what an app's CSP needs. `docs/components.md` documents only components and props that exist.
  - **How:** under a strict CSP, put the nonce on `style-src` as well as `script-src`, allow `'unsafe-inline'` in `style-src-attr` (components set inline style attributes), and make spatie's nonce Vite's, as the guide shows.
- **Smaller changes**
  - `sidebar` and `sidebar-icon` use the opaque shell colour, `bg-subtle`, instead of a translucent black tint, also from `lg`, where they sit in the layout.
  - A tooltip's bubble is as wide as its text up to 20rem, and longer text wraps.
  - On a phone, page header actions that don't fit beside the title move to their own line, and wrap among themselves.

### Fixed

- **Phones**
  - A page header with two or more actions squeezed its title to a few letters and cut the last action off.
  - Tooltips ran off the screen: a hidden bubble could widen the page so it scrolled sideways, and a shown one near the edge hung over it with its text cut off.
  - Screen-reader-only text inside a table could widen the page.
  - The `sidebar` and `sidebar-icon` drawers were see-through, so the page showed through them.
- **Keyboard and screen readers**
  - Shift+Tab from the first control of an open modal, drawer or pane moved focus to the page behind, and Escape then stopped closing it. Focus now wraps to the dialog's last control.
- **Layouts**
  - The layouts linked `/favicon.png`, `/favicon.svg` and `/apple-touch-icon.png` whether or not the app had them. They link only the files in `public/`.
  - Reading the signed-in user's `ui_mode` threw under `Model::shouldBeStrict()` when the `users` table has no such column. Such a user gets dark mode.
  - The guest layout's body used `text-fg-1`, a token that no longer exists, so its text had no colour of its own.
  - Dark mode didn't set `color-scheme`, so native date and month pickers drew dark icons on the dark field. Each mode sets it now.
- **Other**
  - The starter `vite.config.js` used `__dirname`, which Vite 8 warned about on every build.
  - A page requested with `?strux-bundle=full` switched to Livewire's standard bundle under a strict policy, so a crafted link could stop its scripts. Only Livewire's own script request honours the marker now.

## [0.1.0] - 2026-12-08

### Overview

The first release of Starstrux. Components use the `x-strux::` namespace, such as `<x-strux::button>`, and the PHP namespace is `BoldlyGrow\Starstrux`.

- **Requirements.** PHP 8.2 or later, Laravel 11, 12, or 13, and `filament/tables` 5.12 (`~5.12.5`).
- **Setup in an app.** Publish the entry files with `php artisan vendor:publish --tag=strux-starter`, and publish again with `--force` to pick up changes to them. See `docs/getting-started.md`.
- **Licence.** MIT, copyright Boldly Grow Holdings and Provisionr LLC. `THIRD-PARTY-NOTICES.md` carries the licences of the code Starstrux adapts: Preline UI, shadcn/ui and Filament.

### Breaking

- **The package, namespace and prefix are Starstrux's**
  - The package is `boldlygrow/starstrux`, with the PHP namespace `BoldlyGrow\Starstrux`, the provider `StarstruxServiceProvider` and components `<x-strux::…>`. Every `prv` name in markup, CSS and JavaScript is `strux`.
  - **How:** require `boldlygrow/starstrux`, use `x-strux::` for `x-prv::` and `strux` for the `prv` CSS and JavaScript names, and publish the starter files with `--tag=strux-starter`.
- **Filament tables 5.12.5 or a later 5.12 release**
  - **Why:** Filament releases before 5.12.1 let a mounted table action skip its authorisation check, and could expose hidden pivot attributes. 5.12.5 has both fixes.
  - **How:** `composer require filament/tables:~5.12.5`.
- **The theme declares the accent**
  - The accent ramp is `accent-50` to `accent-950` and the logo colour `brand`, declared by the theme the app imports after `index.css`. The default theme is `resources/css/themes/starstrux.css`. A theme also declares `brand-strong` and `brand-bright`, the brand text colours for light and dark mode.
  - **Why:** a product brings its own theme instead of forking the package's CSS.
  - **How:** import `vendor/boldlygrow/starstrux/resources/css/themes/starstrux.css` (or your own theme) after `index.css` in `app.css`, or publish the starter files again with `--tag=strux-starter --force`.
- **The app layout takes the app's navigation**
  - `layouts.app` takes the app's icon rail and section nav as its `rail` and `nav` slots, instead of rendering `<x-nav.global>` and `App\Support\Nav\Namespaces` itself. `layouts.guest` takes extra head content, such as a bot challenge's script, in a `head` slot.
  - **How:** pass your rail and section nav to `<x-strux::layouts.app>` as `<x-slot:rail>` and `<x-slot:nav>`, and move guest head content into `<x-slot:head>`.
- **Provisionr's components and colours are gone**
  - Removed: billing, plan cards, workspace export, the auth gate, the federation sector dropdown, the marketing, legal, launch and platform-admin layouts, the Provisionr logo files and the `prv-ui-assets` publish tag; the `spacecadet` ramp and `card-alert`'s `severity="spacecadet"`.
  - **How:** keep any of these an app still uses in the app itself. Use `ink-*` or a role token where you used `spacecadet`.
- **The chevron triggers are gone**
  - `dropdown` and `mega-menu` no longer take `chevron` (`tip`, `chain`, `tail`, `solo`) or `gradient`, which drew the trigger as a breadcrumb arrow with fuchsia-to-sky edges in dark mode.
  - **Why:** no product used them, and their edges were colours a theme couldn't reach.
  - **How:** drop the props; the trigger falls back to the default or `nav` style.
- **Diagrams load their script only where they're drawn**
  - `layouts.app` no longer loads `<x-strux::flow.script>` on every page, and the starter `package.json` no longer installs `@getartisanflow/alpineflow`.
  - **Why:** the 18 KB script and an alpha engine shouldn't reach apps or pages that draw no diagram.
  - **How:** an explore or edit `<x-strux::flow>` still brings its script. On a page whose diagram first arrives in a Livewire update, include `<x-strux::flow.script />` once in its first render. An app that draws diagrams adds `@getartisanflow/alpineflow` to its own `package.json`.
- **46 components have new markup**
  - `action-links`, `app-sidebar`, `choice-list`, `command-palette`, `connection-card`, `data-table`, `descriptor-card`, `detail-layout`, `editor-layout`, `empty-actions`, `empty-data`, `empty-illustration`, `empty-stat`, `event-log`, `event-timeline`, `form-control-row`, `form-grid`, `form-image-picker`, `form-media`, `form-repeater`, `form-save-bar`, `form-section`, `integration-card`, `kanban`, `location-card`, `marketshare-card`, `member-list`, `meta-panel`, `onboarding`, `org-list`, `org-switcher`, `page-tabs`, `profile-pane`, `project-card`, `projects-card`, `recipient-detail`, `settings-block`, `settings-panel`, `settings-row`, `stats-table`, `subnav`, `success-panel`, `talent-card`, `team-table`, `transaction-detail` and `welcome-header` are written fresh. Their props, slots, `@aware` keys, events, `wire:sort` hooks and Preline hooks are unchanged; their markup, classes and some element types differ.
  - **Why:** they were built from Preline Pro templates, whose licence doesn't allow them in an open-source library.
  - **How:** check app CSS, tests and scripts that reach inside these components, such as a selector for an inner `div` or `nav`.

### Added

- **Colours per publisher and per organization, from config**
  - `theme.accent` and `theme.brand` in `config/starstrux.php` set the publisher's accent and logo colour without a theme file. `organizations` overrides them per organization, for its tenant workspaces, and the app names the current one per request with `config(['starstrux.organization' => $slug])`.
  - An accent is a library name (`nebula`, `fuchsia`, `purple`, `violet`, `indigo`, `cyan`, `teal`) or any hex colour, which Starstrux turns into a 13-step ramp that keeps every contrast target in both modes. Brand text is built from the logo colour the same way, so it stays readable.
  - `<x-strux::theme.style>` prints the colours as CSS variables; the app, guest and error layouts include it. `php artisan strux:theme` checks the config and warns about an accent that reads as a status colour or as grey.
  - **Why:** SiloStack and Simple Numbers each set a default, and each organization can wear its own colours without a rebuild.
  - **How:** publish the config with `--tag=strux-config`. Under a strict CSP, allow the request's nonce in `style-src` as well as `script-src`, or the browser drops the colours. A layout that isn't Starstrux's, such as a Filament panel's, adds `<x-strux::theme.style />` to its `<head>`.
- **The app's name and artwork, from config**
  - `config/starstrux.php` holds the app's name, description, link-preview image, logo and logomark (light and dark), and footer links. The layouts' titles and meta tags use them, and `logo` and `logomark` show the app's name and initial when there's no artwork.
  - **How:** publish the config with `--tag=strux-config` and fill it in.
- **Settings rows line up across a section**
  - `settings-row` takes `label-width` (`1/4`, `1/3` or `1/2`), the label column's share of the row from `sm` up. `settings-block` and `form-section` take it too and pass it to every row inside; a row's own value wins.
- **Dropdowns take a `label`**
  - The accessible name for a trigger that shows no text, such as a kebab menu, and for the menu when a custom trigger doesn't carry the dropdown's `id`. It defaults to "More Actions".
  - **How:** give icon-only dropdowns a `label` that names their job, such as `label="Row Actions"`.
- **Scripts for parts that arrive in Livewire updates**
  - `choice-list.script`, `data-table.script` and `command-palette.script` register their Alpine components. `layouts.app` loads them; each component also includes its own once.
  - **How:** a layout that isn't `layouts.app` includes them before `</body>` if a page swaps those components in with Livewire.

### Changed

- **Type sits one notch lighter**
  - Card titles, the page header's title and a Filament table's heading are 600, not 700. Checkbox and radio labels and the current tab are 500 in the text colour.
  - Card descriptions are 14px in `text-subtle`. Field help is 12px and light in `text-subtle`: `field.description`, and `settings-row` descriptions, which were 14px at normal weight.
- **Badges are rectangles and avatars squares**
  - `<x-strux::badge>` is a 4px status rectangle by default, and Filament's cell badges match. `<x-strux::avatar>` is a 6px square at every size.
  - **How:** pass `rounded="pill"` to a badge that should stay a pill.
- **The page sits on an inset canvas**
  - `layouts.app` draws the page on a `bg-base` panel with 8px corners and a hairline edge, 8px in from the window and the nav, on the `bg-subtle` shell. The rail and section panel sit flush on the shell.
  - The current item in `app-sidebar` and `sidebar` has a 2px accent bar on its leading edge with the accent tint, instead of an accent border all round.
- **A settings row's control starts a third of the way in**
  - A side-by-side `settings-row` gives its label a third of the row by default and its control the rest, so controls start at the same place on every row. The control used to sit against the right edge.
- **Motion is 200ms at most**
  - `modal` opens in 200ms instead of 500ms. Drawers, accordions, tree views and progress fills move in 200ms instead of 300ms or 500ms.
  - **Why:** the design spec's motion rule is 120ms for small motion and 200ms for anything larger, never longer.
- **Smaller visual changes**
  - `form-save-bar` is a raised panel instead of a dark pill, and wraps on narrow phones instead of overlapping.
  - Buttons in a `kanban` card's actions row are 32px, the drag handle is a six-dot grip, and `kanban.progress` is a step bar.
  - The gradient spinner runs from the accent to the logo colour, and light-mode brand alerts draw their icon in `brand-strong`.
  - Hovering a tooltip's focusable child opens it, instead of hovering anywhere in its wrapper. A tooltip around a disabled button still opens on hover over the wrapper.

### Removed

- Provisionr's UTM parameters on external rail links.

### Fixed

- **Keyboard and screen reader fixes**
  - `<x-strux::tooltip>` opens when its link, button or field takes keyboard focus, so rail items, sidebar items and buttons with a `tooltip` show it from the keyboard.
  - An icon-only `dropdown` trigger was announced as "Dropdown", and a menu behind a custom trigger pointed `aria-labelledby` at nothing; the page header's More Actions menu was one. Both are named now.
  - Docked overlays aren't modal: the profile pane docked open from 2xl, and `sidebar` and `sidebar-icon` from `lg`, no longer carry `aria-modal="true"`, so the page beside them stays reachable.
  - The `org-switcher` and `subnav` dropdown triggers are named by their visible text (WCAG 2.5.3).
  - An `avatar` with initials and an `alt` is `role="img"`, and `transaction-detail`'s description lists hold only term and detail pairs.
- **Contrast fixes**
  - Labels and secondary text in `describe-sidebar.item`, `describe-card.item`, `kanban` and `progress-timeline` are `text-subtle` instead of translucent text, which fell below 4.5:1.
  - `choice-list`'s Toggle All (4.12:1) and `avatar-group`'s overflow chip reach 4.5:1 in light mode.
- **Strict CSP fixes**
  - `command-palette` filters: its inline Alpine expressions failed to parse under the CSP build, so filtering never ran. Up and Down now move through results, and the no-results message is announced.
  - `choice-list`'s Toggle All and the `data-table` search's clear button work.
- **Other fixes**
  - Rows added to a `form-repeater` were invisible, because Preline's copy of the template row kept its `hidden` class. They show now.
  - `dropdown`, `subnav.dropdown` and `mega-menu` no longer need the app to define `App\View\Support\ActiveLabel`.

[Unreleased]: https://github.com/boldlygrow/starstrux/compare/0.8.3...main
[0.8.3]: https://github.com/boldlygrow/starstrux/compare/0.8.2...0.8.3
[0.8.2]: https://github.com/boldlygrow/starstrux/compare/0.8.1...0.8.2
[0.8.1]: https://github.com/boldlygrow/starstrux/compare/0.8.0...0.8.1
[0.8.0]: https://github.com/boldlygrow/starstrux/compare/0.7.0...0.8.0
[0.7.0]: https://github.com/boldlygrow/starstrux/compare/0.6.2...0.7.0
[0.6.2]: https://github.com/boldlygrow/starstrux/compare/0.6.1...0.6.2
[0.6.1]: https://github.com/boldlygrow/starstrux/compare/0.6.0...0.6.1
[0.6.0]: https://github.com/boldlygrow/starstrux/compare/0.5.1...0.6.0
[0.5.1]: https://github.com/boldlygrow/starstrux/compare/0.5.0...0.5.1
[0.5.0]: https://github.com/boldlygrow/starstrux/releases/tag/0.5.0
