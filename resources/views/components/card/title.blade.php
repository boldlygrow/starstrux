{{--
    <x-strux::card.title> — Card heading text.

    Props
        as    'div' | 'h1' | 'h2' | 'h3' | 'h4' | 'h5' | 'h6' | 'section'    'h2'

    Notes
        Heading level. A card title is an `h2` by default, because most
        cards are the page's top-level sections, straight under the page
        header's `h1`. Inside <x-strux::page-body level="3"> the default
        follows the body (`h3`), so a section of nested cards sets the
        level once. An explicit `as` always wins. A card nested under
        another heading on the page sets `as="h3"` (or deeper), so the
        outline never skips a level (WCAG 1.3.1, axe `heading-order`).

        The level reaches card titles written in the page-body's own Blade.
        A card inside a Livewire component re-renders on its own, without
        the page-body around it, so give that card's title an explicit `as`.

        Default look (20px semibold (600) on a 24px line, foreground, in
        every card size) comes from resources/css/components/card.css
        in the components layer, so the tag never changes how it looks and
        any utility you pass wins, such as class="text-3xl tabular-nums" for a
        stat-style title.

        as="section" renders the centered uppercase pill that sits on the
        card's top border. Pair it with <x-strux::card section>.

    Examples
        <x-strux::card.title>Active users</x-strux::card.title>
        <x-strux::card.title as="h3">Nested under a section heading</x-strux::card.title>
        <x-strux::card.title class="text-3xl tabular-nums">1,247</x-strux::card.title>
--}}
@aware(['level' => null])
@props([
    'level' => null,
    'as' => null,
])

@php
    // The page-body's level (2 to 6) sets the default; anything else, such as
    // an unrelated `level` on another ancestor component, is ignored.
    $level = filter_var($level, FILTER_VALIDATE_INT, ['options' => ['min_range' => 2, 'max_range' => 6]]);
    $as = filled($as) ? $as : 'h' . ($level ?: 2);
@endphp

@if ($as == 'section')
    <div
        data-slot="card-section-title"
        {{ $attributes->class([
            'eyebrow text-xs font-mono text-center',
            'border rounded-sm px-8 py-2 mx-auto -mt-9.5 group-data-[size=sm]/card:-mt-8 bg-card',
        ]) }}
    >
        {{ $slot }}
    </div>
@else
    <{{ $as }} data-slot="card-title" {{ $attributes }}>
        {{ $slot }}
    </{{ $as }}>
@endif
