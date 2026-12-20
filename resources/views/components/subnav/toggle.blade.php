{{--
    <x-strux::subnav.toggle> — The button that opens and closes an
    <x-strux::subnav>'s folded list below `lg`. An icon-only
    <x-strux::button> (secondary-outline, 38px). Put it in the app's header,
    not inside the subnav; from `lg` up, where the links are always shown,
    it's hidden.

    Props
        for     string — the subnav's `id`; the button's own id is          required
                `<for>-toggle`
        icon    string — Phosphor icon                                      'phosphor-dots-three-vertical'
        label   string — accessible name (the icon is decorative)           'Toggle navigation'

    Notes
        A `struxDisclosure` (<x-strux::disclosure.script>, CSP-safe): the
        button's `aria-controls` points at the list and `data-remote` makes
        it send a `strux-disclosure` window event that the subnav answers;
        `aria-expanded` follows. A Livewire morph keeps both as they were.

        Other attributes go to the button.

    Examples
        <x-strux::subnav.toggle for="workspace-subnav" />
        <x-strux::subnav.toggle for="workspace-subnav" icon="phosphor-list" label="Show Workspace Sections" />
--}}
@props([
    'for',
    'icon' => 'phosphor-dots-three-vertical',
    'label' => 'Toggle navigation',
])

{{-- .btn sets its display in unlayered CSS, which a lg:hidden on the button
     itself would lose to, so a display:contents wrapper hides it instead. --}}
<span class="contents lg:hidden" x-data="struxDisclosure">
    <x-strux::button
        variant="secondary-outline"
        :icon="$icon"
        id="{{ $for }}-toggle"
        aria-label="{{ $label }}"
        aria-controls="{{ $for }}"
        aria-expanded="false"
        data-remote
        x-on:click="disclosureToggle"
        x-bind:aria-expanded="disclosureAriaExpanded"
        {{ $attributes }}
    />
</span>
@once
    <x-strux::disclosure.script />
@endonce
