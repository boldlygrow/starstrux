{{--
    <x-strux::progress-timeline.substep> — One sub-step inside a
    <x-strux::progress-timeline.step>: a 24px status node, the title, and an
    optional right-aligned meta (a time, "Retrying · attempt 4").

    Props
        status    'complete' | 'current' | 'failed' | 'pending'     'pending'
        title     string                                            required
        meta      string|null — right-aligned (wraps under the title
                  when the row is narrow); accent while current        null
        progress  int 0–100 | null — current only: live ring         null
        icon      icon name — current only: glyph in the ring       'phosphor-caret-right-bold'
                  (a pointer at what is running now)
--}}
@props([
    'status' => 'pending',
    'title',
    'meta' => null,
    'progress' => null,
    'icon' => 'phosphor-caret-right-bold',
])

<li {{ $attributes->class(['group/ptss relative grid grid-cols-[1.5rem_1fr] gap-x-3']) }} @if ($status === 'current') aria-current="step" @endif>
    <span aria-hidden="true" @class([
        'absolute start-3 top-7 bottom-0.5 -translate-x-1/2 group-last/ptss:hidden',
        'w-px bg-emerald-500/60 dark:bg-emerald-400/50' => $status === 'complete',
        'w-px bg-foreground/25 dark:bg-line-2' => $status !== 'complete',
    ])></span>

    <x-strux::progress-timeline.node :status="$status" size="sm" :progress="$progress" :icon="$icon" />

    <div class="flex min-h-6 flex-wrap items-baseline justify-between gap-x-4 gap-y-0.5 pb-3 group-last/ptss:pb-0">
        <p @class([
            'text-sm',
            'font-semibold' => $status === 'current',
            'font-medium' => in_array($status, ['complete', 'failed'], true),
            'font-medium text-subtle' => $status === 'pending',
        ])>{{ $title }}</p>
        @if (filled($meta))
            <p @class([
                'shrink-0 text-xs',
                'font-medium text-primary-700 dark:text-primary-200' => $status === 'current',
                'font-medium text-red-700 dark:text-red-300' => $status === 'failed',
                'font-normal' => ! in_array($status, ['current', 'failed'], true),
            ])>{{ $meta }}</p>
        @endif
    </div>
</li>
