{{--
    <x-strux::form-repeater.remove> — The cell at the end of a repeater row
    with the row's delete button. Pressed, it removes the row in the
    browser, unless it carries a wire:click: then the server removes it.

    Props
        span    1 | 2 | 3 — columns the cell takes from md up               1
        label   string — the button's name: its text on a phone, and its    'Delete'
                aria-label beside an × from md up

    Notes
        In the browser the button runs the repeater's `removeRow`
        (`struxRepeater`), which moves focus to the next row. Other
        attributes (wire:click for a row saved on the server, data-*) go on
        the button.

    Examples
        <x-strux::form-repeater.remove label="Delete Variant" />
--}}
@props([
    'span' => 1,
    'label' => 'Delete',
])

@php
    // Whole class names, so Tailwind's scanner finds every one.
    $spanClass = [1 => 'md:col-span-1', 2 => 'md:col-span-2', 3 => 'md:col-span-3'][(int) $span] ?? 'md:col-span-1';
@endphp

<div class="col-span-full flex md:justify-end {{ $spanClass }}">
    <x-strux::button
        variant="ghost"
        size="sm"
        :x-on:click="$attributes->has('wire:click') ? null : 'repeaterRemoveRow'"
        :aria-label="$label"
        {{ $attributes }}
    >
        <x-icon name="phosphor-x" class="hidden size-4 shrink-0 md:block" aria-hidden="true" />
        <span class="md:hidden">{{ $label }}</span>
    </x-strux::button>
</div>
