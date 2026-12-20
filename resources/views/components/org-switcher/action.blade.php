{{--
    <x-strux::org-switcher.action> — A row under an <x-strux::org-switcher>'s
    list of organizations, in its `footer` slot: create one, manage them,
    sign out.

    Each action sits under its own divider and renders through
    <x-strux::dropdown.item>. A button by default (creating usually opens a
    modal or runs a Livewire action); a link when `href` is set.

    Props
        as      'button' | 'a' — 'a' whenever `href` is set                   'button'
        href    string — where the action goes                               null
        type    'button' | 'submit' — when it renders a button               'button'
        icon    icon name — leading icon, e.g. 'phosphor-plus-circle'        null
        meta    string — quiet text at the row's end, such as the            null
                signed-in email on Sign Out

    Slots
        default     the action's label

    Notes
        Attributes (wire:click, x-on:click, class, disabled) go on the
        row itself, which is role="menuitem" inside the menu. The divider
        before it is role="separator".

    Examples
        <x-strux::org-switcher.action href="/orgs/create" icon="phosphor-plus-circle">
            New Organization
        </x-strux::org-switcher.action>

        <x-strux::org-switcher.action wire:click="logout" meta="ops@northwind.example">
            Sign Out
        </x-strux::org-switcher.action>

        <x-strux::org-switcher.action href="/settings/organizations" icon="phosphor-gear">
            Manage Organizations
        </x-strux::org-switcher.action>
--}}
@props([
    'as' => 'button',
    'href' => null,
    'type' => 'button',
    'icon' => null,
    'meta' => null,
])

@php
    $tag = ($as === 'a' || filled($href)) ? 'a' : 'button';
@endphp

<x-strux::dropdown.divider />

<x-strux::dropdown.item :as="$tag" :href="$href" :type="$type" :icon="$icon" :attributes="$attributes">
    @if (filled($meta))
        <span class="flex items-center justify-between gap-x-3">
            <span>{{ $slot }}</span>
            <span class="min-w-0 truncate text-xs font-normal text-subtle">{{ $meta }}</span>
        </span>
    @else
        {{ $slot }}
    @endif
</x-strux::dropdown.item>
