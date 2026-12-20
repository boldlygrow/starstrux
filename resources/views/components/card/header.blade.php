{{--
    <x-strux::card.header> — Title area of a card.

    The title, with a <x-strux::card.action> at the right of its line, then
    the description (4px under) and anything else at the full width. The
    action moves under the title (12px below it) only when it doesn't fit
    beside 12rem of title, so a badge stays beside the title in a narrow
    card and a wide button group still fits on a phone. Prefer icon buttons
    with tooltips for the action, so it fits on the title's line. Sits 24px above the next section
    (16px in a size="sm" card), a step more than the card's own 20px gap, so
    the header reads as a header.

    With `icon`, the header is a grid: a 48px accent (primary) tile on the left (16px from the
    text), vertically centred against the title + description, and the action (if any) in a third
    column spanning both rows; below 24rem of header the action moves under the text. Title, description and action stay direct children of the
    header — no wrapper markup needed in the caller.

    Props
        divider    bool — bottom border (border-card-divider) plus matching   false
                   bottom padding, so the line runs edge to edge
        icon       string — blade-icons name for the tile, e.g.                null
                   "phosphor-users-three-duotone". Duotone reads best at
                   this size; regular strokes look thin. 40px tile in a
                   size="sm" card.

    Examples
        <x-strux::card.header>
            <x-strux::card.title>Title</x-strux::card.title>
        </x-strux::card.header>

        <x-strux::card.header icon="phosphor-users-three-duotone">
            <x-strux::card.title>Directory users</x-strux::card.title>
            <x-strux::card.description>Synced from Okta 4 minutes ago</x-strux::card.description>
            <x-strux::card.action>
                <x-strux::badge size="sm">Coming soon</x-strux::badge>
            </x-strux::card.action>
        </x-strux::card.header>

        <x-strux::card.header divider>
            <x-strux::card.title>Members</x-strux::card.title>
            <x-strux::card.description>People with access to this workspace.</x-strux::card.description>
            <x-strux::card.action>
                <x-strux::button size="sm" text="Invite" />
            </x-strux::card.action>
        </x-strux::card.header>
--}}
@props([
    'divider' => false,
    'icon' => null,
])

@php
    $hasIcon = filled($icon);
@endphp

<div
    data-slot="card-header"
    @if ($hasIcon) data-icon @endif
    {{ $attributes->class([
        // A size container, so a narrow header with an icon moves its action
        // to its own row under the title instead of pushing the card past the
        // page's edge (below 24rem of content: the tile takes 3.5rem of the
        // row). A container query can't restyle the container itself, so the
        // header keeps its columns and its children span them instead.
        // As a container the header no longer widens the card: a card sized
        // to its content takes its width from its other parts. Cards that
        // fill their column, the usual case, are unchanged.
        '@container/card-header',
        'px-6 group-data-[size=sm]/card:px-4',
        // a little extra air below the header: 24px to the next section
        // (card gap 20px + 4px), 16px in a size="sm" card (14px + 2px);
        // none when the header is the card's last child
        'not-last:mb-1 group-data-[size=sm]/card:not-last:mb-0.5',
        // without icon: [title  action] on the first line, then the description
        // and anything else at full width, in their order. The title starts at
        // 12rem and grows, so a line breaks (and the action moves under the
        // title) only when the action doesn't fit beside 12rem of title: by
        // content, not at a fixed width, so a badge stays beside the title in
        // a narrow card and a wide button group still fits on a phone.
        // A card's "…" menu (card.menu) never moves under: with one the title starts at nothing, so the two share
        // the line and the title wraps its words; the menu's badges stack beside it on a narrow card.
        // Lines are 12px apart and the description is pulled 8px up, so it
        // stays 4px under the title (or under a wrapped action) while a
        // wrapped action gets 12px from the title.
        'flex flex-wrap items-center gap-x-2 gap-y-3 [&>[data-slot=card-description]]:-mt-2 [&>[data-slot=card-title]]:grow [&>[data-slot=card-title]]:basis-48 has-[>[data-card-menu]]:[&>[data-slot=card-title]]:basis-0 [&>[data-slot=card-action]]:order-1 [&>[data-slot=card-action]]:self-center [&>:not([data-slot=card-title]):not([data-slot=card-action])]:basis-full [&>[data-slot=card-title]~:not([data-slot=card-action])]:order-2' => ! $hasIcon,
        // with icon: [tile | text | action]; text and action placed explicitly. A card's "…" menu
        // (the card.menu component, data-card-menu) sits on the title's line and never moves under the text;
        // another action moves under it below 24rem of header
        'grid auto-rows-min grid-rows-[auto_auto] gap-x-2 gap-y-1 items-center grid-cols-[auto_1fr] has-data-[slot=card-action]:grid-cols-[auto_1fr_auto] [&>[data-slot=card-title]]:col-start-2 [&>[data-slot=card-description]]:col-start-2 [&>[data-slot=card-action]]:col-start-3 [&>[data-card-menu]]:row-1 [&>[data-card-menu]]:self-center @max-sm/card-header:[&>[data-card-menu]:has([data-slot=card-badges])]:[grid-row:1/span_2] @max-sm/card-header:[&>[data-card-menu]:has([data-slot=card-badges])]:self-start' => $hasIcon,
        '@max-sm/card-header:not-has-[>[data-card-menu]]:[&>[data-slot=card-title]]:col-end-[-1] @max-sm/card-header:not-has-[>[data-card-menu]]:[&>[data-slot=card-description]]:col-end-[-1] @max-sm/card-header:[&>[data-slot=card-action]:not([data-card-menu])]:col-start-2 @max-sm/card-header:[&>[data-slot=card-action]:not([data-card-menu])]:col-end-[-1] @max-sm/card-header:[&>[data-slot=card-action]:not([data-card-menu])]:row-start-3 @max-sm/card-header:[&>[data-slot=card-action]:not([data-card-menu])]:row-span-1 @max-sm/card-header:[&>[data-slot=card-action]:not([data-card-menu])]:justify-self-start @max-sm/card-header:[&>[data-slot=card-action]:not([data-card-menu])]:mt-2' => $hasIcon,
        // Beside a card's "…" menu (and its state) the title may shrink to 8rem and break a word longer than that
        // ("access.nordhavn.example") rather than push the menu under it; below that the menu moves under, right-aligned
        'has-[>[data-card-menu]]:[&>[data-slot=card-title]]:min-w-32 has-[>[data-card-menu]]:[&>[data-slot=card-title]]:[overflow-wrap:anywhere]',
        'border-b border-card-divider pb-5 group-data-[size=sm]/card:pb-3.5' => $divider,
    ]) }}
>
    @if ($hasIcon)
        <span
            data-slot="card-icon"
            aria-hidden="true"
            class="row-span-2 row-start-1 me-2 flex size-12 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary ring-1 ring-inset ring-primary/25 group-data-[size=sm]/card:size-10 group-data-[size=sm]/card:rounded-lg"
        >
            <x-icon :name="$icon" class="size-7 group-data-[size=sm]/card:size-6" />
        </span>
    @endif
    {{ $slot }}
</div>
