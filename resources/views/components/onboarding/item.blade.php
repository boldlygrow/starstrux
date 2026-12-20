{{--
    <x-strux::onboarding.item> — A row in an <x-strux::onboarding.list>: a
    leading icon tile (or your own media), the title over an optional
    description, and a trailing slot for an action or a status.

    Fits both kinds of row a setup step lists: tasks (an icon, a name and a
    Start or Done button) and people (an avatar, a name and email, and
    whether they've accepted).

    Props
        title         string — the row's name                               required
        description   string — a supporting line under the title            null
        icon          string — Phosphor icon in the leading tile            null

    Slots
        media         leading markup instead of the icon tile (an           optional
                      avatar, a logo)
        default       trailing content: a button, a badge, a status         optional

    Notes
        The list draws the hairlines between rows. Other attributes merge
        onto the row.

    Examples
        // A task with an action
        <x-strux::onboarding.item title="Set a Spending Limit" icon="phosphor-wallet">
            <x-strux::button variant="secondary" size="sm" text="Start" />
        </x-strux::onboarding.item>

        // A person, with a status
        <x-strux::onboarding.item title="Jordan Cole" description="jordan@example.com">
            <x-slot:media>
                <x-strux::avatar initials="JC" alt="" size="sm" shape="circle" />
            </x-slot:media>

            <x-strux::badge variant="plain" tone="success" dot>Accepted</x-strux::badge>
        </x-strux::onboarding.item>
--}}
@props([
    'title',
    'description' => null,
    'icon' => null,
])

<div {{ $attributes->class(['flex items-center gap-3 py-3 first:pt-0 last:pb-0']) }}>
    @if (isset($media))
        <div class="flex shrink-0 items-center">
            {{ $media }}
        </div>
    @elseif (filled($icon))
        <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-muted text-icon">
            <x-icon :name="$icon" class="size-4 shrink-0" aria-hidden="true" />
        </span>
    @endif

    <div class="min-w-0 grow">
        <p class="text-sm font-medium text-default [overflow-wrap:anywhere]">{{ $title }}</p>

        @if (filled($description))
            <p class="text-xs font-normal text-subtle [overflow-wrap:anywhere]">{{ $description }}</p>
        @endif
    </div>

    @if ($slot->isNotEmpty())
        <div class="flex shrink-0 items-center gap-2">
            {{ $slot }}
        </div>
    @endif
</div>
