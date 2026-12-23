{{--
    <x-strux::input-submit> — Single-field POST form with a trailing icon submit button.

    A field with a trailing button joined to it, in a
    self-contained <form>. CSRF is baked in. PUT/PATCH/DELETE are spoofed via
    @method on a POST form. The default slot is reserved for additional
    <input type="hidden"> children (scope, ids, return_to, …).

    The text field's styling — including the floating-label end-state
    (text-xs font-mono font-normal, full ink) — mirrors <x-strux::input>. Keep the two in
    sync when polishing the look.

    Props
        action          string  — form action URL                                  required
        method          string  — POST | PUT | PATCH | DELETE                      'POST'
        name            string  — input name (also used for $errors lookup)        required
        value           string  — initial value; falls back to old($name)          null
        type            string  — text/email/search/url/…                          'text'
        label           string  — floating label (omit for plain input)            null
        placeholder     string  — input placeholder                                null
        icon            string  — Phosphor icon name on the submit button          'phosphor-arrow-right'
        submitLabel     string  — sr-only label on the submit button               'Submit'
        buttonVariant   string  — any <x-strux::button> variant                           'primary'
        disabled         bool   — disables both the input and the button           false
        tooltip          string — always-on tooltip text                            null
        disabledTooltip  string — tooltip shown only when disabled                  null
                         (overrides `tooltip` while disabled; falls back to
                         `tooltip` when this is null)
        tooltipPlacement 'top' | 'bottom' | 'left' | 'right' | 'auto'              'top'
        helperText      string  — small text below the row                         null
                        (replaced by the first $errors message when invalid)
        id              string  — input id (auto-generated from name when omitted) null

    Slots
        default         <input type="hidden"> children rendered inside the <form>.

    Validation auto-wiring
        When `name` is set and the shared $errors bag has a message for it, the
        field renders with destructive styling, `aria-invalid="true"`, and the
        first error message replaces helperText. Works for plain HTTP requests
        (Laravel injects $errors via ShareErrorsFromSession) and Livewire (which
        merges its validator into the same bag on render).

    $attributes routing
        Caller attributes are split between the <form> and the inner <input>:
          - `class` and `wire:submit*`       → <form>
          - Everything else (wire:model.*,   → <input>
            autofocus, autocomplete, x-data,
            data-*, aria-*, etc.)
        This makes Livewire wiring natural — see "Livewire" below.

    Livewire (reactive icon, disabled state, server-driven validation)
        - `:icon` and `:disabled` are plain Blade props, so passing computed
          values re-renders the button on every Livewire update.
        - `wire:model.live="…"` lands on the <input> for live binding while the
          user types; `wire:submit.prevent="…"` lands on the <form>.

        Example: switch between SSO fingerprint and email-magic-link icons
        based on whether the typed domain matches a known SSO domain.

            // App\Livewire\LoginEmailField
            public string $email = '';

            #[Computed]
            public function ssoEnabled(): bool
            {
                return filled($this->email)
                    && filter_var($this->email, FILTER_VALIDATE_EMAIL)
                    && SsoDomain::query()
                        ->where('domain', Str::after($this->email, '@'))
                        ->exists();
            }

            // resources/views/livewire/login-email-field.blade.php
            <x-strux::input-submit
                :action="route('auth.email')"
                name="email"
                type="email"
                label="Email Address"
                :icon="$this->ssoEnabled ? 'phosphor-fingerprint' : 'phosphor-envelope'"
                :disabled="! filter_var($email, FILTER_VALIDATE_EMAIL)"
                wire:model.live.debounce.300ms="email"
                wire:submit.prevent="continue"
            />


    Examples
        // Bare quick-add form
        <x-strux::input-submit :action="route('tags.store')" name="tag" placeholder="e.g. production" aria-label="Add a tag" />

        // Floating label + helper text
        <x-strux::input-submit
            :action="route('search')"
            name="q"
            label="Search"
            helper-text="Press enter or click →"
        />

        // PUT spoofed; danger button + trash icon
        <x-strux::input-submit
            :action="route('keys.destroy', $key)"
            name="confirmation"
            method="DELETE"
            label="Type the key name to confirm"
            icon="phosphor-trash"
            button-variant="danger"
        />

        // Hidden inputs alongside the named field
        <x-strux::input-submit :action="route('subscribe')" name="email" type="email" label="Email">
            <input type="hidden" name="list_id" value="{{ $list->id }}">
            <input type="hidden" name="return_to" value="{{ url()->current() }}">
        </x-strux::input-submit>
--}}
@props([
    'action',
    'method' => 'POST',
    'name',
    'value' => null,
    'type' => 'text',
    'label' => null,
    'placeholder' => null,
    'icon' => 'phosphor-arrow-right',
    'submitLabel' => 'Submit',
    'buttonVariant' => 'primary',
    'disabled' => false,
    'tooltip' => null,
    'disabledTooltip' => null,
    'tooltipPlacement' => 'top',
    'helperText' => null,
    'id' => null,
])

@php
    $verb = strtoupper($method);
    $formMethod = $verb === 'GET' ? 'GET' : 'POST';

    $resolvedId = $id ?? 'input-submit-' . $name;

    $hasError = filled($name) && isset($errors) && $errors->has($name);
    $errorMessage = $hasError ? $errors->first($name) : null;
    $effectiveHelper = $errorMessage ?? $helperText;

    $useFloatingLabel = filled($label);
    // The submit button is nested inside the field on the right edge. Always
    // 32×32 (size="sm") so it sits with comfortable padding inside the field.
    $inputPadding = $useFloatingLabel ? 'pt-6 pb-2 ps-3 pe-14' : 'py-2.5 ps-3 pe-14';
    $resolvedValue = $value ?? old($name);
    $effectivePlaceholder = $placeholder ?? ($useFloatingLabel ? ' ' : null);

    // Tooltip merge — mirrors <x-strux::button>'s precedent. When disabled,
    // disabledTooltip wins; otherwise falls back to the always-on tooltip.
    $effectiveTooltip = $disabled ? ($disabledTooltip ?? $tooltip) : $tooltip;

    // Split caller-provided attributes between the <form> and the <input>:
    //   - `class` and any `wire:submit*` directives → form
    //   - Everything else (`wire:model.*`, `autofocus`, `autocomplete`, `x-data`,
    //     `data-*`, etc.) → input
    // This makes the natural Livewire wiring `<x-strux::input-submit wire:model.live="email"
    //   wire:submit.prevent="check" ...>` Just Work.
    $formAttributes = $attributes
        ->only('class')
        ->merge($attributes->whereStartsWith('wire:submit')->getAttributes());
    $inputAttributes = $attributes
        ->except('class')
        ->whereDoesntStartWith('wire:submit');
@endphp

<form
    action="{{ $action }}"
    method="{{ $formMethod }}"
    {{ $formAttributes->class(['w-full']) }}
>
    @csrf
    @if ($verb !== 'POST' && $verb !== 'GET')
        @method($verb)
    @endif

    {{-- Hidden inputs slot (scope ids, return_to, etc.) --}}
    {{ $slot }}

    <x-strux::tooltip :text="$effectiveTooltip" :placement="$tooltipPlacement" block>
    <div class="relative">
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $resolvedId }}"
            @if (filled($resolvedValue)) value="{{ $resolvedValue }}" @endif
            @if (filled($effectivePlaceholder)) placeholder="{{ $effectivePlaceholder }}" @endif
            @disabled($disabled)
            @if ($hasError) aria-invalid="true" aria-describedby="{{ $resolvedId }}-helper" @endif
            {{ $inputAttributes->class([
                'block w-full text-sm rounded-lg shadow-2xs',
                'bg-card text-foreground placeholder:text-placeholder',
                'border',
                'font-mono',
                'border-input-line hover:border-input-line-hover' => ! $hasError,
                '!border-destructive focus:!ring-destructive focus:!border-destructive' => $hasError,
                'focus:outline-none focus:ring-1 focus:ring-control focus:border-control',
                'disabled:opacity-50 disabled:pointer-events-none',
                $inputPadding,
                'peer placeholder:text-transparent focus:placeholder:text-placeholder' => $useFloatingLabel,
            ]) }}
        />

        @if ($useFloatingLabel)
            <label
                for="{{ $resolvedId }}"
                class="absolute top-0 start-0 px-3 pe-14 h-full pointer-events-none flex items-center origin-top-left truncate uppercase tracking-wide transition ease-in-out duration-100 text-sm text-muted-foreground peer-focus:scale-90 peer-focus:translate-x-0.5 peer-focus:-translate-y-2.5 peer-focus:text-foreground peer-focus:font-normal peer-focus:text-xs peer-[:not(:placeholder-shown)]:scale-90 peer-[:not(:placeholder-shown)]:translate-x-0.5 peer-[:not(:placeholder-shown)]:-translate-y-2.5 peer-[:not(:placeholder-shown)]:text-foreground peer-[:not(:placeholder-shown)]:font-normal peer-[:not(:placeholder-shown)]:text-xs peer-disabled:opacity-50 peer-disabled:pointer-events-none"
            >{{ $label }}</label>
        @endif

        <x-strux::button
            type="submit"
            :variant="$buttonVariant"
            :icon="$icon"
            :disabled="$disabled"
            :aria-label="$submitLabel"
            size="sm"
            class="!absolute end-3 top-1/2 !-translate-y-1/2 !rounded-md focus:z-10"
        />
    </div>
    </x-strux::tooltip>

    @if (filled($effectiveHelper))
        <p
            id="{{ $resolvedId }}-helper"
            @class([
                'mt-2 text-xs',
                'text-destructive' => $hasError,
                'text-muted-foreground' => ! $hasError,
            ])
        >{{ $effectiveHelper }}</p>
    @endif
</form>
