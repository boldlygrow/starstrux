{{--
    <x-strux::kanban.priority> — A card's priority as three rising bars: low
    lights one, normal two, high all three; urgent lights all three in red.

    Props
        level  'urgent' | 'high' | 'normal' | 'low' | 'none'; anything
               else reads as normal                                     'normal'
        label  bool — show the level's name after the bars (in a chip);
               otherwise the name is there for screen readers only       false

    Notes
        The bars are decorative; the name ("Priority: High", or the visible
        label) carries the level, so it never rests on colour or bar count
        alone. Unlit bars are the strong line colour; lit bars take the text
        colour, so inside a toned .chip they follow the chip. Attributes merge
        onto the root.

    Examples
        <x-strux::kanban.priority level="high" />
        <x-strux::kanban.chip><x-strux::kanban.priority level="urgent" label /></x-strux::kanban.chip>
--}}
@props([
    'level' => 'normal',
    'label' => false,
])

@php
    $lit = ['urgent' => 3, 'high' => 3, 'normal' => 2, 'low' => 1, 'none' => 0];
    $level = is_string($level) && isset($lit[$level]) ? $level : 'normal';
    $name = $level === 'none' ? 'No priority' : ucfirst($level);
@endphp

<span {{ $attributes->class([
    'inline-flex items-center gap-1.5 text-xs font-medium',
    'text-red-700 dark:text-red-300' => $level === 'urgent',
]) }}>
    <span class="inline-flex h-3 items-end gap-0.5" aria-hidden="true">
        @foreach (['h-1', 'h-2', 'h-3'] as $step => $height)
            <span @class([
                'w-1 rounded-xs',
                $height,
                'bg-current' => $step < $lit[$level],
                'bg-(--border-strong)' => $step >= $lit[$level],
            ])></span>
        @endforeach
    </span>
    @if ($label)
        <span>{{ $name }}</span>
    @else
        <span class="sr-only">Priority: {{ $name }}</span>
    @endif
</span>
