{{--
    <x-strux::page-tabs> — A card whose tabs are headline numbers. Each tab
    shows a label, an optional value and an optional trend, and switches the
    panel under the strip: one chart or table per metric.

    The bigger sibling of <x-strux::tabs> (underline tabs) and
    <x-strux::card-tabs> (pill tabs in a card header). It uses the same
    `struxTabs` behaviour and the same `name` + @aware `id` pairing as
    <x-strux::tabs>, so moving between them is a tag rename.

    Props
        id          string — prefix for the tab and panel ids; also the     null
                    tablist's own id
        ariaLabel   string — accessible name of the tablist                 'Tabs'
        padded      bool — side padding on the panels; false runs a chart   true
                    or a table edge to edge

    Slots
        tabs        <x-strux::page-tabs.tab> children                       required
        default     <x-strux::page-tabs.panel> children                     required

    Subcomponents
        <x-strux::page-tabs.tab>     One tab: label (slot), value, trend, icon.
        <x-strux::page-tabs.panel>   The panel for the tab with the same name.

    Notes
        Ids: <x-strux::page-tabs id="usage"> gives each tab the id
        `usage-tab-{name}` and each panel `usage-panel-{name}`; the children
        read `id` with @aware. Without an id they fall back to the
        `page-tabs` prefix, so give every strip an id when a page has more
        than one.

        Behaviour (the WAI-ARIA tabs pattern, `struxTabs` from
        <x-strux::tabs.script>, CSP-safe): a tab's `aria-controls` names its
        panel, and the panel's `aria-labelledby` names the tab. Clicking a
        tab shows its panel; Left and Right move to the next tab and show
        it, Home and End go to the ends; only the selected tab is in the tab
        order. The selected tab styles through `aria-selected:` variants and
        survives a Livewire morph.

        Set `active` on exactly one tab and on its panel; the server renders
        them open. Without one, the first tab opens once Alpine starts.

        Small screens: values and trends show from md up, icons from lg up.
        Below md a tab is its label alone, so a page that needs the number
        on a phone repeats it at the top of the panel with `md:hidden` (see
        <x-strux::page-tabs.panel>).

        Other attributes (class, wire:*) merge onto the card root, which is
        the struxTabs component (so not x-data).

    Examples
        <x-strux::page-tabs id="usage" aria-label="Usage">
            <x-slot:tabs>
                <x-strux::page-tabs.tab name="tenants" active icon="phosphor-buildings" value="1,379" trend="up" trend-value="4%">Active Tenants</x-strux::page-tabs.tab>
                <x-strux::page-tabs.tab name="deploys" icon="phosphor-rocket-launch" value="214" trend="down" trend-value="12%">Deploys</x-strux::page-tabs.tab>
                <x-strux::page-tabs.tab name="storage" icon="phosphor-database" value="3.2 TB" trend="up" trend-value="2%">Storage</x-strux::page-tabs.tab>
            </x-slot:tabs>

            <x-strux::page-tabs.panel name="tenants" active>
                <x-strux::chart type="bar" label="New tenants per week, last 6 weeks" :height="180" integer
                    :labels="['Nov 9', 'Nov 16', 'Nov 23', 'Nov 30', 'Dec 7', 'Dec 14']"
                    :series="[['name' => 'New Tenants', 'data' => [18, 23, 19, 14, 28, 27]]]" />
            </x-strux::page-tabs.panel>
            <x-strux::page-tabs.panel name="deploys">…</x-strux::page-tabs.panel>
            <x-strux::page-tabs.panel name="storage">…</x-strux::page-tabs.panel>
        </x-strux::page-tabs>

        // Nothing to show yet: an empty state in the panel
        <x-strux::page-tabs id="usage-empty">
            <x-slot:tabs>
                <x-strux::page-tabs.tab name="tenants" active value="0">Active Tenants</x-strux::page-tabs.tab>
                <x-strux::page-tabs.tab name="deploys" value="0">Deploys</x-strux::page-tabs.tab>
            </x-slot:tabs>

            <x-strux::page-tabs.panel name="tenants" active>
                <x-strux::empty-data
                    title="No Tenants Yet"
                    description="Tenants appear here once a customer redeems a trial link.">
                    <x-strux::button text="Create Trial Link" prefixIcon="phosphor-plus" size="sm" />
                </x-strux::empty-data>
            </x-strux::page-tabs.panel>
            <x-strux::page-tabs.panel name="deploys">Deploys chart</x-strux::page-tabs.panel>
        </x-strux::page-tabs>

        // A table that runs edge to edge
        <x-strux::page-tabs id="releases" :padded="false">
            <x-slot:tabs>
                <x-strux::page-tabs.tab name="live" active value="12">Live Releases</x-strux::page-tabs.tab>
                <x-strux::page-tabs.tab name="retired" value="48">Retired</x-strux::page-tabs.tab>
            </x-slot:tabs>

            <x-strux::page-tabs.panel name="live" active><table>...</table></x-strux::page-tabs.panel>
            <x-strux::page-tabs.panel name="retired"><table>...</table></x-strux::page-tabs.panel>
        </x-strux::page-tabs>
--}}
@props([
    'id' => null,
    'ariaLabel' => 'Tabs',
    'padded' => true,
])

<x-strux::card x-data="struxTabs" data-strux-tabs {{ $attributes }}>
    <div data-slot="page-tabs-strip" class="border-b border-base px-6">
        <div
            @if (filled($id)) id="{{ $id }}" @endif
            role="tablist"
            aria-label="{{ $ariaLabel }}"
            aria-orientation="horizontal"
            x-on:keydown="tabsMove"
            class="grid auto-cols-fr grid-flow-col gap-x-4"
        >
            {{ $tabs }}
        </div>
    </div>

    <div data-slot="page-tabs-panels" @class(['px-6' => $padded])>
        {{ $slot }}
    </div>
</x-strux::card>
@once
    <x-strux::tabs.script />
@endonce
