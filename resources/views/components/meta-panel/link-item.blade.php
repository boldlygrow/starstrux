{{--
    <x-strux::meta-panel.link-item> — A boxed link in a meta-panel list: an
    icon tile, the label and a caret, the whole box clickable.

    Props
        href         string — where it goes                                   required
        icon         string — Phosphor icon name for the tile                  null
        iconClass    string — the icon's colour utility                        'text-primary'
                     (text-icon-subtle for a quieter tile)
        external     bool — opens in a new tab, rel="noopener noreferrer"      false

    Slots
        media        replaces the icon tile (a logo, an avatar)
        default      the label

    Notes
        The caret is decorative and flips in right-to-left layouts.

    Examples
        <x-strux::meta-panel.link-item href="/docs/getting-started" icon="phosphor-book-open">Getting Started Guide</x-strux::meta-panel.link-item>

        <x-strux::meta-panel.link-item href="/support" icon="phosphor-lifebuoy" icon-class="text-icon-subtle">
            Contact Support
        </x-strux::meta-panel.link-item>

        <x-strux::meta-panel.link-item href="https://status.example.com" icon="phosphor-pulse" external>
            Service Status
        </x-strux::meta-panel.link-item>
--}}
@props([
    'href',
    'icon' => null,
    'iconClass' => 'text-primary',
    'external' => false,
])

<a
    href="{{ $href }}"
    data-slot="meta-panel-link"
    @if ($external) target="_blank" rel="noopener noreferrer" @endif
    {{ $attributes->class([
        'flex items-center gap-3 rounded-lg border border-base px-2.5 py-2 text-sm font-medium text-default',
        'transition-colors duration-[120ms] hover:bg-muted',
        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control',
    ]) }}
>
    @isset($media)
        <span class="flex shrink-0 items-center">{{ $media }}</span>
    @elseif (filled($icon))
        <span class="flex size-7 shrink-0 items-center justify-center rounded-md bg-muted">
            <x-icon :name="$icon" class="size-4 {{ $iconClass }}" aria-hidden="true" />
        </span>
    @endisset

    <span class="min-w-0 grow">{{ $slot }}</span>

    <x-icon name="phosphor-caret-right" class="size-4 shrink-0 text-icon-subtle rtl:-scale-x-100" aria-hidden="true" />
</a>
