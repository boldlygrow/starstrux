{{--
    <x-strux::empty-state> — Standalone empty state (no card wrap).

    Centered icon → heading → description → slot for action buttons. Distinct
    from <x-strux::card-empty-state> which assumes a card surround — use this when
    placing inside a table cell, a panel that already has its own border, or
    a container where a nested card would feel redundant.

    Props
        heading        string — primary line (required)                       required
        description    string — secondary muted line                          null
        icon           string — Phosphor icon name (e.g. 'phosphor-tray')     null
        size           'sm' | 'md'                                            'md'

    Notes
        Default slot is reserved for action buttons (e.g. an <x-strux::button> CTA).
        Heading uses `text-foreground`; description uses `text-muted-foreground`.
        Centered horizontally; vertical padding scales with `size`.

    Examples
        <x-strux::empty-state
            heading="No Users Match"
            description="No one in the directory meets every condition. Remove one, or widen it."
            icon="phosphor-users" />

        <x-strux::empty-state heading="No Rules Yet" size="sm">
            <x-strux::button text="Add Rule" prefixIcon="phosphor-plus" />
        </x-strux::empty-state>
--}}
@props([
    'heading',
    'description' => null,
    'icon' => null,
    'size' => 'md',
])

@php
    $padY = $size === 'sm' ? 'py-6' : 'py-10';
    $iconSize = $size === 'sm' ? 'size-8' : 'size-10';
    // The heading leads: a size above the description and bold, like a small
    // card title. The description stays body-size help text.
    $headingSize = $size === 'sm' ? 'text-lg' : 'text-xl';
@endphp

<div {{ $attributes->class([
    'flex flex-col items-center justify-center text-center gap-2',
    $padY,
]) }}>
    @if (filled($icon))
        <x-icon :name="$icon" class="{{ $iconSize }} text-muted-foreground" />
    @endif

    <p class="{{ $headingSize }} text-foreground font-bold leading-snug">
        {{ $heading }}
    </p>

    @if (filled($description))
        <p class="text-muted-foreground text-sm max-w-md">
            {{ $description }}
        </p>
    @endif

    @if ($slot->isNotEmpty())
        <div class="mt-2 flex items-center gap-2">
            {{ $slot }}
        </div>
    @endif
</div>
