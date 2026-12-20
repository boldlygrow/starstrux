{{--
    <x-strux::action-links.toggle> — A settings row in an action group: the
    icon tile, label and description on the start side, an
    <x-strux::switch> on the end. The whole text side is part of the
    switch's label, so clicking anywhere on it flips the switch.

    Props
        name         string — the checkbox's form name                      required
        label        string — the row's label                               required
        description  string — a line under the label                        null
        icon         string — Phosphor icon in the tile                     null
        value        string — submitted when checked                        '1'
        checked      bool — starts on                                       false
        disabled     bool                                                   false
        id           string — the checkbox's id, unique on the page         'switch-{name}'

    Notes
        Binding attributes (wire:*, x-model*) go to the switch's checkbox;
        everything else goes to the row.

        The checkbox is named by the label alone (aria-labelledby) and
        described by the description (aria-describedby), so a screen reader
        reads "Failed Deploys, switch, on", then the description. The row
        shows the 2px focus ring while the switch has keyboard focus.

    Examples
        <x-strux::action-links.toggle
            name="notify_failed_deploys"
            label="Failed Deploys"
            description="Email the organization's owners when a deploy fails."
            icon="phosphor-bell"
            checked
        />

        <x-strux::action-links.toggle
            name="auto_backups"
            label="Nightly Backups"
            description="Back up every tenant database at 02:00 UTC."
            icon="phosphor-shield-check"
        />

        // Bound to Livewire: the binding goes to the checkbox
        <x-strux::action-links.toggle
            name="maintenance_mode"
            label="Maintenance Mode"
            icon="phosphor-lock-key"
            wire:model.live="settings.maintenance_mode"
        />
--}}
@props([
    'name',
    'label',
    'description' => null,
    'icon' => null,
    'value' => '1',
    'checked' => false,
    'disabled' => false,
    'id' => null,
])

@php
    // The same id <x-strux::switch> would derive, passed to it explicitly so
    // this row's label and ARIA references point at its checkbox.
    $inputId = filled($id) ? $id : \Illuminate\Support\Str::slug('switch-' . $name);
    $titleId = $inputId . '-title';
    $descriptionId = filled($description) ? $inputId . '-hint' : null;

    $toInput = $attributes->whereStartsWith(['wire:', 'x-model'])->merge(array_filter([
        'aria-labelledby' => $titleId,
        'aria-describedby' => $descriptionId,
    ]));
@endphp

<div {{ $attributes->whereDoesntStartWith(['wire:', 'x-model'])->class([
    'flex items-center gap-3 rounded-lg px-3 py-2.5 transition-colors hover:bg-muted-hover',
    'has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-offset-2 has-[:focus-visible]:outline-control',
]) }}>
    <label
        for="{{ $inputId }}"
        @class([
            'flex min-w-0 grow items-center gap-3',
            'cursor-pointer' => ! $disabled,
            'cursor-not-allowed opacity-50' => $disabled,
        ])
    >
        @if (filled($icon))
            <span class="flex size-9.5 shrink-0 items-center justify-center rounded-lg bg-foreground/[0.06] text-foreground" aria-hidden="true">
                <x-icon :name="$icon" class="size-5" />
            </span>
        @endif

        <span class="flex min-w-0 flex-col gap-0.5">
            <span id="{{ $titleId }}" class="text-sm font-medium text-default">{{ $label }}</span>
            @if ($descriptionId)
                <span id="{{ $descriptionId }}" class="text-sm font-normal text-subtle">{{ $description }}</span>
            @endif
        </span>
    </label>

    <x-strux::switch
        :name="$name"
        :value="$value"
        :id="$inputId"
        :checked="$checked"
        :disabled="$disabled"
        :attributes="$toInput"
    />
</div>
