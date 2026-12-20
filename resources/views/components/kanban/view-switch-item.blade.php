{{--
    <x-strux::kanban.view-switch-item> — One view in a .view-switch.

    Props
        href    string — the view's URL                                 '#'
        icon    icon name|null                                          null
        active  bool — the current view: tinted, aria-current="page"    false
        as      'a' | 'button' — a button for a Livewire switch          'a'

    Slots
        default  the view's name

    Notes
        The current view takes the accent tint, the other views the
        secondary text colour. A button gets type="button". Attributes merge
        onto the link or button (wire:click, wire:navigate).

    Examples
        <x-strux::kanban.view-switch-item icon="phosphor-kanban" active>Board</x-strux::kanban.view-switch-item>
        <x-strux::kanban.view-switch-item icon="phosphor-list" as="button" wire:click="$set('view', 'list')">List</x-strux::kanban.view-switch-item>
--}}
@props([
    'href' => '#',
    'icon' => null,
    'active' => false,
    'as' => 'a',
])

@php
    $element = $as === 'button' ? 'button' : 'a';
@endphp

<{{ $element }} @if ($element === 'a') href="{{ $href }}" @else type="button" @endif @if ($active) aria-current="page" @endif
    {{ $attributes->class([
        'inline-flex h-7 items-center gap-1.5 rounded-md px-2.5 text-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control',
        'bg-primary/10 font-medium text-primary-700 dark:bg-primary/18 dark:text-primary-200' => $active,
        'font-normal text-subtle hover:bg-muted hover:text-default' => ! $active,
    ]) }}>
    @if (filled($icon))
        <x-icon :name="$icon" class="size-4 shrink-0" aria-hidden="true" />
    @endif
    {{ $slot }}
</{{ $element }}>
