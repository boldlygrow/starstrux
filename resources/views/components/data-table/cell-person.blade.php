{{--
    <x-strux::data-table.cell-person> — A person: avatar, name, a second line
    (usually the email) and an optional meta line with an icon.

    Props
        name           string — the person's name                              required
        description    string — second line, e.g. the email                    null
        meta           string — small line under it, e.g. "Verified owner"     null
        metaIcon       icon name — leads the meta line                         'phosphor-shield-check'
        src            string — avatar image URL                               null
        initials       string — letters shown when there's no image            ''
        alt            string — describes the photo when it says more than     null
                       the name does. When null the avatar is decorative: the
                       name beside it already says who it is

    Slots
        default        more content under the text, e.g. a badge               optional

    Notes
        The avatar is a 38px <x-strux::avatar>. With neither an image nor
        initials there's no avatar. The initials tile is hidden from screen
        readers, which read the name instead.

    Examples
        <x-strux::data-table.cell-person
            :src="$user->avatar_url"
            :name="$user->name"
            :description="$user->email"
            meta="Workspace owner"
        />

        // Initials, no meta line
        <x-strux::data-table.cell-person initials="RD" name="Rachel Doe" description="rachel@example.com" />
--}}
@props([
    'name',
    'description' => null,
    'meta' => null,
    'metaIcon' => 'phosphor-shield-check',
    'src' => null,
    'initials' => '',
    'alt' => null,
])

<x-strux::data-table.cell {{ $attributes }}>
    <div class="flex items-start gap-3">
        @if (filled($src))
            <x-strux::avatar :src="$src" :alt="$alt ?? ''" />
        @elseif (filled($initials))
            <x-strux::avatar :initials="$initials" aria-hidden="true" />
        @endif

        <div class="flex min-w-0 flex-col">
            <span class="font-medium text-default">{{ $name }}</span>

            @if (filled($description))
                <span class="font-normal text-subtle">{{ $description }}</span>
            @endif

            @if (filled($meta))
                <span class="mt-1 flex items-center gap-1 text-xs font-normal text-subtle">
                    @if (filled($metaIcon))
                        <x-icon :name="$metaIcon" class="size-3.5 shrink-0 text-icon-subtle" aria-hidden="true" />
                    @endif
                    {{ $meta }}
                </span>
            @endif

            {{ $slot }}
        </div>
    </div>
</x-strux::data-table.cell>
