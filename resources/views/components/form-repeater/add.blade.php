{{--
    <x-strux::form-repeater.add> — The button that adds a row to a
    <x-strux::form-repeater> by copying its template row.

    It usually sits outside the repeater (in the section's footer), so it
    takes the repeater's `id` as a prop rather than through @aware.

    Props
        id      string — the repeater's id prefix, the same as              required
                <x-strux::form-repeater id="…">
        limit   int — the most rows the browser lets people add up to;      null
                the button is disabled once they're all there

    Slots
        default    the button's text ("Add Variant")                         required

    Notes
        `struxRepeaterAdd` (<x-strux::form-repeater.script>, CSP-safe): a
        click asks the repeater with this `id` for a copy of its template
        row, and the repeater tells the button how many rows it has, for
        the limit. Other attributes (class, wire:*, data-*) go on the
        button; a Livewire form that adds rows on the server uses a plain
        <x-strux::button wire:click> instead.

    Examples
        <x-strux::form-repeater.add id="variants">Add Variant</x-strux::form-repeater.add>
        <x-strux::form-repeater.add id="options" :limit="5">Add Option</x-strux::form-repeater.add>
--}}
@props([
    'id',
    'limit' => null,
])

<x-strux::button
    variant="secondary"
    size="sm"
    prefixIcon="phosphor-plus"
    x-data="struxRepeaterAdd"
    :data-repeater-target="$id"
    :data-limit="filled($limit) ? (int) $limit : null"
    x-on:click="repeaterAddRequest"
    x-on:strux-repeater-count.window="repeaterAddCount"
    x-bind:disabled="repeaterAddFull"
    {{ $attributes }}
>{{ $slot }}</x-strux::button>
@once
    <x-strux::form-repeater.script />
@endonce
