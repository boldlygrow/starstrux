{{--
    <x-strux::mega-menu.item> — Anchor row inside an <x-strux::mega-menu.column>.

    Renders an `<a>` with an optional leading icon, the link label (default
    slot), and an optional secondary description line beneath. Styled to
    match the dropdown-item tokens used elsewhere in the app.

    Props
        href           string — link target.                                    required
        icon           string — Blade-icons name (phosphor-* etc.). Omit for no icon.   null
        description    string — secondary text shown beneath the label.        null
        current        bool   — marks the link as current page (aria-current). false
        active         bool   — marks this item as the active selection within  false
                       the parent <x-strux::mega-menu>. Styles the row with the
                       primary brand color and (importantly) becomes the
                       visible label of the parent's trigger button — so
                       callers don't have to compute the trigger label by
                       hand.
        activeRoute    string — route name pattern; when the current request    null
                       matches it (via `request()->routeIs($activeRoute)`),
                       this item is treated as active. Accepts wildcards,
                       e.g. `'workspaces.users.*'`. Combined with `active`
                       via OR — either one being true marks the item active.
        badge          string — right-aligned soft pill (e.g. "Beta", "Pro").  null
        badgeColor     any x-badge color — gray | red | yellow | green |       'gray'
                       blue | indigo | purple | pink
        disabled       bool   — render as inert + dimmed (no navigation).      false

    Slots
        Default slot — link label.

    Notes
        Disabled handling mirrors x-dropdown.item: an <a> has no native
        equivalent, so we drop `href`, set `aria-disabled="true"`, and apply
        opacity/pointer-events classes.

    Examples
        <x-strux::mega-menu.item href="/runtimes" icon="phosphor-cube">Runtimes</x-strux::mega-menu.item>

        <x-strux::mega-menu.item href="{{ route('workspaces.users.index') }}" active-route="workspaces.users.*">
            Users
        </x-strux::mega-menu.item>

        <x-strux::mega-menu.item
            href="/observability"
            icon="phosphor-chart-line"
            description="Logs, traces, and metrics in one place."
        >
            Observability
        </x-strux::mega-menu.item>

        <x-strux::mega-menu.item href="{{ route('docs') }}" :current="request()->routeIs('docs')">
            Documentation
        </x-strux::mega-menu.item>

        <x-strux::mega-menu.item href="/labs" icon="phosphor-flask" badge="Beta" badgeColor="blue">
            Labs
        </x-strux::mega-menu.item>

        <x-strux::mega-menu.item href="/eu" icon="phosphor-globe" badge="Coming soon" disabled>
            EU region
        </x-strux::mega-menu.item>
--}}
@props([
    'href',
    'icon' => null,
    'description' => null,
    'current' => false,
    'active' => false,
    'activeRoute' => null,
    'badge' => null,
    'badgeColor' => 'gray',
    'disabled' => false,
])

@php
    $active = $active || ($activeRoute && request()->routeIs($activeRoute));

    if ($active) {
        \BoldlyGrow\Starstrux\View\Support\ActiveLabel::set(trim(strip_tags((string) $slot)));
    }

    $iconClasses = $active
        ? 'text-brand mt-0.5 size-4 shrink-0'
        : 'text-foreground group-hover:text-foreground mt-0.5 size-4 shrink-0';
@endphp

<a
    @if (! $disabled) href="{{ $href }}" @endif
    @if ($current) aria-current="page" @endif
    @if ($disabled) aria-disabled="true" tabindex="-1" @endif
    {{ $attributes->class([
        'whitespace-nowrap text-dropdown-item-foreground hover:bg-dropdown-item-hover focus:bg-dropdown-item-focus aria-[current=page]:bg-dropdown-item-hover focus:outline-hidden group flex items-start gap-x-3 rounded-lg px-2.5 py-1.5 text-sm',
        'opacity-50 cursor-not-allowed' => $disabled,
    ]) }}
>
    @if ($icon)
        @php
            $hasLightDarkVariants = str_starts_with($icon, 'selfhst-')
                && ! str_ends_with($icon, '-light')
                && ! str_ends_with($icon, '-dark');
        @endphp
        @if ($hasLightDarkVariants)
            <x-icon name="{{ $icon }}-dark" class="{{ $iconClasses }} dark:hidden" />
            <x-icon name="{{ $icon }}-light" class="{{ $iconClasses }} hidden dark:block" />
        @else
            <x-icon name="{{ $icon }}" class="{{ $iconClasses }}" />
        @endif
    @endif
    <span class="flex grow flex-col">
        <span class="flex items-center justify-between gap-x-2">
            <span @class(['font-normal', 'text-brand' => $active, 'text-foreground' => ! $active])>
                {{ $slot }}
            </span>
            @if (filled($badge))
                <x-strux::badge size="sm" :color="$badgeColor" class="shrink-0">{{ $badge }}</x-strux::badge>
            @endif
        </span>
        @if ($description)
            <span class="text-muted-foreground mt-0.5 text-xs">
                {{ $description }}
            </span>
        @endif
    </span>
</a>
