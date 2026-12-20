{{--
    <x-strux::profile-pane.header> — Who the pane is about: a round avatar,
    the person's name, a status line under it, and a row of actions. Goes in
    a <x-strux::profile-pane>'s `header` slot, where it stays put while the
    sections scroll.

    Props
        name      string — the person's name, an <h3> under the pane's     ''
                  title
        subtitle  string|null — one line under the name (a role, a         null
                  presence: "Online")
        avatar    string|null — avatar image URL                           null
        initials  string|null — avatar letters when there is no image     null
        alt       string|null — the image's alt text; null uses `name`     null

    Slots
        media    replaces the avatar, for a different shape or a status    optional
                 dot
        default  actions under the name: small buttons, which share the    optional
                 row's width

    Notes
        The avatar is <x-strux::avatar shape="circle" size="lg">, the house
        treatment for a person. Initials are decorative next to the name, so
        they get no label unless you pass `alt`.

    Examples
        <x-strux::profile-pane.header name="Dana Ruiz" subtitle="Admin at Northwind Labs" avatar="/img/dana.jpg">
            <x-strux::button variant="secondary-outline" size="sm" prefix-icon="phosphor-user" text="View Profile" />
            <x-strux::button variant="secondary-outline" size="sm" prefix-icon="phosphor-envelope-simple" text="Send Email" />
        </x-strux::profile-pane.header>

        // Initials, no actions
        <x-strux::profile-pane.header name="Dana Ruiz" initials="DR" subtitle="Away" />

        // Your own avatar, with a presence dot
        <x-strux::profile-pane.header name="Dana Ruiz" subtitle="Online">
            <x-slot:media><x-strux::avatar :src="$src" shape="circle" size="lg" status="online" statusRing="ring-card" /></x-slot:media>
        </x-strux::profile-pane.header>
--}}
@props([
    'name' => '',
    'subtitle' => null,
    'avatar' => null,
    'initials' => null,
    'alt' => null,
])

@php
    // An image is named after the person; initials beside the visible name
    // would only be read twice, so they stay unlabelled unless asked.
    $avatarAlt = filled($avatar) ? ($alt ?? $name) : ($alt ?? '');
@endphp

<div data-slot="profile-pane-header" {{ $attributes->class(['flex flex-col gap-4 border-b border-base px-4 py-5']) }}>
    <div class="flex min-w-0 items-center gap-3">
        @isset($media)
            {{ $media }}
        @else
            <x-strux::avatar shape="circle" size="lg" :src="$avatar" :initials="$initials ?? ''" :alt="$avatarAlt" />
        @endisset

        <div class="min-w-0">
            <h3 class="text-base font-semibold [overflow-wrap:anywhere]">{{ $name }}</h3>
            @if (filled($subtitle))
                <p class="text-sm font-normal text-subtle [overflow-wrap:anywhere]">{{ $subtitle }}</p>
            @endif
        </div>
    </div>

    @if ($slot->isNotEmpty())
        <div class="flex flex-wrap gap-2 *:flex-1">
            {{ $slot }}
        </div>
    @endif
</div>
