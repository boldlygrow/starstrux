{{--
    <x-strux::meta-panel.detail> — One fact in a meta-panel: a quiet icon and
    a value (the slot), as text or as a link.

    Props
        icon        string — Phosphor icon name                                null
        label       string — what the value is ("Email", "Time Zone"), read    null
                    to screen readers before the value and hidden on screen.
                    Set it: the icon is decorative and says nothing on its own
        href        string — makes the value a link                            null
        external    bool — opens the link in a new tab, rel="noopener          false
                    noreferrer"

    Slots
        default     the value

    Notes
        Only the value is the link, not the whole row; it's padded to a 24px
        target without moving the line. Long values (URLs,
        emails) wrap anywhere rather than overflow the panel.

    Examples
        <x-strux::meta-panel.detail icon="phosphor-buildings" label="Organization">Northwind Labs</x-strux::meta-panel.detail>
        <x-strux::meta-panel.detail icon="phosphor-map-pin" label="Location">Leeds, United Kingdom</x-strux::meta-panel.detail>
        <x-strux::meta-panel.detail icon="phosphor-clock" label="Time Zone">Europe/London (UTC+00:00)</x-strux::meta-panel.detail>
        <x-strux::meta-panel.detail icon="phosphor-envelope" label="Email" href="mailto:priya.shah@example.com">priya.shah@example.com</x-strux::meta-panel.detail>
        <x-strux::meta-panel.detail icon="phosphor-link" label="Website" href="https://example.com/team" external>example.com/team</x-strux::meta-panel.detail>
--}}
@props([
    'icon' => null,
    'label' => null,
    'href' => null,
    'external' => false,
])

<div data-slot="meta-panel-detail" {{ $attributes->class(['flex items-start gap-2.5 text-sm']) }}>
    @if (filled($icon))
        {{-- 20px box = one line of 14px text, so the icon centres on the first line --}}
        <span class="flex h-5 shrink-0 items-center">
            <x-icon :name="$icon" class="size-4 text-icon-subtle" aria-hidden="true" />
        </span>
    @endif

    @if (filled($href))
        <a
            href="{{ $href }}"
            @if ($external) target="_blank" rel="noopener noreferrer" @endif
            class="-my-0.5 min-w-0 rounded-sm py-0.5 text-primary underline-offset-3 [overflow-wrap:anywhere] hover:text-primary-hover hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control"
        >
            @if (filled($label))<span class="sr-only">{{ $label }}: </span>@endif{{ $slot }}
        </a>
    @else
        <span class="min-w-0 text-default [overflow-wrap:anywhere]">
            @if (filled($label))<span class="sr-only">{{ $label }}: </span>@endif{{ $slot }}
        </span>
    @endif
</div>
