{{--
    <x-strux::integration-card.connect> — A Connect toggle: a checkbox drawn as
    a small button that reads "Connect" and, once checked, "Connected" with a
    check. <x-strux::integration-card> uses it; it works beside anything that
    can be linked and unlinked.

    Props
        name              string — the checkbox's input name                  required
        value             scalar — submitted while connected                  '1'
        checked           bool — starts connected                             false
        disabled          bool                                                false
        id                string — the input's id                             derived from `name`
        integration       string — the service's name, added for screen       null
                          readers ("Connect Slack") so several toggles on a
                          page don't all read "Connect"
        connectLabel      string — the label while not connected              'Connect'
        connectedLabel    string — the label while connected                  'Connected'

    Notes
        No script: the label swaps on the checkbox's :checked state, and a
        checked toggle takes the selected-choice tint. Attributes go on the
        <input>, so wire:model, x-model and data-* reach it. The input is
        visually hidden, not removed, so Tab reaches it and Space toggles it;
        the button shows the 2px focus outline.

        Screen readers hear a checkbox named by the visible label plus
        `integration`, with its checked state.

    Examples
        <x-strux::integration-card.connect name="integrations[slack]" integration="Slack" checked />

        <x-strux::integration-card.connect
            name="integrations[github]"
            integration="GitHub"
            wire:model.live="connections.github"
        />
--}}
@props([
    'name',
    'value' => '1',
    'checked' => false,
    'disabled' => false,
    'id' => null,
    'integration' => null,
    'connectLabel' => 'Connect',
    'connectedLabel' => 'Connected',
])

@php
    $inputId = filled($id) ? $id : 'integration-connect-' . \Illuminate\Support\Str::slug($name);
@endphp

<label
    for="{{ $inputId }}"
    data-slot="integration-connect"
    @class([
        'relative inline-flex h-8 shrink-0 items-center gap-1.5 rounded-lg border px-3 text-sm font-medium whitespace-nowrap transition-colors duration-[120ms]',
        // rest: a control edge; checked: the selected-choice tint
        'border-control bg-field text-default hover:border-control-hover',
        'has-checked:border-control/70 has-checked:bg-control/10',
        'has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-control',
        'cursor-pointer' => ! $disabled,
        'cursor-not-allowed opacity-50' => $disabled,
    ])
>
    <input
        type="checkbox"
        id="{{ $inputId }}"
        name="{{ $name }}"
        value="{{ $value }}"
        @checked($checked)
        @disabled($disabled)
        {{ $attributes->class(['peer sr-only']) }}
    >

    <span class="peer-checked:hidden">{{ $connectLabel }}@if (filled($integration))<span class="sr-only"> {{ $integration }}</span>@endif</span>

    <span class="hidden items-center gap-1.5 peer-checked:inline-flex">
        <x-icon name="phosphor-check-bold" class="size-3.5 shrink-0" aria-hidden="true" />
        <span>{{ $connectedLabel }}@if (filled($integration))<span class="sr-only"> {{ $integration }}</span>@endif</span>
    </span>
</label>
