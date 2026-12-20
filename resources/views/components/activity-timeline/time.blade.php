{{--
    <x-strux::activity-timeline.time> — The time stamp on an .item or .event
    row: "YYYY-MM-DD HH:MM UTC" in mono, with an ISO datetime attribute.
    Used by .item and .event; not usually called directly.

    Props
        at        DateTimeInterface|string|null — converted to UTC; a string
                  without an offset is read in the app's timezone      null
        time      string|null — shown as is instead of `at`'s format   null
        datetime  string|null — overrides the derived datetime         null
    Renders nothing when there is neither `at` nor `time`.
--}}
@props([
    'at' => null,
    'time' => null,
    'datetime' => null,
])

@php
    $label = $time;
    $iso = $datetime;
    if (filled($at)) {
        $moment = ($at instanceof \DateTimeInterface
            ? \DateTimeImmutable::createFromInterface($at)
            : new \DateTimeImmutable($at))->setTimezone(new \DateTimeZone('UTC'));
        $label ??= $moment->format('Y-m-d H:i').' UTC';
        $iso ??= $moment->format('Y-m-d\TH:i\Z');
    }
@endphp

@if (filled($label))
    <time {{ $attributes->class(['shrink-0 whitespace-nowrap font-mono text-xs font-normal']) }} @if (filled($iso)) datetime="{{ $iso }}" @endif>{{ $label }}</time>
@endif
