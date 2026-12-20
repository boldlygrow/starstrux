{{--
    <x-strux::form-repeater.cell> — One field in a repeater row, with its label.

    Props
        span    int, 1 to 12 — columns it takes from md up                  1
        full    bool — take the whole row on a phone, not half of it        false
        label   string — the field's label: shown above the control on a    null
                phone, visually hidden from md up (the column heading
                shows there)
        for     string — id of the control. Leave it out in the template    null
                row, whose copies can't repeat an id

    Notes
        With `for`, the label points at the control. Without it the label
        wraps the control, so a copied row's fields are still named. A
        control that brings its own <label> (a checkbox or switch with
        `label`) can't sit in a label: give it an aria-label and leave the
        cell's `label` out.

    Examples
        <x-strux::form-repeater.cell :span="2" label="Size" for="variant-size-1">
            <x-strux::input name="sizes[]" id="variant-size-1" value="M" />
        </x-strux::form-repeater.cell>

        // In the template row: no ids, the label wraps the control
        <x-strux::form-repeater.cell :span="3" label="Price">
            <x-strux::input name="prices[]" id="" />
        </x-strux::form-repeater.cell>
--}}
@props([
    'span' => 1,
    'full' => false,
    'label' => null,
    'for' => null,
])

@php
    // Whole class names, so Tailwind's scanner finds every one.
    $spanClass = [
        1 => 'md:col-span-1', 2 => 'md:col-span-2', 3 => 'md:col-span-3', 4 => 'md:col-span-4',
        5 => 'md:col-span-5', 6 => 'md:col-span-6', 7 => 'md:col-span-7', 8 => 'md:col-span-8',
        9 => 'md:col-span-9', 10 => 'md:col-span-10', 11 => 'md:col-span-11', 12 => 'md:col-span-12',
    ][(int) $span] ?? 'md:col-span-1';

    $labelText = 'text-sm font-medium text-foreground md:sr-only';
@endphp

<div {{ $attributes->class([$full ? 'col-span-full' : 'col-span-1', $spanClass]) }}>
    @if (blank($label))
        {{ $slot }}
    @elseif (filled($for))
        <label for="{{ $for }}" class="mb-1.5 block {{ $labelText }}">{{ $label }}</label>
        {{ $slot }}
    @else
        <label class="flex flex-col gap-1.5">
            <span class="{{ $labelText }}">{{ $label }}</span>
            {{ $slot }}
        </label>
    @endif
</div>
