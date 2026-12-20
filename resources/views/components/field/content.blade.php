{{--
    <x-strux::field.content> — Column for label + description beside a control
    in a horizontal or responsive <x-strux::field>.

    Examples
        <x-strux::field orientation="horizontal">
            <x-strux::field.content>
                <x-strux::field.label for="switch-digest">Weekly digest</x-strux::field.label>
                <x-strux::field.description>Summary of access changes every Monday.</x-strux::field.description>
            </x-strux::field.content>
            <x-strux::switch name="digest" />
        </x-strux::field>
--}}

<div data-slot="field-content" {{ $attributes->class(['group/field-content flex flex-1 flex-col gap-1 leading-snug']) }}>
    {{ $slot }}
</div>
