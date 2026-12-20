{{--
    <x-strux::kanban.hidden-item> — One hidden column in .hidden: a row that
    shows the column again.

    Props
        title   string — the column's title                             required
        count   int|null — cards in the column                          null
        icon    icon name — the column's status glyph                   'phosphor-circle'
        action  string|null — Livewire action that shows the column     null

    Notes
        A list item holding a <button type="button">; attributes merge onto
        the button. Screen readers hear "{title} {count} (hidden, show
        column)". An eye appears at the end on hover and focus.

    Examples
        <x-strux::kanban.hidden-item title="Cancelled" :count="14" icon="phosphor-x-circle" action="show('cancelled')" />
--}}
@props([
    'title',
    'count' => null,
    'icon' => 'phosphor-circle',
    'action' => null,
])

<li>
    <button @if (filled($action)) wire:click="{{ $action }}" @endif
        {{ $attributes->merge(['type' => 'button'])->class(['group/show flex w-full items-center gap-2 rounded-lg px-2 py-1.5 text-start text-sm font-normal text-subtle transition-colors hover:bg-muted hover:text-default focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control']) }}>
        <x-icon :name="$icon" class="size-4 shrink-0" aria-hidden="true" />
        <span class="min-w-0 grow truncate">{{ $title }}</span>
        @if (filled($count))
            <span class="text-xs tabular-nums">{{ $count }}</span>
        @endif
        <x-icon name="phosphor-eye" class="size-4 shrink-0 opacity-0 transition-opacity group-hover/show:opacity-100 group-focus-visible/show:opacity-100" aria-hidden="true" />
        <span class="sr-only">(hidden, show column)</span>
    </button>
</li>
