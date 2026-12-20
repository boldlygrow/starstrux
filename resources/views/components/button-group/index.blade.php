{{--
    <x-strux::button-group> — horizontal group of buttons with collapsed borders.

    Wraps a row of <x-strux::button> children so adjacent borders merge and only
    the outer edges are rounded. The first child keeps its left radius,
    the last keeps its right radius, and middle children are squared off.
    Subsequent buttons overlap by 1px (negative margin-left) so the shared
    edge renders as a single border line. `relative` + `hover:z-10` lifts
    the focused / hovered button above its neighbors so focus rings and
    glow shadows are not clipped.

    Designed to wrap <x-strux::button> components — the radius overrides target
    direct children of the group, and use the `!` important modifier so
    they win over the .btn class's `border-radius: 8px` rule defined in
    resources/css/components/buttons.css.

    Props
        size     'sm' | 'md' | 'lg' | null — every button in the group at    null
                 this size. Null: the group takes its largest button's
                 size, so a small "…" dropdown joined to a default button
                 grows to match it
        variant  a button variant — one style for every button in the        null
                 group: 'secondary-outline' (outline), 'secondary' (muted
                 outline) or one solid colour ('primary', 'success'…).
                 Null: every button takes the first one's. A group never
                 mixes styles

    Notes
        Children should be <x-strux::button> elements (or any element exposing the
        same shape). Every button in a group has one style (`variant`, or
        the first button's): outline, muted outline, or one solid colour,
        never a mix. A dropdown's default trigger isn't a button, so give a
        dropdown in a group a button trigger (`nav`, `icon`, or a `trigger`
        slot holding a <x-strux::button>). A button with a
        `tooltip` and an <x-strux::dropdown> (its default trigger, or a
        `trigger` slot holding a .btn) work as children too: the wrapper is
        the child, and the button inside it takes the corners.

        Pill children (`pill` prop on <x-strux::button>) lose their pill rounding
        on inner edges by design; if you want a pill *group*, add
        `class="rounded-full"` to the group and the edge buttons follow.

        For vertical stacks, prefer a plain flex column rather than this
        component — a vertical group is a separate recipe and is
        not modeled here yet.

    Examples
        <x-strux::button-group>
            <x-strux::button text="Day" variant="secondary" />
            <x-strux::button text="Week" variant="secondary" />
            <x-strux::button text="Month" variant="secondary" />
        </x-strux::button-group>

        <x-strux::button-group>
            <x-strux::button text="Save" />
            <x-strux::button icon="phosphor-caret-down" aria-label="More save options" />
        </x-strux::button-group>

        // An action and the "…" menu of the rest, in a card header
        <x-strux::button-group aria-label="Health">
            <x-strux::button size="sm" variant="secondary" icon="phosphor-arrows-clockwise"
                tooltip="Check Again" aria-label="Check Again" />
            <x-strux::dropdown icon="phosphor-dots-three-vertical" align="end" label="Health Actions" id="health-actions">
                <x-strux::dropdown.item href="/health">View All Checks</x-strux::dropdown.item>
            </x-strux::dropdown>
        </x-strux::button-group>

        <x-strux::button-group class="shadow-sm">
            <x-strux::button text="Previous" variant="secondary" prefixIcon="phosphor-arrow-left" />
            <x-strux::button text="Next" variant="secondary" suffixIcon="phosphor-arrow-right" />
        </x-strux::button-group>
--}}

@props([
    'size' => null,
    'variant' => null,
])

@php
    // One style for every button in the group: `variant`, or else its first button's. The buttons render before the
    // group does, so the group rewrites the variant class on each `.btn` in its slot; a button's `tone` (its icon's
    // colour), size and other classes stay.
    $html = (string) $slot;
    $variantClass = '/(?<![\w-])btn-(?:primary|secondary|tertiary|ghost|success|warning|danger|info|neutral)(?:-outline|-soft)?(?![\w-])/';
    $style = filled($variant) ? 'btn-' . $variant : null;
    // The first class attribute holding the `btn` class is the first button's
    if ($style === null && preg_match('/class="((?:[^"]*\s)?btn(?:\s[^"]*)?)"/', $html, $first)) {
        $style = preg_match($variantClass, $first[1], $found) ? $found[0] : null;
    }
    if ($style !== null) {
        $html = (string) preg_replace_callback('/class="([^"]*)"/', function (array $m) use ($variantClass, $style): string {
            return preg_match('/(?:^|\s)btn(?:\s|$)/', $m[1]) ? 'class="' . preg_replace($variantClass, $style, $m[1]) . '"' : $m[0];
        }, $html);
    }
@endphp

<!-- Button Group -->
{{-- One size for every button in it: `size`, or else its largest button's (buttons.css, "One size per row") --}}
<div
    role="group"
    data-button-size="{{ in_array($size, ['sm', 'md', 'lg'], true) ? $size : 'auto' }}"
    {{ $attributes->class([
        'inline-flex',
        // Edge rounding: only outer corners stay rounded.
        '[&>*:not(:first-child):not(:last-child)]:!rounded-none',
        '[&>*:first-child:not(:only-child)]:!rounded-r-none',
        '[&>*:last-child:not(:only-child)]:!rounded-l-none',
        // A child that wraps its button (a button with a tooltip, a
        // dropdown with its trigger) passes the corners on to it.
        '[&>*:not(:first-child):not(:last-child)_.btn]:rounded-none!',
        '[&>*:first-child:not(:only-child)_.btn]:rounded-r-none!',
        '[&>*:last-child:not(:only-child)_.btn]:rounded-l-none!',
        // Collapse adjacent borders into one.
        '[&>*:not(:first-child)]:-ml-px',
        // Lift hovered/focused button above its neighbors so focus ring
        // and glow shadow are not clipped by the next button.
        '[&>*]:relative',
        '[&>*:hover]:z-10',
        '[&>*:focus-visible]:z-10',
        '[&>*:focus-within]:z-10',
    ]) }}
>
    {!! $html !!}
</div>
<!-- End Button Group -->
