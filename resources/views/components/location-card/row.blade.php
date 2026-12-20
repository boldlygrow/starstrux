{{--
    <x-strux::location-card.row> — One row of a <x-strux::location-card>: the
    item's name, a bar for its share, and the share as text.

    Props
        label    string — the item's name ("Europe")                       required
        percent  int 0–100 — how full the bar is; clamped to 0–100         0
        value    string — the share as shown ("41%", "1,204")              required

    Notes
        An <li>, for the card's <ul>. The bar is a <x-strux::progress
        variant="bar">: a `role="progressbar"` named by `label`, with
        `aria-valuenow` at the clamped percent.

        `value` is text on purpose, so it can carry any format the page
        already uses (a percentage, a count, a locale's decimal comma).
        It's set in tabular figures, so shares line up down the card.

    Examples
        <x-strux::location-card.row label="Europe" :percent="100" value="41%" />
        <x-strux::location-card.row label="Asia Pacific" :percent="44" value="18%" />
        <x-strux::location-card.row label="—" :percent="0" value="0%" />   // placeholder while loading
--}}
@props([
    'label',
    'percent' => 0,
    'value',
])

@php
    $percent = max(0, min(100, (int) $percent));
@endphp

<li data-slot="location-card-row" {{ $attributes->class(['grid grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto] items-center gap-3 text-sm']) }}>
    <span class="min-w-0 [overflow-wrap:anywhere]">{{ $label }}</span>
    <x-strux::progress variant="bar" :percentage="$percent" aria-label="{{ $label }}" />
    <span class="min-w-12 text-end font-normal text-subtle tabular-nums">{{ $value }}</span>
</li>
