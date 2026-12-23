{{--
    <x-strux::org-switcher> — Switches the organization (workspace, project)
    the user is working in: a trigger naming the current one, and a menu of
    the others.

    Built on <x-strux::dropdown>, with its own trigger. The trigger shows the
    current organization's logo, name and a meta line; the menu lists
    <x-strux::org-switcher.item> rows, the current one checked, then the
    <x-strux::org-switcher.action> rows of the `footer` slot, each under a
    divider.

    Props
        name        string — the current organization, shown on the trigger   required
        meta        string — a line under the name: domain, plan or role.      null
                    Not shown with placement="top-nav".
        src         string — logo image URL, drawn by <x-strux::avatar>        null
        initials    string — letters shown when there's no src or logo slot   null
        placement   'sidebar-footer' | 'top-nav'                               'sidebar-footer'
                    sidebar-footer: a full-width row with the name and meta,
                    for the foot of a sidebar. top-nav: a compact trigger for
                    a header's right-hand cluster; the meta isn't shown and
                    the name is visually hidden below the sm breakpoint.
        align       'start' | 'end' — the trigger edge the menu lines up       'end'
                    with, for top-nav. sidebar-footer always opens from the
                    start edge, and the menu flips upward when there's no
                    room below (at the foot of a sidebar)
        autoClose   what closes the menu besides the trigger, Escape and      'inside'
                    Tab (<x-strux::dropdown>'s): 'inside' or 'outside' (a
                    click outside; a click inside keeps it open), 'true'
                    (choosing an item too) or 'false' (neither)
        label       string — what the trigger does, read after the visible    'switch workspace'
                    name and meta and hidden from view
        id          string — the trigger's id, which labels the menu           'org-switcher-' . slug of name

    Slots
        default     <x-strux::org-switcher.item> rows
        logo        the trigger's logo, replacing src and initials (an inline
                    <svg> or <img>); size it yourself: class="size-8 shrink-0"
        footer      <x-strux::org-switcher.action> rows

    Subcomponents
        <x-strux::org-switcher.item>    One organization: logo, name, meta, a check when current.
        <x-strux::org-switcher.action>  A row under the list: create, manage, sign out.

    Notes
        Built on <x-strux::dropdown> (the `struxDropdown` Alpine component):
        the trigger carries `data-dropdown-trigger`, the script keeps its
        `aria-expanded`, and the menu has the menu button's keyboard map
        (the arrow keys, Home, End, typeahead, Escape back to the trigger).
        It opens in the top layer, so the sidebar never clips it.

        Accessible name: the trigger has no aria-label. Its visible text
        (the name, then the meta) names it, followed by a visually hidden
        `label`, so a screen reader hears "Northwind, northwind.example,
        switch workspace" and the name starts with what's on screen
        (WCAG 2.5.3). In top-nav the name is visually hidden on small
        screens, never removed. The logo is decorative: give an inline SVG
        in the `logo` slot aria-hidden="true".

        The panel is role="menu", labelled by the trigger. The items sit in
        a role="group" and are menuitemradio rows with `aria-checked`.

        The default id comes from the current organization's name, so it
        holds across Livewire renders; pass an `id` when two switchers
        share a page.

    Examples
        // Foot of a sidebar
        <x-strux::app-sidebar.footer>
            <x-strux::org-switcher name="Redshirt Systems" meta="redshirt.example" src="/img/orgs/redshirt.svg">
                <x-strux::org-switcher.item href="/orgs/redshirt/switch" src="/img/orgs/redshirt.svg" meta="redshirt.example" selected>
                    Redshirt Systems
                </x-strux::org-switcher.item>
                <x-strux::org-switcher.item href="/orgs/globex/switch" initials="GX" meta="globex.example">
                    Globex
                </x-strux::org-switcher.item>
                <x-slot:footer>
                    <x-strux::org-switcher.action href="/orgs/create" icon="phosphor-plus-circle">
                        New Organization
                    </x-strux::org-switcher.action>
                    <x-strux::org-switcher.action wire:click="logout" meta="dana.ruiz@redshirt.example">
                        Sign Out
                    </x-strux::org-switcher.action>
                </x-slot:footer>
            </x-strux::org-switcher>
        </x-strux::app-sidebar.footer>

        // Compact, in a header's right-hand cluster
        <x-strux::org-switcher placement="top-nav" name="Acme Corp" initials="AC" label="switch organization" id="org-switcher">
            @foreach ($organizations as $organization)
                <x-strux::org-switcher.item
                    :href="route('organizations.switch', $organization)"
                    :src="$organization->logo_url"
                    :meta="$organization->domain"
                    :selected="$organization->is($current)"
                >{{ $organization->name }}</x-strux::org-switcher.item>
            @endforeach
            <x-slot:footer>
                <x-strux::org-switcher.action :href="route('organizations.index')" icon="phosphor-gear">
                    Manage Organizations
                </x-strux::org-switcher.action>
            </x-slot:footer>
        </x-strux::org-switcher>

        // An inline logo on the trigger
        <x-strux::org-switcher name="Northwind" meta="Enterprise plan">
            <x-slot:logo>
                <svg class="size-8 shrink-0" viewBox="0 0 32 32" aria-hidden="true">...</svg>
            </x-slot:logo>
            ...
        </x-strux::org-switcher>
--}}
@props([
    'name',
    'meta' => null,
    'src' => null,
    'initials' => null,
    'placement' => 'sidebar-footer',
    'align' => 'end',
    'autoClose' => 'inside',
    'label' => 'switch workspace',
    'id' => null,
])

@php
    $compact = $placement === 'top-nav';
    $id ??= 'org-switcher-' . \Illuminate\Support\Str::slug($name);
    $menuPlacement = $compact && $align !== 'start' ? 'bottom-right' : 'bottom-left';
@endphp

<x-strux::dropdown
    :id="$id"
    :placement="$menuPlacement"
    :auto-close="$autoClose"
    menu-class="max-w-80"
    :attributes="$attributes->class(['w-full' => ! $compact])"
>
    <x-slot:trigger>
        <button
            id="{{ $id }}"
            type="button"
            aria-haspopup="menu"
            aria-expanded="false"
            aria-controls="{{ $id }}-menu"
            data-dropdown-trigger
            @class([
                'items-center rounded-lg text-start text-default hover:bg-muted-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control disabled:opacity-50 disabled:pointer-events-none',
                'flex w-full gap-x-3 p-2' => ! $compact,
                'inline-flex h-9.5 gap-x-2 ps-1 pe-2' => $compact,
            ])
        >
            @isset($logo)
                {{ $logo }}
            @elseif (filled($src) || filled($initials))
                <x-strux::avatar :src="$src" :initials="$initials" size="sm" aria-hidden="true" />
            @endisset

            @if ($compact)
                <span class="sr-only text-sm font-medium sm:not-sr-only">{{ $name }}</span>
            @else
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-sm font-medium">{{ $name }}</span>
                    @if (filled($meta))
                        <span class="block truncate text-xs font-normal text-subtle">{{ $meta }}</span>
                    @endif
                </span>
            @endif

            <span class="sr-only">, {{ $label }}</span>

            <x-icon name="phosphor-caret-up-down" class="size-4 shrink-0 text-icon-subtle" aria-hidden="true" />
        </button>
    </x-slot:trigger>

    <div role="group">
        {{ $slot }}
    </div>

    @isset($footer)
        {{ $footer }}
    @endisset
</x-strux::dropdown>
