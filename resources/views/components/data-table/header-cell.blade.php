{{--
    <x-strux::data-table.header-cell> — A column header (<th scope="col">) of a
    <x-strux::data-table>. Plain by default; with `sortable` and menu items in
    the slot, the label opens a column menu (sort, move, hide).

    Props
        label       string — the column's name                                 null
        sortable    bool — make the label the trigger of the column menu in    false
                    the slot
        sort        'asc' | 'desc' | null — this column's current sort. Sets   null
                    aria-sort and the arrow beside the label. Set it on the
                    one sorted column only
        id          string — the menu trigger's id                             from the label

    Slots
        default     sortable: the column menu, <x-strux::dropdown.item> and
                    <x-strux::dropdown.divider>. Otherwise: header content in
                    place of `label`, such as <span class="sr-only">Actions</span>
                    over a column of row actions

    Notes
        Labels use the table column-header style (eyebrow, one weight
        lighter), as Filament tables in the skin do. Give a wrapping column a
        minimum width here: class="min-w-80" merges onto the <th>.

        The menu is <x-strux::dropdown> with a custom trigger
        (data-dropdown-trigger), in the top layer, so the table's scrolling
        never clips it; it keeps its state through a Livewire update like any
        other menu. The trigger's name starts with the label ("Received: sort
        and column options"); aria-sort on the <th> carries the direction.

    Examples
        <x-strux::data-table.header-cell label="Status" />

        // Sorted column with a column menu
        <x-strux::data-table.header-cell label="Received" sortable sort="desc">
            <x-strux::dropdown.item as="button" icon="phosphor-arrow-up" wire:click="sortBy('received', 'asc')">Oldest First</x-strux::dropdown.item>
            <x-strux::dropdown.item as="button" icon="phosphor-arrow-down" wire:click="sortBy('received', 'desc')">Newest First</x-strux::dropdown.item>
            <x-strux::dropdown.divider />
            <x-strux::dropdown.item as="button" icon="phosphor-eye-slash" wire:click="hideColumn('received')">Hide Column</x-strux::dropdown.item>
        </x-strux::data-table.header-cell>

        // Over the row-actions column
        <x-strux::data-table.header-cell>
            <span class="sr-only">Actions</span>
        </x-strux::data-table.header-cell>
--}}
@props([
    'label' => null,
    'sortable' => false,
    'sort' => null,
    'id' => null,
])

@php
    $sort = in_array($sort, ['asc', 'desc'], true) ? $sort : null;
    $withMenu = $sortable && $slot->isNotEmpty();
    // Stable across renders: from the column's label
    $triggerId = $id ?? 'data-table-col-' . \Illuminate\Support\Str::slug((string) $label);

    $arrow = match ($sort) {
        'asc' => 'phosphor-arrow-up',
        'desc' => 'phosphor-arrow-down',
        default => 'phosphor-caret-up-down',
    };
@endphp

<th
    scope="col"
    @if ($sort) aria-sort="{{ $sort === 'asc' ? 'ascending' : 'descending' }}" @endif
    {{ $attributes->class(['h-10 px-4 text-start align-middle whitespace-nowrap eyebrow text-xs']) }}
>
    @if ($withMenu)
        <x-strux::dropdown :id="$triggerId">
            <x-slot:trigger>
                <button
                    type="button"
                    id="{{ $triggerId }}"
                    data-dropdown-trigger
                    class="-mx-1.5 inline-flex h-7 items-center gap-1 rounded-md px-1.5 eyebrow text-xs hover:bg-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control"
                    aria-haspopup="menu"
                    aria-expanded="false"
                    aria-controls="{{ $triggerId }}-menu"
                    aria-label="{{ $label }}: sort and column options"
                >
                    <span>{{ $label }}</span>
                    <x-icon :name="$arrow" @class(['size-3.5 shrink-0', 'opacity-60' => ! $sort]) aria-hidden="true" />
                </button>
            </x-slot:trigger>

            {{ $slot }}
        </x-strux::dropdown>
    @elseif ($slot->isNotEmpty())
        {{ $slot }}
    @else
        {{ $label }}
    @endif
</th>
