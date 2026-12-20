{{--
    <x-strux::nav-heading.alt> — Older: the nav heading from before the 2026-11 design. Use <x-strux::app-sidebar.group>.

    An uppercase eyebrow <h4> above a group of <x-strux::nav-link.alt>s. It takes no props.

    Slots
        default  the heading's text

    Notes
        Kept for old pages only. The design lint reports any use of it as an error ("Legacy .alt component"). New
        code uses <x-strux::app-sidebar.group>. Its `label` is the group's heading.
--}}
<h4 {{ $attributes->class('eyebrow px-3 pt-5 pb-2 text-xs') }}>
    {{ $slot }}
</h4>
