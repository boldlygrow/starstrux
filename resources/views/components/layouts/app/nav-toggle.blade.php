{{--
    <x-strux::layouts.app.nav-toggle> — The button that shows and hides the
    section's nav panel. <x-strux::app-sidebar.rail> has one, under its
    logomark, on every page with a `nav`, so pages don't add it. An app with
    a rail of its own puts one in that rail. On a phone it's in the drawer the
    top bar opens, and closes it.

    Notes
        From `lg` up it hides and shows the docked panel, and the browser
        remembers the choice for the next page. Below `lg` the panel is a
        drawer over the page, and it opens that: Escape, a tap on the dimmed
        page or following a link closes it. ⌘K and Ctrl+K show the panel too,
        when it has a Search tab.

        It's drawn only on a page with a nav panel. Its name stays the same
        and `aria-expanded` says whether the panel is showing. Any other
        button with `data-strux-nav-toggle` works the same way.

    Example
        <x-strux::layouts.app.nav-toggle />
--}}
<x-strux::sidebar-icon.item
    as="button"
    icon="phosphor-sidebar-simple"
    tooltip="Navigation Panel"
    data-strux-nav-toggle
    aria-controls="strux-shell-nav"
    aria-expanded="false"
    {{ $attributes }}
/>
