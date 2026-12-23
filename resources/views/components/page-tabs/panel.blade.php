{{--
    <x-strux::page-tabs.panel> — The panel for the <x-strux::page-tabs.tab>
    with the same `name`.

    Props
        name      string — the matching tab's name                          required
        active    bool — the panel shown on page load; the others render    false
                  `hidden`

    Notes
        Reads `id` from the parent <x-strux::page-tabs> with @aware. The
        panel's id is `{id}-panel-{name}` and its `aria-labelledby` points
        at `{id}-tab-{name}`. The parent's `struxTabs` moves the `hidden`
        attribute when the tab changes, and gives a panel with nothing
        focusable in it tabindex="0".

        Tabs show their value from md up. A page that needs the number on a
        phone opens the panel with an `md:hidden` copy of it, as in the
        second example.

        Other attributes (class, wire:*) merge onto the panel.

    Examples
        <x-strux::page-tabs.panel name="tenants" active>
            <div id="tenants-chart" class="min-h-80"></div>
        </x-strux::page-tabs.panel>

        // The tab's number again, for phones
        <x-strux::page-tabs.panel name="deploys">
            <x-strux::stat value="214" label="Deploys" class="mb-4 md:hidden" />
            <div id="deploys-chart" class="min-h-80"></div>
        </x-strux::page-tabs.panel>
--}}
@aware(['id'])
@props([
    'id' => null,
    'name',
    'active' => false,
])

@php
    $prefix = $id ?? 'page-tabs';
@endphp

<div
    id="{{ $prefix }}-panel-{{ $name }}"
    role="tabpanel"
    aria-labelledby="{{ $prefix }}-tab-{{ $name }}"
    @if (! $active) hidden @endif
    x-bind:hidden="tabsPanelHidden"
    x-bind:tabindex="tabsPanelStop"
    {{ $attributes->class(['focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control']) }}
>
    {{ $slot }}
</div>
