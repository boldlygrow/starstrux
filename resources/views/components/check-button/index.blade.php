{{--
    <x-strux::check-button> — Iconographic check-toggle styled as a button.

    Renders a <button> that reads like a checkbox row: a phosphor square
    icon on the left flips to `phosphor-check-square-fill` when `:checked`
    is true, and to `phosphor-minus-square-fill` when `:indeterminate` is
    true (the "some children selected" state on parent toggles). The
    default slot owns the row's content.

    Use for soft multi-select toggles that fit better as wide rows or
    cards than native form inputs — marketing picklists, suite/product
    selectors, sales-attendee chips, etc. For a native form-bound
    checkbox, use <x-strux::checkbox>.

    Props
        checked         bool — full ON state                                  false
        indeterminate   bool — partial ON (e.g. some children selected)       false
        disabled        bool                                                  false
        indicator       bool, show the leading square icon                    true

    All other attributes (`wire:click`, `x-on:click`, class lists, ARIA,
    data-*) pass straight through to the underlying <button>, so callers
    own the row's visual chrome (border / bg / hover / spacing).

    Examples
        // Plain multi-select pill
        <x-strux::check-button :checked="$on" wire:click="toggle"
            class="border-line-2 hover:border-primary flex items-center gap-2 rounded-md border px-3 py-2 text-sm">
            Engineering
        </x-strux::check-button>

        // Tri-state parent (suite header) with trailing helper text
        <x-strux::check-button
            :checked="$allOn"
            :indeterminate="$anyOn && ! $allOn"
            wire:click="toggleSuite('GOV')"
            class="flex w-full items-start gap-3 py-2 text-left"
        >
            <span class="flex flex-wrap items-baseline gap-x-2">
                <span class="text-foreground font-semibold">Governance Suite</span>
                <span class="text-muted-foreground ms-auto text-xs">{{ $allOn ? 'Clear all' : 'Select all' }}</span>
            </span>
        </x-strux::check-button>
--}}
@props([
    'checked' => false,
    'indeterminate' => false,
    'disabled' => false,
    'indicator' => true,
])

@php
    $iconName = match (true) {
        (bool) $indeterminate => 'phosphor-minus-square-fill',
        (bool) $checked => 'phosphor-check-square-fill',
        default => 'phosphor-square',
    };
    $iconColor = match (true) {
        (bool) $disabled && ((bool) $checked || (bool) $indeterminate) => 'text-emerald-600',
        (bool) $checked, (bool) $indeterminate => 'text-primary',
        default => 'text-muted-foreground',
    };
@endphp

<button type="button"
    @disabled($disabled)
    aria-pressed="{{ $checked ? 'true' : 'false' }}"
    @if ($indeterminate) aria-checked="mixed" @endif
    {{ $attributes }}
>
    @if ($indicator)
        <span class="mt-0.5 inline-flex size-4 shrink-0 items-center justify-center">
            <x-icon :name="$iconName" class="{{ $iconColor }} size-4" />
        </span>
    @endif
    <span class="flex-1">{{ $slot }}</span>
</button>
