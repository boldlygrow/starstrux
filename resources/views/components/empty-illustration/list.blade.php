{{--
    <x-strux::empty-illustration.list> — A decorative drawing of three record
    rows, each narrower and fainter than the one above, as if the list
    trails off. <x-strux::empty-illustration> shows it by default; it also
    stands on its own.

    Props
        none — set the width with a w-* class (12rem by default); the rows
        take the width they are given

    Notes
        Hidden from screen readers. The rows are base tiles with a base edge
        and placeholder bars in the base line colour, so they sit right on a
        card or the page in both modes.

    Examples
        <x-strux::empty-illustration.list />
        <x-strux::empty-illustration.list class="w-36" />
--}}
@php
    // Front row first: width, fade, then the two placeholder lines' widths
    $rows = [
        ['w-full', 'opacity-100', 'w-3/5', 'w-4/5'],
        ['w-11/12', 'opacity-60', 'w-1/2', 'w-3/4'],
        ['w-5/6', 'opacity-30', 'w-2/5', 'w-2/3'],
    ];
    // A caller's width replaces the default instead of competing with it
    $sized = (bool) preg_match('/(?:^|\s)w-/', (string) $attributes->get('class'));
@endphp

<div aria-hidden="true" {{ $attributes->class(['flex shrink-0 flex-col items-center gap-1.5', 'w-48' => ! $sized]) }}>
    @foreach ($rows as [$width, $fade, $first, $second])
        <div class="{{ $width }} {{ $fade }} flex items-center gap-2 rounded-lg border border-base bg-base p-2 shadow-2xs">
            <span class="size-6 shrink-0 rounded-md bg-(--border-base)"></span>
            <span class="flex grow flex-col gap-1">
                <span class="{{ $first }} h-1.5 rounded-full bg-(--border-base)"></span>
                <span class="{{ $second }} h-1.5 rounded-full bg-(--border-base)"></span>
            </span>
        </div>
    @endforeach
</div>
