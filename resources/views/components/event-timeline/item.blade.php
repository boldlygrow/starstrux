{{--
    <x-strux::event-timeline.item> — One entry in an <x-strux::event-timeline>:
    a node on the line, then the title, the time under it, and any body.

    Props
        title    string|null — what happened                                null
        time     string|null — when, under the title                        null
        icon     icon name|null — a glyph in a small ring, in place of
                 the dot                                                   null

    Slots
        default  the body, as given (not wrapped in a paragraph): links, a
                 comment box, attachments                                  optional
        marker   your own node, such as <x-strux::avatar size="xs">; wins
                 over `icon`                                               optional

    Notes
        Every prop is optional: an entry with only a body (a comment box)
        gets a plain dot. The node column is 24px wide, so a marker fits at
        <x-strux::avatar size="xs">. The line from this node runs to the
        bottom of the entry and the next node carries on; the timeline's
        last entry draws none. The dot and the icon are decorative; a marker
        is announced as you write it, so give an avatar `alt` only when the
        title doesn't already name the person. Attributes merge onto the
        list item.

    Examples
        <x-strux::event-timeline.item title="Release 4.2.0 deployed to 38 tenants" time="5 minutes ago">
            <x-strux::text-link href="/releases/4.2.0" class="text-xs font-medium">View Release</x-strux::text-link>
        </x-strux::event-timeline.item>

        <x-strux::event-timeline.item title="Trial started for Acme Corp" time="16:56 UTC" icon="phosphor-flag" />

        // Avatar marker and a quoted comment
        <x-strux::event-timeline.item title="Dana Ruiz commented" time="12:05 UTC">
            <x-slot:marker>
                <x-strux::avatar shape="circle" size="xs" initials="DR" />
            </x-slot:marker>
            <p class="rounded-lg bg-muted px-3 py-2 text-sm font-normal">The customer moved the cutover to Friday.</p>
        </x-strux::event-timeline.item>
--}}
@props([
    'title' => null,
    'time' => null,
    'icon' => null,
])

<li {{ $attributes->class(['group/event grid grid-cols-[1.5rem_minmax(0,1fr)] gap-x-3']) }}>
    <div class="flex flex-col items-center">
        <div class="flex size-6 shrink-0 items-center justify-center">
            @isset($marker)
                {{ $marker }}
            @elseif (filled($icon))
                <span class="flex size-6 items-center justify-center rounded-full border border-base bg-base text-icon-subtle" aria-hidden="true">
                    <x-icon :name="$icon" class="size-3.5" />
                </span>
            @else
                <span class="size-2 rounded-full bg-current text-icon-subtle" aria-hidden="true"></span>
            @endisset
        </div>
        <span class="mt-1 grow border-s border-base group-last/event:hidden" aria-hidden="true"></span>
    </div>

    <div class="min-w-0 pt-0.5 pb-6 group-last/event:pb-0">
        @if (filled($title))
            <p class="text-sm font-medium">{{ $title }}</p>
        @endif

        @if (filled($time))
            <p class="text-xs font-normal text-subtle">{{ $time }}</p>
        @endif

        @if ($slot->isNotEmpty())
            <div @class(['mt-2' => filled($title) || filled($time)])>
                {{ $slot }}
            </div>
        @endif
    </div>
</li>
