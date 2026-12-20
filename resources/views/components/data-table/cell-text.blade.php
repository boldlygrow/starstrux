{{--
    <x-strux::data-table.cell-text> — A wrapping text cell: a title over body
    text, with room above for a rating or images and below for a reply.

    Props
        title       string — the line above the body                           null
        clamp       int|null — show at most this many body lines (1 to 5),     null
                    ending in an ellipsis

    Slots
        top         above the title, e.g. <x-strux::data-table.rating>         optional
        default     the body text                                              required
        footer      below the body, e.g. <x-strux::data-table.reply>           optional

    Notes
        The cell wraps and takes the width the other columns leave. Give its
        header cell a minimum width (class="min-w-80") so the text keeps a
        readable line length when the table is narrow.

        A clamp hides text visually only; screen readers still read all of it.

    Examples
        <x-strux::data-table.cell-text title="Clear Setup Guide">
            <x-slot:top>
                <x-strux::data-table.rating :value="5" />
            </x-slot:top>
            The guide got our first tenant running in under ten minutes.
            <x-slot:footer>
                <x-strux::data-table.reply>Thanks. We're adding the database steps next.</x-strux::data-table.reply>
            </x-slot:footer>
        </x-strux::data-table.cell-text>

        // Two lines at most
        <x-strux::data-table.cell-text title="Slow Exports" :clamp="2">
            Exports over 10,000 rows take several minutes and the page shows no progress while they run.
        </x-strux::data-table.cell-text>
--}}
@props([
    'title' => null,
    'clamp' => null,
])

@php
    // Literal class names, so Tailwind finds them.
    $clampClass = match ((int) $clamp) {
        1 => 'line-clamp-1',
        2 => 'line-clamp-2',
        3 => 'line-clamp-3',
        4 => 'line-clamp-4',
        5 => 'line-clamp-5',
        default => null,
    };
@endphp

<x-strux::data-table.cell :nowrap="false" {{ $attributes }}>
    <div class="flex flex-col gap-1">
        @isset($top)
            <div class="mb-1">{{ $top }}</div>
        @endisset

        @if (filled($title))
            <span class="font-medium text-default">{{ $title }}</span>
        @endif

        <div class="{{ trim('font-normal text-subtle ' . $clampClass) }}">{{ $slot }}</div>

        @isset($footer)
            <div class="mt-2">{{ $footer }}</div>
        @endisset
    </div>
</x-strux::data-table.cell>
