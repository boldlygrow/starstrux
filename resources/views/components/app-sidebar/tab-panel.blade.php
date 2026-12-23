{{--
    <x-strux::app-sidebar.tab-panel> — The contents one tab of a section
    panel's strip shows (<x-strux::app-sidebar.tabs>): an
    <x-strux::app-sidebar.nav> of items in the panel's own style, a
    <x-strux::app-sidebar.search-panel>, or anything a product puts there
    (an AI tab's prompts). Hidden until its tab is selected.

    Props
        name  string — matches its <x-strux::app-sidebar.tab>                 required

    Example
        <x-strux::app-sidebar.tab-panel name="docs">
            <x-strux::app-sidebar.nav aria-label="Docs">
                <x-strux::app-sidebar.item href="https://docs.example.com/workspaces" icon="phosphor-book-open-text" external>Workspaces Guide</x-strux::app-sidebar.item>
            </x-strux::app-sidebar.nav>
        </x-strux::app-sidebar.tab-panel>
--}}
@aware([
    'id' => 'nav',
    'default' => 'navigate',
])

@props([
    'id' => null,
    'default' => null,
    'name',
])

<div
    role="tabpanel"
    id="{{ $id }}-panel-{{ $name }}"
    aria-labelledby="{{ $id }}-tab-{{ $name }}"
    data-tab-panel="{{ $name }}"
    @if ($name !== $default) hidden @endif
    {{ $attributes }}
>{{ $slot }}</div>
