{{--
    <x-strux::project-card.meta> — The label/value rows of a
    <x-strux::project-card>, as a description list.

    Slots
        default    <x-strux::project-card.meta-row> children                 required

    Notes
        It renders a <dl>, and each meta-row a <dt>/<dd> pair, so screen
        readers hear each label with its value. Other attributes merge onto
        the list.

    Examples
        <x-strux::project-card.meta>
            <x-strux::project-card.meta-row label="Due Date" value="2026-07-12" />
            <x-strux::project-card.meta-row label="Category">
                <x-strux::project-card.category color="purple">Infrastructure</x-strux::project-card.category>
            </x-strux::project-card.meta-row>
        </x-strux::project-card.meta>
--}}
<dl data-slot="project-card-meta" {{ $attributes->class(['flex flex-col gap-2.5 px-4']) }}>
    {{ $slot }}
</dl>
