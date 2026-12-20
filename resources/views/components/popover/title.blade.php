{{--
    <x-strux::popover.title> — heading inside a <x-strux::popover> panel.

    Props
        as            string — heading tag override                       'span'

    Examples
        <x-strux::popover.title>Overview</x-strux::popover.title>

        <x-strux::popover.title as="h3">Assigned to</x-strux::popover.title>
--}}
@props(['as' => 'span'])

<{{ $as }} {{ $attributes->class(['pt-3 px-4 block text-lg font-bold text-foreground']) }}>
    {{ $slot }}
</{{ $as }}>
