{{--
    <x-strux::form-grid.span> — A field in a <x-strux::form-grid> that takes
    more than one column, once the grid has them: two columns from 32rem of
    form, three from 48rem; `full` takes the whole row at every width.

    Props
        cols  2 | 3 | 'full' — the columns it takes                        2

    Example
        <x-strux::form-grid.span :cols="2">
            <x-strux::input name="street" label="Street Address" />
        </x-strux::form-grid.span>
--}}
@props([
    'cols' => 2,
])

@php
    $span = match ((string) $cols) {
        '3' => '@lg:col-span-2 @3xl:col-span-3',
        'full' => 'col-span-full',
        default => '@lg:col-span-2',
    };
@endphp

<div data-slot="form-grid-span" {{ $attributes->class(['min-w-0', $span]) }}>
    {{ $slot }}
</div>
