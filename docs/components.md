# Component Reference

All components use the `x-strux::` namespace. Pass Laravel props — no CSS knowledge needed.

## Buttons

### `<x-strux::button>`

| Prop | Type | Default | Options |
|---|---|---|---|
| `variant` | string | `primary` | `primary`, `secondary`, `tertiary`, `ghost`, `success`, `warning`, `danger`, and `primary-outline`, `secondary-outline`, `tertiary-outline`, `success-outline`, `warning-outline`, `danger-outline`, and `success-soft`, `warning-soft`, `danger-soft`, `info-soft`, `neutral-soft` (a status in its badge's colours, for a state with somewhere to go; not filled) |
| `size` | string | `md` | `sm` (32px), `md` (38px), `lg` (44px). Two buttons side by side are the same size: the page header makes its buttons 38px and a card header 32px, and a button group, a card or modal footer and a form's actions grow their smaller buttons to their largest |
| `text` | string | `null` | The label; the slot when null |
| `icon` | string | `null` | A Phosphor icon name. Makes the button icon-only: give it an `aria-label` |
| `prefixIcon`, `suffixIcon` | string | `null` | Leading and trailing Phosphor icons |
| `tone` | string | `null` | `primary`, `info`, `success`, `warning`, `danger`: colours the icons only, for a status on a button (a warning icon). The icon's shape and the button's name carry the meaning |
| `as` | string | `button` | `button`, or `a` with `href` (`external` opens a new tab) |
| `type` | string | `button` | `button`, `submit`, `reset` |
| `loading` | bool | `false` | Shows a spinner and disables the button |
| `disabled` | bool | `false` | `disabledTooltip` explains why |
| `tooltip` | string | `null` | Tooltip text, shown on hover and keyboard focus |

The docblock lists the rest: `block`, `pill`, `mono`, `autoSpin`, `wireLoading`.

```blade
{{-- Primary and secondary, the everyday pair --}}
<x-strux::button text="Save Changes" type="submit" />
<x-strux::button variant="secondary" text="Cancel" />

{{-- With an icon --}}
<x-strux::button prefixIcon="phosphor-plus" text="Add Policy" />

{{-- A link styled as a button --}}
<x-strux::button as="a" :href="route('policies.create')" text="New Policy" />

{{-- Icon-only --}}
<x-strux::button variant="ghost" icon="phosphor-gear-six" aria-label="Settings" />
```

**Outlines:** `primary-outline`, `secondary-outline` and `tertiary-outline` are the lower-weight versions; `success-outline`, `warning-outline` and `danger-outline` are for record actions that shouldn't shout (a header's Duplicate, Deprecate and Deactivate beside one filled call to action). The component's docblock has the current prop list.

**Pairing rules:** `primary` + `secondary` is the everyday duo. `tertiary` is for standalone use; don't pair it with `primary`.

### `<x-strux::button-group>`

A row of buttons with their borders joined. Join related buttons in one: an action and the "…" menu beside it, the choices of one thing (Day / Week / Month), Previous / Next, and two or more secondary buttons that act on the same thing; one style per group: outline (`secondary-outline`), muted outline (`secondary`) or one solid colour, never a mix. The group holds both: every button takes its `variant`, or its first button's, and one size: `size` (`sm`, `md`, `lg`), or by default its largest button's, so a small "…" joined to a 38px button grows to match. A button with a `tooltip` and an `<x-strux::dropdown>` join it too, so an action and a "…" menu make one control. A status is never joined: it stands on its own (see `card.menu`'s `statusHref`):

```blade
<x-strux::button-group aria-label="Health">
    <x-strux::button size="sm" variant="secondary" icon="phosphor-arrows-clockwise"
        tooltip="Check Again" aria-label="Check Again" />
    <x-strux::dropdown icon="phosphor-dots-three-vertical" align="end" label="Health Actions" id="health-actions">
        <x-strux::dropdown.item href="/health">View All Checks</x-strux::dropdown.item>
    </x-strux::dropdown>
</x-strux::button-group>
```

---

## Forms

### `<x-strux::input>`

| Prop | Type | Default |
|---|---|---|
| `name` | string | `null`, and the key for `$errors` |
| `value` | string | `null` |
| `type` | string | `text` |
| `label` | string | `null`, a floating label |
| `placeholder` | string | `null` |
| `helperText` | string | `null`, replaced by the first error when invalid |
| `cornerHint` | string | `null`, small text above the field's top right |
| `icon`, `suffixIcon` | string | `null`, Phosphor icons inside the field |
| `prefix` | string | `null`, add-on text outside the border (`https://`) |
| `readonly`, `disabled` | bool | `false` |

```blade
<x-strux::input label="Workspace Name" name="name" icon="phosphor-house" helperText="Shown on shared invites." />
```

Auto-integrates with Laravel's `$errors` bag when `name` is provided.

### `<x-strux::textarea>`

Same props as input, plus `rows` (default 4).

### `<x-strux::select>`

A custom select by default (`struxSelect`, a WAI-ARIA select-only combobox over a real `<select>`): a list whose options can carry an icon, an image or a badge. `native` renders the browser's own `<select>` in an input's box instead, which suits Livewire forms and phones.

| Prop | Type | Default |
|---|---|---|
| `name` | string | required, and the key for `$errors` |
| `options` | array | `null`: `value => label`, or `value => ['label' => …, 'icon' => …, 'image' => …, 'badge' => …, 'disabled' => …]`; without it, `<option>`s in the slot |
| `value` | string | `null`, the selected option |
| `label` | string | `null`, a floating label |
| `placeholder` | string | `Select option...`, shown while no option is chosen |
| `helperText` | string | `null`, replaced by the first error when invalid |
| `native` | bool | `false` |
| `disabled` | bool | `false` |
| `id` | string | `select-{name}` |
| `placement` | string | `null`, or `bottom` or `top` to fix where the advanced dropdown opens |
| `dropdownMaxHeight` | string | `max-h-72`, the advanced dropdown's height |
| `hideToggleTitle` | bool | `false`, an icon-only advanced toggle |

```blade
<x-strux::select name="role" label="Role" :value="$user->role" :options="['admin' => 'Admin', 'member' => 'Member']" />

<x-strux::select native name="client_id" label="Client" wire:model.live="clientId" :options="$clients" />
```

Both work with `wire:model`. The advanced select rebuilds when its options change and its toggle follows the bound value; `layouts.app` loads the `select.script` that does this. With `wire:model`, or a `value` no option matches, the select shows its placeholder rather than its first option.

### `<x-strux::switch>`

| Prop | Type | Default |
|---|---|---|
| `name` | string | required |
| `value` | string | `1`, submitted when on |
| `checked` | bool | `false` |
| `disabled` | bool | `false` |
| `label` | string | `null` |
| `description` | string | `null` |

```blade
<x-strux::switch name="dry_run" label="Dry-Run Mode" description="Preview changes without applying them." />
```

A form's sections and their save buttons: `<x-strux::form-section>` with `<x-strux::settings-row>`s, or `<x-strux::settings-block>`.

---

## Data Display

### `<x-strux::card>`

| Prop | Type | Default | Options |
|---|---|---|---|
| `padding` | bool | `true` | |
| `variant` | string | `default` | `default`, `active` (blue glow), `raised` (lighter + shadow) |

Named slots: `$header`, `$footer`.

`<x-strux::card.header>` puts a `<x-strux::card.action>` at the right of the
title's line, with the description at full width under both. The action moves
under the title (12px below it) only when it doesn't fit beside 12rem of
title, so a badge stays beside the title in a narrow card and a wide button
group still fits on a phone. With `icon`, the action is a third column instead,
and moves under the text below 24rem of header.

Prefer icon buttons with a `tooltip` (and a matching `aria-label`) for a
card's actions, alone or in a `<x-strux::button-group>` with a "…" menu, so
they stay on the title's line. A card's description is one short line: what
the card shows or its current state ("Last backup 2026-12-19 02:04 UTC");
schedules, policies and explanations go in the body.

Every card has a `…` menu at its top right, `<x-strux::card.menu>`, so
everything on it can be reached. In a header it takes the action's place, on
the title's line (an icon header's too, where it never drops under the text).
Its items go where the card leads first, then what you can do, then "Copy
Link to This Card" (added for you; `copyLink="false"` leaves it out), with a
destructive item last and a divider between groups. The card's most-used
action can stay an icon button, joined to the `…` (the `actions` slot). The
menu is named "{title} Actions" and shows it as a tooltip; the root carries
the card's id (`anchor`, a slug of the title by default), which the copied
link points to. A card's navigation lives in the menu: no "View All" footer
link, and the title stays plain.

```blade
<x-strux::card.header divider icon="phosphor-cloud">
    <x-strux::card.title>Busiest Stations</x-strux::card.title>
    <x-strux::card.description>Workspaces per station against its soft capacity.</x-strux::card.description>
    <x-strux::card.menu title="Busiest Stations">
        <x-strux::dropdown.item :href="route('fleet.stations.index')" icon="phosphor-cloud">View All Stations</x-strux::dropdown.item>
    </x-strux::card.menu>
</x-strux::card.header>

<x-strux::card.menu title="Members">
    <x-slot:actions>
        <x-strux::button size="sm" variant="secondary" icon="phosphor-user-plus" tooltip="Invite People" aria-label="Invite People" />
    </x-slot:actions>
    <x-strux::dropdown.item href="/members" icon="phosphor-users">View All Members</x-strux::dropdown.item>
    <x-strux::dropdown.divider />
    <x-strux::dropdown.item as="button" icon="phosphor-download-simple" wire:click="export">Export Members</x-strux::dropdown.item>
</x-strux::card.menu>
```

A stat tile with no header keeps the whole tile as its link and puts the menu
at the top right of its body (`flex items-start justify-between`), raised above
that link with `relative z-10`.

`<x-strux::card.title>` is an `h2` by default, the level of a section straight
under the page header's `h1`. Pass `as="h3"` (or deeper) for a card nested
under another heading, or set the level for a whole body with
`<x-strux::page-body level="3">`. An explicit `as` always wins, and the tag never
changes the title's look.

A card's state sits at the right of its title row, just before the card's
actions and its `…`: `status` (`success`, `warning`, `danger`, `info`,
`neutral`) and `statusLabel` on `<x-strux::card.menu>`. With nowhere to go it
is a small badge; with somewhere to go it is a soft button in its colours
(`{status}-soft`, 32px), standing on its own, not joined to the `…`:
`statusHref` for a link ("Not Verified" opens the verify step), or the
`statusButton` slot for a `wire:click` or a dropdown ("Paused" opens Resume).
More small badges go before it, in order, in the `badges` slot. They sit on
the title's line, icon-tile headers too; on a narrow card they stack beside
the `…`, and under about 20rem they move under the title together,
right-aligned. A fact that isn't a state goes in the description, after a dot
("Cloud Run + dedicated SQL · Isolation 3 of 4"), never as a badge, and never
a badge inside the title.

```blade
<x-strux::card.header>
    <x-strux::card.title>Health</x-strux::card.title>
    <x-strux::card.description>2 checks need someone.</x-strux::card.description>
    <x-strux::card.menu title="Health" status="warning" status-label="Needs Attention" status-href="#checks" />
</x-strux::card.header>

<x-strux::card.header>
    <x-strux::card.title>v2.4.1</x-strux::card.title>
    <x-strux::card.menu title="v2.4.1" status="info" status-label="Paused">
        <x-slot:badges><x-strux::badge size="sm" rounded="md">Canary</x-strux::badge></x-slot:badges>
        <x-slot:statusButton><x-strux::button size="sm" variant="info-soft" text="Paused" wire:click="resume" /></x-slot:statusButton>
    </x-strux::card.menu>
</x-strux::card.header>
```

### `<x-strux::badge>`

| Prop | Type | Default | Options |
|---|---|---|---|
| `tone` | string | `null` | `neutral`, `primary`, `info`, `success`, `warning`, `danger`. Use it for any status; it wins over `color`, and any other value renders neutral |
| `color` | string | `gray` | `gray`, `red`, `yellow`, `green`, `teal`, `blue`, `sky`, `indigo`, `purple`, `pink`, `brand`, `primary`, for a badge that isn't a status. A tone name here is read as that tone |
| `variant` | string | `soft` | `soft`, `outline`, `plain` |
| `size` | string | `md` | `sm`, `md` |
| `rounded` | string | `pill` | `pill`, `md` (beside text and in tables) |
| `dot` | bool | `false` | Show status dot |
| `icon` | string | `null` | Phosphor icon name |

```blade
<x-strux::badge tone="success" dot>Connected</x-strux::badge>
<x-strux::badge tone="danger" dot>Failed</x-strux::badge>
<x-strux::badge color="blue" dot>Live</x-strux::badge>
```

### `<x-strux::avatar>`

| Prop | Type | Default |
|---|---|---|
| `src` | string | `null` |
| `initials` | string | `null` |
| `size` | string | `md` (`xs`/`sm`/`md`/`lg`/`xl`) |
| `status` | string | `null` (`online`/`away`/`offline`) |
| `colorIndex` | int | `0` (cycles through 6 colors) |

```blade
<x-strux::avatar initials="JM" :color-index="0" status="online" />
<x-strux::avatar :src="$user->avatar_url" size="lg" />
```

### `<x-strux::avatar.group>`

A row of `<x-strux::avatar>`s: `stacked` (default) overlaps them, and `surface` sets the ring colour between them. `<x-strux::avatar-group>` takes an `avatars` array with a `max` and a "+N" chip.

### `<x-strux::stat>`

Props: `value` and `label` (required), `description`, `tone` (`default`, `positive`, `warning`, `danger`), `size`, `align`. `<x-strux::stat-cluster>` sets several side by side.

### `<x-strux::tables>`

A small static table: write the `<thead>`, `<tbody>`, `<tr>`, `<th>` and `<td>` yourself. Props: `hoverable`, `bordered`. For a table that sorts, filters, searches or pages, use a Filament table.

```blade
<x-strux::tables hoverable>
    <thead><tr><th scope="col">Name</th><th scope="col">Status</th></tr></thead>
    <tbody>
        <tr><td>{{ $user->name }}</td><td><x-strux::badge tone="success" dot>Active</x-strux::badge></td></tr>
    </tbody>
</x-strux::tables>
```

### `<x-strux::pagination>`

Pass `:paginator="$users"` (a Laravel paginator instance).

### `<x-strux::empty-state>`

Props: `icon`, `heading`, `description`, `actionLabel`, `actionHref`.

---

## Timelines

### `<x-strux::progress-timeline>`

Ordered workflows: a joiner or leaver run, a wizard, a sync job. Each step is
complete, current, failed or pending; the current step can list sub-steps.

| Prop (`.step`) | Type | Default | Options |
|---|---|---|---|
| `status` | string | `pending` | `complete`, `current`, `failed`, `pending` |
| `title` | string | required | |
| `label` | string | `null` | Right-aligned tag, e.g. "Step 1" |
| `description` | string | `null` | One line under the title |
| `progress` | int | `null` | 0–100; current only, draws a live ring |
| `icon` | string | `phosphor-caret-right-bold` | Current only, the glyph in the ring |
| `href` | string | `null` | Makes the step a link; the whole row is the target |
| `tooltip` | string | `null` | A tooltip on the title, such as why a step can't be opened yet |
| `tooltipPlacement` | string | `right` | `top`, `bottom`, `left`, `right`, `auto` |

`.substep` takes `status`, `title`, `meta` (and `progress`, `icon`). A caret
(`phosphor-caret-right-bold`) points at whatever is running, step and sub-step.
The rail is green behind complete steps and a solid quiet line ahead (line-2 in
dark mode); pending nodes are dashed rings. A timeline that doubles as
navigation, such as a setup wizard's nav, gives each step it can open an
`href`, and a step it can't a `tooltip` that says why.

```blade
<x-strux::progress-timeline>
    <x-strux::progress-timeline.step status="complete" title="Identity detected" label="Step 1" description="Okta directory sync · 09:02" />
    <x-strux::progress-timeline.step status="current" title="Provision access" label="Step 3" description="2 of 5 apps done">
        <x-strux::progress-timeline.substep status="complete" title="Google Workspace account" meta="09:03" />
        <x-strux::progress-timeline.substep status="current" title="Slack workspace invite" meta="Retrying · attempt 4" />
        <x-strux::progress-timeline.substep status="pending" title="GitHub organization invite" />
    </x-strux::progress-timeline.step>
    <x-strux::progress-timeline.step status="pending" title="Manager approval" label="Step 4" />
</x-strux::progress-timeline>
```

### `<x-strux::setup-step>`

One numbered step of a guided setup page, such as connecting an identity
provider: the number in a circle (a check once done) joined to the next step
by a line, then the title, an optional description and the step's content.

| Prop | Type | Default | Options |
|---|---|---|---|
| `n` | int/string | required | The number; the heading id is `step-{n}-h` |
| `title` | string | required | |
| `state` | string | `todo` | `done`, `current`, `todo` |
| `last` | bool | `false` | No connector line after it |

Slots: `description` (one line under the title) and the default slot. Use
`<x-strux::progress-timeline>` for a workflow's run status instead.

```blade
<x-strux::setup-step n="1" title="Choose How the App Connects" state="done">…</x-strux::setup-step>
<x-strux::setup-step n="2" title="Your Okta org" state="current">
    <x-slot:description>The address you sign in to Okta with.</x-slot:description>
    <x-strux::input name="domain" label="Okta domain" />
</x-strux::setup-step>
<x-strux::setup-step n="3" title="Test the connection" last>…</x-strux::setup-step>
```

### `<x-strux::activity-timeline>`

Record history and notification feeds. Full entries for people and the events
that matter; compact one-line events for routine changes.

- `.group label="Today"` — a labelled run of entries, usually a day.
- `.item` — a full entry. The node is an icon tile for the system (`icon`,
  `tone`) or a round avatar for a person (`initials` or `avatar`). Props:
  `title`, `at`, `description` (or the slot), `actor`, `via`, `unread`,
  `quote`. Slots: `badges` (only for what the title doesn't already say, such
  as a severity), `actions` (under the badges) and `menu`.
- `.item`'s `menu` slot takes `<x-strux::dropdown.item>`s and makes the node
  the menu's button: the same tile in the `tone` tint, with a three-dot icon,
  opening to its right. Its name (its tooltip, and what a screen reader says)
  is `menuLabel`, "{title} Actions" by default. Use it when every row is a record with its own actions
  (a release, a version), so the actions don't repeat as buttons on every row.
- `.event` — a compact system event: `icon`, `tone`, `at`; the slot is the line.

`at` takes a `DateTimeInterface` or a date string and is shown in UTC as
`2026-10-13 11:20 UTC` (with an ISO `datetime` attribute). Pass `time` to show
something else. `actor` (a connector, the policy engine, a sync) renders as an
outline badge; a person's avatar already says who acted, so it isn't repeated.

Tones: `neutral`, `primary`, `info`, `success`, `warning`, `danger`.

```blade
<x-strux::activity-timeline>
    <x-strux::activity-timeline.group label="Today">
        <x-strux::activity-timeline.item initials="DR" title="Dana Ruiz commented" :at="$comment->created_at" via="the app">
            Freed a seat by deactivating a leaver's account.
        </x-strux::activity-timeline.item>
        <x-strux::activity-timeline.event icon="phosphor-flag" tone="danger" at="2026-10-13 11:15">Priority changed to <strong>Urgent</strong></x-strux::activity-timeline.event>
        <x-strux::activity-timeline.item icon="phosphor-warning-circle" tone="danger" title="Slack invite failed 4 times" at="2026-10-13 09:49"
            actor="Slack connector" :unread="true" description="Workspace seat limit reached (250 of 250).">
            <x-slot:actions><x-strux::button size="sm" variant="secondary-outline" text="Retry" /></x-slot:actions>
        </x-strux::activity-timeline.item>
    </x-strux::activity-timeline.group>
</x-strux::activity-timeline>
```

```blade
<x-strux::activity-timeline.item tone="success" title="v2.4.1" at="2026-12-18 16:02" actor="Cloud Build">
    <x-slot:menu>
        <x-strux::dropdown.item href="/releases/v2.4.1">View Release Notes</x-strux::dropdown.item>
        <x-strux::dropdown.item as="button" wire:click="rollBack('v2.4.1')">Roll Back to v2.4.1</x-strux::dropdown.item>
    </x-slot:menu>
</x-strux::activity-timeline.item>
```

Every time sits at the right edge, so they line up down the timeline. Below
32rem of its own width the timeline puts each time under its title.

## Record details

### `<x-strux::describe-sidebar>`

A record's details in a side column, on either side of the page: a header,
hairline-separated sections of label/value rows, "needs attention" notices and
pinned actions. With a rail, icon tabs on the outer edge switch panels; they
use the app rail's square `.sidebar-icon` buttons, with tooltips toward the page.

| Part | What it is |
|---|---|
| `side` | `end` (default) or `start`; the hairline faces the content, the rail sits on the outer edge |
| `id` | prefix for rail tab and panel ids; pass one when a page has two sidebars |
| `header` slot → `.header` | `initials` / `avatar` (round avatar) or `icon` + `tone` (tile), `title`, `subtitle`; slots `badges`, `actions` |
| `.section` | `title` (eyebrow), `icon`, `count`, `action` slot; `:fields="false"` for non-row content |
| `.item` | `label`, `value` or slot; `mono` for IDs and times; `stacked` for long text |
| `.attention` → `.notice` | "Needs attention · N" with tinted callouts: `tone`, `title`, `href`, slot = detail line |
| `rail` slot → `.rail-item` | `name`, `icon`, `label` (tooltip), `active`, `count` (red counter); the app rail's square buttons; a vertical ARIA tab list (`struxTabs`) |
| `.panel` | `name`, `active`; what a rail tab shows |
| `footer` slot | pinned actions |

```blade
<x-strux::describe-sidebar label="Identity details" class="w-96">
    <x-slot:header>
        <x-strux::describe-sidebar.header initials="SM" title="Sarah Miller" subtitle="Senior Software Engineer">
            <x-slot:badges><x-strux::badge variant="plain" color="green" size="sm" rounded="md" dot>Active</x-strux::badge></x-slot:badges>
        </x-strux::describe-sidebar.header>
    </x-slot:header>
    <x-slot:rail>
        <x-strux::describe-sidebar.rail-item name="details" icon="phosphor-identification-card" label="Details" :count="2" active />
        <x-strux::describe-sidebar.rail-item name="access" icon="phosphor-squares-four" label="Access" />
    </x-slot:rail>

    <x-strux::describe-sidebar.panel name="details" active>
        <x-strux::describe-sidebar.attention :count="2">
            <x-strux::describe-sidebar.notice tone="danger" title="Slack invite failing" href="/requests/1842">4 attempts · seat limit reached</x-strux::describe-sidebar.notice>
            <x-strux::describe-sidebar.notice tone="warning" title="Approval pending">AWS production read-only · Dana Ruiz</x-strux::describe-sidebar.notice>
        </x-strux::describe-sidebar.attention>
        <x-strux::describe-sidebar.section title="Identity">
            <x-strux::describe-sidebar.item label="Email" value="sarah.miller@acme.com" />
            <x-strux::describe-sidebar.item label="Employee ID" value="EMP-44821" mono />
        </x-strux::describe-sidebar.section>
    </x-strux::describe-sidebar.panel>

    <x-strux::describe-sidebar.panel name="access">
        <x-strux::describe-sidebar.section title="Access" :count="4" :fields="false">
            <ul class="flex flex-col gap-3">
                <x-strux::card-access-metadata as="li" name="Slack" icon="phosphor-slack-logo" via="Okta SSO" status="Failing" status-color="red" meta="4 attempts" />
            </ul>
        </x-strux::describe-sidebar.section>
    </x-strux::describe-sidebar.panel>

    <x-slot:footer>
        <div class="grid grid-cols-2 gap-3">
            <x-strux::button size="sm" variant="secondary-outline" text="Suspend" block />
            <x-strux::button size="sm" text="Edit identity" block />
        </div>
    </x-slot:footer>
</x-strux::describe-sidebar>
```

### `<x-strux::describe-card>`

A small card of details, label above value; stack several in a side column.
`.profile` is the record's own card (avatar or icon tile, title, subtitle, an
`actions` row: normal-size icon buttons, every button held to 40px tall). `.item` takes `label`, `value` or slot, `mono`, and `clamp` +
`more` for long text ("Show more" links to the full view).

```blade
<div class="flex w-96 flex-col gap-3">
    <x-strux::describe-card.profile initials="SM" title="Sarah Miller" subtitle="Senior Software Engineer · Platform" />
    <x-strux::describe-card title="Identity">
        <x-strux::describe-card.item label="Email" value="sarah.miller@acme.com" />
        <x-strux::describe-card.item label="Start date" mono>2026-10-20 <x-strux::badge variant="outline" color="gray" size="sm" rounded="md">in 7 days</x-strux::badge></x-strux::describe-card.item>
        <x-strux::describe-card.item label="Note from HR" :clamp="3" more="/identities/44821/notes">Joins the platform team…</x-strux::describe-card.item>
    </x-strux::describe-card>
</div>
```

### `<x-strux::card-access-metadata>`

One access grant as a small card: `icon` or `logo`, `name`, `via` ("via Okta
SSO"), a status pill (`status`, `statusColor`) and a metadata chip (`meta`,
`metaIcon`). `href` makes the whole card a link; `as="li"` inside a list. In
dark mode its edge is the secondary outline button's navy.

## Boards

### `<x-strux::kanban>`

A board of status columns holding cards, for joiner and leaver runs, access
requests, access reviews and tickets. Drag and drop comes from Livewire's
`wire:sort` (in Livewire 4, strict-CSP build included); every card also has a
"Move to…" menu so keyboard users can move it. The board holds no state: the
Livewire component owns the columns, the cards, what is collapsed or hidden,
and the polling (`wire:poll` on the component).

| Prop (board) | Type | Default | Notes |
|---|---|---|---|
| `id` | string | `kanban` | Prefix for column ids and tabs; the default `wire:sort` group |
| `label` | string | `Board` | Accessible name |
| `columns` | array | `[]` | `[['key', 'title', 'count'], …]` turns on the narrow view: below 48rem of board width a tab strip shows one column at a time |
| `active` | string | first key | Column the narrow view opens on |
| `lanes` | bool | `false` | The slot holds `.lane` rows (swimlanes) |

**Columns** (`.column`): a tinted well with a status `icon` and `tone`, the
`title`, a `count` chip (with `limit`, a work-in-progress "4 / 3" that turns red
over the limit: a warning, not a block), a "+" quick add (`add` action or
`addHref`) and a `menu` slot. `cap` + `more` render the first N cards and a
"View all {count} in list" link. `collapsed` draws a slim vertical strip
(`toggle` action expands it); `.hidden` + `.hidden-item` list hidden columns at
the end of the board. `locked` (or a string, the tooltip) refuses drops and
shows a lock.

**Cards** (`.card`): `key`, `title`, `icon`/`tone` or a `lead` slot (avatar),
`meta`, and one click target on the title: `href`, `action` (Livewire) and/or
`overlay` (a describe-sidebar drawer id). Slots `menu`, default body, `footer`
(`divided` for a hairline) and `actions` (buttons held to 32px, the small size). Card parts:

- `.priority level="urgent|high|normal|low"` — signal bars (`label` shows the word)
- `.date at="…" due` — `YYYY-MM-DD` in mono, full UTC time in a tooltip; with `due`, amber today and red once past
- `.assignees :people="[['name' => 'Dana Ruiz', 'initials' => 'DR']]"` — round, overlapping avatars
- `.chip icon="phosphor-user"` — bordered pill
- `.fields` + `.field label icon value mono` — label/value rows
- `.progress done total` — "2/5 · 40% complete" panel with a step bar (a plain bar past 12 steps)

**Toolbar**: `.toolbar` (an `end` slot pushes items right), `.view-switch` +
`.view-switch-item` (Board / List / Overview), `.filter` chips, `.search`.
**Swimlanes**: `.lane title initials count` around a row of columns (pass
`headless` to the columns after the first lane).

Four card layouts come from the same `.card`: **compact** (title, then
priority, date, comments, assignee), **chips** (icon, title, meta, a divided
row of chips), **fields** (avatar header, label/value rows, Revoke / Keep
actions) and **progress** (title, progress panel, assignees, date, tag).

```blade
<x-strux::kanban id="requests" label="Access requests" :columns="$columns" class="h-full">
    <x-slot:toolbar>
        <x-strux::kanban.toolbar>
            <x-strux::kanban.view-switch>
                <x-strux::kanban.view-switch-item icon="phosphor-squares-four" active>Board</x-strux::kanban.view-switch-item>
                <x-strux::kanban.view-switch-item icon="phosphor-list" href="/requests">List</x-strux::kanban.view-switch-item>
            </x-strux::kanban.view-switch>
            <x-strux::kanban.filter icon="phosphor-user" label="Assignee" />
            <x-slot:end><x-strux::kanban.search placeholder="Search requests" wire:model.live="search" /></x-slot:end>
        </x-strux::kanban.toolbar>
    </x-slot:toolbar>

    @foreach ($columns as $col)
        <x-strux::kanban.column :key="$col['key']" :title="$col['title']" :count="$col['count']" :icon="$col['icon']" sort="move">
            @foreach ($cards[$col['key']] as $request)
                <x-strux::kanban.card :key="$request->key" :title="$request->app" :meta="$request->key.' · '.$request->for"
                    :action="'open(\''.$request->key.'\')'" overlay="request-drawer" divided wire:key="card-{{ $request->key }}">
                    <x-slot:menu>
                        <x-strux::dropdown.title>Move to</x-strux::dropdown.title>
                        <x-strux::dropdown.item as="button" wire:click="moveTo('{{ $request->key }}', 'approved')">Approved</x-strux::dropdown.item>
                    </x-slot:menu>
                    <x-slot:footer>
                        <x-strux::kanban.chip><x-strux::kanban.priority :level="$request->priority" label /></x-strux::kanban.chip>
                        <x-strux::kanban.chip><x-strux::kanban.date :at="$request->due_at" due /></x-strux::kanban.chip>
                    </x-slot:footer>
                </x-strux::kanban.card>
            @endforeach
        </x-strux::kanban.column>
    @endforeach
</x-strux::kanban>

{{-- Outside the board: the drawer a card opens --}}
<x-strux::describe-sidebar id="request-drawer" overlay label="Access request">…</x-strux::describe-sidebar>
```

```php
public function move(string $key, int $position, string $column): void
{
    // Refuse locked columns here too; wire:sort's put: false is only the UI.
    // Real actions (approve, revoke) should confirm before running.
}
```

**Dragging.** Cards are picked up by their handle (`arrows-out-cardinal`, top
right beside the "…" menu), so the rest of the card selects and copies like
normal text. The handle shows when the column has `sort` and the card is
`draggable`; it is pointer-only, and keyboard users use "Move to…". The dragged
card lifts with a 2.5° tilt and a deeper shadow (black in dark mode, so it
doesn't glow), and a dashed slot shows where it will land. The tilt uses
Sortable's fallback drag (the column passes `forceFallback` and the handle
through `wire:sort:config`; the CSP build evaluates it); `tilt="false"` on a
column uses the browser's own drag image instead. `wire:sort` must come before
`wire:sort:group` on the list (Livewire stops reading at the group); the column
already does this.

**Layout.** Columns are 320px; give the board a height (`class="h-full"`) so
the board, not the page, scrolls sideways. The board is a size container;
render its card drawer outside it.

## Navigation

### The shell: the page header on it, and the nav panel's row

A page in `<x-strux::layouts.app>` starts with its `<x-strux::page-header>`,
then its `<x-strux::page-body>` (`flush` for a table edge to edge). From `md`
up the header sits on the shell: its 60px title row continues the nav panel
header's line, and its 44px bar (the tabs, or a record's IDs and state)
continues the line under the nav panel's row, so both run across the screen.
The page-body fills the rest, scrolling on its own; it draws no surface, so
its cards sit on the shell, each with its own edge. With no nav
panel, the line runs under the rail's logomark too. Below `md` the header sits
in the inset. A Livewire page puts both in its root (the layout lays the root
out as if it weren't there), so the header's `wire:click`s reach the component
and its updates re-render the header. A page with no page-body keeps `<main>`
as the inset, its header inside it. The layout's `header` slot (0.2.4) still
works for a controller page, but not a Livewire one: a slot renders outside
the component.

```blade
<x-strux::layouts.app title="Nordhavn Shipping">
    <x-slot:rail><x-nav.rail /></x-slot:rail>
    <x-slot:nav><x-nav.workspace /></x-slot:nav>
    <x-strux::page-header title="Nordhavn Shipping" description="Nordhavn Shipping ApS · nordhavn.redshirt.example" status="warning" status-label="Degraded">
        <x-slot:meta><span>Synced 2026-12-19 07:42 UTC</span></x-slot:meta>
        <x-slot:ids><x-strux::code-chip :value="$workspace->id" prefix="id" /></x-slot:ids>
        <x-slot:tabs>…</x-slot:tabs>
    </x-strux::page-header>
    <x-strux::page-body>…</x-strux::page-body>
</x-strux::layouts.app>
```

Almost every page fills the bar: a record with its IDs (and tabs if it has
views), a list with its views (at least an "All" tab with its count), a
wizard form with its sections as anchor tabs (`href="#hosting"`, to a
`form-section`'s `id`, none active). A simple form has no bar, and nor,
by exception, does a list with nothing to split: with no tabs and no IDs
the header draws none, and the inset starts under the title row. Under the
nav panel's header, each section has a strip of tabs at the same height that
swap the panel's contents: Navigate, Actions, Search, Docs, CLI and AI. Never
dropdown menus, and never a search field in the row: search is a tab, opened
by ⌘K or Ctrl+K.

| Component | Props | Notes |
|---|---|---|
| `<x-strux::app-sidebar.tabs>` | `id` (`nav`: the tabs' ids and the remembered tab), `default` (`navigate`), `label` (the strip's name); slots `tabs` and the panels | The strip, filling the 44px bar edge to edge in equal cells with 1px dividers (`.nav-tabs`, components/nav-tabs.css); the selected tab is the current item's tint with a 2px accent underline. Remembers the tab for the session; ⌘K or Ctrl+K opens Search. ARIA tabs, Left/Right/Home/End |
| `<x-strux::app-sidebar.tab>` | `name`, `icon`, `label` (tooltip and name), `accent` (the icon in the accent: Actions) | One tab |
| `<x-strux::app-sidebar.tab-panel>` | `name` | A tab's contents: an `app-sidebar.nav` of items (`app-sidebar.item`, `as="button"` for an action), a search panel, or anything a product puts there (an AI tab's prompts) |
| `<x-strux::app-sidebar.search-panel>` | `url` (the search endpoint), `placeholder`, `label`, `hint`, `icons` (the icons results may name) | A field and live results grouped under it, from JSON `{"groups": [{"label", "items": [{"title", "subtitle", "url", "icon"}]}]}` for `?q=`: debounced, with Down/Up/Enter/Escape and a live status line (searching, a count, no results). Results are text, never markup |
| `<x-strux::app-sidebar.bar>` | none | The 44px row the older components draw |
| `<x-strux::app-sidebar.quick-actions>`, `.search` | | Older (0.2.4): use the tabs |

```blade
<x-strux::app-sidebar.panel aria-label="Workspace">
    <x-strux::app-sidebar.header>…</x-strux::app-sidebar.header>
    <x-strux::app-sidebar.tabs id="workspace" label="Workspace Tools">
        <x-slot:tabs>
            <x-strux::app-sidebar.tab name="navigate" icon="phosphor-compass" label="Navigate" />
            <x-strux::app-sidebar.tab name="actions" icon="phosphor-lightning-fill" label="Actions" accent />
            <x-strux::app-sidebar.tab name="search" icon="phosphor-magnifying-glass" label="Search" />
            <x-strux::app-sidebar.tab name="docs" icon="phosphor-book-open-text" label="Docs" />
            <x-strux::app-sidebar.tab name="cli" icon="phosphor-terminal-window" label="CLI" />
            <x-strux::app-sidebar.tab name="ai" icon="phosphor-robot" label="AI" />
        </x-slot:tabs>
        <x-strux::app-sidebar.tab-panel name="navigate">
            <x-strux::app-sidebar.nav aria-label="Workspace Pages">…</x-strux::app-sidebar.nav>
        </x-strux::app-sidebar.tab-panel>
        <x-strux::app-sidebar.tab-panel name="actions">
            <x-strux::app-sidebar.nav aria-label="Workspace Actions">
                <x-strux::app-sidebar.item as="button" icon="phosphor-play" wire:click="provision">Provision Server</x-strux::app-sidebar.item>
            </x-strux::app-sidebar.nav>
        </x-strux::app-sidebar.tab-panel>
        <x-strux::app-sidebar.tab-panel name="search">
            <x-strux::app-sidebar.search-panel :url="route('search')" placeholder="Search Workspaces" :icons="['phosphor-buildings', 'phosphor-user']" />
        </x-strux::app-sidebar.tab-panel>
        <x-strux::app-sidebar.tab-panel name="docs">…</x-strux::app-sidebar.tab-panel>
        <x-strux::app-sidebar.tab-panel name="cli">…</x-strux::app-sidebar.tab-panel>
        <x-strux::app-sidebar.tab-panel name="ai">…</x-strux::app-sidebar.tab-panel>
    </x-strux::app-sidebar.tabs>
</x-strux::app-sidebar.panel>
```

A page's bookmark is a toggle at the right end of the page header's bar,
after the state and badges, in its `trailing` slot:
`<x-slot:trailing><x-strux::page-header.bookmark :active="$bookmarked" wire:click="toggleBookmark" /></x-slot:trailing>`
(a 28px icon button, the filled bookmark in the accent when on, `aria-pressed`).

The rail and the panel each have a hairline on their right edge.

### `<x-strux::page-header>`

The page's header band: the same 60px band as the section panel's header and a
Filament table's header, so their bottom lines meet. The title is the page's
breadcrumb in `text-h1`, 16px ("Okta / Groups / dept-eng"): its parents as text
links, then the page in ink. A list page has a title, a one-line description and
one primary action. A record page ends its description with its sync time
(`meta`), and shows its IDs (copyable code chips, each named by its column),
then its state badge and other badges, at the right end of the tabs row (the
bar under the title when there are no tabs). The chips and badges are the same
height. In the shell (from `md` up, on a page with a page-body) the title row
is exactly 60px and never wraps, the eyebrow and `breadcrumb` slot aren't
shown, and the bar under it is 44px and always there.

| Prop | Type | Default | Notes |
|---|---|---|---|
| `title` | string | `null` | Title Case; or the `title` slot |
| `description` | string | `null` | One line; or the `description` slot |
| `crumbs` | array | `null` | The page's parents, `['label' => …, 'href' => …]`, outermost first; `null` asks `BoldlyGrow\Starstrux\Breadcrumbs`, `[]` shows the title alone |
| `status` / `statusLabel` | string | `null` | The record's state, a badge after the IDs |
| `eyebrow` | string | `null` | A record type, shown only when there are no crumbs |
| `tabsLabel` | string | `Page Views` | The tabs row's accessible name |

Slots: `breadcrumb`, `meta` (the sync time and dates, at the end of the description's line), `ids` (code chips, each with its column as its `prefix`: the record's own `id` first, which truncates when the row runs out of room, then a `handle`), `badges` (after the state), `primary` (the page's main
action, a `secondary-outline` button), `menu` (`dropdown.item` rows for every
other action, behind the `…` joined after it, named "{Title} Actions" and
showing it as a tooltip), `actions` (older: more buttons between them; put
them in `menu`) and `tabs`. The header joins them in one button group, every
button 38px.

```blade
<x-strux::page-header title="Engineering">
    <x-slot:badges><x-strux::badge rounded="md" tone="success">Additive</x-strux::badge></x-slot:badges>
    <x-slot:ids><x-strux::code-chip value="oktgrp_01hq8xyzabc123def456ghi789" prefix="id" /></x-slot:ids>
    <x-slot:meta><span>Synced 2026-11-11 14:05 UTC</span></x-slot:meta>
    <x-slot:primary><x-strux::button variant="secondary-outline" prefix-icon="phosphor-arrows-clockwise" text="Sync Now" /></x-slot:primary>
    <x-slot:menu>
        <x-strux::dropdown.item href="{{ route('okta.groups.mode', $group) }}">Change Mode</x-strux::dropdown.item>
        <x-strux::dropdown.item href="{{ route('okta.groups.rename', $group) }}">Rename</x-strux::dropdown.item>
    </x-slot:menu>
    <x-slot:tabs>
        <x-strux::page-header.tab :href="route('okta.groups.members', $group)" active :badge="1379">Members</x-strux::page-header.tab>
        <x-strux::page-header.tab :href="route('okta.groups.apps', $group)">Apps</x-strux::page-header.tab>
    </x-slot:tabs>
</x-strux::page-header>
```

### `<x-strux::crumb-trail>`

A page title written as its breadcrumb, for inside a heading: the parents as
text links (`<x-strux::text-link>`), then the page in ink, separated by slashes. The
page header uses it for its `<h1>`; a list page's Filament table heading renders
it too, so list and record pages read the same way.

| Prop | Type | Default | Notes |
|---|---|---|---|
| `crumbs` | array | `[]` | `['label' => …, 'href' => …]`, outermost first; a crumb without `href` is text |

### `<x-strux::code-chip>`

An ID in an inline code box with a copy button that flips to a check for two
seconds. It's the same height and padding as a badge, so the two line up. Use it
anywhere people copy an ID; a page header takes them in its `ids` slot. With a
`prefix`, the chip is two segments in one border, like a button group: the
column the value comes from, then the value and its copy button. The prefix is
never copied. A value too long for its space truncates and shows in full on
hover. Copying runs in the CSP-safe `copyText` Alpine component, which the app
layout loads.

| Prop | Type | Default | Notes |
|---|---|---|---|
| `value` | string | required | Shown and copied |
| `label` | string | `ID` | The button's name: "Copy {label}" |
| `prefix` | string | `null` | The column the value comes from (`id`, `handle`), in its own segment |

```blade
<x-strux::code-chip :value="$group->id" prefix="id" />
<x-strux::code-chip :value="$group->handle" prefix="handle" label="Handle" />
```

### `<x-strux::form-grid>`

Puts fields side by side when the form has room. Its columns follow the form's
own width (container queries), not the window's: two across from 32rem of
form, three from 48rem, four from 64rem, so a field is never narrower than
about 15rem, whether the form is in the shell beside the nav panel, in a
drawer or in a side column. `cols` is the most columns; `from`, the window
breakpoint from before, is ignored. A field that takes more than one column
goes in `<x-strux::form-grid.span>` (`cols` 2, 3 or `full`), which spans only
when the grid has the columns.

```blade
<x-strux::form-grid :cols="3">
    <x-strux::form-grid.span :cols="2">
        <x-strux::input name="street" label="Street Address" />
    </x-strux::form-grid.span>
    <x-strux::input name="zip" label="Postal Code" />
    <x-strux::input name="city" label="City" />
    <x-strux::input name="country" label="Country" />
    <x-strux::input name="vat" label="VAT Number" />
</x-strux::form-grid>

### `<x-strux::card-clipboard>`

A prompt to copy, as a card that opens: its title, and on a click the text with
a copy button, on code-block's surface. For one-click prompts (an AI tab's
common workflows) and other text a person copies into another tool. A stack
fits many, since each shows only its title until opened; with a `group`,
opening one closes the rest. Title and text wrap, never cut off. It's a native
`<details>` (click, Enter or Space opens it), and the copy button is
code-block's CSP-safe `codeBlockCopy`: a check and "Copied" for three seconds.

| Prop | Type | Default | Notes |
|---|---|---|---|
| `title` | string | required | What the text is for |
| `icon` | icon name | `null` | Before the title |
| `open` | bool | `false` | Open when the page loads |
| `group` | string | `null` | Cards with the same group open one at a time |
| `copyLabel` | string | `Copy prompt: {title}` | The copy button's name |

```blade
<x-strux::code-block code="https://mcp.example.com/mcp" class="[&_pre]:whitespace-pre-wrap [&_pre]:wrap-anywhere" />

<div class="flex flex-col gap-2">
    <x-strux::card-clipboard title="Summarize This Workspace" group="prompts">Summarize this workspace: its health, the last week's deployments and anything that needs attention.</x-strux::card-clipboard>
    <x-strux::card-clipboard title="Explain Last Night's Failures" group="prompts">List the jobs that failed since 18:00 UTC yesterday and explain the likely cause of each.</x-strux::card-clipboard>
</div>
```

### `<x-strux::page-body>`

Everything under a page's header band: a 16px gutter on every side and the
default `gap-4` between sections. In `<x-strux::layouts.app>`, from `md` up, it
fills the window under the shell's header and scrolls on its own. It draws no
surface: its cards sit on the shell, each with its own edge, and a Filament
table is a card of its own. Every page starts at the top. `flush` drops the
gutter and makes the body one white surface, edge to edge, for a list page's
table under its tabs. `narrow` is for a light page: a 42rem column in the
middle of the width, from the top, its layout grids one column.
Attributes merge onto the root. A page that is only a Filament table, whose
own header band is the page's header, can skip it: `<main>` is then the inset.

| Prop | Type | Default | Options |
|---|---|---|---|
| `level` | int | `2` | `2` to `6`: the heading level of every `<x-strux::card.title>` inside it that doesn't set its own `as` |
| `flush` | bool | `false` | No gutter; the body is one white surface, edge to edge, for a table |
| `narrow` | bool | `false` | A light page: a 42rem column in the middle of the width, from the top, layout grids one column |

The level reaches card titles in the body's own Blade. A card inside a
Livewire component re-renders without the body around it, so give its title
an explicit `as`.

```blade
<x-strux::page-header title="Ada Lovelace" />
<x-strux::page-body>
    <x-strux::card>…</x-strux::card>
    <x-strux::detail-layout>…</x-strux::detail-layout>
</x-strux::page-body>

{{-- Under a section that already has an h2: every card title is an h3 --}}
<x-strux::page-body level="3">…</x-strux::page-body>
```

### `<x-strux::page-header.tab>`

One link in the header's tabs row: `href` (required), `active`, `icon` and
`badge` (a count, formatted with thousands separators). Each tab is its own
URL, and the current one carries `aria-current="page"`. Add `wire:navigate` if
the app uses it. For panels within one page, use `tabs` below the header.

### `<x-strux::breadcrumb>`

```blade
<x-strux::breadcrumb>
    <x-strux::breadcrumb.item :href="route('home')">Workspace</x-strux::breadcrumb.item>
    <x-strux::breadcrumb.separator />
    <x-strux::breadcrumb.item :href="route('policies.index')">Policies</x-strux::breadcrumb.item>
    <x-strux::breadcrumb.separator />
    <x-strux::breadcrumb.item current>engineering</x-strux::breadcrumb.item>
</x-strux::breadcrumb>
```

---

## Charts

### `<x-strux::chart>`

Line, area, bar and donut charts in the chart tokens, drawn by
[Chart.js](https://www.chartjs.org/) (MIT) on a canvas. Chart.js injects no
stylesheet and doesn't use `eval`, so it runs under the strict CSP.

| Prop | Type | Default | Notes |
|---|---|---|---|
| `type` | string | `line` | `line`, `area`, `bar`, `donut` |
| `label` | string | required | What the chart shows, for screen readers |
| `labels` | array | `[]` | X-axis categories, or a donut's slices |
| `series` | array | `[]` | `['name' => …, 'data' => [...], 'color' => token]` |
| `height` | int | `240` | Pixels |
| `stacked`, `horizontal` | bool | `false` | Bar and area |
| `legend` | bool | auto | On for a donut or more than one series |
| `unit` | string | `''` | Appended to values in tooltips |
| `integer` | bool | `false` | Counts: the value axis starts at 0 and steps in whole numbers (0, 1, 2, not 0.2, 0.4) |
| `id` | string | auto | Names the chart for `strux-chart-update` |

`color` is a chart token (`chart-primary`, `chart-1` to `chart-10`) or a status
(`success`, `warning`, `danger`, `info`); series without one take the palette
in order: `chart-primary`, `chart-6`, `chart-5`, `chart-3`, `chart-7`,
`chart-4`, `chart-9`. Every one of those, every status and the neutrals
`chart-8` and `chart-10` reach 3:1 on the chart surface in both modes (WCAG
1.4.11). `chart-1` and `chart-2` are pale fills for tracks and backgrounds and
don't, so the palette skips them; don't name them for a series. The script
reads each colour from the theme's runtime variables (`--chart-6`, and
`--strux-chart-success` for a status), and a variable that reads empty logs a
`[strux-chart]` warning and draws in the label colour instead of black. The chart renders a screen-reader data table from its data unless
you pass a summary in the default slot, and an `empty` slot (default "No data
yet.") when there's nothing to plot.

```blade
<x-strux::chart
    type="bar"
    label="Joiners and leavers per week, last 30 days"
    :labels="['Oct 14', 'Oct 21', 'Oct 28', 'Nov 4']"
    :series="[
        ['name' => 'Joiners', 'data' => [12, 9, 15, 7], 'color' => 'success'],
        ['name' => 'Leavers', 'data' => [4, 6, 3, 5], 'color' => 'danger'],
    ]"
    integer
/>
```

The chart sits in `wire:ignore`; send new data from Livewire with
`$this->dispatch('strux-chart-update', id: 'joiners', labels: [...], series: [...])`.

**Register Chart.js in the app.** The package can't import npm modules, so the
app provides the library, loaded only on pages that draw a chart:

```bash
npm install chart.js@4.6.1
```

```js
// resources/js/app.js
window.struxChartJs = () => import('chart.js/auto').then((module) => module.Chart);
```

Without it, the chart's frame stays empty (with a console warning) and the data
table is still read out.

## Flow

### `<x-strux::flow>`

Node-and-edge diagrams: conditions feeding rules, a group feeding apps, the
path a person takes to an app through nested groups. The page describes the
graph in PHP with `FlowGraph`. Starstrux lays it out in PHP and draws it as a
static SVG, with a List view beside it that names every item and connection in
words. In explore mode (the default),
[AlpineFlow](https://artisanflow.dev/docs/alpineflow)
(`@getartisanflow/alpineflow`, MIT) then takes over the drawing and adds pan,
zoom, selection and keyboard navigation, under the strict CSP. If the engine
never loads, the SVG stays.

The component is domain-free. It knows variants, tones and line styles, never
rules or groups: the page maps its records onto them.

```blade
@php
    use BoldlyGrow\Starstrux\Flow\FlowGraph;

    $graph = FlowGraph::make()
        ->column('conditions', 'Conditions')
        ->column('rules', 'Rules')
        ->column('group', 'Group')
        ->node('dept', 'Department is Engineering', ['variant' => 'chip', 'column' => 'conditions', 'icon' => 'phosphor-tag'])
        ->node('jane', 'Jane Cooper', ['variant' => 'chip', 'column' => 'conditions', 'icon' => 'phosphor-user'])
        ->node('any', 'Any Rule', ['variant' => 'junction', 'column' => 'rules'])
        ->node('eng', 'eng-all', [
            'column' => 'group',
            'sublabel' => 'Okta Group',
            'href' => route('okta.groups.show', $group),
            'badges' => [['text' => 'Writes All', 'tone' => 'success']],
            'meta' => 'Okta group eng-all, 213 people granted',
        ])
        ->edge('dept', 'any', ['label' => '212 People'])
        ->edge('jane', 'any', ['label' => '1 Person', 'style' => 'dashed'])
        ->edge('any', 'eng')
        ->legend('solid', 'Granted by a rule')
        ->legend('dashed', 'Draft');
@endphp

<x-strux::flow :graph="$graph" label="How Access to eng-all Is Decided" :height="420">
    <x-slot:summary>Two conditions, 213 people granted, 1 of them by a draft.</x-slot:summary>
    <x-slot:empty>No Rules Yet.</x-slot:empty>
</x-strux::flow>
```

| Prop | Type | Default | Notes |
|---|---|---|---|
| `graph` | `FlowGraph` or array | required | The graph, or its `toArray()` shape |
| `label` | string | required | The visible caption and the diagram's accessible name. Say what it shows |
| `mode` | string | `explore` | `static`, `explore`, `edit` (see Modes). Any other value is read as `explore` |
| `height` | int | `480` | The drawing frame's height in pixels, at least 160. The drawing scales down to fit, never up |
| `wireEvents` | array | `[]` | Allow-listed events → Livewire method names on the enclosing component (see Edit Mode and Livewire) |
| `listActions` | `Closure(FlowNode): ?Htmlable` | `null` | Edit mode: the page's own controls on each List item, such as a lane's menu |
| `id` | string | auto | Prefix for the diagram's DOM IDs, normalized like node IDs. Defaults to `flow-` and the graph's hash |
| `headingLevel` | int | `3` | The List view's section headings, `h2` to `h6` |
| `hideLabel` | bool | `false` | Keeps the caption for screen readers only, when a card title above already says the same |

Slots: `summary` (optional: one sentence, shown under the caption, read first
and used as the drawing's description) and `empty` (shown instead of the
diagram when the graph has no nodes; "Nothing to Show Yet." by default).

The root is a `<figure data-slot="flow">` with a `<figcaption>`, the summary,
the legend (when the graph has legend entries), the drawing frame and the List.
The frame's computed height is the only inline style; everything else is a
class from `components/flow.css`, in the design tokens, so light and dark both
work and a theme switch recolours a live canvas without a redraw.

In explore and edit modes the figure carries `wire:key="{id}-{graph hash}"`,
so a graph that changes re-renders the whole diagram rather than patching it. A
Livewire filter that changes the graph needs nothing extra. Every node
activation also dispatches `strux-flow-node-activate` with `{flowId, nodeId}` for
Alpine listeners.

### Building a Graph

`BoldlyGrow\Starstrux\Flow\FlowGraph` describes a diagram independently of the engine
that draws it. Start with `FlowGraph::make()` (left to right, `lr`) or
`FlowGraph::make('tb')` (top to bottom), then chain:

| Method | Adds |
|---|---|
| `column($key, $title)` | A named layer, drawn in the order added. A column with no nodes is dropped. Left-to-right diagrams draw the titles across the top |
| `node($id, $label, $options)` | A node. `$label` is required plain text; the options are below |
| `edge($source, $target, $options)` | A connection; the options are below |
| `legend($style, $label, $tone = 'neutral')` | What a line style (and tone) means, in words |

The graph also has `toArray()` and `FlowGraph::fromArray()` (for a graph kept
in a Livewire property; `fromArray()` sanitizes exactly as the builder does),
`hash()` (a stable 16-character hash), `validate()`, `assertWithinLimits()`,
`findNode($id)` and `childrenOf($groupId)`.

**Node options:**

| Option | Type | Notes |
|---|---|---|
| `variant` | string | `card` (default), `chip`, `junction`, `group`, `more`; sizes below |
| `sublabel` | string | A second line, on a `card` or a `group` |
| `icon` | string | A Phosphor name (`phosphor-users-three`). Anything else is dropped |
| `tone` | string | `neutral` (default), `primary`, `success`, `warning`, `danger`, `info`, `muted`. An unknown tone renders neutral |
| `badges` | array | Strings, or `['text' => …, 'tone' => …]` |
| `href` | string | A link on this site (see below). Enter or a click follows it |
| `column` | string | A column key. When the graph has columns, it must be one of them |
| `parent` | string | A `group` node's ID: the node sits inside that lane |
| `meta` | string | The sentence the List and screen readers read: "Rule 2, Live, matches 212 people" |
| `style` | string | `solid` (default), `dashed`, `dotted`: a draft lane, an unmanaged node |
| `struck` | bool | Strikes the label through, such as a lane about to be removed |
| `draggable`, `deletable` | bool | Edit mode only: the block can move between lanes, or be removed |

**Edge options:** `id` (by default `e-{source}-{target}`, and a second edge
between the same two nodes gets `-2`), `label` (plain text, truncated at 260 px
in the drawing), `style` (`solid`, `dashed`, `dotted`), `tone` (the node tones)
and `arrow` (default `true`).

**Variants and sizes:**

| Variant | Size (px) | Use it for |
|---|---|---|
| `card` | 240 × 64 | A record: a group, an app, a ruleset |
| `chip` | 200 × 36 | A small item, such as a condition |
| `junction` | 28 × 28 | A join, such as "Any Rule"; the label sits under it |
| `group` | Fits its children | A lane. Its children stack inside it, and groups nest one level only |
| `more` | 160 × 36 | "And 240 More", linking to the full table |

**Text and IDs.** Labels, sublabels, badges, `meta` and edge labels are plain
text everywhere. Control characters are stripped, and the text is escaped
wherever it's drawn, so `<img src=x onerror=…>` shows as text. Labels are
truncated to fit their node, with an ellipsis; the full text is in the SVG's
`<title>`, the List and the canvas tooltip. IDs are normalized wherever they're
given (node, edge, parent and lane IDs): anything outside `[A-Za-z0-9_-]`
becomes `-`, and an ID longer than 64 characters keeps 55 and a hash of the
whole, so two long IDs don't collide. Callers can use their own keys
(`rule:01hq…`) and look nodes up by them with `findNode()`.

**Links stay on this site.** `href` is kept only when it's a path on this site
(`/okta/groups/…`, `#…`, `?…`) or an absolute URL on the request's own origin
(scheme, host and port), which is what `route()` builds. `javascript:`,
`data:`, protocol-relative, foreign and credentialed URLs are dropped, as is
anything with whitespace, a control character or a backslash. A dropped link
leaves the node without one; nothing throws.

**Refused graphs.** `InvalidFlowGraph` is thrown for a duplicate node ID (or a
duplicate edge `id` the caller set), an edge to a node that isn't there, a
parent that isn't a group, a group inside a group, an undeclared column, an
empty label or ID, and an unknown variant, style, direction or option. An
unknown option is refused rather than ignored, so a stray `labelHtml` or
`class` fails loudly.

**Layout.** `LayeredLayout::for($graph)` returns a `FlowLayout`, computed once
in PHP and used by both the SVG and the canvas, so the two never disagree. It's
deterministic: ties are broken by the caller's order, so the same graph always
draws the same way. Cycles are broken, the reversed edges are listed in the
layout's `reversed`, and their arrows still point at their target. Layers are
96 px apart and nodes 16 px (72 and 24 top to bottom). The component runs it
for you.

### Modes

| Mode | Renders | JavaScript |
|---|---|---|
| `static` | The SVG and the List, both shown | None |
| `explore` (default) | The SVG and the List, then the AlpineFlow canvas in place of the SVG; a **Graph** \| **List** switch; **Zoom In**, **Zoom Out** and **Fit View** | The engine, loaded lazily |
| `edit` | Explore, plus dragging blocks between lanes, **Remove** on removable blocks, palette drops, and **Move To…** and **Remove** in the List | The engine, loaded lazily |

- **Static** draws `<svg role="img">` and the List with no Alpine, so it works
  on any page. Use it where the picture is secondary to the page.
- **Explore** keeps the SVG until the canvas has drawn, then swaps it at the
  same scale and place (fitted, centred, never enlarged), so nothing jumps.
  Nodes are read-only: dragging, connecting, the arrow keys, Delete, copy,
  cut, paste, undo and redo do nothing. Enter, Space or a click on a node
  follows its link (with `Livewire.navigate` when it's there) or calls the
  page's `node-activate` method. Edges aren't focusable, so Tab moves node to
  node.
- **Edit** is for builders such as the Policy Builder: lanes are `group` nodes
  and blocks are their children. See Edit Mode and Livewire below.

In both interactive modes the canvas sits in `wire:ignore`. The List stays
outside it and re-renders with the component, so the text alternative always
matches the graph. A graph with nothing to draw (empty, or too large) renders
without the canvas, the switch or the script, whatever the mode.

### `<x-strux::flow.legend>`

What each line style in a diagram means, in words. `<x-strux::flow>` renders it
from the graph's `legend()` entries; it also stands alone beside a diagram
drawn some other way.

```blade
<x-strux::flow.legend :entries="[
    ['style' => 'solid', 'label' => 'Granted by a rule'],
    ['style' => 'dashed', 'label' => 'Draft, staged or would'],
    ['style' => 'dotted', 'tone' => 'warning', 'label' => 'Nothing on record explains it'],
]" />
```

Each entry (`style`: `solid`, `dashed` or `dotted`; `label`; `tone`, default
`neutral`) draws a short sample of the line in its tone, then its label, with
"Dashed line:" (and so on) for screen readers. The samples are decorative: the
label carries the meaning. Entries with no label are skipped. The List repeats
the meaning on every dashed or dotted connection ("Leads to: Any Rule (1
Person, Draft)"), matching the legend by style and tone, then by style alone.

### `<x-strux::flow.palette>`

What can be added to an edit-mode diagram, in sections. Every item has a
pointer path (drag it onto a lane) and a keyboard path (its **Add To…** menu of
lanes), and both call the same Livewire method.

```blade
<x-strux::flow.palette
    add="addBlock"
    :targets="['rule-1' => 'Rule 1', 'rule-2' => 'Rule 2']"
    :sections="[
        'Conditions' => [
            ['key' => 'attribute', 'label' => 'Attribute', 'icon' => 'phosphor-tag'],
            ['key' => 'device', 'label' => 'Device', 'icon' => 'phosphor-laptop', 'disabled' => 'Available With Access Control'],
        ],
        'Rules' => [
            ['key' => 'rule', 'label' => 'Add Rule', 'icon' => 'phosphor-plus', 'lane' => false],
        ],
    ]"
/>
```

| Prop | Type | Default | Notes |
|---|---|---|---|
| `sections` | array | `[]` | Section title → list of items: `key`, `label`, `icon`, `description`, `lane` (default `true`: the item goes in a lane) and `disabled` (a reason, shown instead of the description) |
| `targets` | array | `[]` | Lane ID → label: the **Add To…** choices. Pass the lanes' normalized IDs (`FlowGraph::normalizeId()`); others are dropped |
| `add` | string | required | The Livewire method, called as `add(string $itemKey, ?string $laneId)`. It must be a plain method name, or no control renders |
| `label` | string | `Add to the Diagram` | The palette's accessible name (it's a `<nav>`) |

An item that doesn't go in a lane (`'lane' => false`, such as a new lane) has
an **Add** button instead, which calls `add($key, null)`. With no targets, the
menu shows "No Lanes Yet". A disabled item shows its reason and can't be
dragged or added. Item keys are cleaned to `[A-Za-z0-9_-]`.

Dragging carries the item's key under the palette's own MIME type, so
AlpineFlow's drag-from-sidebar never adds a node itself. The diagram works out
the lane under the drop (or none) and calls its `node-add` method, so map
`node-add` on the diagram to the same method the palette's `add` names. The
palette's Alpine component (`struxFlowPaletteItem`) is registered by
`<x-strux::flow.script>`.

### Edit Mode and Livewire

The canvas never changes the graph on its own. Every move, removal and
addition calls an allow-listed method on the enclosing Livewire component,
which accepts it (it changes the graph, and the figure, keyed by the graph's
hash, re-renders) or refuses it (it leaves the graph alone).

```blade
<x-strux::flow :graph="$graph" mode="edit" label="Rules for eng-all" :wire-events="[
    'node-activate' => 'openBlock',
    'node-reparent' => 'moveBlock',
    'node-delete' => 'removeBlock',
    'node-add' => 'addBlock',
]" />
```

| Event | Modes | Livewire method | Called by |
|---|---|---|---|
| `node-activate` | explore, edit | `(string $nodeId)` | Enter, Space or a click on a node without a link |
| `node-reparent` | edit | `(string $nodeId, ?string $fromGroupId, ?string $toGroupId)` | Dragging a `draggable` block onto another lane; the List's **Move To…** |
| `node-delete` | edit | `(string $nodeId)` | Delete or Backspace on a focused `deletable` block; its **Remove** control; the List's **Remove** |
| `node-add` | edit | `(string $itemKey, ?string $groupId)` | A palette item dropped on the diagram (the palette's **Add To…** and **Add** call its `add` method directly) |

The source of truth is `FlowPresenter::WIRE_EVENTS` and
`FlowPresenter::EDIT_SIGNATURES`. An event outside the mode's list, or a method
name that isn't a plain identifier (`[A-Za-z_][A-Za-z0-9_]*`, at most 64
characters), is dropped. Node and lane IDs arrive normalized.

```php
use Livewire\Component;
use BoldlyGrow\Starstrux\Flow\InteractsWithFlow;

class RuleBuilder extends Component
{
    use InteractsWithFlow;

    public function moveBlock(string $nodeId, ?string $fromGroupId, ?string $toGroupId): void
    {
        // The arguments come from the browser: check the block and the lane exist and that
        // this user may make the change. Change the graph to accept the move; to refuse it,
        // leave the graph as it is (the canvas has already snapped back).
    }
}
```

- **Dragging.** AlpineFlow only reparents top-level nodes, so the diagram
  hit-tests the drop against the lanes itself and calls `node-reparent`. It
  then snaps the canvas back to the graph it was rendered with, until the page
  answers, so a refused move never sticks. A drop outside every lane, or back
  on the block's own lane, calls nothing.
- **Removing.** A `deletable` block gets a **Remove** icon button, named
  "Remove {label}"; clicking it never also activates the block. AlpineFlow's
  own delete shortcut stays off.
- **The List is the keyboard path.** Every `draggable` block has **Move To…**
  (the other lanes) and every `deletable` one **Remove**, as `wire:click` calls
  to the same methods. `list-actions` adds the page's own controls to each
  item, such as a lane's menu:
  `:list-actions="fn ($node) => $node->variant === 'group' ? view('rules.lane-menu', ['lane' => $node]) : null"`.
- **No free-form edges.** Connecting stays off: edit mode changes structure
  (blocks in lanes), never wires.

**`BoldlyGrow\Starstrux\Flow\InteractsWithFlow`** is a trait for the Livewire
component that hosts the diagram. Its protected methods send the `flow:*`
events AlpineFlow's canvas listens for when it finds `$wire`:

| Method | Dispatches | Use it to |
|---|---|---|
| `flowReplace(FlowGraph $graph, string $mode = 'edit', array $wireEvents = [])` | `flow:fromObject` | Replace the canvas's nodes and edges without a re-render, laid out afresh and sanitized as the first render was |
| `flowFocus(string $nodeId)` | `flow:focusNode` | Pan and zoom to a node, such as a block just added |
| `flowFitView()` | `flow:fitView` | Fit the whole diagram in its frame |

A graph that changes shape doesn't need them, because the figure re-renders
whole. The events reach every canvas in the component, so keep one diagram per
component.

### Limits

A diagram draws at most 300 nodes and 600 edges. To change the limits, set
`ui.flow.max_nodes` and `ui.flow.max_edges` in any config file; Starstrux
publishes no `config/ui.php`, and the defaults apply without one. Above either
limit the diagram isn't drawn: a **Too Large to Draw** notice gives the counts
and the limits, and the full List shows below it. Collapse before that, for
example with a `more` node reading "And 240 More" that links to the full table.
Calling `LayeredLayout::for()` yourself throws `FlowGraphTooLarge` instead
(with `nodes`, `edges`, `maxNodes` and `maxEdges`). 300 nodes lay out in well
under 50 ms.

### Register AlpineFlow in the App

The package can't import npm modules, so the app provides the engine, as it
does Chart.js. The starter `package.json` doesn't install it: an app that draws
diagrams adds it. Pin the exact version: the alphas have changed their API
between releases.

```bash
npm install --save-exact @getartisanflow/alpineflow@0.2.4-alpha
```

```js
// resources/js/app.js: only pages with an explore or edit diagram download it
window.struxAlpineFlow = () => import('@getartisanflow/alpineflow');
```

```css
/* resources/css/app.css, before the design system's import: AlpineFlow's structural CSS */
@import '@getartisanflow/alpineflow/css';
```

- **Only the core and its structural CSS.** Never import
  `@getartisanflow/alpineflow/theme` (or the Flux theme): `components/flow.css`
  is the theme, mapping AlpineFlow's `--flow-*` variables onto the tokens.
  Never import `/collab`, `/elk` or `/dagre`: the layout is computed in PHP, and
  they pull in optional peers (`yjs`, `elkjs`).
- **Lazily.** Vite splits the engine into its own chunk (about 125 kB gzip,
  most of it d3 and html-to-image, which the component doesn't use).
  `window.struxAlpineFlow` returns the module or a promise of it;
  `<x-strux::flow.script>` awaits it, registers the plugin with `Alpine.plugin()`
  once, and clones the canvas in. Don't register the plugin yourself on
  `alpine:init`: the lazy path is what keeps the engine off pages without a
  diagram.
- **Without it,** diagrams stay static: the SVG and the List, after one console
  warning (`[strux-flow] AlpineFlow isn't registered…`).
- **Upgrades are their own merge request.** Read the upstream migration notes,
  then rerun the CSP checks, the accessibility checks and the screenshots in
  both modes.

Diagrams are opt-in, page by page. An explore or edit `<x-strux::flow>`
includes `<x-strux::flow.script>` itself, so nothing about diagrams loads on a
page without one. A page whose diagram first arrives in a Livewire update (a
tab, a filter, a modal) includes the script once in its first render, because
an inline script inside morphed content doesn't run:

```blade
<x-strux::flow.script />
```

It registers once, however many times it's included (the `window.__struxFlow`
guard).

### CSP Rules

Diagrams run under the strict CSP on Livewire's CSP-safe Alpine
(`csp_safe => true`): no `'unsafe-eval'`, no new directives and no CDN, because
Vite bundles the engine and the app serves it from `'self'`. Every view in
`components/flow/` follows these rules. `tests/FlowTest.php` checks the views;
an app that draws diagrams should check a rendered page under its real CSP
header too.

- No `=>`, backtick, `...`, `JSON.`, `Object.` or dynamic bracket access
  (`node[key]`) inside any `x-*`, `:*` or `@*` attribute. Logic lives in
  registered JavaScript (`Alpine.data('struxFlow')`).
- No inline `on*` handler, and no `x-html`.
- Every inline `<script>` carries `@cspNonce`. The config is data, not script:
  `<script type="application/json" data-flow-config>@json($config)</script>`,
  and Blade's `@json` hex-escapes `<`, `>`, `&`, `'` and `"`.
- The canvas's `x-data` is `flowCanvas($struxFlowConfig)`: a registered data
  provider called with a magic's value, which the CSP parser can evaluate. The
  magic returns a fresh copy of the parsed config, never the `<script>` element
  (the CSP build refuses script elements in expressions).
- Node templates use dot access only (`node.data.label`,
  `badge in node.data.badges`).
- The canvas config is built from scratch in `FlowPresenter::canvasConfig()`,
  never passed through from the caller, so `labelHtml`, inline styles and
  caller classes can't reach the canvas. Labels reach it through `x-text` only.
- The canvas template is marked `data-flow-template`, not `data-flow-canvas`:
  AlpineFlow's own `$flow` magic looks up the closest `[data-flow-canvas]`.

AlpineFlow sets element styles through the CSSOM, which `style-src` doesn't
govern, so the canvas raises no style violations either.

**Don't use WireFlow's Blade components** (`getartisanflow/wireflow`). They
write `x-data="flowCanvas(JSON.parse('…'))"`, `Object.assign(…)` and arrow
functions into attributes, which the CSP-safe build can't run ("Undefined
variable: JSON", "Undefined variable: Object"), and they're styled for Flux UI.
There's no need for the Composer package either: `InteractsWithFlow` does what
its `WithWireFlow` trait does.

Check a page with a new diagram in a production build (`npm run build`) with
the app's real CSP header, and look for CSP violations in the console. An app
that turns the header off under `npm run dev` won't see them there.

### Accessibility

Diagrams meet WCAG 2.2 AA, like every component.

- **The List view is the text alternative** (WCAG 1.1.1 and 1.3.1), in every
  mode. It has one section per column, under a heading (`heading-level`), and
  nodes without a column go under "Other". Each node comes in reading order
  with its link, sublabel, badges as text and `meta` sentence, then "Leads
  to: …" and "Comes from: …" with each edge's label and, for dashed and dotted
  lines, what the legend says the style means. A group's children are a nested
  list.
- **The SVG is `role="img"`**, named by the caption and described by the
  summary and a line pointing at the List ("Switch to the List view to read
  every item and connection."). Every node and edge has a `<title>` with its
  full text.
- **The canvas** keeps AlpineFlow's `role="application"` and its label, plus an
  `aria-describedby` line: "Tab moves between items. Enter opens one. Escape
  leaves the diagram." Each node is named by its label, sublabel, badges and
  `meta`. AlpineFlow's `aria-selected` is removed from nodes and edges, because
  a node's `role="group"` and an edge's role-less `<g>` don't allow it;
  selection shows as the focus ring, and AlpineFlow's live region announces it.
- **Keyboard.** Tab and Shift+Tab move between nodes in layout order, Enter (or
  Space) opens one, and Escape returns focus to the frame. The arrow keys never
  move a node, in either mode. The zoom controls are named buttons, **Zoom
  In**, **Zoom Out** and **Fit View**, in a `role="toolbar"` named "Diagram
  Controls". The **Graph** \| **List** switch is a button group with
  `aria-pressed`.
- **The List by default under 1024 px** (WCAG 1.4.10). Below that width, which
  includes high browser zoom, the List shows first. The viewer's choice is
  remembered for the browser session (`sessionStorage`; a private window
  doesn't remember it). Until Alpine starts, and with JavaScript off, both
  views show.
- **Never colour alone** (WCAG 1.4.1). Give every tone a word (a badge) or a
  line style as well, and name each line style the graph uses with `legend()`:
  the legend shows it in words, and the List repeats it on every connection.
- **Contrast.** Text reaches 4.5:1, and lines, arrows and node edges 3:1
  against the canvas, in both modes: tone lines use the 600 steps in light and
  the 400 steps in dark, tone text the 700 and 300 steps (warning text is one
  step darker, 800, in light). Focus is the design system's 2px accent outline
  on every node and control, at 3:1 against the canvas. axe reports no contrast
  or ARIA findings on the SVG, the List or the canvas, in light or dark.
- **Reduced motion.** Nothing animates by default. AlpineFlow's own
  `prefers-reduced-motion` check stays on, and the viewport transition is off
  under the media query.
- **Edit mode** gives every pointer action a keyboard path that calls the same
  method (WCAG 2.1.1): Delete or the block's **Remove** to remove it, the
  List's **Move To…** to move it, and the palette's **Add To…** (or **Add**) to
  add one. The Remove control is a 24 × 24 px target.

## Feedback

### `<x-strux::alert>`

| Prop | Type | Default | Options |
|---|---|---|---|
| `type` | string | `info` | `success`, `warning`, `error`, `info` |
| `title` | string | `null` | |
| `dismissible` | bool | `false` | Alpine-powered dismiss |

Named slot: `$actions` for action links.

```blade
<x-strux::alert type="warning" title="Token expiring" dismissible>
    Reconnect Okta to keep sync running.
    <x-slot:actions>
        <a href="#">Reconnect</a>
        <a style="color: var(--fg-3)">Remind me later</a>
    </x-slot:actions>
</x-strux::alert>
```

### `<x-strux::toast.container>`

The page's toast stack, for the result of an action the user just took.
`layouts.app` renders it once on every page. Toasts look the same as Filament's
notifications (`components/toast.css` styles both), and on a page where
Filament runs, the stack hands each toast to Filament's notifications so the
page has one stack.

```php
use BoldlyGrow\Starstrux\Toast;

// For the page a redirect lands on
Toast::success('Settings Saved');
return redirect()->route('settings.show');

// On the current page, from a Livewire component
$this->dispatch(Toast::EVENT, ...Toast::payload('success', 'Sync Started', 'The first sync takes a few minutes.'));
```

From JavaScript: `window.dispatchEvent(new CustomEvent('strux-toast', { detail: { status: 'info', title: 'Copied' } }))`.

A toast has a `status` (`success`, `info`, `warning` or `danger`), a short
past-tense `title` in Title Case and an optional `body`. It closes after 6
seconds, or `duration` milliseconds; `persistent: true` keeps it until it's
dismissed. Errors the user has to act on aren't toasts: show them where the
fix is.

### `<x-strux::modal>`

A native `<dialog>` run by `struxDialog`, opened by any element with
`data-strux-open="{id}"` or the `strux-open-dialog` event. `id` is required; `size` is `sm`, `md` (default), `lg` or `xl`.

```blade
<x-strux::button data-strux-open="confirm-delete" text="Delete Workspace" variant="danger" />

<x-strux::modal id="confirm-delete">
    <x-strux::modal.header divider title="Delete Workspace?" />
    <x-strux::modal.body>
        The workspace and its 1,379 directory users are removed.
    </x-strux::modal.body>
    <x-strux::modal.footer divider>
        <x-strux::button data-strux-close variant="secondary-outline" text="Cancel" />
        <x-strux::button variant="danger" text="Delete" wire:click="delete" />
    </x-strux::modal.footer>
</x-strux::modal>
```

The modal is a named dialog: `role="dialog"`, `aria-modal="true"` and
`aria-labelledby="{id}-label"`, the ID `<x-strux::modal.header title="…">` gives
its `<h2>`. A header that writes its own heading gives it that ID, or the
modal a matching `aria-labelledby`. `<x-strux::overlay.script>`, which
`<x-strux::layouts.app>` loads on every page, runs the dialog: focus,
the Tab wrap, Escape, and focus back to the opener. Another layout that renders modals includes
`<x-strux::overlay.script />` once.

### `<x-strux::dropdown>`

```blade
<x-strux::dropdown align="end" icon="phosphor-dots-three-vertical" label="Workspace Actions">
    <x-strux::dropdown.item href="/settings" icon="phosphor-gear-six">Settings</x-strux::dropdown.item>
    <x-strux::dropdown.divider />
    <x-strux::dropdown.item as="button" icon="phosphor-trash" wire:click="delete">Delete</x-strux::dropdown.item>
</x-strux::dropdown>
```

An icon-only trigger (`icon` with no `triggerLabel`) shows its `label` as a
tooltip on hover and keyboard focus. Its button triggers (`nav`, or `icon`
alone) are small (32px) unless `size` says otherwise (`md`, `lg`), to match
the buttons beside them; in a button group or a header the row sizes them. Name a menu for what it belongs to,
"{Title} Actions" ("Workspace Actions"), not "More Actions".

Menus and tooltips open in the browser's top layer, so no container clips
or offsets them, inside a dialog or a container query too.
