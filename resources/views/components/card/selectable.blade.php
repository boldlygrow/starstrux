{{--
    <x-strux::card.selectable> — Clickable card primitive.

    Renders a <button type="button"> styled identically to <x-strux::card> with a
    hover ring and focus-visible outline. Use for "pick one of these cards"
    patterns (subscription tier selection, provider tiles, plan pickers).
    `$attributes` merges onto the button so callers add wire:click, ARIA,
    data-* attributes freely.

    Subcomponents (composable inside)
        <x-strux::card.header>    Top section, optional divider.
        <x-strux::card.title>     Heading text.
        <x-strux::card.subtitle>  Eyebrow / uppercase label.
        <x-strux::card.body>      Main content area.
        <x-strux::card.footer>    Bottom section.

    Props
        selected    bool — apply a persistent ring (ring-2 ring-control)    false
        size        'default' | 'sm' — same spacing scale as <x-strux::card>   'default'

    Notes
        Always renders an actual <button>, not a styled <div>, so keyboard
        activation (Enter / Space) and focus management Just Work. Pair with
        `aria-pressed="true"` (or a similar attribute) when the card represents
        a toggleable state.

        For non-button activation (e.g. an <a href> link), reach for a plain
        <x-strux::card> wrapped in an <a>, or extend this component with an `as` prop
        if the pattern repeats.

    Examples
        // Subscription tier picker
        <x-strux::card.selectable wire:click="selectFree">
            <x-strux::card.header divider>
                <x-strux::card.title>Free</x-strux::card.title>
            </x-strux::card.header>
            <x-strux::card.body>
                Up to 10 policies. On-demand sync only.
            </x-strux::card.body>
        </x-strux::card.selectable>

        // IdP tile (icon + label)
        <x-strux::card.selectable wire:click="selectIdp('okta')" :selected="$selectedIdp === 'okta'">
            <x-strux::card.body>
                <x-icon name="phosphor-building" class="size-7" />
                <p>Okta</p>
            </x-strux::card.body>
        </x-strux::card.selectable>
--}}
@props([
    'selected' => false,
    'size' => 'default',
])

@php
    $size = $size === 'sm' ? 'sm' : 'default';
@endphp

<button
    type="button"
    data-slot="card"
    data-size="{{ $size }}"
    {{ $attributes->class([
        'group/card bg-card border-card-line shadow-2xs dark:inset-shadow-[0_1px_0_var(--card-highlight)] flex flex-col rounded-xl border text-left transition w-full',
        'gap-5 py-5' => $size === 'default',
        'gap-3.5 py-3.5' => $size === 'sm',
        'hover:ring-control hover:ring-1',
        'focus-visible:ring-control focus-visible:outline-none focus-visible:ring-2',
        'ring-control ring-2' => $selected,
    ]) }}
>
    {{ $slot }}
</button>
