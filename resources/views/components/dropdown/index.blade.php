{{--
    <x-strux::dropdown> — A menu button: a trigger that opens a menu of items
    anchored to it (the WAI-ARIA menu button pattern), in the Alpine
    component `struxDropdown` (<x-strux::dropdown.script>, CSP-safe).

    The trigger can be the default labelled button (with a caret or a custom
    icon) or replaced through the `trigger` slot. The menu holds
    <x-strux::dropdown.item>, <x-strux::dropdown.divider> and
    <x-strux::dropdown.title>.

    Props
        triggerLabel    string — text on the default trigger button                 null
                        (ignored when the `trigger` slot is provided)
        prefixIcon      icon name — leading icon shown before the trigger label     null
                        (ignored in icon-only mode; pair with `triggerLabel`)
        icon            icon name — replaces the default caret on the trigger       null
                        (e.g. 'phosphor-dots-three-vertical' for a kebab menu)
        align           'start' | 'end' — the trigger edge the menu lines up with   'start'
        placement       string — where the menu opens, overriding `align`:          null
                        side[-align], such as 'top-end', 'right-start',
                        'left'. The older names still work ('bottom-right',
                        'top-left'). Use it for menus that must open upward
                        or sideways; the menu flips by itself when there's
                        no room, either way
        autoClose       'true' | 'inside' | 'outside' | 'false' — what closes it    'true'
                        besides the trigger, Escape and Tab. 'true': choosing
                        an item, or a click outside. 'inside' or 'outside':
                        a click outside only, so clicks inside keep it open
                        (a filter's checkboxes, a copy button). 'false':
                        neither
        menuClass       string — extra classes for the menu panel (e.g.             null
                        'min-w-24' for a narrow action menu; a min-w-* here
                        replaces the default min-w-60)
        menu            bool — the panel is a menu of items (role="menu", the       true
                        arrow keys). false for a panel of other controls,
                        such as checkboxes: a disclosure, which Tab moves
                        through
        nav             bool — opt into navigation behavior: an `active`            false
                        item inside the menu drives the visible trigger label
                        automatically (so callers don't have to compute it
                        from the current route). The active styling on items
                        works regardless; `nav` only controls trigger
                        substitution. Skip for non-navigation use cases like
                        action menus, sort/filter dropdowns, etc.
        label           string — the accessible name when the trigger shows no      'More Actions'
                        text (icon only, or the default caret alone), and the
                        menu's name when a `trigger` slot doesn't carry `id`.
                        An icon-only trigger also shows it as a tooltip. Name
                        it for what the menu belongs to: '{Title} Actions'
                        ('Busiest Stations Actions'), 'Sort By'
        id              string — DOM id for the trigger (aria-labelledby target);   from the label
                        the menu is "{id}-menu". Stable across renders: give
                        one wherever two dropdowns could share a label and
                        items
        size            'sm' | 'md' | 'lg' — the size of a button trigger (`nav`,   'sm'
                        or `icon` alone), to match the buttons beside it. In a
                        button group or a page or card header the row sets it

    Slots
        Default slot    — menu items, dividers, titles, etc.
        trigger         — replaces the trigger button. Mark the button with
                          `data-dropdown-trigger` (otherwise the first
                          button outside the menu is the trigger), and give
                          it the `id` prop's value so the menu is labelled by
                          it; otherwise the menu takes `label`. The script
                          keeps its aria-expanded and aria-controls

    Subcomponents
        <x-strux::dropdown.item>     Menu row — anchor (when href is set) or button.
        <x-strux::dropdown.divider>  Horizontal rule between item groups.
        <x-strux::dropdown.title>    Section heading at the top of (or between) groups.
        <x-strux::dropdown.command>  A CLI command with Docs and Copy buttons.
        <x-strux::dropdown.endpoint> An API endpoint with a Docs button.
        <x-strux::dropdown.script>   Registers `struxDropdown`.

    Notes
        Keyboard (the APG menu button): on the trigger, Enter, Space and
        ArrowDown open the menu on its first item, ArrowUp on its last. In
        the menu, ArrowDown and ArrowUp move between items (wrapping, and
        skipping disabled ones), Home and End go to the ends, and typing
        moves to the next item starting with those letters. Escape closes
        it and returns focus to the trigger; Tab closes it and moves on. A
        click on the trigger opens it with focus on the menu, so the arrow
        keys work from there. A click outside closes it, and so does
        choosing an item (after the item's own wire:click or x-on:click
        has run), unless `autoClose` says otherwise. Opening one menu
        closes any other.

        The menu is a popover="manual" element, so it opens in the top
        layer: never clipped by a scrolling panel or a table, never under a
        dialog, and placed in window coordinates, so it's right inside an
        @container, a transformed dialog or a scrolling panel. It flips to
        the other side when there's no room, shifts to stay inside the
        window (`window.struxPlaceFloating`, from <x-strux::floating.script>),
        and follows the trigger while open. It fades in and out
        over 120ms. A Livewire morph keeps it open and in place.

        ARIA: the trigger has aria-haspopup="menu", aria-expanded (kept in
        sync) and aria-controls (the menu), and is named by its visible
        text, or by `label` when it shows none. The menu has role="menu",
        tabindex="-1", and aria-labelledby pointing at the trigger, or
        aria-label from `label` when a custom trigger doesn't carry that
        id. The root's data-state (open | closed) is there for styling.

        Links as menu items follow the APG's navigation menu button
        example: a `nav` dropdown keeps role="menu".

    Examples
        // Title variant — section heading above grouped items
        <x-strux::dropdown triggerLabel="Actions">
            <x-strux::dropdown.title>Settings</x-strux::dropdown.title>
            <x-strux::dropdown.item href="/profile">Profile</x-strux::dropdown.item>
            <x-strux::dropdown.item href="/billing">Billing</x-strux::dropdown.item>
            <x-strux::dropdown.divider />
            <x-strux::dropdown.title>Workspace</x-strux::dropdown.title>
            <x-strux::dropdown.item href="/members">Members</x-strux::dropdown.item>
            <x-strux::dropdown.item as="button" wire:click="leave">Leave Workspace</x-strux::dropdown.item>
        </x-strux::dropdown>

        // Leading icon before the trigger label
        <x-strux::dropdown triggerLabel="Filters" prefixIcon="phosphor-funnel">
            <x-strux::dropdown.item href="?status=active">Active</x-strux::dropdown.item>
            <x-strux::dropdown.item href="?status=archived">Archived</x-strux::dropdown.item>
        </x-strux::dropdown>

        // Custom icon trigger (kebab menu) — no label, icon prop replaces caret
        <x-strux::dropdown icon="phosphor-dots-three-vertical" align="end">
            <x-strux::dropdown.item href="/edit" icon="phosphor-pencil">Edit</x-strux::dropdown.item>
            <x-strux::dropdown.item as="button" icon="phosphor-trash" wire:click="delete">Delete</x-strux::dropdown.item>
        </x-strux::dropdown>

        // Fully custom trigger via slot
        <x-strux::dropdown align="end" id="account-menu">
            <x-slot:trigger>
                <button type="button" id="account-menu" data-dropdown-trigger class="inline-flex items-center gap-2"
                        aria-haspopup="menu" aria-expanded="false">
                    <x-strux::avatar :user="$user" size="sm" />
                    <x-icon name="phosphor-caret-down" class="size-4" />
                </button>
            </x-slot:trigger>
            <x-strux::dropdown.item href="/account">Account</x-strux::dropdown.item>
            <x-strux::dropdown.divider />
            <x-strux::dropdown.item as="button" wire:click="logout">Sign out</x-strux::dropdown.item>
        </x-strux::dropdown>
--}}
@props([
    'triggerLabel' => null,
    'prefixIcon' => null,
    'icon' => null,
    'align' => 'start',
    'placement' => null,
    'autoClose' => null,
    'menuClass' => null,
    'menu' => true,
    'nav' => false,
    'label' => 'More Actions',
    'id' => null,
    'size' => 'sm',
])

@php
    // Always pull-and-clear so a stray active item never bleeds into a
    // sibling component. Only consult the value in nav mode.
    $activeLabel = \BoldlyGrow\Starstrux\View\Support\ActiveLabel::pull();
    $resolvedTriggerLabel = $triggerLabel ?? ($nav ? $activeLabel : null);

    // Stable across renders (a Livewire morph keeps the trigger and its menu paired): from the names and the items
    $id ??= 'dropdown-' . substr(md5($label . '|' . $triggerLabel . '|' . $slot), 0, 10);
    $menuId = $id . '-menu';
    // side[-align]; the older physical names (bottom-left, top-right) map to start and end
    $placement = str_replace(['-left', '-right'], ['-start', '-end'], $placement ?? ($align === 'end' ? 'bottom-end' : 'bottom-start'));
    $autoClose = match (true) {
        $autoClose === false, $autoClose === 'false' => 'false',
        in_array($autoClose, ['inside', 'outside'], true) => $autoClose,
        default => 'true',
    };
    $iconOnly = filled($icon) && blank($resolvedTriggerLabel);
    // The button triggers (nav, icon-only) take a button size; the default trigger keeps its own 38px
    $buttonSize = match ($size) { 'md' => '', 'lg' => 'btn-lg', default => 'btn-sm' };

    // A custom trigger names the menu only if it carries the trigger id.
    $labelledByTrigger = ! isset($trigger) || str_contains((string) $trigger, 'id="' . $id . '"');
@endphp

<div
    x-data="struxDropdown"
    data-dropdown
    data-state="closed"
    data-placement="{{ $placement }}"
    data-auto-close="{{ $autoClose }}"
    @unless ($menu) data-disclosure @endunless
    {{ $attributes->class(['relative inline-flex']) }}
>
    @isset($trigger)
        {{ $trigger }}
    @else
        {{-- An icon-only trigger shows its name as a tooltip, on hover and keyboard focus; with no text the tooltip
             passes the button through unwrapped. --}}
        <x-strux::tooltip :text="$iconOnly ? $label : null">
        <button
            id="{{ $id }}"
            type="button"
            data-dropdown-trigger
            @class([
                'group/dropdown-trigger',
                // Nav-mode trigger: design-system btn-secondary recipe
                // (gradient + border + shadow). Disabled state is handled
                // globally by the .btn rule, so we don't add disabled:* utils.
                "btn btn-secondary {$buttonSize}" => $nav,
                'btn-icon-only' => $nav && $iconOnly,

                // Icon-only trigger (a "…" menu): the secondary button, bordered, 32px square
                "btn btn-secondary {$buttonSize} btn-icon-only" => ! $nav && $iconOnly,
                // Default trigger: layer-token surface.
                'inline-flex items-center gap-x-2 text-sm font-medium whitespace-nowrap rounded-lg bg-layer border border-layer-line text-layer-foreground shadow-2xs hover:bg-layer-hover focus:outline-hidden focus:bg-layer-focus disabled:opacity-50 disabled:pointer-events-none' => ! $nav && ! $iconOnly,
                'py-2 px-3' => ! $nav && ! $iconOnly,
            ])
            @if ($menu) aria-haspopup="menu" @endif
            aria-expanded="false"
            aria-controls="{{ $menuId }}"
            aria-label="{{ filled($resolvedTriggerLabel) ? $resolvedTriggerLabel : $label }}"
        >
            @if (filled($prefixIcon) && ! $iconOnly)
                <x-icon :name="$prefixIcon" class="shrink-0 size-4" />
            @endif

            @if (filled($resolvedTriggerLabel))
                {{ $resolvedTriggerLabel }}
            @endif

            @if (filled($icon))
                <x-icon :name="$icon" @class([
                    'shrink-0 size-4',
                    'text-muted-foreground-2' => $iconOnly,
                ]) />
            @else
                <x-icon name="phosphor-caret-down" class="group-aria-expanded/dropdown-trigger:rotate-180 shrink-0 size-4 transition-transform duration-120" />
            @endif
        </button>
        </x-strux::tooltip>
    @endisset

    {{-- A popover in the top layer, placed by the script against the trigger. It fades over 120ms both ways:
         display and overlay change at the end of the fade out. --}}
    <div
        id="{{ $menuId }}"
        data-dropdown-menu
        data-state="closed"
        popover="manual"
        tabindex="-1"
        @class([
            'm-0 opacity-0 open:opacity-100 starting:open:opacity-0 transition-[opacity,display,overlay] transition-discrete duration-120 rounded-lg bg-dropdown text-inherit focus:outline-hidden',
            // Default width unless the caller's menuClass supplies its own
            // base min-w-* (variant-prefixed widths like lg:min-w-96 extend
            // the default rather than replacing it).
            'min-w-60' => ! preg_match('/(?:^|\s)min-w-/', $menuClass ?? ''),
            // Nav mode: surface-secondary adds the lit edge + glow to
            // pair with the .btn-secondary trigger; background stays
            // bg-dropdown.
            'surface-secondary' => $nav,
            // Default: original layer-token border + soft drop shadow.
            'border border-dropdown-line shadow-md' => ! $nav,
            $menuClass => filled($menuClass),
        ])
        @if ($menu) role="menu" aria-orientation="vertical" @else role="group" @endif
        @if ($labelledByTrigger) aria-labelledby="{{ $id }}" @elseif (filled($label)) aria-label="{{ $label }}" @endif
    >
        <div class="p-1 space-y-0.25">
            {{ $slot }}
        </div>
    </div>

    @once
        <x-strux::dropdown.script />
    @endonce
</div>
