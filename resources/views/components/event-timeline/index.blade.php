{{--
    <x-strux::event-timeline> — A feed of events down a connector line, with day
    headings between them and room for rich content in an entry: a comment
    box, links, attachments.

    Subcomponents
        <x-strux::event-timeline.group>  A day heading between entries ("Today").
        <x-strux::event-timeline.item>   One entry: a node (a dot, an icon or
                                         your own marker), title, time and body.

    Notes
        An ordered list whose items are the entries and the day headings, so
        put them straight in the slot, in the order they should read. Each
        entry draws the line down to the next one, and the last entry draws
        none.
        No props; attributes (class, id, wire:*) merge onto the list.
        For a record's history with actors, UTC times and actions, use
        <x-strux::activity-timeline>; for uniform rows with the time in a
        left gutter, <x-strux::timeline>.

    Examples
        <x-strux::event-timeline>
            <x-strux::event-timeline.group>Today</x-strux::event-timeline.group>
            <x-strux::event-timeline.item title="Release 4.2.0 deployed to 38 tenants" time="5 minutes ago">
                <x-strux::text-link href="/releases/4.2.0" class="text-xs font-medium">View Release</x-strux::text-link>
            </x-strux::event-timeline.item>
            <x-strux::event-timeline.group>2026-10-13</x-strux::event-timeline.group>
            <x-strux::event-timeline.item title="Invoice sent to Acme Corp" time="16:57 UTC" icon="phosphor-receipt">
                <x-strux::text-link href="/invoices/1042" class="text-xs font-medium">View Invoice</x-strux::text-link>
            </x-strux::event-timeline.item>
            <x-strux::event-timeline.item title="Plan changed to Growth" time="16:56 UTC" />
            <x-strux::event-timeline.item title="Tenant acme-prod created" time="16:56 UTC" />
        </x-strux::event-timeline>

        // A comment box first, then the events
        <x-strux::event-timeline>
            <x-strux::event-timeline.item>
                <x-strux::textarea name="comment" label="Add a Comment" placeholder="e.g. Waiting on the customer's DNS change" />
            </x-strux::event-timeline.item>
            <x-strux::event-timeline.group>Today</x-strux::event-timeline.group>
            <x-strux::event-timeline.item title="Domain verified" time="09:12 UTC" icon="phosphor-check-circle" />
        </x-strux::event-timeline>
--}}
<ol {{ $attributes->class(['flex flex-col text-default']) }}>
    {{ $slot }}
</ol>
