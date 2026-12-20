{{--
    <x-strux::profile-pane.section> — One collapsible section in a
    <x-strux::profile-pane>'s body ("Contact", "Shared Files"): a heading
    that toggles it, over rows or any other content. The caret turns while
    it's open.

    Props
        title    string — the section heading and the toggle's label       required
        open     bool — render it expanded                                 true
        border   bool — a hairline under the section; pass false on the    true
                 last one
        id       string|null — the accordion item's id; the toggle is      'profile-pane-section-{title slug}'
                 `{id}-toggle` and the region `{id}-collapse`

    Slots
        default  <x-strux::profile-pane.row>s, or any content              required

    Notes
        The struxCollapsible Alpine component (<x-strux::overlay.script>):
        Enter or Space on the toggle shows or hides the section, animated
        open and shut in 200ms. Sections open and close on their own. The
        open state lives in the browser, and a Livewire update keeps it.

        The toggle is a <button> with `aria-expanded` and `aria-controls`,
        inside an <h3>; the content is a region named by the toggle. Ids
        come from the title, so two sections with one title on a page need
        their own `id`s.

    Examples
        <x-strux::profile-pane.section title="Contact">
            <x-strux::profile-pane.row icon="phosphor-buildings" label="Organization" value="Northwind Labs" />
            <x-strux::profile-pane.row icon="phosphor-map-pin" label="Region" value="eu-west-1" />
        </x-strux::profile-pane.section>

        // Closed at first, free content, no hairline under the last section
        <x-strux::profile-pane.section title="Shared Files" :open="false" :border="false">
            <p class="text-sm font-normal text-subtle">Files shared in this conversation appear here.</p>
        </x-strux::profile-pane.section>
--}}
@props([
    'title',
    'open' => true,
    'border' => true,
    'id' => null,
])

@php
    $sectionId = filled($id) ? $id : 'profile-pane-section-' . \Illuminate\Support\Str::slug($title);
@endphp

<div id="{{ $sectionId }}" x-data="struxCollapsible" data-open="{{ $open ? 'true' : 'false' }}" {{ $attributes->class([
    'border-b border-base' => $border,
]) }}>
    <h3>
        <button
            type="button"
            id="{{ $sectionId }}-toggle"
            x-on:click="toggle"
            x-bind:aria-expanded="open"
            class="group/toggle flex w-full items-center justify-between gap-3 px-4 py-3 text-start text-sm font-medium transition-colors duration-120 hover:bg-muted-hover focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-control"
            aria-expanded="{{ $open ? 'true' : 'false' }}"
            aria-controls="{{ $sectionId }}-collapse"
        >
            <span class="min-w-0">{{ $title }}</span>
            <x-icon name="phosphor-caret-down" class="size-4 shrink-0 text-icon-subtle transition-transform duration-200 group-aria-expanded/toggle:rotate-180" aria-hidden="true" />
        </button>
    </h3>

    <div
        id="{{ $sectionId }}-collapse"
        role="region"
        aria-labelledby="{{ $sectionId }}-toggle"
        x-show="open"
        x-collapse.duration.200ms
        @unless ($open) x-cloak @endunless
    >
        <div class="flex flex-col gap-1 px-4 pb-4">
            {{ $slot }}
        </div>
    </div>
</div>

@once
    <x-strux::overlay.script />
@endonce
