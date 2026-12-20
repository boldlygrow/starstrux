{{--
    <x-strux::empty-illustration.bars> — A decorative, faint bar chart over a
    baseline, for empty analytics and chart panes.
    <x-strux::empty-illustration variant="bars"> shows it; it also stands on
    its own.

    Props
        none — set the width with a w-* class (12rem by default); the height
        follows at a 3:1 ratio

    Notes
        Hidden from screen readers. The bars are the strong line colour and
        the baseline the base line, translucent ink in light mode and white
        in dark, so the drawing stays quiet on any surface.

    Examples
        <x-strux::empty-illustration.bars />
        <x-strux::empty-illustration.bars class="w-36" />
--}}
@php
    // Bar heights left to right, as a share of the drawing's height
    $bars = ['h-2/5', 'h-3/5', 'h-1/2', 'h-4/5', 'h-1/3', 'h-2/3', 'h-full', 'h-1/2', 'h-3/4', 'h-1/4'];
    // A caller's width replaces the default instead of competing with it
    $sized = (bool) preg_match('/(?:^|\s)w-/', (string) $attributes->get('class'));
@endphp

<div aria-hidden="true" {{ $attributes->class(['flex aspect-3/1 shrink-0 items-end gap-1 border-b border-base px-1', 'w-48' => ! $sized]) }}>
    @foreach ($bars as $height)
        <span class="{{ $height }} flex-1 rounded-t-xs bg-(--border-strong)"></span>
    @endforeach
</div>
