{{--
    <x-strux::connection-card.row> — A person in a directory or search result,
    as a list row: avatar, name with presence, and organisation at the start;
    connection count, Connect button and menu at the end.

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
        mutual            string — the connection count line                   null
        connected         bool — the default button shows Connected            false
        connectLabel      string — the button's label while not connected      'Connect'
        connectedLabel    string — the button's label while connected          'Connected'

    Slots
        menu              <x-strux::dropdown.item> rows; when set, an
                          "Actions for {name}" menu button ends the row
        action            replaces the default button

    Notes
        The props match <x-strux::connection-card>, so a grid/list switch
        changes the tag and nothing else.

        On narrow screens the count, button and menu wrap onto a second
        line, kept to the end. Presence reads as words at every width.

    Examples
        <x-strux::connection-card.group variant="list">
            <x-strux::connection-card.row
                name="Anna Richter"
                initials="AR"
                title="Northwind Labs"
                status="online"
                mutual="57 connections"
                connected
            >
                <x-slot:menu>
                    <x-strux::dropdown.item as="button" icon="phosphor-share-network">Share Profile</x-strux::dropdown.item>
                    <x-strux::dropdown.item as="button" icon="phosphor-eye-slash">Hide Suggestion</x-strux::dropdown.item>
                </x-slot:menu>
            </x-strux::connection-card.row>

            <x-strux::connection-card.row
                name="Rachel Doe"
                initials="RD"
                title="Contoso"
                status="busy"
                statusLabel="Unavailable"
                mutual="24 connections"
            />
        </x-strux::connection-card.group>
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
    $menuId = 'connection-row-' . substr(md5($name . '|' . $href), 0, 10) . '-menu';
    $menuLabel = filled($name) ? "Actions for {$name}" : 'Actions';
@endphp

<x-strux::card size="sm" data-connection-row {{ $attributes }}>
    <x-strux::card.body class="flex flex-wrap items-center gap-x-4 gap-y-3">
        <div class="flex min-w-0 grow items-center gap-3">
            <x-strux::avatar
                shape="circle"
                size="lg"
                :src="$avatar"
                :initials="$initials"
                :alt="$hasPhoto ? ($avatarAlt ?? $name) : ''"
                :aria-hidden="$hasPhoto ? null : 'true'"
            />

            <div class="flex min-w-0 flex-col gap-0.5">
                <div class="flex min-w-0 flex-wrap items-center gap-x-2 gap-y-1">
                    <p class="truncate text-sm font-semibold text-default">
                        @if (filled($href))
                            <a
                                href="{{ $href }}"
                                class="rounded-sm underline-offset-3 hover:text-primary-hover hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control"
                            >{{ $name }}</a>
                        @else
                            {{ $name }}
                        @endif
                    </p>

                    @if ($presenceTone)
                        <x-strux::badge variant="plain" :tone="$presenceTone" dot>{{ $presenceLabel }}</x-strux::badge>
                    @endif
                </div>

                @if (filled($title))
                    <p class="flex min-w-0 items-center gap-1.5 text-sm font-normal text-subtle">
                        <x-icon :name="$titleIcon" class="size-4 shrink-0 text-icon-subtle" aria-hidden="true" />
                        <span class="truncate">{{ $title }}</span>
                    </p>
                @endif
            </div>
        </div>

        <div class="ms-auto flex shrink-0 items-center gap-3">
            @if (filled($mutual))
                <p class="text-sm font-normal whitespace-nowrap text-subtle">{{ $mutual }}</p>
            @endif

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

            @isset($menu)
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
            @endisset
        </div>
    </x-strux::card.body>
</x-strux::card>
