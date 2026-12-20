{{--
    <x-strux::app-sidebar> — The signed-in shell's navigation as one block: an
    optional 64px icon rail beside the 260px section panel. For pages that
    place their own shell; <x-strux::layouts.app> places the two columns
    itself (pass an <x-strux::app-sidebar.rail> as its `rail` slot and an
    <x-strux::app-sidebar.panel> as its `nav` slot).

    Props
        width        string — Tailwind width class for the panel            'w-65'
        ariaLabel    string — accessible name of the panel <aside>          'Sidebar'
        id           string — id on the root                                null
        dismissible  accepted so older calls keep working; no effect        null

    Slots
        rail         an <x-strux::app-sidebar.rail>                         optional
        default      the panel: <x-strux::app-sidebar.header>, .nav, .footer

    Subcomponents
        <x-strux::app-sidebar.rail>       The 64px icon rail: logomark row, destinations,
                                          a footer pinned to the bottom.
        <x-strux::app-sidebar.rail-item>  Icon-only rail link; its label is the tooltip
                                          and the accessible name.
        <x-strux::app-sidebar.panel>      The 260px panel on its own, for layouts that
                                          place the rail and panel themselves.
        <x-strux::app-sidebar.header>     The panel's 60px top row (help links, a
                                          switcher, a search trigger).
        <x-strux::app-sidebar.nav>        The stack of groups.
        <x-strux::app-sidebar.group>      A labelled group of rows, optionally collapsible.
        <x-strux::app-sidebar.item>       A nav row: icon, label, count, current page,
                                          locked with a reason.
        <x-strux::app-sidebar.footer>     A block pinned to the bottom of the panel.

    Notes
        Both columns are static, flush on the bg-subtle shell, not an
        overlay: nothing can stick half-open when the window is resized
        across a breakpoint. Show the block from `md` up and give narrow
        windows their own navigation (the app layout's `mobile` slot does).

        The current row is marked with aria-current="page" (an accent tint
        and a 2px bar from the sidebar-item recipe). Rows and rail links are
        native links, so Tab moves through them in order.

    Examples
        <div class="hidden h-screen md:flex">
            <x-strux::app-sidebar aria-label="Workspace">
                <x-slot:rail>
                    <x-strux::app-sidebar.rail>
                        <x-slot:header>
                            <a href="/" aria-label="Home"><x-strux::logomark size="size-8" /></a>
                        </x-slot:header>
                        <x-strux::app-sidebar.rail-item href="/tenants" icon="phosphor-buildings" label="Tenants" active />
                        <x-strux::app-sidebar.rail-item href="/releases" icon="phosphor-package" label="Releases" />
                        <x-slot:footer>
                            <x-strux::app-sidebar.rail-item href="/support" icon="phosphor-question" label="Support" />
                        </x-slot:footer>
                    </x-strux::app-sidebar.rail>
                </x-slot:rail>

                <x-strux::app-sidebar.nav aria-label="Tenants">
                    <x-strux::app-sidebar.group label="Tenants">
                        <x-strux::app-sidebar.item href="/tenants" icon="phosphor-list" active>All Tenants</x-strux::app-sidebar.item>
                        <x-strux::app-sidebar.item href="/tenants/trials" icon="phosphor-hourglass" :badge="14">Trials</x-strux::app-sidebar.item>
                    </x-strux::app-sidebar.group>
                </x-strux::app-sidebar.nav>
            </x-strux::app-sidebar>

            <main class="min-w-0 flex-1 overflow-y-auto">…</main>
        </div>
--}}
@props([
    'id' => null,
    'width' => 'w-65',
    'ariaLabel' => 'Sidebar',
    'dismissible' => null,
])

<div @if (filled($id)) id="{{ $id }}" @endif {{ $attributes->class(['flex h-full shrink-0']) }}>
    {{ $rail ?? '' }}

    <x-strux::app-sidebar.panel :width="$width" :aria-label="$ariaLabel">{{ $slot }}</x-strux::app-sidebar.panel>
</div>
