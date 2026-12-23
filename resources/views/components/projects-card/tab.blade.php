{{--
    <x-strux::projects-card.tab> — One tab in a <x-strux::projects-card>:
    an optional icon, the label (slot) and an optional count. The active tab
    is underlined in the accent and its count turns accent too.

    Props
        name      string — unique in the card; pairs the tab with the       required
                  <x-strux::projects-card.panel> of the same name
        active    bool — the tab open on page load                          false
        icon      string — Phosphor icon before the label                   null
        count     int | string — how many projects the tab holds; 0 shows   null
                  as 0, null shows nothing

    Notes
        Reads `id` from the parent <x-strux::projects-card> with @aware. The
        button's id is `{id}-tab-{name}`; `aria-controls` points at
        `{id}-panel-{name}`. The card's `struxTabs` keeps `aria-selected`
        and the roving `tabindex` in step; the active look hangs on
        `aria-selected:` variants.

        The count is part of the tab's accessible name ("Open 2").

    Examples
        <x-strux::projects-card.tab name="open" active icon="phosphor-folder-open" :count="2">Open</x-strux::projects-card.tab>
        <x-strux::projects-card.tab name="closed" icon="phosphor-archive" :count="0">Closed</x-strux::projects-card.tab>
        <x-strux::projects-card.tab name="archived">Archived</x-strux::projects-card.tab>
--}}
@aware(['id'])
@props([
    'id' => null,
    'name',
    'active' => false,
    'icon' => null,
    'count' => null,
])

@php
    $prefix = $id ?? 'projects-card';
    $panelId = "{$prefix}-panel-{$name}";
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
        'group relative inline-flex items-center gap-2 py-3 text-sm font-medium whitespace-nowrap text-subtle transition-colors',
        'after:absolute after:inset-x-0 after:-bottom-px after:h-0.5 after:bg-transparent',
        'hover:text-primary-hover aria-selected:text-primary-active aria-selected:after:bg-primary-active',
        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control disabled:pointer-events-none disabled:opacity-50',
    ]) }}
>
    @if (filled($icon))
        <x-icon :name="$icon" class="size-4 shrink-0" aria-hidden="true" />
    @endif

    <span>{{ $slot }}</span>

    @if (! is_null($count))
        <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-surface px-1.5 text-xs font-semibold tabular-nums text-surface-foreground group-aria-selected:bg-primary-100 group-aria-selected:text-primary-700">{{ $count }}</span>
    @endif
</button>
