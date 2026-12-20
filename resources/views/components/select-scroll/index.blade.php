{{--
    <x-strux::select-scroll> — <x-strux::select> for long lists (timezones,
    countries, large enums).

    Every <x-strux::select> now opens with the chosen option scrolled into
    the middle of the list, so this is the same select under its older
    name. Prefer <x-strux::select> in new code.

    Props
        name              string — form field name                              required
        value             string — the chosen option's value                    null
        label             string — floating label                               null
        placeholder       string — shown when nothing is chosen                 'Select option...'
        helperText        string — small helper text below the field            null
                          (overridden by the first $errors message when invalid)
        disabled          bool                                                  false
        options           array — see <x-strux::select>                         null
        id                string — the button's id; defaults to                null
                          "select-{name}"
        dropdownMaxHeight string — Tailwind max-h-* class for the list          'max-h-72'

    Examples
        <x-strux::select-scroll name="timezone" :value="$user->timezone" :options="$timezones" />

        <x-strux::select-scroll name="country" label="Country"
            :value="$user->country_code"
            :options="$countries" />
--}}
@props([
    'name',
    'value' => null,
    'label' => null,
    'placeholder' => 'Select option...',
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
    {{ $attributes }}
>{{ $slot }}</x-strux::select>
