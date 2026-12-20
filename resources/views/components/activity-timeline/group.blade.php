{{--
    <x-strux::activity-timeline.group> — A labelled run of entries in a
    <x-strux::activity-timeline>, usually one day. The label sits on the left
    with a hairline running to the right; the connector stops at the group's
    last entry.

    Props
        label  string — "Today", "Yesterday", "Oct 11"            required
        as     'h2' | 'h3' | 'h4' | 'p' — the label's element      'h3'

    Slot
        .item and .event rows.
--}}
@props([
    'label',
    'as' => 'h3',
])

@php
    $tag = in_array($as, ['h2', 'h3', 'h4', 'p'], true) ? $as : 'h3';
@endphp

<li {{ $attributes->class(['col-span-full grid grid-cols-subgrid not-first:pt-7']) }}>
    <div class="col-span-full flex items-center gap-3 pb-4">
        <{{ $tag }} class="eyebrow shrink-0 text-xs">{{ $label }}</{{ $tag }}>
        <span class="h-px grow bg-line-2" aria-hidden="true"></span>
    </div>
    <ol class="col-span-full grid grid-cols-subgrid">
        {{ $slot }}
    </ol>
</li>
