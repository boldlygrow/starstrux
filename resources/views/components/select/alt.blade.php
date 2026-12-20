{{--
    <x-strux::select.alt> — Older: the select from before the 2026-11 design. Use <x-strux::select>.

    A native <select> with a grey border, and help text or the first validation error for `name` under it, linked by
    aria-describedby.

    Props
        name        string — the select's name, its id when `id` isn't set, and its error's key   required
        id          string — the select's id; defaults to `name`                                  null
        value       string — not applied: mark the chosen <option> `selected` in the slot         null
        helperText  string — help under the select; an error replaces it                          null

    Slots
        default  the <option>s

    Notes
        Kept for old pages only. The design lint reports any use of it as an error ("Legacy .alt component"). New
        code uses <x-strux::select>.
--}}
@props([
    'name',
    'id' => null,
    'value' => null,
    'helperText' => null,
])

@php
    $id = $id ?? $name;
    $hasError = $errors->has($name);
    $base = 'py-2.5 px-4 pe-9 block w-full rounded-lg text-sm focus:ring-2 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none';
    $borderClass = $hasError
        ? 'border-red-300 focus:border-red-500'
        : 'border-gray-200 focus:border-blue-500';
    $selected = $value ?? old($name);
    $describedBy = ($hasError || filled($helperText)) ? "{$id}-helper" : null;
@endphp

<select
    name="{{ $name }}"
    id="{{ $id }}"
    @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
    {{ $attributes->class("$base $borderClass border") }}
>
    {{ $slot }}
</select>
@error($name)
    <p id="{{ $id }}-helper" class="mt-1 text-xs text-red-600">{{ $message }}</p>
@else
    @if (filled($helperText))
        <p id="{{ $id }}-helper" class="mt-1 text-xs text-gray-500">{{ $helperText }}</p>
    @endif
@enderror
