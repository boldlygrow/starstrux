{{--
    <x-strux::field.legend> — Legend for a <x-strux::field.set>.

    Props
        variant    'legend' | 'label' — legend is text-base, label is text-sm    'legend'

    Examples
        <x-strux::field.legend>Notifications</x-strux::field.legend>
        <x-strux::field.legend variant="label">Choose a plan</x-strux::field.legend>
--}}
@props([
    'variant' => 'legend',
])

<legend
    data-slot="field-legend"
    data-variant="{{ $variant === 'label' ? 'label' : 'legend' }}"
    {{ $attributes->class([
        'mb-2 font-medium text-foreground',
        'text-base' => $variant !== 'label',
        'text-sm' => $variant === 'label',
    ]) }}
>
    {{ $slot }}
</legend>
