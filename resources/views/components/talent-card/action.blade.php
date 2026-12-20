{{--
    <x-strux::talent-card.action> — A quick-action icon button for the
    `actions` slot of <x-strux::talent-card.avatar>: an icon-only
    <x-strux::button> (secondary-outline, 32px) whose label is its accessible
    name and its tooltip.

    Props
        icon     string — Phosphor icon                                     required
        label    string — accessible name, and the tooltip's text           null
        tooltip  bool — show the label as a tooltip on hover and focus.     true
                 Turn it off when the button opens a dropdown: the menu
                 is the feedback, and a tooltip would compete with it
        as       'button' | 'a'                                             'button'
        href     string — link target when as="a"                           null

    Notes
        An aria-label from the caller wins over `label`. Other attributes
        (wire:click, class, aria-*) go to the button.

        As a dropdown's trigger, put it in the dropdown's `trigger` slot with
        data-dropdown-trigger, aria-haspopup="menu",
        aria-expanded="false" and the dropdown's `id`, which labels its menu
        (see the <x-strux::talent-card> example).

    Examples
        <x-strux::talent-card.action icon="phosphor-star" label="Add to Favorites" wire:click="favorite" />

        <x-strux::talent-card.action icon="phosphor-envelope" label="Email Priya" as="a" href="mailto:priya@example.com" />
--}}
@props([
    'icon',
    'label' => null,
    'tooltip' => true,
    'as' => 'button',
    'href' => null,
])

<x-strux::button
    variant="secondary-outline"
    size="sm"
    :icon="$icon"
    :as="$as === 'a' ? 'a' : 'button'"
    :href="$href"
    :tooltip="$tooltip && filled($label) ? $label : null"
    {{ $attributes->merge(['aria-label' => $label]) }}
/>
