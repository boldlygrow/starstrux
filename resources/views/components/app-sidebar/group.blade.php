{{--
    <x-strux::app-sidebar.group> — A labelled group of panel rows. Renders
    <x-strux::sidebar.group>: an eyebrow label, a hairline above every group
    but the first, and, when collapsible, a label that opens and closes the
    group (a disclosure: a button with aria-expanded over its rows).

    Props
        label        string — the group's eyebrow label                     null
        collapsible  bool — the label becomes the group's toggle            false
        open         bool — starts open when collapsible                    true

    Slots
        default      <x-strux::app-sidebar.item> rows

    Examples
        <x-strux::app-sidebar.group label="Tenants">
            <x-strux::app-sidebar.item href="/tenants" icon="phosphor-list">All Tenants</x-strux::app-sidebar.item>
        </x-strux::app-sidebar.group>

        <x-strux::app-sidebar.group label="Developer Resources" collapsible :open="false">
            <x-strux::app-sidebar.item href="https://docs.example.com/api" icon="phosphor-code" external>API Reference</x-strux::app-sidebar.item>
        </x-strux::app-sidebar.group>
--}}
@props([
    'label' => null,
    'collapsible' => false,
    'open' => true,
])

<x-strux::sidebar.group :label="$label" :collapsible="$collapsible" :open="$open" {{ $attributes }}>{{ $slot }}</x-strux::sidebar.group>
