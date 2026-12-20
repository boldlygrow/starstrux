{{--
    <x-strux::kanban.progress> — How far a run has got, in a quiet panel on the
    card: "2/5" and "40% complete" over a bar.

    Props
        done   int — steps finished                                     required
        total  int — steps in the run                                   required
        label  string|null — in place of "N% complete"                  null
        icon   icon name — before the count                             'phosphor-list-checks'

    Notes
        The bar is <x-strux::progress>: one segment per step up to 12 steps,
        a continuous bar past that, named "{done} of {total} done" for screen
        readers (role="progressbar"). `done` is held between 0 and `total`.
        Attributes merge onto the panel.

    Examples
        <x-strux::kanban.progress :done="2" :total="5" />
        <x-strux::kanban.progress :done="31" :total="40" label="9 accounts left" icon="phosphor-user-list" />
--}}
@props([
    'done',
    'total',
    'label' => null,
    'icon' => 'phosphor-list-checks',
])

@php
    $total = max(0, (int) $total);
    $done = min(max(0, (int) $done), $total);
    $percent = $total > 0 ? (int) round($done * 100 / $total) : 0;
    $name = $done.' of '.$total.' done';
@endphp

<div {{ $attributes->class(['flex flex-col gap-2 rounded-lg bg-muted p-2.5']) }}>
    <div class="flex items-center justify-between gap-3 text-xs">
        <span class="inline-flex items-center gap-1.5 font-mono font-medium tabular-nums">
            <x-icon :name="$icon" class="size-3.5 shrink-0 text-icon-subtle" aria-hidden="true" />
            {{ $done }}/{{ $total }}
        </span>
        <span class="font-normal text-subtle">{{ $label ?? $percent.'% complete' }}</span>
    </div>
    @if ($total > 0 && $total <= 12)
        <x-strux::progress variant="steps" :value="$done" :max="$total" :aria-label="$name" />
    @else
        <x-strux::progress variant="bar" :percentage="$percent" :aria-label="$name" />
    @endif
</div>
