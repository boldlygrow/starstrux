{{--
    <x-strux::avatar> — User avatar with optional status indicator and overlay badge.

    Renders an <img> when `src` is set, otherwise an `icon` glyph or
    `initials` letters on a tinted block. A 6px square by default
    (rounded-md, design spec section 5.5); pass shape="circle" for the
    circular treatment (person cells, page headers, comment composers).

    Props
        src             string — image URL. When null, renders icon/initials.       null
        alt             string — image alt text (also used as title)                ''
        initials        string — fallback letters when no src (e.g. "JM")           ''
        icon            icon name — fallback glyph when no src (e.g.                null
                        'phosphor-user'); takes precedence over `initials`
        size            'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl' | '3xl'           'md'
                        (3xl is 80px, for a record's own card)
        shape           'rounded' | 'circle'                                        'rounded'
        tint            Tailwind classes for the fallback block's surface,          'bg-surface-3 text-foreground'
                        e.g. 'bg-secondary text-secondary-foreground'
        status          'online' | 'busy' | 'away' | 'offline' | null               null
        statusRing      Tailwind class for the dot's ring color, e.g. ring-card     'ring-background'
                        (matches the surface the avatar sits on)

    Slots
        badge           small overlay pinned to the bottom-end corner (bank
                        logo, country flag, provider mark) on a size-6
                        layer-surface circle                                        optional

    Notes
        Status color mapping (no success/warning tokens exist in this theme):
          • online   → bg-primary
          • busy     → bg-destructive
          • away     → bg-muted-foreground
          • offline  → bg-surface-3

        The dot uses a 2px ring in the parent-surface color so it visually
        "cuts" away from the avatar. Default ring is `ring-background`. When
        placing avatars on a card/dropdown/sidebar, pass a matching ring:
            <x-strux::avatar statusRing="ring-card" />

        For accessibility, when `initials` is the visible content, set `alt`
        (or rely on the surrounding context to label the avatar).

        Sizes:
          xs=size-6 (24px), sm=size-8 (32px), md=size-9.5 (38px),
          lg=size-11 (44px), xl=size-15.5 (62px), 2xl=size-14 (56px).
          Note the ramp quirk: 2xl's box (56px) sits between lg and xl —
          it exists for the page-header recipe (56px box, xl-size text),
          not as a step above xl.

        The badge slot renders on a size-6 bg-layer circle overlapping the
        bottom-end corner (-bottom-1 -end-1) — size any inner <img>/<svg>
        to ~w-4. Combine with `status` only if they won't collide (status
        docks top-end, badge bottom-end).

    Examples
        // Image avatar
        <x-strux::avatar src="{{ $user->avatar_url }}" alt="{{ $user->name }}" />

        // Initials fallback, large
        <x-strux::avatar initials="JM" size="lg" alt="Jeff Martin" />

        // With online status, sitting on a card
        <x-strux::avatar
            src="{{ $user->avatar_url }}"
            alt="{{ $user->name }}"
            status="online"
            statusRing="ring-card"
        />

        // Extra-small busy indicator
        <x-strux::avatar initials="AC" size="xs" status="busy" />

        // Circular person cell with generic-person fallback
        <x-strux::avatar shape="circle" :src="$row->avatar" icon="phosphor-user" tint="bg-secondary text-secondary-foreground" />

        // Page-header avatar with a provider badge overlay
        <x-strux::avatar shape="circle" size="2xl" initials="C" alt="Costa Quinn">
            <x-slot:badge>
                <img class="shrink-0 w-4 h-auto" src="/img/banks/jpm.svg" alt="J.P. Morgan" />
            </x-slot:badge>
        </x-strux::avatar>
--}}
@props([
    'src' => null,
    'alt' => '',
    'initials' => '',
    'icon' => null,
    'size' => 'md',
    'shape' => 'rounded',
    'tint' => 'bg-surface-3 text-foreground',
    'status' => null,
    'statusRing' => 'ring-background',
])

@php
    $sizeClass = match ($size) {
        'xs' => 'size-6',
        'sm' => 'size-8',
        'md' => 'size-9.5',
        'lg' => 'size-11',
        'xl' => 'size-15.5',
        '2xl' => 'size-14',
        '3xl' => 'size-20',
        default => 'size-9.5',
    };

    $radiusClass = $shape === 'circle' ? 'rounded-full' : 'rounded-md';

    $initialsTextClass = match ($size) {
        'xs' => 'text-[0.625rem]',
        'sm' => 'text-xs',
        'md' => 'text-sm',
        'lg' => 'text-base',
        'xl' => 'text-xl',
        '2xl' => 'text-xl',
        '3xl' => 'text-2xl',
        default => 'text-sm',
    };

    $iconSizeClass = match ($size) {
        'xs' => 'size-3',
        'sm' => 'size-3.5',
        'md' => 'size-4',
        'lg' => 'size-5',
        'xl' => 'size-6',
        '2xl' => 'size-6',
        '3xl' => 'size-8',
        default => 'size-4',
    };

    $dotSizeClass = match ($size) {
        'xs' => 'size-1.5',
        'sm' => 'size-2',
        'md' => 'size-2.5',
        'lg' => 'size-3',
        'xl' => 'size-3.5',
        '2xl' => 'size-3.5',
        '3xl' => 'size-4',
        default => 'size-2.5',
    };

    $statusColorClass = match ($status) {
        'online' => 'bg-primary',
        'busy' => 'bg-destructive',
        'away' => 'bg-muted-foreground',
        'offline' => 'bg-surface-3',
        default => null,
    };
@endphp

<span {{ $attributes->class(['relative inline-flex shrink-0 items-center justify-center overflow-visible', $sizeClass]) }}>
    @if (filled($src))
        <img class="{{ $sizeClass }} {{ $radiusClass }} object-cover" src="{{ $src }}" alt="{{ $alt }}" />
    @else
        <span class="{{ $sizeClass }} {{ $radiusClass }} {{ $tint }} {{ $initialsTextClass }} inline-flex items-center justify-center font-semibold" @if (filled($alt)) role="img" aria-label="{{ $alt }}" @endif>
            @if (filled($icon))
                <x-icon :name="$icon" class="shrink-0 {{ $iconSizeClass }}" aria-hidden="true" />
            @else
                {{ $initials }}
            @endif
        </span>
    @endif

    @if ($statusColorClass)
        <span class="{{ $dotSizeClass }} {{ $statusRing }} {{ $statusColorClass }} absolute end-0 top-0 block -translate-y-1/4 translate-x-1/4 rounded-full ring-2" role="status" aria-label="{{ $status }}"></span>
    @endif

    @isset($badge)
        <span class="absolute flex shrink-0 justify-center items-center size-6 overflow-hidden -bottom-1 -end-1 bg-layer border border-transparent rounded-full">
            {{ $badge }}
        </span>
    @endisset
</span>
