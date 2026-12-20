{{--
    <x-strux::editor-layout.preview> — The right pane of
    <x-strux::editor-layout>: the live preview. From lg it scrolls on its
    own; below lg it sits under the form and scrolls with the card.

    Props
        padding    string — padding utilities for the content. No top        'p-4 lg:p-10 pt-0 lg:pt-0'
                   padding by default, so an
                   <x-strux::editor-layout.toolbar> sits flush with the top
                   while the preview scrolls under it.

    Slots
        default    the preview. Put an <x-strux::editor-layout.toolbar> first
                   for save and publish actions that stay in view.

    Notes
        The pane is a region named "Preview" (pass `aria-label` to rename
        it) and takes keyboard focus, so it can be scrolled from the
        keyboard when it holds nothing focusable.

    Examples
        <x-strux::editor-layout.preview>
            <x-strux::editor-layout.toolbar>
                <x-strux::button variant="ghost" size="sm" prefixIcon="phosphor-eye" text="Preview" />
                <x-slot:actions>
                    <x-strux::editor-layout.meta label="Status" value="Draft" />
                    <x-strux::button size="sm" text="Publish" />
                </x-slot:actions>
            </x-strux::editor-layout.toolbar>

            <h1 class="text-2xl font-semibold">Release 4.2.0</h1>
        </x-strux::editor-layout.preview>

        // Less padding, no toolbar
        <x-strux::editor-layout.preview padding="p-4" aria-label="Email preview">
            <article class="prose">...</article>
        </x-strux::editor-layout.preview>
--}}
@props([
    'padding' => 'p-4 lg:p-10 pt-0 lg:pt-0',
])

<div {{ $attributes->merge([
    'role' => 'region',
    'aria-label' => 'Preview',
    'tabindex' => '0',
])->class([
    'min-w-0 flex-1 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-control lg:min-h-0 lg:overflow-y-auto',
]) }}>
    <div class="{{ $padding }}">
        {{ $slot }}
    </div>
</div>
