{{--
    <x-strux::tabs.panel> — Single tab panel paired with a <x-strux::tabs.tab name="...">.

    Props
        name      string — must match the corresponding <x-strux::tabs.tab name>     required
        active    bool — the panel open on load; the others render `hidden`   false

    Notes
        Inherits `id` from the parent <x-strux::tabs> via @aware. The panel id is
        `{tabsId}-panel-{name}` and `aria-labelledby` points back at
        `{tabsId}-tab-{name}` (the matching button). The parent's `struxTabs`
        moves the `hidden` attribute between panels, and gives a panel with
        nothing focusable in it tabindex="0" so Tab reaches its content.

        Exactly one panel in a group should be `active`, matching its tab.

    Examples
        <x-strux::tabs.panel name="profile" active>
            <x-strux::card>...</x-strux::card>
        </x-strux::tabs.panel>

        <x-strux::tabs.panel name="security">
            <p>Security settings</p>
        </x-strux::tabs.panel>
--}}
@aware(['id'])
@props([
    'id' => null,
    'name',
    'active' => false,
])

@php
    $tabsId = $id ?? 'tabs';
    $tabId = "{$tabsId}-tab-{$name}";
    $panelId = "{$tabsId}-panel-{$name}";
@endphp

<div
    id="{{ $panelId }}"
    role="tabpanel"
    aria-labelledby="{{ $tabId }}"
    @if (! $active) hidden @endif
    x-bind:hidden="tabsPanelHidden"
    x-bind:tabindex="tabsPanelStop"
    {{ $attributes->class(['focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control']) }}
>
    {{ $slot }}
</div>
