<form class="flex max-w-2xl flex-col gap-4">
    <x-strux::form-repeater id="options" :cols="6">
        <x-strux::form-repeater.row template>
            <x-strux::form-repeater.cell :span="5" full label="Option" for="option-__index__">
                <x-strux::input name="options[__index__]" id="option-__index__" />
            </x-strux::form-repeater.cell>
            <x-strux::form-repeater.remove label="Delete Option" />
        </x-strux::form-repeater.row>
        <x-strux::form-repeater.row>
            <x-strux::form-repeater.cell :span="5" full label="Option" for="option-0">
                <x-strux::input name="options[0]" id="option-0" value="Gift wrap" />
            </x-strux::form-repeater.cell>
            <x-strux::form-repeater.remove label="Delete Option" />
        </x-strux::form-repeater.row>
    </x-strux::form-repeater>
    <div><x-strux::form-repeater.add id="options" :limit="3">Add Option</x-strux::form-repeater.add></div>
</form>
