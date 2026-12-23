{{--
    <x-strux::badge> — A badge. Soft + outlined + plain variants (no solid).

    Soft variants additionally carry the outlined-color border so the border is
    visible universally — same hue across both styles. Plain is the quiet
    status-pill recipe: borderless, sans-serif (not mono), slightly taller
    padding, for a status or plan in a table row. Pair it with `dot` for the
    classic "● Active" pill.

    Props
        variant      'soft' | 'outline' | 'plain'                             'soft'
        tone         'neutral' | 'primary' | 'info' | 'success'               null
                     | 'warning' | 'danger' — the status colour, in the
                     design system's tone vocabulary. Wins over `color`.
                     Any other value (Filament's 'gray', say) is neutral.
        color        'gray' | 'red' | 'yellow' | 'green' | 'teal' | 'blue'    'gray'
                     | 'sky' | 'indigo' | 'purple' | 'pink' | 'brand'
                     | 'primary' — a palette colour, for badges that aren't
                     a status (a type, a plan). A tone name passed here
                     ('success', 'danger'…) is read as that tone.
        size         'sm' | 'md'                                              'md'
        dot          bool — leading status dot (colored via bg-current, so    false
                     it always matches the text color)
        icon         icon name — leading icon (e.g. 'phosphor-check')         null
        avatar       string — leading avatar image src                        null
        dismissible  bool — a trailing X button that hides the badge       false
        dismissLabel string — the X button's accessible name              'Dismiss'
        rounded      'md' (a 4px status rectangle) | 'pill'                   'md'
        as           'span' | 'a' | 'div'                                     'span'

    Notes
        Tones map onto the palette recipes: neutral → gray, primary →
        primary, info → sky, success → green, warning → yellow, danger → red.
        Use `tone` for anything that is a status; it's the same prop name
        every newer component uses.

        Gray (secondary) borders: `border-border` in light mode, `line-2` (the
        hairline colour) in dark mode, where `--border` is too faint on a card.

        Color-token gap: the project's semantic token set covers `muted` /
        `destructive` only; the other six colors fall through to raw Tailwind
        palette utilities as a documented exception (see skill: "exception
        zones"). `dark:` variants are applied for the raw-palette colors only.

        Dismissible: the X button hides the badge (`struxDismiss`,
        <x-strux::dismiss.script>, CSP-safe) and moves focus to the next
        control on the page, or the previous one at the end. A Livewire
        morph keeps it hidden. The button is a 24px target drawn around the
        12px X, with negative margins so the badge keeps its size.

        Avatar: pass an image URL via `avatar`; for richer avatar markup
        (initials, fallback) use the default slot and the leading slot will be
        skipped — pass `<x-strux::badge>...</x-strux::badge>` with your own leading element.

        Icon-only: pass `icon` with no slot text. Caller must provide
        `aria-label` if the badge conveys meaning.

    Examples
        <x-strux::badge>Default</x-strux::badge>
        <x-strux::badge tone="success">Active</x-strux::badge>
        <x-strux::badge rounded="md" :tone="$state->getColor()">{{ $state->getLabel() }}</x-strux::badge>
        <x-strux::badge color="green">Active</x-strux::badge>
        <x-strux::badge color="red" variant="outline" icon="phosphor-warning">Failed</x-strux::badge>
        <x-strux::badge color="blue" avatar="/img/people/dana.jpg">Dana Ruiz</x-strux::badge>
        <x-strux::badge color="yellow" dismissible>Pending Review</x-strux::badge>
        <x-strux::badge color="indigo" size="sm" icon="phosphor-sparkle">New</x-strux::badge>
        <x-strux::badge variant="plain" color="teal" dot>Active</x-strux::badge>
        <x-strux::badge variant="plain" color="primary" dot>In Use</x-strux::badge>
--}}
@props([
    'variant' => 'soft',
    'tone' => null,
    'color' => 'gray',
    'size' => 'md',
    'dot' => false,
    'icon' => null,
    'avatar' => null,
    'dismissible' => false,
    'dismissLabel' => 'Dismiss',
    'rounded' => 'md',
    'as' => 'span',
])

@php
    // A tone picks the palette recipe for its status colour. Tone names
    // given as `color` are read as tones too (older docs and callers wrote
    // color="success", which used to fall through to gray).
    $toneColors = ['neutral' => 'gray', 'primary' => 'primary', 'info' => 'sky', 'success' => 'green', 'warning' => 'yellow', 'danger' => 'red'];
    if ($tone === null && is_string($color) && array_key_exists($color, $toneColors)) {
        $tone = $color;
    }
    if ($tone !== null) {
        $color = is_string($tone) ? ($toneColors[$tone] ?? 'gray') : 'gray';
    }

    $allowedColors = ['gray', 'red', 'yellow', 'green', 'teal', 'blue', 'sky', 'indigo', 'purple', 'pink', 'brand', 'primary'];
    $color = in_array($color, $allowedColors, true) ? $color : 'gray';
    $variant = in_array($variant, ['outline', 'plain'], true) ? $variant : 'soft';
    $tag = in_array($as, ['span', 'a', 'div'], true) ? $as : 'span';

    // Text steps give 4.5:1 on the card in both modes: light-mode outline
    // text sits one or two steps deeper than its -500 border.
    // Color recipes per (color × variant). Soft includes a same-hue border so
    // the outline is visible across both styles. Plain is the borderless
    // status-pill tint (the source's table-status recipe).
    $colorClasses = match ("{$color}.{$variant}") {
        // gray — mapped to semantic muted/border tokens (theme-adaptive).
        // (plain uses the surface tokens, matching the source's neutral pill.)
        // Dark mode borders use line-2 (the hairline colour): --border there is
        // a 16% tint and all but disappears on a card.
        'gray.soft' => 'bg-muted text-foreground border border-border dark:border-line-2',
        'gray.outline' => 'bg-transparent text-foreground border border-border dark:border-line-2',
        'gray.plain' => 'bg-surface text-surface-foreground',

        // red — mapped to destructive semantic tokens.
        'red.soft' => 'bg-destructive/10 text-destructive border border-destructive',
        'red.outline' => 'bg-transparent text-destructive border border-destructive',
        'red.plain' => 'bg-destructive/10 text-destructive',

        // yellow — raw palette (no semantic equivalent yet).
        'yellow.soft' => 'bg-yellow-100 text-yellow-800 border border-yellow-500 dark:bg-yellow-500/10 dark:text-yellow-500',
        'yellow.outline' => 'bg-transparent text-yellow-700 border border-yellow-500 dark:text-yellow-500',
        'yellow.plain' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-500/10 dark:text-yellow-500',

        // green — raw palette.
        'green.soft' => 'bg-green-100 text-green-800 border border-green-500 dark:bg-green-500/10 dark:text-green-500',
        'green.outline' => 'bg-transparent text-green-700 border border-green-500 dark:text-green-500',
        'green.plain' => 'bg-green-100 text-green-800 dark:bg-green-500/10 dark:text-green-500',

        // teal — raw palette.
        'teal.soft' => 'bg-teal-100 text-teal-800 border border-teal-500 dark:bg-teal-500/10 dark:text-teal-500',
        'teal.outline' => 'bg-transparent text-teal-700 border border-teal-500 dark:text-teal-500',
        'teal.plain' => 'bg-teal-100 text-teal-800 dark:bg-teal-500/10 dark:text-teal-500',

        // blue — raw palette.
        'blue.soft' => 'bg-blue-100 text-blue-800 border border-blue-500 dark:bg-blue-500/10 dark:text-blue-500',
        'blue.outline' => 'bg-transparent text-blue-600 border border-blue-500 dark:text-blue-500',
        'blue.plain' => 'bg-blue-100 text-blue-800 dark:bg-blue-500/10 dark:text-blue-500',

        // sky — raw palette; the info tone. Outline text is -700, not -600,
        // because sky-600 is under 4.5:1 on white.
        'sky.soft' => 'bg-sky-100 text-sky-800 border border-sky-500 dark:bg-sky-500/10 dark:text-sky-400',
        'sky.outline' => 'bg-transparent text-sky-700 border border-sky-500 dark:text-sky-400',
        'sky.plain' => 'bg-sky-100 text-sky-800 dark:bg-sky-500/10 dark:text-sky-400',

        // indigo — raw palette.
        'indigo.soft' => 'bg-indigo-100 text-indigo-800 border border-indigo-500 dark:bg-indigo-500/10 dark:text-indigo-400',
        'indigo.outline' => 'bg-transparent text-indigo-600 border border-indigo-500 dark:text-indigo-400',
        'indigo.plain' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-500/10 dark:text-indigo-400',

        // purple — raw palette.
        'purple.soft' => 'bg-purple-100 text-purple-800 border border-purple-500 dark:bg-purple-500/10 dark:text-purple-400',
        'purple.outline' => 'bg-transparent text-purple-600 border border-purple-500 dark:text-purple-400',
        'purple.plain' => 'bg-purple-100 text-purple-800 dark:bg-purple-500/10 dark:text-purple-400',

        // pink — raw palette.
        'pink.soft' => 'bg-pink-100 text-pink-800 border border-pink-500 dark:bg-pink-500/10 dark:text-pink-500',
        'pink.outline' => 'bg-transparent text-pink-700 border border-pink-500 dark:text-pink-500',
        'pink.plain' => 'bg-pink-100 text-pink-800 dark:bg-pink-500/10 dark:text-pink-500',

        // brand — the theme's logo colour (mode-independent --color-brand).
        'brand.soft' => 'bg-brand/10 text-brand-strong dark:text-brand-bright border border-brand',
        'brand.outline' => 'bg-transparent text-brand-strong dark:text-brand-bright border border-brand',
        'brand.plain' => 'bg-brand/10 text-brand-strong dark:text-brand-bright',

        // primary — theme primary scale (matches the plan-status chip).
        'primary.soft' => 'bg-primary-100 text-primary-800 border border-primary-500 dark:bg-primary-500/10 dark:text-primary-500',
        'primary.outline' => 'bg-transparent text-primary-600 border border-primary-500 dark:text-primary-500',
        'primary.plain' => 'bg-primary-100 text-primary-800 dark:bg-primary-500/10 dark:text-primary-500',

        default => 'bg-muted text-foreground border border-border dark:border-line-2',
    };

    // Plain (status-pill) sizing is slightly taller and sans-serif; the
    // bordered variants keep the mono badge recipe.
    $sizeClasses = match ("{$size}.{$variant}") {
        'sm.plain' => 'py-1 px-2 text-[0.625rem] gap-x-1',
        'md.plain' => 'py-1.5 px-2 text-xs gap-x-1.5',
        'sm.soft', 'sm.outline' => 'py-0.25 px-2 text-[0.625rem] gap-x-1 lowercase',
        default => 'py-1 px-2.5 text-xs gap-x-1.5',
    };

    $iconSize = $size === 'sm' ? 'size-3' : 'size-3.5';
    $avatarSize = $size === 'sm' ? 'size-3.5' : 'size-4';
    // Status labels are 4px rectangles (design spec, section 5.5); a pill only on request.
    $radiusClass = $rounded === 'pill' ? 'rounded-full' : 'rounded-sm';

    $rootClasses = [
        'inline-flex items-center font-medium',
        $variant === 'plain' ? '' : 'font-mono',
        $sizeClasses,
        $radiusClass,
        $colorClasses,
    ];
@endphp

<{{ $tag }}
    @if ($dismissible) x-data="struxDismiss" data-strux-dismiss x-bind:hidden="dismissHidden" @endif
    {{ $attributes->class($rootClasses) }}
>
    @if ($dot)
        <span class="size-1.5 shrink-0 inline-block rounded-full bg-current" aria-hidden="true"></span>
    @elseif (filled($avatar))
        <img
            src="{{ $avatar }}"
            alt=""
            class="{{ $avatarSize }} shrink-0 rounded-full object-cover -ms-1"
        />
    @elseif (filled($icon))
        <x-icon :name="$icon" class="{{ $iconSize }} shrink-0" />
    @endif

    <span>{{ $slot }}</span>

    @if ($dismissible)
        <button
            type="button"
            class="-my-1 -ms-1 -me-2 inline-flex size-6 shrink-0 items-center justify-center rounded-full opacity-70 hover:opacity-100 focus-visible:opacity-100 focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-control"
            aria-label="{{ $dismissLabel }}"
            x-on:click="dismissHide"
        >
            <x-icon name="phosphor-x" class="size-3" aria-hidden="true" />
        </button>
    @endif
</{{ $tag }}>
@if ($dismissible)
    @once
        <x-strux::dismiss.script />
    @endonce
@endif
