{{--
    <x-strux::transaction-detail.details> — The details side of a
    <x-strux::transaction-detail>: <x-strux::transaction-detail.section>s
    divided by dashed rules, with an optional action in the top corner.

    Props
        (none)

    Slots
        default  <x-strux::transaction-detail.section>s                    required
        actions  a control in the top end corner (a download button)       optional

    Notes
        The side padding is here and each section pads its own top and
        bottom, so the dashed rules run the full width between the side
        padding. The action floats over the first section's heading row;
        keep it to one small icon button.

    Examples
        <x-strux::transaction-detail.details>
            <x-strux::transaction-detail.section heading="Transfer">
                <x-strux::transaction-detail.row label="Amount sent" value="100.00 USD" emphasize />
            </x-strux::transaction-detail.section>
        </x-strux::transaction-detail.details>

        <x-strux::transaction-detail.details>
            <x-slot:actions>
                <x-strux::button variant="ghost" size="sm" icon="phosphor-download-simple" aria-label="Download Receipt" tooltip="Download receipt" />
            </x-slot:actions>
            <x-strux::transaction-detail.section heading="Recipient">
                <x-strux::transaction-detail.row label="Bank" value="Harbour Bank" />
            </x-strux::transaction-detail.section>
        </x-strux::transaction-detail.details>
--}}

<div data-slot="transaction-detail-details" {{ $attributes->class(['relative px-5 sm:px-6']) }}>
    @isset($actions)
        <div class="absolute end-3 top-3 sm:end-4">
            {{ $actions }}
        </div>
    @endisset

    <div class="divide-y divide-dashed divide-base">
        {{ $slot }}
    </div>
</div>
