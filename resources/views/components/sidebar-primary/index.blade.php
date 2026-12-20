{{--
    <x-strux::sidebar-primary> — Flat sidebar nav list with title / divider / item children.

    Renders a vertical stack of nav links broken up by inline section titles
    and explicit dividers. Designed to live inside the body of a sidebar
    shell (e.g. <x-strux::sidebar>) but works anywhere a flat nav list is needed.

    Subcomponents
        <x-strux::sidebar-primary.title>     Section eyebrow label.
        <x-strux::sidebar-primary.divider>   Horizontal rule between sections.
        <x-strux::sidebar-primary.item>      Nav link with optional icon and active state.

    Notes
        Uses the `sidebar-primary-*` token family — distinct from the `sidebar-*`
        tokens consumed by <x-strux::sidebar.group> / <x-strux::sidebar.item>. Suitable
        for the inner / secondary sidebar surface.

        Children render as direct flex siblings (no <ul>/<li>); spacing
        between items comes from `gap-y-1`, and dividers carry their own
        vertical margin so they sit cleanly between sections.

    Examples
        <x-strux::sidebar-primary>
            <x-strux::sidebar-primary.title>Home</x-strux::sidebar-primary.title>
            <x-strux::sidebar-primary.item href="/" active>Dashboard</x-strux::sidebar-primary.item>

            <x-strux::sidebar-primary.divider />

            <x-strux::sidebar-primary.title>Pages</x-strux::sidebar-primary.title>
            <x-strux::sidebar-primary.item href="/posts">Posts</x-strux::sidebar-primary.item>
            <x-strux::sidebar-primary.item href="/members">Members</x-strux::sidebar-primary.item>
        </x-strux::sidebar-primary>
--}}
<div {{ $attributes->class(['flex flex-col gap-y-1']) }}>
    {{ $slot }}
</div>
