{{--
    <x-strux::team-table.filters> — A segmented group of
    <x-strux::team-table.filter> options ("All", "Archived") on a quiet well.

    Props
        label    string — the group's accessible name (aria-label)           'Filters'

    Slots
        default  <x-strux::team-table.filter> options                        required

    Notes
        A role="group" labelled by `label`; an aria-label or role you pass
        wins. The options are buttons (aria-pressed) or links
        (aria-current), not tabs: for panels that switch in the page, use
        <x-strux::tabs>.

        It filters, it doesn't navigate on its own: the current option comes
        from the server, through links or Livewire clicks that re-render the
        table.

    Examples
        <x-strux::team-table.filters label="Filter Teams">
            <x-strux::team-table.filter active wire:click="filter('all')">All</x-strux::team-table.filter>
            <x-strux::team-table.filter wire:click="filter('archived')">Archived</x-strux::team-table.filter>
        </x-strux::team-table.filters>

        <x-strux::team-table.filters>
            <x-strux::team-table.filter href="?state=open" active :count="12">Open</x-strux::team-table.filter>
            <x-strux::team-table.filter href="?state=archived" :count="3">Archived</x-strux::team-table.filter>
        </x-strux::team-table.filters>
--}}
@props([
    'label' => 'Filters',
])

<div
    data-slot="team-table-filters"
    {{ $attributes->merge(['role' => 'group', 'aria-label' => $label])->class(['inline-flex items-center gap-0.5 rounded-lg bg-muted p-1']) }}
>
    {{ $slot }}
</div>
