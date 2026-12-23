{{--
    <x-strux::checkbox> — A checkbox with its label.

    Renders a checkbox with a label, with two visual variants:

      • default  — checkbox + label inline. When `description` is set, the
                   label and description stack on the right (the "list
                   with description" variant). Suitable for stand-alone
                   checkboxes, settings rows, and "notify me" style options.
      • boxed    — the entire row is a bordered, padded label container so
                   the checkbox visually fits into a stack of form inputs
                   (the "checkbox within form input" variant).

    Like <x-strux::switch>, the checkbox renders bare — just the <input>, no label
    wrapper — when no `label`, `description`, or slot content is given. Bare
    checkboxes MUST be labelled by the caller (aria-label / aria-labelledby);
    use this for table row selection and matrix cells where a visible label
    doesn't fit.

    Props
        name           string — omitted from the markup when null            null
        value          scalar — value submitted when checked                 '1'
        id             string — derived from the first of `name` and         auto
                       `value`, the `wire:model` binding (and `value`),
                       or the label, so it's the same on every render
                       and Livewire's morph keeps the label's `for` in
                       step. Only a checkbox with none of them gets a
                       random id. Pass `id` when two checkboxes on a
                       page would derive the same one
        label          string — label text (falls back to slot when null)    null
        description    string — secondary text under the label               null
        checked        bool                                                  false
        disabled       bool                                                  false
        variant        'default' | 'boxed'                                   'default'

    Notes
        $attributes are merged onto the <input type="checkbox"> itself, so
        callers can pass `wire:model`, `x-model`, `required`, `aria-*`,
        `data-*`, etc. directly:

            <x-strux::checkbox name="agree" wire:model="agree" label="I agree" />

        For the description variant, the label and description are linked
        via aria-describedby for assistive tech.

        Wrapper-level classes (e.g. spacing between rows) should be applied
        on the parent — the merged $attributes flow to the <input>, not the
        wrapper.

    Examples
        // Default: checkbox + label
        <x-strux::checkbox name="release_notes" label="Email Me Release Notes" />

        // List with description: label + supporting text
        <x-strux::checkbox
            name="notify_delete"
            label="Workspace Deleted"
            description="Email me when someone deletes a workspace."
            checked
        />

        // Checkbox within a form input row
        <x-strux::checkbox name="default_terms" variant="boxed" label="Default checkbox" />

        // Slot-based label (icon, badge, anything richer than plain text)
        <x-strux::checkbox name="agree">
            I agree to the <a href="/legal/terms" class="text-primary hover:underline">Terms</a>.
        </x-strux::checkbox>

        // Livewire binding + disabled state
        <x-strux::checkbox name="auto_renew" wire:model="autoRenew" label="Auto-renew" :disabled="$locked" />

        // Bare (no label markup) — caller supplies the accessible name
        <x-strux::checkbox name="selected[]" :value="$row->id" aria-label="Select row" wire:model.live="selected" />
--}}
@props([
    'name' => null,
    'value' => '1',
    'id' => null,
    'label' => null,
    'description' => null,
    'checked' => false,
    'disabled' => false,
    'variant' => 'default',
])

@php
    $variant = $variant === 'boxed' ? 'boxed' : 'default';

    $bare = blank($label) && blank($description) && $slot->isEmpty();

    // Derived from the props wherever possible: an id that changed on every
    // render broke Livewire's morph and the label's `for` after an update.
    $model = $attributes->wire('model')->value(); // false without a wire:model
    $idSource = match (true) {
        filled($name) => $name . '-' . $value,
        is_string($model) && $model !== '' => $model . '-' . $value,
        filled($label) => $label,
        default => null,
    };
    $checkboxId = $id ?? ($idSource !== null ? \Illuminate\Support\Str::slug('checkbox-' . $idSource) : 'checkbox-' . uniqid());
    $descriptionId = filled($description) ? $checkboxId . '-description' : null;

    $inputClasses = 'shrink-0 size-4 bg-transparent border-control-line rounded-sm shadow-2xs text-control-checked focus:ring-0 focus:ring-offset-0 checked:bg-control-checked checked:border-control-checked disabled:opacity-50 disabled:pointer-events-none';

    // Labeled variants nudge the box down to align with the first text line.
    $labeledInputClasses = 'mt-0.5 ' . $inputClasses;
@endphp

@if ($bare)
    {{-- Bare input — no label wrapper; caller provides aria-label/aria-labelledby --}}
    <input
        type="checkbox"
        id="{{ $checkboxId }}"
        @if (filled($name)) name="{{ $name }}" @endif
        @if (! is_null($value)) value="{{ $value }}" @endif
        @if ($checked) checked @endif
        @if ($disabled) disabled @endif
        {{ $attributes->class([$inputClasses]) }}
    >
@elseif ($variant === 'boxed')
    {{-- Checkbox within form input --}}
    <label
        for="{{ $checkboxId }}"
        class="flex items-center p-3 w-full bg-layer border border-layer-line rounded-lg text-sm focus-within:border-control focus-within:ring-1 focus-within:ring-control"
    >
        <input
            type="checkbox"
            id="{{ $checkboxId }}"
            @if (filled($name)) name="{{ $name }}" @endif
            @if (! is_null($value)) value="{{ $value }}" @endif
            @if ($checked) checked @endif
            @if ($disabled) disabled @endif
            @if ($descriptionId) aria-describedby="{{ $descriptionId }}" @endif
            {{ $attributes->class([$labeledInputClasses]) }}
        >

        <span class="ms-3 flex flex-col">
            <span class="text-sm text-muted-foreground-1">
                @if (filled($label)) {{ $label }} @else {{ $slot }} @endif
            </span>

            @if (filled($description))
                <span id="{{ $descriptionId }}" class="text-sm text-muted-foreground-2">
                    {{ $description }}
                </span>
            @endif
        </span>
    </label>
@else
    {{-- Default / list-with-description --}}
    <div class="relative flex items-start">
        <div class="flex items-center h-5 mt-1">
            <input
                type="checkbox"
                id="{{ $checkboxId }}"
                @if (filled($name)) name="{{ $name }}" @endif
                @if (! is_null($value)) value="{{ $value }}" @endif
                @if ($checked) checked @endif
                @if ($disabled) disabled @endif
                @if ($descriptionId) aria-describedby="{{ $descriptionId }}" @endif
                {{ $attributes->class([$labeledInputClasses]) }}
            >
        </div>

        <label for="{{ $checkboxId }}" class="ms-3">
            @if (filled($description))
                <span class="block text-sm font-medium text-foreground">
                    @if (filled($label)) {{ $label }} @else {{ $slot }} @endif
                </span>
                <span id="{{ $descriptionId }}" class="block text-sm text-muted-foreground-2">
                    {{ $description }}
                </span>
            @else
                <span class="block text-sm font-medium text-foreground">
                    @if (filled($label)) {{ $label }} @else {{ $slot }} @endif
                </span>
            @endif
        </label>
    </div>
@endif
