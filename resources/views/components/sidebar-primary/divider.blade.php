{{--
    <x-strux::sidebar-primary.divider> — Horizontal rule between sidebar sections.

    Renders a 1px top border with vertical margin so adjacent titles /
    items sit cleanly above and below it.

    Examples
        <x-strux::sidebar-primary.divider />
--}}
<hr {{ $attributes->class(['border-sidebar-primary-divider my-3 border-x-0 border-b-0 border-t']) }} />
