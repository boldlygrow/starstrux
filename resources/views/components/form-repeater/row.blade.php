{{--
    <x-strux::form-repeater.row> — One row of a <x-strux::form-repeater>. It
    takes the repeater's `id` and `cols` through @aware.

    Props
        template  bool — make this the row the add button copies: it renders  false
                  inside a <template id="{id}-template">, so it never
                  shows or submits; the copies are rows like the others

    Notes
        On a phone the cells stack two across and a rule separates the rows;
        from md up the rows line up on the grid with no rules.

        In a copy, `__index__` in an id, for, name or aria-* attribute
        becomes a number no other row uses, so write the template's ids as
        `variant-size-__index__` and the cell's `for` to match. Rows from the
        server give each control a unique id and point the cell's `for` at
        it.

    Examples
        <x-strux::form-repeater.row template> ...cells... </x-strux::form-repeater.row>
        <x-strux::form-repeater.row> ...cells... </x-strux::form-repeater.row>
--}}
@aware([
    'id' => null,
    'cols' => 12,
])

@props([
    'id' => null,
    'cols' => null,
    'template' => false,
])

@php
    // Whole class names, so Tailwind's scanner finds every one.
    $grid = [
        1 => 'md:grid-cols-1', 2 => 'md:grid-cols-2', 3 => 'md:grid-cols-3', 4 => 'md:grid-cols-4',
        5 => 'md:grid-cols-5', 6 => 'md:grid-cols-6', 7 => 'md:grid-cols-7', 8 => 'md:grid-cols-8',
        9 => 'md:grid-cols-9', 10 => 'md:grid-cols-10', 11 => 'md:grid-cols-11', 12 => 'md:grid-cols-12',
    ][(int) $cols] ?? 'md:grid-cols-12';
@endphp

@if ($template)
    <template @if (filled($id)) id="{{ $id }}-template" @endif data-repeater-template>
@endif
<div
    data-repeater-row
    {{ $attributes->class([
        'grid grid-cols-2 items-center gap-3 sm:gap-5',
        $grid,
        // A rule under every row but the last, on a phone only
        'max-md:not-last:border-b max-md:not-last:border-subtle max-md:not-last:pb-5',
    ]) }}
>
    {{ $slot }}
</div>
@if ($template)
    </template>
@endif
