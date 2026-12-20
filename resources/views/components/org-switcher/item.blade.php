{{--
    <x-strux::org-switcher.item> — One organization in an
    <x-strux::org-switcher> menu: its logo, name and meta line, with a check
    on the current one.

    A link by default; as="button" for a switch that doesn't navigate (a
    Livewire action, say).

    Props
        as          'a' | 'button'                                             'a'
        href        string — the switch URL, when as="a"                       null
        type        'button' | 'submit' — when as="button"                     'button'
        src         string — logo image URL, drawn by <x-strux::avatar>        null
        initials    string — letters shown when there's no src or logo slot   null
        meta        string — a line under the name: domain, plan or role       null
        selected    bool — the current organization: shows the check and      false
                    sets aria-checked="true"

    Slots
        default     the organization's name
        logo        a logo replacing src and initials (an inline <svg> or
                    <img>); size it yourself: class="size-8 shrink-0"

    Notes
        Each row is role="menuitemradio" with `aria-checked`: one
        organization of the set is current. Its tabindex is -1: the arrow
        keys move between the rows. The check keeps its space on
        rows that aren't current, so names line up down the list. The logo
        is decorative; the name says which organization it is.

    Examples
        <x-strux::org-switcher.item href="/orgs/northwind/switch" src="/img/orgs/northwind.svg" meta="northwind.example" selected>
            Northwind
        </x-strux::org-switcher.item>

        <x-strux::org-switcher.item as="button" wire:click="switchTo('globex')" initials="GX" meta="Pro plan">
            Globex
        </x-strux::org-switcher.item>

        <x-strux::org-switcher.item href="/orgs/acme/switch">
            <x-slot:logo>
                <svg class="size-8 shrink-0" viewBox="0 0 32 32" aria-hidden="true">...</svg>
            </x-slot:logo>
            Acme Corp
        </x-strux::org-switcher.item>
--}}
@props([
    'as' => 'a',
    'href' => null,
    'type' => 'button',
    'src' => null,
    'initials' => null,
    'meta' => null,
    'selected' => false,
])

@php
    $tag = $as === 'button' ? 'button' : 'a';
@endphp

<{{ $tag }}
    role="menuitemradio"
    tabindex="-1"
    aria-checked="{{ $selected ? 'true' : 'false' }}"
    @if ($tag === 'a') href="{{ $href }}" @else type="{{ $type }}" @endif
    {{ $attributes->class([
        'flex w-full items-center gap-x-3 rounded-lg px-3 py-1.5 text-start text-sm text-dropdown-item-foreground hover:bg-dropdown-item-hover focus:bg-dropdown-item-focus focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-control',
    ]) }}
>
    @isset($logo)
        {{ $logo }}
    @elseif (filled($src) || filled($initials))
        <x-strux::avatar :src="$src" :initials="$initials" size="sm" aria-hidden="true" />
    @endisset

    <span class="min-w-0 flex-1">
        <span class="block truncate font-medium">{{ $slot }}</span>
        @if (filled($meta))
            <span class="block truncate text-xs font-normal text-subtle">{{ $meta }}</span>
        @endif
    </span>

    <x-icon name="phosphor-check" @class(['size-4 shrink-0 text-primary', 'invisible' => ! $selected]) aria-hidden="true" />
</{{ $tag }}>
