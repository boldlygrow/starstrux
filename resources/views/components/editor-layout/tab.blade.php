{{--
    <x-strux::editor-layout.tab> — A tab in the `tabs` slot of
    <x-strux::editor-layout.form>, in the underline style of
    <x-strux::tabs.tab>: subtle text at rest, accent text and a 2px accent
    line when it's the active tab.

    Props
        name      string — unique in the editor; pairs the tab with the     required
                  <x-strux::editor-layout.panel> of the same name
        active    bool — the tab shown first                                 false

    Slots
        default    the tab's label

    Notes
        Reads `id` from <x-strux::editor-layout.form> through @aware. The
        button's id is `{id}-tab-{name}`; `aria-controls` points at
        `{id}-panel-{name}`. The form pane's `struxTabs` moves
        `aria-selected` and the roving `tabindex` when another tab is
        chosen; the active look hangs on `aria-selected:` variants.

    Examples
        <x-strux::editor-layout.tab name="content" active>Content</x-strux::editor-layout.tab>
        <x-strux::editor-layout.tab name="settings">Settings</x-strux::editor-layout.tab>
        <x-strux::editor-layout.tab name="audience">Audience</x-strux::editor-layout.tab>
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

<button
    type="button"
    id="{{ $prefix }}-tab-{{ $name }}"
    role="tab"
    aria-selected="{{ $active ? 'true' : 'false' }}"
    aria-controls="{{ $prefix }}-panel-{{ $name }}"
    tabindex="{{ $active ? '0' : '-1' }}"
    x-on:click="tabsSelect"
    x-bind:aria-selected="tabsAriaSelected"
    x-bind:tabindex="tabsTabStop"
    {{ $attributes->class([
        'inline-flex items-center gap-x-2 whitespace-nowrap border-b-2 border-transparent py-3 text-sm font-normal text-subtle hover:text-default focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control disabled:pointer-events-none disabled:opacity-50',
        'aria-selected:border-primary-active aria-selected:font-medium aria-selected:text-primary-active',
    ]) }}
>
    {{ $slot }}
</button>
