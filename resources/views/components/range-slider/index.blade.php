{{--
    <x-strux::range-slider>: A range slider (a native <input type="range">).

    A styled native range input with an optional row of tick labels under the
    track. No script: the browser owns dragging, keyboard
    stepping, and the slider role, so it works under the CSP-safe Alpine build
    and inside Livewire views without re-init.

    Props
        min       int                                                       0
        max       int                                                       100
        step      int                                                       1
        value     int, initial position (defaults to min)                  null
        name      string, form field name                                  null
        id        string, wires the sr-only <label for>                    auto
        label     string, accessible name, rendered sr-only                null
        ticks     array<int, string>, stop value => label, rendered under  []
                  the track at that stop's exact thumb position. Values
                  must land on a step (min + n * step) or they are ignored.

    Notes
        - `$attributes` merge onto the <input>, so x-on:input, wire:model,
          :aria-valuetext, data-*, and class flow straight through.
        - The tick row is padded by half the thumb width (px-2 for the
          size-4 thumb) and spreads one zero-width cell per step with
          justify-between, so each label centres exactly under the thumb
          when it sits on that stop. Keep the thumb size and the padding
          in sync if either changes.
        - Track uses `bg-surface-1` (same as the switch's off track); the
          thumb is a `bg-switch` disc with a `border-primary` ring.

    Examples
        // Bare slider
        <x-strux::range-slider name="volume" label="Volume" />

        // Stepped, labelled stops, Alpine-driven
        <x-strux::range-slider
            label="Directory users"
            :min="1000" :max="20000" :step="1000" :value="1000"
            :ticks="[1000 => '1k', 5000 => '5k', 10000 => '10k', 15000 => '15k', 20000 => '20k']"
            x-on:input="setUsers($el.value)"
        />

        // Livewire two-way binding
        <x-strux::range-slider name="seats" :min="1" :max="50" wire:model.live="seats" />
--}}
@props([
    'min' => 0,
    'max' => 100,
    'step' => 1,
    'value' => null,
    'name' => null,
    'id' => null,
    'label' => null,
    'ticks' => [],
])

@php
    $resolvedId = $id ?? 'range-slider-'.\Illuminate\Support\Str::random(8);

    // One cell per step so justify-between places each label on its stop.
    $stops = $ticks ? range($min, $max, $step) : [];
@endphp

<div class="flex flex-col gap-2">
    @if (filled($label))
        <label for="{{ $resolvedId }}" class="sr-only">{{ $label }}</label>
    @endif
    <input
        type="range"
        id="{{ $resolvedId }}"
        @if (filled($name)) name="{{ $name }}" @endif
        min="{{ $min }}"
        max="{{ $max }}"
        step="{{ $step }}"
        value="{{ $value ?? $min }}"
        aria-orientation="horizontal"
        {{ $attributes->class([
            'w-full cursor-pointer appearance-none bg-transparent focus:outline-hidden disabled:pointer-events-none disabled:opacity-50',
            '[&::-webkit-slider-runnable-track]:h-2 [&::-webkit-slider-runnable-track]:w-full [&::-webkit-slider-runnable-track]:rounded-full [&::-webkit-slider-runnable-track]:bg-surface-1',
            '[&::-webkit-slider-thumb]:-mt-1 [&::-webkit-slider-thumb]:size-4 [&::-webkit-slider-thumb]:box-border [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:border-4 [&::-webkit-slider-thumb]:border-primary [&::-webkit-slider-thumb]:bg-switch [&::-webkit-slider-thumb]:transition-shadow [&::-webkit-slider-thumb]:duration-150',
            'focus-visible:[&::-webkit-slider-thumb]:ring-4 focus-visible:[&::-webkit-slider-thumb]:ring-primary/30',
            '[&::-moz-range-track]:h-2 [&::-moz-range-track]:w-full [&::-moz-range-track]:rounded-full [&::-moz-range-track]:bg-surface-1',
            '[&::-moz-range-thumb]:size-4 [&::-moz-range-thumb]:box-border [&::-moz-range-thumb]:appearance-none [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:border-4 [&::-moz-range-thumb]:border-primary [&::-moz-range-thumb]:bg-switch [&::-moz-range-thumb]:transition-shadow [&::-moz-range-thumb]:duration-150',
            'focus-visible:[&::-moz-range-thumb]:ring-4 focus-visible:[&::-moz-range-thumb]:ring-primary/30',
        ]) }}
    />
    @if ($stops)
        <div class="flex justify-between px-2" aria-hidden="true">
            @foreach ($stops as $stop)
                <span class="text-muted-foreground flex w-0 justify-center text-xs whitespace-nowrap tabular-nums">{{ $ticks[$stop] ?? '' }}</span>
            @endforeach
        </div>
    @endif
</div>
