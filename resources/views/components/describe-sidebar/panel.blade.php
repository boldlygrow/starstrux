{{--
    <x-strux::describe-sidebar.panel> — The content one rail tab shows:
    sections and attention blocks, hairline-separated.

    Props
        name    string — matches a .rail-item's name                    required
        active  bool — shown first (give the matching rail-item active) false
--}}
@aware(['id'])
@props([
    'id' => null,
    'name',
    'active' => false,
])

@php
    $prefix = $id ?? 'describe';
@endphp

<div id="{{ $prefix }}-panel-{{ $name }}" role="tabpanel" aria-labelledby="{{ $prefix }}-tab-{{ $name }}"
    @unless ($active) hidden @endunless x-bind:hidden="tabsPanelHidden" x-bind:tabindex="tabsPanelStop"
    {{ $attributes->class(['divide-y divide-line-2']) }}>
    {{ $slot }}
</div>
