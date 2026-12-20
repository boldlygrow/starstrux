{{--
    <x-strux::recipient-detail.section> — One card on a recipient's page: a
    title over a ruled line, then the content.

    Props
        title    string — the card's title                                    required
        as       string — the title's heading tag                             'h2'
        flush    bool — for a list of padded rows (<x-strux::action-links>):  false
                 takes 8px off above and below the content, so the rows'
                 own padding doesn't double the space

    Slots
        default  the content: a detail list, action links

    Notes
        A small <x-strux::card> (as="section") labelled by its title, so the
        card is a region screen-reader users can jump to. The title's id is
        `{id}-title` when you pass an id, otherwise derived from the title,
        so it holds across Livewire renders.

    Examples
        <x-strux::recipient-detail.section title="Account Details">
            <x-strux::recipient-detail.detail-list>
                <x-strux::recipient-detail.detail-row label="Email" value="isabella.cruz@example.com" />
            </x-strux::recipient-detail.detail-list>
        </x-strux::recipient-detail.section>

        <x-strux::recipient-detail.section title="Transactions" flush>
            <x-strux::action-links>
                <x-strux::action-links.item label="Recent Transactions" icon="phosphor-arrows-left-right" href="/transactions?recipient=42" />
            </x-strux::action-links>
        </x-strux::recipient-detail.section>
--}}
@props([
    'title',
    'as' => 'h2',
    'flush' => false,
])

@php
    $titleId = filled($attributes->get('id'))
        ? $attributes->get('id') . '-title'
        : 'recipient-section-' . (\Illuminate\Support\Str::slug($title) ?: substr(md5($title), 0, 10));
@endphp

<x-strux::card as="section" size="sm" {{ $attributes->merge(['aria-labelledby' => $titleId]) }}>
    <x-strux::card.header divider>
        <x-strux::card.title :as="$as" :id="$titleId">{{ $title }}</x-strux::card.title>
    </x-strux::card.header>

    {{-- flush: padded rows (action-links' p-3) bring their own air --}}
    <x-strux::card.body @class(['-my-2' => $flush])>
        {{ $slot }}
    </x-strux::card.body>
</x-strux::card>
