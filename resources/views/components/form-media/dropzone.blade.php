{{--
    <x-strux::form-media.dropzone> — A dashed area for adding files: a prompt
    ("Drop your files here or browse") over a visually hidden
    <input type="file">.

    Props
        name         string — the file input's name                         required
        id           string — the file input's id                           'dropzone-{name}'
        title        string — the prompt before the browse link             'Drop your files here or'
        browseLabel  string — the link that opens the file picker           'browse'
        hint         string — which files, how big, under the prompt        null
        multiple     bool — accept more than one file                       false
        accept       string — the file input's `accept`                     null

    Slots
        icon         replaces the upload glyph above the prompt             optional

    Notes
        Attributes split: `class` goes on the dashed area; everything else
        (wire:model, x-on:change, data-*, aria-*) goes on the
        <input type="file">.

        The whole prompt is the input's <label>, so the input's name is the
        sentence ("Drop your files here or browse"), clicking anywhere on it
        opens the picker, and keyboard focus shows as a ring around it. The
        hint is the input's description (aria-describedby).

        The area is the look and the native input. Dragging files onto it is
        up to you (a Livewire upload, an upload library). For a plain visible
        file field use <x-strux::file-input>.

    Examples
        <x-strux::form-media.dropzone name="images" hint="PNG or JPG, up to 5 MB each." multiple accept="image/*" />

        // Livewire upload
        <x-strux::form-media.dropzone name="attachments" wire:model="attachments" multiple hint="CSV, XLSX or DOCX." />

        // Your own glyph
        <x-strux::form-media.dropzone name="statement" accept="application/pdf" hint="One PDF, up to 10 MB.">
            <x-slot:icon>
                <x-icon name="phosphor-file-pdf" class="mx-auto size-8 text-icon-subtle" aria-hidden="true" />
            </x-slot:icon>
        </x-strux::form-media.dropzone>
--}}
@props([
    'name',
    'id' => null,
    'title' => 'Drop your files here or',
    'browseLabel' => 'browse',
    'hint' => null,
    'multiple' => false,
    'accept' => null,
])

@php
    $inputId = filled($id) ? $id : 'dropzone-'.$name;
    $hintId = $inputId.'-hint';

    // Keep a caller's aria-describedby and add the hint to it.
    $describedBy = trim(implode(' ', array_filter([
        $attributes->get('aria-describedby'),
        filled($hint) ? $hintId : null,
    ])));
@endphp

<div {{ $attributes->only('class')->class(['flex flex-col items-center gap-4 rounded-xl border border-dashed border-strong px-6 py-10 text-center']) }}>
    @isset($icon)
        {{ $icon }}
    @else
        <span class="flex size-12 items-center justify-center rounded-full bg-muted text-icon-subtle" aria-hidden="true">
            <x-icon name="phosphor-cloud-arrow-up" class="size-6" />
        </span>
    @endisset

    <div class="flex flex-col items-center gap-1">
        <label for="{{ $inputId }}" class="relative cursor-pointer rounded-sm text-sm font-medium text-foreground focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-control">
            {{ $title }}
            <span class="text-primary underline decoration-1 underline-offset-3 hover:text-primary-hover hover:decoration-dashed">{{ $browseLabel }}</span>
            <input
                type="file"
                id="{{ $inputId }}"
                name="{{ $name }}"
                @if ($multiple) multiple @endif
                @if (filled($accept)) accept="{{ $accept }}" @endif
                @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
                {{ $attributes->except(['class', 'aria-describedby'])->class(['sr-only']) }}
            >
        </label>

        @if (filled($hint))
            <p id="{{ $hintId }}" class="text-xs font-normal text-subtle">{{ $hint }}</p>
        @endif
    </div>
</div>
