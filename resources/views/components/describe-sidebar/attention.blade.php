{{--
    <x-strux::describe-sidebar.attention> — Open items that need someone,
    surfaced at the top of a panel: an eyebrow ("Needs attention · 2") over
    a list of .notice callouts.

    Props
        title  string                                                 'Needs attention'
        count  int|string|null — appended as "Title · 2"               null
        icon   icon name                                              'phosphor-warning'
        as     'h3' | 'h4' | 'p' — the title's element                 'h3'

    Slot
        .notice items.
--}}
@props([
    'title' => 'Needs attention',
    'count' => null,
    'icon' => 'phosphor-warning',
    'as' => 'h3',
])

@php
    $tag = in_array($as, ['h3', 'h4', 'p'], true) ? $as : 'h3';
@endphp

<section {{ $attributes->class(['flex flex-col gap-2.5 py-5']) }}>
    <{{ $tag }} class="eyebrow flex items-center gap-1.5 text-xs">
        <x-icon :name="$icon" class="size-3.5 shrink-0" aria-hidden="true" />
        {{ $title }}@if (filled($count)) · {{ $count }}@endif
    </{{ $tag }}>
    <ul class="flex flex-col gap-2.5">{{ $slot }}</ul>
</section>
