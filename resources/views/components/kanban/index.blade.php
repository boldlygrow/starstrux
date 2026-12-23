{{--
    <x-strux::kanban> — A board of status columns holding cards: joiner and
    leaver runs, access requests, reviews, tickets. Cards move by drag and
    drop (Livewire's wire:sort, part of Livewire 4 and its strict-CSP build)
    or, from the keyboard, through a "Move to…" item in each card's menu. The
    board keeps no state: the Livewire component owns the columns, the cards,
    what is collapsed or hidden, and the polling.

    Props
        id       string — prefix for the column and tab ids; also the
                 default wire:sort group                                   'kanban'
        label    string — the board's accessible name                      'Board'
        columns  array — [['key' => 'todo', 'title' => 'To Do',
                 'count' => 3], …]. Turns on the narrow view: while the
                 board is under 48rem wide, a tab strip shows one column
                 at a time. Without it, the columns scroll sideways.       []
        active   string|null — the column the narrow view opens on         first key
        lanes    bool — the slot holds .lane rows (swimlanes), which
                 scroll sideways on a narrow board                         false
        level    2 to 5 — heading level of the column and lane titles;
                 card titles are one below. Defaults to the level of the
                 <x-strux::page-body level="…"> around it, else 2: under
                 the page header, columns are h2 and cards h3              2

    Slots
        toolbar  above the board, usually <x-strux::kanban.toolbar>          optional
        default  .column elements (with .hidden last), or .lane rows

    Subcomponents
        Board    .toolbar, .view-switch + .view-switch-item, .filter,
                 .search, .lane
        Columns  .column (status icon, title, a count or "3 / 5" against a
                 limit, quick add, menu, a collapsed strip, a cap with a
                 link to the full list), .hidden + .hidden-item (the hidden
                 columns, listed at the end)
        Cards    .card (title, status icon or lead, meta line, menu, body,
                 footer, actions) and its parts: .priority (signal bars),
                 .date (YYYY-MM-DD, the full UTC time in a tooltip),
                 .assignees (round avatars), .chip, .fields + .field,
                 .progress

    Drag and drop (Livewire)
        Give each .column a `sort` method and each .card a `key`:
            <x-strux::kanban.column key="approved" title="Approved" sort="move">
                <x-strux::kanban.card :key="$request->id" … />
        Livewire calls move($cardKey, $position, $columnKey). The columns
        share the board's group, so cards cross between them. A card is
        picked up by its handle only, so its text stays selectable. With
        `tilt` (on by default) the card in hand lifts at an angle with a
        shadow (Sortable's fallback drag, set through wire:sort:config and
        tested under the CSP build), and a dashed slot marks where it will
        land. A `locked` column takes no drops (its move method should
        refuse them too), a card with :draggable="false" stays put, and the
        move method can ask for confirmation before a real action (approve,
        revoke).

    Notes
        The narrow tabs are the `struxTabs` Alpine component
        (<x-strux::tabs.script>, CSP-safe), with the columns as their
        panels: click a tab, or Left and Right (Home and End) along the
        strip, and the board shows that column; only the selected tab is in
        the tab order. The choice survives a Livewire poll or morph. Columns
        are 20rem wide; give the board a height (class="h-full") so they can
        grow, and the board, not the page, scrolls sideways.
        The board is a size container named kanban. Its menus and tooltips
        open in the browser's top layer, so nothing clips them. Render the
        card drawer (a describe-sidebar overlay) outside it.

    Examples
        <x-strux::kanban id="tickets" label="Connector Tickets" :columns="$columns" class="h-full">
            <x-slot:toolbar>
                <x-strux::kanban.toolbar>
                    <x-strux::kanban.filter icon="phosphor-user" label="Assignee" />
                </x-strux::kanban.toolbar>
            </x-slot:toolbar>
            <x-strux::kanban.column key="todo" title="To Do" :count="2" sort="move">
                <x-strux::kanban.card key="TC-201" title="Rotate the Okta API token" action="open('TC-201')" overlay="ticket-drawer">
                    <x-slot:footer>
                        <x-strux::kanban.priority level="high" />
                        <x-strux::kanban.date at="2026-12-20" due />
                    </x-slot:footer>
                </x-strux::kanban.card>
                <x-strux::kanban.card key="TC-204" title="Map Workday departments to groups" action="open('TC-204')">
                    <x-slot:footer>
                        <x-strux::kanban.priority level="normal" />
                        <x-strux::kanban.assignees :people="[['name' => 'Priya Natarajan', 'initials' => 'PN']]" />
                    </x-slot:footer>
                </x-strux::kanban.card>
            </x-strux::kanban.column>
            <x-strux::kanban.column key="doing" title="In Progress" :count="2" icon="phosphor-circle-half" tone="info" sort="move">
                <x-strux::kanban.card key="TC-198" title="Retry failed Slack invites" action="open('TC-198')">
                    <x-slot:footer>
                        <x-strux::kanban.priority level="urgent" />
                        <x-strux::kanban.assignees :people="[['name' => 'Dana Ruiz', 'initials' => 'DR']]" />
                    </x-slot:footer>
                </x-strux::kanban.card>
                <x-strux::kanban.card key="TC-195" title="Connect the GitHub organization" action="open('TC-195')">
                    <x-slot:footer>
                        <x-strux::kanban.priority level="low" />
                        <x-strux::kanban.date at="2026-12-23" />
                    </x-slot:footer>
                </x-strux::kanban.card>
            </x-strux::kanban.column>
            <x-strux::kanban.column key="done" title="Done" :count="1" icon="phosphor-check-circle" tone="success" sort="move">
                <x-strux::kanban.card key="TC-190" title="Sync leavers from Workday" action="open('TC-190')">
                    <x-slot:footer>
                        <x-strux::kanban.assignees :people="[['name' => 'Ravi Menon', 'initials' => 'RM']]" />
                    </x-slot:footer>
                </x-strux::kanban.card>
            </x-strux::kanban.column>
        </x-strux::kanban>
--}}
@props([
    'id' => 'kanban',
    'label' => 'Board',
    'columns' => [],
    'active' => null,
    'lanes' => false,
    'level' => null,
])

@php
    $opening = $active ?? ($columns[0]['key'] ?? null);
    $tabbed = count($columns) > 0 && ! $lanes;
@endphp

<section id="{{ $id }}" aria-label="{{ $label }}" data-kanban-board
    @if ($tabbed) x-data="struxTabs" data-strux-tabs @endif
    {{ $attributes->class(['@container/kanban flex min-h-0 min-w-0 flex-col gap-3 text-default']) }}>
    @isset($toolbar)
        <div class="min-w-0">{{ $toolbar }}</div>
    @endisset

    @if ($tabbed)
        {{-- Narrow boards only: one tab per column, the columns are the panels --}}
        <div role="tablist" aria-label="Columns" aria-orientation="horizontal" x-on:keydown="tabsMove" class="flex shrink-0 gap-4 overflow-x-auto border-b border-base @min-[48rem]/kanban:hidden">
            @foreach ($columns as $column)
                @php($current = $column['key'] === $opening)
                <button type="button" role="tab" id="{{ $id }}-tab-{{ $column['key'] }}"
                    aria-controls="{{ $id }}-col-{{ $column['key'] }}" aria-selected="{{ $current ? 'true' : 'false' }}"
                    tabindex="{{ $current ? '0' : '-1' }}"
                    x-on:click="tabsSelect" x-bind:aria-selected="tabsAriaSelected" x-bind:tabindex="tabsTabStop"
                    @class([
                        'group -mb-px inline-flex shrink-0 items-center gap-1.5 border-b-2 border-transparent px-1 py-2.5 text-sm whitespace-nowrap text-subtle transition-colors hover:text-primary-hover focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-control',
                        'aria-selected:border-primary-active aria-selected:font-medium aria-selected:text-primary-active',
                    ])>
                    {{ $column['title'] }}
                    @isset($column['count'])
                        <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-surface px-1.5 text-xs font-semibold text-surface-foreground tabular-nums group-aria-selected:bg-primary-100 group-aria-selected:text-primary-700">{{ $column['count'] }}</span>
                    @endisset
                </button>
            @endforeach
        </div>
    @endif

    <div @class([
        'flex min-h-0 grow gap-4 overflow-x-auto pb-3',
        'items-start' => ! $lanes,
        'flex-col' => $lanes,
    ])>
        {{ $slot }}
    </div>
</section>
@if ($tabbed)
    @once
        <x-strux::tabs.script />
    @endonce
@endif
