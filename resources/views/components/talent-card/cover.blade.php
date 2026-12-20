{{--
    <x-strux::talent-card.cover> — The 96px strip at the top of a talent card,
    inset in the card with 6px corners. The first of these that's given
    wins: an image (`src`), your own markup (the default slot), or a flat
    tint (`color`, or a quiet grey without one).

    Props
        src      string — image URL, cropped to fill the strip              null
        alt      string — the image's alt text; '' when it's decorative     ''
        color    string — the tint: 'pink' | 'sky' | 'orange' | 'purple'    null
                 | 'green' | 'blue' | 'teal' | 'indigo' | 'red' | 'yellow'

    Slots
        default  your own markup for the strip, such as a pattern image      optional

    Notes
        The tints are soft fills of the palette colour (15%), the same
        strength in both modes; give the avatar the same `color` to match.
        A tinted strip is decorative and hidden from assistive tech.

    Examples
        <x-strux::talent-card.cover color="teal" />

        <x-strux::talent-card.cover src="/img/covers/datacentre.jpg" />

        <x-strux::talent-card.cover>
            <img class="size-full object-cover" src="/img/covers/pattern.svg" alt="" />
        </x-strux::talent-card.cover>
--}}
@props([
    'src' => null,
    'alt' => '',
    'color' => null,
])

@php
    $tint = match ($color) {
        'pink' => 'bg-pink-500/15 dark:bg-pink-400/15',
        'sky' => 'bg-sky-500/15 dark:bg-sky-400/15',
        'orange' => 'bg-orange-500/15 dark:bg-orange-400/15',
        'purple' => 'bg-purple-500/15 dark:bg-purple-400/15',
        'green' => 'bg-green-500/15 dark:bg-green-400/15',
        'blue' => 'bg-blue-500/15 dark:bg-blue-400/15',
        'teal' => 'bg-teal-500/15 dark:bg-teal-400/15',
        'indigo' => 'bg-indigo-500/15 dark:bg-indigo-400/15',
        'red' => 'bg-red-500/15 dark:bg-red-400/15',
        'yellow' => 'bg-yellow-500/15 dark:bg-yellow-400/15',
        default => 'bg-muted',
    };

    $strip = 'mx-3.5 h-24 shrink-0 overflow-hidden rounded-lg';
@endphp

@if (filled($src))
    <div data-slot="talent-card-cover" {{ $attributes->class([$strip, 'bg-muted']) }}>
        <img class="size-full object-cover" src="{{ $src }}" alt="{{ $alt }}" />
    </div>
@elseif ($slot->isNotEmpty())
    <div data-slot="talent-card-cover" {{ $attributes->class([$strip]) }}>{{ $slot }}</div>
@else
    <div data-slot="talent-card-cover" aria-hidden="true" {{ $attributes->class([$strip, $tint]) }}></div>
@endif
