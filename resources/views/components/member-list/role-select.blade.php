{{--
    <x-strux::member-list.role-select> — A compact role picker for the end of
    a member row: the current role as quiet text with a caret, opening a
    short list of roles.

    The same widget as <x-strux::select> (the struxSelect Alpine component),
    without the field border (use <x-strux::select> in a form): a combobox
    button named by `label` that reads its value ("Change role, Admin"),
    opening a list aligned to its end, in the top layer, so a modal body
    or a scrolling table never clips it.

    Props
        name           string — the field name                                required
        options        array — [value => label], or a plain list of labels    ['Can view', 'Can edit', 'Admin']
                       (each label doubles as its value)
        value          string — the selected value                            null
        placeholder    string — shown when nothing is selected                'Select option...'
        viewport       string — no longer needed: the list sits in the top    null
                       layer and stays in the window. Accepted and ignored.
        label          string — the control's accessible name                 'Change role'

    Notes
        A hidden native <select> holds the value: every attribute but class
        goes on it (wire:model, id), and a pick dispatches `input` and
        `change` there, so `wire:model` works with any modifier. The
        keyboard map is <x-strux::select>'s: Enter, Space, Down or Up open
        the list, the arrows, Home and End move, Enter chooses, Escape
        closes, and focus stays on the button throughout.

        The ids come from the select's `id` attribute or, failing that,
        `name`, so they hold across Livewire renders.

        A Remove choice is just another option; handle it where the bound
        value changes.

    Examples
        <x-strux::member-list.role-select name="roles[dana]" value="Admin" />

        // Inside a modal body: keep the list within the scrolling body
        <x-strux::member-list.role-select
            name="roles[ravi]"
            value="Can view"
            :options="['Can view', 'Can edit', 'Admin', 'Remove']"
            viewport="#invite-members-body"
        />

        // Value and label pairs, bound to Livewire
        <x-strux::member-list.role-select
            name="role"
            wire:model.live="roles.{{ $member->id }}"
            :options="['viewer' => 'Can view', 'editor' => 'Can edit', 'admin' => 'Admin']"
            :value="$member->role"
        />
--}}
@props([
    'name',
    'options' => ['Can view', 'Can edit', 'Admin'],
    'value' => null,
    'placeholder' => 'Select option...',
    'viewport' => null,
    'label' => 'Change role',
])

@php
    $baseId = $attributes->get('id') ?: 'role-select-' . \Illuminate\Support\Str::slug(str_replace(['[', ']', '.'], ' ', $name));
    $labelId = $baseId . '-label';
    $toggleId = $baseId . '-toggle';

    $items = [];
    $chosen = null;
    foreach ($options as $optionValue => $optionLabel) {
        $submitted = (string) (is_int($optionValue) ? $optionLabel : $optionValue);
        if (! is_null($value) && $submitted === (string) $value) {
            $chosen = count($items);
        }
        $items[] = ['value' => $submitted, 'label' => (string) $optionLabel];
    }
@endphp

@once
    <x-strux::select.script />
@endonce
<div
    {{ $attributes->only('class')->class(['relative shrink-0']) }}
    x-data="struxSelect"
    data-placeholder="{{ $placeholder }}"
    data-width="auto"
    data-align="end"
    x-on:click.outside="selectDismiss"
    x-on:focusout="selectLeave"
    x-on:strux-select-sync.window="selectRead"
>
    <span id="{{ $labelId }}" class="sr-only">{{ $label }}</span>
    <select
        x-ref="native"
        name="{{ $name }}"
        aria-label="{{ $label }}"
        aria-hidden="true"
        tabindex="-1"
        class="pointer-events-none absolute inset-0 size-full opacity-0"
        x-on:change="selectRead"
        x-on:focus="selectFocusTrigger"
        {{ $attributes->except('class') }}
    >
        <option value="" data-placeholder>Choose</option>
        @foreach ($items as $i => $item)
            <option value="{{ $item['value'] }}" @selected($chosen === $i)>{{ $item['label'] }}</option>
        @endforeach
    </select>
    <button
        type="button"
        x-ref="trigger"
        id="{{ $toggleId }}"
        role="combobox"
        aria-haspopup="listbox"
        aria-expanded="false"
        aria-controls="{{ $baseId }}-listbox"
        aria-labelledby="{{ $labelId }}"
        x-bind:aria-expanded="selectExpanded"
        x-bind:aria-activedescendant="selectTriggerActive"
        x-on:click="selectToggle"
        x-on:keydown="selectTriggerKey"
        class="relative inline-flex h-7 cursor-pointer items-center whitespace-nowrap rounded-lg ps-2 pe-7 text-sm text-default hover:bg-muted-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control disabled:pointer-events-none disabled:opacity-50"
    >
        {{-- Written by struxSelect when the value changes; a morph leaves it alone --}}
        <span x-ref="display" wire:ignore data-title-class="truncate" class="flex min-w-0 items-center">
            @if ($chosen !== null)
                <span class="truncate">{{ $items[$chosen]['label'] }}</span>
            @else
                <span class="truncate" data-placeholder>{{ $placeholder }}</span>
            @endif
        </span>
        <span class="pointer-events-none absolute end-2 top-1/2 -translate-y-1/2" aria-hidden="true"><x-icon name="phosphor-caret-down" class="size-3.5 shrink-0 text-icon-subtle" /></span>
    </button>
    {{-- The list, in the top layer while open; its own attributes (the position) are the script's --}}
    <div
        x-ref="popup"
        id="{{ $baseId }}-popup"
        popover="manual"
        wire:ignore.self
        x-on:mousedown="selectKeepFocus"
        class="fixed inset-auto m-0 min-w-32 rounded-lg border border-dropdown-line bg-dropdown p-1 text-default shadow-md transition-opacity duration-120 starting:open:opacity-0"
    >
        <div x-ref="listbox" id="{{ $baseId }}-listbox" role="listbox" aria-labelledby="{{ $labelId }}" class="space-y-0.5">
            @foreach ($items as $i => $item)
                <div
                    role="option"
                    id="{{ $baseId }}-option-{{ $i }}"
                    data-value="{{ $item['value'] }}"
                    data-label="{{ $item['label'] }}"
                    aria-selected="{{ $chosen === $i ? 'true' : 'false' }}"
                    x-bind:aria-selected="selectSelectedFor($el)"
                    x-bind:data-active="selectActiveFor($el)"
                    x-on:click="selectChoose"
                    x-on:mousemove="selectHover"
                    class="group/option w-full cursor-pointer rounded-lg px-4 py-2 text-sm text-select-item-foreground hover:bg-select-item-hover aria-selected:bg-select-item-active data-active:bg-select-item-focus"
                >
                    <div class="flex items-center justify-between gap-x-3">
                        <span>{{ $item['label'] }}</span>
                        <x-icon name="phosphor-check" class="hidden size-4 shrink-0 text-primary group-aria-selected/option:block" aria-hidden="true" />
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
