{{--
    <x-strux::editor-layout> — A two-pane editor: the form on the left and a
    live preview on the right, in one card that fills the content area.

    Below lg the panes stack (form above preview) and the card scrolls as a
    whole. From lg they sit side by side, the card keeps its height, and
    each pane scrolls on its own.

    Props
        height    string — height utilities for the card. The default fills    'h-[calc(100dvh-62px)] lg:h-full'
                  the viewport under a 62px top bar on small screens and
                  its container from lg; change it when the page's chrome
                  differs.

    Slots
        default    the two panes, in this order: one
                   <x-strux::editor-layout.form> and one
                   <x-strux::editor-layout.preview>

    Subcomponents
        <x-strux::editor-layout.form>      The left pane: optional meta row, optional tabs,
                                           and the form, which scrolls.
        <x-strux::editor-layout.tab>       A tab in the form pane's `tabs` slot.
        <x-strux::editor-layout.panel>     The panel a tab shows, in the form pane's body.
        <x-strux::editor-layout.preview>   The right pane: the preview, which scrolls.
        <x-strux::editor-layout.toolbar>   A bar that stays at the top of the preview.
        <x-strux::editor-layout.meta>      A "Label: value" pair (Created, Status).

    Notes
        Tabs switch through the editor-layout.tab and editor-layout.panel
        pair, with the `struxTabs` Alpine component on the form pane (the
        WAI-ARIA tabs pattern: click, Left and Right, Home and End).

    Examples
        <x-strux::editor-layout>
            <x-strux::editor-layout.form id="release-notes">
                <x-slot:header>
                    <x-strux::editor-layout.meta label="Created" value="2026-11-18 09:40 UTC" />
                </x-slot:header>

                <x-slot:tabs>
                    <x-strux::editor-layout.tab name="content" active>Content</x-strux::editor-layout.tab>
                    <x-strux::editor-layout.tab name="settings">Settings</x-strux::editor-layout.tab>
                    <x-strux::editor-layout.tab name="audience">Audience</x-strux::editor-layout.tab>
                </x-slot:tabs>

                <x-strux::editor-layout.panel name="content" active>
                    <form class="flex flex-col gap-y-5">
                        <x-strux::input name="title" label="Title" placeholder="e.g. Release 4.2.0" />
                        <x-strux::file-input name="banner" label="Banner Image" accept="image/*"
                            helperText="1200 × 630 pixels, PNG or JPG." />
                        <x-strux::textarea name="body" label="Notes" :rows="8" />
                    </form>
                </x-strux::editor-layout.panel>
                <x-strux::editor-layout.panel name="settings">
                    <div class="flex flex-col gap-y-5">
                        <x-strux::input name="slug" label="URL" placeholder="e.g. release-4-2-0" />
                        <x-strux::select name="visibility" label="Visibility" :options="[
                            'public' => 'Public', 'tenants' => 'Tenants Only', 'draft' => 'Draft',
                        ]" />
                    </div>
                </x-strux::editor-layout.panel>
                <x-strux::editor-layout.panel name="audience">...</x-strux::editor-layout.panel>
            </x-strux::editor-layout.form>

            <x-strux::editor-layout.preview>
                <x-strux::editor-layout.toolbar>
                    <x-strux::button variant="ghost" size="sm" prefixIcon="phosphor-eye" text="Preview" />

                    <x-slot:actions>
                        <x-strux::editor-layout.meta label="Status" value="Draft" />
                        <x-strux::button variant="secondary" size="sm" text="Save Draft" />
                        <x-strux::button size="sm" text="Publish" />
                    </x-slot:actions>
                </x-strux::editor-layout.toolbar>

                <h1 class="text-2xl font-semibold">Release 4.2.0</h1>
                <p class="mt-2 text-sm font-normal text-subtle">Add a banner image to see it here.</p>
            </x-strux::editor-layout.preview>
        </x-strux::editor-layout>
--}}
@props([
    'height' => 'h-[calc(100dvh-62px)] lg:h-full',
])

<div {{ $attributes->class([
    $height,
    'flex min-h-0 flex-col overflow-y-auto rounded-xl border border-base bg-base text-default shadow-2xs lg:flex-row lg:overflow-hidden',
]) }}>
    {{ $slot }}
</div>
