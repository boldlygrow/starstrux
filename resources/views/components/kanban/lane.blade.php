{{--
    <x-strux::kanban.lane> — A swimlane: a header naming who or what the lane
    groups, over a row of .column elements. Use it in <x-strux::kanban lanes>,
    and pass :headless="! $loop->first" to the columns of later lanes so the
    column headers show once.

    Props
        title      string                                               required
        count      int|null — cards in the lane                         null
        initials   string|null — a person's lane: their round avatar    null
        icon       icon name|null — or a glyph                          null
        collapsed  bool — the header only                               false
        toggle     string|null — Livewire action that collapses or
                   expands the lane                                     null

    Notes
        The caret button carries aria-expanded and "Collapse {title}" or
        "Expand {title}". The title takes the column titles' level; the
        avatar and the glyph are decorative. Attributes merge onto the
        <section>.

    Examples
        <x-strux::kanban.lane title="Dana Ruiz" initials="DR" :count="6" toggle="toggleLane('dana')">
            <x-strux::kanban.column key="todo" title="To Do" />
            <x-strux::kanban.column key="done" title="Done" />
        </x-strux::kanban.lane>

        <x-strux::kanban.lane title="Unassigned" icon="phosphor-user-circle-dashed" :count="2" collapsed toggle="toggleLane('none')" />
--}}
@aware(['level' => null])
@props([
    'level' => null,
    'title',
    'count' => null,
    'initials' => null,
    'icon' => null,
    'collapsed' => false,
    'toggle' => null,
])

@php
    $heading = 'h'.(filter_var($level, FILTER_VALIDATE_INT, ['options' => ['min_range' => 2, 'max_range' => 5]]) ?: 2);
@endphp

<section aria-label="{{ $title }}" {{ $attributes->class(['flex flex-col gap-3']) }}>
    <header class="flex items-center gap-2 border-b border-base pb-2">
        <button type="button" class="kanban-icon-btn" aria-expanded="{{ $collapsed ? 'false' : 'true' }}"
            aria-label="{{ $collapsed ? 'Expand' : 'Collapse' }} {{ $title }}"
            @if (filled($toggle)) wire:click="{{ $toggle }}" @endif>
            <x-icon name="phosphor-caret-down" class="size-4 transition-transform {{ $collapsed ? '-rotate-90' : '' }}" aria-hidden="true" />
        </button>
        @if (filled($initials))
            <x-strux::avatar shape="circle" size="xs" :initials="$initials" aria-hidden="true" />
        @elseif (filled($icon))
            <x-icon :name="$icon" class="size-4 shrink-0 text-icon-subtle" aria-hidden="true" />
        @endif
        <{{ $heading }} class="text-sm font-semibold">{{ $title }}</{{ $heading }}>
        @if (filled($count))
            <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-surface px-1.5 text-xs font-semibold text-surface-foreground tabular-nums">{{ $count }}</span>
        @endif
    </header>

    @unless ($collapsed)
        <div class="flex items-start gap-4">
            {{ $slot }}
        </div>
    @endunless
</section>
