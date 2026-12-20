{{--
    <x-strux::stats-table.person-cell> — A person in an
    <x-strux::stats-table.table> row: a round avatar, their name as a link,
    and a line of details under it (email, member since).

    Props
        name      string — the person's name, linking to `href`               required
        href      string — where the name links                               '#'
        avatar    string — avatar image URL; without one, a person glyph      null
        meta      array<string> — details under the name, separated by        []
                  middle dots

    Notes
        The avatar is <x-strux::avatar shape="circle" icon="phosphor-user">,
        hidden from screen readers: the name says who it is. The dots
        between details are hidden too, so the details are read as plain
        text.

        The name sits in a block of its own, so the link stands out by its
        place rather than needing an underline; it underlines on hover and
        shows the accent outline on keyboard focus.

    Examples
        <x-strux::stats-table.person-cell
            name="Dana Whitfield"
            href="/subscribers/1"
            avatar="/img/people/dana.jpg"
            :meta="['dana@northwind.example', 'Since 2025-03-11']"
        />

        // No image: the person glyph
        <x-strux::stats-table.person-cell
            name="Ravi Menon"
            href="/subscribers/5"
            :meta="['ravi@northwind.example']"
        />
--}}
@props([
    'name',
    'href' => '#',
    'avatar' => null,
    'meta' => [],
])

<td {{ $attributes->class(['whitespace-nowrap px-3 py-2 first:ps-0 last:pe-0']) }}>
    <div class="flex items-center gap-x-3">
        <x-strux::avatar shape="circle" size="sm" :src="$avatar" icon="phosphor-user" aria-hidden="true" />

        <div class="min-w-0">
            <p class="text-sm font-medium">
                <a href="{{ $href }}" class="rounded-sm text-default underline-offset-3 hover:text-primary-hover hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control">{{ $name }}</a>
            </p>

            @if (! empty($meta))
                <p class="text-xs font-normal text-subtle">
                    @foreach ($meta as $detail)
                        @unless ($loop->first)
                            <span aria-hidden="true">·</span>
                        @endunless
                        <span>{{ $detail }}</span>
                    @endforeach
                </p>
            @endif
        </div>
    </div>
</td>
