{{--
    <x-strux::tabs.tab> — Single tab button inside a <x-strux::tabs> strip.

    Props
        name      string — unique within the tab group; pairs with the         required
                  matching <x-strux::tabs.panel name="...">
        active    bool — the tab open on load (aria-selected="true")           false
        icon      string — leading icon name (passed to <x-icon>)              null
        badge     string | int | null — trailing counter (e.g. 99, "99+")      null

    Notes
        Inherits `id` from the parent <x-strux::tabs> via @aware. The button id is
        `{tabsId}-tab-{name}` and aria-controls points at
        `{tabsId}-panel-{name}` to match the matching <x-strux::tabs.panel>.

        The default slot is the tab label. The parent's `struxTabs` keeps
        `aria-selected` and the roving `tabindex` in step; the selected look
        hangs on `aria-selected:` variants. A wire:click on the tab still
        runs.

    Examples
        <x-strux::tabs.tab name="profile" active>Profile</x-strux::tabs.tab>
        <x-strux::tabs.tab name="inbox" icon="phosphor-tray" :badge="42">Inbox</x-strux::tabs.tab>
        <x-strux::tabs.tab name="archived" icon="phosphor-archive">Archived</x-strux::tabs.tab>
--}}
@aware(['id'])
@props([
    'id' => null,
    'name',
    'active' => false,
    'icon' => null,
    'badge' => null,
])

@php
    // `id` comes from <x-strux::tabs id="..."> via @aware; both fall back to `tabs`.
    $tabsId = $id ?? 'tabs';
    $tabId = "{$tabsId}-tab-{$name}";
    $panelId = "{$tabsId}-panel-{$name}";
@endphp

<button
    type="button"
    id="{{ $tabId }}"
    role="tab"
    aria-selected="{{ $active ? 'true' : 'false' }}"
    aria-controls="{{ $panelId }}"
    tabindex="{{ $active ? '0' : '-1' }}"
    x-on:click="tabsSelect"
    x-bind:aria-selected="tabsAriaSelected"
    x-bind:tabindex="tabsTabStop"
    {{ $attributes->class([
        'group aria-selected:font-medium aria-selected:text-primary-active aria-selected:after:bg-primary-active relative py-4 px-1 inline-flex items-center gap-x-2 text-sm whitespace-nowrap text-muted-foreground-1 after:absolute after:-bottom-px after:inset-x-0 after:w-full after:h-0.5 after:bg-transparent hover:text-primary-hover focus-visible:text-primary-focus focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-control disabled:opacity-50 disabled:pointer-events-none',
    ]) }}
>
    @if (filled($icon))
        <x-icon :name="$icon" class="shrink-0 size-4" aria-hidden="true" />
    @endif

    {{ $slot }}

    @if (! is_null($badge))
        <span class="group-aria-selected:bg-primary-100 group-aria-selected:text-primary-700 ms-1 py-0.5 px-1.5 rounded-full text-xs font-medium bg-surface text-surface-foreground">
            {{ $badge }}
        </span>
    @endif
</button>
