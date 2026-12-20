{{--
    <x-strux::member-list.stat> — A count tile for a members page: how many
    people hold a role, with a few of their avatars.

    A small <x-strux::card>: the label (with an optional explanation behind
    an info button) above the count, and a stacked avatar group at the end.

    Props
        count      string|int — the number                                    required
        label      string — what's counted, shown above the number            required
        tooltip    string — an explanation of the label, behind an info       null
                   button beside it

    Slots
        avatars    <x-strux::avatar> elements, stacked in an
                   <x-strux::avatar.group> at the tile's end

    Notes
        The info button is focusable, so the explanation opens on keyboard
        focus as well as hover, and the button's accessible name is the
        explanation itself.

        Use xs or sm avatars. Four tiles fit the `stats` slot of
        <x-strux::member-list.page>, which lays them out in a grid.

    Examples
        <x-strux::member-list.stat count="1" label="Admins">
            <x-slot:avatars>
                <x-strux::avatar shape="circle" src="/img/people/dana.jpg" alt="Dana Whitfield" size="xs" />
            </x-slot:avatars>
        </x-strux::member-list.stat>

        <x-strux::member-list.stat count="5" label="Limited Access" tooltip="Limited access members only see the projects shared with them.">
            <x-slot:avatars>
                <x-strux::avatar shape="circle" src="/img/people/ravi.jpg" alt="Ravi Menon" size="xs" />
                <x-strux::avatar shape="circle" initials="MT" size="xs" />
                <x-strux::avatar shape="circle" initials="+3" size="xs" />
            </x-slot:avatars>
        </x-strux::member-list.stat>

        <x-strux::member-list.stat count="0" label="Pending Invites" />
--}}
@props([
    'count',
    'label',
    'tooltip' => null,
])

<x-strux::card size="sm" :attributes="$attributes">
    <x-strux::card.body class="flex items-end justify-between gap-3">
        <div class="flex min-w-0 flex-col gap-1">
            <div class="flex items-center gap-1 text-sm font-normal text-subtle">
                <span>{{ $label }}</span>
                @if (filled($tooltip))
                    <x-strux::tooltip :text="$tooltip">
                        <button
                            type="button"
                            class="-my-1 inline-flex size-6 items-center justify-center rounded-md text-icon-subtle hover:text-default focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control"
                            aria-label="{{ $tooltip }}"
                        >
                            <x-icon name="phosphor-info" class="size-4" aria-hidden="true" />
                        </button>
                    </x-strux::tooltip>
                @endif
            </div>
            <p class="font-mono text-2xl font-semibold tabular-nums text-default">{{ $count }}</p>
        </div>

        @isset($avatars)
            <x-strux::avatar.group class="shrink-0">
                {{ $avatars }}
            </x-strux::avatar.group>
        @endisset
    </x-strux::card.body>
</x-strux::card>
