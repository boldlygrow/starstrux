{{--
    <x-strux::app-sidebar.rail-item> — An icon-only link (or button) on the
    rail. Renders <x-strux::sidebar-icon.item>: a square icon button, accent
    text on hover, an accent tint with an edge for the current section. The
    label is its accessible name and its tooltip, opening to the right on
    hover and on keyboard focus.

    Props
        label        string — accessible name and tooltip                   required
        href         string — link target                                   null
        icon         string — Phosphor icon name                            null
        active       bool — the current section (aria-current="page")       false
        activeRoute  string — route name pattern for request()->routeIs()   null
        external     bool — opens in a new tab                              false
        tooltip      string — replaces the label as tooltip and accessible  null
                     name, such as to say why a destination isn't ready
        as           'a' | 'button'                                         'a'
        type         the button's type when as="button"                     'button'
        badge        int|string — a count on the icon's corner (unread      null
                     notices); hidden for null, '' and 0, 99+ past 99
        badgeLabel   string — what the count means, read after the label    null
                     ("Notifications, 3 unread"); defaults to the count
        iconClass    accepted so older calls keep working; no effect        null

    Notes
        Other attributes (disabled, wire:click, data-*) go to the link or
        button.

    Examples
        <x-strux::app-sidebar.rail-item href="/tenants" icon="phosphor-buildings" label="Tenants" active-route="tenants.*" />
        <x-strux::app-sidebar.rail-item href="#" icon="phosphor-chart-line" label="Usage" tooltip="Usage reports arrive in release 4.3" disabled />
        <x-strux::app-sidebar.rail-item as="button" icon="phosphor-bell" label="Notifications" :badge="$unread" :badge-label="$unread . ' unread'" />
        <form method="POST" action="/theme">@csrf
            <x-strux::app-sidebar.rail-item as="button" type="submit" icon="phosphor-sun" label="Switch to Light Mode" />
        </form>
--}}
@props([
    'label',
    'href' => null,
    'icon' => null,
    'iconClass' => null,
    'active' => false,
    'activeRoute' => null,
    'external' => false,
    'tooltip' => null,
    'as' => 'a',
    'type' => 'button',
    'badge' => null,
    'badgeLabel' => null,
])

@php
    $isCurrent = $active || (filled($activeRoute) && request()->routeIs($activeRoute));
@endphp

<x-strux::sidebar-icon.item
    :as="$as"
    :type="$type"
    :href="$href"
    :icon="$icon"
    :active="$isCurrent"
    :external="$external"
    :tooltip="filled($tooltip) ? $tooltip : $label"
    :badge="$badge"
    :badge-label="$badgeLabel"
    {{ $attributes }}
/>
