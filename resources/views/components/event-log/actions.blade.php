{{--
    <x-strux::event-log.actions> — A small toolbar for an event-log entry
    (Reply, Edit, Delete). Made for the entry's `actions` slot, which shows
    it on hover and keyboard focus.

    Slots
        default  the buttons: <x-strux::button variant="ghost" size="sm">,  required
                 icon-only ones with an `aria-label` and a matching
                 `tooltip`

    Notes
        A container only: a raised strip with a hairline edge, so ghost
        buttons inside need no edges of their own. Give it an `aria-label`
        (and `role="group"`) when the buttons need a shared name, such as
        which message they act on.

        No props. Attributes (class, id, wire:*) merge onto the strip.

    Examples
        <x-strux::event-log.actions>
            <x-strux::button variant="ghost" size="sm" text="Reply" />
            <x-strux::button variant="ghost" size="sm" icon="phosphor-pencil-simple-line" aria-label="Edit Message" tooltip="Edit message" />
            <x-strux::button variant="ghost" size="sm" icon="phosphor-trash" aria-label="Delete Message" tooltip="Delete message" />
        </x-strux::event-log.actions>

        // Named for the message it acts on
        <x-strux::event-log.actions role="group" aria-label="Dana Ruiz's reply">
            <x-strux::button variant="ghost" size="sm" text="Reply" />
        </x-strux::event-log.actions>
--}}

<div data-slot="event-log-actions" {{ $attributes->class(['inline-flex items-center gap-0.5 rounded-lg border border-base bg-raised p-0.5 shadow-2xs']) }}>
    {{ $slot }}
</div>
