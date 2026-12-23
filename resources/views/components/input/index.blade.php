{{--
    <x-strux::input> — A form input, with input-group add-ons.

    One component for a plain input and an input group. Group
    features (icon, suffixIcon, prefix, leadingSelect) are PROPS / slots on
    this component — there is no separate <x-strux::input-group>.

    Props
        name             string — form field name (required for $errors lookup)    null
        value            string — initial value                                     null
        type             'text' | 'email' | 'password' | 'number' | 'url' | …      'text'
        label            string — when set, renders a floating label         null
                         (exception: see "Floating label compatibility" notes)
        placeholder      string — input placeholder                                 null
        readonly         bool   — read-only attribute                               false
        disabled         bool   — disabled attribute                                false
        helperText       string — small helper text below the field                 null
                         (overridden by the first $errors message when invalid)
        cornerHint       string — small text above the field, top-right            null
                         (see "Corner hint compatibility" below)
        icon             string — leading Phosphor icon name (rendered inside)     null
        suffixIcon       string — trailing Phosphor icon name (rendered inside)    null
        prefix           string — leading add-on text outside the input border     null
                         (e.g. '$', 'https://', 'www.')
        id               string — input id (auto-generated from $name if omitted)  null

    Slots
        leadingSelect    optional <select> markup joined to the left of the input
                         (e.g. country-code selector + phone number). The slot
                         receives the join styling automatically — pass plain
                         <select class="...">…</select>; no wrapper needed.
        leading          optional button add-on joined to the left of the input
                         (e.g. a minus button on a stepper). Pass a plain
                         <button>; the slot styles it (padding, hover, focus
                         ring, disabled). Ignored when prefix or leadingSelect
                         is set.
        trailing         the same, joined to the right of the input (e.g. a
                         plus button).

    Validation auto-wiring
        When the shared $errors MessageBag contains a message for `name`, the
        input is rendered with destructive styling and `aria-invalid="true"`,
        and `helperText` is replaced by the first error message. Works for
        plain HTTP requests (Laravel injects $errors via ShareErrorsFromSession)
        and Livewire (Livewire merges its validator messages into the same bag
        on render). No global config needed.

    Floating label compatibility
        The floating label is positioned absolutely inside the input.
        It composes cleanly with `icon`, `suffixIcon`, `helperText`,
        `cornerHint`, and validation styling.

        It does NOT compose with `prefix` or `leadingSelect`: those split the
        field into multiple joined boxes, and the floating label has no clean
        anchor across the boundary. When `prefix` or `leadingSelect` is set
        AND `label` is set, the label degrades to a STATIC top-aligned label
        above the input — the same visual contract a corner hint expects.

    Corner hint compatibility
        The corner hint renders in a header row above the input alongside the
        label (if any). It does NOT overlap or hijack the floating label's
        animation — the floating label still animates inside the input box;
        the hint sits in its own row above the field. With no `label`, the
        hint sits alone in the header row, right-aligned.

    $attributes pass-through
        $attributes is merged onto the actual <input> element, so callers can
        pass `wire:model`, `x-data`, `data-*`, `autocomplete`, ARIA, custom
        `class`, etc., without forking the wrapper.

    Examples
        // Bare input
        <x-strux::input name="email" type="email" placeholder="e.g. dana@redshirt.example" />

        // Floating label
        <x-strux::input name="full_name" label="Full Name" />

        // Floating label + helper + Livewire
        <x-strux::input
            name="email"
            type="email"
            label="Work email"
            helperText="We'll never share your address."
            wire:model.blur="form.email"
        />

        // Corner hint above floating label
        <x-strux::input name="api_key" label="API key" cornerHint="Optional" />

        // Leading icon + trailing icon
        <x-strux::input name="q" placeholder="e.g. Dana Ruiz" aria-label="Search users" icon="phosphor-magnifying-glass" />
        <x-strux::input name="amount" type="number" suffixIcon="phosphor-currency-dollar" />

        // Prefix add-on (label degrades to static)
        <x-strux::input name="website" label="Website" prefix="https://" placeholder="redshirt.example" />

        // Stepper: readonly count between joined minus and plus buttons
        <x-strux::input value="1,000" readonly aria-label="Users" class="text-center">
            <x-slot:leading><button type="button" aria-label="Fewer"><x-icon name="phosphor-minus" class="size-4" /></button></x-slot:leading>
            <x-slot:trailing><button type="button" aria-label="More"><x-icon name="phosphor-plus" class="size-4" /></button></x-slot:trailing>
        </x-strux::input>

        // Leading select slot (country code + phone)
        <x-strux::input name="phone" label="Phone" type="tel">
            <x-slot:leadingSelect>
                <select name="country" class="...">
                    <option>+1</option>
                    <option>+44</option>
                </select>
            </x-slot:leadingSelect>
        </x-strux::input>

        // Validation auto-wiring — pass `name="email"`, and on a request where
        // $errors->has('email'), the field renders red with the first error
        // message replacing helperText. No code change needed at the call site.
        <x-strux::input name="email" label="Email" :value="old('email')" />
--}}
@props([
    'name' => null,
    'value' => null,
    'type' => 'text',
    'label' => null,
    'placeholder' => null,
    'readonly' => false,
    'disabled' => false,
    'helperText' => null,
    'cornerHint' => null,
    'icon' => null,
    'suffixIcon' => null,
    'prefix' => null,
    'id' => null,
])

@php
    $hasLeadingSelect = isset($leadingSelect) && ! $leadingSelect->isEmpty();
    $hasPrefix = filled($prefix);
    $hasLeading = ! $hasLeadingSelect && ! $hasPrefix && isset($leading) && ! $leading->isEmpty();
    $hasTrailing = isset($trailing) && ! $trailing->isEmpty();
    $hasStartAddon = $hasLeadingSelect || $hasPrefix || $hasLeading;
    $isGrouped = $hasStartAddon || $hasTrailing;

    $hasError = filled($name) && isset($errors) && $errors->has($name);
    $errorMessage = $hasError ? $errors->first($name) : null;
    $effectiveHelper = $errorMessage ?? $helperText;

    // Floating label only works on ungrouped inputs. With a prefix or leading
    // select, the label is rendered as a static top label instead.
    $useFloatingLabel = filled($label) && ! $isGrouped;
    $useStaticLabel = filled($label) && $isGrouped;

    $resolvedId = $id ?? (filled($name) ? 'input-' . $name : null);

    // Keep a caller's aria-describedby (e.g. an <x-strux::field.description>)
    // and add our helper/error id to it — a second attribute would be ignored.
    $describedByIds = array_filter(explode(' ', (string) $attributes->get('aria-describedby')));
    if (filled($effectiveHelper) && $resolvedId) {
        $describedByIds[] = $resolvedId . '-helper';
    }

    // Base input classes — reused across plain, floating-label, and group modes.
    $baseInput = [
        'block w-full text-sm rounded-lg',
        'bg-card text-foreground placeholder:text-placeholder',
        'border border-input-line hover:border-input-line-hover',
        'focus:outline-none focus:ring-1 focus:ring-control focus:border-control',
        'disabled:opacity-50 disabled:pointer-events-none',
        'read-only:bg-muted read-only:cursor-default',
    ];

    if ($hasError) {
        // Override border + ring with destructive equivalents.
        $baseInput[] = '!border-destructive focus:!ring-destructive focus:!border-destructive';
    }

    // Padding adjustments when icons are rendered inside the input.
    $paddingClasses = match (true) {
        filled($icon) && filled($suffixIcon) => 'ps-10 pe-10 py-2.5',
        filled($icon) => 'ps-10 pe-3 py-2.5',
        filled($suffixIcon) => 'ps-3 pe-10 py-2.5',
        default => 'px-3 py-2.5',
    };
    $baseInput[] = $paddingClasses;

    // Floating-label inputs need extra top padding so the label has space when
    // it shrinks up: pt-6 / pb-2 for the floating-label pattern.
    if ($useFloatingLabel) {
        $baseInput = array_filter($baseInput, fn ($c) => $c !== $paddingClasses);
        $floatingPadding = match (true) {
            filled($icon) && filled($suffixIcon) => 'ps-10 pe-10 pt-6 pb-2',
            filled($icon) => 'ps-10 pe-3 pt-6 pb-2',
            filled($suffixIcon) => 'ps-3 pe-10 pt-6 pb-2',
            default => 'px-3 pt-6 pb-2',
        };
        $baseInput[] = $floatingPadding;
        $baseInput[] = 'placeholder:text-transparent focus:placeholder:text-placeholder';
    }

    // Group-mode: rounded corners are applied to the outer flex container,
    // and the input keeps only the outer edges that have no add-on rounded.
    if ($isGrouped) {
        $groupedRounding = match (true) {
            $hasStartAddon && $hasTrailing => 'rounded-none',
            $hasTrailing => 'rounded-none rounded-s-lg',
            default => 'rounded-none rounded-e-lg',
        };
        $baseInput = array_map(
            fn ($c) => is_string($c) ? str_replace('rounded-lg', $groupedRounding, $c) : $c,
            $baseInput
        );
    }

    // Button add-ons (leading / trailing slots) style a plain <button> child.
    $addonButton = '[&>button]:inline-flex [&>button]:items-center [&>button]:px-3 [&>button]:hover:text-foreground [&>button]:hover:bg-muted-hover [&>button]:focus:outline-none [&>button]:focus-visible:ring-2 [&>button]:focus-visible:ring-control [&>button]:disabled:opacity-50 [&>button]:disabled:pointer-events-none';
@endphp

<div class="w-full">
    {{-- Header row: label (when not floating) + corner hint --}}
    @if ($useStaticLabel || filled($cornerHint))
        <div class="flex flex-wrap justify-between items-center gap-2 mb-2">
            @if ($useStaticLabel)
                <label for="{{ $resolvedId }}" class="block text-sm font-medium text-foreground">
                    {{ $label }}
                </label>
            @else
                <span></span>
            @endif

            @if (filled($cornerHint))
                <span class="text-xs text-field-subtle">{{ $cornerHint }}</span>
            @endif
        </div>
    @endif

    {{-- Field row --}}
    @if ($isGrouped)
        {{-- Input group: prefix/leadingSelect joined to input via flex --}}
        <div class="flex rounded-lg shadow-2xs">
            @if ($hasLeadingSelect)
                <div
                    class="flex items-center [&>select]:py-2.5 [&>select]:ps-3 [&>select]:pe-8 [&>select]:text-sm [&>select]:bg-card [&>select]:text-foreground [&>select]:border [&>select]:border-input-line [&>select]:rounded-none [&>select]:rounded-s-lg [&>select]:border-e-0 [&>select]:focus:outline-none [&>select]:focus:ring-2 [&>select]:focus:ring-control [&>select]:focus:z-10 @if ($hasError) [&>select]:!border-destructive @endif"
                >
                    {{ $leadingSelect }}
                </div>
            @elseif ($hasPrefix)
                <span
                    class="inline-flex items-center px-3 text-sm rounded-none rounded-s-lg border border-e-0 border-input-line bg-muted text-field-subtle @if ($hasError) !border-destructive @endif"
                >
                    {{ $prefix }}
                </span>
            @elseif ($hasLeading)
                <span
                    class="inline-flex items-stretch overflow-hidden rounded-none rounded-s-lg border border-e-0 border-input-line bg-muted text-field-subtle {{ $addonButton }} @if ($hasError) !border-destructive @endif"
                >
                    {{ $leading }}
                </span>
            @endif

            <div class="relative flex-1">
                @if (filled($icon))
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <x-icon :name="$icon" class="size-4 text-field-subtle" />
                    </div>
                @endif

                <input
                    type="{{ $type }}"
                    @if (filled($name)) name="{{ $name }}" @endif
                    @if ($resolvedId) id="{{ $resolvedId }}" @endif
                    @if (filled($value)) value="{{ $value }}" @endif
                    @if (filled($placeholder)) placeholder="{{ $placeholder }}" @endif
                    @if ($readonly) readonly @endif
                    @if ($disabled) disabled @endif
                    @if ($hasError) aria-invalid="true" @endif
                    @if (! empty($describedByIds)) aria-describedby="{{ implode(' ', $describedByIds) }}" @endif
                    {{ $attributes->except('aria-describedby')->class($baseInput) }}
                />

                @if (filled($suffixIcon))
                    <div class="absolute inset-y-0 end-0 flex items-center pe-3 pointer-events-none">
                        <x-icon :name="$suffixIcon" class="size-4 text-field-subtle" />
                    </div>
                @endif
            </div>

            @if ($hasTrailing)
                <span
                    class="inline-flex items-stretch overflow-hidden rounded-none rounded-e-lg border border-s-0 border-input-line bg-muted text-field-subtle {{ $addonButton }} @if ($hasError) !border-destructive @endif"
                >
                    {{ $trailing }}
                </span>
            @endif
        </div>
    @else
        {{-- Plain or floating-label input --}}
        <div class="relative">
            @if (filled($icon))
                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none z-10">
                    <x-icon :name="$icon" class="size-4 text-field-subtle" />
                </div>
            @endif

            <input
                type="{{ $type }}"
                @if (filled($name)) name="{{ $name }}" @endif
                @if ($resolvedId) id="{{ $resolvedId }}" @endif
                @if (filled($value)) value="{{ $value }}" @endif
                @if (filled($placeholder))
                    placeholder="{{ $placeholder }}"
                @elseif ($useFloatingLabel)
                    placeholder=" "
                @endif
                @if ($readonly) readonly @endif
                @if ($disabled) disabled @endif
                @if ($hasError) aria-invalid="true" @endif
                @if (! empty($describedByIds)) aria-describedby="{{ implode(' ', $describedByIds) }}" @endif
                {{ $attributes->except('aria-describedby')->class([
                    ...$baseInput,
                    'peer' => $useFloatingLabel,
                ]) }}
            />

            @if ($useFloatingLabel)
                <label
                    for="{{ $resolvedId }}"
                    @class([
                        'absolute top-0 start-0 px-3 h-full',
                        filled($icon) ? 'ps-10' : 'px-3',
                        'pointer-events-none',
                        'flex items-center',
                        'text-sm text-field-subtle',
                        'origin-[0_0] truncate',
                        'transition ease-in-out duration-100',
                        // Float up when input is focused or has content.
                        'peer-focus:scale-90 peer-focus:translate-x-0.5 peer-focus:-translate-y-2.5 peer-focus:text-foreground peer-focus:font-normal peer-focus:text-xs peer-focus:font-mono',
                        'peer-[:not(:placeholder-shown)]:scale-90 peer-[:not(:placeholder-shown)]:translate-x-0.5 peer-[:not(:placeholder-shown)]:-translate-y-2.5 peer-[:not(:placeholder-shown)]:text-foreground peer-[:not(:placeholder-shown)]:font-normal peer-[:not(:placeholder-shown)]:text-xs peer-[:not(:placeholder-shown)]:font-mono',
                        'peer-disabled:opacity-50 peer-disabled:pointer-events-none',
                    ])
                >
                    {{ $label }}
                </label>
            @endif

            @if (filled($suffixIcon))
                <div class="absolute inset-y-0 end-0 flex items-center pe-3 pointer-events-none z-10">
                    <x-icon :name="$suffixIcon" class="size-4 text-field-subtle" />
                </div>
            @endif
        </div>
    @endif

    {{-- Helper / error text --}}
    @if (filled($effectiveHelper))
        <p
            @if ($resolvedId) id="{{ $resolvedId }}-helper" @endif
            @class([
                'mt-2 text-xs',
                'text-destructive' => $hasError,
                'text-field-subtle' => ! $hasError,
            ])
        >
            {{ $effectiveHelper }}
        </p>
    @endif
</div>
