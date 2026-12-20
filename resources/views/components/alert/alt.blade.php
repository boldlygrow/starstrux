{{--
    <x-strux::alert.alt> — Older: an alert in raw palette colours. Use <x-strux::card-alert>.

    An icon, an optional title and the message, with an optional close
    button.

    Props
        variant      'info' | 'success' | 'warning' | 'danger'             'info'
        title        string — a bold line above the message                null
        dismissible  bool — a close button at the end                      false
        closeLabel   string — the close button's accessible name           'Dismiss'

    Notes
        The close button hides the alert (`struxDismiss`,
        <x-strux::dismiss.script>, CSP-safe) and moves focus to the next
        control on the page, or the previous one at the end. A Livewire
        morph keeps it hidden.

    Examples
        <x-strux::alert.alt variant="success" title="Saved">Your settings were saved.</x-strux::alert.alt>
        <x-strux::alert.alt variant="warning" dismissible>The sync is running late.</x-strux::alert.alt>
--}}
@props([
    'variant' => 'info',
    'title' => null,
    'dismissible' => false,
    'closeLabel' => 'Dismiss',
])

@php
    $variants = [
        'success' => ['wrap' => 'bg-teal-50 border-teal-200 text-teal-800', 'icon' => 'phosphor-check-circle', 'icon_color' => 'text-teal-600'],
        'danger' => ['wrap' => 'bg-red-50 border-red-200 text-red-800', 'icon' => 'phosphor-warning-circle', 'icon_color' => 'text-red-600'],
        'warning' => ['wrap' => 'bg-yellow-50 border-yellow-200 text-yellow-800', 'icon' => 'phosphor-warning', 'icon_color' => 'text-yellow-600'],
        'info' => ['wrap' => 'bg-blue-50 border-blue-200 text-blue-800', 'icon' => 'phosphor-info', 'icon_color' => 'text-blue-600'],
    ];
    $v = $variants[$variant] ?? $variants['info'];
@endphp

<div
    @if ($dismissible) x-data="struxDismiss" data-strux-dismiss x-bind:hidden="dismissHidden" @endif
    {{ $attributes->class("border rounded-lg p-4 flex items-start gap-3 {$v['wrap']}") }}
    role="alert"
>
    <x-dynamic-component :component="$v['icon']" :class="'shrink-0 size-5 mt-0.5 ' . $v['icon_color']" aria-hidden="true" />
    <div class="min-w-0 flex-1 text-sm">
        @if ($title)
            <p class="font-semibold">{{ $title }}</p>
        @endif
        <div>{{ $slot }}</div>
    </div>
    @if ($dismissible)
        <button
            type="button"
            class="-m-1 inline-flex size-6 shrink-0 items-center justify-center rounded-md text-current/70 hover:text-current focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control"
            aria-label="{{ $closeLabel }}"
            x-on:click="dismissHide"
        >
            <x-phosphor-x class="size-4" aria-hidden="true" />
        </button>
    @endif
</div>
@if ($dismissible)
    @once
        <x-strux::dismiss.script />
    @endonce
@endif
