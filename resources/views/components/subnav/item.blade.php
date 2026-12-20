{{--
    <x-strux::subnav.item> — A link in an <x-strux::subnav>. A full-width row
    in the folded list, a compact link in the bar from `lg` up. The current
    page takes the accent tint and aria-current="page".

    Props
        href         string — link target                                   required
        icon         string — leading Phosphor icon, shown in the folded    null
                     list only (below `lg`)
        badge        string|int — a short label or count after the text     null
                     ("New", 2)
        badgeColor   string — any <x-strux::badge> color: gray, red,        'brand'
                     yellow, green, blue, indigo, purple, pink, brand…
        active       bool — the current page                                false
        activeRoute  string — route name pattern; the link is active when   null
                     request()->routeIs() matches it ('tenants.*')

    Slots
        default      the link text

    Notes
        Other attributes (wire:navigate, target, data-*) go to the <a>.

    Examples
        <x-strux::subnav.item href="/tenants" icon="phosphor-buildings" active>Tenants</x-strux::subnav.item>
        <x-strux::subnav.item href="/plans" icon="phosphor-tag" badge="New">Plans</x-strux::subnav.item>
        <x-strux::subnav.item href="/releases" active-route="releases.*">Releases</x-strux::subnav.item>
--}}
@props([
    'href',
    'icon' => null,
    'badge' => null,
    'badgeColor' => 'brand',
    'active' => false,
    'activeRoute' => null,
])

@php
    $isCurrent = $active || (filled($activeRoute) && request()->routeIs($activeRoute));
@endphp

<a
    href="{{ $href }}"
    @if ($isCurrent) aria-current="page" @endif
    {{ $attributes->class([
        'flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-start text-sm font-medium whitespace-nowrap transition-colors lg:w-auto lg:gap-1.5',
        'focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-control',
        'text-subtle hover:bg-muted-hover hover:text-default' => ! $isCurrent,
        'bg-primary/10 text-primary-700 dark:bg-primary/18 dark:text-primary-200' => $isCurrent,
    ]) }}
>
    @if (filled($icon))
        <x-icon :name="$icon" class="size-4 shrink-0 lg:hidden" aria-hidden="true" />
    @endif

    <span class="min-w-0 truncate">{{ $slot }}</span>

    @if (filled($badge))
        <x-strux::badge size="sm" :color="$badgeColor">{{ $badge }}</x-strux::badge>
    @endif
</a>
