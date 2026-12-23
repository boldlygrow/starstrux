{{--
    <x-strux::card-tabs.panel> — One tab panel inside <x-strux::card-tabs>.

    Reads the parent's `name` prop via @aware so the panel's DOM id matches
    its tab's aria-controls (`{name}-panel-{id}`).

    Props
        id        string — required; must match a tab entry's `id` in the parent.
        active    bool — show this panel by default; the others stay hidden.       false
        padded    bool — applies p-4 to the panel body                              true

    Notes
        - Inactive panels render with the `hidden` attribute; the parent's
          `struxTabs` moves it when the tab changes, and gives a panel with
          nothing focusable in it tabindex="0".
        - Set `active` on exactly ONE panel to match the parent's `active`
          prop. (Whichever panel is `active` should match the parent's
          `active` tab id; the parent renders the matching tab as
          aria-selected.) If you forget to set it on any panel, it shows
          once Alpine starts.
        - Caller can pass class/wire:* via attributes — merged on the panel
          root.

    Examples
        <x-strux::card-tabs.panel id="overview" active>
            <p>Overview body…</p>
        </x-strux::card-tabs.panel>

        <x-strux::card-tabs.panel id="members" :padded="false">
            <table>...</table>
        </x-strux::card-tabs.panel>
--}}
@aware([
    'name',
])

@props([
    'name' => null,
    'id',
    'active' => false,
    'padded' => true,
])

@php
    $panelDomId = "{$name}-panel-{$id}";
    $tabDomId = "{$name}-tab-{$id}";
@endphp

<div
    {{ $attributes->except('id')->class([
        'p-4' => $padded,
        'focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-control',
    ]) }}
    id="{{ $panelDomId }}"
    role="tabpanel"
    aria-labelledby="{{ $tabDomId }}"
    @if (! $active) hidden @endif
    x-bind:hidden="tabsPanelHidden"
    x-bind:tabindex="tabsPanelStop"
>
    {{ $slot }}
</div>
