{{--
    <x-strux::card.description> — Muted supporting line under a card title.

    One short line: what the card shows, or its current state ("2 checks
    need someone", "Last backup 2026-12-19 02:04 UTC"). Schedules, policies
    and explanations go in the card's body.

    Notes
        13px on a 20px line (text-sm), regular (400), the subtle grey — from resources/css/components/card.css
        (components layer), so any utility you pass wins.

    Examples
        <x-strux::card.description>Signed in during the last 24 hours.</x-strux::card.description>
--}}

<p data-slot="card-description" {{ $attributes }}>
    {{ $slot }}
</p>
