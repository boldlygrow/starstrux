{{--
    <x-strux::activity-timeline.event> — A compact system event in a
    <x-strux::activity-timeline>: a 20px node and one line of text, with the time
    lined up with the full entries' times. For routine changes (priority,
    assignment, a rule matched) that should not compete with the full entries.

    Props
        icon      icon name — the node glyph                          'phosphor-dot-outline'
        tone      'neutral' | 'primary' | 'info' | 'success'          'neutral'
                  | 'warning' | 'danger' — the glyph colour
        at        DateTimeInterface|string|null — when, shown in UTC   null
        time      string|null — shown instead of `at`'s format        null
        datetime  string|null — <time datetime>; derived from `at`    null

    Slot
        The line itself. Wrap the changed value in <strong> to pick it out:
        Priority changed to <strong>Urgent</strong>
--}}
@props([
    'icon' => 'phosphor-dot-outline',
    'tone' => 'neutral',
    'at' => null,
    'time' => null,
    'datetime' => null,
])

@php
    $ink = match ($tone) {
        'primary' => 'text-primary-700 dark:text-primary-200',
        'info' => 'text-sky-700 dark:text-sky-300',
        'success' => 'text-emerald-700 dark:text-emerald-300',
        'warning' => 'text-amber-700 dark:text-amber-300',
        'danger' => 'text-red-700 dark:text-red-300',
        default => 'text-foreground',
    };
@endphp

<li {{ $attributes->class(['group/atl relative col-span-full grid grid-cols-subgrid pb-5 last:pb-0']) }}>
    <span aria-hidden="true" class="absolute start-[1.1875rem] top-6 bottom-1 w-px -translate-x-1/2 bg-line-2 group-last/atl:hidden"></span>

    <span class="relative z-10 flex size-5 items-center justify-center justify-self-center rounded-full bg-card ring-1 ring-line-2 {{ $ink }}" aria-hidden="true">
        <x-icon :name="$icon" class="size-3" />
    </span>

    <div class="flex min-w-0 items-baseline justify-between gap-x-4 gap-y-0.5 @max-lg:flex-col">
        <p class="text-sm font-normal [&_strong]:font-semibold">{{ $slot }}</p>
        <x-strux::activity-timeline.time :at="$at" :time="$time" :datetime="$datetime" />
    </div>
</li>
