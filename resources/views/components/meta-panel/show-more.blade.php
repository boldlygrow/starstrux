{{--
    <x-strux::meta-panel.show-more> — Reveals the rest of a long meta-panel
    list: a quiet toggle row, and the extra rows collapsed under it. Once the
    rows are shown the toggle goes away; the list stays open until the page
    reloads.

    Props
        label    string — the toggle's text ("4 more teammates")              'Show more'
        icon     string — Phosphor icon before the text                       'phosphor-dots-three'
        id       string — id of the collapsed region; the toggle is           derived
                 `{id}-toggle`. Derived from the label and the rows, so it
                 stays the same across Livewire renders; pass one when two
                 lists on a page hold the same rows
        gap      '1' | '2' | '3' — space between the revealed rows; match     '2'
                 the section's `gap`

    Slots
        default  the rows to reveal

    Notes
        The `struxDisclosure` Alpine component does the work
        (<x-strux::disclosure.script>, CSP-safe): the toggle is a button with
        `aria-expanded` and `aria-controls`; pressing it opens the region
        (its height animates over 200ms), hides the toggle and moves focus to
        the first control in the revealed rows, or to the region itself when
        they hold none, so focus never drops to the page. The region carries
        x-cloak until then. A Livewire morph keeps it open.

        Put it last in the section's slot: the rows that always show go
        above it, the rest inside it.

    Examples
        <x-strux::meta-panel.section title="Teammates" gap="3">
            <x-strux::meta-panel.entity name="Rachel Doe" meta="Platform team" initials="RD" />
            <x-strux::meta-panel.entity name="Anna Richter" meta="Billing team" initials="AR" />

            <x-strux::meta-panel.show-more label="2 more teammates" gap="3">
                <x-strux::meta-panel.entity name="Bob Dean" meta="Data team" initials="BD" />
                <x-strux::meta-panel.entity name="Ella Laudrup" meta="Support team" initials="EL" />
            </x-strux::meta-panel.show-more>
        </x-strux::meta-panel.section>
--}}
@props([
    'label' => 'Show more',
    'icon' => 'phosphor-dots-three',
    'id' => null,
    'gap' => '2',
])

@php
    $regionId = filled($id) ? $id : 'meta-panel-more-' . substr(md5($label . '|' . $slot), 0, 10);

    $rowGap = match ((string) $gap) {
        '1' => 'gap-1',
        '3' => 'gap-3',
        default => 'gap-2',
    };
@endphp

<div data-slot="meta-panel-more" x-data="struxDisclosure" data-strux-disclosure {{ $attributes }}>
    <button
        type="button"
        id="{{ $regionId }}-toggle"
        class="flex w-full items-center gap-2.5 rounded-md px-1.5 py-1 text-start text-sm font-normal text-subtle transition-colors duration-[120ms] hover:bg-muted hover:text-default focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control"
        aria-expanded="false"
        aria-controls="{{ $regionId }}"
        x-on:click="disclosureReveal"
        x-bind:aria-expanded="disclosureAriaExpanded"
        x-show="disclosureCollapsed"
    >
        <x-icon :name="$icon" class="size-4 shrink-0" aria-hidden="true" />
        <span>{{ $label }}</span>
    </button>

    <div
        id="{{ $regionId }}"
        role="region"
        aria-labelledby="{{ $regionId }}-toggle"
        tabindex="-1"
        class="w-full overflow-hidden outline-hidden"
        x-cloak
        x-show="disclosureOpen"
        x-collapse.duration.200ms
    >
        <div class="flex flex-col {{ $rowGap }}">
            {{ $slot }}
        </div>
    </div>
</div>
@once
    <x-strux::disclosure.script />
@endonce
