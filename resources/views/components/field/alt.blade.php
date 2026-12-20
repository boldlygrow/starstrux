{{--
    <x-strux::field.alt> — Older: the field from before the 2026-11 design. Use <x-strux::field>.

    A label, the control in the slot, and a hint under it, stacked with 4px gaps. The label is an
    <x-strux::label.alt>; the hint is hidden while `name` has a validation error.

    Props
        name      string — the control's name: the label's `for`, and the error that hides the hint   null
        label     string — the label's text                                                           null
        hint      string — help text under the control                                                null
        required  bool — a red asterisk after the label                                               false

    Slots
        default  the control, such as an <x-strux::input.alt>

    Notes
        Kept for old pages only. The design lint reports any use of it as an error ("Legacy .alt component"). New
        code uses <x-strux::field>. Its parts there are sub-components: field.label, field.description and
        field.error.
--}}
@props([
    'name' => null,
    'label' => null,
    'hint' => null,
    'required' => false,
])

<div {{ $attributes->class('space-y-1') }}>
    @if ($label)
        <x-strux::label.alt :for="$name" :required="$required">{{ $label }}</x-strux::label.alt>
    @endif
    {{ $slot }}
    @if ($hint && ! ($name && $errors->has($name)))
        <p class="text-xs text-gray-500">{{ $hint }}</p>
    @endif
</div>
