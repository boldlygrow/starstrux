{{--
    <x-strux::talent-card.avatar> — The row under the cover: a 62px
    <x-strux::avatar> over the cover's lower edge, cut out from it by a ring
    in the card's colour, an optional plan badge beside it, and the quick
    actions at the end.

    Props
        src       string — photo URL; without one, the initials show         null
        alt       string — the person's name: the photo's alt text, or the   ''
                  initials' accessible name
        initials  string — letters shown without a photo ("MO")              ''
        color     string — tint behind the initials: 'pink' | 'sky' |        null
                  'orange' | 'purple' | 'green' | 'blue' | 'teal' |
                  'indigo' | 'red' | 'yellow'; a quiet grey without one
        badge     string — a plan or role label ("Lead"), as a primary       null
                  <x-strux::badge>

    Slots
        actions   quick actions at the end of the row:                       optional
                  <x-strux::talent-card.action> and <x-strux::dropdown>

    Notes
        Put it straight after <x-strux::talent-card.cover>: it's pulled up
        so the avatar overlaps the strip by about half its height.

        With initials and an `alt`, the avatar is one image to assistive
        tech (role="img", named by `alt`), so the letters aren't read out.
        The tints are 15% fills with -800 text in light mode and -200 in
        dark mode, 7:1 or better.

    Examples
        <x-strux::talent-card.avatar src="/img/people/priya.jpg" alt="Priya Raman" badge="Lead" />

        <x-strux::talent-card.avatar initials="MO" alt="Marcus Okafor" color="indigo">
            <x-slot:actions>
                <x-strux::talent-card.action icon="phosphor-star" label="Add to Favorites" />
            </x-slot:actions>
        </x-strux::talent-card.avatar>
--}}
@props([
    'src' => null,
    'alt' => '',
    'initials' => '',
    'color' => null,
    'badge' => null,
])

@php
    $tint = match ($color) {
        'pink' => 'bg-pink-500/15 text-pink-800 dark:bg-pink-400/15 dark:text-pink-200',
        'sky' => 'bg-sky-500/15 text-sky-800 dark:bg-sky-400/15 dark:text-sky-200',
        'orange' => 'bg-orange-500/15 text-orange-800 dark:bg-orange-400/15 dark:text-orange-200',
        'purple' => 'bg-purple-500/15 text-purple-800 dark:bg-purple-400/15 dark:text-purple-200',
        'green' => 'bg-green-500/15 text-green-800 dark:bg-green-400/15 dark:text-green-200',
        'blue' => 'bg-blue-500/15 text-blue-800 dark:bg-blue-400/15 dark:text-blue-200',
        'teal' => 'bg-teal-500/15 text-teal-800 dark:bg-teal-400/15 dark:text-teal-200',
        'indigo' => 'bg-indigo-500/15 text-indigo-800 dark:bg-indigo-400/15 dark:text-indigo-200',
        'red' => 'bg-red-500/15 text-red-800 dark:bg-red-400/15 dark:text-red-200',
        'yellow' => 'bg-yellow-500/15 text-yellow-800 dark:bg-yellow-400/15 dark:text-yellow-200',
        default => 'bg-muted text-default',
    };

    $hasPhoto = filled($src);
    $namesInitials = ! $hasPhoto && filled($alt);
@endphp

<div data-slot="talent-card-avatar" {{ $attributes->class(['relative -mt-10.5 flex items-end gap-3 px-4']) }}>
    {{-- The card-coloured backing keeps a translucent tint even where it
         overlaps the cover; the ring cuts the avatar out of the strip. --}}
    <span
        @if ($namesInitials) role="img" aria-label="{{ $alt }}" @endif
        class="flex shrink-0 rounded-md bg-card ring-2 ring-card"
    >
        @if ($hasPhoto)
            <x-strux::avatar :src="$src" :alt="$alt" size="xl" />
        @else
            <x-strux::avatar :initials="$initials" :tint="$tint" size="xl" />
        @endif
    </span>

    @if (filled($badge))
        <x-strux::badge tone="primary" class="mb-1">{{ $badge }}</x-strux::badge>
    @endif

    @isset($actions)
        <div class="ms-auto flex items-center gap-1.5">{{ $actions }}</div>
    @endisset
</div>
