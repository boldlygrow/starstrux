{{--
    <x-strux::sidebar> — A side navigation column that is a drawer on small
    screens.

    Variants:

      - default     Standard fixed sidebar (260px / w-65). A drawer below lg,
                    docked as a static side rail from lg.
      - push-mini   Default-width sidebar with a toggle (from lg) that
                    minifies it to a 64px (w-16) icon rail; the rows' labels
                    hide and the rail carries `data-minified`. The toggle
                    sits at the top end, in the `header` when there is
                    one; without one the rows start below it.
      - mini        Always-on icon-only rail (w-16). No expand toggle.
      - drawer      Navigation on phones: a drawer at every width, opened
                    from a menu button (in layouts.app's `topbar`, say). It
                    never opens by itself, has a close button, and closes
                    itself once the window reaches `md`, where the layout
                    shows the rail and section nav again.

    Props
        id          string                                                  'strux-sidebar'
                    The drawer's id, which its menu button opens
                    (`data-strux-open="{id}"`).
        variant     'default' | 'push-mini' | 'mini' | 'drawer'             'default'
        ariaLabel   string — the sidebar's name (an `aria-label`          'Sidebar'
                    attribute replaces it)
        level       1 | 2                                                   1
                    Nesting for side-by-side rails. Level 2 sits one mini
                    rail (w-16) in, beside a level-1 mini rail on lg+.

    Subcomponents
        <x-strux::sidebar.group>  Group with a header label, optionally collapsible.
        <x-strux::sidebar.item>   Nav link with optional icon, active state, badge.

    Behaviour
        The root is a native <dialog> run by struxDialog
        (<x-strux::overlay.script>). Opened as a drawer (from a button with
        `data-strux-open="{id}"`, or the `strux-open-dialog` event) it is
        modal: the page behind is dimmed and inert, focus moves to its first
        control, Tab and Shift+Tab stay inside, and Escape, its close button
        (`data-strux-close`) or a click on the dimmed page closes it,
        returning focus to the menu button. Docked (default, push-mini and
        mini from lg) it's an ordinary column: no backdrop, no trap, and a
        drawer left open while the window widens closes itself.

    Notes
        Layout pairing: the sidebar is fixed, so the consuming <main> makes
        room for it from lg: `lg:ps-65` (default, push-mini), `lg:ps-16`
        (mini). For push-mini's minified state, follow `data-minified`, e.g.
        `lg:ps-65 lg:[body:has(#app-sidebar_[data-minified])_&]:ps-16`.

        Token family — uses `sidebar`, `sidebar-line`, `sidebar-divider`,
        `sidebar-nav-foreground`, `sidebar-nav-hover`, `sidebar-nav-focus`,
        `sidebar-nav-active`, `sidebar-nav-list-divider` per
        resources/css/theme-tokens.css.

    Examples
        <x-strux::sidebar id="app-sidebar">
            <x-strux::sidebar.group label="Home">
                <x-strux::sidebar.item href="/" icon="phosphor-house" active>Dashboard</x-strux::sidebar.item>
                <x-strux::sidebar.item href="/inbox" icon="phosphor-tray" badge="12">Inbox</x-strux::sidebar.item>
            </x-strux::sidebar.group>
        </x-strux::sidebar>

        // push-mini: collapses to icon rail and pushes content
        <x-strux::sidebar id="app-sidebar" variant="push-mini">
            ...
        </x-strux::sidebar>

        // mini: always icon-only
        <x-strux::sidebar id="app-sidebar" variant="mini">
            <x-strux::sidebar.item href="/" icon="phosphor-house" aria-label="Dashboard" active />
            <x-strux::sidebar.item href="/inbox" icon="phosphor-tray" aria-label="Inbox" />
        </x-strux::sidebar>

        // drawer: navigation on phones, opened from a menu button
        <x-strux::button variant="ghost" icon="phosphor-list" aria-label="Menu" aria-haspopup="dialog" aria-controls="mobile-nav" data-strux-open="mobile-nav" />
        <x-strux::sidebar id="mobile-nav" variant="drawer" ariaLabel="Menu">
            <x-strux::sidebar.item href="/" icon="phosphor-house" active>Dashboard</x-strux::sidebar.item>
        </x-strux::sidebar>
--}}
@props([
    'id' => 'strux-sidebar',
    'variant' => 'default',
    'ariaLabel' => 'Sidebar',
    'level' => 1,
])

@php
    $variant = in_array($variant, ['default', 'push-mini', 'mini', 'drawer'], true) ? $variant : 'default';
    $isMini = $variant === 'mini';
    $isPushMini = $variant === 'push-mini';
    $isDrawer = $variant === 'drawer';

    // Width: mini and the minified state of push-mini are 64px (w-16).
    // Default and the expanded state of push-mini are 260px (w-65).
    $widthClasses = $isMini ? 'w-16' : ($isPushMini ? 'w-65 has-data-minified:w-16' : 'w-65');

    // Nesting level for side-by-side rails. Level 1 anchors to the edge;
    // level 2 sits one mini rail (w-16) in, beside a level-1 mini rail.
    // On small screens every rail is an edge drawer, so the offset is lg+ only.
    $level = (int) $level === 2 ? 2 : 1;
    $offsetClasses = $level === 2 ? 'start-0 lg:start-16' : 'start-0';

    // A <dialog> (struxDialog): a drawer from the start edge while it's open
    // (overlay.css slides it in over a dimmed page), hidden while it isn't.
    $rootClasses = [
        'overlay-dialog overlay-drawer',
        // Base box: the dialog's own margins, padding and size limits off
        'fixed inset-y-0 end-auto z-60 m-0 h-full max-h-none p-0 text-default outline-hidden open:block',
        // Horizontal anchor per nesting level
        $offsetClasses,
        // Surface: the opaque shell colour, so the drawer hides the page under
        // it on small screens, and from lg sits on the shell like app-sidebar
        'bg-subtle border-e',
        // Width per variant
        $widthClasses,
        // Docked from lg: shown and in place while it isn't open (struxDialog
        // closes a drawer left open as the window reaches lg)
        'lg:block lg:translate-none',
    ];
    // Closes itself (a drawer) or docks (the others) from this width
    $closeAt = '64rem';

    // The drawer is a drawer at every width that never opens by itself and
    // doesn't push the layout. It closes itself (and drops its backdrop) once
    // the window reaches md, so a drawer left open while a tablet rotates
    // can't leave an invisible modal over the desktop layout.
    if ($isDrawer) {
        $rootClasses = [
            'overlay-dialog overlay-drawer',
            'fixed inset-y-0 start-0 end-auto z-60 m-0 h-full max-h-none p-0 text-default outline-hidden open:block',
            'bg-subtle border-e',
            'w-65 max-w-[85vw]',
        ];
        $closeAt = '46.5rem';
    }
@endphp

<!-- Sidebar -->
<dialog
    id="{{ $id }}"
    data-strux-dialog
    data-close-at="{{ $closeAt }}"
    x-data="struxDialog"
    x-on:close="closed"
    x-on:keydown="keydown"
    x-on:pointerdown="press"
    x-on:click="release"
    {{-- showModal() owns the `open` attribute: a morph must not take it away --}}
    wire:ignore.self
    tabindex="-1"
    {{ $attributes->merge(['aria-label' => $ariaLabel])->class($rootClasses) }}
>
    <div class="relative flex h-full max-h-full flex-col" @if ($isPushMini) x-data="struxMinify" x-bind:data-minified="minifiedState" @endif>
        @if (isset($header) || $isDrawer)
            {{-- In the drawer a <div>, so it adds no second banner landmark beside
                 the page's own top bar. --}}
            <{{ $isDrawer ? 'div' : 'header' }} class="h-17 flex w-full items-center justify-between gap-x-2 border-b px-3 align-middle">
                {{ $header ?? '' }}
                @if ($isDrawer)
                    <x-strux::button variant="ghost" size="sm" icon="phosphor-x" class="ms-auto" aria-label="Close {{ $ariaLabel }}" data-strux-close />
                @endif
            </{{ $isDrawer ? 'div' : 'header' }}>
        @endif

        <!-- Body -->
        {{-- Without a header the minify toggle would sit over the first row (in the 64px rail, over its icon) --}}
        <nav @class([
            '[&::-webkit-scrollbar-track]:bg-scrollbar-track [&::-webkit-scrollbar-thumb]:bg-scrollbar-thumb flex size-full flex-col overflow-y-auto p-3 [&::-webkit-scrollbar-thumb]:rounded-none [&::-webkit-scrollbar]:w-2',
            'pt-12' => $isPushMini && ! isset($header),
        ])>
            <div class="space-y-1">
                {{ $slot }}
            </div>
        </nav>
        <!-- End Body -->

        @isset($footer)
            <footer class="mt-auto border-t p-3">
                {{ $footer }}
            </footer>
        @endisset

        @if ($isPushMini)
            <!-- Minify toggle (push-mini variant) -->
            <button class="text-muted-foreground-2 hover:bg-sidebar-nav-hover focus:outline-hidden focus:bg-sidebar-nav-focus absolute end-2 top-2 hidden size-7 items-center justify-center rounded-lg lg:inline-flex" x-on:click="toggle" x-bind:aria-pressed="pressedState" aria-pressed="false" type="button" aria-label="Minify Navigation">
                <x-icon class="in-data-minified:hidden size-4 shrink-0" name="phosphor-caret-double-left" aria-hidden="true" />
                <x-icon class="in-data-minified:block hidden size-4 shrink-0" name="phosphor-caret-double-right" aria-hidden="true" />
            </button>
            <!-- End Minify toggle -->
        @endif
    </div>
</dialog>
<!-- End Sidebar -->

@once
    <x-strux::overlay.script />
@endonce
