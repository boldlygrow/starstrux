{{--
    <x-strux::kanban.card> — One card in a column. The same card makes all four
    board layouts; what you put in its slots decides which:

        compact   title, then a footer line: .priority, .date, a comment
                  count, and .assignees pushed to the end (tickets)
        chips     status `icon`, title and `meta` ("Created 2026-08-09 ·
                  IT Ops"), then a `divided` footer of .chip pills
                  (access requests)
        fields    an avatar `lead` and title, .fields label/value rows,
                  then `actions` (Revoke / Keep) (access reviews)
        progress  title, a .progress panel, then a footer of .assignees,
                  a .date and a badge (joiner and leaver runs)

    Props
        key        string|int|null — the card's id; with `draggable` it
                   becomes wire:sort:item                                null
        title      string                                                required
        icon       icon name|null — status glyph before the title         null
        tone       'neutral' | 'primary' | 'info' | 'success' | 'warning'
                   | 'danger' — the glyph's colour                        'neutral'
        meta       string|null — one light line under the title           null
        href       string|null — the title links here                     null
        action     string|null — or the title runs a Livewire action
                   ("open('REQ-1842')")                                   null
        overlay    string|null — and/or opens a dialog by id (a
                   describe-sidebar drawer)                               null
        draggable  bool — can be picked up by its handle (needs `key`;
                   the handle shows when the column has `sort`)           true
        divided    bool — a hairline above the footer (chips layout)      false
        as         'li' | 'div' — the root element ('li' in a column)     'li'

    Slots
        lead     before the title, in place of `icon` (an avatar)        optional
        menu     the card's "…" menu; put "Move to…" here for keyboard
                 users                                                  optional
        default  the body (.fields, .progress, text)                     optional
        footer   one wrapping row (.priority, .date, .assignees, .chip,
                 badges)                                                optional
        actions  buttons on a hairline row at the bottom, all held to
                 the small 32px height so icon-only and labelled ones
                 line up (use size="sm")                                optional

    Notes
        A card is picked up only by its handle (the grip at the top right,
        beside the menu), so the rest of it selects and copies like any text:
        IDs, names. The handle is for pointers; keyboard users move cards
        with "Move to…" in the menu. The title is the one click target
        (href, action or overlay), and keyboard focus on it outlines the
        whole card. While a card is dragged, kanban.css gives the copy in
        hand its tilt and the landing slot its dashed edge. A card rises
        above its neighbours while its menu or one of its tooltips is open.
        It sets its own text colour, size and list style, so the copy that
        Sortable puts on <body> looks the same. Attributes merge onto the
        root.

    Examples
        <x-strux::kanban.card key="TC-201" title="Rotate the Okta API token" action="open('TC-201')" overlay="ticket-drawer">
            <x-slot:menu>
                <x-strux::dropdown.title>Move to</x-strux::dropdown.title>
                <x-strux::dropdown.item as="button" wire:click="moveTo('TC-201', 'done')">Done</x-strux::dropdown.item>
            </x-slot:menu>
            <x-slot:footer>
                <x-strux::kanban.priority level="urgent" />
                <x-strux::kanban.date at="2026-10-20" due />
                <x-strux::kanban.assignees class="ms-auto" :people="[['name' => 'Dana Ruiz', 'initials' => 'DR']]" />
            </x-slot:footer>
        </x-strux::kanban.card>

        <x-strux::kanban.card key="REQ-1842" title="Salesforce" icon="phosphor-hourglass" tone="warning"
            meta="REQ-1842 · Dana Ruiz" href="/requests/REQ-1842" divided>
            <x-slot:footer>
                <x-strux::kanban.chip icon="phosphor-user">Dana Ruiz +2</x-strux::kanban.chip>
                <x-strux::kanban.chip tone="danger">Overdue</x-strux::kanban.chip>
            </x-slot:footer>
        </x-strux::kanban.card>

        <x-strux::kanban.card key="AR-77" title="Jeff Martin" :draggable="false">
            <x-slot:lead><x-strux::avatar shape="circle" size="sm" initials="JM" /></x-slot:lead>
            <x-strux::kanban.fields>
                <x-strux::kanban.field label="Role" icon="phosphor-shield" value="Okta Admin" />
                <x-strux::kanban.field label="Last Used" icon="phosphor-clock" value="2026-07-02" mono />
            </x-strux::kanban.fields>
            <x-slot:actions>
                <x-strux::button size="sm" variant="danger-outline" text="Revoke" />
                <x-strux::button size="sm" variant="secondary-outline" text="Keep" />
            </x-slot:actions>
        </x-strux::kanban.card>
--}}
@aware(['sort' => null, 'level' => null])
@props([
    'sort' => null,
    'level' => null,
    'key' => null,
    'title',
    'icon' => null,
    'tone' => 'neutral',
    'meta' => null,
    'href' => null,
    'action' => null,
    'overlay' => null,
    'draggable' => true,
    'divided' => false,
    'as' => 'li',
])

@php
    // Card titles sit one level under the column titles: h3 under h2 columns
    $heading = 'h'.((filter_var($level, FILTER_VALIDATE_INT, ['options' => ['min_range' => 2, 'max_range' => 5]]) ?: 2) + 1);
    $element = $as === 'div' ? 'div' : 'li';
    $glyph = match ($tone) {
        'primary' => 'text-primary-700 dark:text-primary-300',
        'info' => 'text-sky-700 dark:text-sky-300',
        'success' => 'text-emerald-700 dark:text-emerald-300',
        'warning' => 'text-amber-700 dark:text-amber-300',
        'danger' => 'text-red-700 dark:text-red-300',
        default => 'text-icon-subtle',
    };
    $movable = $draggable && filled($key);
    // The grip shows only where it does something: in a column with `sort`
    $grip = $movable && filled($sort);
    $opens = filled($href) || filled($action) || filled($overlay);
    // A stable id, so the menu stays labelled by its button across Livewire renders
    $menuId = filled($key) ? 'kanban-card-'.\Illuminate\Support\Str::slug((string) $key).'-menu' : null;
    $titleControl = 'text-start decoration-1 underline-offset-2 outline-none hover:underline';
@endphp

<{{ $element }} @if (filled($key)) data-kanban-card="{{ $key }}" @endif @if ($movable) wire:sort:item="{{ $key }}" @endif
    {{ $attributes->class([
        'kanban-card relative flex list-none flex-col gap-3 rounded-lg border border-base bg-base p-3 text-sm text-default shadow-2xs',
        'has-[[data-kanban-open]:focus-visible]:outline-2 has-[[data-kanban-open]:focus-visible]:outline-offset-2 has-[[data-kanban-open]:focus-visible]:outline-control' => $opens,
    ]) }}>
    <div class="flex items-start gap-2">
        @isset($lead)
            <div class="shrink-0">{{ $lead }}</div>
        @elseif (filled($icon))
            <x-icon :name="$icon" class="mt-0.5 size-4 shrink-0 {{ $glyph }}" aria-hidden="true" />
        @endisset

        <div class="flex min-w-0 grow flex-col gap-0.5">
            <{{ $heading }} class="text-sm font-semibold [overflow-wrap:anywhere]">
                @if (filled($href))
                    <a href="{{ $href }}" data-kanban-open class="{{ $titleControl }}">{{ $title }}</a>
                @elseif ($opens)
                    <button type="button" data-kanban-open class="{{ $titleControl }}"
                        @if (filled($action)) wire:click="{{ $action }}" @endif
                        @if (filled($overlay)) data-strux-open="{{ $overlay }}" aria-haspopup="dialog" aria-controls="{{ $overlay }}" @endif>{{ $title }}</button>
                @else
                    {{ $title }}
                @endif
            </{{ $heading }}>
            @if (filled($meta))
                <p class="text-xs font-normal text-subtle">{{ $meta }}</p>
            @endif
        </div>

        @if ($grip || isset($menu))
            <div class="-me-1 -mt-1 flex shrink-0 items-center">
                @if ($grip)
                    {{-- Pointer only: from the keyboard, cards move through "Move to…" in the menu --}}
                    <span wire:sort:handle class="kanban-icon-btn kanban-handle" aria-hidden="true">
                        <x-icon name="phosphor-dots-six-vertical" class="size-4" />
                    </span>
                @endif
                @isset($menu)
                    <div wire:sort:ignore>
                        <x-strux::dropdown align="end" menu-class="min-w-44" :id="$menuId">
                            <x-slot:trigger>
                                <button type="button" @if ($menuId) id="{{ $menuId }}" @endif data-dropdown-trigger class="kanban-icon-btn"
                                    aria-haspopup="menu" aria-expanded="false" aria-label="Actions for {{ $title }}">
                                    <x-icon name="phosphor-dots-three-vertical" class="size-4" aria-hidden="true" />
                                </button>
                            </x-slot:trigger>
                            {{ $menu }}
                        </x-strux::dropdown>
                    </div>
                @endisset
            </div>
        @endif
    </div>

    @if ($slot->isNotEmpty())
        <div class="min-w-0">{{ $slot }}</div>
    @endif

    @isset($footer)
        <div @class([
            'flex flex-wrap items-center gap-x-3 gap-y-2',
            'border-t border-subtle pt-3' => $divided,
        ])>{{ $footer }}</div>
    @endisset

    @isset($actions)
        <div wire:sort:ignore class="flex flex-wrap items-center gap-2 border-t border-subtle pt-3 [&_.btn]:h-8! [&_.btn-icon-only]:w-8!">{{ $actions }}</div>
    @endisset
</{{ $element }}>
