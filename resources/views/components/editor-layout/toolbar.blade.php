{{--
    <x-strux::editor-layout.toolbar> — A bar at the top of
    <x-strux::editor-layout.preview> that stays in view while the preview
    scrolls under it: quiet controls at the start (a preview toggle), the
    status and the save and publish buttons at the end.

    Slots
        default    controls at the start of the bar
        actions    optional — controls at the end: status meta and buttons

    Notes
        Sticks to the top of the preview's scroll area (`sticky top-0`) on
        the card's surface, so content passes underneath. Use small buttons
        (`<x-strux::button size="sm">`), one of them primary.

    Examples
        <x-strux::editor-layout.toolbar>
            <x-strux::button variant="ghost" size="sm" prefixIcon="phosphor-eye" text="Preview" />

            <x-slot:actions>
                <x-strux::editor-layout.meta label="Status" value="Draft" />
                <x-strux::button variant="secondary" size="sm" text="Save Draft" />
                <x-strux::button size="sm" text="Publish" />
            </x-slot:actions>
        </x-strux::editor-layout.toolbar>

        // Publish only
        <x-strux::editor-layout.toolbar>
            <x-slot:actions>
                <x-strux::button size="sm" text="Publish" as="a" href="/releases/4-2-0/publish" />
            </x-slot:actions>
        </x-strux::editor-layout.toolbar>
--}}
<div {{ $attributes->class(['sticky top-0 z-10 mb-4 flex flex-wrap items-center gap-2 bg-base py-3']) }}>
    <div class="flex items-center gap-2">
        {{ $slot }}
    </div>

    @isset($actions)
        <div class="ms-auto flex flex-wrap items-center gap-2">
            {{ $actions }}
        </div>
    @endisset
</div>
