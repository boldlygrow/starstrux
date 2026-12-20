{{--
    <x-strux::input.alt> — Older: the input from before the 2026-11 design. Use <x-strux::input>.

    A text input with a grey border, and the first validation error for `name` under it in red.

    Props
        name   string — the input's name, its id when `id` isn't set, and its error's key   required
        type   string — the input's type                                                    'text'
        value  string — falls back to the old input for `name`                              null
        id     string — the input's id; defaults to `name`                                  null

    Notes
        Kept for old pages only. The design lint reports any use of it as an error ("Legacy .alt component"). New
        code uses <x-strux::input>. It wires `aria-invalid` and `aria-describedby`, which this one doesn't.
--}}
@props([
    'name',
    'type' => 'text',
    'value' => null,
    'id' => null,
])

@php
    $id = $id ?? $name;
    $hasError = $errors->has($name);
    $base = 'py-2.5 px-4 block w-full rounded-lg text-sm focus:ring-2 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none';
    $borderClass = $hasError
        ? 'border-red-300 focus:border-red-500'
        : 'border-gray-200 focus:border-blue-500';
@endphp

<input
    type="{{ $type }}"
    name="{{ $name }}"
    id="{{ $id }}"
    value="{{ $value ?? old($name) }}"
    {{ $attributes->class("$base $borderClass border") }}
/>
@error($name)
    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
@enderror
