{{--
    <x-strux::event-timeline.group> — A day heading between the entries of an
    <x-strux::event-timeline> ("Today", "2026-10-13"), with a hairline running
    to the right.

    Props
        as    'h3' | 'h4' | 'div' — the label's element                  'h3'

    Slots
        default  the label

    Notes
        One of the timeline's list items, a sibling of the entries, so it
        breaks the connector line: the day before it ends, the next begins.
        A group that opens the timeline has no space above it. Use 'h4'
        when the timeline sits under an h3, and 'div' when the labels
        shouldn't be headings at all. Attributes merge onto the list item.

    Examples
        <x-strux::event-timeline.group>Today</x-strux::event-timeline.group>
        <x-strux::event-timeline.group>2026-10-13</x-strux::event-timeline.group>
        <x-strux::event-timeline.group as="h4">Last Week</x-strux::event-timeline.group>
--}}
@props([
    'as' => 'h3',
])

@php
    $tag = in_array($as, ['h3', 'h4', 'div'], true) ? $as : 'h3';
@endphp

<li {{ $attributes->class(['flex items-center gap-3 pb-4 not-first:pt-2']) }}>
    <{{ $tag }} class="eyebrow shrink-0 text-xs">{{ $slot }}</{{ $tag }}>
    <span class="grow border-t border-subtle" aria-hidden="true"></span>
</li>
