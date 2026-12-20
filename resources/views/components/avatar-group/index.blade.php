{{--
    <x-strux::avatar-group> — Stacked overlapping avatars with +N overflow.

    Renders up to `max` avatars overlapping with a ring matching the surrounding
    surface (so each cuts cleanly from its neighbor). Avatars beyond `max` are
    summarized as a "+N" chip in the same shape/size at the end.

    Props
        avatars     array — list of avatar payloads. Each item is an array       []
                    with keys: 'src' (string|null), 'alt' (string),
                    'initials' (string). At least one of src/initials is needed
                    per entry.
        max         int — render at most this many before overflow chip          4
        size        'xs' | 'sm' | 'md' | 'lg' | 'xl'                             'sm'
        ring        Tailwind ring color class matching surrounding surface       'ring-card'

    Notes
        The +N chip mirrors the avatar's shape and size so the row reads as a
        single tile-rail. When `count(avatars) <= max + 1`, no overflow chip is
        shown (the extra slot becomes the (max+1)th avatar — avoids a "+1" chip).

        Pass `ring="ring-background"` when the group sits on the page background,
        `ring="ring-sidebar"` on a sidebar, etc. Defaults to `ring-card` since
        avatar groups most often appear inside cards (workspace join list).

    Examples
        <x-strux::avatar-group :avatars="$members" />

        <x-strux::avatar-group
            :avatars="$members"
            max="6"
            size="md"
            ring="ring-sidebar"
        />
--}}
@props([
    'avatars' => [],
    'max' => 4,
    'size' => 'sm',
    'ring' => 'ring-card',
])

@php
    $total = count($avatars);
    $showOverflow = $total > $max + 1;
    $visible = $showOverflow ? array_slice($avatars, 0, $max) : $avatars;
    $overflow = $showOverflow ? $total - $max : 0;

    $chipSizeClass = match ($size) {
        'xs' => 'size-6 text-[0.625rem]',
        'sm' => 'size-8 text-xs',
        'md' => 'size-9.5 text-sm',
        'lg' => 'size-11 text-base',
        'xl' => 'size-15.5 text-xl',
        default => 'size-8 text-xs',
    };

    // Matches the avatars: 6px squares at every size.
    $chipRadiusClass = 'rounded-md';
@endphp

<div {{ $attributes->class(['flex items-center']) }}>
    @foreach ($visible as $i => $entry)
        <span class="{{ $i > 0 ? '-ms-2' : '' }} {{ $ring }} inline-flex ring-2">
            <x-strux::avatar
                :src="$entry['src'] ?? null"
                :alt="$entry['alt'] ?? ''"
                :initials="$entry['initials'] ?? ''"
                :size="$size"
            />
        </span>
    @endforeach

    @if ($showOverflow)
        <span class="{{ $chipSizeClass }} {{ $chipRadiusClass }} {{ $ring }} bg-surface-2 dark:bg-surface-3 text-foreground -ms-2 inline-flex items-center justify-center font-semibold ring-2">
            +{{ $overflow }}
        </span>
    @endif
</div>
