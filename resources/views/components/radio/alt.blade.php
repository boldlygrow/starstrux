{{--
    <x-strux::radio.alt> — Older: the radio from before the 2026-11 design. Use <x-strux::radio>.

    A radio button with its label beside it, in one <label>. The old input for `name` wins over `checked`.

    Props
        name     string — the group's name                                              required
        value    string — this option's value                                           required
        id       string — the input's id; defaults to `{name}_{value}`                  null
        label    string — the text beside the button; the slot is used when it's null   null
        checked  bool — checked when there's no old input for `name`                    false

    Slots
        default  the label, when `label` isn't set

    Notes
        Kept for old pages only. The design lint reports any use of it as an error ("Legacy .alt component"). New
        code uses <x-strux::radio>.
--}}
@props([
    'name',
    'value',
    'id' => null,
    'label' => null,
    'checked' => false,
])

@php
    $id = $id ?? $name . '_' . $value;
    $isChecked = (string) old($name, $checked ? $value : null) === (string) $value;
@endphp

<label for="{{ $id }}" {{ $attributes->class('flex items-center gap-x-3 cursor-pointer') }}>
    <input
        type="radio"
        name="{{ $name }}"
        id="{{ $id }}"
        value="{{ $value }}"
        @if($isChecked) checked @endif
        class="shrink-0 border-gray-200 text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
    />
    @if ($label)
        <span class="text-sm text-gray-700">{{ $label }}</span>
    @elseif ($slot->isNotEmpty())
        <span class="text-sm text-gray-700">{{ $slot }}</span>
    @endif
</label>
