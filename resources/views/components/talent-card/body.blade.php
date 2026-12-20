{{--
    <x-strux::talent-card.body> — The middle of a talent card: the person's
    name as the card's title (an <x-strux::card.title>, 18px at 600), then
    the details and tags, 12px apart. It grows to fill the card, so the
    footer stays at the bottom.

    Props
        name    string — the person's name                                  null
        as      'h2' | 'h3' | 'h4' — the name's heading level, to fit the   'h2'
                page's outline

    Slots
        default <x-strux::talent-card.details>, <x-strux::talent-card.tags>

    Examples
        <x-strux::talent-card.body name="Priya Raman">
            <x-strux::talent-card.details>…</x-strux::talent-card.details>
            <x-strux::talent-card.tags :tags="['Kubernetes', 'Terraform']" />
        </x-strux::talent-card.body>

        <x-strux::talent-card.body name="Marcus Okafor" as="h3">…</x-strux::talent-card.body>
--}}
@props([
    'name' => null,
    'as' => 'h2',
])

<x-strux::card.body {{ $attributes->class(['flex grow flex-col gap-3']) }}>
    @if (filled($name))
        <x-strux::card.title :as="in_array($as, ['h2', 'h3', 'h4'], true) ? $as : 'h2'">{{ $name }}</x-strux::card.title>
    @endif

    {{ $slot }}
</x-strux::card.body>
