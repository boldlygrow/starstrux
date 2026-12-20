{{--
    <x-strux::subnav.dropdown> — A section with sub-pages in an
    <x-strux::subnav>. The trigger looks like an <x-strux::subnav.item>; its
    menu holds <x-strux::dropdown.item> rows. From `lg` up the menu floats
    under the trigger and opens on hover, click or keyboard; below `lg` it
    opens inline in the folded list, indented under a hairline.

    Props
        label        string — the trigger's text and accessible name        required
        icon         string — leading Phosphor icon, shown in the folded    null
                     list only (below `lg`)
        badge        string|int — a short label or count after the text     null
        badgeColor   string — any <x-strux::badge> color                    'brand'
        active       bool — the section holds the current page; set for     false
                     you when a row inside is `active` (see Notes)
        id           string — id of the trigger, which names the menu       'subnav-dd-' . slug of label

    Slots
        default      <x-strux::dropdown.item> rows, plus
                     <x-strux::dropdown.divider> and <x-strux::dropdown.title>

    Notes
        The `struxDropdown` Alpine component (<x-strux::dropdown.script>):
        from `lg` up the menu is a popover in the top layer, placed under
        the trigger (and flipped or shifted to stay in the window), and it
        opens on hover too (data-hover), staying open for a moment as the
        pointer crosses to it. Below `lg` it's laid out inline
        (position: static), so the script shows it in place instead. The
        script keeps aria-expanded current, through Livewire updates too.

        It's a menu button (the APG's navigation menu button, links as
        menu items): Enter, Space or ArrowDown open it on its first row,
        ArrowUp on its last; the arrow keys, Home, End and typeahead move
        between rows; Escape closes it and returns to the trigger; Tab
        closes it and moves on; a click outside closes it.

        The rows are the shared <x-strux::dropdown.item>. When one is
        `active` (or its `activeRoute` matches), the trigger takes the
        accent tint too, read through ActiveLabel, so the section stays
        marked while one of its pages is open. <x-strux::dropdown.item>
        doesn't set aria-current itself: pass aria-current="page" on the
        active row.

        The trigger is a native <button> (aria-haspopup="menu"), named by
        its visible text; the menu has role="menu" and is labelled by it.

    Examples
        <x-strux::subnav.dropdown label="Releases" icon="phosphor-package" badge="2">
            <x-strux::dropdown.item href="/releases">All Releases</x-strux::dropdown.item>
            <x-strux::dropdown.item href="/releases/promotions" badge="New">Promotions</x-strux::dropdown.item>
            <x-strux::dropdown.item href="/releases/rollbacks">Rollbacks</x-strux::dropdown.item>
        </x-strux::subnav.dropdown>

        // The trigger is marked because a row inside is the current page
        <x-strux::subnav.dropdown label="Billing" icon="phosphor-receipt">
            <x-strux::dropdown.item href="/billing/plans" active-route="billing.plans">Plans</x-strux::dropdown.item>
            <x-strux::dropdown.item href="/billing/invoices" active aria-current="page">Invoices</x-strux::dropdown.item>
        </x-strux::subnav.dropdown>
--}}
@props([
    'label',
    'icon' => null,
    'badge' => null,
    'badgeColor' => 'brand',
    'active' => false,
    'id' => null,
])

@php
    // Blade renders the slot before this file runs, so an active row inside
    // has already stored its label. Pull it every time, which also clears
    // it, so it can't mark the next dropdown on the page.
    $activeRow = \BoldlyGrow\Starstrux\View\Support\ActiveLabel::pull();
    $isCurrent = $active || filled($activeRow);
    $id ??= 'subnav-dd-' . \Illuminate\Support\Str::slug($label);
@endphp

<div x-data="struxDropdown" data-dropdown data-hover data-state="closed" data-placement="bottom-start" data-offset="10" {{ $attributes->class(['lg:inline-flex']) }}>
    <button
        type="button"
        id="{{ $id }}"
        data-dropdown-trigger
        aria-haspopup="menu"
        aria-expanded="false"
        aria-controls="{{ $id }}-menu"
        @class([
            'group/dropdown-trigger flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-start text-sm font-medium whitespace-nowrap transition-colors lg:w-auto lg:gap-1.5',
            'focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-control',
            'text-subtle hover:bg-muted-hover hover:text-default' => ! $isCurrent,
            'bg-primary/10 text-primary-700 dark:bg-primary/18 dark:text-primary-200' => $isCurrent,
        ])
    >
        @if (filled($icon))
            <x-icon :name="$icon" class="size-4 shrink-0 lg:hidden" aria-hidden="true" />
        @endif

        <span class="min-w-0 truncate">{{ $label }}</span>

        @if (filled($badge))
            <x-strux::badge size="sm" :color="$badgeColor">{{ $badge }}</x-strux::badge>
        @endif

        <x-icon name="phosphor-caret-down" class="ms-auto size-4 shrink-0 transition-transform duration-120 group-aria-expanded/dropdown-trigger:rotate-180 lg:ms-0" aria-hidden="true" />
    </button>

    {{-- Below lg, inline in the folded list (static, shown while data-state is open); from lg, a popover in the
         top layer that fades over 120ms --}}
    <div
        id="{{ $id }}-menu"
        data-dropdown-menu
        data-state="closed"
        popover="manual"
        tabindex="-1"
        role="menu"
        aria-orientation="vertical"
        aria-labelledby="{{ $id }}"
        class="mt-0.5 ms-5 border-s border-base bg-transparent ps-2 text-inherit transition-[opacity,display,overlay] transition-discrete duration-120 focus:outline-hidden max-lg:static max-lg:w-auto max-lg:data-[state=open]:block lg:m-0 lg:w-56 lg:rounded-lg lg:border lg:bg-raised lg:p-1 lg:opacity-0 lg:shadow-md lg:open:opacity-100 lg:starting:open:opacity-0"
    >
        <div class="flex flex-col gap-0.5">{{ $slot }}</div>
    </div>

    @once
        <x-strux::dropdown.script />
    @endonce
</div>
