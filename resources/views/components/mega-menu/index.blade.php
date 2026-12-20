{{--
    <x-strux::mega-menu> — Wide multi-column dropdown panel for top-nav triggers.

    A disclosure (the APG's disclosure navigation menu): a button in the nav
    that shows a panel of links below it, laid out as a responsive grid of
    columns, in the `struxDropdown` Alpine component.

    Props
        label         string — visible trigger text and aria-label fallback.          null
                       Optional. Provide it, or mark an item `active` (its
                       text becomes the trigger label), or pass a
                       `triggerLabel` slot — at least one is needed for the
                       trigger to render anything.
        id            string — DOM id for the trigger; the panel is "{id}-panel".     'mega-menu-' . slug of label
        columns       int    — column count on >= sm breakpoint (1-6).                3
        placement     string — where the panel opens: side[-align]                    'bottom-left'
                       (`bottom-start`, `bottom`, …; the older
                       `bottom-left` / `bottom-right` still work).
        triggerOn     'hover' | 'click' — desktop interaction model.                  'hover'
        panelWidth    string — Tailwind width classes for the panel on >= sm.         null
                       Default (null) auto-fits the panel to its content
                       (capped at the viewport width). Pass a class like
                       `'sm:w-[40rem]'` to force a fixed panel width with
                       evenly-distributed columns.
        centered      bool   — center panel on the viewport on >= sm                  false
                       (instead of anchoring to the trigger). The panel
                       becomes `position: fixed`, drops below the topnav,
                       and is horizontally centered with `mx-auto`-style
                       behavior. Useful when the trigger sits at the
                       left/right edge but the panel should appear
                       centered on the page.

    Slots
        Default slot — column content. Use <x-strux::mega-menu.column> per column,
                       or pass arbitrary markup if you need a custom layout.
        triggerLabel — override the default trigger label content. The outer
                       button (with toggle classes, ARIA, chevron) is always
                       emitted by this component; this slot replaces only
                       the inner content (icons, badges, etc.). When omitted
                       the `label` prop is rendered as plain text.

    Subcomponents
        <x-strux::mega-menu.column>   Vertical stack inside the panel grid.
        <x-strux::mega-menu.title>    Eyebrow heading inside a column; use one or more per column.
        <x-strux::mega-menu.item>     Anchor row with optional icon + description.

    Notes
        From `sm` up the panel is a popover in the top layer, placed under
        the trigger and kept inside the window, fading over 120ms; with
        triggerOn="hover" it also opens while the pointer is over it. On
        small screens it's laid out inline (position: static) and opens in
        place, so the menu stays usable in mobile nav drawers.

        It's a site navigation panel of links and headings, not an
        application menu, so it follows the APG's disclosure pattern rather
        than role="menu": the trigger has `aria-expanded` (kept current by
        the script, through Livewire updates too) and `aria-controls`; Enter
        or Space toggle the panel; Tab moves through its links; Escape
        closes it and returns focus to the trigger; a click outside, or
        focus moving out of it, closes it.

    Examples
        <x-strux::mega-menu label="Products">
            <x-strux::mega-menu.column>
                <x-strux::mega-menu.title>Build</x-strux::mega-menu.title>
                <x-strux::mega-menu.item href="/runtimes" icon="phosphor-cube">Runtimes</x-strux::mega-menu.item>
                <x-strux::mega-menu.item href="/fleets" icon="phosphor-stack">Fleets</x-strux::mega-menu.item>
            </x-strux::mega-menu.column>
            <x-strux::mega-menu.column>
                <x-strux::mega-menu.title>Operate</x-strux::mega-menu.title>
                <x-strux::mega-menu.item href="/observability" icon="phosphor-chart-line">Observability</x-strux::mega-menu.item>
            </x-strux::mega-menu.column>
            <x-strux::mega-menu.column>
                <x-strux::mega-menu.title>Govern</x-strux::mega-menu.title>
                <x-strux::mega-menu.item href="/audit" icon="phosphor-shield-check">Audit log</x-strux::mega-menu.item>
            </x-strux::mega-menu.column>
        </x-strux::mega-menu>

        // Multiple headings inside one column
        <x-strux::mega-menu label="Directory" :columns="2">
            <x-strux::mega-menu.column>
                <x-strux::mega-menu.title>Build</x-strux::mega-menu.title>
                <x-strux::mega-menu.item href="/runtimes" icon="phosphor-cube">Runtimes</x-strux::mega-menu.item>

                <x-strux::mega-menu.title>Operate</x-strux::mega-menu.title>
                <x-strux::mega-menu.item href="/observability" icon="phosphor-chart-line">Observability</x-strux::mega-menu.item>
            </x-strux::mega-menu.column>
            <x-strux::mega-menu.column>
                <x-strux::mega-menu.title>Connect</x-strux::mega-menu.title>
                <x-strux::mega-menu.item href="/community" icon="phosphor-users-three">Community</x-strux::mega-menu.item>
            </x-strux::mega-menu.column>
        </x-strux::mega-menu>

        <x-strux::mega-menu label="Solutions" triggerOn="click" placement="bottom">
            <x-strux::mega-menu.column>
                <x-strux::mega-menu.item href="/teams" icon="phosphor-users">For teams</x-strux::mega-menu.item>
            </x-strux::mega-menu.column>
        </x-strux::mega-menu>

        // Custom trigger content via the triggerLabel slot
        <x-strux::mega-menu label="Account">
            <x-slot:triggerLabel>
                <x-icon name="phosphor-user-circle" class="size-4" />
                <span>Account</span>
            </x-slot:triggerLabel>
            <x-strux::mega-menu.column>
                <x-strux::mega-menu.item href="/profile" icon="phosphor-user">Profile</x-strux::mega-menu.item>
            </x-strux::mega-menu.column>
        </x-strux::mega-menu>
--}}
@props([
    'label' => null,
    'id' => null,
    'columns' => 3,
    'placement' => 'bottom-left',
    'triggerOn' => 'hover',
    'panelWidth' => null,
    'centered' => false,
])

@php
    // The slot is fully rendered before this template runs, so any
    // <x-strux::mega-menu.item active> inside has already registered itself.
    $activeLabel = \BoldlyGrow\Starstrux\View\Support\ActiveLabel::pull();

    $id ??= 'mega-menu-' . \Illuminate\Support\Str::slug($label ?? $activeLabel ?? 'menu');
    $placement = str_replace(['-left', '-right'], ['-start', '-end'], $placement);

    $autoWidth = $panelWidth === null;

    $panelWidthClasses = $autoWidth
        ? 'sm:w-max sm:max-w-[calc(100vw-2rem)]'
        : $panelWidth;

    $centeredClasses = $centered
        ? 'sm:fixed! sm:top-14! sm:left-1/2! sm:right-auto! sm:bottom-auto! sm:-translate-x-1/2! sm:translate-y-0!'
        : '';

    $gridCols = $autoWidth
        ? ([
            1 => 'sm:grid-cols-[repeat(1,max-content)]',
            2 => 'sm:grid-cols-[repeat(2,max-content)]',
            3 => 'sm:grid-cols-[repeat(3,max-content)]',
            4 => 'sm:grid-cols-[repeat(4,max-content)]',
            5 => 'sm:grid-cols-[repeat(5,max-content)]',
            6 => 'sm:grid-cols-[repeat(6,max-content)]',
        ][$columns] ?? 'sm:grid-cols-[repeat(3,max-content)]')
        : ([
            1 => 'sm:grid-cols-1',
            2 => 'sm:grid-cols-2',
            3 => 'sm:grid-cols-3',
            4 => 'sm:grid-cols-4',
            5 => 'sm:grid-cols-5',
            6 => 'sm:grid-cols-6',
        ][$columns] ?? 'sm:grid-cols-3');
@endphp

<div
    x-data="struxDropdown"
    data-dropdown
    data-disclosure
    data-state="closed"
    data-placement="{{ $placement }}"
    @if ($triggerOn === 'hover') data-hover @endif
    {{ $attributes->class(['relative']) }}
>
    @php
        $ariaLabel = $label ?? $activeLabel;
    @endphp
    <button
        id="{{ $id }}"
        type="button"
        data-dropdown-trigger
        @class([
            'group/dropdown-trigger font-mono btn-sm',
            // Default trigger: full-width on mobile, auto on desktop (legacy
            // nav behavior).
            'btn btn-secondary w-full sm:w-auto',
        ])
        aria-expanded="false"
        aria-controls="{{ $id }}-panel"
        @if ($ariaLabel) aria-label="{{ $ariaLabel }}" @endif
    >
        @isset($triggerLabel)
            {{ $triggerLabel }}
        @else
            {{ $activeLabel ?? $label }}
        @endisset
        <x-icon name="phosphor-caret-down" class="group-aria-expanded/dropdown-trigger:rotate-180 size-4 shrink-0 transition-transform duration-120" aria-hidden="true" />
    </button>

    {{-- Below sm, inline under the trigger (static, shown while data-state is open); from sm, a popover in the top
         layer that fades over 120ms --}}
    <div
        id="{{ $id }}-panel"
        data-dropdown-menu
        data-state="closed"
        popover="manual"
        class="mt-2 w-full bg-transparent text-inherit transition-[opacity,display,overlay] transition-discrete duration-120 max-sm:static max-sm:data-[state=open]:block {{ $panelWidthClasses }} {{ $centeredClasses }} sm:m-0 sm:bg-dropdown sm:surface-secondary sm:rounded-xl sm:p-3 sm:opacity-0 sm:open:opacity-100 sm:starting:open:opacity-0"
    >
        <div class="grid grid-cols-1 gap-2 {{ $gridCols }} sm:gap-4">
            {{ $slot }}
        </div>
    </div>

    @once
        <x-strux::dropdown.script />
    @endonce
</div>
