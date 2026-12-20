{{--
    <x-strux::sidebar-primary.item> — Sidebar nav link.

    Props
        href         string                                          required
                     Target URL — typically a named-route helper.
        active       bool                                            false
                     Marks the item as the current page. Adds
                     `aria-current="page"` which the .sidebar-primary-link
                     CSS class targets to apply the active styling.
        activeRoute  string — route-name pattern; when matched via    null
                     `request()->routeIs($activeRoute)`, the item is
                     active automatically. Wildcards supported,
                     e.g. 'workspaces.*'.
        icon         string|null  (e.g. 'phosphor-house')             null
                     Optional leading icon.

    Notes
        Hover and active visuals are owned by the .sidebar-primary-link
        class in resources/css/components/sidebar-primary.css — hover ports
        the .btn-secondary recipe and active ports the .btn-primary recipe.
        The Blade only handles layout and the aria flag.

    Examples
        <x-strux::sidebar-primary.item href="/" active>Dashboard</x-strux::sidebar-primary.item>
        <x-strux::sidebar-primary.item href="{{ route('posts.index') }}" active-route="posts.*">Posts</x-strux::sidebar-primary.item>
        <x-strux::sidebar-primary.item href="/inbox" icon="phosphor-tray">Inbox</x-strux::sidebar-primary.item>
--}}
@props([
    'href',
    'active' => false,
    'activeRoute' => null,
    'icon' => null,
])

@php
    $active = $active || ($activeRoute && request()->routeIs($activeRoute));

    $linkClasses = [
        'sidebar-primary-link',
        'flex w-full items-center gap-x-2 rounded-lg px-2.5 py-2 text-sm font-normal focus:outline-hidden',
    ];
@endphp

<a
    href="{{ $href }}"
    @if ($active) aria-current="page" @endif
    {{ $attributes->class($linkClasses) }}
>
    @if (filled($icon))
        <x-icon :name="$icon" class="size-4 shrink-0" />
    @endif
    <span class="flex-1 truncate text-start">{{ $slot }}</span>
</a>
