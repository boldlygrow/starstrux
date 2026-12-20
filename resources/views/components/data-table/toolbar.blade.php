{{--
    <x-strux::data-table.toolbar> — The row above a <x-strux::data-table>:
    search at the start, filters and view options at the end.

    Slots
        default     the start, usually <x-strux::data-table.search>            required
        actions     the end: <x-strux::data-table.filter-dropdown>,            optional
                    <x-strux::dropdown>, <x-strux::button>

    Notes
        Goes in the data table's `toolbar` slot, which separates it from the
        table with a hairline. The search takes up to 20rem; the actions keep
        to the end and wrap under the search when the row is narrow.
        $attributes merge onto the row.

    Examples
        <x-strux::data-table.toolbar>
            <x-strux::data-table.search name="q" placeholder="Search tenants" />

            <x-slot:actions>
                <x-strux::data-table.filter-dropdown label="Plan" :count="1">
                    <x-strux::checkbox name="plan[]" value="team" label="Team" checked />
                    <x-strux::checkbox name="plan[]" value="enterprise" label="Enterprise" />
                </x-strux::data-table.filter-dropdown>

                <x-strux::button variant="secondary-outline" size="sm" prefix-icon="phosphor-download-simple" text="Export CSV" />
            </x-slot:actions>
        </x-strux::data-table.toolbar>
--}}
<div {{ $attributes->class(['flex flex-wrap items-center gap-3']) }}>
    <div class="w-full sm:w-80">{{ $slot }}</div>

    @isset($actions)
        <div class="ms-auto flex flex-wrap items-center gap-2">{{ $actions }}</div>
    @endisset
</div>
