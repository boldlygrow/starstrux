{{--
    <x-strux::kanban.view-switch> — Links between views of the same work (Board,
    List, Overview) as one outlined group, with the current view tinted.

    Props
        label  string — the navigation's accessible name                'Views'

    Slots
        default  <x-strux::kanban.view-switch-item> links

    Notes
        A <nav> 32px tall, level with .filter and .search. Attributes merge
        onto the <nav>.

    Examples
        <x-strux::kanban.view-switch>
            <x-strux::kanban.view-switch-item icon="phosphor-kanban" active>Board</x-strux::kanban.view-switch-item>
            <x-strux::kanban.view-switch-item icon="phosphor-list" href="/requests">List</x-strux::kanban.view-switch-item>
        </x-strux::kanban.view-switch>
--}}
@props([
    'label' => 'Views',
])

<nav aria-label="{{ $label }}" {{ $attributes->class(['inline-flex h-8 items-center gap-0.5 rounded-lg border border-base bg-base p-px shadow-2xs']) }}>
    {{ $slot }}
</nav>
