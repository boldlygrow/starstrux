{{--
    <x-strux::event-log.entry> — One event in an <x-strux::event-log.day>: a
    node on the left (who or what acted), a line saying what happened with
    its time after it, then an optional body and a toolbar of actions.

    Props
        time      string|null — when, shown after the line ("11:27 UTC")   null
        icon      string|null — Phosphor icon for a system event's node    null
                  (a plain circle when neither this nor an avatar is set)
        avatar    string|null — the actor's avatar image; wins over `icon` null
        initials  string|null — the actor's initials, with or instead of   null
                  `avatar`

    Slots
        default  the line: what happened. It's set in the light secondary  required
                 colour; pick out the key parts (a ticket, a name) with
                 <span class="font-semibold text-default">
        body     content under the line: a message, a subject, files.      optional
                 Body text in the default colour; add font-semibold for
                 a subject line
        source   a small mark on the node's corner for the channel it      optional
                 came through (an email or chat logo, 14px). Decorative
        marker   replaces the node entirely                                optional
        actions  a toolbar at the end of the line, usually an              optional
                 <x-strux::event-log.actions>

    Notes
        An <li>: put entries straight inside a day, which is the <ol>. The
        connector to the next entry is drawn here and stops at the day's last
        entry.

        Actions sit in their own column beside the line and body, so text
        never runs under them. From the md breakpoint up they're hidden
        until the entry is hovered or anything in it has keyboard focus;
        below md they always show.

        The built-in node (avatar, initials or icon) and the source mark are
        `aria-hidden`: the line names the actor. A `marker` is rendered as
        you give it.

    Examples
        // A system event, with its channel and actions
        <x-strux::event-log.entry icon="phosphor-ticket" time="11:27 UTC">
            Ticket <span class="font-semibold text-default">#4512</span> opened by email
            <x-slot:source><x-icon name="phosphor-envelope-simple-fill" /></x-slot:source>
            <x-slot:body>
                <p class="font-semibold">Seat limit reached on the Slack workspace</p>
            </x-slot:body>
            <x-slot:actions>
                <x-strux::event-log.actions>
                    <x-strux::button variant="ghost" size="sm" text="Reply" />
                </x-strux::event-log.actions>
            </x-slot:actions>
        </x-strux::event-log.entry>

        // A person's message
        <x-strux::event-log.entry avatar="/img/dana.jpg" time="11:34 UTC">
            <span class="font-semibold text-default">Dana Ruiz</span> replied
            <x-slot:body>
                <p>Freed a seat by deactivating a leaver's account. Retrying the invite now.</p>
            </x-slot:body>
        </x-strux::event-log.entry>

        // A status change
        <x-strux::event-log.entry icon="phosphor-arrows-clockwise" time="11:40 UTC">
            Ticket <span class="font-semibold text-default">#4512</span> moved to
            <x-strux::badge size="sm" tone="warning">In Progress</x-strux::badge>
        </x-strux::event-log.entry>
--}}
@props([
    'time' => null,
    'icon' => null,
    'avatar' => null,
    'initials' => null,
])

@php
    $hasActions = isset($actions);
@endphp

<li data-slot="event-log-entry" {{ $attributes->class(['group/entry relative flex gap-3 pb-5 last:pb-0']) }}>
    {{-- Connector to the next entry, from under the node to the next node --}}
    <span class="absolute start-3 top-7 bottom-1 -translate-x-1/2 border-s border-base group-last/entry:hidden" aria-hidden="true"></span>

    <div class="relative size-6 shrink-0">
        @isset($marker)
            {{ $marker }}
        @elseif (filled($avatar) || filled($initials))
            <span class="flex" aria-hidden="true">
                <x-strux::avatar size="xs" shape="circle" :src="$avatar" :initials="$initials ?? ''" />
            </span>
        @else
            <span class="flex size-6 items-center justify-center rounded-full bg-muted text-icon" aria-hidden="true">
                <x-icon :name="filled($icon) ? $icon : 'phosphor-circle'" class="size-3.5 shrink-0" />
            </span>
        @endisset

        @isset($source)
            <span class="absolute -end-1.5 -bottom-1.5 flex size-5 items-center justify-center rounded-full bg-base ring-2 ring-card *:size-3.5 *:shrink-0" aria-hidden="true">
                {{ $source }}
            </span>
        @endisset
    </div>

    <div @class([
        'min-w-0 grow',
        'grid grid-cols-[minmax(0,1fr)_auto] gap-x-3' => $hasActions,
    ])>
        <p class="text-sm font-normal text-subtle">
            {{ $slot }}
            @if (filled($time))
                <span class="ms-1 whitespace-nowrap font-mono text-xs">{{ $time }}</span>
            @endif
        </p>

        @isset($body)
            <div class="col-start-1 mt-1 text-sm text-default">
                {{ $body }}
            </div>
        @endisset

        @if ($hasActions)
            <div class="col-start-2 row-span-2 row-start-1 -my-1.5 self-start transition-opacity duration-120 md:opacity-0 md:group-hover/entry:opacity-100 md:group-focus-within/entry:opacity-100">
                {{ $actions }}
            </div>
        @endif
    </div>
</li>
