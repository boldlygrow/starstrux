{{--
    <x-strux::page-header.tab> — One link in a page header's tabs row. Each tab
    is its own URL, so the browser's back button, bookmarks and a new tab all
    work; the current one carries aria-current="page".

    Props
        href      string — the view's URL                                    required
        active    bool — this is the current view                            false
        icon      icon name — a leading icon                                 null
        badge     string|int — a trailing count, such as a member count      null

    Example
        <x-strux::page-header.tab :href="route('directory.users.show', $user)" active>Profile</x-strux::page-header.tab>
        <x-strux::page-header.tab :href="route('directory.users.access', $user)" :badge="$user->policy_users_count" wire:navigate>Access</x-strux::page-header.tab>
--}}
@props([
    'href',
    'active' => false,
    'icon' => null,
    'badge' => null,
])

<a
    href="{{ $href }}"
    @if ($active) aria-current="page" @endif
    {{ $attributes->class([
        'relative inline-flex shrink-0 items-center gap-x-2 whitespace-nowrap px-1 py-3 text-sm transition-colors',
        'after:absolute after:inset-x-0 after:-bottom-px after:h-0.5',
        // In the shell the tab fills the bar, whatever its height, and its underline sits inside it, on the bar's line
        'shell:py-0 shell:after:bottom-0',
        'focus-visible:ring-control rounded-sm focus:outline-hidden focus-visible:ring-2',
        'text-primary-active after:bg-primary-active font-medium' => $active,
        'text-foreground hover:after:bg-border font-normal after:bg-transparent' => ! $active,
    ]) }}
>
    @if (filled($icon))
        <x-icon :name="$icon" class="size-4 shrink-0" />
    @endif

    {{ $slot }}

    @if (! is_null($badge))
        <span @class([
            'rounded-full px-1.5 py-0.5 text-xs font-medium tabular-nums',
            // One step deeper than --primary in light mode, as the sidebar's current row: accent-600 on this tint
            // over the shell is 4.2:1; dark mode keeps --primary (8:1+)
            'bg-primary/10 text-primary-700 dark:text-primary' => $active,
            'bg-muted text-foreground' => ! $active,
        ])>{{ is_numeric($badge) ? number_format((float) $badge) : $badge }}</span>
    @endif
</a>
