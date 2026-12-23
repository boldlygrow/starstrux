{{--
    <x-strux::describe-sidebar> — A record's details in a side column: a header
    (who or what the record is), sections of label/value rows each titled by
    a labelled hairline (<x-strux::divider-hr-labeled variant="section">),
    optional "needs attention" notices, and actions pinned to the bottom. Works on either side of the page. With a rail, icon tabs on the
    outer edge, styled like the app's global rail, switch between panels
    (details, access, activity, notes).

    Props
        id         string|null — prefix for rail tab and panel ids; pass one
                   when a page has more than one describe-sidebar         'describe'
        side       'end' | 'start' — which side of the page it sits on;
                   draws the hairline on the edge facing the content and
                   puts the rail on the outer edge                         'end'
        label      string|null — aria-label for the <aside>               null
        railLabel  string — aria-label for the rail's tab list            'Record panels'
        overlay    bool — a slide-over drawer (a native <dialog>) instead of
                   a column: fixed to the `side` edge, opened by any
                   element with data-strux-open="{id}" (a kanban card),
                   with its own close button. Needs `id`.              false
        open       bool — overlay only: render it already open, not modal  false
                   (a deep link to a card). The page stays usable;
                   Escape (with focus in it) or its close button closes
                   it, and focus moves on to the page's <main>. A page
                   that wants it modal leaves `open` off and dispatches
                   strux-open-dialog on load

    Slots
        header   usually <x-strux::describe-sidebar.header>                  optional
        default  sections, or .panel elements when there is a rail         required
        footer   actions, pinned under the body (e.g. two block buttons)   optional
        rail     .rail-item tabs                                           optional

    Subcomponents
        .header     avatar / icon tile, title, subtitle, badges, actions
        .section    eyebrow title (icon, count, action) over its rows
        .item       one label (left) / value (right) row; `stacked` for long values
        .attention  "Needs attention · N" block of .notice callouts
        .notice     tinted callout: title + one line, optionally a link
        .rail-item  icon tab in the rail, like the app rail's (ARIA tabs)
        .panel      the content a rail tab shows

    Notes
        Width belongs to the caller (e.g. class="w-96"). The root is a flex
        row at full height: header and footer stay put while the body
        scrolls, when the column has a fixed height.
        The rail is a vertical ARIA tab list run by `struxTabs`, like
        <x-strux::tabs>: Up and Down (and Home, End) move between the panels.
        Give the first tab and panel `active`; the selection survives a
        Livewire morph.
        As an overlay it is 27rem wide (full width on phones), with a
        backdrop; Esc and the close button dismiss it, and focus goes back
        to what opened it.
        Inside a Filament slide-over (RecordActions::preview()) the drawer is
        the frame: the sidebar drops its edge and background, its text lines
        up with the drawer's heading, and its section hairlines run 12px past
        the text on the right, like the app sidebar's groups
        (components/filament.css, "Describe sidebar in a drawer").

    Examples
        <x-strux::describe-sidebar label="Identity details" class="w-96">
            <x-slot:header>
                <x-strux::describe-sidebar.header initials="SM" title="Sarah Miller" subtitle="Senior Software Engineer">
                    <x-slot:badges><x-strux::badge variant="plain" color="green" size="sm" rounded="md" dot>Active</x-strux::badge></x-slot:badges>
                </x-strux::describe-sidebar.header>
            </x-slot:header>

            <x-slot:rail>
                <x-strux::describe-sidebar.rail-item name="details" icon="phosphor-identification-card" label="Details" active />
                <x-strux::describe-sidebar.rail-item name="access" icon="phosphor-squares-four" label="Access" />
            </x-slot:rail>

            <x-strux::describe-sidebar.panel name="details" active>
                <x-strux::describe-sidebar.attention :count="1">
                    <x-strux::describe-sidebar.notice tone="danger" title="Slack Invite Failing" href="/requests/1842">4 attempts · seat limit reached</x-strux::describe-sidebar.notice>
                </x-strux::describe-sidebar.attention>
                <x-strux::describe-sidebar.section title="Identity">
                    <x-strux::describe-sidebar.item label="Email" value="sarah.miller@redshirt.example" />
                    <x-strux::describe-sidebar.item label="Employee ID" value="EMP-44821" mono />
                </x-strux::describe-sidebar.section>
            </x-strux::describe-sidebar.panel>

            <x-strux::describe-sidebar.panel name="access">
                <x-strux::describe-sidebar.section title="Access" :count="4" :fields="false">
                    <x-strux::card-access-metadata name="Slack" icon="phosphor-slack-logo" via="Okta SSO" status="Failing" status-color="red" meta="4 attempts" />
                </x-strux::describe-sidebar.section>
            </x-strux::describe-sidebar.panel>

            <x-slot:footer>
                <div class="grid grid-cols-2 gap-3">
                    <x-strux::button size="sm" variant="secondary-outline" text="Suspend" block />
                    <x-strux::button size="sm" text="Edit Identity" block />
                </div>
            </x-slot:footer>
        </x-strux::describe-sidebar>
--}}
@props([
    'id' => null,
    'side' => 'end',
    'label' => null,
    'railLabel' => 'Record panels',
    'overlay' => false,
    'open' => false,
])

@php
    $start = $side === 'start';
    $hasRail = isset($rail);
@endphp

@if ($overlay)
    {{-- A native <dialog> run by struxDialog (overlay/script): a drawer from its edge, opened with
         data-strux-open="{id}" or the strux-open-dialog event. showModal() owns `open`, so a morph must not take it. --}}
    <dialog @if (filled($id)) id="{{ $id }}" @endif @if (filled($label)) aria-label="{{ $label }}" @endif
        data-strux-dialog x-data="struxDialog" x-on:close="closed" x-on:keydown="keydown"
        x-on:pointerdown="press" x-on:click="release" wire:ignore.self tabindex="-1" @if ($open) open @endif
        {{ $attributes->class([
            'strux-describe-sidebar overlay-dialog overlay-drawer fixed inset-y-0 z-10 m-0 h-full max-h-none w-full max-w-none p-0 outline-hidden sm:w-[27rem]',
            'border-border bg-card text-foreground shadow-xl',
            'start-0 end-auto border-e' => $start,
            'overlay-drawer-end end-0 start-auto border-s' => ! $start,
        ]) }}>
@else
    <aside @if (filled($id)) id="{{ $id }}" @endif @if (filled($label)) aria-label="{{ $label }}" @endif
        {{ $attributes->class([
            'strux-describe-sidebar h-full min-h-0 border-border bg-card text-foreground',
            'border-e' => $start,
            'border-s' => ! $start,
        ]) }}>
@endif
    {{-- The row holds the layout (a closed dialog is display:none) and, with a rail, the tabs' state. --}}
    <div @if ($hasRail) x-data="struxTabs" data-strux-tabs @endif @class(['flex h-full min-h-0', 'flex-row-reverse' => $start])>
        <div class="relative flex min-w-0 grow flex-col">
            @if ($overlay)
                <button type="button" data-strux-close class="kanban-icon-btn absolute end-3 top-3 z-10" aria-label="Close">
                    <x-icon name="phosphor-x" class="size-4" aria-hidden="true" />
                </button>
            @endif
            @isset($header)
                <div @class(['px-5 pt-5', 'pe-12' => $overlay])>{{ $header }}</div>
            @endisset

            <div class="strux-describe-sidebar-body min-h-0 grow overflow-y-auto px-5">
                {{ $slot }}
            </div>

            @isset($footer)
                <div class="border-t border-border px-5 py-4">{{ $footer }}</div>
            @endisset
        </div>

        @if ($hasRail)
            <div role="tablist" aria-orientation="vertical" aria-label="{{ $railLabel }}" x-on:keydown="tabsMove"
                @class(['flex w-16 shrink-0 flex-col items-center gap-1 border-border bg-card/90 p-3 dark:bg-black/20', 'border-e' => $start, 'border-s' => ! $start])>
                {{ $rail }}
            </div>
        @endif
    </div>
@if ($overlay)
    </dialog>
    <x-strux::overlay.script />
@else
    </aside>
@endif
@if ($hasRail)
    <x-strux::tabs.script />
@endif
