{{--
    <x-strux::member-list.page> — A members card for an account page: a
    title and description, a search field with actions beside it, an
    optional row of count tiles, then the members themselves.

    Built on <x-strux::card>. The members go in the default slot, usually an
    <x-strux::member-list.table> (or an <x-strux::member-list>).

    Props
        title                string — the card's heading                      'Members'
        description          string — one line under the heading              null
        searchName           string — the search field's name                 'search'
        searchPlaceholder    string — the search field's placeholder, also    'Search by name or email'
                             its accessible name

    Slots
        default    the members: <x-strux::member-list.table> or
                   <x-strux::member-list>
        search     a search control replacing the default <x-strux::input>
        actions    buttons beside the search (Export CSV, Invite)
        stats      <x-strux::member-list.stat> tiles, laid out one to four
                   across

    Notes
        The heading is an <h1> (<x-strux::card.title as="h1">): the card is
        meant to be the page's main content. Don't put it under another
        <h1>.

        The search area is a search landmark (role="search"). The default
        field is <x-strux::input type="search"> with a magnifying-glass
        icon; for Livewire filtering pass your own in the `search` slot,
        bound with wire:model.live.debounce.

    Examples
        <x-strux::member-list.page description="People in this workspace and what they can change.">
            <x-slot:actions>
                <x-strux::button text="Export CSV" variant="secondary-outline" size="sm" prefixIcon="phosphor-download-simple" />
                <x-strux::button text="Invite" size="sm" data-strux-open="invite-members" aria-haspopup="dialog" />
            </x-slot:actions>

            <x-slot:stats>
                <x-strux::member-list.stat count="1" label="Admins" />
                <x-strux::member-list.stat count="5" label="Members" />
                <x-strux::member-list.stat count="2" label="Limited Access" tooltip="Limited access members only see the projects shared with them." />
                <x-strux::member-list.stat count="0" label="Pending Invites" />
            </x-slot:stats>

            <x-strux::member-list.table>
                <x-strux::member-list.table-row name="Dana Whitfield" avatar="/img/people/dana.jpg" role="Admin" email="dana@northwind.example" last-activity="Today" status="Active" status-variant="active" />
                <x-strux::member-list.table-row name="Ravi Menon" role="Can view" email="ravi@northwind.example" last-activity="2 days ago" status="Inactive" />
            </x-strux::member-list.table>
        </x-strux::member-list.page>

        // Search bound to Livewire
        <x-strux::member-list.page>
            <x-slot:search>
                <x-strux::input name="query" type="search" icon="phosphor-magnifying-glass" placeholder="Search by name or email" aria-label="Search by name or email" wire:model.live.debounce.300ms="query" />
            </x-slot:search>

            <x-strux::member-list.table>...</x-strux::member-list.table>
        </x-strux::member-list.page>
--}}
@props([
    'title' => 'Members',
    'description' => null,
    'searchName' => 'search',
    'searchPlaceholder' => 'Search by name or email',
])

<x-strux::card :attributes="$attributes">
    <x-strux::card.header>
        <x-strux::card.title as="h1">{{ $title }}</x-strux::card.title>
        @if (filled($description))
            <x-strux::card.description>{{ $description }}</x-strux::card.description>
        @endif
    </x-strux::card.header>

    <x-strux::card.body class="flex flex-col gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <div role="search" class="min-w-0 flex-1 sm:max-w-sm">
                @isset($search)
                    {{ $search }}
                @else
                    <x-strux::input
                        :name="$searchName"
                        type="search"
                        :placeholder="$searchPlaceholder"
                        icon="phosphor-magnifying-glass"
                        :aria-label="$searchPlaceholder"
                    />
                @endisset
            </div>

            @isset($actions)
                <div class="ms-auto flex flex-wrap items-center gap-2">
                    {{ $actions }}
                </div>
            @endisset
        </div>

        @isset($stats)
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                {{ $stats }}
            </div>
        @endisset

        {{ $slot }}
    </x-strux::card.body>
</x-strux::card>
