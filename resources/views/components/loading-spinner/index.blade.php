{{--
    <x-strux::loading-spinner> — centered spinner with label, used during async/in-flight UI states.

    Props
        label   string — accessible + visible label shown beneath the spinner   ''
        size    'sm' | 'md' | 'lg'                                              'md'

    Notes
        For a click-spin spinner inside a button, use <x-strux::button autoSpin>.
        This component is for the case where the entire content region is replaced
        by a loading state (e.g. waiting on Turnstile, waiting on OAuth redirect).

        The label is dynamic-friendly: pass a static string, or bind via Alpine
        with `:label="someAlpineVar"` (Blade prop binding works because the
        rendered output uses {{ $label }} verbatim — to bind from Alpine, render
        the label inside a slot or pass an x-text span).

    Examples
        <x-strux::loading-spinner label="Verifying you're human…" />
        <x-strux::loading-spinner size="lg">
            <span x-text="loadingMessage"></span>
        </x-strux::loading-spinner>
--}}
@props([
    'label' => '',
    'size' => 'md',
])

@php
    $sizeClasses = match ($size) {
        'sm' => 'size-6',
        'md' => 'size-10',
        'lg' => 'size-14',
    };

    $thickness = match ($size) {
        'sm' => '2px',
        'md' => '3px',
        'lg' => '4px',
    };
@endphp

<div {{ $attributes->class(['flex flex-col items-center justify-center gap-4 py-8']) }}>
    <span
        class="loading-spinner-gradient {{ $sizeClasses }} animate-spin"
        style="--spinner-thickness: {{ $thickness }};"
        role="status"
        aria-label="loading"
    ></span>
    @if (filled($slot->toHtml()))
        <p class="text-sm text-secondary">{{ $slot }}</p>
    @elseif (filled($label))
        <p class="text-sm text-secondary">{{ $label }}</p>
    @endif
</div>
