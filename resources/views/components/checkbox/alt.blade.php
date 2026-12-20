{{--
    <x-strux::checkbox.alt> — Older: the checkbox from before the 2026-11 design. Use <x-strux::checkbox>.

    A checkbox with its label beside it, in one <label>. The old input for `name` wins over `checked`.

    Props
        name     string — the input's name, and its id when `id` isn't set           required
        value    string — the value sent when it's checked                           '1'
        id       string — the input's id; defaults to `name`                         null
        label    string — the text beside the box; the slot is used when it's null   null
        checked  bool — checked when there's no old input for `name`                 false

    Slots
        default  the label, when `label` isn't set

    Notes
        Kept for old pages only. The design lint reports any use of it as an error ("Legacy .alt component"). New
        code uses <x-strux::checkbox>.
--}}
@props([
    'name',
    'value' => '1',
    'id' => null,
    'label' => null,
    'checked' => false,
])

@php
    $id = $id ?? $name;
    $isChecked = old($name, $checked) ? true : false;
@endphp

<label for="{{ $id }}" {{ $attributes->class('flex items-start gap-x-3 cursor-pointer') }}>
    <input
        type="checkbox"
        name="{{ $name }}"
        id="{{ $id }}"
        value="{{ $value }}"
        @if($isChecked) checked @endif
        class="mt-0.5 shrink-0 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
    />
    @if ($label)
        <span class="text-sm text-gray-700">{{ $label }}</span>
    @elseif ($slot->isNotEmpty())
        <span class="text-sm text-gray-700">{{ $slot }}</span>
    @endif
</label>
