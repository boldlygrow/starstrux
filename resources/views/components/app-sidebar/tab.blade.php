{{--
    <x-strux::app-sidebar.tab> — One tab in a section panel's strip
    (<x-strux::app-sidebar.tabs>, its `tabs` slot): an icon cell, named in its
    tooltip and to a screen reader, that shows the panel of the same `name`.

    Props
        name    string — matches its <x-strux::app-sidebar.tab-panel>          required
        icon    icon name                                                      required
        label   string — its name: tooltip and accessible name                 required
        accent  bool — the icon in the accent (the Actions tab)                false

    Example
        <x-strux::app-sidebar.tab name="actions" icon="phosphor-lightning-fill" label="Actions" accent />
--}}
@aware([
    'id' => 'nav',
    'default' => 'navigate',
])

@props([
    'id' => null,
    'default' => null,
    'name',
    'icon',
    'label',
    'accent' => false,
])

@php
    $selected = $name === $default;
@endphp

<x-strux::tooltip :text="$label" placement="bottom" class="nav-tab-cell">
    <button
        type="button"
        role="tab"
        id="{{ $id }}-tab-{{ $name }}"
        aria-controls="{{ $id }}-panel-{{ $name }}"
        aria-selected="{{ $selected ? 'true' : 'false' }}"
        aria-label="{{ $label }}"
        tabindex="{{ $selected ? '0' : '-1' }}"
        data-tab="{{ $name }}"
        x-on:click="navTabsSelect"
        {{ $attributes->class(['nav-tab', 'nav-tab-accent' => $accent]) }}
    ><x-icon :name="$icon" class="size-5" aria-hidden="true" /></button>
</x-strux::tooltip>
