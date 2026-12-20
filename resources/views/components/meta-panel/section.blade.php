{{--
    <x-strux::meta-panel.section> — One block of a <x-strux::meta-panel>: an
    optional heading over a column of rows (details, entities, link items or
    anything block-level).

    Props
        title        string — the heading; leave it out to put your own        null
                     <x-strux::meta-panel.section-header> (or none) in the slot
        muted        bool — the quieter heading style                          false
        headingAs    string — the heading's tag when `title` is set            'h2'
        gap          '1' | '2' | '3' — space between rows: 4, 8 or 12px        '2'

    Slots
        default      the rows

    Notes
        The section pads 16px above and below, except at the panel's top and
        bottom, so the hairlines the panel draws between sections sit midway.

        Pick `gap` for the rows: 2 for details and link items, 3 for entity
        rows with avatars, 1 for tight lists of chips.

    Examples
        <x-strux::meta-panel.section title="About">
            <x-strux::meta-panel.detail icon="phosphor-clock" label="Time Zone">Europe/London (UTC+00:00)</x-strux::meta-panel.detail>
        </x-strux::meta-panel.section>

        <x-strux::meta-panel.section title="Teammates" gap="3">
            <x-strux::meta-panel.entity name="Anna Richter" meta="Billing team" initials="AR" />
        </x-strux::meta-panel.section>

        <x-strux::meta-panel.section title="Help Topics" muted>
            <x-strux::meta-panel.link-item href="/support" icon="phosphor-lifebuoy">Contact Support</x-strux::meta-panel.link-item>
        </x-strux::meta-panel.section>
--}}
@props([
    'title' => null,
    'muted' => false,
    'headingAs' => 'h2',
    'gap' => '2',
])

@php
    $rowGap = match ((string) $gap) {
        '1' => 'gap-1',
        '3' => 'gap-3',
        default => 'gap-2',
    };
@endphp

<section
    data-slot="meta-panel-section"
    {{ $attributes->class(['flex flex-col gap-3 py-4 first:pt-0 last:pb-0']) }}
>
    @if (filled($title))
        <x-strux::meta-panel.section-header :as="$headingAs" :muted="$muted">{{ $title }}</x-strux::meta-panel.section-header>
    @endif

    <div class="flex flex-col {{ $rowGap }}">
        {{ $slot }}
    </div>
</section>
