{{--
    <x-strux::connection-card.group> — Lays out connection results: a grid of
    <x-strux::connection-card>s, or a stack of <x-strux::connection-card.row>s.

    Props
        variant    'grid' | 'list'                                            'grid'

    Slots
        default    the cards or rows                                          required

    Notes
        The grid fits as many columns of at least 16rem as its container
        holds (one on a phone), and cards in a row share a height. Both
        variants take the same card props, so a grid/list switch on the page
        only swaps the child tag.

    Examples
        <x-strux::connection-card.group>
            <x-strux::connection-card name="Anna Richter" initials="AR" title="Northwind Labs" status="online" mutual="57 connections" connected />
            <x-strux::connection-card name="Rachel Doe" initials="RD" title="Contoso" mutual="24 connections" />
        </x-strux::connection-card.group>

        <x-strux::connection-card.group variant="list">
            <x-strux::connection-card.row name="Anna Richter" initials="AR" title="Northwind Labs" mutual="57 connections" />
            <x-strux::connection-card.row name="Rachel Doe" initials="RD" title="Contoso" mutual="24 connections" />
        </x-strux::connection-card.group>
--}}
@props([
    'variant' => 'grid',
])

<div
    data-slot="connection-group"
    data-variant="{{ $variant === 'list' ? 'list' : 'grid' }}"
    {{ $attributes->class([
        'grid grid-cols-[repeat(auto-fill,minmax(min(100%,16rem),1fr))] gap-4' => $variant !== 'list',
        'flex flex-col gap-3' => $variant === 'list',
    ]) }}
>
    {{ $slot }}
</div>
