{{--
    <x-strux::data-table.rating> — A star rating, read out as one image
    ("Rated 4 out of 5 stars"). An element, not a cell: put it in
    <x-strux::data-table.cell-text>'s `top` slot or anywhere else.

    Props
        value       int|float — stars filled, rounded to the nearest whole     0
        max         int — stars in all                                         5
        label       string — the accessible name                               'Rated {value} out of {max} stars'

    Notes
        Filled and empty stars differ in shape, not only in colour. The stars
        themselves are hidden from screen readers; the name carries the value.

    Examples
        <x-strux::data-table.rating :value="4" />

        <x-strux::data-table.rating :value="$entry->rating" :max="10" />

        <x-strux::data-table.rating :value="3" label="Average rating: 3 of 5" />
--}}
@props([
    'value' => 0,
    'max' => 5,
    'label' => null,
])

@php
    $max = max(1, (int) $max);
    $filled = (int) min($max, max(0, round((float) $value)));
    $label ??= "Rated {$filled} out of {$max} stars";
@endphp

<span role="img" aria-label="{{ $label }}" {{ $attributes->class(['inline-flex items-center gap-0.5']) }}>
    @for ($star = 1; $star <= $max; $star++)
        <x-icon
            :name="$star <= $filled ? 'phosphor-star-fill' : 'phosphor-star'"
            @class(['size-3.5 shrink-0', $star <= $filled ? 'text-icon' : 'text-icon-subtle'])
            aria-hidden="true"
        />
    @endfor
</span>
