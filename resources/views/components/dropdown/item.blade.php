{{--
    <x-strux::dropdown.item> — Single row inside an <x-strux::dropdown> menu.

    Renders as <a> by default (when `href` is set or `as` is omitted with a
    URL) or <button> when `as="button"`. Use the button form for actions
    that don't navigate (Livewire wire:click handlers, JS handlers, etc.).

    Props
        as          'a' | 'button'                                              'a'
        href        string — required when as='a'                               null
        type        'button' | 'submit' — only applies when as='button'.        'button'
                    Use 'submit' to submit a wrapping <form>.
        icon        icon name — leading icon                                    null
        suffixIcon  icon name — trailing icon (e.g. phosphor-arrow-up-right)    null
        badge       string — right-aligned soft pill (e.g. "Beta", "Pro")       null
        badgeColor  any <x-strux::badge> color — gray | red | yellow | green |         'gray'
                    blue | indigo | purple | pink
        disabled    bool — render as inert + dimmed (no navigation/click)       false
        active      bool — marks the row as the current selection (brand-       false
                    colored text/icon). When the parent <x-strux::dropdown> has the
                    `nav` flag, this item's text also drives the trigger
                    button label.
        activeRoute string — route-name pattern; when matched via              null
                    `request()->routeIs($activeRoute)`, the item is active
                    automatically. Wildcards supported, e.g. 'users.*'.
        external    bool — opens link in a new tab + rel="noopener noreferrer" false
                    (only meaningful when as='a')

    Notes
        Inside an <x-strux::dropdown>, items are wrapped by the menu container that
        owns role="menu", so each item carries role="menuitem" automatically,
        and tabindex="-1": the menu moves focus between its items with the
        arrow keys, and Tab leaves the menu. Keyboard focus shows the 2px
        accent outline inside the row, over its tint.

        Disabled handling: <button> uses the native `disabled` attribute;
        <a> has no native equivalent, so we drop `href`, set
        `aria-disabled="true"`, and apply opacity/pointer-events classes.
        The arrow keys and typeahead skip a disabled item.

        For destructive actions, layer extra classes via $attributes:
            <x-strux::dropdown.item as="button" class="text-destructive hover:bg-destructive/10" wire:click="delete">

    Examples
        <x-strux::dropdown.item href="/profile">Profile</x-strux::dropdown.item>
        <x-strux::dropdown.item href="/billing" icon="phosphor-credit-card">Billing</x-strux::dropdown.item>
        <x-strux::dropdown.item as="button" wire:click="logout">Sign out</x-strux::dropdown.item>
        <x-strux::dropdown.item href="https://docs.example.com" suffixIcon="phosphor-arrow-up-right" external>Docs</x-strux::dropdown.item>
        <x-strux::dropdown.item href="/eu" badge="Coming soon" disabled>EU region</x-strux::dropdown.item>
        <x-strux::dropdown.item href="/labs" badge="Beta" badgeColor="blue">Labs</x-strux::dropdown.item>
--}}
@props([
    'as' => 'a',
    'href' => null,
    'type' => 'button',
    'icon' => null,
    'suffixIcon' => null,
    'badge' => null,
    'badgeColor' => 'gray',
    'disabled' => false,
    'active' => false,
    'activeRoute' => null,
    'external' => false,
])

@php
    $tag = $as === 'button' ? 'button' : 'a';
    $active = $active || ($activeRoute && request()->routeIs($activeRoute));

    if ($active) {
        \BoldlyGrow\Starstrux\View\Support\ActiveLabel::set(trim(strip_tags((string) $slot)));
    }

    $itemClasses = 'flex items-center gap-x-3.5 py-1.5 px-3 rounded-lg text-sm text-dropdown-item-foreground hover:bg-dropdown-item-hover focus:bg-dropdown-item-focus focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-control';
@endphp

<{{ $tag }}
    role="menuitem"
    @if ($tag === 'a')
        @if (! $disabled) href="{{ $href }}" @endif
        @if ($external) target="_blank" rel="noopener noreferrer" @endif
    @else
        type="{{ $type }}"
        @if ($disabled) disabled @endif
    @endif
    tabindex="-1"
    @if ($disabled) aria-disabled="true" @endif
    {{ $attributes->class([
        $itemClasses,
        'w-full text-left' => $tag === 'button',
        'opacity-50 cursor-not-allowed' => $disabled,
        'text-brand' => $active,
    ]) }}
>
    @if (filled($icon))
        <x-icon :name="$icon" @class(['size-4 shrink-0', 'text-brand' => $active]) />
    @endif

    <span @class(['grow', 'text-brand' => $active])>{{ $slot }}</span>

    @if (filled($badge))
        <x-strux::badge size="sm" :color="$badgeColor">{{ $badge }}</x-strux::badge>
    @endif

    @if (filled($suffixIcon))
        <x-icon :name="$suffixIcon" class="size-4 shrink-0" />
    @endif
</{{ $tag }}>
