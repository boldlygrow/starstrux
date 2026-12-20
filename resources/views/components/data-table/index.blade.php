{{--
    <x-strux::data-table> — A table of records with rich cells (people, items,
    text, status, dates, row actions), an optional toolbar above and an
    optional footer below. In its own card by default.

    Props
        card        bool — draw the card around the table. false renders the    true
                    toolbar, table and footer bare, for a table inside a card
                    that already exists
        caption     string — the table's <caption>, visually hidden. Say what    null
                    the rows are; screen readers announce it on entering

    Slots
        toolbar     above the table: <x-strux::data-table.toolbar>             optional
        head        the header cells; the component wraps them in              optional
                    <thead><tr>. <x-strux::data-table.header-cell> and
                    <x-strux::data-table.checkbox-cell header>
        default     the rows: <tr> elements built from the cell parts          required
        footer      below the table: <x-strux::data-table.footer>              optional

    Subcomponents
        <x-strux::data-table.toolbar>          Search on the left, filters and views on the right.
        <x-strux::data-table.search>           Search field with a clear button.
        <x-strux::data-table.filter-dropdown>  Filter button with a menu of checkboxes.
        <x-strux::data-table.header-cell>      Column header, optionally a sort and column menu.
        <x-strux::data-table.checkbox-cell>    Select-row or select-all checkbox.
        <x-strux::data-table.cell>             Plain cell; the other cells are built on it.
        <x-strux::data-table.cell-item>        Thumbnail and title, optionally a link.
        <x-strux::data-table.cell-person>      Avatar, name, a second line and a meta line.
        <x-strux::data-table.cell-text>        Title and wrapping body text, optionally clamped.
        <x-strux::data-table.rating>           Star rating (an element, not a cell).
        <x-strux::data-table.reply>            A quoted reply (an element, not a cell).
        <x-strux::data-table.cell-status>      Status badge.
        <x-strux::data-table.cell-date>        Date, in mono, with an optional <time>.
        <x-strux::data-table.cell-actions>     One action button and a menu of more.
        <x-strux::data-table.footer>           Result count and pagination.
        <x-strux::data-table.script>           The search field's Alpine component.

    Notes
        In the card the table runs edge to edge: hairlines separate it from the
        toolbar and footer, and the first and last columns line up with the
        card's 24px side padding. The card's parts carry data-slot
        (data-table-toolbar, data-table-scroll, data-table-footer), which also
        keeps the card's inset for loose content off them. With card="false" the same stack renders
        without the surface or the side alignment, so it sits in a
        <x-strux::card.body>.

        Wide tables scroll sideways inside their container instead of widening
        the page. Rows are divided by hairlines and tint on hover.

        $attributes merge onto the root: the card, or the bare wrapper.

    Examples
        <x-strux::data-table caption="Customer feedback">
            <x-slot:toolbar>
                <x-strux::data-table.toolbar>
                    <x-strux::data-table.search name="q" placeholder="Search feedback" wire:model.live.debounce.300ms="search" />
                    <x-slot:actions>
                        <x-strux::data-table.filter-dropdown label="Status" :count="count($statuses)">
                            <x-strux::checkbox name="status[]" value="published" label="Published" wire:model.live="statuses" />
                            <x-strux::checkbox name="status[]" value="hidden" label="Hidden" wire:model.live="statuses" />
                        </x-strux::data-table.filter-dropdown>
                    </x-slot:actions>
                </x-strux::data-table.toolbar>
            </x-slot:toolbar>

            <x-slot:head>
                <x-strux::data-table.checkbox-cell header wire:model.live="selectAll" />
                <x-strux::data-table.header-cell label="Customer" />
                <x-strux::data-table.header-cell label="Feedback" class="min-w-80" />
                <x-strux::data-table.header-cell label="Received" sortable sort="desc">
                    <x-strux::dropdown.item as="button" icon="phosphor-arrow-up" wire:click="sortBy('received', 'asc')">Oldest First</x-strux::dropdown.item>
                    <x-strux::dropdown.item as="button" icon="phosphor-arrow-down" wire:click="sortBy('received', 'desc')">Newest First</x-strux::dropdown.item>
                </x-strux::data-table.header-cell>
                <x-strux::data-table.header-cell><span class="sr-only">Actions</span></x-strux::data-table.header-cell>
            </x-slot:head>

            @foreach ($feedback as $entry)
                <tr wire:key="feedback-{{ $entry->id }}">
                    <x-strux::data-table.checkbox-cell name="selected[]" :value="$entry->id" wire:model.live="selected" />
                    <x-strux::data-table.cell-person :name="$entry->customer->name" :description="$entry->customer->email" />
                    <x-strux::data-table.cell-text :title="$entry->title" :clamp="2">{{ $entry->body }}</x-strux::data-table.cell-text>
                    <x-strux::data-table.cell-date :datetime="$entry->created_at->toDateString()">{{ $entry->created_at->toDateString() }}</x-strux::data-table.cell-date>
                    <x-strux::data-table.cell-actions action-label="Reply">
                        <x-strux::dropdown.item as="button" wire:click="hide({{ $entry->id }})">Hide</x-strux::dropdown.item>
                        <x-strux::dropdown.divider />
                        <x-strux::dropdown.item as="button" wire:click="delete({{ $entry->id }})">Delete</x-strux::dropdown.item>
                    </x-strux::data-table.cell-actions>
                </tr>
            @endforeach

            <x-slot:footer>
                <x-strux::data-table.footer :count="$feedback->total()" label="entries">
                    <x-strux::pagination :paginator="$feedback" />
                </x-strux::data-table.footer>
            </x-slot:footer>
        </x-strux::data-table>

        // Bare, inside a card that's already there
        <x-strux::data-table :card="false" caption="Workspace members">
            <x-slot:head>
                <x-strux::data-table.header-cell label="Name" />
                <x-strux::data-table.header-cell label="Status" />
            </x-slot:head>
            <tr>
                <x-strux::data-table.cell-person name="Amanda Harvey" description="amanda@example.com" initials="AH" />
                <x-strux::data-table.cell-status color="green" icon="phosphor-check">Active</x-strux::data-table.cell-status>
            </tr>
        </x-strux::data-table>
--}}
@props([
    'card' => true,
    'caption' => null,
])

@php
    $hasToolbar = isset($toolbar);
    $hasFooter = isset($footer);

    // In the card the table is full bleed, so its outer columns take the
    // card's side padding and line up with the toolbar and footer.
    $tableClasses = \Illuminate\Support\Arr::toCssClasses([
        'w-full min-w-full border-collapse text-start',
        '[&_tr>:first-child]:ps-6 [&_tr>:last-child]:pe-6' => $card,
    ]);
    $scrollClasses = \Illuminate\Support\Arr::toCssClasses([
        'overflow-x-auto overscroll-x-contain [scrollbar-color:var(--color-scrollbar-thumb)_var(--color-scrollbar-track)] [scrollbar-width:thin]',
        'border-t border-base' => $hasToolbar,
        'border-b border-base' => $hasFooter,
    ]);
@endphp

@if ($card)
    <x-strux::card {{ $attributes }}>
        @if ($hasToolbar)
            <div data-slot="data-table-toolbar" class="px-6">{{ $toolbar }}</div>
        @endif

        <div data-slot="data-table-scroll" class="{{ $scrollClasses }}">
            <table class="{{ $tableClasses }}">
                @if (filled($caption))
                    <caption class="sr-only">{{ $caption }}</caption>
                @endif
                @isset($head)
                    <thead>
                        <tr class="border-b border-base">{{ $head }}</tr>
                    </thead>
                @endisset
                <tbody class="divide-y divide-subtle [&>tr]:transition-colors [&>tr:hover]:bg-muted/50">
                    {{ $slot }}
                </tbody>
            </table>
        </div>

        @if ($hasFooter)
            <div data-slot="data-table-footer" class="px-6">{{ $footer }}</div>
        @endif
    </x-strux::card>
@else
    <div {{ $attributes->class(['flex flex-col gap-4']) }}>
        @if ($hasToolbar)
            {{ $toolbar }}
        @endif

        <div data-slot="data-table-scroll" class="{{ $scrollClasses }}">
            <table class="{{ $tableClasses }}">
                @if (filled($caption))
                    <caption class="sr-only">{{ $caption }}</caption>
                @endif
                @isset($head)
                    <thead>
                        <tr class="border-b border-base">{{ $head }}</tr>
                    </thead>
                @endisset
                <tbody class="divide-y divide-subtle [&>tr]:transition-colors [&>tr:hover]:bg-muted/50">
                    {{ $slot }}
                </tbody>
            </table>
        </div>

        @if ($hasFooter)
            {{ $footer }}
        @endif
    </div>
@endif
