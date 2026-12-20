{{--
    <x-strux::field.title> — Field label text that is not a <label> element
    (a heading over a radio list, or the title inside a choice card).

    Examples
        <x-strux::field.title>Sync frequency</x-strux::field.title>
--}}

<div data-slot="field-label" {{ $attributes->class(['flex w-fit items-center gap-2 text-sm leading-snug font-medium text-foreground group-data-[disabled=true]/field:opacity-50']) }}>
    {{ $slot }}
</div>
