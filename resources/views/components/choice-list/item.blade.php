{{--
    <x-strux::choice-list.item> — One choice in a <x-strux::choice-list.group>.
    In a plain list it's one <x-strux::checkbox> or <x-strux::switch> with its
    label and description. In a matrix it's a row: the label and description,
    then one control per column of the list.

    Props
        label          string — the choice                                     null
        description    string — a line under it                                null
        control        'checkbox' | 'switch'                                   'checkbox'
        name           string — the input's name (plain list)                  null
        value          scalar — submitted when on (plain list)                 '1'
        checked        bool (plain list)                                       false
        disabled       bool (plain list)                                       false
        controls       array — the matrix row's controls, in the order of      []
                       the list's `columns`. Each a name, or ['name' => …,
                       'checked' => bool, 'disabled' => bool, 'value' => …,
                       'attributes' => [...]], or null for an empty cell

    Notes
        Takes `columns` from the list (@aware).

        Plain list: $attributes (wire:model, x-model…) go to the input.
        Matrix: each control takes its own bindings under 'attributes',
        e.g. ['name' => 'deploy_email', 'attributes' => ['wire:model' =>
        'prefs.deploy_email']], for checkboxes and switches alike.

        Matrix controls have no visible label; the row and column are the
        label, and each control is named "{label} — {column}". Under the md
        breakpoint each control shows its column's name beside it.

        Every input carries `data-strux-choice`, and in a matrix
        `data-strux-choice-col="{index}"`, for the group's Toggle All.

    Examples
        // Matrix row
        <x-strux::choice-list.item
            label="Station Quota"
            description="A station passes 90% of its Cloud Run quota."
            :controls="[
                ['name' => 'quota_email', 'checked' => true],
                ['name' => 'quota_desktop'],
                null,
            ]"
        />

        // Switch
        <x-strux::choice-list.item
            control="switch"
            name="new_sign_in_alert"
            checked
            label="New Sign-in Alert"
            description="Email me when my account signs in from a new device."
        />

        // Checkbox bound to Livewire
        <x-strux::choice-list.item name="perm_export" label="Export Data" wire:model="permissions.export" />
--}}
@aware([
    'columns' => [],
])

@props([
    'columns' => null,
    'label' => null,
    'description' => null,
    'control' => 'checkbox',
    'name' => null,
    'value' => '1',
    'checked' => false,
    'disabled' => false,
    'controls' => [],
])

@php
    $cols = collect($columns)->map(fn ($col) => is_array($col) ? $col : ['label' => $col])->values()->all();
    $matrix = count($cols) > 0;
    $switch = $control === 'switch';

    $template = match (count($cols)) {
        1 => 'md:grid-cols-[minmax(0,1fr)_7rem]',
        2 => 'md:grid-cols-[minmax(0,1fr)_repeat(2,7rem)]',
        3 => 'md:grid-cols-[minmax(0,1fr)_repeat(3,7rem)]',
        4 => 'md:grid-cols-[minmax(0,1fr)_repeat(4,7rem)]',
        default => '',
    };

    $cells = collect($controls)->map(fn ($cell) => is_string($cell) ? ['name' => $cell] : $cell)->values()->all();
@endphp

@if ($matrix)
    <div {{ $attributes->class(['grid grid-cols-1 gap-2 py-3 md:items-center md:gap-x-4', $template]) }}>
        <div class="min-w-0">
            @if (filled($label))
                <p class="text-sm font-medium text-default">{{ $label }}</p>
            @endif
            @if (filled($description))
                <p class="text-sm font-normal text-subtle">{{ $description }}</p>
            @endif
        </div>

        @foreach ($cols as $index => $col)
            @php
                $cell = $cells[$index] ?? null;
                $columnLabel = $col['label'] ?? '';
            @endphp

            @if (is_array($cell))
                @php
                    $cellAttributes = (new \Illuminate\View\ComponentAttributeBag($cell['attributes'] ?? []))->merge([
                        'aria-label' => filled($label) ? "{$label} — {$columnLabel}" : $columnLabel,
                        'data-strux-choice' => true,
                        'data-strux-choice-col' => (string) $index,
                    ]);
                @endphp
                <div class="flex items-center justify-between gap-3 md:justify-center">
                    <span class="text-sm font-normal text-subtle md:hidden" aria-hidden="true">{{ $columnLabel }}</span>
                    @if ($switch)
                        <x-strux::switch
                            :name="$cell['name'] ?? null"
                            :value="$cell['value'] ?? '1'"
                            :checked="$cell['checked'] ?? false"
                            :disabled="$cell['disabled'] ?? false"
                            :attributes="$cellAttributes"
                        />
                    @else
                        <x-strux::checkbox
                            :name="$cell['name'] ?? null"
                            :value="$cell['value'] ?? '1'"
                            :checked="$cell['checked'] ?? false"
                            :disabled="$cell['disabled'] ?? false"
                            :attributes="$cellAttributes"
                        />
                    @endif
                </div>
            @else
                <div class="hidden md:block"></div>
            @endif
        @endforeach
    </div>
@elseif ($switch)
    <x-strux::switch
        :name="$name"
        :value="$value"
        :label="$label"
        :description="$description"
        :checked="$checked"
        :disabled="$disabled"
        :attributes="$attributes->merge(['data-strux-choice' => true])"
    />
@else
    <x-strux::checkbox
        :name="$name"
        :value="$value"
        :label="$label"
        :description="$description"
        :checked="$checked"
        :disabled="$disabled"
        :attributes="$attributes->merge(['data-strux-choice' => true])"
    />
@endif
