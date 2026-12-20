{{--
    <x-strux::field.label> — <label> for a field.

    Wrapping a whole <x-strux::field> inside the label turns it into a choice
    card: bordered, padded, and highlighted while its checkbox is checked
    (pure CSS via :has(input:checked), no JavaScript). The control inside must be
    BARE (no label of its own), or the labels nest, which is invalid HTML:
    <x-strux::checkbox> is bare when given no label/description/slot.
    <x-strux::radio> has no bare mode yet, so radio choice cards need one
    added there first (or use <x-strux::card-radio> for Livewire-driven picks).

    Props
        for         string — id of the control                         null
        required    bool — appends a destructive asterisk              false

    Examples
        <x-strux::field.label for="input-name" required>Display name</x-strux::field.label>

        // Choice card
        <x-strux::field.label for="notify-slack">
            <x-strux::field orientation="horizontal">
                <x-strux::field.content>
                    <x-strux::field.title>Slack</x-strux::field.title>
                    <x-strux::field.description>Post access changes to #it-ops.</x-strux::field.description>
                </x-strux::field.content>
                <x-strux::checkbox name="notify[]" value="slack" id="notify-slack" />
            </x-strux::field>
        </x-strux::field.label>
--}}
@props([
    'for' => null,
    'required' => false,
])

<label
    data-slot="field-label"
    @if (filled($for)) for="{{ $for }}" @endif
    {{ $attributes->class([
        'group/field-label peer/field-label flex w-fit items-center gap-2 text-sm leading-snug font-medium text-foreground select-none',
        'group-data-[disabled=true]/field:opacity-50 group-data-[invalid=true]/field:text-destructive',
        'has-[>[data-slot=field]]:w-full has-[>[data-slot=field]]:flex-col has-[>[data-slot=field]]:rounded-lg has-[>[data-slot=field]]:border has-[>[data-slot=field]]:border-card-line [&>*]:data-[slot=field]:p-4',
        'has-[>[data-slot=field]]:has-[input:checked]:border-control has-[input:checked]:bg-control/5 dark:has-[input:checked]:bg-control/10',
    ]) }}
>
    {{ $slot }}
    @if ($required)
        <span class="text-destructive -ms-1" aria-hidden="true">*</span>
    @endif
</label>
