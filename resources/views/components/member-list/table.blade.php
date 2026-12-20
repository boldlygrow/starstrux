{{--
    <x-strux::member-list.table> — A table of a workspace's members: column
    headers, then one <x-strux::member-list.table-row> per person.

    Built on <x-strux::tables>, so it scrolls sideways inside its container
    when the columns don't fit.

    Props
        columns    array — the column headers, in the rows' cell order        ['Member', 'Role', 'Email', 'Last activity', 'Status']

    Slots
        default    <x-strux::member-list.table-row> rows (the <tbody>)

    Notes
        Rows always render their cells as member, role, email, last
        activity, status. Rename the headers with `columns`, but keep that
        order so each header sits over its cells.

        Every header is a <th scope="col">. Attributes go on the <table>:
        name it with aria-label or aria-labelledby (pointing at the heading
        above it).

    Examples
        <x-strux::member-list.table aria-label="Workspace members">
            <x-strux::member-list.table-row name="Dana Whitfield" avatar="/img/people/dana.jpg" role="Admin" email="dana@northwind.example" last-activity="Today" status="Active" status-variant="active" />
            <x-strux::member-list.table-row name="Ravi Menon" role="Can view" email="ravi@northwind.example" last-activity="2 days ago" status="Inactive" />
        </x-strux::member-list.table>

        <x-strux::member-list.table :columns="['Person', 'Access', 'Email', 'Last Seen', 'State']">
            ...
        </x-strux::member-list.table>
--}}
@props([
    'columns' => ['Member', 'Role', 'Email', 'Last activity', 'Status'],
])

<x-strux::tables :attributes="$attributes">
    <thead>
        <tr>
            @foreach ($columns as $column)
                <th scope="col" class="eyebrow whitespace-nowrap px-3 py-2 text-start text-xs first:ps-0 last:pe-0">{{ $column }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody class="divide-y divide-subtle">
        {{ $slot }}
    </tbody>
</x-strux::tables>
