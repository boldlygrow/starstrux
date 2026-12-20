{{--
    <x-strux::transaction-detail.section> — One headed block of label/value
    rows in <x-strux::transaction-detail.details> ("Transfer", "Recipient").
    The details side draws the dashed rule between sections.

    Props
        heading  string — the section's heading                            required
        as       string — the heading's element                            'h2'

    Slots
        default  <x-strux::transaction-detail.row>s                        required

    Notes
        The rows form one <dl>, each row a <div> holding its <dt> and <dd>.
        From the sm breakpoint labels and values sit in two equal columns,
        so values line up down the section; below it each value goes under
        its label.

    Examples
        <x-strux::transaction-detail.section heading="Transfer">
            <x-strux::transaction-detail.row label="Amount sent" value="100.00 USD" emphasize />
            <x-strux::transaction-detail.row label="Transfer fee" value="1.20 USD" />
        </x-strux::transaction-detail.section>

        <x-strux::transaction-detail.section heading="Recipient" as="h3">
            <x-strux::transaction-detail.row label="Email" value="billing@northwind.example" />
        </x-strux::transaction-detail.section>
--}}
@props([
    'heading',
    'as' => 'h2',
])

<div data-slot="transaction-detail-section" {{ $attributes->class(['flex flex-col gap-3 py-5 sm:py-6']) }}>
    <{{ $as }} class="text-sm font-semibold">{{ $heading }}</{{ $as }}>

    <dl class="flex flex-col gap-3 sm:gap-2">
        {{ $slot }}
    </dl>
</div>
