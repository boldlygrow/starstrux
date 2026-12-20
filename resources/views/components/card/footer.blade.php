{{--
    <x-strux::card.footer> — Bottom row of a card.

    A flex row (items centered). Add justify-* / gap-* classes for button
    layouts, e.g. class="justify-end gap-2".

    Props
        divider    bool — top border (border-card-divider) plus matching top    false
                   padding, so the line runs edge to edge

    Examples
        <x-strux::card.footer>
            <x-strux::card.link href="/more">View all</x-strux::card.link>
        </x-strux::card.footer>

        <x-strux::card.footer divider class="justify-end gap-2">
            <x-strux::button variant="secondary" text="Cancel" />
            <x-strux::button type="submit" text="Save" />
        </x-strux::card.footer>
--}}
@props([
    'divider' => false,
])

<div
    data-slot="card-footer"
    data-button-size="auto"
    {{ $attributes->class([
        'flex items-center px-6 group-data-[size=sm]/card:px-4',
        'border-t border-card-divider pt-5 group-data-[size=sm]/card:pt-3.5' => $divider,
    ]) }}
>
    {{ $slot }}
</div>
