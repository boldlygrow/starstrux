{{--
    <x-strux::editor-layout.panel> — The content one
    <x-strux::editor-layout.tab> shows, in the body of
    <x-strux::editor-layout.form>.

    Props
        name      string — the matching tab's `name`                        required
        active    bool — shown first; the others render `hidden`            false

    Notes
        Reads `id` from <x-strux::editor-layout.form> through @aware. The
        panel's id is `{id}-panel-{name}` and its `aria-labelledby` points at
        `{id}-tab-{name}`. The form pane's `struxTabs` moves the `hidden`
        attribute between panels, and gives a panel with nothing focusable
        in it tabindex="0". Mark exactly one panel `active`.

    Examples
        <x-strux::editor-layout.panel name="content" active>
            <form class="flex flex-col gap-y-5">...</form>
        </x-strux::editor-layout.panel>

        <x-strux::editor-layout.panel name="settings">
            <x-strux::input name="slug" label="URL" />
        </x-strux::editor-layout.panel>
--}}
@aware(['id'])
@props([
    'id' => null,
    'name',
    'active' => false,
])

@php
    $prefix = $id ?? 'editor';
@endphp

<div
    id="{{ $prefix }}-panel-{{ $name }}"
    role="tabpanel"
    aria-labelledby="{{ $prefix }}-tab-{{ $name }}"
    @if (! $active) hidden @endif
    x-bind:hidden="tabsPanelHidden"
    x-bind:tabindex="tabsPanelStop"
    {{ $attributes->class(['focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control']) }}
>
    {{ $slot }}
</div>
