{{--
    <x-strux::project-card.meta-row> — One row of a
    <x-strux::project-card.meta>: the label at the start, the value at the
    end. The value is one of three things:
      • text            `value`
      • a person        `value` and `avatar` (or `initials`): a small round
                        avatar before the name
      • any markup      the default slot (a category chip, an avatar group,
                        a badge), which wins over the props

    Props
        label       string — what the row shows ("Due Date")                required
        value       string — the text, or the person's name                 null
        avatar      string — image URL for the person                       null
        initials    string — the person's initials when there's no image    null

    Notes
        Built on <x-strux::describe-sidebar.item>, the house label/value
        row: a <dt>/<dd> pair, so it belongs in a <x-strux::project-card.meta>.
        Long values wrap. The person's avatar is hidden from screen readers,
        since the name beside it says who it is.

        Other attributes merge onto the row.

    Examples
        <x-strux::project-card.meta-row label="Due Date" value="2026-07-12" />

        <x-strux::project-card.meta-row label="Owner" value="Dana Reyes" avatar="/img/dana.jpg" />

        <x-strux::project-card.meta-row label="Team">
            <x-strux::avatar.group surface="ring-card">
                <x-strux::avatar initials="JC" alt="Jordan Cole" size="xs" />
                <x-strux::avatar initials="+2" alt="2 more members" size="xs" />
            </x-strux::avatar.group>
        </x-strux::project-card.meta-row>
--}}
@props([
    'label',
    'value' => null,
    'avatar' => null,
    'initials' => null,
])

<x-strux::describe-sidebar.item :label="$label" {{ $attributes }}>
    @if ($slot->isNotEmpty())
        {{ $slot }}
    @elseif (filled($avatar) || filled($initials))
        <x-strux::avatar :src="$avatar" :initials="$initials" size="xs" shape="circle" aria-hidden="true" />
        <span>{{ $value }}</span>
    @else
        {{ $value }}
    @endif
</x-strux::describe-sidebar.item>
