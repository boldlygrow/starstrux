{{--
    <x-strux::select> — A select field: a button showing the chosen option,
    opening a list of options with icons, avatars, badges, descriptions and
    groups, and an optional search field. A real <select> holds the value,
    so a plain form submits it and `wire:model` works with any modifier.

    Options can be supplied two ways — pick whichever is more ergonomic:
      1. `options` prop — associative array `[value => label]` or list of
         `['value' => ..., 'label' => ..., 'icon' => ..., 'image' => ..., 'badge' => ..., 'description' => ..., 'selected' => bool, 'disabled' => bool]`.
         Each option can show ONE of:
           - `icon`  — a Blade icon name, e.g. `phosphor-globe`,
                      `flag-country-us` (any blade-icons set works).
           - `image` — an image URL rendered as a circular `<img>` (avatars).
         The chosen option's graphic also shows in the button.
         `badge` is short plain text in a pill at the row's end ("Preview",
         "Beta"); it doesn't show in the button. `description` is a second
         line under the title, which the search matches too.
         A group is an entry with its own `options`:
         `['label' => 'Europe', 'options' => [...]]`.
      2. Default slot — raw <option> and <optgroup> children. An <option>
         can carry `data-icon`, `data-image`, `data-badge` and
         `data-description`, which mean what the keys above mean.

    Props
        name               string — form field name                             required
        value              string — the chosen option's value                   null
        label              string — floating label (omit for plain select)      null
        placeholder        string — shown when nothing is chosen                'Select option...'
        helperText         string — small helper text below the field           null
                           (overridden by the first $errors message when invalid)
        disabled           bool                                                 false
        options            array — see above                                    null
        id                 string — the id of the control a <label for>         null
                           names and a person uses. By default that's the
                           button (role="combobox"), and the hidden
                           <select> holding the value is "{id}-value".
                           With `native` it's the <select> itself, and
                           nothing is "{id}-value". Either way it defaults
                           to a slug of "select-{name}", the same on every
                           render, and the helper text is "{id}-helper"
        dropdownMaxHeight  string — Tailwind max-h-* class for the list         'max-h-72'
        placement          string — 'bottom' (always open down) or 'top'        null
                           (always open up). Null opens down unless there's
                           more room above.
        native             bool   — the browser's own <select> in the same      false
                           box: no icons, images, badges or search. The
                           <select> keeps `id` (see `id`)
        hideToggleTitle    bool   — the button shows only the chosen option's   false
                           icon or image (its title stays for screen
                           readers); the list keeps full titles. Only when
                           every option has a graphic.
        search             bool   — a search field at the top of the list       false
                           that filters options by title and description
        searchPlaceholder  string — the search field's placeholder              'Search...'

    Behaviour (the struxSelect Alpine component, <x-strux::select.script>)
        WAI-ARIA select-only combobox: the button is role="combobox"
        (aria-expanded, aria-controls, aria-activedescendant) and the list
        role="listbox", its rows role="option" with aria-selected. The list
        opens in the top layer, so a dialog or a scrolling card never clips
        it, under the button or above it when there's more room there
        (`window.struxPlaceFloating`, from <x-strux::floating.script>).
        Keys, closed: Enter, Space, Down, Up open on the chosen option; Home
        and End on the first or last; a character on the first option that
        starts with it. Open: Down, Up, Home, End, Page Down, Page Up move,
        skipping disabled options; typing jumps to a match; Enter or Space
        chooses and closes; Escape closes; Tab chooses and moves on. Focus
        stays on the button, so it's where it was when the list closes.
        With `search`, opening moves focus to the search field (an editable
        combobox): typing filters, with "No results found" when nothing
        matches; Escape clears the search, then closes.

        Every attribute but class, wire:key and the aria-* ones goes on the
        native <select> (wire:model, required, x-on:change…); aria-label,
        aria-labelledby, aria-describedby, aria-invalid and aria-required go
        on the button, which is what assistive technology reads.

    Livewire
        A pick sets the native select's value and dispatches `input` and
        `change` on it, and leaving the field dispatches `blur`, so
        `wire:model`, `.live`, `.blur` and `.live.debounce` all work. When
        Livewire (or a script) sets the native select, the button and list
        follow. The options morph like any markup, so they can change with
        the component's state; a caller's wire:key goes on the wrapper, to
        swap the whole field when the key changes.

        With `wire:model`, or a `value` that matches none of the options, an
        empty option goes first in the native select, so the button shows
        the placeholder rather than the first option as if it were chosen.
        A plain select with neither keeps submitting its first option. An
        option of yours with an empty value (`'' => 'None'`) is listed and
        can be chosen.

    Errors
        With a message in Laravel's `$errors` for `name`, the button gets the
        destructive edge and aria-invalid="true", and the message replaces
        the helper text, linked with aria-describedby.

    Examples
        <x-strux::select name="status" placeholder="Pick a status" :options="[
            'active' => 'Active',
            'paused' => 'Paused',
            'archived' => 'Archived',
        ]" />

        <x-strux::select name="role" label="Role" :value="$user->role" :options="$roles" />

        <x-strux::select name="country" label="Country" search>
            <option value="us" data-icon="flag-country-us">United States</option>
            <option value="uk" data-icon="flag-country-gb">United Kingdom</option>
        </x-strux::select>

        <x-strux::select name="plan" wire:model.live="plan" :options="$plans" />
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
    'placement' => null,
    'hideToggleTitle' => false,
    'native' => false,
    'search' => false,
    'searchPlaceholder' => 'Search...',
])

@php
    // Derived from the name, never random, so Livewire's morph and the label's
    // `for` stay in step across renders.
    $selectId = $id ?? \Illuminate\Support\Str::slug('select-' . $name);

    $hasWireModel = is_string($attributes->wire('model')->value()) && $attributes->wire('model')->value() !== '';
    $given = $value instanceof \BackedEnum ? $value->value : $value;
    $given = $given === null || is_array($given) ? null : (string) $given;

    // Every option, from the `options` prop or the slot's <option>s, as one shape
    $option = fn ($key, $opt) => is_array($opt)
        ? [
            'value' => (string) ($opt['value'] ?? $key),
            'label' => (string) ($opt['label'] ?? $opt['value'] ?? $key),
            'disabled' => ! empty($opt['disabled']),
            'selected' => ! empty($opt['selected']),
            'icon' => $opt['icon'] ?? null,
            'image' => $opt['image'] ?? null,
            'badge' => $opt['badge'] ?? null,
            'description' => $opt['description'] ?? null,
        ]
        : ['value' => (string) $key, 'label' => (string) $opt, 'disabled' => false, 'selected' => false, 'icon' => null, 'image' => null, 'badge' => null, 'description' => null];

    $entries = [];
    if (is_array($options)) {
        foreach ($options as $key => $opt) {
            if (is_array($opt) && isset($opt['options']) && is_array($opt['options'])) {
                $group = ['group' => (string) ($opt['label'] ?? $key), 'options' => []];
                foreach ($opt['options'] as $k => $o) {
                    $group['options'][] = $option($k, $o);
                }
                $entries[] = $group;
            } else {
                $entries[] = $option($key, $opt);
            }
        }
    } elseif (! $native && trim((string) $slot) !== '') {
        // The slot's markup goes into the native select as it is; the list is built from what it parses to
        $document = \Dom\HTMLDocument::createFromString('<!DOCTYPE html><select>' . $slot . '</select>', LIBXML_NOERROR, 'UTF-8');
        $fromElement = fn ($el) => [
            'value' => $el->hasAttribute('value') ? $el->getAttribute('value') : trim(preg_replace('/\s+/', ' ', $el->textContent)),
            'label' => $el->getAttribute('label') ?: trim(preg_replace('/\s+/', ' ', $el->textContent)),
            'disabled' => $el->hasAttribute('disabled'),
            'selected' => $el->hasAttribute('selected'),
            'icon' => $el->getAttribute('data-icon'),
            'image' => $el->getAttribute('data-image'),
            'badge' => $el->getAttribute('data-badge'),
            'description' => $el->getAttribute('data-description'),
        ];
        // childNodes, not children: PHP 8.4's Dom\Element has no `children`, and the list came out empty there
        foreach ($document->querySelector('select')?->childNodes ?? [] as $child) {
            if (! $child instanceof \Dom\Element) {
                continue;
            }
            if ($child->localName === 'optgroup') {
                $group = ['group' => (string) $child->getAttribute('label'), 'options' => []];
                foreach ($child->querySelectorAll('option') as $el) {
                    $group['options'][] = $fromElement($el) + ($child->hasAttribute('disabled') ? ['disabled' => true] : []);
                }
                $entries[] = $group;
            } elseif ($child->localName === 'option') {
                $entries[] = $fromElement($child);
            }
        }
    }

    $flat = [];
    foreach ($entries as $entry) {
        foreach (isset($entry['group']) ? $entry['options'] : [$entry] as $o) {
            $flat[] = $o;
        }
    }
    $isSelected = fn (array $o) => $o['selected'] || ($given !== null && is_array($options) && $o['value'] === $given);

    // An empty first option when the bound or given value matches no option, so
    // the button shows the placeholder instead of the first option as if it were
    // chosen. A plain select with neither keeps submitting its first option.
    // With wire:model and no `value`, Livewire sets the value after render.
    $needsEmptyOption = is_array($options) && ($hasWireModel || $given !== null)
        && ! collect($flat)->contains(fn ($o) => $o['value'] === '' || $isSelected($o));

    // What the native select will show before any script runs: the last option
    // marked selected, else the placeholder, else the first one not disabled
    $chosen = collect($flat)->filter($isSelected)->keys()->last();
    if ($chosen === null && ! $needsEmptyOption) {
        $chosen = collect($flat)->search(fn ($o) => ! $o['disabled']);
        $chosen = $chosen === false ? null : $chosen;
    }

    $hasLabel = filled($label);

    // Helper text mirrors <x-strux::input>: the first validation message for `name`
    // replaces it when the field is invalid.
    $hasError = filled($name) && isset($errors) && $errors->has($name);
    $effectiveHelper = $hasError ? $errors->first($name) : $helperText;

    // Keep a caller's aria-describedby and add the helper's id to it, as
    // <x-strux::input> does: a second attribute would be ignored.
    $describedByIds = array_filter(explode(' ', (string) $attributes->get('aria-describedby')));
    if (filled($effectiveHelper)) {
        $describedByIds[] = $selectId . '-helper';
    }
    // Likewise aria-invalid: true with an error, otherwise the caller's, once.
    $ariaInvalid = $hasError ? 'true' : $attributes->get('aria-invalid');

    // An option's icon or avatar, the same in its row and in the button
    $graphic = function (array $o) {
        if (filled($o['image'])) {
            return new \Illuminate\Support\HtmlString('<img src="' . e($o['image']) . '" alt="" class="size-5 rounded-full object-cover" />');
        }
        if (filled($o['icon'])) {
            return svg($o['icon'], 'size-5', ['aria-hidden' => 'true']);
        }

        return null;
    };
@endphp

@if ($native)
<div {{ $attributes->only('class') }}>
    <div class="relative">
    {{-- The box matches <x-strux::input>: bg-card, px-3, its error border.
         bg-none drops the arrow @tailwindcss/forms draws, under our chevron. --}}
    <select
        name="{{ $name }}"
        id="{{ $selectId }}"
        @if ($disabled) disabled @endif
        @if (filled($ariaInvalid)) aria-invalid="{{ $ariaInvalid }}" @endif
        @if (! empty($describedByIds)) aria-describedby="{{ implode(' ', $describedByIds) }}" @endif
        @class([
            'peer block w-full cursor-pointer appearance-none bg-none rounded-lg border border-input-line bg-card text-start text-sm text-foreground hover:border-input-line-hover focus:border-control focus:outline-hidden focus:ring-1 focus:ring-control disabled:pointer-events-none disabled:opacity-50',
            '!border-destructive focus:!ring-destructive focus:!border-destructive' => $hasError,
            $hasLabel ? 'pt-6 pb-2 ps-3 pe-9' : 'py-2.5 ps-3 pe-9',
        ])
        {{ $attributes->except(['class', 'aria-describedby', 'aria-invalid']) }}
    >
    @if ($needsEmptyOption)
        <option value="" disabled selected>{{ $placeholder }}</option>
    @endif
    @if (is_array($options))
        @foreach ($entries as $entry)
            @if (isset($entry['group']))
                <optgroup label="{{ $entry['group'] }}">
                @foreach ($entry['options'] as $o)
                    <option value="{{ $o['value'] }}" @if ($o['disabled']) disabled @endif @if ($isSelected($o)) selected @endif>{{ $o['label'] }}</option>
                @endforeach
                </optgroup>
            @else
                <option
                    value="{{ $entry['value'] }}"
                    @if ($entry['disabled']) disabled @endif
                    @if ($isSelected($entry)) selected @endif
                >{{ $entry['label'] }}</option>
            @endif
        @endforeach
    @else
        {{ $slot }}
    @endif
    </select>
    <div class="pointer-events-none absolute end-3 top-1/2 -translate-y-1/2 peer-disabled:opacity-50" aria-hidden="true"><x-icon name="phosphor-caret-down" class="size-3.5 shrink-0 text-muted-foreground" /></div>

    @if ($hasLabel)
        <label
            for="{{ $selectId }}"
            class="absolute top-0 start-0 ps-3 pe-9 h-full z-10 pointer-events-none flex items-center origin-top-left truncate uppercase tracking-wider text-xs text-field-subtle font-medium scale-90 translate-x-0.5 -translate-y-2.5 peer-disabled:opacity-50"
        >{{ $label }}</label>
    @endif
    </div>

    @if (filled($effectiveHelper))
        <p
            id="{{ $selectId }}-helper"
            @class([
                'mt-2 text-xs',
                'text-destructive' => $hasError,
                'text-field-subtle' => ! $hasError,
            ])
        >{{ $effectiveHelper }}</p>
    @endif
</div>
@else
@php
    $triggerAttributes = ['aria-label', 'aria-labelledby', 'aria-describedby', 'aria-invalid', 'aria-required'];
    $labelledBy = $attributes->get('aria-labelledby') ?: ($hasLabel ? $selectId . '-label' : null);
    $ariaLabel = $attributes->get('aria-label');
    $ariaRequired = $attributes->get('aria-required') ?: ($attributes->has('required') ? 'true' : null);
    $titleClass = $hideToggleTitle ? 'sr-only' : 'truncate';

    // The list's rows in order: a group's start and end around its options
    $rows = [];
    $index = 0;
    foreach ($entries as $g => $entry) {
        if (isset($entry['group'])) {
            $rows[] = ['group' => $g, 'label' => $entry['group']];
            foreach ($entry['options'] as $o) {
                $rows[] = ['option' => $o, 'index' => $index++];
            }
            $rows[] = ['end' => true];
        } else {
            $rows[] = ['option' => $entry, 'index' => $index++];
        }
    }

    if ($hideToggleTitle) {
        $togglePadding = 'py-2.5 ps-3 pe-8';
    } else {
        $togglePadding = $hasLabel ? 'pt-6 pb-2 ps-4 pe-9' : 'py-2.5 ps-4 pe-9';
    }
@endphp
@once
    <x-strux::select.script />
@endonce
<div
    {{ $attributes->only(['class', 'wire:key']) }}
    x-data="struxSelect"
    data-placeholder="{{ $placeholder }}"
    @if ($search) data-no-results="No results found" @endif
    @if (in_array($placement, ['top', 'bottom'], true)) data-placement="{{ $placement }}" @endif
    x-on:click.outside="selectDismiss"
    x-on:focusout="selectLeave"
    x-on:strux-select-sync.window="selectRead"
>
    <div class="relative">
    {{-- The form value: out of sight and out of the accessibility tree, but laid
         over the button, so the browser's own "fill in this field" bubble for
         `required` points at the right place. --}}
    <select
        x-ref="native"
        name="{{ $name }}"
        id="{{ $selectId }}-value"
        @if ($disabled) disabled @endif
        aria-hidden="true"
        tabindex="-1"
        class="pointer-events-none absolute inset-0 size-full opacity-0"
        x-on:change="selectRead"
        x-on:focus="selectFocusTrigger"
        {{ $attributes->except(array_merge(['class', 'wire:key'], $triggerAttributes)) }}
    >
    @if ($needsEmptyOption)
        <option value="" data-placeholder selected></option>
    @endif
    @if (is_array($options))
        @foreach ($entries as $entry)
            @if (isset($entry['group']))
                <optgroup label="{{ $entry['group'] }}">
                @foreach ($entry['options'] as $o)
                    <option value="{{ $o['value'] }}" @if ($o['disabled']) disabled @endif @if ($isSelected($o)) selected @endif>{{ $o['label'] }}</option>
                @endforeach
                </optgroup>
            @else
                <option
                    value="{{ $entry['value'] }}"
                    @if ($entry['disabled']) disabled @endif
                    @if ($isSelected($entry)) selected @endif
                >{{ $entry['label'] }}</option>
            @endif
        @endforeach
    @else
        {{ $slot }}
    @endif
    </select>

    <button
        type="button"
        x-ref="trigger"
        id="{{ $selectId }}"
        role="combobox"
        aria-haspopup="listbox"
        aria-expanded="false"
        aria-controls="{{ $selectId }}-listbox"
        @if ($labelledBy) aria-labelledby="{{ $labelledBy }}" @endif
        @if (filled($ariaLabel)) aria-label="{{ $ariaLabel }}" @elseif (! $labelledBy) x-bind:aria-label="selectFallbackName" @endif
        @if (filled($ariaInvalid)) aria-invalid="{{ $ariaInvalid }}" @endif
        @if (filled($ariaRequired)) aria-required="{{ $ariaRequired }}" @endif
        @if (! empty($describedByIds)) aria-describedby="{{ implode(' ', $describedByIds) }}" @endif
        @if ($disabled) disabled @endif
        x-bind:aria-expanded="selectExpanded"
        x-bind:aria-activedescendant="selectTriggerActive"
        x-on:click="selectToggle"
        x-on:keydown="selectTriggerKey"
        @class([
            "peer relative flex w-full cursor-pointer items-center text-nowrap rounded-lg border border-input-line bg-layer text-start text-sm text-layer-foreground hover:border-input-line-hover focus:outline-hidden focus:border-control focus:ring-1 focus:ring-control aria-expanded:border-control aria-expanded:ring-1 aria-expanded:ring-control disabled:pointer-events-none disabled:opacity-50 {$togglePadding}",
            'border-destructive! focus:border-destructive! focus:ring-destructive! aria-expanded:ring-destructive!' => $hasError,
        ])
    >
        {{-- Written by struxSelect when the value changes; a morph leaves it alone --}}
        <span x-ref="display" wire:ignore data-title-class="{{ $titleClass }}" class="flex min-w-0 items-center gap-x-2">
            @if ($chosen !== null)
                @if ($chosenGraphic = $graphic($flat[$chosen]))
                    <span data-graphic class="inline-flex shrink-0 [&>svg]:size-5">{{ $chosenGraphic }}</span>
                @endif
                <span class="{{ $titleClass }}">{{ $flat[$chosen]['label'] }}</span>
            @else
                <span class="{{ $titleClass }}" data-placeholder>{{ $placeholder }}</span>
            @endif
        </span>
    </button>
    <span class="pointer-events-none absolute end-3 top-1/2 -translate-y-1/2 peer-disabled:opacity-50" aria-hidden="true"><x-icon name="phosphor-caret-down" class="size-3.5 shrink-0 text-field-subtle" /></span>

    @if ($hasLabel)
        <label
            id="{{ $selectId }}-label"
            for="{{ $selectId }}"
            class="absolute top-0 start-0 ps-4 pe-9 h-full z-10 pointer-events-none flex items-center origin-top-left truncate uppercase tracking-wider text-xs text-field-subtle font-medium scale-90 translate-x-0.5 -translate-y-2.5 peer-disabled:opacity-50"
        >{{ $label }}</label>
    @endif

    {{-- The list, in the top layer while open. Its own attributes (the position
         struxSelect writes) are the script's, so a morph leaves them alone. --}}
    <div
        x-ref="popup"
        id="{{ $selectId }}-popup"
        popover="manual"
        wire:ignore.self
        x-on:mousedown="selectKeepFocus"
        @class([
            "fixed inset-auto m-0 overflow-y-auto rounded-lg border bg-select text-default shadow-xl transition-opacity duration-120 starting:open:opacity-0 {$dropdownMaxHeight}",
            'px-1 pb-1' => $search,
            'p-1' => ! $search,
            'min-w-72' => $hideToggleTitle,
        ])
    >
        @if ($search)
            <div class="sticky top-0 z-10 -mx-1 bg-select p-2">
                <input
                    x-ref="search"
                    id="{{ $selectId }}-search"
                    type="text"
                    role="combobox"
                    aria-autocomplete="list"
                    aria-expanded="true"
                    aria-controls="{{ $selectId }}-listbox"
                    aria-label="{{ $hasLabel ? 'Search ' . $label : 'Search' }}"
                    placeholder="{{ $searchPlaceholder }}"
                    autocomplete="off"
                    spellcheck="false"
                    x-bind:aria-activedescendant="selectActive"
                    x-on:input="selectFilter"
                    x-on:keydown="selectSearchKey"
                    class="block w-full rounded-lg border border-input-line bg-layer px-3 py-2 text-sm text-foreground placeholder:text-placeholder hover:border-input-line-hover focus:border-control focus:outline-hidden focus:ring-1 focus:ring-control"
                />
            </div>
        @endif
        <div
            x-ref="listbox"
            id="{{ $selectId }}-listbox"
            role="listbox"
            @if ($labelledBy) aria-labelledby="{{ $labelledBy }}" @else x-bind:aria-label="selectListName" @endif
            class="space-y-0.5"
        >
            @foreach ($rows as $row)
                @if (isset($row['group']))
                    <div role="group" aria-labelledby="{{ $selectId }}-group-{{ $row['group'] }}" @if ($search) x-bind:hidden="selectGroupHiddenFor($el)" @endif>
                        <div role="presentation" id="{{ $selectId }}-group-{{ $row['group'] }}" class="eyebrow px-4 pt-2 pb-1 text-xs">{{ $row['label'] }}</div>
                @elseif (isset($row['end']))
                    </div>
                @else
                    @php($o = $row['option'])
                    <div
                        role="option"
                        id="{{ $selectId }}-option-{{ $row['index'] }}"
                        data-value="{{ $o['value'] }}"
                        data-label="{{ $o['label'] }}"
                        @if (filled($o['description'])) data-description="{{ $o['description'] }}" @endif
                        aria-selected="{{ $chosen === $row['index'] ? 'true' : 'false' }}"
                        @if ($o['disabled']) aria-disabled="true" @endif
                        x-bind:aria-selected="selectSelectedFor($el)"
                        x-bind:data-active="selectActiveFor($el)"
                        @if ($search) x-bind:hidden="selectHiddenFor($el)" @endif
                        x-on:click="selectChoose"
                        x-on:mousemove="selectHover"
                        class="group/option flex w-full cursor-pointer items-center justify-between gap-x-2 rounded-lg px-4 py-2 text-sm text-select-item-foreground hover:bg-select-item-hover aria-selected:bg-select-item-active data-active:bg-select-item-focus aria-disabled:pointer-events-none aria-disabled:cursor-not-allowed aria-disabled:opacity-50"
                    >
                        <span class="flex min-w-0 items-center gap-x-2">
                            @if ($optionGraphic = $graphic($o))
                                <span data-graphic class="inline-flex shrink-0 [&>svg]:size-5">{{ $optionGraphic }}</span>
                            @endif
                            @if (filled($o['description']))
                                <span class="flex min-w-0 flex-col">
                                    <span class="truncate font-medium">{{ $o['label'] }}</span>
                                    <span class="truncate text-xs text-subtle">{{ $o['description'] }}</span>
                                </span>
                            @else
                                <span class="truncate">{{ $o['label'] }}</span>
                            @endif
                        </span>
                        <span class="flex shrink-0 items-center gap-x-2">
                            @if (filled($o['badge']))
                                <span class="inline-flex items-center rounded-full border bg-muted px-2 py-0.5 text-xs font-medium text-foreground">{{ $o['badge'] }}</span>
                            @endif
                            <x-icon name="phosphor-check" class="hidden size-3.5 shrink-0 text-foreground group-aria-selected/option:block" aria-hidden="true" />
                        </span>
                    </div>
                @endif
            @endforeach
        </div>
        @if ($search)
            <p role="status" x-text="selectStatus" class="px-4 py-2 text-sm text-subtle empty:p-0"></p>
        @endif
    </div>
    </div>

    @if (filled($effectiveHelper))
        <p
            id="{{ $selectId }}-helper"
            @class([
                'mt-2 text-xs',
                'text-destructive' => $hasError,
                'text-field-subtle' => ! $hasError,
            ])
        >{{ $effectiveHelper }}</p>
    @endif
</div>
@endif
