{{--
    <x-strux::form-image-picker> — Picks one image, such as a logo, an avatar
    or a product thumbnail: the current image, buttons to upload a new one or
    remove it, and a line on what makes a good image.

    Props
        name         string — the file input's name                         required
        label        string — the field's label, above the group            null
        src          string — the current image's URL                       null
        alt          string — the current image's alt text                  ''
        hint         string — what the image should be, under the buttons   null
        square       bool — a square preview instead of a round one         false
        uploadLabel  string — the upload button's text                      'Upload photo'
        removeLabel  string — the remove button's text                      'Delete'
        removable    bool — show the remove button                          true
        accept       string — the file input's `accept`                     'image/*'
        id           string — the file input's id                           '{name}-picker'

    Slots
        actions      replaces the upload and remove buttons                 optional

    Notes
        Attributes split: `class` goes on the outer wrapper; everything else
        (wire:model, x-on:change, data-*, aria-*) goes on the
        <input type="file">, which stays in the form, visually hidden, so a
        plain form post and wire:model both work.

        The upload button opens the file input through Alpine
        ($refs.file.click()). The input can take keyboard focus too, and the
        preview shows the focus ring while it has it. The hint is the input's
        description (aria-describedby).

        The remove button does nothing by itself: wire your own button
        (wire:click, x-on:click) through the `actions` slot when removing
        has to happen.

        With no `src` the preview is an empty tile with an image glyph.

    Examples
        <x-strux::form-image-picker
            name="thumbnail"
            label="Thumbnail"
            src="/img/product-thumb.jpg"
            alt="Current product thumbnail"
            hint="A square image, at least 100 × 100px, JPG or PNG."
        />

        // Square preview, your own buttons
        <x-strux::form-image-picker name="logo" label="Logo" src="/img/logo.png" alt="Current logo" square>
            <x-slot:actions>
                <x-strux::button size="sm" variant="secondary" text="Replace" prefixIcon="phosphor-upload-simple" x-on:click="$refs.file.click()" />
                <x-strux::button size="sm" variant="danger-outline" text="Remove" wire:click="removeLogo" />
            </x-slot:actions>
        </x-strux::form-image-picker>
--}}
@props([
    'name',
    'label' => null,
    'src' => null,
    'alt' => '',
    'hint' => null,
    'square' => false,
    'uploadLabel' => 'Upload photo',
    'removeLabel' => 'Delete',
    'removable' => true,
    'accept' => 'image/*',
    'id' => null,
])

@php
    $inputId = filled($id) ? $id : $name.'-picker';
    $hintId = $inputId.'-hint';

    // Keep a caller's aria-describedby and add the hint to it.
    $describedBy = trim(implode(' ', array_filter([
        $attributes->get('aria-describedby'),
        filled($hint) ? $hintId : null,
    ])));

    $preview = [
        'size-20 shrink-0 overflow-hidden',
        $square ? 'rounded-xl' : 'rounded-full',
        'peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-control',
    ];
@endphp

<div x-data {{ $attributes->only('class')->class(['flex flex-col gap-2']) }}>
    @if (filled($label))
        <x-strux::field.label :for="$inputId">{{ $label }}</x-strux::field.label>
    @endif

    <div class="relative flex flex-wrap items-center gap-3 sm:gap-5">
        <input
            type="file"
            id="{{ $inputId }}"
            name="{{ $name }}"
            x-ref="file"
            @if (filled($accept)) accept="{{ $accept }}" @endif
            @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->except(['class', 'aria-describedby'])->class(['peer sr-only']) }}
        >

        @if (filled($src))
            <img src="{{ $src }}" alt="{{ $alt }}" @class([...$preview, 'object-cover'])>
        @else
            <span aria-hidden="true" @class([...$preview, 'flex items-center justify-center border border-base bg-muted text-icon-subtle'])>
                <x-icon name="phosphor-image" class="size-7" />
            </span>
        @endif

        <div class="flex min-w-0 grow flex-col gap-2">
            <div class="flex flex-wrap items-center gap-2">
                @isset($actions)
                    {{ $actions }}
                @else
                    <x-strux::button
                        size="sm"
                        variant="secondary"
                        prefixIcon="phosphor-upload-simple"
                        :text="$uploadLabel"
                        x-on:click="$refs.file.click()"
                    />

                    @if ($removable)
                        <x-strux::button size="sm" variant="danger-outline" :text="$removeLabel" />
                    @endif
                @endisset
            </div>

            @if (filled($hint))
                <p id="{{ $hintId }}" class="text-xs font-normal text-subtle">{{ $hint }}</p>
            @endif
        </div>
    </div>
</div>
