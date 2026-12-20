{{--
    <x-strux::member-list.status> — A member's status as a quiet label with a
    dot: Active in the success tone, Inactive in the neutral one.

    Props
        variant    'active' | 'inactive' (anything else reads as inactive)    'inactive'

    Slots
        default    the status word

    Notes
        Renders <x-strux::badge variant="plain" dot> with tone="success" or
        tone="neutral"; attributes go on the badge. The dot is decorative,
        so the word carries the status: never leave the slot empty.

    Examples
        <x-strux::member-list.status variant="active">Active</x-strux::member-list.status>
        <x-strux::member-list.status>Inactive</x-strux::member-list.status>
--}}
@props([
    'variant' => 'inactive',
])

<x-strux::badge
    variant="plain"
    :tone="$variant === 'active' ? 'success' : 'neutral'"
    dot
    :attributes="$attributes"
>{{ $slot }}</x-strux::badge>
