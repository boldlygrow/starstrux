{{--
    <x-strux::event-log> — A feed of events grouped by day: what happened to
    a record (a ticket, a request, an account), who did it, and when. A
    stack of <x-strux::event-log.day> groups, each a date label over its
    entries.

    Subcomponents
        <x-strux::event-log.day>      One day: a date label over a list of
                                      entries, on a card by default.
        <x-strux::event-log.entry>    One event: a node (icon or avatar), a
                                      line saying what happened, its time,
                                      and optional body and actions.
        <x-strux::event-log.actions>  A small toolbar of buttons for an
                                      entry, shown on hover and focus.

    Notes
        For a record's history in new screens, prefer
        <x-strux::activity-timeline>, which carries UTC times, tones and
        actors. The event log suits conversation-style feeds: free-text
        times, people's messages as bodies, and per-entry actions.

        No props. Attributes (class, id, wire:*) merge onto the root.

    Examples
        <x-strux::event-log>
            <x-strux::event-log.day date="Today">
                <x-strux::event-log.entry icon="phosphor-ticket" time="11:27 UTC">
                    Ticket <span class="font-semibold text-default">#4512</span> opened
                    <x-slot:body>
                        <p class="font-semibold">Seat limit reached on the Slack workspace</p>
                    </x-slot:body>
                </x-strux::event-log.entry>

                <x-strux::event-log.entry initials="DR" time="11:34 UTC">
                    <span class="font-semibold text-default">Dana Ruiz</span> replied
                    <x-slot:body>
                        <p>Freed a seat by deactivating a leaver's account. Retrying the invite now.</p>
                    </x-slot:body>
                </x-strux::event-log.entry>
            </x-strux::event-log.day>

            <x-strux::event-log.day date="2026-10-12">
                <x-strux::event-log.entry icon="phosphor-user-plus" time="16:49 UTC">
                    Ticket <span class="font-semibold text-default">#4511</span> assigned to Dana Ruiz
                </x-strux::event-log.entry>
            </x-strux::event-log.day>
        </x-strux::event-log>
--}}

<div data-slot="event-log" {{ $attributes->class(['flex flex-col gap-6 text-default']) }}>
    {{ $slot }}
</div>
