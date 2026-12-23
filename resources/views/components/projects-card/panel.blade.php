{{--
    <x-strux::projects-card.panel> — The panel for the
    <x-strux::projects-card.tab> with the same `name`. It runs the full
    width of the card: put a <x-strux::projects-card.list> (and a footer)
    in it for rows, or an <x-strux::empty-state> for an empty tab.

    Props
        name      string — the matching tab's name                          required
        active    bool — the panel shown on page load; the others carry     false
                  `hidden`

    Notes
        Reads `id` from the parent <x-strux::projects-card> with @aware. The
        panel's id is `{id}-panel-{name}` and its `aria-labelledby` points
        at `{id}-tab-{name}`. The card's `struxTabs` moves the `hidden`
        attribute when the tab changes, and gives a panel with nothing
        focusable in it tabindex="0".

    Examples
        <x-strux::projects-card.panel name="open" active>
            <x-strux::projects-card.list>...</x-strux::projects-card.list>
            <x-strux::projects-card.footer href="/projects">View All Projects</x-strux::projects-card.footer>
        </x-strux::projects-card.panel>

        <x-strux::projects-card.panel name="closed">
            <x-strux::empty-state heading="No Closed Projects" description="Projects move here when you close them." size="sm" />
        </x-strux::projects-card.panel>
--}}
@aware(['id'])
@props([
    'id' => null,
    'name',
    'active' => false,
])

@php
    $prefix = $id ?? 'projects-card';
@endphp

<div
    id="{{ $prefix }}-panel-{{ $name }}"
    role="tabpanel"
    aria-labelledby="{{ $prefix }}-tab-{{ $name }}"
    @if (! $active) hidden @endif
    x-bind:hidden="tabsPanelHidden"
    x-bind:tabindex="tabsPanelStop"
    {{ $attributes->class(['focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control']) }}
>
    {{ $slot }}
</div>
