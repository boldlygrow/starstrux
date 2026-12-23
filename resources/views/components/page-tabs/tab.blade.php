{{--
    <x-strux::page-tabs.tab> — One tab in a <x-strux::page-tabs> strip: the
    label (slot) over a headline value, with an optional trend beside the
    value. The active tab is underlined in the accent.

    Props
        name          string — unique in the strip; pairs the tab with the    required
                      <x-strux::page-tabs.panel> of the same name
        active        bool — the tab open on page load                        false
        icon          string — Phosphor icon before the label, from lg up     null
        value         string — the headline number ('1,379', '2m 25s'),       null
                      from md up
        trend         'up' | 'down' — direction of the change next to the     null
                      value; anything else shows no trend
        trendValue    string — the size of the change ('4%'); shows only      null
                      with `trend`

    Notes
        Reads `id` from the parent <x-strux::page-tabs> with @aware. The
        button's id is `{id}-tab-{name}`; `aria-controls` points at
        `{id}-panel-{name}`. The parent's `struxTabs` keeps `aria-selected`
        and the roving `tabindex` in step.

        A rise is green and a fall red, and each says "Up" or "Down" to
        screen readers, so the direction never rests on colour or the arrow.

        The whole tab is the button, so its accessible name is the label,
        the value and the trend read together ("Deploys 214 Down 12%").

    Examples
        <x-strux::page-tabs.tab name="tenants" active icon="phosphor-buildings" value="1,379" trend="up" trend-value="4%">Active Tenants</x-strux::page-tabs.tab>
        <x-strux::page-tabs.tab name="deploys" icon="phosphor-rocket-launch" value="214" trend="down" trend-value="12%">Deploys</x-strux::page-tabs.tab>
        <x-strux::page-tabs.tab name="uptime" value="99.98%">Uptime</x-strux::page-tabs.tab>
--}}
@aware(['id'])
@props([
    'id' => null,
    'name',
    'active' => false,
    'icon' => null,
    'value' => null,
    'trend' => null,
    'trendValue' => null,
])

@php
    $prefix = $id ?? 'page-tabs';
    $panelId = "{$prefix}-panel-{$name}";
    $trend = in_array($trend, ['up', 'down'], true) ? $trend : null;
@endphp

<button
    type="button"
    id="{{ $prefix }}-tab-{{ $name }}"
    role="tab"
    aria-selected="{{ $active ? 'true' : 'false' }}"
    aria-controls="{{ $panelId }}"
    tabindex="{{ $active ? '0' : '-1' }}"
    x-on:click="tabsSelect"
    x-bind:aria-selected="tabsAriaSelected"
    x-bind:tabindex="tabsTabStop"
    {{ $attributes->class([
        'relative flex min-w-0 flex-col items-start gap-1.5 px-1 pt-1 pb-4 text-start text-subtle transition-colors',
        'after:absolute after:inset-x-0 after:-bottom-px after:h-0.5 after:bg-transparent',
        'hover:text-primary-hover aria-selected:text-primary-active aria-selected:after:bg-primary-active',
        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control disabled:pointer-events-none disabled:opacity-50',
    ]) }}
>
    <span class="flex min-w-0 items-center gap-2 text-sm font-medium">
        @if (filled($icon))
            <x-icon :name="$icon" class="hidden size-4 shrink-0 lg:block" aria-hidden="true" />
        @endif
        <span>{{ $slot }}</span>
    </span>

    @if (filled($value))
        <span class="hidden flex-wrap items-baseline gap-x-2 gap-y-1 md:flex">
            <span class="font-mono text-xl font-semibold tabular-nums text-default">{{ $value }}</span>

            @if ($trend)
                <span @class([
                    'inline-flex items-center gap-1 text-xs font-medium tabular-nums',
                    'text-emerald-700 dark:text-emerald-300' => $trend === 'up',
                    'text-red-700 dark:text-red-300' => $trend === 'down',
                ])>
                    <x-icon :name="$trend === 'up' ? 'phosphor-trend-up' : 'phosphor-trend-down'" class="size-4 shrink-0" aria-hidden="true" />
                    <span class="sr-only">{{ $trend === 'up' ? 'Up' : 'Down' }}</span>
                    {{ $trendValue }}
                </span>
            @endif
        </span>
    @endif
</button>
