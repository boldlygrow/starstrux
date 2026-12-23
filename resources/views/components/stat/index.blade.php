{{--
    <x-strux::stat> — Single labeled numeric stat with optional description and tone.

    Use cases include the trial counter ("9 policies remaining"), the In Group /
    Policy / Match % cluster on Group Mapping, and any "one number with a label"
    surface across the app.

    Props
        value         string|int                                       required
        label         string                                           required
        description   string                                           ''
        tone          'default' | 'positive' | 'warning' | 'danger'    'default'
        size          'sm' | 'md' | 'lg'                               'md'
        align         'start' | 'center' | 'end'                       'start'

    Notes
        Color-token gap: `positive` / `warning` use raw palette utilities (green,
        yellow), matching the documented exception in `<x-strux::badge>` since the
        semantic token set covers `muted` / `destructive` only. `default` and
        `danger` use semantic tokens (foreground, destructive).

        For composing the three-number cluster on Group Mapping, prefer
        `<x-strux::stat-cluster>` which composes `<x-strux::stat>` with primary + supporting
        emphasis.

    Examples
        <x-strux::stat value="9" label="Policies Remaining" />
        <x-strux::stat value="82%" label="Match" tone="positive" size="lg" />
        <x-strux::stat value="6" label="In Group" size="sm" description="from Okta" />
--}}
@props([
    'value',
    'label',
    'description' => '',
    'tone' => 'default',
    'size' => 'md',
    'align' => 'start',
])

@php
    $toneClasses = match ($tone) {
        'positive' => 'text-green-600 dark:text-green-500',
        'warning' => 'text-yellow-700 dark:text-yellow-500',
        'danger' => 'text-destructive',
        default => 'text-foreground',
    };

    $valueSizeClasses = match ($size) {
        'sm' => 'text-xl font-semibold',
        'lg' => 'text-4xl font-bold',
        default => 'text-2xl font-bold',
    };

    $alignClasses = match ($align) {
        'center' => 'items-center text-center',
        'end' => 'items-end text-end',
        default => 'items-start text-start',
    };
@endphp

<div {{ $attributes->class(['flex flex-col gap-1', $alignClasses]) }}>
    <span class="eyebrow text-xs">{{ $label }}</span>
    <span class="font-mono tabular-nums {{ $valueSizeClasses }} {{ $toneClasses }}">{{ $value }}</span>
    @if ($description)
        <span class="text-muted-foreground text-xs">{{ $description }}</span>
    @endif
</div>
