{{--
    <x-strux::project-card.header> — The top of a <x-strux::project-card>:
    a logo tile, the project's title over its client or team, and a menu at
    the end of the row.

    Props
        title           string — the project's name; truncates to one       required
                        line
        subtitle        string — a line under the title (the client or      null
                        team)
        logoSrc         string — image in the logo tile; the `logo` slot    null
                        wins
        logoAlt         string — alt text for `logoSrc`                     ''
        titleTooltip    bool — the full title in a tooltip on hover, for    true
                        titles that truncate

    Slots
        logo    the tile's content instead of `logoSrc`: an <img>, an        optional
                <svg> or an <x-icon>, centred in a 40px tile
        menu    the row's end: usually a <x-strux::dropdown> menu            optional

    Notes
        The title is a <x-strux::card.title>: an h2, or the level a
        surrounding <x-strux::page-body level="…"> sets. The tooltip is
        <x-strux::tooltip>, on hover (the title can't take focus; a screen
        reader reads it whole, since the ellipsis is only drawn); pass
        :title-tooltip="false" for short titles.

        Other attributes merge onto the header row.

    Examples
        <x-strux::project-card.header
            title="Customer Portal Redesign"
            subtitle="Acme Corp"
            logo-src="/img/logos/acme.svg"
            logo-alt="Acme Corp"
        />

        <x-strux::project-card.header title="Station Rollout" subtitle="Platform Team" :title-tooltip="false">
            <x-slot:logo>
                <x-icon name="phosphor-hard-drives" class="size-6" aria-hidden="true" />
            </x-slot:logo>
            <x-slot:menu>
                <x-strux::dropdown icon="phosphor-dots-three-vertical" align="end">
                    <x-strux::dropdown.item as="button" icon="phosphor-pencil-simple">Edit</x-strux::dropdown.item>
                    <x-strux::dropdown.item as="button" icon="phosphor-trash">Delete</x-strux::dropdown.item>
                </x-strux::dropdown>
            </x-slot:menu>
        </x-strux::project-card.header>
--}}
@props([
    'title',
    'subtitle' => null,
    'logoSrc' => null,
    'logoAlt' => '',
    'titleTooltip' => true,
])

<div data-slot="project-card-header" {{ $attributes->class(['flex items-start gap-3 px-4']) }}>
    @if (isset($logo) || filled($logoSrc))
        <span class="flex size-10 shrink-0 items-center justify-center rounded-lg border border-base text-icon [&>img]:size-6 [&>img]:object-contain [&>svg]:size-6">
            @isset($logo)
                {{ $logo }}
            @else
                <img src="{{ $logoSrc }}" alt="{{ $logoAlt }}" />
            @endisset
        </span>
    @endif

    <div class="min-w-0 grow">
        <x-strux::tooltip :text="$titleTooltip ? $title : null" block>
            <x-strux::card.title class="truncate">{{ $title }}</x-strux::card.title>
        </x-strux::tooltip>

        @if (filled($subtitle))
            <p class="truncate text-sm font-normal text-subtle">{{ $subtitle }}</p>
        @endif
    </div>

    @isset($menu)
        <div class="shrink-0">
            {{ $menu }}
        </div>
    @endisset
</div>
