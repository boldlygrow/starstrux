{{--
    <x-strux::kanban.date> — A date on a card: YYYY-MM-DD in the mono face,
    with the full "YYYY-MM-DD HH:MM UTC" in a tooltip. A due date turns amber
    on the day and red once it has passed.

    Props
        at     DateTimeInterface|string — shown in UTC; a string without an
               offset is read in the app's timezone                     required
        due    bool — it is a due date: work out today and overdue (UTC)  false
        state  'overdue' | 'today' | null — set the state yourself      null
        icon   icon name|null — in place of the state's icon             null
        hint   string|null — starts the tooltip ("Started", "Deadline")  null

    Notes
        The tooltip reads "Overdue · due …", "Due today · …", "{hint} …" or,
        for a due date, "Due …", then the UTC time. The day sits in a <time>
        element with the UTC moment as its datetime, and an overdue or
        today date adds the state in words for screen readers, so it never
        rests on colour. Attributes merge onto the date (inside the tooltip).

    Examples
        <x-strux::kanban.date at="2026-10-20" due />
        <x-strux::kanban.date :at="$run->started_at" hint="Started" icon="phosphor-play" />
--}}
@props([
    'at',
    'due' => false,
    'state' => null,
    'icon' => null,
    'hint' => null,
])

@php
    $utc = new \DateTimeZone('UTC');
    $when = $at instanceof \DateTimeInterface
        ? \DateTimeImmutable::createFromInterface($at)->setTimezone($utc)
        : (new \DateTimeImmutable((string) $at))->setTimezone($utc);
    $day = $when->format('Y-m-d');

    if ($due && $state === null) {
        $today = (new \DateTimeImmutable('now', $utc))->format('Y-m-d');
        $state = match (true) {
            $day < $today => 'overdue',
            $day === $today => 'today',
            default => null,
        };
    }

    $lead = match (true) {
        $state === 'overdue' => 'Overdue · due ',
        $state === 'today' => 'Due today · ',
        filled($hint) => $hint.' ',
        (bool) $due => 'Due ',
        default => '',
    };
    $tip = $lead.$when->format('Y-m-d H:i').' UTC';

    $glyph = $icon ?? match ($state) {
        'overdue' => 'phosphor-warning-circle',
        'today' => 'phosphor-clock',
        default => 'phosphor-calendar-blank',
    };
@endphp

<x-strux::tooltip :text="$tip" class="relative">
    <span {{ $attributes->class([
        'inline-flex items-center gap-1 text-xs',
        'font-medium text-red-700 dark:text-red-300' => $state === 'overdue',
        'font-medium text-amber-700 dark:text-amber-300' => $state === 'today',
    ]) }}>
        <x-icon :name="$glyph" class="size-3.5 shrink-0" aria-hidden="true" />
        <time datetime="{{ $when->format('Y-m-d\TH:i\Z') }}" class="font-mono">{{ $day }}</time>
        @if ($state === 'overdue')
            <span class="sr-only">, overdue</span>
        @elseif ($state === 'today')
            <span class="sr-only">, due today</span>
        @endif
    </span>
</x-strux::tooltip>
