{{--
    <x-strux::stats-table.bar-list> — A ranked breakdown for a stat card: each
    row a label and its value, with a thin bar underneath as wide as its
    share.

    Props
        items    array — one entry per row: ['label' => string,               required
                 'value' => string|int, 'percent' => int (0 to 100, the
                 bar's width)]

    Notes
        A <ul>, so screen readers announce how many rows there are. The
        bars are decorative (the value is in the text) and hidden from
        screen readers. Percentages outside 0 to 100 are clamped; each
        bar's width is computed per row, so it's set inline.

    Examples
        <x-strux::stats-table.bar-list :items="[
            ['label' => 'Free', 'value' => '1,301', 'percent' => 100],
            ['label' => 'Team', 'value' => '289', 'percent' => 22],
            ['label' => 'Business', 'value' => '120', 'percent' => 9],
            ['label' => 'Enterprise', 'value' => '100', 'percent' => 8],
        ]" />

        // In a stat card
        <x-strux::stats-table.stat-card title="Plans">
            <x-strux::stats-table.bar-list :items="$planBreakdown" />
        </x-strux::stats-table.stat-card>
--}}
@props([
    'items',
])

<ul {{ $attributes->class(['flex flex-col gap-3']) }}>
    @foreach ($items as $item)
        <li class="flex flex-col gap-1.5">
            <span class="flex items-baseline justify-between gap-3 text-sm">
                <span class="min-w-0 truncate text-default">{{ $item['label'] }}</span>
                <span class="shrink-0 font-medium tabular-nums text-default">{{ $item['value'] }}</span>
            </span>
            {{-- The width is this row's share, computed per render: no utility for it. --}}
            <span class="block h-1.5 overflow-hidden rounded-full bg-surface-1" aria-hidden="true">
                <span class="block h-full rounded-full bg-primary" style="width: {{ max(0, min(100, $item['percent'] ?? 0)) }}%"></span>
            </span>
        </li>
    @endforeach
</ul>
