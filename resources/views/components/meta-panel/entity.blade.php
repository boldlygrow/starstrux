{{--
    <x-strux::meta-panel.entity> — A related person or organisation in a
    meta-panel list: avatar (or a logo), name, a meta line, and an optional
    action at the end of the row.

    Props
        name        string — the person's or organisation's name               required
        href        string — makes the name a link                             null
        meta        string — the line under the name (team, handle, counts)    null
        src         string — avatar image URL                                  null
        initials    string — letters shown when there's no `src`               null
        alt         string — the image's alt text (defaults to `name`)         null

    Slots
        media       replaces the avatar: a logo <img>, an icon tile
        default     the action at the row's end (a button, a menu, a switch)

    Notes
        The avatar is a circle, the house shape for a person; pass an
        organisation's logo through `media` as a rounded tile instead.

        Without `src` the initials are decorative (aria-hidden): the name
        beside them is what screen readers read.

        Name and meta truncate to one line each, so a long name never pushes
        the action out of the panel.

    Examples
        <x-strux::meta-panel.entity name="Rachel Doe" meta="Platform team" href="/people/rachel-doe" initials="RD">
            <x-strux::button variant="secondary-outline" size="sm" text="Message" />
        </x-strux::meta-panel.entity>

        <x-strux::meta-panel.entity name="Anna Richter" meta="Billing team" href="/people/anna-richter" src="/img/people/anna-richter.jpg" />

        // An organisation with its logo and counts
        <x-strux::meta-panel.entity name="Northwind Labs" meta="4 apps · 9 members" href="/organizations/northwind">
            <x-slot:media>
                <span class="flex size-9.5 items-center justify-center rounded-md border border-base">
                    <img class="size-6" src="/img/logos/northwind.svg" alt="" />
                </span>
            </x-slot:media>
            <x-strux::badge variant="plain">Owner</x-strux::badge>
        </x-strux::meta-panel.entity>
--}}
@props([
    'name',
    'href' => null,
    'meta' => null,
    'src' => null,
    'initials' => null,
    'alt' => null,
])

<div data-slot="meta-panel-entity" {{ $attributes->class(['flex min-w-0 items-center gap-3']) }}>
    @isset($media)
        <span class="flex shrink-0 items-center">{{ $media }}</span>
    @elseif (filled($src))
        <x-strux::avatar shape="circle" :src="$src" :alt="$alt ?? $name" />
    @else
        <x-strux::avatar shape="circle" :initials="$initials ?? ''" aria-hidden="true" />
    @endisset

    <div class="flex min-w-0 grow flex-col">
        @if (filled($href))
            <a
                href="{{ $href }}"
                class="truncate rounded-sm text-sm font-medium text-default underline-offset-3 hover:text-primary-hover hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control"
            >{{ $name }}</a>
        @else
            <span class="truncate text-sm font-medium text-default">{{ $name }}</span>
        @endif

        @if (filled($meta))
            <span class="truncate text-xs font-normal text-subtle">{{ $meta }}</span>
        @endif
    </div>

    @if ($slot->isNotEmpty())
        <div class="flex shrink-0 items-center gap-2">
            {{ $slot }}
        </div>
    @endif
</div>
