{{--
    <x-strux::modal.alt> — Older: the modal from before the 2026-11 design. Use <x-strux::modal>.

    An older modal: a white panel with an optional header (title and a close button), a scrolling body and a
    right-aligned footer. A button with data-hs-overlay="#{id}" opens it.

    Props
        id     string — the overlay's id, which the opening button and the close button target   required
        title  string — the header's <h3>                                                        null
        size   'sm' | 'md' | 'lg' | 'xl' — the panel's max width from `sm` up                    'md'

    Slots
        default  the body
        header   replaces the title, beside the close button
        footer   buttons, right-aligned under the body

    Notes
        Kept for old pages only. The design lint reports any use of it as an error ("Legacy .alt component"). New
        code uses <x-strux::modal>. It adds role="dialog" and aria-modal, which this one doesn't.
--}}
@props([
    'id',
    'title' => null,
    'size' => 'md',
])

@php
    $sizes = [
        'sm' => 'sm:max-w-md',
        'md' => 'sm:max-w-lg',
        'lg' => 'sm:max-w-2xl',
        'xl' => 'sm:max-w-4xl',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
@endphp

{{-- Legacy. A native <dialog> run by struxDialog, opened like <x-strux::modal> (data-strux-open="{id}"); prefer
     <x-strux::modal>. --}}
<dialog id="{{ $id }}" data-strux-dialog data-backdrop="self" x-data="struxDialog" x-on:close="closed" x-on:keydown="keydown" x-on:pointerdown="press" x-on:click="release" wire:ignore.self tabindex="-1" @if ($title) aria-label="{{ $title }}" @endif class="overlay-dialog overlay-modal m-0 size-full max-h-none max-w-none overflow-y-auto overflow-x-hidden bg-transparent p-0 outline-hidden">
    <div class="mt-7 {{ $sizeClass }} sm:w-full m-3 sm:mx-auto">
        <div class="flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl">
            @if ($title || isset($header))
                <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200">
                    @if (isset($header))
                        {{ $header }}
                    @else
                        <h3 class="font-semibold text-gray-800">{{ $title }}</h3>
                    @endif
                    <button type="button" aria-label="Close" class="size-8 inline-flex justify-center items-center rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200" data-strux-close>
                        <x-phosphor-x class="size-4" />
                    </button>
                </div>
            @endif
            <div class="p-4 overflow-y-auto">
                {{ $slot }}
            </div>
            @isset($footer)
                <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t border-gray-200">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
</dialog>

@once
    <x-strux::overlay.script />
@endonce
