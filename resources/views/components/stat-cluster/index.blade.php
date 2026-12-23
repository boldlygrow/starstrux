{{--
    <x-strux::stat-cluster> — Cluster of related stats with one emphasized.

    Used for the In Group / Policy / Match % display on Group Mapping (PG3).
    Renders supporting stats inline, separated from the emphasized primary stat
    by a vertical divider, so the primary reads as the headline.

    Subcomponents
        <x-strux::stat-cluster.supporting> — secondary stat, size sm
        <x-strux::stat-cluster.primary>    — emphasized stat, size lg with optional
                                      auto-tone via `threshold` (number 0-100)

    Layout
        Horizontal flex row. Supporting stats stack inline on the start; primary
        renders at the end after a divider.

    Examples
        <x-strux::stat-cluster>
            <x-strux::stat-cluster.supporting value="6" label="In Group" />
            <x-strux::stat-cluster.supporting value="5" label="Policy" />
            <x-strux::stat-cluster.primary value="82%" label="Match" :threshold="82" />
        </x-strux::stat-cluster>

        // Manual tone, no threshold helper:
        <x-strux::stat-cluster>
            <x-strux::stat-cluster.supporting value="50" label="In group" />
            <x-strux::stat-cluster.supporting value="40" label="Policy" />
            <x-strux::stat-cluster.primary value="80%" label="Match" tone="positive" />
        </x-strux::stat-cluster>
--}}

<div {{ $attributes->class(['flex items-center gap-4']) }}>
    {{ $slot }}
</div>
