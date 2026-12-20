{{--
    <x-strux::projects-card.list> — The rows of a <x-strux::projects-card>,
    inset to the card's 24px gutter. A panel's footer sits outside it, so
    the footer's rule can run the full width of the card.

    Notes
        Rows draw the hairlines between themselves. Other attributes merge
        onto the list.

    Examples
        <x-strux::projects-card.list>
            <x-strux::projects-card.row title="Billing Migration" href="/projects/1" meta="Updated 2026-12-03" icon="phosphor-credit-card" />
            <x-strux::projects-card.row title="Station Rollout" href="/projects/2" meta="Updated 2026-11-28" icon="phosphor-hard-drives" />
        </x-strux::projects-card.list>
--}}
<div {{ $attributes->class(['flex flex-col px-6']) }}>
    {{ $slot }}
</div>
