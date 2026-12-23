{{--
    <x-strux::connection-card> — A person in a directory or search result, as
    a card: a large round avatar, their name, organisation and presence, and
    at the foot their connection count and a Connect button.

    For a list, use <x-strux::connection-card.row>; put either in a
    <x-strux::connection-card.group>.

    Props
        name              string — the person's name                           ''
        href              string — makes the name a link                       null
        avatar            string — photo URL                                   null
        initials          string — letters shown when there's no photo         ''
        avatarAlt         string — the photo's alt text (defaults to `name`)   null
        title             string — the line under the name: organisation       null
                          or role
        titleIcon         string — Phosphor icon before `title`                'phosphor-buildings'
        status            'online' | 'busy' | 'away' | 'offline' | null        null
        statusLabel       string — the presence label                          ucfirst(status)
                          ("Unavailable" for busy, say)
        mutual            string — the connection count line                   null
                          ("57 connections")
        connected         bool — the default button shows Connected            false
        connectLabel      string — the button's label while not connected      'Connect'
        connectedLabel    string — the button's label while connected          'Connected'

    Slots
        menu              <x-strux::dropdown.item> rows; when set, an
                          "Actions for {name}" menu button sits in the
                          card's top corner
        action            replaces the default button (a Livewire toggle)

    Subcomponents
        <x-strux::connection-card.row>     The same person as a list row, same props.
        <x-strux::connection-card.group>   A grid of cards or a stack of rows.

    Notes
        Presence is a status label in words (online success, busy danger,
        away warning, offline neutral), shown at every width; an unknown
        status shows nothing.

        The default button is static: it shows the state you pass. To make
        it toggle, pass your own button with wire:click in `action` so the
        state goes through the server.

        The menu is a <x-strux::dropdown> (its script keeps aria-expanded);
        its id is derived from `name` and `href`.

        Without a photo the initials are decorative: the name below them is
        what screen readers read.

    Examples
        <x-strux::connection-card
            name="Anna Richter"
            initials="AR"
            title="Redshirt Systems"
            status="online"
            mutual="57 connections"
            connected
        >
            <x-slot:menu>
                <x-strux::dropdown.item as="button" icon="phosphor-share-network">Share Profile</x-strux::dropdown.item>
                <x-strux::dropdown.item as="button" icon="phosphor-eye-slash">Hide Suggestion</x-strux::dropdown.item>
            </x-slot:menu>
        </x-strux::connection-card>

        // Custom presence label and a live button
        <x-strux::connection-card
            name="Rachel Doe"
            initials="RD"
            title="Contoso"
            status="busy"
            statusLabel="Unavailable"
            mutual="24 connections"
        >
            <x-slot:action>
                <x-strux::button
                    :text="$isConnected ? 'Connected' : 'Connect'"
                    :prefixIcon="$isConnected ? 'phosphor-check' : null"
                    variant="secondary-outline"
                    size="sm"
                    wire:click="toggleConnection(17)"
                    wire:target="toggleConnection"
                />
            </x-slot:action>
        </x-strux::connection-card>
--}}
@props([
    'name' => '',
    'href' => null,
    'avatar' => null,
    'initials' => '',
    'avatarAlt' => null,
    'title' => null,
    'titleIcon' => 'phosphor-buildings',
    'status' => null,
    'statusLabel' => null,
    'mutual' => null,
    'connected' => false,
    'connectLabel' => 'Connect',
    'connectedLabel' => 'Connected',
])

@php
    $presenceTone = match ($status) {
        'online' => 'success',
        'busy' => 'danger',
        'away' => 'warning',
        'offline' => 'neutral',
        default => null,
    };
    $presenceLabel = $statusLabel ?? (is_string($status) ? ucfirst($status) : null);

    $hasPhoto = filled($avatar);
    $menuId = 'connection-card-' . substr(md5($name . '|' . $href), 0, 10) . '-menu';
    $menuLabel = filled($name) ? "Actions for {$name}" : 'Actions';
@endphp

<x-strux::card size="sm" data-connection-card {{ $attributes->class(['relative']) }}>
    @isset($menu)
        <div class="absolute end-2 top-2">
            <x-strux::dropdown :id="$menuId" align="end">
                <x-slot:trigger>
                    <x-strux::button
                        :id="$menuId"
                        variant="ghost"
                        size="sm"
                        icon="phosphor-dots-three-vertical"
                        data-dropdown-trigger
                        aria-haspopup="menu"
                        aria-expanded="false"
                        :aria-controls="$menuId . '-menu'"
                        :aria-label="$menuLabel"
                    />
                </x-slot:trigger>
                {{ $menu }}
            </x-strux::dropdown>
        </div>
    @endisset

    <x-strux::card.body class="flex flex-col items-center gap-3 pt-2 text-center">
        <x-strux::avatar
            shape="circle"
            size="xl"
            :src="$avatar"
            :initials="$initials"
            :alt="$hasPhoto ? ($avatarAlt ?? $name) : ''"
            :aria-hidden="$hasPhoto ? null : 'true'"
        />

        <div class="flex min-w-0 max-w-full flex-col items-center gap-1">
            <x-strux::card.title as="h3" class="max-w-full truncate">
                @if (filled($href))
                    <a
                        href="{{ $href }}"
                        class="rounded-sm underline-offset-3 hover:text-primary-hover hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control"
                    >{{ $name }}</a>
                @else
                    {{ $name }}
                @endif
            </x-strux::card.title>

            @if (filled($title))
                <p class="flex max-w-full items-center gap-1.5 text-sm font-normal text-subtle">
                    <x-icon :name="$titleIcon" class="size-4 shrink-0 text-icon-subtle" aria-hidden="true" />
                    <span class="truncate">{{ $title }}</span>
                </p>
            @endif

            @if ($presenceTone)
                <x-strux::badge variant="plain" :tone="$presenceTone" dot class="mt-1">{{ $presenceLabel }}</x-strux::badge>
            @endif
        </div>
    </x-strux::card.body>

    <x-strux::card.footer divider class="mt-auto flex-wrap justify-between gap-x-3 gap-y-2">
        @if (filled($mutual))
            <p class="text-sm font-normal text-subtle">{{ $mutual }}</p>
        @endif

        <div class="ms-auto">
            @isset($action)
                {{ $action }}
            @else
                <x-strux::button
                    variant="secondary-outline"
                    size="sm"
                    :text="$connected ? $connectedLabel : $connectLabel"
                    :prefixIcon="$connected ? 'phosphor-check' : null"
                />
            @endisset
        </div>
    </x-strux::card.footer>
</x-strux::card>
