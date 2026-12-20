{{--
    <x-strux::sidebar-icon> — Always-on icon rail (64px / w-16).

    A focused fork of <x-strux::sidebar>'s `mini` variant: width, nesting, and overlay
    chrome are baked in, so callers never pass a `variant`. Where <x-strux::sidebar>
    lays out left-aligned icon + label rows, this rail centers icon-only items
    and surfaces their labels as hover tooltips — the two layouts diverged
    enough to warrant separate components rather than one branchy variant.

    Pair it with <x-strux::sidebar-icon.item> for the nav links; drop a logomark or
    other chrome into the `header` / `footer` slots.

    Props
        id          string                                          'strux-sidebar'
                    The drawer's id, which its menu button opens
                    (`data-strux-open="{id}"`).
        ariaLabel   string                                          'Sidebar'
        level       1 | 2                                           1
                    Nesting for side-by-side rails. Level 1 anchors to the
                    edge; level 2 sits one rail (w-16) in on lg+.

    Notes
        The root is a native <dialog> run by struxDialog
        (<x-strux::overlay.script>), like <x-strux::sidebar>: below lg a
        drawer from the start edge (opened by `data-strux-open="{id}"`;
        modal, Tab stays inside, Escape or a click on the dimmed page closes
        it and focus returns to the opener), from lg a static side rail. A
        drawer left open as the window reaches lg closes itself.
        Deprecated: the older `data-hs-overlay="#{id}"` trigger still toggles it.

        Layout pairing — the consuming <main> must offset itself with
        `lg:ps-16` (and `lg:ps-32` when a level-2 rail sits beside it).

    Examples
        <x-strux::sidebar-icon id="nav-global">
            <x-slot:header>
                <x-strux::logomark size="size-7" />
            </x-slot:header>
            <x-strux::sidebar-icon.item href="/" icon="phosphor-power" active>Onboarding</x-strux::sidebar-icon.item>
            <x-strux::sidebar-icon.item href="/launchpad" icon="phosphor-rocket-launch">Launchpad</x-strux::sidebar-icon.item>
        </x-strux::sidebar-icon>
--}}
@props([
    'id' => 'strux-sidebar',
    'ariaLabel' => 'Sidebar',
    'level' => 1,
])

@php
    // Nesting level for side-by-side rails. Level 1 anchors to the edge;
    // level 2 sits one rail (w-16) in, beside a level-1 rail. On small screens
    // every rail is an edge overlay, so the offset is lg+ only.
    $level = (int) $level === 2 ? 2 : 1;
    $offsetClasses = $level === 2 ? 'start-0 lg:start-16' : 'start-0';
    // The opaque shell colour at both levels: a drawer on small screens has to hide the page under it
    $backgroundClasses = 'bg-subtle border-e';

    $rootClasses = [
        // Base box. z-70 (one above the sidebar's z-60, still below modals'
        // z-80): this rail's items surface their labels as fly-out tooltips,
    // and a positioned ancestor with a z-index traps a child's z-index
        // inside its own stacking context. So the tooltip can't out-stack a
    // *sibling* rail on its own — the rail itself has to sit in the higher
    // context for its tooltips to fly out over an adjacent sidebar.
    'fixed inset-y-0 z-70',
    // Horizontal anchor per nesting level
    $offsetClasses,
    // Surface
    $backgroundClasses,
    // Always the 64px icon rail — no variant switching.
    'w-16',
    // A <dialog> (struxDialog): a drawer from the start edge while it's open
    // (overlay.css slides it in over a dimmed page), hidden while it isn't;
    // the dialog's own margins, padding and size limits off
    'overlay-dialog overlay-drawer end-auto m-0 h-full max-h-none p-0 text-default outline-hidden open:block',
    // Docked from lg: shown and in place while it isn't open
    'lg:block lg:translate-none',
    ];
@endphp

<!-- Icon sidebar -->
<dialog
    id="{{ $id }}"
    data-strux-dialog
    data-close-at="64rem"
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
    <div class="relative flex h-full max-h-full flex-col">
        @isset($header)
            <header class="h-17 flex items-center justify-center pb-2 pt-2 align-middle">
                {{ $header }}
            </header>
        @endisset

        <!-- Body -->
        <nav class="[&::-webkit-scrollbar-track]:bg-scrollbar-track [&::-webkit-scrollbar-thumb]:bg-scrollbar-thumb flex size-full flex-col overflow-y-auto p-3 [&::-webkit-scrollbar-thumb]:rounded-none [&::-webkit-scrollbar]:w-2">
            <div class="flex flex-col items-center space-y-1">
                {{ $slot }}
            </div>
        </nav>
        <!-- End Body -->

        @isset($footer)
            <footer class="border-sidebar-divider mt-auto flex flex-col items-center space-y-1 p-3">
                {{ $footer }}
            </footer>
        @endisset
    </div>
</dialog>
<!-- End Icon sidebar -->

@once
    <x-strux::overlay.script />
@endonce
