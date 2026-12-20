{{--
    <x-strux::card-checkbox> — Selectable checkbox tile.

    The multi-select sibling of <x-strux::card-radio>. Wraps the indicator primitive
    (<x-strux::check-button>) — a phosphor square that flips to check-square-fill
    when `checked` and minus-square-fill when `indeterminate` — and adds the
    tile chrome (border, active brand tint, hover) plus a title/aside header
    row. The default slot owns the body, which varies wildly per tile (a price
    equation, a description, a bullet list, an SLA matrix), so it's left fully
    to the caller. `$attributes` (wire:click, grid placement, ARIA, data-*)
    pass through to the underlying button.

    For a bare indicator + your own chrome, drop down to <x-strux::check-button>.

    Props
        checked        bool — full ON state (brand tint + fill)               false
        indeterminate  bool — partial ON (some children selected)             false
        disabled       bool — locked/non-interactive (e.g. always-included)   false
        variant        'default' | 'stretch' | 'centered'                      'default'
                         default → full-width row (w-full, px-3 py-2.5, items-center)
                         stretch → equal-height tile (w-full, px-3 py-2.5, items-stretch
                                   + inner flex column) so a short tile's footer
                                   can mt-auto to the bottom edge next to a
                                   taller sibling
                         centered → semibold title centered over a larger
                                   centered price (h-full), matching
                                   card-radio's centered tiles. Pair with :indicator="false". Every
                                   tile reads foreground except an unchecked,
                                   disabled one, and a checked tile (locked on
                                   or not) takes an emerald border and tint.
        indicator      bool, show the leading checkbox icon                    true
        price          string|slot, large value line (centered variant only)  null
        unit           string|slot, small muted suffix after the price        null
                         ("/mo"), centered variant only
        title          string|slot — bold label, left of the header row       null
        aside          string|slot — right-aligned header content (price,      null
                                     "Always included", "Select all", …)
        tooltip        string — always-shown tooltip text                      null
        disabledTooltip string — tooltip shown only while disabled             null
                         (overrides `tooltip` while disabled; falls back to
                         `tooltip` when disabled with no disabledTooltip)
        dashed         bool|null, dashed border; null follows `disabled`       null
                         (pass :dashed="false" to keep a locked-on tile solid)

    Notes
        - Layout is owned by `variant`, not the caller. Genuine per-instance
          grid placement (e.g. sm:col-span-2) still rides in via class.
        - As props, `title`/`aside` get default typography; as slots they
          render verbatim — use a slot when the weight/format differs (e.g. a
          font-bold title, or a Free/$X/mo/Custom price with its own logic).
        - `disabled` flows to the button; pair with `checked` for an
          always-on, non-togglable tile. Disabled tiles read as disabled: a
          dashed default border (unless `dashed` is false), a muted
          (text-subtle) label and price, no hover
          border, and a cursor-not-allowed cursor. A checked-disabled tile keeps
          a soft emerald fill (paired with the emerald check icon) so a
          locked-on choice still reads as selected.

    Examples
        // Centered price tiles, three across
        <div class="grid grid-cols-3 gap-4">
            <x-strux::card-checkbox variant="centered" :indicator="false" :checked="true" :disabled="true" :dashed="false" title="Core" price="$200" />
            <x-strux::card-checkbox variant="centered" :indicator="false" x-on:click="toggle()" title="Add-on" price="$300" />
        </div>

        // Simple service toggle — title prop + aside price slot + body slot
        <x-strux::card-checkbox :checked="$on" wire:click="toggleService('AUDIT')" :title="$svc['label']">
            <x-slot:aside><span class="text-foreground tabular-nums text-xs">{{ $sym }}500/mo</span></x-slot:aside>
            <span class="text-muted-foreground mt-1 block text-sm">{{ $svc['description'] }}</span>
        </x-strux::card-checkbox>

        // Equal-height tile, always-included, bold title via slot
        <x-strux::card-checkbox variant="stretch" :checked="true" :disabled="true"
            wire:click="toggleSupport('SLA')" :aside="'Always included'">
            <x-slot:title><span class="text-foreground text-base font-bold">SLA Support</span></x-slot:title>
            <span class="font-mono ...">{{ $sym }}500 − 50% = {{ $sym }}250</span>
            <div class="mt-auto pt-3">… SLA matrix …</div>
        </x-strux::card-checkbox>
--}}
@props([
    'checked' => false,
    'indeterminate' => false,
    'disabled' => false,
    'variant' => 'default',
    'indicator' => true,
    'title' => null,
    'aside' => null,
    'price' => null,
    'unit' => null,
    'tooltip' => null,
    'disabledTooltip' => null,
    'dashed' => null,
])

@php
    $chrome = match ($variant) {
        'stretch' => 'flex w-full items-stretch gap-2 rounded-md border px-3 py-2.5 text-left text-sm transition-colors',
        'centered' => 'flex h-full w-full items-center justify-center gap-2 rounded-md border px-3 py-2.5 text-center text-sm transition-colors',
        default => 'flex w-full items-center gap-2 rounded-md border px-3 py-2.5 text-left text-sm transition-colors',
    };

    // Effective tooltip: disabledTooltip wins while disabled, otherwise tooltip.
    $effectiveTooltip = $disabled ? ($disabledTooltip ?? $tooltip) : $tooltip;

    // Disabled tiles draw a dashed border unless the caller opts out.
    $isDashed = $dashed ?? $disabled;

    // Label + price colour follows state: a checked, enabled tile is
    // foreground; an unchecked or disabled tile is muted.
    // The centered variant matches card-radio's centered tiles instead: every
    // tile reads foreground except an unchecked, disabled one, and a checked
    // tile (locked on or not) carries a full emerald border and tint.
    $centered = $variant === 'centered';
    $emphasized = $checked && ! $disabled;
    $labelColor = match (true) {
        $variant === 'centered' => $disabled && ! $checked ? 'text-subtle' : 'text-foreground',
        default => $emphasized ? 'text-foreground' : 'text-subtle',
    };
@endphp

{{-- Unchecked tiles fall back to the default border colour; a checked tile adds
     a brand (enabled) or emerald (disabled) tint, and a disabled tile draws a
     dashed border unless `dashed` is false.

     The tooltip wrapper is a passthrough when $effectiveTooltip is null; hover
     detection lives on the wrapper, so a disabled tile still reveals its
     tooltip. --}}
<x-strux::tooltip :text="$effectiveTooltip" block :class="$variant === 'centered' ? 'h-full' : ''">
<x-strux::check-button
    :checked="$checked"
    :indeterminate="$indeterminate"
    :disabled="$disabled"
    :indicator="$indicator"
    {{ $attributes->class([
        $chrome,
        'hover:border-primary' => ! $disabled && ! $centered,
        'hover:border-emerald-500' => ! $disabled && $centered,
        'cursor-pointer' => ! $disabled && in_array($variant, ['default', 'centered'], true),
        'cursor-not-allowed' => $disabled,
        'border-primary/70 bg-primary/10' => $emphasized && ! $centered,
        'bg-emerald-600/10' => $checked && $disabled && ! $centered,
        'border-emerald-500/70 bg-emerald-600/10 shadow-sm' => $checked && $centered,
        'border-card-line' => ! ($checked && $centered) && ! ($emphasized && ! $centered),
        'border-dashed' => $isDashed,
    ]) }}
>
    @if ($variant === 'centered')
        <span class="flex flex-col items-center gap-1">
            @if (filled($title))
                @if ($title instanceof \Illuminate\View\ComponentSlot)
                    {{ $title }}
                @else
                    <span class="{{ $labelColor }} text-base font-semibold">{{ $title }}</span>
                @endif
            @endif
            @if (filled($price))
                <span class="{{ $labelColor }} inline-flex items-baseline tabular-nums text-base font-normal leading-tight">{{ $price }}@if (filled($unit))<span class="text-muted-foreground text-xs font-normal">{{ $unit }}</span>@endif</span>
            @endif
            {{ $slot }}
        </span>
    @else
    <span class="{{ $variant === 'stretch' ? 'flex h-full flex-col' : 'contents' }}">
        @if (filled($title) || filled($aside))
            <span class="flex flex-wrap items-baseline justify-between gap-x-2 gap-y-1">
                @if (filled($title))
                    @if ($title instanceof \Illuminate\View\ComponentSlot)
                        {{ $title }}
                    @else
                        <span class="{{ $labelColor }} text-sm font-normal">{{ $title }}</span>
                    @endif
                @endif
                @if (filled($aside))
                    <span class="ms-auto text-sm {{ $labelColor }}">{{ $aside }}</span>
                @endif
            </span>
        @endif
        {{ $slot }}
    </span>
    @endif
</x-strux::check-button>
</x-strux::tooltip>
