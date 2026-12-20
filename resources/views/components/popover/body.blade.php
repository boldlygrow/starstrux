{{--
    <x-strux::popover.body> — body region inside a <x-strux::popover> panel.

    Examples
        <x-strux::popover.body>
            This is a popover body with supporting text below as a natural
            lead-in to additional content.
        </x-strux::popover.body>

        <x-strux::popover.body class="space-y-2">
            <p>Multi-paragraph body.</p>
            <p>With sensible default padding.</p>
        </x-strux::popover.body>
--}}
<div {{ $attributes->class(['py-3 px-4 text-sm text-muted-foreground']) }}>
    {{ $slot }}
</div>
