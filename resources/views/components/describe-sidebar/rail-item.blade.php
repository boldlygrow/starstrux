{{--
    <x-strux::describe-sidebar.rail-item> — An icon tab in the
    describe-sidebar's rail, styled like the app's global rail (the
    .sidebar-icon square: muted at rest, accent tint and edge when selected),
    with the label in a tooltip that opens toward the page. Shows the
    .panel with the same `name`.

    Props
        name    string — matches a .panel's name                        required
        icon    icon name                                               required
        label   string — accessible name and tooltip ("Access")         required
        active  bool — the tab shown first                              false
        count   int|string|null — small red counter on the tab (open
                items); also read out with the label                   null
--}}
@aware(['id' => null, 'side' => 'end'])
@props([
    'id' => null,
    'side' => null,
    'name',
    'icon',
    'label',
    'active' => false,
    'count' => null,
])

@php
    $prefix = $id ?? 'describe';
    $tabId = "{$prefix}-tab-{$name}";
    $panelId = "{$prefix}-panel-{$name}";
    $accessible = filled($count) ? "{$label}, {$count}" : $label;
@endphp

<x-strux::tooltip :text="$label" :placement="$side === 'start' ? 'right' : 'left'">
    <button type="button" id="{{ $tabId }}" role="tab"
        aria-selected="{{ $active ? 'true' : 'false' }}" aria-controls="{{ $panelId }}"
        tabindex="{{ $active ? '0' : '-1' }}" aria-label="{{ $accessible }}"
        x-on:click="tabsSelect" x-bind:aria-selected="tabsAriaSelected" x-bind:tabindex="tabsTabStop"
        {{ $attributes->class(['sidebar-icon relative aria-selected:active']) }}>
        <x-icon :name="$icon" class="size-5 shrink-0" aria-hidden="true" />
        @if (filled($count))
            <span class="absolute -end-1.5 -top-1.5 min-w-4 rounded-full bg-red-600 px-1 text-center text-[0.625rem] leading-4 font-semibold text-white ring-2 ring-card" aria-hidden="true">{{ $count }}</span>
        @endif
    </button>
</x-strux::tooltip>
