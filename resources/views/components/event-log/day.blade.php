{{--
    <x-strux::event-log.day> — One day in a <x-strux::event-log>: the date as a
    label, with a hairline running to the end, over an ordered list of
    <x-strux::event-log.entry>s.

    Props
        date    string — the day's label ("Today", "2026-10-12")           required
        card    bool — put the entries on a card surface; false leaves      true
                 them on whatever they sit on

    Slots
        default  <x-strux::event-log.entry>s, as direct children           required

    Notes
        A <section> named by the date (`aria-label`, which a caller's own
        replaces), with the date as an <h3>, so screen-reader users can jump
        from day to day. The entries are an <ol>; each entry draws the
        connector to the next, and the last one in the day stops it.

    Examples
        <x-strux::event-log.day date="2026-10-14">
            <x-strux::event-log.entry icon="phosphor-ticket" time="11:27 UTC">
                Ticket <span class="font-semibold text-default">#4512</span> opened
            </x-strux::event-log.entry>
        </x-strux::event-log.day>

        // Without the card, for a log that already sits on one
        <x-strux::event-log.day date="Yesterday" :card="false">
            <x-strux::event-log.entry icon="phosphor-check-circle" time="09:12 UTC">
                Ticket <span class="font-semibold text-default">#4498</span> resolved
            </x-strux::event-log.entry>
        </x-strux::event-log.day>
--}}
@props([
    'date',
    'card' => true,
])

<section data-slot="event-log-day" {{ $attributes->merge(['aria-label' => $date])->class(['flex flex-col gap-3']) }}>
    <div class="flex items-center gap-3">
        <h3 class="eyebrow shrink-0 text-xs">{{ $date }}</h3>
        <span class="grow border-t border-base" aria-hidden="true"></span>
    </div>

    <ol @class([
        'flex flex-col',
        'rounded-xl border border-base bg-base p-4 shadow-2xs' => $card,
    ])>
        {{ $slot }}
    </ol>
</section>
