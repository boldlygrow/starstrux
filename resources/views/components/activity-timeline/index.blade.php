{{--
    <x-strux::activity-timeline> — Record history and notification feeds: what
    happened, who or what did it, and what to do next. People and the events
    that matter get a full entry; routine system changes get a compact
    one-line event, so the feed stays readable when the two are mixed.

    Subcomponents
        <x-strux::activity-timeline.group>  A labelled run of entries,
                                          usually a day ("Today").
        <x-strux::activity-timeline.item>   A full entry: icon tile (system)
                                          or round avatar (person), title,
                                          UTC time, description, the actor
                                          as an outline badge, then any
                                          actions.
        <x-strux::activity-timeline.event>  A compact one-line system event
                                          on a small node.

    Layout
        Two columns shared by every row (CSS subgrid): node and content. Every
        time stamp ("2026-10-13 11:20 UTC") sits at the right edge, so they
        line up down the timeline. Actions go under an entry's badges.
        Each row draws the connector to the next row; the connector stops at the
        last row of a group, so it never runs into the next day's label.
        The root is a size container: below 32rem of its own width (a side
        panel, a phone) each time moves under its title.

    Notes
        An <ol> (groups nest their own <ol> under a heading). Nodes and avatars
        are decorative; titles carry the meaning, and an unread item adds
        visually hidden "Unread" text. Attributes merge onto the root (the
        container <div> around the list). Menus and tooltips in the actions
        open in the browser's top layer, so nothing clips them.

    Examples
        <x-strux::activity-timeline>
            <x-strux::activity-timeline.group label="Today">
                <x-strux::activity-timeline.item initials="DR" title="Dana Ruiz commented" :at="$comment->created_at" via="the app">
                    Freed a seat by deactivating a leaver's account. Retrying the invite now.
                </x-strux::activity-timeline.item>
                <x-strux::activity-timeline.event icon="phosphor-flag" tone="danger" at="2026-10-13 11:15">Priority changed to <strong>Urgent</strong></x-strux::activity-timeline.event>
                <x-strux::activity-timeline.item icon="phosphor-warning-circle" tone="danger" title="Slack invite failed 4 times" at="2026-10-13 09:49"
                    actor="Slack connector" :unread="true" description="Workspace seat limit reached (250 of 250).">
                    <x-slot:actions>
                        <x-strux::button size="sm" variant="secondary-outline" text="Retry" />
                    </x-slot:actions>
                </x-strux::activity-timeline.item>
            </x-strux::activity-timeline.group>
        </x-strux::activity-timeline>
--}}

<div {{ $attributes->class(['@container text-foreground']) }}>
    <ol class="grid grid-cols-[2.375rem_minmax(0,1fr)] gap-x-4 @max-lg:gap-x-3">
        {{ $slot }}
    </ol>
</div>
