{{--
    <x-strux::team-table> — A table of teams: each team's name and tags, what
    it does, its members and its actions, with an optional toolbar above and
    a footer below.

    Props
        headings    array — the four column headings, in order: team,          ['Team', 'Description', 'Members', 'Actions']
                    description, members, actions. The actions heading is
                    read to screen readers but not shown
        caption     string — the table's caption, for screen readers only      null

    Slots
        default     <x-strux::team-table.row> rows                             required
        toolbar     above the table; usually <x-strux::team-table.toolbar>
        footer      below the table: a result count, <x-strux::pagination>

    Subcomponents
        <x-strux::team-table.row>       One team: name, tags, description, members, actions.
        <x-strux::team-table.toolbar>   Filters and search at the start, actions at the end.
        <x-strux::team-table.filters>   A segmented group of filters.
        <x-strux::team-table.filter>    One filter: a button, or a link with `href`.

    Notes
        A semantic table: every heading has scope="col", and the table
        scrolls sideways inside its frame instead of widening the page.

        Filtering and paging are the server's (Livewire or plain requests);
        the only script is the dropdown behind each row's menu.

        Attributes go on the root, the column that holds the toolbar, the
        table and the footer, not on the <table>.

    Examples
        <x-strux::team-table caption="Teams you belong to or can join">
            <x-slot:toolbar>
                <x-strux::team-table.toolbar>
                    <x-slot:filters>
                        <x-strux::team-table.filters label="Filter Teams">
                            <x-strux::team-table.filter active>All</x-strux::team-table.filter>
                            <x-strux::team-table.filter>Archived</x-strux::team-table.filter>
                        </x-strux::team-table.filters>
                    </x-slot:filters>

                    <x-strux::button text="Add Team" size="sm" prefixIcon="phosphor-plus" />
                </x-strux::team-table.toolbar>
            </x-slot:toolbar>

            <x-strux::team-table.row
                name="platform"
                href="/teams/platform"
                icon="phosphor-hash"
                :tags="['Infrastructure', 'On call']"
                description="Runs the stations, databases and release pipeline every tenant depends on."
                meta="Updated 2026-11-30"
                :avatars="[
                    ['initials' => 'AH', 'alt' => 'Amanda Harvey'],
                    ['initials' => 'LC', 'alt' => 'Lewis Clarke'],
                    ['initials' => 'OS', 'alt' => 'Ola Svensson'],
                ]"
            >
                <x-slot:actions>
                    <x-strux::button text="Leave Team" variant="secondary-outline" size="sm" />
                </x-slot:actions>
                <x-slot:menu>
                    <x-strux::dropdown.item as="button" icon="phosphor-pencil-simple">Edit Team</x-strux::dropdown.item>
                    <x-strux::dropdown.item as="button" icon="phosphor-archive">Archive Team</x-strux::dropdown.item>
                    <x-strux::dropdown.divider />
                    <x-strux::dropdown.item as="button" icon="phosphor-trash" class="text-destructive">Delete Team</x-strux::dropdown.item>
                </x-slot:menu>
            </x-strux::team-table.row>
        </x-strux::team-table>

        // Custom headings, a search and a footer
        <x-strux::team-table :headings="['Squad', 'Mission', 'People', 'Actions']">
            <x-slot:toolbar>
                <x-strux::team-table.toolbar>
                    <x-slot:search>
                        <x-strux::searchbox name="q" placeholder="e.g. billing" />
                    </x-slot:search>
                    <x-strux::button text="Add Squad" size="sm" prefixIcon="phosphor-plus" />
                </x-strux::team-table.toolbar>
            </x-slot:toolbar>

            <x-strux::team-table.row name="billing" description="Plans, invoices and the payment provider." :avatars="[['initials' => 'MK', 'alt' => 'Mina Kato']]" />

            <x-slot:footer>
                <p class="text-sm font-normal text-subtle">1 squad</p>
            </x-slot:footer>
        </x-strux::team-table>
--}}
@props([
    'headings' => ['Team', 'Description', 'Members', 'Actions'],
    'caption' => null,
])

@php
    $columns = [
        $headings[0] ?? 'Team',
        $headings[1] ?? 'Description',
        $headings[2] ?? 'Members',
    ];
    $actionsHeading = $headings[3] ?? 'Actions';
@endphp

<div data-slot="team-table" {{ $attributes->class(['flex flex-col gap-4']) }}>
    @isset($toolbar)
        {{ $toolbar }}
    @endisset

    {{-- The card surface without the card's padding: the table runs to its edges --}}
    <div class="overflow-x-auto rounded-xl border border-base bg-base text-default shadow-2xs">
        <table class="w-full text-start text-sm">
            @if (filled($caption))
                <caption class="sr-only">{{ $caption }}</caption>
            @endif

            <thead class="border-b border-base">
                <tr>
                    @foreach ($columns as $heading)
                        <th scope="col" class="eyebrow h-9 px-3 text-start align-middle text-xs whitespace-nowrap first:ps-4">{{ $heading }}</th>
                    @endforeach
                    <th scope="col" class="h-9 px-3 pe-4"><span class="sr-only">{{ $actionsHeading }}</span></th>
                </tr>
            </thead>

            <tbody class="divide-y divide-subtle">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    @isset($footer)
        {{ $footer }}
    @endisset
</div>
