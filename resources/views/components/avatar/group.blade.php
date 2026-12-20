{{--
    <x-strux::avatar.group> — Stacked or gapped row of <x-strux::avatar> instances.

    Renders children in a flex container. Stacked mode overlaps each avatar
    with the previous and adds a same-as-surface ring so the avatars cut
    visibly against the surrounding background. Use `surface` to control
    which ring color paints between avatars (defaults to `ring-card`, matching
    the most common host surface).

    Props
        stacked    bool — overlap avatars vs space them with a gap            true
        surface    Tailwind ring color class for the cut-out between avatars  'ring-card'

    Notes
        Callers control trimming and any "+N more" pill themselves — pass an
        extra <x-strux::avatar initials="+5"> as the trailing child. The `max` count
        is therefore not a prop; the component is purely visual.

    Examples
        // Stacked, three users
        <x-strux::avatar.group>
            <x-strux::avatar initials="JM" size="sm" />
            <x-strux::avatar initials="AC" size="sm" />
            <x-strux::avatar initials="SR" size="sm" />
        </x-strux::avatar.group>

        // With trailing "+2 more"
        <x-strux::avatar.group>
            <x-strux::avatar initials="JM" size="sm" />
            <x-strux::avatar initials="AC" size="sm" />
            <x-strux::avatar initials="+2" size="sm" />
        </x-strux::avatar.group>

        // Stacked over a layer-colored surface
        <x-strux::avatar.group surface="ring-layer">…</x-strux::avatar.group>

        // Spaced (non-overlapping)
        <x-strux::avatar.group :stacked="false">…</x-strux::avatar.group>
--}}
@props([
    'stacked' => true,
    'surface' => 'ring-card',
])

<div {{ $attributes->class([
    'flex items-center',
    '-space-x-2 [&>*]:ring-2 [&>*]:'.$surface => $stacked,
    'gap-1' => ! $stacked,
]) }}>
    {{ $slot }}
</div>
