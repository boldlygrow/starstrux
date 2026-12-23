{{--
    <x-strux::file-input> — A styled <input type="file">.

    Renders an optional label, the file input itself, and optional helper text.
    The input id is derived from `name` so the label's `for` attribute lines up
    automatically. Pass any extra attributes (id, class, wire:model, x-on:*,
    aria-*, data-*) and they merge onto the <input> element — the wrapper
    <div> stays minimal so callers control sizing/spacing of the input itself.

    Props
        name           string — input name (also used as the id)             required
        label          string — text for the visible <label>                  null
        helperText     string — small hint shown below the input              null
        multiple       bool   — allow selecting multiple files                false
        accept         string — `accept` attribute (mime types/extensions)    null
        disabled       bool   — disable the input                             false

    Notes
        Semantic tokens only. The `file:` pseudo-classes style the native
        "Choose file" button — they map onto `bg-surface` so the button reads
        as a quiet inset against the layered input background.

        $attributes (including `class`) are merged onto the <input> element,
        not the wrapper. To resize the wrapper, wrap the component yourself
        or pass utility classes that target the input (the default is
        `max-w-sm w-full` on the outer container — override by wrapping).

        Pass `id="..."` via $attributes to override the default `name`-based
        id when you have id collisions on a page.

        For Livewire file uploads, attach `wire:model="upload"` (or similar)
        via $attributes — the wrapper doesn't impose a binding strategy.

    Examples
        <x-strux::file-input name="avatar" label="Profile Photo" accept="image/*" />

        <x-strux::file-input
            name="attachments"
            label="Attachments"
            helperText="PDF or PNG, up to 10 MB each."
            multiple
            accept=".pdf,.png"
        />

        <x-strux::file-input name="logo" label="Logo" wire:model="logo" />

        <x-strux::file-input name="locked" label="Existing File" disabled />
--}}
@props([
    'name',
    'label' => null,
    'helperText' => null,
    'multiple' => false,
    'accept' => null,
    'disabled' => false,
])

@php
    $inputId = $attributes->get('id') ?? $name;
@endphp

<div class="max-w-sm w-full">
    @if (filled($label))
        <label for="{{ $inputId }}" class="block text-sm font-medium text-foreground mb-2">
            {{ $label }}
        </label>
    @else
        <label for="{{ $inputId }}" class="sr-only">Choose file</label>
    @endif

    <input
        type="file"
        name="{{ $name }}"
        id="{{ $inputId }}"
        @if ($multiple) multiple @endif
        @if (filled($accept)) accept="{{ $accept }}" @endif
        @if ($disabled) disabled @endif
        {{ $attributes->class([
            'block w-full bg-layer border border-input-line hover:border-input-line-hover rounded-lg text-sm text-foreground',
            'placeholder:text-placeholder',
            'focus:z-10 focus:outline-hidden focus:border-control focus:ring-1 focus:ring-control',
            'disabled:opacity-50 disabled:pointer-events-none',
            'file:bg-surface file:border-0 file:me-4 file:py-3 file:px-4 file:text-foreground',
        ]) }}
    >

    @if (filled($helperText))
        <p class="mt-2 text-xs text-muted-foreground">{{ $helperText }}</p>
    @endif
</div>
