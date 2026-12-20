{{--
    <x-strux::stats-table.stat-group> — Lays stat cards out in an
    <x-strux::stats-table>'s stats column, with a hairline between them.

    One column on small screens; three across from md, where the stats
    run full width above the table; one column again from lg, where they
    dock to the right.

    Slots
        default    <x-strux::stats-table.stat-card> blocks

    Notes
        Built for up to three cards: from md to lg the hairlines run
        between columns, so a fourth card would start a row without one.

    Examples
        <x-strux::stats-table.stat-group>
            <x-strux::stats-table.stat-card title="Plans" subtitle="Last 7 days" delta="12.9%" trend="down">
                ...
            </x-strux::stats-table.stat-card>
            <x-strux::stats-table.stat-card title="Emails" subtitle="Last 7 days" delta="5%" trend="up">
                ...
            </x-strux::stats-table.stat-card>
        </x-strux::stats-table.stat-group>
--}}
<div {{ $attributes->class([
    'grid grid-cols-1 divide-y divide-base',
    'md:grid-cols-3 md:divide-x md:divide-y-0',
    'lg:grid-cols-1 lg:divide-x-0 lg:divide-y',
]) }}>
    {{ $slot }}
</div>
