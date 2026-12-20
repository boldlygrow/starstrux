{{--
    <x-strux::app-sidebar.item> — A row in the panel. Renders
    <x-strux::sidebar.item>: icon, label and an optional count; accent text on
    hover; an accent tint and a 2px bar for the current page; and a locked
    state, dimmed and out of the tab order, that can still say why in a
    tooltip.

    Props
        href              string — link target; required unless `as` is      null
                          button
        as                'a' | 'button' — a button for an action, in the    'a'
                          Actions tab (wire:click)
        icon              string — leading Phosphor icon                     null
        active            bool — the current page (aria-current="page")      false
        activeRoute       string — route name pattern for routeIs()          null
        badge             string|int — trailing count                        null
        disabled          bool — locked: dimmed, not focusable, never        false
                          the current page
        tooltip           string — hover text; works on a locked row         null
        tooltipPlacement  string — the tooltip's placement                 'right'
        external          bool — opens in a new tab                          false
        tile              accepted so older calls keep working; no effect    false

    Slots
        default           the row's label

    Examples
        <x-strux::app-sidebar.item href="/tenants" icon="phosphor-list" active-route="tenants.index">All Tenants</x-strux::app-sidebar.item>
        <x-strux::app-sidebar.item href="/tenants/trials" icon="phosphor-hourglass" :badge="14">Trials</x-strux::app-sidebar.item>
        <x-strux::app-sidebar.item href="#" icon="phosphor-key" disabled tooltip="Connect a station to manage its credentials.">Credentials</x-strux::app-sidebar.item>
--}}
@props([
    'href' => null,
    'as' => 'a',
    'icon' => null,
    'active' => false,
    'activeRoute' => null,
    'badge' => null,
    'disabled' => false,
    'tooltip' => null,
    'tooltipPlacement' => 'right',
    'external' => false,
    'tile' => false,
])

<x-strux::sidebar.item
    :href="$href"
    :as="$as"
    :icon="$icon"
    :badge="$badge"
    :active="$active"
    :active-route="$activeRoute"
    :disabled="$disabled"
    :external="$external"
    :tooltip="$tooltip"
    :tooltip-placement="$tooltipPlacement"
    {{ $attributes }}
>{{ $slot }}</x-strux::sidebar.item>
