{{--
    <x-strux::sidebar.item> — Sidebar nav link.

    Renders its own <a> styled with the dedicated `.sidebar-item` class
    (resources/css/components/sidebar-item.css) — fully independent of the
    shared button and its .btn* stylesheet. Rest/hover/current-page states all
    live in that CSS, keyed off `aria-current`, so this markup just toggles the
    attribute. Reshape padding, states, and indicators in the CSS file.

    Props
        href     string — the link; required unless `as` is button     null
                 Target URL — typically a named-route helper.
        as       'a' | 'button' — a button for an action (a           'a'
                 wire:click), drawn the same
        icon     icon name (e.g. 'phosphor-house')               null
                 Leading icon. In mini / minified sidebars only the icon
                 is shown: inside a minified rail the badge hides and
                 the label is kept for screen readers alone
                 (`in-data-minified:sr-only`), so the link keeps its
                 name.
        active   bool                                            false
                 Marks the item as the current page. Applies the `primary`
                 button variant and `aria-current="page"`. Usually you want
                 `activeRoute` instead — reach for this only when the current
                 state can't be derived from the route name.
        activeRoute string|null                                  null
                 Route-name pattern; when matched via
                 `request()->routeIs($activeRoute)`, the item is marked as
                 the current page automatically. Wildcards supported, e.g.
                 'users.*'. Combined with `active` (either being true wins).
        badge    string|int|null                                 null
                 Trailing counter: a small mono badge. Pass a number for
                 a count or a short label.
        disabled bool                                            false
                 Renders the row muted and non-navigable (no href,
                 `aria-disabled`, removed from the tab order, pointer
                 events off). Use for steps/links that aren't reachable
                 yet — pair with `tooltip` to say why.
        tooltip  string|null                                     null
                 Hover tooltip text, mirrored beside the row. Fires even
                 when the row is `disabled` (the wrapper owns the hover),
                 which is the point — explain the locked state. When null,
                 no tooltip renders (the wrapper is a passthrough).
        tooltipPlacement 'top'|'bottom'|'left'|'right'|'auto'    'right'
                 Where the tooltip points; `right` reads out beside the rail.
        external bool — opens link in a new tab + rel="noopener      false
                 noreferrer". Ignored when `disabled` (no href to open).

    Notes
        Wraps itself in <li> so callers can drop items directly inside
        a <x-strux::sidebar.group> without managing list markup.

        For icon-only usage in mini sidebars, omit the slot and pass an
        `aria-label`, so the link keeps a name: it lands on the link,
        like any other attribute.

    Examples
        <x-strux::sidebar.item href="{{ route('dashboard') }}" icon="phosphor-house" activeRoute="dashboard">Dashboard</x-strux::sidebar.item>
        <x-strux::sidebar.item href="{{ route('users.index') }}" icon="phosphor-users" activeRoute="users.*">Users</x-strux::sidebar.item>
        <x-strux::sidebar.item href="/inbox" icon="phosphor-tray" badge="12">Inbox</x-strux::sidebar.item>
        <x-strux::sidebar.item href="/settings">Settings</x-strux::sidebar.item>

        // locked step with an explanatory tooltip
        <x-strux::sidebar.item href="{{ route('onboarding.cli') }}" icon="phosphor-terminal-window"
            disabled tooltip="Complete the earlier steps to unlock this one.">CLI Setup</x-strux::sidebar.item>

        // icon-only (mini sidebar)
        <x-strux::sidebar.item href="/" icon="phosphor-house" aria-label="Dashboard" active />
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
])

@php
    // A disabled row is never the "current page" — it isn't a destination.
    $active = ! $disabled && ($active || ($activeRoute && request()->routeIs($activeRoute)));
    // A button for an action (the panel's Actions tab), a link otherwise; drawn the same
    $tag = $as === 'button' ? 'button' : 'a';
@endphp

<li class="list-none">
    {{-- The tooltip wrapper owns the hover, so the tip still fires over a
         disabled (pointer-events: none) row. `block` matches the full-width row
         so the wrapper doesn't shrink to its content. --}}
    <x-strux::tooltip :text="$tooltip" :placement="$tooltipPlacement" block>
        <{{ $tag }}
            @if ($tag === 'button')
                type="button"
                @if ($disabled) disabled aria-disabled="true" @endif
            @else
                @unless ($disabled) href="{{ $href }}" @endunless
                @if ($external && ! $disabled) target="_blank" rel="noopener noreferrer" @endif
                @if ($active) aria-current="page" @endif
                @if ($disabled) aria-disabled="true" tabindex="-1" @endif
            @endif
            {{ $attributes->class(['sidebar-item', 'sidebar-item-disabled' => $disabled]) }}
        >
            @if (filled($icon))
                {{-- shrink-0 keeps the glyph from being squeezed when a long
                     label truncates or the rail is narrow. --}}
                <x-icon :name="$icon" class="size-5 shrink-0" />
            @endif

            <span class="in-data-minified:sr-only flex-1 truncate text-start">{{ $slot }}</span>

            @if (filled($badge))
                {{-- A count: a small mono badge (4px corners, like status badges), not a
                     pill, so a long column of counts lines up and stays quiet. --}}
                <span class="in-data-minified:hidden bg-muted text-muted-foreground inline-flex shrink-0 items-center rounded px-1.5 py-px font-mono text-2xs font-medium tabular-nums">
                    {{ $badge }}
                </span>
            @endif
        </{{ $tag }}>
    </x-strux::tooltip>
</li>
