{{--
    <x-strux::textarea> — A textarea with an optional floating label,
    sizes, helper text, and Livewire/Laravel validation state.

    Renders a single <textarea>, optionally wrapped in a floating-label
    container when `label` is provided. Errors flow in automatically from
    the Laravel `$errors` bag, keyed on the `name` prop — same pattern as
    a future <x-strux::input>: when $errors->has($name), the textarea gets
    destructive styling and the first error message replaces helperText.

    Props
        name           string                                            required
        value          string — initial value (slot wins over value)     null
        label          string — when filled, renders a floating label    null
        size           'sm' | 'md' | 'lg'                                'md'
        rows           int                                               3
        placeholder    string                                            null
        readonly       bool                                              false
        disabled       bool                                              false
        helperText     string — small caption below the field            null
        id             string — element id (auto-derived from `name`)    null

    Notes
        $attributes merge onto the <textarea> itself, so callers can pass
        wire:model, x-data, autocomplete, maxlength, aria-*, etc.

        Floating-label mode requires a non-empty placeholder so the
        :not(:placeholder-shown) trick works — when `label` is set and no
        placeholder is passed, a single space is used.

        Validation: when $errors->has($name), the field renders with
        destructive border + ring, and helperText is replaced by the first
        error message styled in destructive. Pass `name` to opt in.

    Examples
        <x-strux::textarea name="comment" placeholder="e.g. Rotated the Okta token after the audit." aria-label="Comment" />

        <x-strux::textarea
            name="bio"
            label="Bio"
            size="lg"
            :rows="5"
            wire:model="bio"
        />

        <x-strux::textarea
            name="notes"
            label="Notes"
            helperText="Markdown supported."
            :value="old('notes')"
        />

        <x-strux::textarea name="readonly_text" readonly :value="$record->summary" />
--}}
@props([
    'name',
    'value' => null,
    'label' => null,
    'size' => 'md',
    'rows' => 3,
    'placeholder' => null,
    'readonly' => false,
    'disabled' => false,
    'helperText' => null,
    'id' => null,
])

@php
    $hasFloatingLabel = filled($label);
    $fieldId = $id ?? 'textarea-' . str_replace(['[', ']', '.'], '-', $name);
    $hasError = isset($errors) && $errors->has($name);
    $errorMessage = $hasError ? $errors->first($name) : null;

    // Floating label needs a non-empty placeholder for :not(:placeholder-shown).
    $effectivePlaceholder = $placeholder ?? ($hasFloatingLabel ? ' ' : null);

    $sizeClasses = match ($size) {
        'sm' => $hasFloatingLabel ? 'p-3' : 'py-1 sm:py-2 px-3',
        'lg' => $hasFloatingLabel ? 'p-5' : 'py-2 px-3 sm:p-5',
        default => $hasFloatingLabel ? 'p-4' : 'py-2 px-3 sm:py-3 sm:px-4',
    };

    $baseClasses = [
        'block w-full rounded-lg sm:text-sm',
        'bg-layer text-foreground placeholder:text-placeholder',
        'border',
        'focus:outline-none focus:ring-1',
        'disabled:opacity-50 disabled:pointer-events-none',
        'read-only:opacity-75 read-only:cursor-default',
        $sizeClasses,
        // Validation-aware border + focus ring.
        'border-destructive focus:border-destructive focus:ring-destructive' => $hasError,
        'border-input-line hover:border-input-line-hover focus:border-control focus:ring-control' => ! $hasError,
        // Floating label space adjustments. The placeholder shows only once the label has floated up (focus), or it
        // would sit under the resting label.
        'peer focus:pt-6 focus:pb-2 not-placeholder-shown:pt-6 not-placeholder-shown:pb-2 placeholder:text-transparent focus:placeholder:text-placeholder' => $hasFloatingLabel,
    ];

    $captionText = $errorMessage ?? $helperText;
    $captionClasses = $hasError
        ? 'mt-2 text-xs text-destructive'
        : 'mt-2 text-xs text-field-subtle';

    // Keep a caller's aria-describedby (e.g. an <x-strux::field.description>)
    // and add the error caption id to it — a second attribute would be ignored.
    $describedBy = trim(implode(' ', array_filter([
        (string) $attributes->get('aria-describedby'),
        $hasError ? $fieldId . '-caption' : null,
    ])));
@endphp

@if ($hasFloatingLabel)
    <div class="relative">
        <textarea
            id="{{ $fieldId }}"
            name="{{ $name }}"
            rows="{{ $rows }}"
            placeholder="{{ $effectivePlaceholder }}"
            @if ($readonly) readonly @endif
            @if ($disabled) disabled @endif
            @if ($hasError) aria-invalid="true" @endif
            @if (filled($describedBy)) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->except('aria-describedby')->class($baseClasses) }}
        >{{ trim($slot) !== '' ? $slot : $value }}</textarea>
        <label
            for="{{ $fieldId }}"
            class="absolute top-0 inset-s-0 p-4 h-full truncate pointer-events-none transition ease-in-out duration-100 border border-transparent origin-top-left text-sm text-field-subtle peer-disabled:opacity-50 peer-disabled:pointer-events-none peer-focus:scale-90 peer-focus:translate-x-0.5 peer-focus:-translate-y-1.5 peer-focus:text-foreground peer-focus:font-normal peer-focus:text-xs peer-focus:font-mono peer-not-placeholder-shown:scale-90 peer-not-placeholder-shown:translate-x-0.5 peer-not-placeholder-shown:-translate-y-1.5 peer-not-placeholder-shown:text-foreground peer-not-placeholder-shown:font-normal peer-not-placeholder-shown:text-xs peer-not-placeholder-shown:font-mono"
        >
            {{ $label }}
        </label>
    </div>
@else
    <textarea
        id="{{ $fieldId }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @if (filled($effectivePlaceholder)) placeholder="{{ $effectivePlaceholder }}" @endif
        @if ($readonly) readonly @endif
        @if ($disabled) disabled @endif
        @if ($hasError) aria-invalid="true" @endif
        @if (filled($describedBy)) aria-describedby="{{ $describedBy }}" @endif
        {{ $attributes->except('aria-describedby')->class($baseClasses) }}
    >{{ trim($slot) !== '' ? $slot : $value }}</textarea>
@endif

@if (filled($captionText))
    <p id="{{ $fieldId }}-caption" class="{{ $captionClasses }}">{{ $captionText }}</p>
@endif
