{{--
    <x-strux::member-list.table-row> — One person in an
    <x-strux::member-list.table>: avatar and name, role, email, last
    activity and status, in the table's column order.

    Props
        name             string — the person's name                           required
        email            string                                               null
        avatar           string — avatar image URL                            null
        initials         string — letters for the avatar when there's no      null
                         image; taken from the first two words of `name`
                         when empty
        role             string — e.g. "Admin", "Can edit"                    null
        lastActivity     string — e.g. "Today", "2026-11-30"                  null
        status           string — the status word                             null
        statusVariant    'active' | 'inactive' — the status label's tone      'inactive'

    Slots
        status    the status cell's content, replacing the `status` label

    Notes
        The status renders as <x-strux::member-list.status>. A role, email
        or last activity that's missing shows an em dash, so an empty cell
        reads as "none" rather than a gap.

        Cells don't wrap: on a narrow screen the table scrolls sideways.
        The avatar is a circle hidden from screen readers; the name beside
        it says who it is. Attributes go on the <tr>.

    Examples
        <x-strux::member-list.table-row name="Dana Whitfield" avatar="/img/people/dana.jpg" role="Admin" email="dana@northwind.example" last-activity="Today" status="Active" status-variant="active" />

        <x-strux::member-list.table-row name="Owen Clarke" role="Can view" email="owen@northwind.example" last-activity="6 days ago" status="Inactive" />

        // A custom status cell
        <x-strux::member-list.table-row name="Mei Tanaka" role="Can edit" email="mei@northwind.example" last-activity="2026-10-14">
            <x-slot:status>
                <x-strux::badge variant="plain" tone="warning" dot>Suspended</x-strux::badge>
            </x-slot:status>
        </x-strux::member-list.table-row>
--}}
@props([
    'name',
    'email' => null,
    'avatar' => null,
    'initials' => null,
    'role' => null,
    'lastActivity' => null,
    'status' => null,
    'statusVariant' => 'inactive',
])

@php
    $letters = $initials ?? \Illuminate\Support\Str::of($name)
        ->squish()
        ->explode(' ')
        ->take(2)
        ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');

    $cell = 'whitespace-nowrap px-3 py-2 text-sm first:ps-0 last:pe-0';
@endphp

<tr {{ $attributes }}>
    <td class="{{ $cell }}">
        <span class="flex items-center gap-x-3">
            <x-strux::avatar shape="circle" size="sm" :src="$avatar" :initials="$letters" aria-hidden="true" />
            <span class="font-medium text-default">{{ $name }}</span>
        </span>
    </td>
    <td class="{{ $cell }} text-default">{{ filled($role) ? $role : '—' }}</td>
    <td class="{{ $cell }} font-normal text-subtle">{{ filled($email) ? $email : '—' }}</td>
    <td class="{{ $cell }} font-normal text-subtle">{{ filled($lastActivity) ? $lastActivity : '—' }}</td>
    <td class="{{ $cell }}">
        {{-- A named `status` slot replaces the prop of the same name in $status. --}}
        @if ($status instanceof \Illuminate\View\ComponentSlot)
            {{ $status }}
        @elseif (filled($status))
            <x-strux::member-list.status :variant="$statusVariant">{{ $status }}</x-strux::member-list.status>
        @endif
    </td>
</tr>
