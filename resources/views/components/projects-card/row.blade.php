{{--
    <x-strux::projects-card.row> — One project in a
    <x-strux::projects-card.list>: an icon tile, the title (a link when
    `href` is set) over a line of metadata, and the row's actions at the
    end. A hairline separates it from the row above.

    Props
        title    string — the project's name                                required
        href     string — makes the title a link                            null
        meta     string — supporting line ("Updated 2026-12-03")            null
        icon     string — Phosphor icon in the tile                         null

    Slots
        media      replaces the icon in the tile: a logo <img> or <svg>,    optional
                   sized to 20px
        default    the row's actions: <x-strux::projects-card.actions>, or  optional
                   a <x-strux::dropdown> for more than two or three

    Notes
        The tile shows only when there is an `icon` or `media`. Other
        attributes (class, wire:key, x-data) merge onto the row.

    Examples
        <x-strux::projects-card.row title="Billing Migration" href="/projects/1" meta="Updated 2026-12-03" icon="phosphor-credit-card">
            <x-strux::projects-card.actions>
                <x-strux::projects-card.action icon="phosphor-copy" label="Duplicate Project" />
                <x-strux::projects-card.action icon="phosphor-archive" label="Close Project" />
            </x-strux::projects-card.actions>
        </x-strux::projects-card.row>

        // A logo in the tile
        <x-strux::projects-card.row title="Partner Portal" href="/projects/3" meta="Updated 2026-10-14">
            <x-slot:media>
                <img src="/img/logos/partner.svg" alt="" />
            </x-slot:media>
        </x-strux::projects-card.row>

        // A menu instead of icon buttons
        <x-strux::projects-card.row title="Station Rollout" href="/projects/2" meta="Updated 2026-11-28" icon="phosphor-hard-drives">
            <x-strux::dropdown icon="phosphor-dots-three-vertical" align="end">
                <x-strux::dropdown.item as="button" icon="phosphor-copy" wire:click="duplicate(2)">Duplicate Project</x-strux::dropdown.item>
                <x-strux::dropdown.item as="button" icon="phosphor-archive" wire:click="close(2)">Close Project</x-strux::dropdown.item>
            </x-strux::dropdown>
        </x-strux::projects-card.row>
--}}
@props([
    'title',
    'href' => null,
    'meta' => null,
    'icon' => null,
])

<div {{ $attributes->class(['flex items-center gap-3 border-subtle py-3 first:pt-0 last:pb-0 not-first:border-t']) }}>
    @if (isset($media) || filled($icon))
        <span class="flex size-9.5 shrink-0 items-center justify-center rounded-lg bg-foreground/[0.06] text-foreground [&>img]:size-5 [&>svg]:size-5">
            @isset($media)
                {{ $media }}
            @else
                <x-icon :name="$icon" class="size-5 shrink-0" aria-hidden="true" />
            @endisset
        </span>
    @endif

    <div class="min-w-0 grow">
        @if (filled($href))
            <a href="{{ $href }}" class="rounded-sm text-sm font-medium text-default [overflow-wrap:anywhere] hover:text-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control">{{ $title }}</a>
        @else
            <p class="text-sm font-medium text-default [overflow-wrap:anywhere]">{{ $title }}</p>
        @endif

        @if (filled($meta))
            <p class="text-xs font-normal text-subtle">{{ $meta }}</p>
        @endif
    </div>

    @if ($slot->isNotEmpty())
        <div class="flex shrink-0 items-center">
            {{ $slot }}
        </div>
    @endif
</div>
