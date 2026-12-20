{{--
    <x-strux::field.error> — Error text for a field.

    Only for controls that don't render their own error. <x-strux::input>,
    <x-strux::select> and <x-strux::textarea> already show the first $errors
    message for their `name`; adding this as well would print it twice.

    Props
        name    string — read the first message for this key from $errors    null
        id      string — for the control's aria-describedby                   null

    Slots
        default — explicit message; wins over `name`

    Renders nothing when there is no message.

    Examples
        <x-strux::field.error name="plan" id="plan-error" />
        <x-strux::field.error>Pick at least one directory.</x-strux::field.error>
--}}
@props([
    'name' => null,
    'id' => null,
])

@php
    $message = trim((string) $slot) !== ''
        ? $slot
        : (filled($name) && isset($errors) ? $errors->first($name) : null);
@endphp

@if (filled($message))
    <div
        role="alert"
        data-slot="field-error"
        @if (filled($id)) id="{{ $id }}" @endif
        {{ $attributes->class(['text-sm font-normal text-destructive']) }}
    >
        {{ $message }}
    </div>
@endif
