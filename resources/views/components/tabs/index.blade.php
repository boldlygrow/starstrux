{{--
    <x-strux::tabs> — Underline tabs: a tab strip plus the panels it switches,
    in one component. Children coordinate ids via the `name` prop.

    Each <x-strux::tabs.tab name="X"> pairs with one <x-strux::tabs.panel name="X">. The
    wrapping <x-strux::tabs> contributes an `id` prefix so multiple tab groups can
    coexist on a page without colliding.

    Props
        id          string — id prefix for tab buttons + panels; give     'tabs'
                    each tab set on a page its own
        align       'start' | 'center' | 'end'                          'start'
        label       string — the tab strip's accessible name            'Tabs'
                    (aria-label works too)

    Slots
        tabs        named slot — <x-strux::tabs.tab> children (the strip)      required
        default     panel content — <x-strux::tabs.panel> children             required

    Subcomponents
        <x-strux::tabs.tab name="..." active icon="..." :badge="...">         Single tab button.
            Props: name (required), active (bool), icon (icon name),
            badge (string|int — trailing counter).
        <x-strux::tabs.panel name="..." active>                                Single content panel.
            Props: name (required), active (bool — visible by default).

    Notes
        ID coordination: <x-strux::tabs id="settings"> generates tab id
        `settings-tab-{name}` and panel id `settings-panel-{name}` on each
        child. Children use Blade @aware to inherit the parent `id` so callers
        don't repeat it. Without an `id` the prefix is `tabs`, so a page with
        two tab sets gives each an id. The ids stay the same across Livewire
        renders.

        Behaviour (the WAI-ARIA tabs pattern, the `struxTabs` Alpine
        component from <x-strux::tabs.script>, CSP-safe): the strip is a
        `tablist`, each tab a `tab` with `aria-selected` and `aria-controls`,
        each panel a `tabpanel` labelled by its tab. Clicking a tab shows its
        panel. Left and Right move to the next
        tab and show it, wrapping at the ends; Home and End go to the first
        and last. Only the selected tab is in the tab order, and a panel
        with nothing focusable in it takes focus itself. The selected tab
        survives a Livewire morph. The selected tab styles through
        `aria-selected:` variants.

        Mark one tab and its panel `active`; the server renders them open, so
        nothing jumps when Alpine starts. Without one the first tab opens.

    Examples
        <x-strux::tabs id="account">
            <x-slot:tabs>
                <x-strux::tabs.tab name="profile" active>Profile</x-strux::tabs.tab>
                <x-strux::tabs.tab name="security">Security</x-strux::tabs.tab>
                <x-strux::tabs.tab name="api">API Tokens</x-strux::tabs.tab>
            </x-slot:tabs>

            <x-strux::tabs.panel name="profile" active>Name, email and time zone, as Okta has them.</x-strux::tabs.panel>
            <x-strux::tabs.panel name="security">Two-factor sign-in and the devices you use.</x-strux::tabs.panel>
            <x-strux::tabs.panel name="api">Tokens for the Redshirt API, and when each was last used.</x-strux::tabs.panel>
        </x-strux::tabs>

        // With icons + badges, centered
        <x-strux::tabs id="inbox" align="center">
            <x-slot:tabs>
                <x-strux::tabs.tab name="all" active icon="phosphor-tray" :badge="42">All</x-strux::tabs.tab>
                <x-strux::tabs.tab name="unread" icon="phosphor-envelope" :badge="7">Unread</x-strux::tabs.tab>
                <x-strux::tabs.tab name="archived" icon="phosphor-archive">Archived</x-strux::tabs.tab>
            </x-slot:tabs>

            <x-strux::tabs.panel name="all" active>42 notifications from the last 30 days.</x-strux::tabs.panel>
            <x-strux::tabs.panel name="unread">...</x-strux::tabs.panel>
            <x-strux::tabs.panel name="archived">...</x-strux::tabs.panel>
        </x-strux::tabs>

--}}
@props([
    'id' => null,
    'align' => 'start',
    'label' => null,
])

@php
    // The children read the same `id` through @aware and fall back to `tabs`, so the default here matches theirs.
    $tabsId = filled($id) ? $id : 'tabs';
    $label = $label ?? $attributes->get('aria-label', 'Tabs');

    $alignClass = match ($align) {
        'center' => 'justify-center',
        'end' => 'justify-end',
        default => '',
    };
@endphp

<div x-data="struxTabs" data-strux-tabs {{ $attributes->except(['id', 'aria-label']) }}>
    {{-- Tab Nav --}}
    <div class="border-b border-line-2">
        <div
            id="{{ $tabsId }}"
            class="flex gap-x-1 {{ $alignClass }}"
            aria-label="{{ $label }}"
            role="tablist"
            aria-orientation="horizontal"
            x-on:keydown="tabsMove"
        >
            {{ $tabs }}
        </div>
    </div>

    {{-- Tab Panels --}}
    <div class="mt-3">
        {{ $slot }}
    </div>
</div>
@once
    <x-strux::tabs.script />
@endonce
