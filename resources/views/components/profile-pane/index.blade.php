{{--
    <x-strux::profile-pane> — A person's details in a pane on the end edge of
    the page: a title bar, an optional identity block that stays put, and
    collapsible sections that scroll. A slide-over drawer on smaller screens
    that docks open as a layout column from the 2xl breakpoint; `static`
    renders it as a plain column instead.

    Props
        id       string|null — the pane's id, which data-strux-open       'profile-pane-{title slug}'
                 triggers target and the title's id is built from
                 (`{id}-label`). Pass one when a page has two panes
        title    string — the title bar's heading, and the pane's name     'Details'
        static   bool — a plain in-flow <aside>: no overlay behaviour,     false
                 no close button. For a split view you lay out yourself

    Slots
        header   fixed block under the title bar, usually a                optional
                 <x-strux::profile-pane.header>
        default  the scrolling body: <x-strux::profile-pane.section>s      required

    Subcomponents
        <x-strux::profile-pane.header>   Avatar, name, a status line, actions.
        <x-strux::profile-pane.section>  A collapsible section ("Contact").
        <x-strux::profile-pane.row>      One icon + label + value row.

    Notes
        Overlay mode is a native <dialog> run by struxDialog
        (<x-strux::overlay.script>). Below 2xl it is a drawer from the end
        edge, opened from any element:
            <x-strux::button data-strux-open="customer-pane" aria-haspopup="dialog" text="Details" />
        (or the `strux-open-dialog` event). Open, it's modal: the page
        behind is dimmed and inert, focus moves to its first control, Tab
        and Shift+Tab stay inside, and Escape, the close button in the
        title bar or a click on the dimmed page closes it, returning focus
        to the opener. From 2xl it's docked, an ordinary column on the end
        edge (make room for it with `2xl:pe-96` on the page); a drawer left
        open as the window reaches 2xl closes itself into it.
        Deprecated: the older `data-hs-overlay="#{id}"` trigger still toggles it.

        The sections open and close on their own: opening one never closes
        another.

        Accessibility: in overlay mode the pane is a dialog named by its
        title (`aria-labelledby="{id}-label"` on the <h2>), with
        `tabindex="-1"`; a caller's own `aria-labelledby` or `tabindex`
        replaces the default. Static mode is a complementary landmark
        (<aside>) named by the same title.
        Headings: the title is an h2, the identity block's name and the
        section toggles are h3s.

    Examples
        <x-strux::profile-pane id="customer-pane" title="Customer">
            <x-slot:header>
                <x-strux::profile-pane.header name="Dana Ruiz" subtitle="Admin at Northwind Labs" initials="DR">
                    <x-strux::button variant="secondary-outline" size="sm" prefix-icon="phosphor-user" text="View Profile" />
                    <x-strux::button variant="secondary-outline" size="sm" prefix-icon="phosphor-envelope-simple" text="Send Email" />
                </x-strux::profile-pane.header>
            </x-slot:header>

            <x-strux::profile-pane.section title="Contact">
                <x-strux::profile-pane.row icon="phosphor-buildings" label="Organization" value="Northwind Labs" />
                <x-strux::profile-pane.row icon="phosphor-map-pin" label="Region" value="eu-west-1" />
                <x-strux::profile-pane.row icon="phosphor-envelope-simple" label="Email" value="dana.ruiz@northwind.example" />
                <x-strux::profile-pane.row icon="phosphor-globe" label="Website">
                    <x-strux::text-link href="https://northwind.example" external>northwind.example</x-strux::text-link>
                </x-strux::profile-pane.row>
            </x-strux::profile-pane.section>

            <x-strux::profile-pane.section title="Shared Files" :border="false">
                <p class="text-sm font-normal text-subtle">Files shared in this conversation appear here.</p>
            </x-strux::profile-pane.section>
        </x-strux::profile-pane>

        // A plain column inside your own split view
        <x-strux::profile-pane static title="Account" class="w-96 shrink-0">
            <x-strux::profile-pane.section title="Security">
                <x-strux::profile-pane.row icon="phosphor-envelope-simple" label="Email" :value="$user->email" />
            </x-strux::profile-pane.section>
        </x-strux::profile-pane>
--}}
@props([
    'id' => null,
    'title' => 'Details',
    'static' => false,
])

@php
    // Stable across Livewire renders, so triggers, the close button and the
    // dialog's name keep pointing at the same element after a morph.
    $paneId = filled($id) ? $id : 'profile-pane-' . (\Illuminate\Support\Str::slug($title) ?: 'details');
    $labelId = $paneId . '-label';

    // A <dialog> (struxDialog): a drawer from the end edge while it's open
    // (overlay.css slides it in over a dimmed page), docked from 2xl. The
    // dialog's own margins, padding and size limits off.
    $overlay = [
        'overlay-dialog overlay-drawer overlay-drawer-end',
        'fixed inset-y-0 end-0 start-auto z-10 m-0 h-full max-h-none w-full max-w-none p-0 outline-hidden sm:w-96',
        'open:block 2xl:block 2xl:translate-none',
        'border-s border-base bg-base text-default shadow-xl 2xl:shadow-none',
    ];
@endphp

@if ($static)
    <aside
        id="{{ $paneId }}"
        data-slot="profile-pane"
        {{ $attributes->merge(['aria-labelledby' => $labelId])->class(['h-full border-s border-base bg-base text-default']) }}
    >
@else
    <dialog
        id="{{ $paneId }}"
        data-slot="profile-pane"
        data-strux-dialog
        data-close-at="96rem"
        x-data="struxDialog"
        x-on:close="closed"
        x-on:keydown="keydown"
        x-on:pointerdown="press"
        x-on:click="release"
        {{-- showModal() owns the `open` attribute: a morph must not take it away --}}
        wire:ignore.self
        {{ $attributes->merge([
            'tabindex' => '-1',
            'aria-labelledby' => $labelId,
        ])->class($overlay) }}
    >
@endif
    {{-- A closed dialog is display:none, so the column layout lives here
         rather than on the root. --}}
    <div class="flex h-full min-h-0 flex-col">
        <header class="flex min-h-14 shrink-0 items-center justify-between gap-3 border-b border-base px-4 py-2">
            <h2 id="{{ $labelId }}" class="min-w-0 text-base font-semibold [overflow-wrap:anywhere]">{{ $title }}</h2>

            @unless ($static)
                <x-strux::button variant="ghost" size="sm" icon="phosphor-x" aria-label="Close" data-strux-close />
            @endunless
        </header>

        @isset($header)
            <div class="shrink-0">{{ $header }}</div>
        @endisset

        <div class="min-h-0 grow overflow-y-auto overscroll-contain">
            <div data-slot="profile-pane-sections">
                {{ $slot }}
            </div>
        </div>
    </div>
@if ($static)
    </aside>
@else
    </dialog>
    @once
        <x-strux::overlay.script />
    @endonce
@endif
