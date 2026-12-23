{{--
    <x-strux::radio> — A radio input in semantic tokens.

    Renders one of three layouts based on the props supplied:
      • Default                 — radio + inline label.
      • List with description   — radio + bold label + muted description below.
                                  Triggered when `description` is filled (slot or prop).
      • Radio within form input — entire control wrapped in a bordered form-input panel.
                                  Triggered with `inForm` (boolean).

    `$attributes` merges onto the actual <input type="radio"> element so callers can
    add `wire:model`, `x-model`, `id`, ARIA, data-*, etc. without forking the file.

    Props
        name           string                                                                required
        value          string                                                                required
        label          string — slot wins if both are provided                                null
        description    string — slot wins if both are provided; presence selects the         null
                       "list with description" layout
        checked        bool                                                                  false
        disabled       bool                                                                  false
        inForm         bool — wraps the radio in a bordered form-input panel                 false
        id             string — DOM id used to wire <label for> and aria-describedby;        auto
                       defaults to a kebab-cased "{name}-{value}"

    Notes
        • The `id` is used to wire `<label for="…">` and (when description is present)
          `aria-describedby="{id}-description"`. Override `id` if you need to disambiguate
          multiple radios that share the same `name`/`value` pair on a single page.
        • Use the `label` slot (<x-slot:label>) for rich content (badges, icons). Use the
          `label` prop for plain text — terser at the call site.

    Examples
        // Basic — single radio in a group
        <x-strux::radio name="plan" value="free" label="Free" checked />
        <x-strux::radio name="plan" value="pro"  label="Pro" />

        // List with description (label + secondary description)
        <x-strux::radio
            name="notify"
            value="immediately"
            label="Immediately"
            description="Email me as soon as a workspace is deleted."
            checked
        />

        // Radio within a form-input panel
        <x-strux::radio name="shipping" value="standard" label="Standard shipping" inForm />
        <x-strux::radio name="shipping" value="express"  label="Express shipping"  inForm />

        // Livewire binding via $attributes passthrough
        <x-strux::radio name="role" value="admin"  label="Admin"  wire:model.live="role" />
        <x-strux::radio name="role" value="member" label="Member" wire:model.live="role" />

        // Slot label for rich content
        <x-strux::radio name="tier" value="enterprise">
            <x-slot:label>
                Enterprise <span class="ms-2 text-xs text-muted-foreground">(SSO)</span>
            </x-slot:label>
        </x-strux::radio>
--}}
@props([
    'name',
    'value',
    'label' => null,
    'description' => null,
    'checked' => false,
    'disabled' => false,
    'inForm' => false,
    'id' => null,
])

@php
    $resolvedId = $id ?? \Illuminate\Support\Str::slug($name.'-'.$value);
    $descriptionId = $resolvedId.'-description';

    // A `<x-slot:label>` arrives as a ComponentSlot; the `label` prop arrives as a string.
    $hasLabelSlot = $label instanceof \Illuminate\View\ComponentSlot && ! $label->isEmpty();
    $hasLabelProp = ! $hasLabelSlot && filled($label);

    $hasDescriptionSlot = $description instanceof \Illuminate\View\ComponentSlot && ! $description->isEmpty();
    $hasDescriptionProp = ! $hasDescriptionSlot && is_string($description) && filled($description);
    $hasDescription = $hasDescriptionSlot || $hasDescriptionProp;

    $inputClasses = 'shrink-0 size-4 bg-transparent border-control-line rounded-full shadow-2xs text-control-checked focus:ring-0 focus:ring-offset-0 checked:bg-control-checked checked:border-control-checked disabled:opacity-50 disabled:pointer-events-none';
@endphp

@if ($inForm)
    <!-- Radio (within form input) -->
    <label
        for="{{ $resolvedId }}"
        class="flex items-center p-3 w-full bg-layer border border-layer-line rounded-lg text-sm focus:border-control focus:ring-control"
    >
        <input
            type="radio"
            name="{{ $name }}"
            value="{{ $value }}"
            id="{{ $resolvedId }}"
            @checked($checked)
            @disabled($disabled)
            {{ $attributes->class([$inputClasses]) }}
        >
        <span class="text-sm ms-3 font-medium text-foreground">
            @if ($hasLabelSlot || $hasLabelProp)
                {{ $label }}
            @else
                {{ $slot }}
            @endif
        </span>
    </label>
    <!-- End Radio (within form input) -->
@elseif ($hasDescription)
    <!-- Radio (list with description) -->
    <div class="relative flex items-start">
        <div class="flex items-center h-5 mt-1">
            <input
                type="radio"
                name="{{ $name }}"
                value="{{ $value }}"
                id="{{ $resolvedId }}"
                aria-describedby="{{ $descriptionId }}"
                @checked($checked)
                @disabled($disabled)
                {{ $attributes->class([$inputClasses]) }}
            >
        </div>
        <label for="{{ $resolvedId }}" class="ms-3">
            <span class="block text-sm font-medium text-foreground">
                @if ($hasLabelSlot || $hasLabelProp)
                    {{ $label }}
                @else
                    {{ $slot }}
                @endif
            </span>
            <span id="{{ $descriptionId }}" class="block text-sm text-muted-foreground-2">
                {{ $description }}
            </span>
        </label>
    </div>
    <!-- End Radio (list with description) -->
@else
    <!-- Radio -->
    <div class="flex items-center">
        <input
            type="radio"
            name="{{ $name }}"
            value="{{ $value }}"
            id="{{ $resolvedId }}"
            @checked($checked)
            @disabled($disabled)
            {{ $attributes->class([$inputClasses]) }}
        >
        <label for="{{ $resolvedId }}" class="text-sm ms-3 font-medium text-foreground">
            @if ($hasLabelSlot || $hasLabelProp)
                {{ $label }}
            @else
                {{ $slot }}
            @endif
        </label>
    </div>
    <!-- End Radio -->
@endif
