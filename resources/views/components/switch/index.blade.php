{{--
    <x-strux::switch> — A toggle switch. A styled checkbox that emits a single
    boolean form value via the standard `name`/`value` form contract.

    Renders one of two layouts based on the props supplied:
      • Toggle only          — bare switch, no inline label.
      • Toggle with label    — switch + bold label (+ optional secondary description).
                               Triggered when `label` is filled (slot or prop).

    `$attributes` merges onto the underlying <input type="checkbox"> so callers
    can add `wire:model`, `x-model`, `id`, ARIA, data-*, etc. directly on the
    component without forking the file.

    Props
        name           string                                                          required
        value          string — submitted when checked                                 '1'
        label          string — slot wins if both are provided                         null
        description    string — slot wins if both are provided                         null
        checked        bool — initial checked state                                    false
        disabled       bool                                                            false
        id             string — DOM id used to wire <label for> and aria-describedby   auto
                       defaults to "switch-{name}" (kebab-cased)

    Notes
        A switch is a styled checkbox: when unchecked the browser submits
        nothing, when checked it submits `value`. Pair with a hidden input of
        the same name + an empty value upstream if you need an explicit
        unchecked submission (Laravel forms typically don't).

        The track uses `bg-surface-1` (off) and `bg-control-checked` (on); the
        thumb uses the `bg-switch` semantic token.

        Override `id` if multiple switches with the same `name` appear on a
        single page and need disambiguation.

    Examples
        // Toggle only
        <x-strux::switch name="notify_on_drift" />

        // With label
        <x-strux::switch name="notify_on_drift" label="Notify Me About Drift" />

        // With label and description
        <x-strux::switch
            name="auto_remediate"
            label="Auto-Remediate"
            description="Redshirt applies a suggested fix when it changes no one's access."
            checked
        />

        // Disabled
        <x-strux::switch name="archive_alerts" label="Archive Alerts" disabled />

        // Livewire two-way binding
        <x-strux::switch name="enabled" wire:model.live="form.enabled" label="Enabled" />

        // Slot label for rich content
        <x-strux::switch name="beta_features">
            <x-slot:label>Beta features <x-strux::badge>Preview</x-strux::badge></x-slot:label>
            <x-slot:description>Opt in to features that may change without notice.</x-slot:description>
        </x-strux::switch>
--}}
@props([
    'name',
    'value' => '1',
    'label' => null,
    'description' => null,
    'checked' => false,
    'disabled' => false,
    'id' => null,
])

@php
    $resolvedId = $id ?? \Illuminate\Support\Str::slug('switch-'.$name);
    $descriptionId = $resolvedId.'-description';

    // When a prop and named slot share a name, Blade unifies them — `$label` is
    // either the string prop value or a ComponentSlot instance.
    $hasLabelSlot = $label instanceof \Illuminate\View\ComponentSlot && ! $label->isEmpty();
    $hasDescriptionSlot = $description instanceof \Illuminate\View\ComponentSlot && ! $description->isEmpty();

    $hasLabel = $hasLabelSlot || (is_string($label) && filled($label));
    $hasDescription = $hasDescriptionSlot || (is_string($description) && filled($description));

    $trackClasses = 'absolute inset-0 bg-switch-track rounded-full transition-colors duration-200 ease-in-out peer-checked:bg-control-checked peer-disabled:opacity-50 peer-disabled:pointer-events-none';
    $thumbClasses = 'absolute top-1/2 start-0.5 -translate-y-1/2 size-5 bg-switch rounded-full shadow-sm transition-transform duration-200 ease-in-out peer-checked:translate-x-full peer-checked:bg-on-accent';
@endphp

@if ($hasLabel)
    <!-- Switch (with label) -->
    <label
        for="{{ $resolvedId }}"
        @class([
            'flex items-start gap-x-3',
            'cursor-pointer' => ! $disabled,
            'cursor-not-allowed' => $disabled,
        ])
    >
        <span class="relative inline-block w-11 h-6 shrink-0">
            <input
                type="checkbox"
                id="{{ $resolvedId }}"
                name="{{ $name }}"
                value="{{ $value }}"
                @if ($hasDescription) aria-describedby="{{ $descriptionId }}" @endif
                @checked($checked)
                @disabled($disabled)
                {{ $attributes->class(['peer sr-only']) }}
            />
            <span class="{{ $trackClasses }}"></span>
            <span class="{{ $thumbClasses }}"></span>
        </span>

        <span @class([
            'flex flex-col',
            'opacity-50' => $disabled,
        ])>
            <span class="text-sm font-medium text-foreground">
                {{ $label }}
            </span>
            @if ($hasDescription)
                <span id="{{ $descriptionId }}" class="text-sm text-muted-foreground-1">
                    {{ $description }}
                </span>
            @endif
        </span>
    </label>
    <!-- End Switch (with label) -->
@else
    <!-- Switch -->
    <label
        for="{{ $resolvedId }}"
        @class([
            'relative inline-block w-11 h-6',
            'cursor-pointer' => ! $disabled,
            'cursor-not-allowed' => $disabled,
        ])
    >
        <input
            type="checkbox"
            id="{{ $resolvedId }}"
            name="{{ $name }}"
            value="{{ $value }}"
            @checked($checked)
            @disabled($disabled)
            {{ $attributes->class(['peer sr-only']) }}
        />
        <span class="{{ $trackClasses }}"></span>
        <span class="{{ $thumbClasses }}"></span>
    </label>
    <!-- End Switch -->
@endif
