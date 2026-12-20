{{--
    <x-strux::card-access-metadata> — One access grant as a small card: the
    app (icon or logo) and its name, how access is delivered ("via Okta
    SSO"), then a status pill and one metadata chip (a date, attempts, a
    reason). Made for a describe-sidebar Access tab; stack them in a list.

    Props
        name         string — the app or resource                        required
        icon         icon name|null — glyph before the name              null
        logo         string|null — image URL instead of the icon         null
        via          string|null — shown as "via {via}" on the right     null
        status       string|null — status pill text ("Active")           null
        statusColor  badge colour for the pill: 'green' | 'red'
                     | 'yellow' | 'blue' | 'gray' | …                    'gray'
        meta         string|null — the chip's text ("since 2026-10-13")  null
        metaIcon     icon name — the chip's icon                         'phosphor-calendar-blank'
        href         string|null — makes the whole card a link to the grant null
        as           'div' | 'li' | 'article' — root element             'div'

    Slot
        Extra chips after the meta chip.

    Examples
        <ul class="flex flex-col gap-3">
            <x-strux::card-access-metadata as="li" name="Google Workspace" icon="phosphor-google-logo" via="Okta SSO"
                status="Active" status-color="green" meta="since 2026-10-13" />
            <x-strux::card-access-metadata as="li" name="Slack" icon="phosphor-slack-logo" via="Okta SSO"
                status="Failing" status-color="red" meta="4 attempts" meta-icon="phosphor-arrows-clockwise" href="/grants/77" />
        </ul>
--}}
@props([
    'name',
    'icon' => null,
    'logo' => null,
    'via' => null,
    'status' => null,
    'statusColor' => 'gray',
    'meta' => null,
    'metaIcon' => 'phosphor-calendar-blank',
    'href' => null,
    'as' => 'div',
])

@php
    $tag = in_array($as, ['div', 'li', 'article'], true) ? $as : 'div';
    $hasChips = filled($status) || filled($meta) || $slot->isNotEmpty();
    // Dark edge = the control edge (ink-500, 3.5:1 on a field): --border is a
    // 16% tint there and all but disappears.
    $darkEdge = 'dark:border-control';
@endphp

<{{ $tag }} {{ $attributes->class([
    'rounded-lg border border-border p-3.5 text-foreground',
    $darkEdge,
    'relative transition-colors hover:bg-foreground/[0.03] focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-primary' => filled($href),
]) }}>
    <div class="flex items-center gap-2.5">
        @if (filled($logo))
            <img src="{{ $logo }}" alt="" class="size-4 shrink-0 object-contain" />
        @elseif (filled($icon))
            <x-icon :name="$icon" class="size-4 shrink-0" aria-hidden="true" />
        @endif
        <p class="min-w-0 grow text-sm font-semibold">
            @if (filled($href))
                <a href="{{ $href }}" class="outline-none after:absolute after:inset-0 after:rounded-lg">{{ $name }}</a>
            @else
                {{ $name }}
            @endif
        </p>
        @if (filled($via))
            <span class="shrink-0 text-xs font-normal">via {{ $via }}</span>
        @endif
    </div>
    @if ($hasChips)
        <div class="mt-2.5 flex flex-wrap gap-1.5">
            @if (filled($status))
                <x-strux::badge variant="plain" :color="$statusColor" size="sm" rounded="md" dot>{{ $status }}</x-strux::badge>
            @endif
            @if (filled($meta))
                <x-strux::badge variant="outline" color="gray" size="sm" rounded="md" :icon="$metaIcon">{{ $meta }}</x-strux::badge>
            @endif
            {{ $slot }}
        </div>
    @endif
</{{ $tag }}>
