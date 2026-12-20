{{--
    <x-strux::field.separator> — Hairline between fields in a field.group, with
    an optional centered label ("or", "Advanced").

    Notes
        Built from two flex rules rather than shadcn's line-plus-masking-
        background, because strux cards are translucent in dark mode and a
        masking background would show as a box.

    Examples
        <x-strux::field.separator />
        <x-strux::field.separator>Or continue with</x-strux::field.separator>
--}}

@php
    $hasLabel = trim((string) $slot) !== '';
@endphp

<div
    data-slot="field-separator"
    data-content="{{ $hasLabel ? 'true' : 'false' }}"
    @unless ($hasLabel) role="separator" @endunless
    {{ $attributes->class(['-my-2 flex h-5 items-center gap-2 text-sm text-muted-foreground']) }}
>
    <span class="h-px flex-1 bg-border" aria-hidden="true"></span>
    @if ($hasLabel)
        <span data-slot="field-separator-content">{{ $slot }}</span>
        <span class="h-px flex-1 bg-border" aria-hidden="true"></span>
    @endif
</div>
