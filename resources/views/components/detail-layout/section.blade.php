{{--
    <x-strux::detail-layout.section> — One block of a
    <x-strux::detail-layout.panel>'s body: an optional heading row (a label
    and an action) over its content. Stacked sections are separated by a
    hairline; the first one has none.

    Props
        title  string|null — the section's label                           null
        as     'h3' | 'h4' | 'div' — the label's element                   'h3'
        tight  bool — closer spacing (8px instead of 16px either side of   false
                 the hairline, 4px between items instead of 8px), for
                 sections of link rows, which carry their own padding

    Slots
        default  the content                                               required
        action   a small control at the end of the heading row (an Edit   optional
                 link)

    Notes
        The heading row renders when there is a `title` or an `action`.
        The label is an eyebrow, the house label for a group in a side
        column.

    Examples
        <x-strux::detail-layout.section tight>
            <x-strux::detail-layout.row :href="route('orders.index', ['customer' => $customer])" icon="phosphor-basket">
                7 Orders
            </x-strux::detail-layout.row>
        </x-strux::detail-layout.section>

        <x-strux::detail-layout.section title="Shipping Address">
            <x-slot:action>
                <x-strux::text-link :href="route('orders.shipping.edit', $order)">Edit</x-strux::text-link>
            </x-slot:action>
            <x-strux::detail-layout.address>
                Northwind Labs<br>
                12 Harbour Street<br>
                Leith, EH6 6QB, United Kingdom
            </x-strux::detail-layout.address>
        </x-strux::detail-layout.section>
--}}
@props([
    'title' => null,
    'as' => 'h3',
    'tight' => false,
])

@php
    $headingTag = in_array($as, ['h3', 'h4', 'div'], true) ? $as : 'h3';
@endphp

<div data-slot="detail-layout-section" {{ $attributes->class([
    'flex flex-col not-first:border-t not-first:border-subtle',
    'gap-1 not-first:mt-2 not-first:pt-2' => $tight,
    'gap-2 not-first:mt-4 not-first:pt-4' => ! $tight,
]) }}>
    @if (filled($title) || isset($action))
        <div class="flex min-h-5 items-center justify-between gap-3">
            @if (filled($title))
                <{{ $headingTag }} class="eyebrow text-xs">{{ $title }}</{{ $headingTag }}>
            @endif

            @isset($action)
                <div class="ms-auto shrink-0 text-xs">{{ $action }}</div>
            @endisset
        </div>
    @endif

    {{ $slot }}
</div>
