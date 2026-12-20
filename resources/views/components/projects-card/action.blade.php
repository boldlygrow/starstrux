{{--
    <x-strux::projects-card.action> — One icon button in a
    <x-strux::projects-card.actions> group: a small ghost
    <x-strux::button> whose label is its accessible name and its tooltip.

    Props
        icon     string — Phosphor icon                                     required
        label    string — accessible name and tooltip ("Close Project")     required
        as       'button' | 'a'                                             'button'
        href     string — the link, when as='a'                             null
        type     'button' | 'submit' — when as='button'                     'button'

    Notes
        The tooltip opens on hover and on keyboard focus (<x-strux::button>
        wraps itself in <x-strux::tooltip>). The label is the button's name
        (`aria-label`), so the tooltip isn't read a second time.

        Other attributes go to the <button> or <a>: wire:click, x-on:*,
        class. `disabled` disables it; it stays focusable (`aria-disabled`)
        so the keyboard still reaches the label, and it doesn't act.

    Examples
        <x-strux::projects-card.action icon="phosphor-copy" label="Duplicate Project" wire:click="duplicate({{ $project->id }})" />
        <x-strux::projects-card.action icon="phosphor-archive" label="Close Project" wire:click="close({{ $project->id }})" />
        <x-strux::projects-card.action icon="phosphor-pencil-simple" label="Edit Project" as="a" href="/projects/1/edit" />
--}}
@props([
    'icon',
    'label',
    'as' => 'button',
    'href' => null,
    'type' => 'button',
])

<x-strux::button
    variant="ghost"
    size="sm"
    :icon="$icon"
    :tooltip="$label"
    :aria-label="$label"
    :as="$as === 'a' ? 'a' : 'button'"
    :href="$href"
    :type="$type"
    {{ $attributes }}
/>
