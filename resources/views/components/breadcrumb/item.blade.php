{{--
    <x-strux::breadcrumb.item> — Single breadcrumb crumb.

    Renders an <li> with a leading chevron separator (suppressed on the first
    crumb via the `:not(:first-child)` selector below). Renders an <a> when
    `href` is provided, otherwise a <span>. The current page should pass
    `current` (and omit `href`) — it gets `aria-current="page"` and the
    foreground text token rather than the muted/link styling.

    Props
        href      string — link target. Omit for non-link (typically last) crumb.   null
        icon      string — leading phosphor icon name (e.g. 'phosphor-house').      null
        current   bool   — marks this item as the current page (no link, distinct   false
                           styling, aria-current="page").
        muted     bool   — render the non-link variant in the muted-foreground      false
                           color instead of the default foreground token.
        external  bool   — opens link in a new tab + rel="noopener noreferrer"      false
                           (only meaningful when `href` is set and not `current`).

    Notes
        - The chevron lives inside the <li> and is hidden on the first child via
          a Tailwind `[&:not(:first-child)>...]`-style class, so the parent
          breadcrumb doesn't need to know item ordering.
        - When `current` is true and `href` is also passed, `href` is ignored —
          a <span> is rendered with aria-current="page".
        - Pair with <x-strux::breadcrumb> (root). Standalone use is supported but the
          outer <nav><ol> wrapping is required for accessibility.

    Examples
        <x-strux::breadcrumb.item href="/">Home</x-strux::breadcrumb.item>

        <x-strux::breadcrumb.item href="/projects" icon="phosphor-folder">
            Projects
        </x-strux::breadcrumb.item>

        <x-strux::breadcrumb.item current icon="phosphor-user">Profile</x-strux::breadcrumb.item>

        <x-strux::breadcrumb.item href="https://docs.example.com" external>Docs</x-strux::breadcrumb.item>
--}}
@props([
    'href' => null,
    'icon' => null,
    'current' => false,
    'muted' => false,
    'external' => false,
])

<li {{ $attributes->class(['inline-flex items-center gap-x-1']) }}>
    {{-- Chevron separator — hidden on the first crumb. --}}
    <x-icon
        name="phosphor-dot"
        class="hidden [li:not(:first-child)>&]:block size-3.5 shrink-0 text-muted-foreground-2"
        aria-hidden="true"
    />

    @if ($current || ! $href)
        <span
            class="inline-flex items-center gap-x-1 {{ $muted ? 'text-muted-foreground' : 'text-foreground' }}"
            @if ($current) aria-current="page" @endif
        >
            @if ($icon)
                <x-icon :name="$icon" class="size-4 shrink-0" aria-hidden="true" />
            @endif
            {{ $slot }}
        </span>
    @else
        <a
            href="{{ $href }}"
            @if ($external) target="_blank" rel="noopener noreferrer" @endif
            class="inline-flex items-center gap-x-1 {{ $muted ? 'text-muted-foreground' : 'text-primary' }} underline-offset-3 hover:text-primary-hover hover:underline hover:decoration-dashed focus:outline-hidden focus:text-primary-focus transition-colors"
        >
            @if ($icon)
                <x-icon :name="$icon" class="size-4 shrink-0" aria-hidden="true" />
            @endif
            {{ $slot }}
        </a>
    @endif
</li>
