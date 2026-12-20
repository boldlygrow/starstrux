{{--
    <x-strux::data-table.cell-status> — A cell holding one status badge.

    Props
        color       <x-strux::badge> colour: gray, red, yellow, green, teal,     'gray'
                    blue, sky, indigo, purple, pink, brand, primary, or a tone
                    name (success, warning, danger, info, neutral)
        icon        icon name — leads the badge                                null
        variant     'soft' | 'outline' | 'plain'                               'soft'

    Slots
        default     the status word                                            required

    Notes
        The props pass straight to <x-strux::badge>, which reads a tone name
        given as `color` as that tone. A status always has a word; the colour
        only repeats it.

    Examples
        <x-strux::data-table.cell-status color="green" icon="phosphor-check">Published</x-strux::data-table.cell-status>

        <x-strux::data-table.cell-status color="warning" icon="phosphor-pause">On Hold</x-strux::data-table.cell-status>

        <x-strux::data-table.cell-status color="red" variant="outline" icon="phosphor-warning">Rejected</x-strux::data-table.cell-status>
--}}
@props([
    'color' => 'gray',
    'icon' => null,
    'variant' => 'soft',
])

<x-strux::data-table.cell {{ $attributes }}>
    <x-strux::badge :color="$color" :icon="$icon" :variant="$variant">{{ $slot }}</x-strux::badge>
</x-strux::data-table.cell>
