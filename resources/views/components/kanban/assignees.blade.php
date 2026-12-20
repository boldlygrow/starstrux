{{--
    <x-strux::kanban.assignees> — Who a card is assigned to: round avatars
    overlapping in a row, with a "+N" pill once there are more than `max`.

    Props
        people   array — each ['name' => string, 'initials' => string,
                 'src' => string|null]                                  []
        max      int — avatars shown before the "+N" pill               3
        ring     ring colour cutting each avatar from the next; match
                 the surface the row sits on                            'ring-card'

    Notes
        Renders nothing for an empty list. One person past `max` still gets
        an avatar (a "+1" pill would take the same room). For screen readers
        the row is one image named "Assigned to Dana Ruiz, Jeff Martin",
        every name included, even those behind "+N"; each avatar shows its
        name as a hover title. The avatars are <x-strux::avatar size="xs">
        circles: square tiles stay the rule elsewhere (<x-strux::avatar-group>),
        but circles keep an overlapping row readable at 24px.

    Examples
        <x-strux::kanban.assignees :people="[
            ['name' => 'Dana Ruiz', 'initials' => 'DR'],
            ['name' => 'Jeff Martin', 'initials' => 'JM'],
        ]" />
        <x-strux::kanban.assignees :people="$run->people" :max="2" />
--}}
@props([
    'people' => [],
    'max' => 3,
    'ring' => 'ring-card',
])

@php
    $people = array_values($people);
    $total = count($people);
    $shown = $total > $max + 1 ? array_slice($people, 0, (int) $max) : $people;
    $more = $total - count($shown);
    $everyone = implode(', ', array_map(fn ($person) => $person['name'] ?? '', $people));
@endphp

@if ($total > 0)
    <span role="img" aria-label="Assigned to {{ $everyone }}" {{ $attributes->class(['inline-flex shrink-0 items-center -space-x-1.5']) }}>
        @foreach ($shown as $person)
            <x-strux::avatar shape="circle" size="xs" :src="$person['src'] ?? null" :initials="$person['initials'] ?? ''"
                title="{{ $person['name'] ?? '' }}" aria-hidden="true" class="rounded-full ring-2 {{ $ring }}" />
        @endforeach
        @if ($more > 0)
            <span aria-hidden="true" class="inline-flex h-6 min-w-6 items-center justify-center rounded-full bg-surface px-1 text-xs font-semibold text-surface-foreground tabular-nums ring-2 {{ $ring }}">+{{ $more }}</span>
        @endif
    </span>
@endif
