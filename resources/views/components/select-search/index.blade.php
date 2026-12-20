{{--
    <x-strux::select-search> — <x-strux::select search>: a select whose list
    starts with a search field that filters the options as you type.

    Everything <x-strux::select> takes, with the search on. Options come from
    the `options` prop or <option> children, as for <x-strux::select>; the
    search matches each option's title and its `description`.

    Props
        name              string — form field name                              required
        value             string — the chosen option's value                    null
        label             string — floating label                               null
        placeholder       string — shown when nothing is chosen                 'Select option...'
        searchPlaceholder string — the search field's placeholder               'Search...'
        helperText        string — small helper text below the field            null
                          (overridden by the first $errors message when invalid)
        disabled          bool                                                  false
        options           array — see <x-strux::select>                         null
        id                string — the button's id; defaults to                null
                          "select-{name}"
        dropdownMaxHeight string — Tailwind max-h-* class for the list          'max-h-72'

    Notes
        Opening the list moves focus to the search field, an editable
        combobox (WAI-ARIA): typing filters, Down and Up move through the
        matches, Enter chooses, Escape clears the search and then closes,
        and "No results found" is announced when nothing matches. The rest,
        the keyboard map and wire:model included, is <x-strux::select>'s.

    Examples
        <x-strux::select-search name="country" :options="$countries" />

        <x-strux::select-search name="timezone" label="Timezone"
            searchPlaceholder="Search timezones..."
            :value="$user->timezone"
            :options="$timezones" />

        <x-strux::select-search name="project" wire:model="projectId">
            @foreach($projects as $p)
                <option value="{{ $p->id }}">{{ $p->name }}</option>
            @endforeach
        </x-strux::select-search>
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
