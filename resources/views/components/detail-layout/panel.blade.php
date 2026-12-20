{{--
    <x-strux::detail-layout.panel> — A card for either column of a
    <x-strux::detail-layout>: an optional title bar, with a heading and
    actions on the right, over the panel's body.

    Props
        title  string|null — the title bar's heading                       null
        as     'h2' | 'h3' | 'h4' | 'div' — the heading's element          'h2'
        flush  bool — no side padding on the body, for a table or other    false
                 edge-to-edge content

    Slots
        default  the body: <x-strux::detail-layout.section>s, or any      required
                 content
        actions  controls at the end of the title bar (a button, a        optional
                 checkbox, a menu)

    Notes
        A <x-strux::card size="sm">: the title bar is its header, with a
        divider, and only renders when there is a `title` or `actions`. The
        title is a <x-strux::card.title>. Body text is 14px. Attributes
        merge onto the card.

        Sections stacked in the body separate themselves with a hairline;
        the first has none.

    Examples
        <x-strux::detail-layout.panel title="Customer">
            <x-strux::detail-layout.section title="Contact">...</x-strux::detail-layout.section>
            <x-strux::detail-layout.section title="Billing Address">...</x-strux::detail-layout.section>
        </x-strux::detail-layout.panel>

        <x-strux::detail-layout.panel title="History">
            <x-slot:actions>
                <x-strux::checkbox name="show_comments" label="Show Comments" checked />
            </x-slot:actions>
            <x-strux::activity-timeline>
                <x-strux::activity-timeline.event icon="phosphor-flag" at="2026-10-13 11:15">Priority changed to <strong>Urgent</strong></x-strux::activity-timeline.event>
            </x-strux::activity-timeline>
        </x-strux::detail-layout.panel>

        // No title bar, edge-to-edge body
        <x-strux::detail-layout.panel flush>
            <x-strux::tables>...</x-strux::tables>
        </x-strux::detail-layout.panel>
--}}
@props([
    'title' => null,
    'as' => 'h2',
    'flush' => false,
])

@php
    $headingTag = in_array($as, ['h2', 'h3', 'h4', 'div'], true) ? $as : 'h2';
    $hasBar = filled($title) || isset($actions);
@endphp

<x-strux::card size="sm" :attributes="$attributes">
    @if ($hasBar)
        <x-strux::card.header divider>
            @if (filled($title))
                <x-strux::card.title :as="$headingTag">{{ $title }}</x-strux::card.title>
            @endif

            @isset($actions)
                <x-strux::card.action class="flex items-center gap-2">
                    {{ $actions }}
                </x-strux::card.action>
            @endisset
        </x-strux::card.header>
    @endif

    <x-strux::card.body :flush="$flush" class="grow">
        <div class="flex flex-col text-sm">
            {{ $slot }}
        </div>
    </x-strux::card.body>
</x-strux::card>
