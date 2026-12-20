{{--
    <x-strux::project-card.category> — A category chip for a project-card
    meta row: the chip recipe (a 28px hairline box) with a coloured dot
    before the name. The colour tells categories apart at a glance; the name
    carries the meaning.

    Props
        color    'gray' | 'red' | 'yellow' | 'green' | 'blue' | 'sky'        'gray'
                 | 'indigo' | 'purple' | 'pink' | 'orange' | 'teal',
                 or a hex colour ('#d946ef'); anything else is gray

    Slots
        default    the category's name                                      required

    Notes
        The dot takes a palette colour (bg-*-500): categories are labels,
        not statuses, so they have no tone. Gray uses the theme's secondary
        icon colour (text-icon-subtle), so it follows the mode.

        The dot is decorative (aria-hidden). Other attributes merge onto the
        chip.

    Examples
        <x-strux::project-card.category color="purple">Infrastructure</x-strux::project-card.category>
        <x-strux::project-card.category color="teal">Billing</x-strux::project-card.category>
        <x-strux::project-card.category color="#d946ef">Partner</x-strux::project-card.category>
--}}
@props([
    'color' => 'gray',
])

@php
    $hex = is_string($color) && preg_match('/^#(?:[0-9a-f]{3}|[0-9a-f]{4}|[0-9a-f]{6}|[0-9a-f]{8})$/i', $color) ? $color : null;

    $dot = match ($color) {
        'red' => 'bg-red-500',
        'orange' => 'bg-orange-500',
        'yellow' => 'bg-yellow-500',
        'green' => 'bg-green-500',
        'teal' => 'bg-teal-500',
        'sky' => 'bg-sky-500',
        'blue' => 'bg-blue-500',
        'indigo' => 'bg-indigo-500',
        'purple' => 'bg-purple-500',
        'pink' => 'bg-pink-500',
        default => 'bg-current text-icon-subtle',
    };
@endphp

<span {{ $attributes->class(['inline-flex h-7 items-center gap-1.5 rounded-md border border-base px-2 text-xs font-medium text-default']) }}>
    {{-- A hex colour has no utility class, so it goes in a style attribute. --}}
    <span
        @class(['size-2 shrink-0 rounded-full', $dot => ! $hex])
        @if ($hex) style="background-color: {{ $hex }}" @endif
        aria-hidden="true"
    ></span>
    {{ $slot }}
</span>
