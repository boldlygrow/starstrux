{{-- Floating parts near the window's edges, placed by window.struxPlaceFloating (<x-strux::floating.script>).
     Positions are inline so they're exact: the page allows style attributes. --}}
@php
    $regions = [
        'fra' => 'Frankfurt', 'ams' => 'Amsterdam', 'lhr' => 'London', 'cdg' => 'Paris', 'mad' => 'Madrid',
        'arn' => 'Stockholm', 'waw' => 'Warsaw', 'mxp' => 'Milan', 'dub' => 'Dublin', 'zrh' => 'Zurich',
    ];
@endphp

{{-- The bottom-right corner: a select (opens below by default), a tooltip asked to open below, and a menu (opens below
     its trigger's start by default, which would run past the right edge) --}}
<div style="position: fixed; right: 8px; bottom: 8px; display: flex; align-items: flex-end; gap: 12px;">
    <div style="width: 14rem;">
        <x-strux::select name="region" aria-label="Region" value="fra" :options="$regions" />
    </div>
    <x-strux::tooltip text="Opens above, since there's no room below" placement="bottom">
        <button type="button" id="corner-tip" class="btn btn-secondary-outline btn-sm">Below</button>
    </x-strux::tooltip>
    <x-strux::dropdown id="corner-menu" trigger-label="Station Actions">
        <x-strux::dropdown.item href="#restart">Restart Station</x-strux::dropdown.item>
        <x-strux::dropdown.item href="#logs">View Logs</x-strux::dropdown.item>
        <x-strux::dropdown.item href="#rename">Rename Station</x-strux::dropdown.item>
        <x-strux::dropdown.divider />
        <x-strux::dropdown.item href="#retire">Retire Station</x-strux::dropdown.item>
    </x-strux::dropdown>
</div>

{{-- The right edge: a tooltip asked to open to the right --}}
<div style="position: fixed; right: 8px; top: 320px;">
    <x-strux::tooltip text="Opens to the left, since there's no room on the right" placement="right">
        <button type="button" id="edge-tip" class="btn btn-secondary-outline btn-sm">Right</button>
    </x-strux::tooltip>
</div>

{{-- A select that always opens upward, with less room above than its list needs: 144.75px, a fraction of a pixel that
     an earlier placement rounded up and then took the list below --}}
<div style="position: fixed; left: 24px; top: 160.75px; width: 14rem;">
    <x-strux::select name="zone" aria-label="Zone" placement="top" :options="$regions" />
</div>
