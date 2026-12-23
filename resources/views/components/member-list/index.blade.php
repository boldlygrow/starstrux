{{--
    <x-strux::member-list> — A short list of the people in a workspace, each
    with a role or an action: the list in an invite dialog, or a members
    panel on a settings page.

    An optional header (a title, a description, actions such as Invite)
    sits above <x-strux::member-list.item> rows, with a hairline between
    rows.

    Props
        title          string — a short label for the group                   null
        description    string — one line under the title                      null

    Slots
        default        <x-strux::member-list.item> rows
        actions        controls at the header's end (Invite, a filter)

    Subcomponents
        <x-strux::member-list.item>          A person: avatar, name, email, a role or control.
        <x-strux::member-list.role-select>   A compact role picker for a row (the select).
        <x-strux::member-list.status>        An Active / Inactive status label.
        <x-strux::member-list.stat>          A count tile: how many people have a role.
        <x-strux::member-list.table>         A members table, with its column headers.
        <x-strux::member-list.table-row>     One person in that table.
        <x-strux::member-list.page>          A members card: title, search, actions, stats, table.

    Notes
        Inside <x-strux::modal.body>, pass the body's `#id` as `viewport` to
        each row's <x-strux::member-list.role-select>, so its options stay
        inside the scrolling body.

    Examples
        <x-strux::member-list title="Redshirt Systems">
            <x-strux::member-list.item name="Dana Ruiz" email="dana.ruiz@redshirt.example" avatar="/img/people/dana.jpg" meta="(you)">
                <x-strux::member-list.role-select name="roles[dana]" value="Admin" />
            </x-strux::member-list.item>
            <x-strux::member-list.item name="Ravi Menon" email="ravi.menon@redshirt.example">
                <x-strux::member-list.role-select name="roles[ravi]" value="Can view" />
            </x-strux::member-list.item>
        </x-strux::member-list>

        // A header with an Invite action, and roles as text
        <x-strux::member-list title="Workspace Members" description="People who can open this workspace.">
            <x-slot:actions>
                <x-strux::button text="Invite" size="sm" data-strux-open="invite-members" aria-haspopup="dialog" />
            </x-slot:actions>
            <x-strux::member-list.item name="Mei Tanaka" email="mei@northwind.example" avatar="/img/people/mei.jpg" role="Can edit" />
            <x-strux::member-list.item name="Owen Clarke" email="owen@northwind.example" role="Can view" />
        </x-strux::member-list>
--}}
@props([
    'title' => null,
    'description' => null,
])

<div {{ $attributes }}>
    @if (filled($title) || filled($description) || isset($actions))
        <div class="flex items-start justify-between gap-x-4 pb-3">
            <div class="min-w-0">
                @if (filled($title))
                    <p class="text-sm font-medium text-default">{{ $title }}</p>
                @endif
                @if (filled($description))
                    <p class="text-sm font-normal text-subtle">{{ $description }}</p>
                @endif
            </div>

            @isset($actions)
                <div class="flex shrink-0 items-center gap-2">
                    {{ $actions }}
                </div>
            @endisset
        </div>
    @endif

    <div class="divide-y divide-subtle">
        {{ $slot }}
    </div>
</div>
