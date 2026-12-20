{{--
    <x-strux::form-repeater.heading> — A column heading in the repeater's
    `head` slot, shown from md up. The heading row is aria-hidden: the label
    a screen reader hears is each cell's own.

    Props
        span    int, 1 to 12 — columns it takes                             1
        srOnly  bool — keep the column but hide the text (the delete       false
                button's column)

    Examples
        <x-strux::form-repeater.heading :span="3">Price</x-strux::form-repeater.heading>
        <x-strux::form-repeater.heading :span="1" srOnly>Actions</x-strux::form-repeater.heading>
--}}
@props([
    'span' => 1,
    'srOnly' => false,
])

@php
    // Whole class names, so Tailwind's scanner finds every one.
    $spanClass = [
        1 => 'col-span-1', 2 => 'col-span-2', 3 => 'col-span-3', 4 => 'col-span-4',
        5 => 'col-span-5', 6 => 'col-span-6', 7 => 'col-span-7', 8 => 'col-span-8',
        9 => 'col-span-9', 10 => 'col-span-10', 11 => 'col-span-11', 12 => 'col-span-12',
    ][(int) $span] ?? 'col-span-1';
@endphp

<div {{ $attributes->class([$spanClass, 'text-sm font-medium text-foreground']) }}>
    @if ($srOnly)
        <span class="sr-only">{{ $slot }}</span>
    @else
        {{ $slot }}
    @endif
</div>
