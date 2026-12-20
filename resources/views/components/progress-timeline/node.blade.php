{{--
    <x-strux::progress-timeline.node> — The status circle for a step (lg, 28px)
    or a sub-step (sm, 24px). Used by .step and .substep; not usually called
    directly.

    Props
        status    'complete' | 'current' | 'failed' | 'pending'     'pending'
        size      'lg' | 'sm'                                       'lg'
        progress  int 0–100 | null — current only: draws a live ring
                  filled to this percentage instead of the icon      null
        icon      icon name — current only: the glyph in the ring    'phosphor-caret-right-bold'
--}}
@props([
    'status' => 'pending',
    'size' => 'lg',
    'progress' => null,
    'icon' => 'phosphor-caret-right-bold',
])

@php
    $lg = $size !== 'sm';
    $box = $lg ? 'size-7' : 'size-6';
    $edge = $lg ? 'border-2' : 'border-[1.5px]';
    $glyph = $lg ? 'size-4' : 'size-3.5';
    $mark = $lg ? 'size-3.5' : 'size-3';
    $pct = is_numeric($progress) ? max(0, min(100, (int) $progress)) : null;
    $srText = match ($status) {
        'complete' => 'Completed',
        'current' => $pct === null ? 'In progress' : "In progress, {$pct}%",
        'failed' => 'Failed',
        default => 'Not started',
    };
@endphp

<span {{ $attributes->class(['relative z-10 flex shrink-0 items-center justify-center rounded-full', $box]) }}>
    @if ($status === 'complete')
        <span class="flex size-full items-center justify-center rounded-full {{ $edge }} border-emerald-500 bg-emerald-500/12 text-emerald-700 dark:border-emerald-400 dark:text-emerald-300">
            <x-icon name="phosphor-check-bold" class="{{ $mark }}" aria-hidden="true" />
        </span>
    @elseif ($status === 'failed')
        <span class="flex size-full items-center justify-center rounded-full {{ $edge }} border-red-500 bg-red-500/10 text-red-700 dark:border-red-400 dark:bg-red-400/14 dark:text-red-300">
            <x-icon name="phosphor-x-bold" class="{{ $mark }}" aria-hidden="true" />
        </span>
    @elseif ($status === 'current' && $pct !== null)
        {{-- Live ring: a faint track plus an accent arc filled to $pct, with a centre dot. --}}
        <svg class="absolute inset-0 size-full -rotate-90 text-primary" viewBox="0 0 40 40" aria-hidden="true">
            <circle cx="20" cy="20" r="17" fill="none" stroke="currentColor" stroke-opacity="0.2" stroke-width="{{ $lg ? 4 : 5 }}" />
            <circle cx="20" cy="20" r="17" fill="none" stroke="currentColor" stroke-width="{{ $lg ? 4 : 5 }}" stroke-linecap="round"
                pathLength="100" stroke-dasharray="{{ max($pct, 1) }} 100" />
        </svg>
        <span class="{{ $lg ? 'size-2' : 'size-1.5' }} rounded-full bg-primary" aria-hidden="true"></span>
    @elseif ($status === 'current')
        <span class="flex size-full items-center justify-center rounded-full {{ $edge }} border-primary bg-primary/10 text-primary-700 dark:bg-primary/18 dark:text-primary-200">
            <x-icon :name="$icon" class="{{ $glyph }}" aria-hidden="true" />
        </span>
    @else
        <span class="size-full rounded-full {{ $edge }} border-dashed border-foreground/25 dark:border-line-2"></span>
    @endif
    <span class="sr-only">{{ $srText }}</span>
</span>
