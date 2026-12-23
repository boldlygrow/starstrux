{{--
    <x-strux::card-tabs> — Card with internal tab navigation.

    Pill-style tabs on sm+ screens and a native <select> below sm, both
    driving the same panels through the `struxTabs` Alpine component
    (<x-strux::tabs.script>, CSP-safe).

    Props
        name       string — required, unique within the page; namespaces the
                   tablist, mobile select, and panel DOM ids.
        tabs       array<array{id:string,label:string,icon?:string,badge?:string|int}>    required
                   Each entry defines one tab. The `id` is used as the panel
                   anchor (`#{name}-panel-{tabId}`) and the option value.
        active     string — id of the initially-active tab                                first tab
        ariaLabel  string — accessibility label for the tablist                           'Tabs'

    Subcomponents
        <x-strux::card-tabs.panel id="..." [active]> — body for one tab; the `id`
                                       must match a tab entry's `id`. Add
                                       the `active` flag to the panel that
                                       matches the parent's `active` tab id;
                                       all other panels render with the
                                       `hidden` class. The panel reads the
                                       parent's `name` via @aware to compose
                                       its DOM id.

    Notes
        - Behaviour: the WAI-ARIA tabs pattern. Clicking a tab shows its
          panel; Left and Right move to the next tab and show it, Home and
          End go to the ends, and only the selected tab is in the tab order.
          The <select> (its option values are the tab ids) follows and sets
          the same selection. The selection survives a Livewire morph.
        - Ids come from `name` plus each tab's `id`, so multiple
          <x-strux::card-tabs> on one page are isolated as long as their
          `name` props differ.
        - Caller can pass class/wire:* via attributes — merged on the card
          root, which is the struxTabs component (so not x-data).
        - Every panel MUST be wrapped in <x-strux::card-tabs.panel>; it sets the
          required role="tabpanel", id, and hidden state.
        - We use `name` rather than `id` for the parent prop so the panel
          subcomponent can keep its own `id` prop for the per-tab key.

    Examples
        @php
            $tabs = [
                ['id' => 'overview', 'label' => 'Overview', 'icon' => 'phosphor-house'],
                ['id' => 'members',  'label' => 'Members',  'icon' => 'phosphor-users', 'badge' => 12],
                ['id' => 'settings', 'label' => 'Settings', 'icon' => 'phosphor-gear'],
            ];
        @endphp

        <x-strux::card-tabs name="org-tabs" :tabs="$tabs" active="overview">
            <x-strux::card-tabs.panel id="overview" active>Redshirt Systems has 12 members and 3 pending invites.</x-strux::card-tabs.panel>
            <x-strux::card-tabs.panel id="members">Members table…</x-strux::card-tabs.panel>
            <x-strux::card-tabs.panel id="settings">Settings form…</x-strux::card-tabs.panel>
        </x-strux::card-tabs>

        <x-strux::card-tabs name="audit-tabs" :tabs="[
            ['id' => 'logs', 'label' => 'Logs'],
            ['id' => 'errors', 'label' => 'Errors'],
        ]">
            <x-strux::card-tabs.panel id="logs" active>Last sync 2026-12-19 09:24 UTC: 248 users, 36 groups, no changes.</x-strux::card-tabs.panel>
            <x-strux::card-tabs.panel id="errors">No errors in the last 7 days.</x-strux::card-tabs.panel>
        </x-strux::card-tabs>
--}}
@props([
    'name',
    'tabs',
    'active' => null,
    'ariaLabel' => 'Tabs',
])

@php
    $selectId = "{$name}-select";
    $tablistId = "{$name}-tablist";

    // Resolve active tab id (default to first). The parent renders the
    // matching tab as aria-selected; the caller is responsible for adding
    // `active` to the matching <x-strux::card-tabs.panel>.
    $activeId = $active ?? ($tabs[0]['id'] ?? null);
@endphp

<!-- Card Tabs -->
<div x-data="struxTabs" data-strux-tabs {{ $attributes->class(['flex flex-col bg-card border border-card-line shadow-2xs rounded-xl']) }}>

    {{-- Header: mobile select + desktop tablist, one selection --}}
    <div class="p-4 border-b border-card-divider">
        {{-- Mobile: native <select>. Visible below sm. Its values are the tab ids. --}}
        <label for="{{ $selectId }}" class="sr-only">{{ $ariaLabel }}</label>
        <select
            id="{{ $selectId }}"
            x-model="tabsSelected"
            class="sm:hidden w-full py-2 px-3 pe-9 block rounded-lg border border-border bg-background text-sm text-foreground focus:outline-hidden focus:border-primary focus:ring-1 focus:ring-primary"
        >
            @foreach ($tabs as $tab)
                <option
                    value="{{ $name }}-tab-{{ $tab['id'] }}"
                    @selected($tab['id'] === $activeId)
                >{{ $tab['label'] }}</option>
            @endforeach
        </select>

        {{-- Desktop: pill-style tablist. Hidden below sm. --}}
        <div
            id="{{ $tablistId }}"
            class="hidden sm:flex gap-x-1"
            role="tablist"
            aria-label="{{ $ariaLabel }}"
            aria-orientation="horizontal"
            x-on:keydown="tabsMove"
        >
            @foreach ($tabs as $tab)
                @php($isActive = $tab['id'] === $activeId)
                <button
                    type="button"
                    role="tab"
                    id="{{ $name }}-tab-{{ $tab['id'] }}"
                    aria-controls="{{ $name }}-panel-{{ $tab['id'] }}"
                    aria-selected="{{ $isActive ? 'true' : 'false' }}"
                    tabindex="{{ $isActive ? '0' : '-1' }}"
                    x-on:click="tabsSelect"
                    x-bind:aria-selected="tabsAriaSelected"
                    x-bind:tabindex="tabsTabStop"
                    @class([
                        'inline-flex items-center gap-x-2 py-2 px-3 rounded-lg text-sm font-medium',
                        'text-muted-foreground hover:text-foreground hover:bg-muted/50',
                        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control focus-visible:text-foreground',
                        'aria-selected:bg-muted aria-selected:text-foreground',
                    ])
                >
                    @if (! empty($tab['icon']))
                        <x-icon :name="$tab['icon']" class="size-4 shrink-0" aria-hidden="true" />
                    @endif
                    <span>{{ $tab['label'] }}</span>
                    @if (isset($tab['badge']) && $tab['badge'] !== '' && $tab['badge'] !== null)
                        <span class="inline-flex items-center px-1.5 min-w-5 h-5 rounded-full text-xs font-medium bg-muted text-muted-foreground">
                            {{ $tab['badge'] }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>
    </div>

    {{-- Panels: caller renders <x-strux::card-tabs.panel id="..."> entries. Each
         panel reads parent `name` via @aware to compose its DOM id and is
         marked active explicitly via its own `active` prop. --}}
    <div>
        {{ $slot }}
    </div>
</div>
<!-- End Card Tabs -->
@once
    <x-strux::tabs.script />
@endonce
