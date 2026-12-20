{{--
    <x-strux::textarea.alt> — Older: the textarea from before the 2026-11 design. Use <x-strux::textarea>.

    A textarea with a grey border, and the first validation error for `name` under it in red.

    Props
        name   string — the textarea's name, its id when `id` isn't set, and its error's key   required
        rows   int — visible lines                                                             4
        value  string — the text; falls back to the old input, then the slot                   null
        id     string — the textarea's id; defaults to `name`                                  null

    Slots
        default  the initial text, when there's no `value` or old input

    Notes
        Kept for old pages only. The design lint reports any use of it as an error ("Legacy .alt component"). New
        code uses <x-strux::textarea>.
--}}
@props([
    'name',
    'rows' => 4,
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

<textarea
    name="{{ $name }}"
    id="{{ $id }}"
    rows="{{ $rows }}"
    {{ $attributes->class("$base $borderClass border") }}
>{{ $value ?? old($name) ?? $slot }}</textarea>
@error($name)
    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
@enderror
