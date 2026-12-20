{{--
    <x-strux::card.subtitle> — Eyebrow / uppercase label above the title.

    Examples
        <x-strux::card.subtitle>Stats</x-strux::card.subtitle>
--}}

<p {{ $attributes->class(['eyebrow text-xs']) }}>
    {{ $slot }}
</p>
