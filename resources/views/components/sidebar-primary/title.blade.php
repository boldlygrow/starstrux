{{--
    <x-strux::sidebar-primary.title> — Uppercase eyebrow label for a sidebar section.

    Examples
        <x-strux::sidebar-primary.title>Home</x-strux::sidebar-primary.title>
        <x-strux::sidebar-primary.title>Pages</x-strux::sidebar-primary.title>
--}}
<span {{ $attributes->class(['eyebrow mb-2 block ps-2.5 text-xs']) }}>
    {{ $slot }}
</span>
