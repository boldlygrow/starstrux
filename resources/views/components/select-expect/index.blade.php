{{--
    <x-strux::select-expect> — <x-strux::select search> for options that carry
    a description: each row shows its description as a second line under the
    title, and the search matches both.

    "Expect" is the project's shorthand for "extended search across value and
    description".

    Options must include a description for the variant to be useful. Two ways
    to supply them:
      1. `options` prop — a list of arrays with 'value', 'label',
         'description', and optionally 'icon' or 'image', 'selected',
         'disabled' (see <x-strux::select>).
      2. Default slot — <option> children with `data-description` (and
         `data-icon` or `data-image`).

    Props
        name              string — form field name                              required
        value             string — the chosen option's value                    null
        label             string — floating label                               null
        placeholder       string — shown when nothing is chosen                 'Select option...'
        searchPlaceholder string — the search field's placeholder               'Search...'
        helperText        string — small helper text below the field            null
                          (overridden by the first $errors message when invalid)
        disabled          bool                                                  false
        options           array — see above                                     null
        id                string — the button's id; defaults to                null
                          "select-{name}"
        dropdownMaxHeight string — Tailwind max-h-* class for the list          'max-h-72'

    Notes
        The same widget as <x-strux::select-search>; its keyboard map and
        wire:model behaviour are <x-strux::select>'s.

    Examples
        <x-strux::select-expect name="region" :options="[
            ['value' => 'us-east-1', 'label' => 'us-east-1', 'description' => 'N. Virginia'],
            ['value' => 'eu-west-1', 'label' => 'eu-west-1', 'description' => 'Ireland'],
            ['value' => 'ap-northeast-1', 'label' => 'ap-northeast-1', 'description' => 'Tokyo'],
        ]" />

        <x-strux::select-expect name="user_id" label="Assignee" wire:model="userId" :options="$users" />
--}}
@props([
    'name',
    'value' => null,
    'label' => null,
    'placeholder' => 'Select option...',
    'searchPlaceholder' => 'Search...',
    'helperText' => null,
    'disabled' => false,
    'options' => null,
    'id' => null,
    'dropdownMaxHeight' => 'max-h-72',
])

<x-strux::select
    :name="$name"
    :value="$value"
    :label="$label"
    :placeholder="$placeholder"
    :helper-text="$helperText"
    :disabled="$disabled"
    :options="$options"
    :id="$id"
    :dropdown-max-height="$dropdownMaxHeight"
    search
    :search-placeholder="$searchPlaceholder"
    {{ $attributes }}
>{{ $slot }}</x-strux::select>
