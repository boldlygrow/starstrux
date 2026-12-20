{{--
    <x-strux::kanban.toolbar> — The row above a board: a view switch and filters
    at the start, group-by and search at the end. Wraps onto a second line
    when the board is narrow.

    Slots
        default  the start of the row (.view-switch, .filter buttons)
        end      the end of the row (a group-by .filter, .search)       optional

    Notes
        Attributes merge onto the row.

    Examples
        <x-strux::kanban.toolbar>
            <x-strux::kanban.view-switch>
                <x-strux::kanban.view-switch-item icon="phosphor-kanban" active>Board</x-strux::kanban.view-switch-item>
                <x-strux::kanban.view-switch-item icon="phosphor-list" href="/requests">List</x-strux::kanban.view-switch-item>
            </x-strux::kanban.view-switch>
            <x-strux::kanban.filter icon="phosphor-user" label="Assignee" />
            <x-slot:end>
                <x-strux::kanban.search placeholder="Search requests" />
            </x-slot:end>
        </x-strux::kanban.toolbar>
--}}
<div {{ $attributes->class(['flex flex-wrap items-center justify-between gap-x-4 gap-y-2']) }}>
    <div class="flex flex-wrap items-center gap-2">
        {{ $slot }}
    </div>
    @isset($end)
        <div class="flex flex-wrap items-center gap-2">
            {{ $end }}
        </div>
    @endisset
</div>
