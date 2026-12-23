{{--
    <x-strux::transaction-detail> — One payment or transfer on a card: what
    happened to it, as a timeline of updates on one side, and its details,
    as label/value sections, on the other. The two sit side by side from
    the md breakpoint, divided by a hairline, and stack below it.

    Props
        (none: layout only. Attributes, such as class, id and wire:*, merge
        onto the card.)

    Slots
        default  a <x-strux::transaction-detail.timeline> then a           required
                 <x-strux::transaction-detail.details>

    Subcomponents
        <x-strux::transaction-detail.timeline>  The updates side: a heading
                                                over an ordered list of
                                                updates.
        <x-strux::transaction-detail.update>    One update: time, title, text.
        <x-strux::transaction-detail.details>   The details side: sections
                                                divided by dashed rules, and
                                                an optional corner action.
        <x-strux::transaction-detail.section>   One headed <dl> of rows.
        <x-strux::transaction-detail.row>       One label and its value.

    Notes
        Put the timeline first: it takes the start side from md up and the
        top on a phone. Each side pads itself, so the hairline between them
        runs the card's full height (or width, when stacked).

    Examples
        <x-strux::transaction-detail>
            <x-strux::transaction-detail.timeline heading="Updates">
                <x-strux::transaction-detail.update time="2026-10-13 18:49 UTC">
                    Transfer created
                </x-strux::transaction-detail.update>
                <x-strux::transaction-detail.update time="2026-10-13 18:50 UTC">
                    Funds received from your USD balance
                </x-strux::transaction-detail.update>
                <x-strux::transaction-detail.update time="2026-10-13 18:52 UTC" state="success" title="Payment Sent">
                    <span class="font-semibold">100.00 USD</span> paid to Northwind Labs
                </x-strux::transaction-detail.update>
            </x-strux::transaction-detail.timeline>

            <x-strux::transaction-detail.details>
                <x-strux::transaction-detail.section heading="Transfer">
                    <x-strux::transaction-detail.row label="Amount Sent" value="100.00 USD" emphasize />
                    <x-strux::transaction-detail.row label="Transfer Fee" value="1.20 USD" />
                    <x-strux::transaction-detail.row label="Recipient Gets" value="98.80 USD" emphasize />
                </x-strux::transaction-detail.section>

                <x-strux::transaction-detail.section heading="Recipient">
                    <x-strux::transaction-detail.row label="Account Holder" value="Northwind Labs Ltd" />
                    <x-strux::transaction-detail.row label="SWIFT / BIC" value="NWLBGB2L" />
                    <x-strux::transaction-detail.row label="IBAN" value="GB33 BUKB 2020 1555 5555 55" />
                    <x-strux::transaction-detail.row label="Email" value="billing@northwind.example" />
                    <x-strux::transaction-detail.row label="Bank" value="Harbour Bank" />
                </x-strux::transaction-detail.section>
            </x-strux::transaction-detail.details>
        </x-strux::transaction-detail>

        // With a corner action on the details side
        <x-strux::transaction-detail>
            <x-strux::transaction-detail.timeline>
                <x-strux::transaction-detail.update time="2026-10-14 09:02 UTC" state="success" title="Refund Issued">
                    25.00 USD returned to the card ending 7887
                </x-strux::transaction-detail.update>
            </x-strux::transaction-detail.timeline>
            <x-strux::transaction-detail.details>
                <x-slot:actions>
                    <x-strux::button variant="ghost" size="sm" icon="phosphor-download-simple" aria-label="Download Receipt" tooltip="Download receipt" />
                </x-slot:actions>
                <x-strux::transaction-detail.section heading="Refund">
                    <x-strux::transaction-detail.row label="Amount" value="25.00 USD" emphasize />
                </x-strux::transaction-detail.section>
            </x-strux::transaction-detail.details>
        </x-strux::transaction-detail>
--}}

<div data-slot="transaction-detail" {{ $attributes->class([
    'grid grid-cols-1 rounded-xl border border-base bg-base text-default shadow-2xs',
    'md:grid-cols-2 divide-y divide-base md:divide-y-0 md:divide-x',
]) }}>
    {{ $slot }}
</div>
