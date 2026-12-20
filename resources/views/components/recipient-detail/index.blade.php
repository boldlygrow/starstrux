{{--
    <x-strux::recipient-detail> — The page for one payment recipient: who they
    are and what you can do (the header), then a stack of cards about them
    (account details, settings, transactions).

    Props
        none — class, id and wire:* go on the root

    Slots
        header     a <x-strux::recipient-detail.header>
        default    <x-strux::recipient-detail.section> cards                   required

    Subcomponents
        <x-strux::recipient-detail.header name="…">        Avatar, name and actions.
        <x-strux::recipient-detail.section title="…">      A titled card.
        <x-strux::recipient-detail.detail-list>            Label and value rows, two columns from sm.
        <x-strux::recipient-detail.detail-row label="…">   One label and value.

    Notes
        Settings and link lists are <x-strux::action-links> groups (with
        .toggle and .item rows) inside a `flush` section; the header's
        actions are plain <x-strux::button>s.

    Examples
        <x-strux::recipient-detail>
            <x-slot:header>
                <x-strux::recipient-detail.header name="Isabella Cruz" initials="IC">
                    <x-slot:actions>
                        <x-strux::button text="Send Money" prefixIcon="phosphor-arrow-up-right" as="a" href="/payments/new?recipient=42" />
                        <x-strux::button text="Request Money" variant="secondary-outline" prefixIcon="phosphor-arrow-down-left" as="a" href="/requests/new?recipient=42" />
                        <x-strux::button text="Delete" variant="danger-outline" prefixIcon="phosphor-trash" />
                    </x-slot:actions>
                </x-strux::recipient-detail.header>
            </x-slot:header>

            <x-strux::recipient-detail.section title="Account Details">
                <x-strux::recipient-detail.detail-list>
                    <x-strux::recipient-detail.detail-row label="Account Holder" value="Isabella Cruz" />
                    <x-strux::recipient-detail.detail-row label="Account Type" value="Personal" />
                    <x-strux::recipient-detail.detail-row label="SWIFT / BIC" value="NWBKGB2L" />
                    <x-strux::recipient-detail.detail-row label="IBAN" value="GB29 NWBK 6016 1331 9268 19" />
                    <x-strux::recipient-detail.detail-row label="Email" value="isabella.cruz@example.com" />
                    <x-strux::recipient-detail.detail-row label="Bank" value="Northwind Bank" />
                    <x-strux::recipient-detail.detail-row label="Address" value="14 Market Street, Leeds LS1 6DT, United Kingdom" />
                </x-strux::recipient-detail.detail-list>
            </x-strux::recipient-detail.section>

            <x-strux::recipient-detail.section title="Account Settings" flush>
                <x-strux::action-links :bleed="true">
                    <x-strux::action-links.toggle
                        name="personal_account"
                        label="Personal Account"
                        description="Keep payments to this recipient apart from business spending."
                        icon="phosphor-user-gear"
                        checked
                    />
                    <x-strux::action-links.toggle
                        name="trusted_account"
                        label="Trusted Recipient"
                        description="Skip the second approval for payments under 1,000 GBP."
                        icon="phosphor-shield-check"
                    />
                </x-strux::action-links>
            </x-strux::recipient-detail.section>

            <x-strux::recipient-detail.section title="Transactions" flush>
                <x-strux::action-links>
                    <x-strux::action-links.item
                        label="Recent Transactions"
                        description="Payments to and from Isabella in the last 90 days."
                        icon="phosphor-arrows-left-right"
                        href="/transactions?recipient=42"
                    />
                </x-strux::action-links>
            </x-strux::recipient-detail.section>
        </x-strux::recipient-detail>
--}}

<div data-slot="recipient-detail" {{ $attributes->class(['flex flex-col gap-6']) }}>
    @isset($header)
        {{ $header }}
    @endisset

    <div class="flex flex-col gap-4">
        {{ $slot }}
    </div>
</div>
