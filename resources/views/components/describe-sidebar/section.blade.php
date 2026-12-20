{{--
    <x-strux::describe-sidebar.section> — One block of rows under its title: a
    labelled hairline (<x-strux::divider-hr-labeled variant="section">), the
    uppercase title with a line running from it to the edge.

    Props
        title   string|null — the title ("Identity")                    null
        icon    icon name|null — before the title                       null
        count   int|string|null — appended as "Title · 4"               null
        fields  bool — wrap the rows in a <dl> (label/value .items).
                Pass false for other content (cards, lists)             true
        as      'h3' | 'h4' | 'p' — the title's element                 'h3'

    Slots
        default  .item rows, or any content with :fields="false"
        action   small link at the end of the title row ("View all")    optional
--}}
@props([
    'title' => null,
    'icon' => null,
    'count' => null,
    'fields' => true,
    'as' => 'h3',
])

@php
    $tag = in_array($as, ['h3', 'h4', 'p'], true) ? $as : 'h3';
    $body = $fields ? 'dl' : 'div';
@endphp

<section {{ $attributes->class(['flex flex-col gap-3 pt-2 pb-4 first:pt-0']) }}>
    @if (filled($title) || isset($action))
        <div class="strux-describe-section-title flex items-center gap-3">
            @if (filled($title))
                <x-strux::divider-hr-labeled variant="section" :as="$tag" spacing="sm" class="min-w-0 flex-1">
                    <span class="flex items-center gap-1.5">
                        @if (filled($icon))<x-icon :name="$icon" class="size-3.5 shrink-0" aria-hidden="true" />@endif
                        {{ $title }}@if (filled($count)) · {{ $count }}@endif
                    </span>
                </x-strux::divider-hr-labeled>
            @else
                <div class="flex-1"></div>
            @endif
            @isset($action)
                <div class="shrink-0 text-xs">{{ $action }}</div>
            @endisset
        </div>
    @endif
    <{{ $body }} class="flex flex-col gap-3">{{ $slot }}</{{ $body }}>
</section>
