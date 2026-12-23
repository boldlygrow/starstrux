{{--
    <x-strux::kanban.column> — One status column of an <x-strux::kanban>: a
    quiet well with a header (status icon, title, count, quick add, menu)
    over the list of cards.

    Props
        key        string — the column's key: ids, the narrow tabs and the
                   wire:sort group-id                                    required
        title      string                                                required
        count      int|null — cards in the column, shown in the header    null
        limit      int|null — work-in-progress limit: the count reads
                   "3 / 5" and turns red once over it (a warning, not a
                   block)                                                null
        icon       icon name — status glyph before the title             'phosphor-circle'
        tone       'neutral' | 'primary' | 'info' | 'success' | 'warning'
                   | 'danger' — the glyph's colour                       'neutral'
        sort       string|null — Livewire method for drops, called as
                   method($cardKey, $position, $columnKey)               null
        group      string|null — wire:sort group; cards move between
                   columns of the same group                             the board's id
        tilt       bool — drag with Sortable's fallback, so the card in
                   hand lifts at an angle; false keeps the browser's own
                   drag image, which can't be styled                     true
        locked     bool|string — refuse drops (cards can still leave); the
                   header shows a lock whose tooltip is this text (true:
                   "Only the workflow moves cards here")                 false
        add        string|null — Livewire action for "+" and "Add card"   null
        addHref    string|null — or a link for both                      null
        cap        int|null — how many cards you render (pass the first
                   N); with `more`, a "View all {count} in list" link
                   follows when count is higher                          null
        more       string|null — URL of the full list                    null
        collapsed  bool — a slim vertical strip instead of the column    false
        toggle     string|null — Livewire action that collapses or
                   expands the column                                    null
        headless   bool — no header (the columns of later swimlanes)     false

    Slots
        default  the .card items
        menu     the column's "…" menu: <x-strux::dropdown.item>s           optional
        empty    shown while the column has no cards                    'No cards'

    Notes
        The card list is an <ol data-kanban-dropzone>. With `sort` it carries
        wire:sort, wire:sort:group, wire:sort:group-id and wire:sort:config,
        in that order (wire:sort first: Livewire stops reading at
        wire:sort:group). The config holds the handle, the fallback drag for
        `tilt` and, for a locked column, Sortable's `put: false`; the move
        method should still refuse a move into a locked column.
        In the narrow view each column is a tab panel (its id is
        "{board id}-col-{key}"); columns other than the opening one start
        hidden there, the board's struxTabs moves the `hidden` class when a
        tab is picked (x-bind:class="tabsPanelClass"), and every column shows on
        a wide board.
        Attributes merge onto the column's <section>.

    Examples
        <x-strux::kanban.column key="review" title="In Review" :count="4" :limit="3" icon="phosphor-eye" tone="info"
            sort="move" add="create('review')">
            <x-slot:menu>
                <x-strux::dropdown.item as="button" wire:click="hide('review')">Hide Column</x-strux::dropdown.item>
            </x-slot:menu>
            <x-strux::kanban.card key="REQ-1842" title="Grant Salesforce access to Dana Ruiz" />
        </x-strux::kanban.column>

        <x-strux::kanban.column key="done" title="Done" locked sort="move" :count="120" :cap="20" more="/requests?status=done" />

        <x-strux::kanban.column key="blocked" title="Blocked" :count="2" collapsed toggle="expand('blocked')" />
--}}
@aware(['id' => 'kanban', 'columns' => [], 'active' => null, 'lanes' => false, 'level' => null])
@props([
    'id' => null,
    'columns' => null,
    'active' => null,
    'lanes' => null,
    'level' => null,
    'key',
    'title',
    'count' => null,
    'limit' => null,
    'icon' => 'phosphor-circle',
    'tone' => 'neutral',
    'sort' => null,
    'group' => null,
    'locked' => false,
    'tilt' => true,
    'add' => null,
    'addHref' => null,
    'cap' => null,
    'more' => null,
    'collapsed' => false,
    'toggle' => null,
    'headless' => false,
])

@php
    // Column titles take the board's (or the page body's) heading level, h2 by default
    $heading = 'h'.(filter_var($level, FILTER_VALIDATE_INT, ['options' => ['min_range' => 2, 'max_range' => 5]]) ?: 2);
    $glyph = match ($tone) {
        'primary' => 'text-primary-700 dark:text-primary-300',
        'info' => 'text-sky-700 dark:text-sky-300',
        'success' => 'text-emerald-700 dark:text-emerald-300',
        'warning' => 'text-amber-700 dark:text-amber-300',
        'danger' => 'text-red-700 dark:text-red-300',
        default => 'text-icon-subtle',
    };
    $panel = $id.'-col-'.$key;
    // The narrow view opens on one column; the others wait for their tab
    $waiting = count($columns) > 0 && $key !== ($active ?? ($columns[0]['key'] ?? null));
    // A tab picks the column on a narrow board: the board's struxTabs owns the `hidden` class from then on
    $tabPanel = count($columns) > 0 && ! $lanes;
    $tally = filled($limit) ? ($count ?? 0).' / '.$limit : $count;
    $overLimit = filled($limit) && filled($count) && (int) $count > (int) $limit;
    $capped = filled($more) && filled($cap) && filled($count) && (int) $count > (int) $cap;
    $sortGroup = $group ?? $id;
    $lockNote = is_string($locked) && filled($locked) ? $locked : 'Only the workflow moves cards here';
    $addable = filled($add) || filled($addHref);
    // Sortable options for wire:sort:config, which Alpine evaluates (fine
    // under the CSP build). Cards move by their handle only; that is set
    // here because wire:sort's own handle detection misses a column that
    // starts empty. The fallback drag clones the card onto <body>, where
    // kanban.css can tilt it and the board's containment can't offset it.
    $options = array_values(array_filter([
        "handle: '.kanban-handle'",
        $tilt ? 'forceFallback: true, fallbackOnBody: true, fallbackTolerance: 4' : null,
        $locked ? "group: { name: '{$sortGroup}', put: false }" : null,
    ]));
    $rowAction = 'flex w-full items-center gap-2 rounded-lg px-2 py-1.5 text-start text-sm font-normal text-subtle transition-colors hover:bg-base hover:text-default focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control';
@endphp

@if ($collapsed)
    <section id="{{ $panel }}" aria-label="{{ $title }} (collapsed)" data-kanban-column="{{ $key }}"
        @if ($tabPanel) x-bind:class="tabsPanelClass" @endif
        {{ $attributes->class([
            'flex w-12 shrink-0 flex-col items-center gap-2.5 self-stretch rounded-xl border border-subtle bg-muted px-1 py-2',
            'hidden' => $waiting,
            '@min-[48rem]/kanban:flex' => $waiting || $tabPanel,
        ]) }}>
        <button type="button" class="kanban-icon-btn" aria-expanded="false" aria-label="Expand {{ $title }}"
            @if (filled($toggle)) wire:click="{{ $toggle }}" @endif>
            <x-icon name="phosphor-arrow-line-right" class="size-4" aria-hidden="true" />
        </button>
        <x-icon :name="$icon" class="size-4 shrink-0 {{ $glyph }}" aria-hidden="true" />
        <{{ $heading }} class="text-sm font-semibold [writing-mode:vertical-rl]">{{ $title }}</{{ $heading }}>
        @if (filled($tally))
            <span class="rounded-full bg-surface px-1.5 text-xs font-semibold text-surface-foreground tabular-nums">{{ $tally }}</span>
        @endif
    </section>
@else
    <section id="{{ $panel }}" aria-label="{{ $title }}" data-kanban-column="{{ $key }}"
        @if ($tabPanel) x-bind:class="tabsPanelClass" @endif
        {{ $attributes->class([
            'flex w-80 shrink-0 flex-col gap-2 rounded-xl border border-subtle bg-muted p-2 @max-[48rem]/kanban:w-full',
            'hidden' => $waiting,
            '@min-[48rem]/kanban:flex' => $waiting || $tabPanel,
        ]) }}>
        @unless ($headless)
            <header class="flex min-h-8 items-center gap-2 ps-1.5">
                <x-icon :name="$icon" class="size-4 shrink-0 {{ $glyph }}" aria-hidden="true" />
                <{{ $heading }} class="min-w-0 truncate text-sm font-semibold">{{ $title }}@if ($locked)<span class="sr-only">, locked. {{ $lockNote }}</span>@endif</{{ $heading }}>

                @if ($locked)
                    {{-- Focusable, so the reason opens from the keyboard too --}}
                    <x-strux::tooltip :text="$lockNote" class="shrink-0">
                        <span tabindex="0" role="img" aria-label="Locked" class="flex size-6 items-center justify-center rounded-md text-icon-subtle focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control">
                            <x-icon name="phosphor-lock-simple" class="size-3.5" aria-hidden="true" />
                        </span>
                    </x-strux::tooltip>
                @endif

                @if (filled($tally))
                    <span @class([
                        'inline-flex h-5 min-w-5 shrink-0 items-center justify-center rounded-full px-1.5 text-xs font-semibold tabular-nums',
                        'bg-surface text-surface-foreground' => ! $overLimit,
                        'bg-red-500/10 text-red-700 dark:bg-red-400/14 dark:text-red-300' => $overLimit,
                    ])>{{ $tally }}@if ($overLimit)<span class="sr-only">, over the limit of {{ $limit }}</span>@endif</span>
                @endif

                @if ($addable || isset($menu))
                    <div class="ms-auto flex shrink-0 items-center gap-0.5">
                        @if (filled($addHref))
                            <a href="{{ $addHref }}" class="kanban-icon-btn" aria-label="Add a card to {{ $title }}">
                                <x-icon name="phosphor-plus" class="size-4" aria-hidden="true" />
                            </a>
                        @elseif (filled($add))
                            <button type="button" wire:click="{{ $add }}" class="kanban-icon-btn" aria-label="Add a card to {{ $title }}">
                                <x-icon name="phosphor-plus" class="size-4" aria-hidden="true" />
                            </button>
                        @endif

                        @isset($menu)
                            <x-strux::dropdown align="end" menu-class="min-w-44" :id="$panel.'-menu'">
                                <x-slot:trigger>
                                    <button type="button" id="{{ $panel }}-menu" data-dropdown-trigger class="kanban-icon-btn"
                                        aria-haspopup="menu" aria-expanded="false" aria-controls="{{ $panel }}-menu-menu" aria-label="{{ $title }} column actions">
                                        <x-icon name="phosphor-dots-three-vertical" class="size-4" aria-hidden="true" />
                                    </button>
                                </x-slot:trigger>
                                {{ $menu }}
                            </x-strux::dropdown>
                        @endisset
                    </div>
                @endif
            </header>
        @endunless

        <div class="relative">
            <ol data-kanban-dropzone class="flex min-h-20 flex-col gap-2"
                @if (filled($sort))
                    wire:sort="{{ $sort }}" wire:sort:group="{{ $sortGroup }}" wire:sort:group-id="{{ $key }}"
                    wire:sort:config="{ {{ implode(', ', $options) }} }"
                @endif
                @if ($locked) data-kanban-locked @endif>
                {{ $slot }}
            </ol>
            @if ($slot->isEmpty())
                <p class="pointer-events-none absolute inset-0 flex items-center justify-center rounded-lg border border-dashed border-base px-3 text-center text-xs font-normal text-subtle">{{ $empty ?? 'No cards' }}</p>
            @endif
        </div>

        @if ($capped)
            <a href="{{ $more }}" class="rounded-lg px-2 py-1.5 text-center text-xs font-medium text-primary-700 underline-offset-4 transition-colors hover:bg-base hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control dark:text-primary-200">View all {{ $count }} in list</a>
        @endif

        @if (filled($addHref))
            <a href="{{ $addHref }}" class="{{ $rowAction }}"><x-icon name="phosphor-plus" class="size-4 shrink-0" aria-hidden="true" />Add card</a>
        @elseif (filled($add))
            <button type="button" wire:click="{{ $add }}" class="{{ $rowAction }}"><x-icon name="phosphor-plus" class="size-4 shrink-0" aria-hidden="true" />Add card</button>
        @endif
    </section>
@endif
