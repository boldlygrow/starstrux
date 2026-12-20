{{--
    <x-strux::tri-toggle> — Three-state segmented control: enabled / excluded / future.

    Designed for the Attribute Dimensions list (Step 4) where each attribute is
    explicitly marked as "available for policy conditions" (enabled), "never
    allowed as a condition" (excluded), or "deferred for later consideration"
    (future). Mark-once UI; not a multi-toggle.

    Props
        name        string                                              required
        value       'enabled' | 'excluded' | 'future' | null            null
        disabled    bool                                                false
        size        'sm' | 'md'                                         'md'

    Notes
        Submits as a single hidden input. Alpine handles the client-side toggle;
        `wire:model` on the component flows through to the hidden input via the
        `$attributes` merge, so Livewire reactivity Just Works:

            <x-strux::tri-toggle name="dim_division" wire:model.live="dims.division" />

        Excluded uses the destructive token; enabled/future use raw palette
        utilities (green/yellow), matching the documented exception in
        `<x-strux::badge>`.

        Icons (phosphor):
          enabled  → phosphor-check
          excluded → phosphor-x
          future   → phosphor-clock

    Examples
        <x-strux::tri-toggle name="dim_division" value="enabled" />
        <x-strux::tri-toggle name="dim_address" wire:model.live="address" />
        <x-strux::tri-toggle name="dim_phone" value="future" size="sm" />
--}}
@props([
    'name',
    'value' => null,
    'disabled' => false,
    'size' => 'md',
])

@php
    $sizeClasses = match ($size) {
        'sm' => 'h-7 px-2 text-xs gap-1',
        default => 'h-9 px-3 text-sm gap-1.5',
    };
    $iconSize = $size === 'sm' ? 'size-3.5' : 'size-4';

    $states = [
        'enabled' => [
            'label' => 'Enabled',
            'icon' => 'phosphor-check',
            'active' => 'bg-green-100 text-green-800 dark:bg-green-500/10 dark:text-green-500',
        ],
        'excluded' => [
            'label' => 'Excluded',
            'icon' => 'phosphor-x',
            'active' => 'bg-destructive/10 text-destructive',
        ],
        'future' => [
            'label' => 'Future',
            'icon' => 'phosphor-clock',
            'active' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-500/10 dark:text-yellow-500',
        ],
    ];
@endphp

<div
    x-data="{ value: @js($value) }"
    role="radiogroup"
    aria-label="{{ $name }}"
    @class([
        'border-border bg-background-1 inline-flex items-center rounded-md border p-0.5',
        'opacity-50 pointer-events-none' => $disabled,
    ])
>
    <input type="hidden" name="{{ $name }}" x-bind:value="value" {{ $attributes }} />

    @foreach ($states as $stateKey => $state)
        <button
            type="button"
            role="radio"
            x-bind:aria-checked="value === '{{ $stateKey }}'"
            x-on:click="value = (value === '{{ $stateKey }}' ? null : '{{ $stateKey }}')"
            x-bind:class="value === '{{ $stateKey }}' ? '{{ $state['active'] }}' : 'text-muted-foreground hover:text-foreground'"
            class="focus-visible:ring-primary inline-flex items-center justify-center rounded font-medium transition-colors focus-visible:outline-hidden focus-visible:ring-2 {{ $sizeClasses }}"
        >
            <x-icon :name="$state['icon']" class="{{ $iconSize }} shrink-0" />
            <span>{{ $state['label'] }}</span>
        </button>
    @endforeach
</div>
