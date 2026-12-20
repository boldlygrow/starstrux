{{--
    <x-strux::empty-illustration> — An empty state for a large region (a table
    body, a chart pane, a search panel): a quiet drawing, a title, one line
    on why it is empty, and room for an action.

    Props
        title        string|null — what is missing                         null
        description  string|null — why, and what makes data appear         null
        variant      'list' | 'bars' | 'none' — the built-in drawing        'list'

    Slots
        illustration  your own graphic, in place of the built-in one     optional
        default       actions: one or two <x-strux::button>s             optional

    Subcomponents
        <x-strux::empty-illustration.list>  Record rows fading out (lists, tables).
        <x-strux::empty-illustration.bars>  A faint bar chart (analytics).

    Notes
        The drawings are boxes painted with role tokens, not images, so they
        follow the mode, and they are hidden from screen readers: the title
        and description carry the meaning. It is a centred flex column, so
        give it a height (class="min-h-96") to centre it in a tall region.
        Inside a card with little room, use <x-strux::card-empty-state>; for a
        compact state on its own, <x-strux::empty-state>.

    Examples
        <x-strux::empty-illustration class="min-h-96" title="No Tenants Yet"
            description="Tenants appear here once a customer redeems a trial link." />

        <x-strux::empty-illustration variant="bars" title="No Usage Yet"
            description="Usage is collected every hour, starting with the first deploy." />

        <x-strux::empty-illustration title="No Archived Notifications"
            description="Notifications move here 30 days after they are read.">
            <x-strux::button text="Notification Settings" variant="secondary" size="sm" />
        </x-strux::empty-illustration>

        <x-strux::empty-illustration title="Search the Directory" description="Type a name, an email address or a group.">
            <x-slot:illustration>
                <img src="/img/directory-search.svg" alt="" class="w-40" />
            </x-slot:illustration>
        </x-strux::empty-illustration>
--}}
@props([
    'title' => null,
    'description' => null,
    'variant' => 'list',
])

<div {{ $attributes->class(['flex flex-col items-center justify-center gap-4 px-6 py-10 text-center text-default']) }}>
    @isset($illustration)
        {{ $illustration }}
    @elseif ($variant === 'list')
        <x-strux::empty-illustration.list />
    @elseif ($variant === 'bars')
        <x-strux::empty-illustration.bars />
    @endisset

    @if (filled($title) || filled($description))
        <div class="flex max-w-sm flex-col gap-1">
            @if (filled($title))
                <p class="text-base font-semibold">{{ $title }}</p>
            @endif
            @if (filled($description))
                <p class="text-sm font-normal text-subtle">{{ $description }}</p>
            @endif
        </div>
    @endif

    @if ($slot->isNotEmpty())
        <div class="flex flex-wrap items-center justify-center gap-2">
            {{ $slot }}
        </div>
    @endif
</div>
