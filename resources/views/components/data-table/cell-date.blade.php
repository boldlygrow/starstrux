{{--
    <x-strux::data-table.cell-date> — A date cell, in mono so dates line up
    and compare at a glance. With `datetime` the date is a <time> element.

    Props
        datetime    string — machine-readable date for <time datetime>,        null
                    e.g. "2026-10-14"; without it the text is a plain <span>

    Slots
        default     the date as shown: YYYY-MM-DD, with "HH:MM UTC" when the   required
                    time matters

    Examples
        <x-strux::data-table.cell-date>2026-10-14</x-strux::data-table.cell-date>

        <x-strux::data-table.cell-date :datetime="$entry->created_at->toIso8601String()">
            {{ $entry->created_at->utc()->format('Y-m-d H:i') }} UTC
        </x-strux::data-table.cell-date>
--}}
@props([
    'datetime' => null,
])

<x-strux::data-table.cell {{ $attributes }}>
    @if (filled($datetime))
        <time datetime="{{ $datetime }}" class="font-mono text-xs leading-5 text-subtle">{{ $slot }}</time>
    @else
        <span class="font-mono text-xs leading-5 text-subtle">{{ $slot }}</span>
    @endif
</x-strux::data-table.cell>
