{{--
    <x-strux::button> — Starstrux design-system button. Renders as <button> or <a> via `as`.

    Visual variants come from /design-system/preview/components-buttons.html.
    Styles live in resources/css/components/buttons.css and are applied via
    `.btn .btn-{variant}` classes — gradient + glow recipes can't be expressed
    in Tailwind utilities.

    Props
        variant            'primary' | 'secondary' | 'tertiary' | 'ghost'                    'primary'
                           | 'success' | 'warning' | 'danger'
                           | 'primary-outline' | 'secondary-outline' | 'tertiary-outline'
                           | 'success-outline' | 'warning-outline' | 'danger-outline'
                           | 'success-soft' | 'warning-soft' | 'danger-soft' | 'info-soft'
                           | 'neutral-soft' — a status in its badge's colours, for
                           a state with somewhere to go (not a filled button)
        size               'sm' | 'md' | 'lg'                                                'md'
        text               string — label (falls back to slot when null)                     null
        icon               icon name → renders icon-only (caller adds aria-label)            null
        prefixIcon         icon name — leading                                               null
        suffixIcon         icon name — trailing                                              null
        tone               'primary' | 'info' | 'success' | 'warning' | 'danger' — colours   null
                           the icons only (the label keeps the variant's colour), for
                           a status shown on a button: a warning icon on a secondary
                           button. The icon's shape and the button's name (its text,
                           or `aria-label` and `tooltip` when icon-only) carry the
                           meaning; the colour adds to it
        block              bool — full width                                                 false
        pill               bool — rounded-full                                               false
        mono               bool — monospace font + tighter tracking + wider icon gap         false
        loading            bool — explicitly show spinner + disable                          false
        autoSpin           bool — Alpine wrap: spin on first click (plain forms)             false
        wireLoading        bool — opt in to the Livewire wire:loading swap. When false      false
                           (the default), the button ignores Livewire roundtrips that
                           it didn't initiate, so unrelated `wire:model.live.debounce`
                           updates elsewhere on the page don't flicker every button
                           into spinner mode. Passing `wire:target=` on the call site
                           also opts in (the scoping signal is taken as intent).
        disabled           bool — disables the button (and gates `disabledTooltip`)          false
        tooltip            string — always-shown tooltip text                                null
        disabledTooltip    string — tooltip shown only when button is disabled               null
                           (overrides `tooltip` while disabled; falls back to
                           `tooltip` when disabled with no disabledTooltip)
        as                 'button' | 'a'                                                    'button'
        href               string — required when as='a'                                     null
        external           bool — opens link in a new tab + rel="noopener noreferrer"        false
                           (only meaningful when as='a')
        type               'button' | 'submit' | 'reset' — passed to <button>                'button'

    Notes
        Variant guidance (per design-system/preview/components-buttons.html):
          • primary + secondary  — everyday duo (accent CTA + quiet companion)
          • tertiary             — sky accent CTA for a second kind of action
                                   (connect, sync, integrations); standalone or
                                   apart from primary, not side by side
          • success              — saves, approvals, confirmations
          • *-outline            — lower-weight primary / secondary / tertiary:
                                   transparent fill, coloured edge and label
          • success- / warning- / danger-outline — record actions that
                                   shouldn't shout: a header's Duplicate,
                                   Deprecate and Deactivate beside one filled CTA
          • brand / hero         — retired. Still accepted so old calls keep
                                   working: brand renders as primary, hero
                                   as tertiary. Use those directly.
          • ghost                — lowest weight, "skip" / "learn more"
          • warning / danger     — semantic state CTAs

        Livewire: inside <form wire:submit="action">, the submit button is
        auto-disabled by Livewire. To also swap text→spinner during that
        action, opt in by passing either `wire:target="action"` (scoped to
        one action) or `:wire-loading="true"` (matches any Livewire
        roundtrip). Without one of those, the button stays inert during
        unrelated roundtrips — important on pages with many live inputs
        firing background updates.

        Plain HTML forms: use autoSpin to prevent double-submit via Alpine.

        Icon-only mode (icon prop set): caller must provide aria-label.

        Tooltip: when either tooltip prop yields a non-empty value, the button
        is wrapped in <x-strux::tooltip>, which opens on hover and keyboard
        focus and describes the button (`aria-describedby`), or, for an
        icon-only button whose `aria-label` is the same words, is its name.
        "Disabled" detection covers `disabled=true`, `loading=true`, or
        `aria-disabled="true"`.

        A disabled button with a tooltip (`disabledTooltip`, or `tooltip`)
        renders `aria-disabled="true"` instead of `disabled`, so it stays in
        the tab order and the keyboard reaches its reason: it looks the same
        (buttons.css), ignores the pointer, and the tooltip stops its clicks,
        Enter and Space included, so neither `wire:click` nor its form fires.
        Without a tooltip it's natively `disabled`, as before.

    Examples
        <x-strux::button text="Connect Okta" />
        <x-strux::button text="Cancel" variant="secondary" />
        <x-strux::button text="Connect Okta" variant="tertiary" />
        <x-strux::button text="Preview" variant="primary-outline" />
        <x-strux::button text="Get Started" size="lg" />
        <x-strux::button text="Skip" variant="ghost" />
        <x-strux::button text="Approve Access" variant="success" />
        <x-strux::button text="Disconnect Okta" variant="danger" />
        <x-strux::button text="Deactivate" variant="danger-outline" prefixIcon="phosphor-trash" />
        <x-strux::button as="a" href="/domains/verify" size="sm" variant="warning-soft" text="Not Verified" />

        <x-strux::button text="Save Changes" variant="success" prefixIcon="phosphor-check" />
        <x-strux::button icon="phosphor-x" variant="ghost" aria-label="Close" />
        <x-strux::button size="sm" variant="secondary" icon="phosphor-warning" tone="warning" tooltip="Needs Attention" aria-label="Needs Attention" />
        <x-strux::button text="Start a Free Trial" size="lg" as="a" href="/signup" />
        <x-strux::button text="Read the Docs" as="a" href="https://docs.redshirt.example" external />
        <x-strux::button text="Submit" autoSpin />

        // Tooltip when disabled
        <x-strux::button text="Save" :disabled="$form->invalid()" disabledTooltip="Fill in all required fields" />

        // Tooltip always shown
        <x-strux::button text="Export" tooltip="Download a CSV of the current view" />

        // Scoped opt-in: only spins for the `save` action
        <form wire:submit="save">
            <x-strux::button text="Save" wire:target="save" />
        </form>

        // Global opt-in: spins for any Livewire roundtrip
        <x-strux::button text="Refresh" wire:click="refresh" :wire-loading="true" />
--}}
@props([
    'variant' => 'primary',
    'size' => 'md',
    'text' => null,
    'icon' => null,
    'prefixIcon' => null,
    'suffixIcon' => null,
    'tone' => null,
    'block' => false,
    'pill' => false,
    'mono' => false,
    'loading' => false,
    'autoSpin' => false,
    'wireLoading' => false,
    'disabled' => false,
    'tooltip' => null,
    'disabledTooltip' => null,
    'as' => 'button',
    'href' => null,
    'external' => false,
    'type' => 'button',
])

@php
    // brand and hero were retired in favour of primary and tertiary; map the
    // old names so existing calls render the current recipes.
    $variant = match ($variant) {
        'brand' => 'primary',
        'hero' => 'tertiary',
        default => $variant,
    };

    $iconOnly = filled($icon);

    $rootClasses = [
        'btn',
        "btn-{$variant}",
        'btn-sm' => $size === 'sm',
        'btn-lg' => $size === 'lg',
        'btn-block' => $block,
        'btn-pill' => $pill,
        'btn-mono' => $mono,
        'btn-icon-only' => $iconOnly,
    ];

    $iconSize = match ($size) {
        'sm' => 'size-5',
        'md' => 'size-5',
        'lg' => 'size-6',
    };

    // `tone` colours the icons only: the recipe book's text-only tones, each 4.5:1 on the button surfaces.
    $iconTone = match ($tone) {
        'primary' => 'text-primary-700 dark:text-primary-300',
        'info' => 'text-sky-700 dark:text-sky-300',
        'success' => 'text-emerald-700 dark:text-emerald-300',
        'warning' => 'text-amber-700 dark:text-amber-300',
        'danger' => 'text-red-700 dark:text-red-300',
        default => null,
    };

    $wireTarget = $attributes->get('wire:target');
    // Opt-in for the wire:loading swap. Default off so a button on a page
    // full of live inputs doesn't flicker on every unrelated roundtrip.
    // Passing `wire:target=` is taken as the scoped form of opt-in — the
    // caller's already told us which action to listen to.
    $reactToWire = $wireLoading || filled($wireTarget);
    // Spinner shape only — no display utility. Visibility is owned by `hidden`,
    // `wire:loading.inline-block`, or Alpine `x-show` depending on render path.
    $spinnerClasses = "animate-spin {$iconSize} border-2 border-current border-t-transparent rounded-full";

    // Effective tooltip: disabledTooltip wins while disabled, otherwise tooltip.
    $isDisabled = $disabled
        || $loading
        || ($attributes->get('aria-disabled') ?? '') === 'true';
    $effectiveTooltip = $isDisabled ? ($disabledTooltip ?? $tooltip) : $tooltip;
    // A disabled button that explains itself stays focusable, so the keyboard reaches the reason: aria-disabled
    // instead of disabled, with the tooltip stopping its clicks. A loading button stays natively disabled.
    $focusableDisabled = $disabled && ! $loading && $as !== 'a' && filled($effectiveTooltip);
@endphp

<x-strux::tooltip :text="$effectiveTooltip" :block="$block">
<{{ $as === 'a' ? 'a' : 'button' }}
    @if ($as === 'a') href="{{ $href }}" @else type="{{ $type }}" @endif
    @if ($as === 'a' && $external) target="_blank" rel="noopener noreferrer" @endif
    @if (($disabled || $loading) && $as !== 'a' && ! $focusableDisabled) disabled @endif
    @if ((($disabled || $loading) && $as === 'a') || $focusableDisabled) aria-disabled="true" @endif
    @if ($autoSpin)
        {{-- Busy state lives in Alpine, but the button is deliberately NOT
             bound with `:disabled`. Alpine flushes bindings in a microtask
             that runs between the click listener and the button's activation
             behaviour, and browsers re-check `disabled` at activation time —
             so a submit button disabled from its own click never submits its
             form (spinner forever, no navigation). Instead the first click is
             let through natively and flags busy; every later click is
             preventDefault'ed, which is the double-submit guard (covers mouse,
             keyboard, and implicit submission — they all dispatch a click on
             the button). `aria-disabled` picks up the muted look and
             pointer-events:none from buttons.css for both <button> and <a>.
             The pageshow reset covers a bfcache restore (Back button), which
             would otherwise revive the page with the button stuck spinning and
             inert. Expressions are single statements for the CSP build. --}}
        x-data="{ _busy: false }"
        @click="_busy ? $event.preventDefault() : (_busy = true)"
        @pageshow.window="$event.persisted && (_busy = false)"
        :aria-disabled="_busy"
    @endif
    {{ $attributes->class($rootClasses) }}
>
    @if ($loading)
        <span class="{{ $spinnerClasses }} inline-block" role="status" aria-label="loading"></span>
    @else
        <span
            class="contents"
            @if ($reactToWire) wire:loading.remove @endif
            @if ($reactToWire && $wireTarget) wire:target="{{ $wireTarget }}" @endif
            @if ($autoSpin) x-show="!_busy" @endif
        >
            @if ($iconOnly)
                <x-icon :name="$icon" @class([$iconSize, $iconTone, 'shrink-0']) />
            @else
                @if ($prefixIcon)
                    <x-icon :name="$prefixIcon" @class([$iconSize, $iconTone, 'shrink-0']) />
                @endif

                @if (filled($text))
                    {{ $text }}
                @else
                    {{ $slot }}
                @endif

                @if ($suffixIcon)
                    <x-icon :name="$suffixIcon" @class([$iconSize, $iconTone, 'shrink-0']) />
                @endif
            @endif
        </span>

        @if ($reactToWire || $autoSpin)
            {{-- Display utility differs per reveal path: the wire path starts
                 `hidden` and is flipped on by `wire:loading.inline-block`; the
                 autoSpin path needs a real `inline-block` base (Alpine `x-show`
                 can only toggle the inline display, so a `hidden` class here
                 would win the fallback and the spinner could never appear).
                 `x-cloak` hides it until Alpine boots. --}}
            <span
                class="{{ $spinnerClasses }} {{ $reactToWire ? 'hidden' : 'inline-block' }}"
                role="status"
                aria-label="loading"
                @if ($reactToWire) wire:loading.inline-block @endif
                @if ($reactToWire && $wireTarget) wire:target="{{ $wireTarget }}" @endif
                @if ($autoSpin) x-show="_busy" x-cloak @endif
            ></span>
        @endif
    @endif
</{{ $as === 'a' ? 'a' : 'button' }}>
</x-strux::tooltip>
