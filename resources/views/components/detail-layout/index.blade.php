{{--
    <x-strux::detail-layout> — A record's page in two columns: the main content
    (two thirds) and a side column (one third) that can stay in view while
    the main column scrolls. One column below the lg breakpoint, main
    content first.

    Props
        side        'end' | 'start' — which side the side column takes     'end'
                    from lg up
        sticky      bool — the side column sticks to the top while the     true
                    main column scrolls
        asideLabel  string|null — `aria-label` for the <aside> landmark    null

    Slots
        default  the main column: <x-strux::detail-layout.panel>s or       required
                 other cards, stacked with a 16px gap
        aside    the side column, stacked the same way                     required

    Subcomponents
        <x-strux::detail-layout.panel>    A card with a title bar (heading and
                                          actions) over its body.
        <x-strux::detail-layout.section>  One block of a panel's body, with an
                                          optional heading and action.
        <x-strux::detail-layout.row>      A link row: icon or avatar, label,
                                          caret.
        <x-strux::detail-layout.meta>     An icon and a value, with a label for
                                          screen readers.
        <x-strux::detail-layout.address>  A postal address (<address>).

    Notes
        Below lg the side column always follows the main one, whatever
        `side` says, so the record's own content comes first on a phone.

        The sticky side column stops 16px from the top of the scrolling
        area. A page with a sticky header of its own can pass
        :sticky="false", or wrap the aside content in its own sticky element
        with the offset it needs.

        The side column is an <aside> (a complementary landmark); name it
        with `asideLabel` when a page has more than one.

    Examples
        <x-strux::detail-layout aside-label="Customer">
            <x-strux::detail-layout.panel title="Order 32543">
                <p class="text-sm">Placed 2026-10-13 05:48 UTC</p>
            </x-strux::detail-layout.panel>

            <x-slot:aside>
                <x-strux::detail-layout.panel title="Customer">
                    <x-strux::detail-layout.section tight>
                        <x-strux::detail-layout.row :href="route('customers.show', $customer)">
                            <x-slot:media>
                                <x-strux::avatar shape="circle" initials="DR" />
                            </x-slot:media>
                            Dana Ruiz
                        </x-strux::detail-layout.row>
                    </x-strux::detail-layout.section>

                    <x-strux::detail-layout.section title="Contact">
                        <x-slot:action>
                            <x-strux::text-link :href="route('customers.edit', $customer)">Edit</x-strux::text-link>
                        </x-slot:action>
                        <x-strux::detail-layout.meta icon="phosphor-envelope-simple" label="Email">dana.ruiz@northwind.example</x-strux::detail-layout.meta>
                        <x-strux::detail-layout.meta icon="phosphor-phone" label="Phone">+44 20 7946 0958</x-strux::detail-layout.meta>
                    </x-strux::detail-layout.section>
                </x-strux::detail-layout.panel>
            </x-slot:aside>
        </x-strux::detail-layout>

        // Side column on the left, not sticky
        <x-strux::detail-layout side="start" :sticky="false">
            <x-strux::detail-layout.panel title="Report">...</x-strux::detail-layout.panel>
            <x-slot:aside>
                <x-strux::detail-layout.panel title="Filters">...</x-strux::detail-layout.panel>
            </x-slot:aside>
        </x-strux::detail-layout>
--}}
@props([
    'side' => 'end',
    'sticky' => true,
    'asideLabel' => null,
])

@php
    $start = $side === 'start';
@endphp

<div data-slot="detail-layout" {{ $attributes->class([
    'grid grid-cols-1 items-start gap-4',
    'lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]' => ! $start,
    'lg:grid-cols-[minmax(0,1fr)_minmax(0,2fr)]' => $start,
]) }}>
    <div class="flex min-w-0 flex-col gap-4">
        {{ $slot }}
    </div>

    <aside
        @if (filled($asideLabel)) aria-label="{{ $asideLabel }}" @endif
        @class([
            'flex min-w-0 flex-col gap-4',
            'lg:sticky lg:top-4' => $sticky,
            'lg:order-first' => $start,
        ])
    >
        {{ $aside }}
    </aside>
</div>
