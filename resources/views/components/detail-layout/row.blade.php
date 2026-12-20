{{--
    <x-strux::detail-layout.row> — A link row in a detail-layout section: a
    leading avatar or icon tile, the label, and a caret. Its hover fill runs
    a little past the section's edges, so the label stays aligned with the
    text around it.

    Props
        href     string — where the row goes                               required
        icon     string|null — Phosphor icon in a tile, when there is no   null
                 `media`
        chevron  bool — show the trailing caret                            true

    Slots
        default  the label                                                 required
        media    a leading element of your own (an avatar); wins over     optional
                 `icon`

    Notes
        A native <a>, so wire:navigate, target and aria-* pass through as
        attributes. The icon tile and the caret are decorative
        (`aria-hidden`); the label is the link's name. People get a round
        <x-strux::avatar> in `media`; things get the icon tile.

    Examples
        <x-strux::detail-layout.row :href="route('customers.show', $customer)">
            <x-slot:media>
                <x-strux::avatar shape="circle" initials="DR" />
            </x-slot:media>
            Dana Ruiz
        </x-strux::detail-layout.row>

        <x-strux::detail-layout.row :href="route('orders.index', ['customer' => $customer])" icon="phosphor-basket">
            7 Orders
        </x-strux::detail-layout.row>

        // No caret
        <x-strux::detail-layout.row :href="route('invoices.show', $invoice)" icon="phosphor-receipt" :chevron="false">
            Latest Invoice
        </x-strux::detail-layout.row>
--}}
@props([
    'href',
    'icon' => null,
    'chevron' => true,
])

<a href="{{ $href }}" data-slot="detail-layout-row" {{ $attributes->class([
    '-mx-2 flex items-center gap-3 rounded-lg px-2 py-1.5 text-sm font-medium text-default',
    'transition-colors duration-120 hover:bg-muted-hover',
    'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control',
]) }}>
    @isset($media)
        {{ $media }}
    @elseif (filled($icon))
        <span class="flex size-9.5 shrink-0 items-center justify-center rounded-lg bg-muted text-icon" aria-hidden="true">
            <x-icon :name="$icon" class="size-5" />
        </span>
    @endisset

    <span class="min-w-0 grow [overflow-wrap:anywhere]">{{ $slot }}</span>

    @if ($chevron)
        <x-icon name="phosphor-caret-right" class="size-4 shrink-0 text-icon-subtle rtl:rotate-180" aria-hidden="true" />
    @endif
</a>
