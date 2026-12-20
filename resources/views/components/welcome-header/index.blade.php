{{--
    <x-strux::welcome-header> — The greeting at the top of a welcome or
    onboarding page: a title and an optional line under it, with a few quiet
    actions at the end.

    Props
        title       string — the greeting                                      required
        subtitle    string — a line under it, e.g. what to do next             null
        as          'h1' | 'h2' | 'h3' — the title's heading tag               'h2'

    Slots
        default     the actions at the end, usually ghost or
                    secondary-outline <x-strux::button size="sm">s

    Notes
        The actions drop under the title when the row is narrow.

        It sits above the content after it (relative z-10), so its actions
        stay clickable when the next card paints a decoration that overlaps
        it (see <x-strux::descriptor-card>'s `decoration` slot).

        Use as="h1" when it is the page's title (no <x-strux::page-header>
        above it).

    Examples
        <x-strux::welcome-header title="Welcome to Redshirt">
            <x-strux::button variant="ghost" size="sm" prefix-icon="phosphor-play" text="Watch Intro" />
            <x-strux::button variant="ghost" size="sm" prefix-icon="phosphor-book-open" text="Setup Guide" />
        </x-strux::welcome-header>

        <x-strux::welcome-header
            as="h1"
            title="Good Morning, James"
            subtitle="Two stations need a release update."
        />
--}}
@props([
    'title',
    'subtitle' => null,
    'as' => 'h2',
])

<header {{ $attributes->class(['relative z-10 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between']) }}>
    <div class="flex min-w-0 flex-col gap-1">
        <{{ $as }} class="text-xl font-semibold tracking-tight text-default">{{ $title }}</{{ $as }}>

        @if (filled($subtitle))
            <p class="text-sm font-normal text-subtle">{{ $subtitle }}</p>
        @endif
    </div>

    @if ($slot->isNotEmpty())
        <div class="flex shrink-0 flex-wrap items-center gap-2">{{ $slot }}</div>
    @endif
</header>
