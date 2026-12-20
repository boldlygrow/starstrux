{{--
    <x-strux::stat-cluster.primary> — Emphasized stat in a stat-cluster.

    Sized lg, centered, with a leading vertical divider to separate it from the
    supporting stats. Accepts an optional `threshold` number (0-100) that
    auto-picks the tone using the documented Match % bands:

        threshold >= 80   positive
        threshold >= 50   warning
        threshold <  50   danger

    Pass `tone` explicitly to override the auto-pick.

    Props
        value         string|int                                       required
        label         string                                           required
        threshold     int|float|null                                   null
        tone          'default' | 'positive' | 'warning' | 'danger'    null

    Examples
        <x-strux::stat-cluster.primary value="82%" label="Match" :threshold="82" />
        <x-strux::stat-cluster.primary value="N/A" label="Match" tone="default" />
--}}
@props([
    'value',
    'label',
    'threshold' => null,
    'tone' => null,
])

@php
    $resolvedTone = $tone ?? match (true) {
        $threshold === null => 'default',
        $threshold >= 80 => 'positive',
        $threshold >= 50 => 'warning',
        default => 'danger',
    };
@endphp

<div class="border-card-divider flex items-stretch gap-4 border-s ps-4">
    <x-strux::stat
        :value="$value"
        :label="$label"
        :tone="$resolvedTone"
        size="lg"
        align="center"
        {{ $attributes }}
    />
</div>
