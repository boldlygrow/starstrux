{{--
    <x-strux::lists.item> — Single row of a checked list. Renders a leading
    phosphor-check icon followed by the slot.

    Props
        icon    string — overrides the leading icon name    'phosphor-check'
        iconColor  string - the tailwind text color for the icon
        labelColor  string - the tailwind text color for the label
        iconSize    string - size-5

    Examples
        <x-strux::lists.item>Create your own course</x-strux::lists.item>

        <x-strux::lists.item icon="phosphor-star">
            Custom leading icon
        </x-strux::lists.item>

        <x-strux::lists.item>
            Slot can hold <a href="#" class="text-primary hover:underline">links</a> or other markup.
        </x-strux::lists.item>
--}}
@props([
    'icon' => 'phosphor-check',
    'iconColor' => 'text-primary',
    'labelColor' => 'text-foreground',
    'iconSize' => 'size-5'
])

<li {{ $attributes->class(['flex gap-x-3']) }}>
    <x-icon :name="$icon" class="{{ $iconSize }} shrink-0 mt-0.5 {{ $iconColor }}" />
    <span class="{{ $labelColor }}">{{ $slot }}</span>
</li>
