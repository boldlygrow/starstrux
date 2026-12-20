{{--
    <x-strux::subnav> — A bar of section links under an app's top header, for
    apps that navigate across the top instead of with the side rail. From
    `lg` up the links sit in one row, with an optional `actions` area at the
    end. Below `lg` the links fold into a list that an
    <x-strux::subnav.toggle> in the header opens and closes; it scrolls when
    it's taller than three quarters of the window.

    Props
        id         string — id of the folding list; the toggle's `for`      'subnav'
                   points at it. Give each subnav on a page its own
        label      string — accessible name of the <nav>, to tell it        'Secondary'
                   from the header's own navigation
        maxWidth   string — Tailwind max-width class for the inner row,     'max-w-340'
                   to line up with the page container; 'max-w-none'
                   runs it full width

    Slots
        default    <x-strux::subnav.item> and <x-strux::subnav.dropdown>     required
        actions    the end of the row, such as a switcher                   optional
                   <x-strux::dropdown>. Shown from `lg` up

    Subcomponents
        <x-strux::subnav.item>      A link; `active` marks the current page.
        <x-strux::subnav.dropdown>  A section with sub-pages: a menu that opens on
                                    hover (and click and keyboard) from `lg` up and
                                    folds inline below it.
        <x-strux::subnav.toggle>    The button that opens the folded list. Put it
                                    in the header, not inside the subnav.

    Notes
        The folding list is a disclosure (`struxDisclosure`,
        <x-strux::disclosure.script>, CSP-safe): the toggle in the header
        lives outside the subnav, so it sends a `strux-disclosure` window
        event naming the list's `id`, and the subnav shows or hides the list
        (the `hidden` class below `lg`; from `lg` up it always shows). The
        toggle's `aria-expanded` follows, and a Livewire morph keeps the
        list as it was.

        Mark exactly one link (or one menu row) `active`, so it carries
        aria-current="page". Leading icons show in the folded list only.

    Examples
        <x-strux::subnav id="workspace-subnav" label="Workspace">
            <x-strux::subnav.item href="/tenants" icon="phosphor-buildings" active>Tenants</x-strux::subnav.item>
            <x-strux::subnav.dropdown label="Releases" icon="phosphor-package" badge="2">
                <x-strux::dropdown.item href="/releases">All Releases</x-strux::dropdown.item>
                <x-strux::dropdown.item href="/releases/promotions" badge="New">Promotions</x-strux::dropdown.item>
                <x-strux::dropdown.item href="/releases/rollbacks">Rollbacks</x-strux::dropdown.item>
            </x-strux::subnav.dropdown>
            <x-strux::subnav.item href="/blueprints" icon="phosphor-blueprint">Blueprints</x-strux::subnav.item>
            <x-strux::subnav.item href="/plans" icon="phosphor-tag">Plans</x-strux::subnav.item>

            <x-slot:actions>
                <x-strux::dropdown trigger-label="us-central1" align="end">
                    <x-strux::dropdown.item href="/stations/us-central1">us-central1</x-strux::dropdown.item>
                    <x-strux::dropdown.item href="/stations/europe-west4">europe-west4</x-strux::dropdown.item>
                    <x-strux::dropdown.divider />
                    <x-strux::dropdown.item href="/stations/new" icon="phosphor-plus">Add Station</x-strux::dropdown.item>
                </x-strux::dropdown>
            </x-slot:actions>
        </x-strux::subnav>

        // The toggle in the header, the current page from the route
        <header>… <x-strux::subnav.toggle for="workspace-subnav" /> …</header>
        <x-strux::subnav id="workspace-subnav">
            <x-strux::subnav.item href="/tenants" active-route="tenants.*">Tenants</x-strux::subnav.item>
            <x-strux::subnav.item href="/plans" active-route="plans.*">Plans</x-strux::subnav.item>
        </x-strux::subnav>
--}}
@props([
    'id' => 'subnav',
    'label' => 'Secondary',
    'maxWidth' => 'max-w-340',
])

<nav
    aria-label="{{ $label }}"
    x-data="struxDisclosure"
    data-region="{{ $id }}"
    x-on:strux-disclosure.window="disclosureSync"
    {{ $attributes->class(['border-b border-base bg-base']) }}
>
    <div class="{{ $maxWidth }} mx-auto flex w-full flex-wrap items-center justify-between gap-x-4 px-4 sm:px-6 lg:flex-nowrap lg:px-8 lg:py-2">
        {{-- Hidden with the class, not x-show, so lg:block can still show it on a wide window --}}
        <div id="{{ $id }}" class="hidden w-full overflow-hidden lg:block lg:w-auto lg:overflow-visible" x-bind:class="disclosureRegionClass">
            <div class="flex max-h-[75vh] flex-col gap-0.5 overflow-y-auto py-2 lg:max-h-none lg:flex-row lg:items-center lg:gap-1 lg:overflow-visible lg:py-0">
                {{ $slot }}
            </div>
        </div>

        @isset($actions)
            <div class="hidden shrink-0 items-center gap-2 lg:flex">{{ $actions }}</div>
        @endisset
    </div>
</nav>
@once
    <x-strux::disclosure.script />
@endonce
