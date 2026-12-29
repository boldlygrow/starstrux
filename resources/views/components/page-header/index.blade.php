{{--
    <x-strux::page-header> — The page's header band: what the page is, what you
    can do on it, and its views. It's the same 60px band as the section
    panel's header row and a Filament table's header, so their bottom lines
    meet. Put it first in the page, before its <x-strux::page-body>: in
    <x-strux::layouts.app> it then sits on the shell above the page's inset
    (see "In the shell" below). A Livewire page puts both in its root.

    The title is the page's breadcrumb in text-h1 (16px): its parents as text
    links, then the page in ink ("Okta / Groups / dept-eng"). A list page has a
    title, a one-line description and one primary action. A record page also
    shows its IDs (copyable code chips, the same height as the badges), then
    its state and other badges, at the right end of the tabs row, and its sync
    time at the end of the description; other dates and facts belong in the
    page's cards.

    Props
        title         string — the page title, in Title Case (or use the       null
                      `title` slot)
        description   string — one line under the title (or the slot)          null
        crumbs        list of ['label' => string, 'href' => ?string] — the     null
                      page's parents, outermost first. Null asks
                      BoldlyGrow\Starstrux\Breadcrumbs, which the app registers
                      (usually from the current route); [] shows the
                      title alone
        eyebrow       string — a short label above the title, such as the      null
                      record type. Only shown when the page has no crumbs
        status        'success' | 'warning' | 'danger' | 'info' | 'neutral'    null
                      — the record's state, a badge after the IDs at the
                      right end of the tabs row. Needs `statusLabel`
        statusLabel   string — the state in words ("Connected")               null
        icon          no longer shown: the breadcrumb says what the page is   null
                      (and an `avatar` slot isn't shown either)
        tabsLabel     string — the accessible name of the tabs row              'Page Views'
        form          string — on a form page, the form's id: the header shows    null
                      the form's Save (filled, `type="submit"` with this
                      `form`, so it submits from outside the form, Livewire's
                      wire:submit included) at the title row's right, after
                      any "…"; the form keeps no buttons at its end
        submitText    string — Save's label ("Create Workspace")                 'Save Changes'
        submitTarget  string — the Livewire action Save runs, to show its        null
                      spinner while it does (wire:target)
        cancelHref    string — where Cancel goes; without it, no Cancel          null

    Slots
        title         rich title markup, instead of the prop
        description   rich description markup, instead of the prop
        breadcrumb    an <x-strux::breadcrumb> shown above the title, instead of
                      the eyebrow (prefer `crumbs`)
        ids           the record's IDs, each an <x-strux::code-chip> with its
                      column as its `prefix`, at the right end of the tabs
                      row, before the state and badges: the record's own
                      `id` first, then its `handle` if it has one. When the
                      row runs out of room the first one truncates, and the
                      shorter ones after it keep their width
        badges        status badges (<x-strux::badge rounded="md">), after the
                      state
        trailing      a small icon toggle at the bar's right end, after the
                      state and badges: <x-strux::page-header.bookmark>
        meta          short facts in mono, the sync time and dates, at the
                      end of the description's line (a dot between each)
        primary       the page's main action, the one it's for (New
                      Workspace, Open App): a secondary-outline button,
                      with a `prefix-icon` so a narrow header can show it
                      as its icon alone (see Notes). Filled buttons only
                      submit a form
        menu          <x-strux::dropdown.item> rows for the "{Title} Actions" menu,
                      the "…" joined after the main action: every other
                      action, a destructive one last
        actions       older: more buttons between the main action and the
                      "…". Put them in `menu` instead
        tabs          <x-strux::page-header.tab> links, in a row under the band
        formActions   custom Cancel and Save buttons in place of the ones
                      `form` draws, for a Save that needs more (a split
                      button, a confirmation)

    Notes
        The title row carries data-slot="page-header-title" and the bar
        data-slot="page-header-bar": design-review's surface scan reads them
        to check the shell's lines, so keep them.
        In the shell (from `md` up, in a page with a page-body) the header is
        two fixed rows whose lines continue the nav panel's across the
        screen: the 60px title row, holding the title, one line of
        description ending in `meta`, and the actions on one line; then the
        44px bar, holding the tabs with the IDs, state and badges at its
        right end, or, without tabs, the IDs, state and badges alone. A page
        with neither has no bar, and the inset starts under the title row:
        a simple form (one section), or a list without views by exception.
        A wizard form puts its sections in the bar as anchor tabs
        (`href="#hosting"`, to a form section's `id`), none marked active. The eyebrow and the
        `breadcrumb` slot aren't shown there: use `crumbs`. Below `md` the
        header scrolls with the page (a form's stays, for its Save), the IDs
        and state take a row under the tabs, and it lays out as described
        next.

        The band keeps a 60px minimum and grows when it holds an eyebrow,
        description and meta together. The title doesn't wrap, and the
        page's own name stays whole while its parents give way: they
        shorten first (<x-strux::crumb-trail>), and only a name wider than
        the whole row truncates. When the actions don't fit beside a title
        of 12rem, they wrap to their own line under it.

        A narrow title row (under 36rem: a phone, or a window under about
        900px with the nav panel docked beside the page) shows less, and
        the row stays 60px:
        - the title is the page's own name alone, at its 16px;
        - the line under it holds only the nearest parent, a link, the way
          back; the description and the sync time go;
        - the main action, when it's one button with an icon and words,
          shows its icon alone, the same 38px square as the "…" it joins.
          Its words stay its accessible name (`aria-label`) and show in a
          tooltip on hover and keyboard focus. An action without an icon,
          and a form's Cancel and Save, keep their words a size down
          (32px), the "…" with them.
        Above 36rem nothing changes. The title row is a container named
        `page-header` for it, and the sizes are in
        `resources/css/components/page-header.css`.

        The IDs, state and badges keep to one row, under the title or in
        the tabs row: when it runs out of room the first ID chip shortens
        (its full value shows on hover, and its button still copies all of
        it), so the state doesn't drop to a row of its own. Under the
        title, the row breaks only when even the shortened chip doesn't fit
        (a narrow window), and on a phone it wraps as it comes. The sync
        time, at the end of the description, truncates with it.
        In the tabs row the state, badges and bookmark always show whole:
        the state is a word. From `md` the tabs keep their width while
        those fit beside them, and scroll when they don't; below it the
        IDs, state and badges have a row of their own. The IDs take the
        room left, the first one shortening; under 20rem of room only the
        first shows, and under 7rem none, so an ID goes whole.
        Tabs are links between pages (or Livewire views), each with its own
        URL, not panels in the page: pass `active` on the current one, and add
        `wire:navigate` if the app uses it. For panels inside one page, use
        <x-strux::tabs> below the header instead.
        The "…" is an <x-strux::dropdown> (the `struxDropdown` Alpine
        component, CSP-safe): its button, "page-actions-{slug of the
        menu's name}", labels the menu, and the menu opens from its end
        edge in the top layer, so it's never under the bar or clipped.
        Ruleset-level permissions aren't enforced by the component: wrap
        each action in @can like any other control.

    Examples
        // A form page: Cancel and Save in the header, none at the form's end
        <x-strux::page-header title="New Workspace" form="new-workspace" submit-text="Create Workspace" submit-target="save" :cancel-href="route('workspaces.index')" />

        // List page
        <x-strux::page-header title="Directory Users" description="Everyone your HR source and identity providers know about.">
            <x-slot:primary>
                <x-strux::button variant="secondary-outline" text="Import Users" prefix-icon="phosphor-upload-simple" />
            </x-slot:primary>
        </x-strux::page-header>

        // Record page with its trail, state, actions, a menu and tabs
        <x-strux::page-header title="Engineering" :crumbs="[['label' => 'Okta', 'href' => route('okta.overview')], ['label' => 'Groups', 'href' => route('okta.group.index')]]">
            <x-slot:badges>
                <x-strux::badge rounded="md" tone="success">Additive</x-strux::badge>
            </x-slot:badges>
            <x-slot:ids>
                <x-strux::code-chip value="oktgrp_01hq8xyzabc123def456ghi789" />
            </x-slot:ids>
            <x-slot:meta>
                <span>Synced 2026-11-11 14:05 UTC</span>
            </x-slot:meta>
            <x-slot:primary>
                <x-strux::button variant="secondary-outline" prefix-icon="phosphor-arrows-clockwise" text="Sync Now" />
            </x-slot:primary>
            <x-slot:menu>
                <x-strux::dropdown.item href="#">Change Mode</x-strux::dropdown.item>
                <x-strux::dropdown.item href="#">Rename</x-strux::dropdown.item>
                <x-strux::dropdown.item href="#" class="text-destructive">Retire Group</x-strux::dropdown.item>
            </x-slot:menu>
            <x-slot:tabs>
                <x-strux::page-header.tab :href="route('okta.groups.members', $group)" active :badge="1379">Members</x-strux::page-header.tab>
                <x-strux::page-header.tab :href="route('okta.groups.apps', $group)">Apps</x-strux::page-header.tab>
                <x-strux::page-header.tab :href="route('okta.groups.activity', $group)">Activity</x-strux::page-header.tab>
            </x-slot:tabs>
        </x-strux::page-header>
--}}
@props([
    'title' => null,
    'description' => null,
    'crumbs' => null,
    'eyebrow' => null,
    'icon' => null,
    'status' => null,
    'statusLabel' => null,
    'tabsLabel' => 'Page Views',
    'form' => null,
    'submitText' => 'Save Changes',
    'submitTarget' => null,
    'cancelHref' => null,
])

@php
    $crumbs ??= \BoldlyGrow\Starstrux\Breadcrumbs::current();
    $hasBreadcrumb = isset($breadcrumb) && $breadcrumb->isNotEmpty();
    $hasBadges = isset($badges) && $badges->isNotEmpty();
    $hasIds = isset($ids) && $ids->isNotEmpty();
    $hasMeta = isset($meta) && $meta->isNotEmpty();
    $hasActions = isset($actions) && $actions->isNotEmpty();
    $hasPrimary = isset($primary) && $primary->isNotEmpty();
    $hasMenu = isset($menu) && $menu->isNotEmpty();
    // A form page's Cancel and Save, at the title row's right: the form's own buttons live here, not at its end
    $hasFormActions = filled($form) || (isset($formActions) && $formActions->isNotEmpty());
    // The menu's name: "{Title} Actions", from the title prop, or the title slot's text
    $titleText = trim(strip_tags((string) ($title ?? '')));
    $menuName = $titleText !== '' ? "{$titleText} Actions" : 'More Actions';
    // The "…" button's id, which labels its menu: stable across renders, from the menu's name
    $menuId = 'page-actions-' . \Illuminate\Support\Str::slug($menuName);
    $hasTabs = isset($tabs) && $tabs->isNotEmpty();
    $hasStatus = filled($statusLabel) && in_array($status, ['success', 'warning', 'danger', 'info', 'neutral'], true);
    // The record's IDs, state and badges: at the right end of the tabs row, or without tabs, under the title (in the
    // shell, in the bar under it). The sync time and dates (`meta`) end the description's line.
    $hasTrailing = isset($trailing) && $trailing->isNotEmpty();
    $hasTail = $hasStatus || $hasBadges || $hasIds || $hasTrailing;
    // The nearest parent, which a narrow title row shows on the line under the page's name
    $nearest = $crumbs === [] ? null : $crumbs[array_key_last($crumbs)];
    // A narrow title row shows the main action as its icon alone, its label its name and its tooltip, when it's one
    // button with an icon and words and no form's Cancel and Save sit beside it. Otherwise the buttons keep their
    // words, a size down.
    $actionLabel = $hasPrimary && ! $hasActions && ! $hasFormActions
        ? \BoldlyGrow\Starstrux\View\Support\HeaderAction::label((string) $primary)
        : null;
    $narrowActions = $actionLabel !== null ? 'icon' : ($hasPrimary || $hasActions || $hasFormActions ? 'small' : null);
@endphp

<header data-slot="page-header" {{ $attributes->class(['shrink-0 text-foreground']) }}>
    {{-- 60px with its line, the same as the section panel's header row, so the two lines meet: 10px above and below
         fits a 38px primary button (and the 32px small ones). A band with an eyebrow or a description grows past
         it. When the actions don't fit beside the title (a phone), they move to their own line under it instead
         of squeezing the title and running off the edge. The title keeps at least 12rem, and the actions can
         shrink to the band's width, so on the narrowest screens they wrap among themselves. --}}
    {{-- In the shell (`shell:`, from md up) the band is exactly 60px and never wraps: the title, one line
         of description ending in the sync time (`meta`), and the actions. Its line meets the nav panel header's. --}}
    {{-- A container (`page-header`): while it's narrower than 36rem (a phone, or a window under about 900px with the nav
         panel docked) the title holds only the page's own name, the line under it only the nearest parent, and the
         actions take less room (components/page-header.css). The row's width never depends on what's in it, so its
         contents can change with it. --}}
    <div data-slot="page-header-title" class="@container/page-header min-h-15 flex flex-wrap items-center gap-x-4 gap-y-3 border-b px-4 py-2.5 shell:relative shell:h-15 shell:min-h-0 shell:flex-nowrap shell:py-0">
        <div class="flex min-w-0 flex-1 basis-48 flex-col gap-0.5 shell:gap-0">
            @if ($hasBreadcrumb)
                <div class="text-xs shell:hidden">{{ $breadcrumb }}</div>
            @elseif (filled($eyebrow) && $crumbs === [])
                <p class="eyebrow text-xs shell:hidden">{{ $eyebrow }}</p>
            @endif

            <h1 class="font-heading min-w-0 truncate text-h1 font-semibold @max-xl/page-header:[&_[data-slot=crumb-trail-parents]]:hidden">
                <x-strux::crumb-trail :crumbs="$crumbs">{{ $title }}</x-strux::crumb-trail>
            </h1>

            @if (filled($description) || $hasMeta || $nearest !== null)
                {{-- The sync time and dates (`meta`) end the description's line, in mono, a dot between each. On a
                     narrow title row the line holds the nearest parent alone, the way back, and the description and
                     times go. --}}
                <p @class([
                    'truncate text-sm font-normal',
                    'hidden @max-xl/page-header:block' => ! filled($description) && ! $hasMeta,
                    '@max-xl/page-header:hidden' => $nearest === null,
                ])>
                    @if ($nearest !== null)
                        <span data-slot="page-header-parent" class="hidden @max-xl/page-header:inline">@if (filled($nearest['href'] ?? null))<x-strux::text-link :href="$nearest['href']" class="font-medium">{{ $nearest['label'] }}</x-strux::text-link>@else<span class="text-subtle font-medium">{{ $nearest['label'] }}</span>@endif</span>
                    @endif
                    @if (filled($description) || $hasMeta)
                        <span class="@max-xl/page-header:hidden">@if (filled($description)){{ $description }}@endif
                        @if ($hasMeta)@if (filled($description))<span class="text-subtle" aria-hidden="true"> · </span>@endif<span class="text-subtle font-mono text-xs [&>*+*]:before:content-['_·_']">{{ $meta }}</span>@endif</span>
                    @endif
                </p>
            @endif

            @if ($hasTail && ! $hasTabs)
                {{-- The IDs, then the state and other badges last, on one row. From sm up the first ID chip starts at
                     7rem (its column, a few characters and its copy button) and grows to its full width, so the row
                     breaks only when even that doesn't fit, and the chip truncates before the state moves. The ids
                     wrapper is display: contents, so its chips are items of this row. On a phone the row wraps as
                     it comes. In the shell the row sits in the 44px bar under the title row (absolute, over the
                     bar's empty box), on one line, at its right end, where a tabs row puts them too. --}}
                <div data-slot="page-header-bar" class="mt-1.5 flex min-w-0 flex-wrap items-center gap-2 shell:absolute shell:inset-x-0 shell:top-15 shell:mt-0 shell:h-11 shell:flex-nowrap shell:justify-end shell:overflow-hidden shell:px-4">
                    @if ($hasIds)
                        <div class="contents *:shrink-0 [&>*:first-child]:min-w-28 [&>*:first-child]:shrink sm:[&>*:first-child]:max-w-max sm:[&>*:first-child]:grow sm:[&>*:first-child]:basis-28">{{ $ids }}</div>
                    @endif
                    @if ($hasStatus)
                        <x-strux::badge rounded="md" :tone="$status" class="shrink-0">{{ $statusLabel }}</x-strux::badge>
                    @endif
                    @if ($hasBadges)
                        <div class="flex shrink-0 items-center gap-2">{{ $badges }}</div>
                    @endif
                    @if ($hasTrailing)
                        <div data-slot="page-header-trailing" class="flex shrink-0 items-center">{{ $trailing }}</div>
                    @endif
                </div>
            @endif
        </div>

        @if ($hasActions || $hasPrimary || $hasMenu || $hasFormActions)
            <div data-slot="page-header-actions" @if ($narrowActions) data-narrow="{{ $narrowActions }}" @endif class="flex max-w-full flex-wrap items-center gap-2 shell:shrink-0 shell:flex-nowrap">
                {{-- The page's main action (`primary`), any other `actions`, then the "…" menu with the rest, joined in one
                     group: every one an outline button, 38px, whatever a page passes --}}
                @if ($hasActions || $hasPrimary || $hasMenu)
                <x-strux::button-group size="md" variant="secondary-outline" :aria-label="$titleText !== '' ? $titleText : 'Page'" class="max-w-full shrink-0">
                    @if ($actionLabel !== null)
                        {{-- Its label names it and is its tooltip, which shows only while the label doesn't --}}
                        <x-strux::tooltip :text="$actionLabel" data-slot="page-header-action">{!! \BoldlyGrow\Starstrux\View\Support\HeaderAction::named((string) $primary, $actionLabel) !!}</x-strux::tooltip>
                    @elseif ($hasPrimary)
                        {{ $primary }}
                    @endif
                    @if ($hasActions)
                        {{ $actions }}
                    @endif
                    @if ($hasMenu)
                        {{-- Named "{Title} Actions", shown as a tooltip too --}}
                        <x-strux::dropdown align="end" :label="$menuName" :id="$menuId">
                            <x-slot:trigger>
                                <x-strux::tooltip :text="$menuName">
                                    <x-strux::button
                                        variant="secondary-outline"
                                        icon="phosphor-dots-three-vertical"
                                        :id="$menuId"
                                        data-dropdown-trigger
                                        aria-haspopup="menu"
                                        aria-expanded="false"
                                        :aria-controls="$menuId . '-menu'"
                                        :aria-label="$menuName"
                                    />
                                </x-strux::tooltip>
                            </x-slot:trigger>
                            {{ $menu }}
                        </x-strux::dropdown>
                    @endif
                </x-strux::button-group>
                @endif
                @if ($hasFormActions)
                    {{-- A form's Cancel (muted outline) and Save (filled: it submits), apart from the group: they do
                         different things. Save is rightmost and submits the form by id (`form`), from outside it. --}}
                    <div data-slot="page-header-form" data-button-size="md" class="flex shrink-0 items-center gap-2">
                        @if (isset($formActions) && $formActions->isNotEmpty())
                            {{ $formActions }}
                        @else
                            @if (filled($cancelHref))
                                <x-strux::button as="a" :href="$cancelHref" variant="secondary" text="Cancel" />
                            @endif
                            <x-strux::button type="submit" :form="$form" :text="$submitText" :wire:target="$submitTarget" />
                        @endif
                    </div>
                @endif
            </div>
        @endif
    </div>

    @if ($hasTabs)
        {{-- From md the tabs keep their full width while the state, badges and bookmark fit beside them; the IDs
             only take the room left over. When even the state wouldn't fit, the tabs scroll: the state is a word,
             and stays whole. Below md the row wraps, and the IDs, state and badges take a row of their own under the
             tabs, from its start. --}}
        <div data-slot="page-header-bar" class="flex items-stretch gap-x-6 border-b px-4 max-md:flex-wrap shell:h-11">
            <nav aria-label="{{ $tabsLabel }}" class="flex min-w-0 gap-x-6 overflow-x-auto">
                {{ $tabs }}
            </nav>
            @if ($hasTail)
                {{-- The IDs, then the state and other badges last. Not clipped itself, so it's never narrower than
                     the state, badges and bookmark; the tabs give way instead, or below md the row wraps. --}}
                <div class="flex grow items-center justify-end gap-2 py-1.5 max-md:w-full max-md:justify-start">
                    @if ($hasIds)
                        {{-- The room the rest leaves (w-0 grow: no width of its own), a container, so the IDs sit at
                             its end (below md, on their own row, its start). The first one shortens; under 20rem of
                             room only the first shows, and under 7rem none, so an ID goes whole, never as a sliver. --}}
                        <div class="@container/ids flex w-0 min-w-0 grow justify-end max-md:justify-start">
                            <div class="flex min-w-0 items-center gap-2 overflow-hidden *:shrink-0 [&>*:first-child]:shrink @max-xs/ids:[&>*:not(:first-child)]:hidden @max-[7rem]/ids:hidden">{{ $ids }}</div>
                        </div>
                    @endif
                    @if ($hasStatus)
                        <x-strux::badge rounded="md" :tone="$status" class="shrink-0">{{ $statusLabel }}</x-strux::badge>
                    @endif
                    @if ($hasBadges)
                        <div class="flex shrink-0 items-center gap-2">{{ $badges }}</div>
                    @endif
                    @if ($hasTrailing)
                        <div data-slot="page-header-trailing" class="flex shrink-0 items-center">{{ $trailing }}</div>
                    @endif
                </div>
            @endif
        </div>
    @elseif ($hasTail)
        {{-- In the shell, a record page without tabs still has the 44px bar, so its line meets the nav's; the IDs,
             state and badges sit over it (above). A page with nothing for the bar (a simple form, a list without
             views) has none, and the inset starts under the title row. --}}
        <div class="hidden h-11 border-b shell:block"></div>
    @endif
</header>
