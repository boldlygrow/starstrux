{{--
    <x-strux::activity-timeline.item> — A full entry in a <x-strux::activity-timeline>.

    The node says who acted: a tinted icon tile for the system (a connector,
    the policy engine, a sync) or a round avatar for a person. The title row
    reads "Title · via Channel … 2026-10-13 11:20 UTC", with the time at the
    right edge. Under it sit the description, the actor as an outline badge
    (system entries) with any extra badges, and then the actions.

    Props
        title        string                                                required
        at           DateTimeInterface|string|null — when it happened. Shown
                     in UTC as "YYYY-MM-DD HH:MM UTC"; a string without an
                     offset is read in the app's timezone                   null
        time         string|null — shown instead of `at`'s format          null
        datetime     string|null — <time datetime>; derived from `at`      null
        description  string|null — used when the default slot is empty     null
        icon         icon name — system node (tile)                        'phosphor-lightning'
        tone         'neutral' | 'primary' | 'info' | 'success'            'neutral'
                     | 'warning' | 'danger' — the tile's tint
        initials     string|null — person node (round avatar) letters      null
        avatar       string|null — person node image URL                   null
                     (initials or avatar switch the node to a person)
        actor        string|null — what acted ("Slack connector"), shown as
                     an outline badge under the description. A person's
                     node already shows them, so it is not repeated         null
        via          string|null — channel ("Slack"), after the title       null
        unread       bool — accent dot on the node + hidden "Unread"       false
        quote        bool|null — show the body as a soft speech bubble.
                     Defaults to on for people, off for the system         null
        href         string|null — makes the title a text link             null
                     (<x-strux::text-link>), for a list of people or records
                     (a reporting line, a team)
        note         string|null — short text right after the title, in     null
                     the subtle grey and outside its link ("(Direct
                     Manager)")
        subtitle     string|null — one short line under the title (a job    null
                     title), in the subtle grey at 12px. The title and
                     subtitle are centred on the 38px node together; the
                     body, badges and actions follow below
        menuLabel    string|null — the menu button's name (its tooltip,     null
                     and what a screen reader says), when the `menu` slot
                     is filled. Defaults to "{title} Actions"

    Slots
        node     the node itself, instead of the icon tile or avatar (an
                 app's own avatar, with its photo), 38px
        menu     <x-strux::dropdown.item>s. The node becomes the menu's
                 button: the same 38px tile in the `tone` tint, with a
                 phosphor-dots-three-vertical icon, opening to its right. It takes
                 the place of the icon, the avatar and the `node` slot
        default  body (falls back to `description`)
        badges   extra <x-strux::badge>s after the actor, for what the title
                 and description don't already say (a severity, a ticket)
        actions  buttons under the badges (size="sm")

    Notes
        The unread dot's ring is ring-card; the timeline is meant to sit on a
        card. When the timeline is narrower than 32rem the time moves under the
        title.

        The node is decorative (aria-hidden) unless it holds the menu. Use the
        menu when every row is a record with actions of its own (a release, a
        version) and the actions slot would repeat the same buttons on every
        row; the menu button is named for the row by its title.

    Examples
        <x-strux::activity-timeline.item tone="success" title="v2.4.1" at="2026-12-18 16:02" actor="Cloud Build">
            <x-slot:menu>
                <x-strux::dropdown.item href="/releases/v2.4.1" icon="phosphor-file-text">View Release Notes</x-strux::dropdown.item>
                <x-strux::dropdown.item as="button" icon="phosphor-arrow-counter-clockwise" wire:click="rollBack('v2.4.1')">Roll Back to v2.4.1</x-strux::dropdown.item>
            </x-slot:menu>
        </x-strux::activity-timeline.item>
--}}
@props([
    'title',
    'at' => null,
    'time' => null,
    'datetime' => null,
    'description' => null,
    'icon' => 'phosphor-lightning',
    'tone' => 'neutral',
    'initials' => null,
    'avatar' => null,
    'actor' => null,
    'via' => null,
    'unread' => false,
    'quote' => null,
    'href' => null,
    'subtitle' => null,
    'note' => null,
    'menuLabel' => null,
])

@php
    $person = filled($initials) || filled($avatar);
    $quote = $quote ?? $person;

    // Tile tints: the icon meets 3:1 and any text 4.5:1 on its own tint.
    $tint = match ($tone) {
        'primary' => 'bg-primary/10 text-primary-700 dark:bg-primary/18 dark:text-primary-200',
        'info' => 'bg-sky-500/12 text-sky-800 dark:bg-sky-400/14 dark:text-sky-200',
        'success' => 'bg-emerald-500/12 text-emerald-700 dark:bg-emerald-400/12 dark:text-emerald-300',
        'warning' => 'bg-amber-500/15 text-amber-800 dark:bg-amber-400/14 dark:text-amber-200',
        'danger' => 'bg-red-500/10 text-red-700 dark:bg-red-400/14 dark:text-red-300',
        default => 'bg-foreground/[0.06] text-foreground',
    };

    $hasMenu = isset($menu) && $menu->isNotEmpty();
    $menuLabel ??= "{$title} Actions";
    // The menu button's id, which labels its menu: stable across renders, from the row's title and time
    $menuId = 'atl-menu-' . substr(md5($title . '|' . (is_string($at) ? $at : ($at?->format('c') ?? '')) . '|' . $time), 0, 10);

    $body = $slot->isNotEmpty() ? $slot : $description;
    $showActor = ! $person && filled($actor);
    $hasMeta = $showActor || isset($badges);
@endphp

<li {{ $attributes->class(['group/atl relative col-span-full grid grid-cols-subgrid pb-6 last:pb-0']) }}>
    <span aria-hidden="true" class="absolute start-[1.1875rem] top-[2.625rem] bottom-1 w-px -translate-x-1/2 bg-line-2 group-last/atl:hidden"></span>

    {{-- Node: decorative, unless it is the menu's button --}}
    <span class="relative z-10 size-9.5" @unless ($hasMenu) aria-hidden="true" @endunless>
        @if ($hasMenu)
            <x-strux::dropdown placement="right-start" :label="$menuLabel" :id="$menuId">
                <x-slot:trigger>
                    <x-strux::tooltip :text="$menuLabel">
                    <button
                        type="button"
                        id="{{ $menuId }}"
                        data-dropdown-trigger
                        aria-controls="{{ $menuId }}-menu"
                        class="flex size-9.5 cursor-pointer items-center justify-center rounded-lg {{ $tint }} transition hover:brightness-[0.97] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control dark:hover:brightness-110"
                        aria-haspopup="menu"
                        aria-expanded="false"
                        aria-label="{{ $menuLabel }}"
                    >
                        <x-icon name="phosphor-dots-three-vertical" class="size-5" aria-hidden="true" />
                    </button>
                    </x-strux::tooltip>
                </x-slot:trigger>
                {{ $menu }}
            </x-strux::dropdown>
        @elseif (isset($node))
            {{ $node }}
        @elseif ($person)
            <x-strux::avatar shape="circle" :src="$avatar" :initials="$initials" :tint="$tone === 'neutral' ? 'bg-surface-3 text-foreground' : $tint" />
        @else
            <span class="flex size-9.5 items-center justify-center rounded-lg {{ $tint }}">
                <x-icon :name="$icon" class="size-5" />
            </span>
        @endif
        @if ($unread)
            <span class="absolute -end-0.5 -top-0.5 size-2.5 rounded-full bg-primary ring-2 ring-card"></span>
        @endif
    </span>

    {{-- Content. With a subtitle, the title (20px) and subtitle (18px) make a 38px block centred on the node;
         without one, the title's line sits level with the node's middle. --}}
    <div @class(['min-w-0', 'pt-2.25' => blank($subtitle)])>
        @if (filled($subtitle))
            <div class="flex min-h-9.5 flex-col justify-center">
        @endif
        <div class="flex items-baseline justify-between gap-x-4 gap-y-0.5 @max-lg:flex-col">
            <p class="text-sm">
                @if (filled($href))
                    <x-strux::text-link :href="$href" class="font-semibold">{{ $title }}</x-strux::text-link>
                @else
                    <span class="font-semibold">{{ $title }}</span>
                @endif
                @if (filled($note))
                    <span class="text-subtle font-normal">{{ $note }}</span>
                @endif
                @if ($unread)<span class="sr-only"> (Unread)</span>@endif
                @if (filled($via))
                    <span class="font-normal">· via</span> <span class="font-medium">{{ $via }}</span>
                @endif
            </p>
            <x-strux::activity-timeline.time :at="$at" :time="$time" :datetime="$datetime" />
        </div>

        @if (filled($subtitle))
                <p class="text-subtle truncate text-xs font-normal">{{ $subtitle }}</p>
            </div>
        @endif

        @if (filled($body))
            @if ($quote)
                <div class="mt-2 rounded-lg rounded-ss-xs bg-foreground/[0.045] px-3 py-2 text-sm font-normal">{{ $body }}</div>
            @else
                <div class="mt-0.5 text-sm font-normal">{{ $body }}</div>
            @endif
        @endif

        @if ($hasMeta)
            <div class="mt-2 flex flex-wrap items-center gap-1.5">
                @if ($showActor)
                    <x-strux::badge variant="outline" color="gray" rounded="md">{{ $actor }}</x-strux::badge>
                @endif
                {{ $badges ?? '' }}
            </div>
        @endif

        @isset($actions)
            <div class="mt-3 flex flex-wrap items-center gap-2">
                {{ $actions }}
            </div>
        @endisset
    </div>
</li>
