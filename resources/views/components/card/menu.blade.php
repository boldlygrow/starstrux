{{--
    <x-strux::card.menu> — Every card's "…" menu, at the top right: what the
    card leads to and what you can do with it, so everything on a card can be
    reached. In a <x-strux::card.header> it takes the action's place, on the
    title's line (an icon header's too). The card's most-used action may stay
    an icon button beside it, joined to the "…" in a button group.

    Props
        title     string — the card's title. Names the menu "{title} Actions"   required
                  (its tooltip, and what a screen reader says) and, as a slug,
                  the card's link target
        label     string|null — the menu's name instead of "{title} Actions"     null
        anchor    string|null — the id "Copy Link to This Card" links to         slug of title
                  (`#anchor`). Pass one when two cards on a page share a title
        copyLink  bool — end the menu with "Copy Link to This Card"              true
        status       'success' | 'warning' | 'danger' | 'info' | 'neutral' —     null
                     the card's state, a small badge at the title row's right,
                     just before the actions and the "…". Needs `statusLabel`
        statusLabel  string — the state's word ("Degraded")                    null
        statusHref   string — where the state leads (Not Verified → the verify   null
                     step): the state is then a soft button in its colours
                     (`{status}-soft`), on its own before the "…", 32px

    Slots
        default   <x-strux::dropdown.item>s, in this order, with a
                  <x-strux::dropdown.divider> between groups: where the card
                  leads first ("View All Stations"), then what you can do
                  ("Export Members"); "Copy Link to This Card" follows; a
                  destructive item comes last. A card with nothing else has
                  the link alone
        actions   the card's most-used action as an icon-only
                  <x-strux::button size="sm" variant="secondary"> with a
                  `tooltip` and a matching `aria-label`; joined to the "…"
        badges        more small badges (<x-strux::badge size="sm" rounded="md">),
                      before the state
        statusButton  the state as a button of your own, for a wire:click or a
                      dropdown trigger: <x-strux::button size="sm"
                      variant="warning-soft" text="Paused" wire:click="resume" />

    Notes
        The card's own navigation lives here: no "View All" footer link, and
        the title stays plain text. A stat tile with no header puts the menu
        at the top right of its body (`flex items-start justify-between`),
        above the link that covers the tile (`relative z-10`), so the tile
        still opens its list and the menu opens on its own.

        The root carries the card's id, so `#anchor` scrolls to the card's
        top; `scroll-mt-20` keeps it clear of a sticky header. Copy Link
        copies the page's address with that anchor and confirms it in a
        toast (`strux-toast`), since the menu closes on the click.

        Several badges (a rollout's "canary") go in the `badges` slot, in
        order, before the state, which sits next to the "…". A state with
        somewhere to go is a soft button (`statusHref`, or `statusButton`):
        Not Verified opens the verify step, Paused opens Resume, Security
        Fix opens the release. On a card too narrow for
        them and the actions on one line, the badges wrap among themselves,
        right-aligned beside the "…", which stays on the title's line. A
        fact that isn't a state goes in the card's description instead.

    Examples
        // A card's state before its actions; with somewhere to go, a soft button
        <x-strux::card.menu title="Health" status="warning" status-label="Needs Attention" status-href="#checks">
            <x-strux::dropdown.item as="button" icon="phosphor-arrows-clockwise">Check Again</x-strux::dropdown.item>
        </x-strux::card.menu>

        <x-strux::card.header divider icon="phosphor-cloud">
            <x-strux::card.title>Busiest Stations</x-strux::card.title>
            <x-strux::card.description>Workspaces per station against its soft capacity.</x-strux::card.description>
            <x-strux::card.menu title="Busiest Stations">
                <x-strux::dropdown.item :href="route('fleet.stations.index')" icon="phosphor-cloud">View All Stations</x-strux::dropdown.item>
            </x-strux::card.menu>
        </x-strux::card.header>

        <x-strux::card.menu title="Members">
            <x-slot:actions>
                <x-strux::button size="sm" variant="secondary" icon="phosphor-user-plus" tooltip="Invite People" aria-label="Invite People" />
            </x-slot:actions>
            <x-strux::dropdown.item href="/members" icon="phosphor-users">View All Members</x-strux::dropdown.item>
            <x-strux::dropdown.divider />
            <x-strux::dropdown.item as="button" icon="phosphor-download-simple" wire:click="export">Export Members</x-strux::dropdown.item>
        </x-strux::card.menu>
--}}
@props([
    'title',
    'label' => null,
    'anchor' => null,
    'copyLink' => true,
    'status' => null,
    'statusLabel' => null,
    'statusHref' => null,
])

@php
    $plainTitle = trim(strip_tags((string) $title));
    $name = filled($label) ? $label : $plainTitle . ' Actions';
    $anchor = filled($anchor) ? $anchor : \Illuminate\Support\Str::slug($plainTitle);
    $hasItems = $slot->isNotEmpty();
    $hasActions = isset($actions) && $actions->isNotEmpty();
    // The card's state and other badges: small, at the title row's right, just before the actions
    $hasStatus = filled($statusLabel) && in_array($status, ['success', 'warning', 'danger', 'info', 'neutral'], true);
    // A state with somewhere to go is a soft button in its colours (`statusHref`, or the `statusButton` slot for a
    // wire:click or a dropdown); with nowhere to go it stays the small badge
    $hasStatusButton = isset($statusButton) && $statusButton->isNotEmpty();
    $hasBadges = $hasStatus || $hasStatusButton || (isset($badges) && $badges->isNotEmpty());
@endphp

{{-- The same menu twice: alone, or joined to the card's icon action in a group named by the card. (Blade can't open
     a component tag under one @if and close it under another.) --}}
<div
    data-slot="card-action"
    data-card-menu
    data-button-size="sm"
    id="{{ $anchor }}"
    {{ $attributes->class(['col-start-2 row-span-2 row-start-1 self-start justify-self-end scroll-mt-20', 'ms-auto flex items-start gap-2' => $hasBadges]) }}
>
    @if ($hasBadges)
        {{-- Small badges, then the state, on the title's line, centred on the 32px "…"; the state is a soft button
             standing on its own (not joined to the "…") when it has somewhere to go. On a narrow card (the header under 24rem) they
             wrap within 12rem beside it, right-aligned, so the title keeps some width --}}
        <div data-slot="card-badges" class="flex min-h-8 min-w-0 flex-wrap content-center items-center justify-end gap-1 @max-sm/card-header:max-w-48">
            @isset($badges)
                {{ $badges }}
            @endisset
            @if ($hasStatusButton)
                {{ $statusButton }}
            @elseif ($hasStatus && filled($statusHref))
                <x-strux::button as="a" :href="$statusHref" size="sm" :variant="$status . '-soft'" :text="$statusLabel" class="shrink-0" />
            @elseif ($hasStatus)
                <x-strux::badge size="sm" rounded="md" :tone="$status" class="shrink-0">{{ $statusLabel }}</x-strux::badge>
            @endif
        </div>
    @endif
    @if ($hasActions)
        <x-strux::button-group :aria-label="$plainTitle">
            {{ $actions }}
            <x-strux::dropdown icon="phosphor-dots-three-vertical" align="end" :label="$name" :id="'menu-' . $anchor">
                {{ $slot }}
                @if ($copyLink)
                    @if ($hasItems)<x-strux::dropdown.divider />@endif
                    <x-strux::dropdown.item as="button" icon="phosphor-link" x-data="copyLink" data-url="#{{ $anchor }}" data-copied="Link copied" x-on:click="copy()">Copy Link to This Card</x-strux::dropdown.item>
                @endif
            </x-strux::dropdown>
        </x-strux::button-group>
    @else
        <x-strux::dropdown icon="phosphor-dots-three-vertical" align="end" :label="$name" :id="'menu-' . $anchor">
            {{ $slot }}
            @if ($copyLink)
                @if ($hasItems)<x-strux::dropdown.divider />@endif
                <x-strux::dropdown.item as="button" icon="phosphor-link" x-data="copyLink" data-url="#{{ $anchor }}" data-copied="Link copied" x-on:click="copy()">Copy Link to This Card</x-strux::dropdown.item>
            @endif
        </x-strux::dropdown>
    @endif
    @if ($copyLink)
        @once
            <x-strux::drawer-tools.script />
        @endonce
    @endif
</div>
