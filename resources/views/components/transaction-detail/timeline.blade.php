{{--
    <x-strux::transaction-detail.timeline> — The updates side of a
    <x-strux::transaction-detail>: a heading over an ordered list of
    <x-strux::transaction-detail.update>s, oldest first.

    Props
        heading  string|null — the heading; an empty string leaves it out   'Updates'
        as       string — the heading's element                             'h2'

    Slots
        default  <x-strux::transaction-detail.update>s                      required

    Notes
        An <ol>: each update is an <li> that draws the connector to the next
        one, and the last stops it.

    Examples
        <x-strux::transaction-detail.timeline heading="Updates">
            <x-strux::transaction-detail.update time="2026-10-13 18:49 UTC">
                Transfer created
            </x-strux::transaction-detail.update>
        </x-strux::transaction-detail.timeline>

        <x-strux::transaction-detail.timeline heading="Refund" as="h3">
            <x-strux::transaction-detail.update time="2026-10-14 09:02 UTC" state="success" title="Refund Issued">
                25.00 USD returned to the card ending 7887
            </x-strux::transaction-detail.update>
        </x-strux::transaction-detail.timeline>
--}}
@props([
    'heading' => 'Updates',
    'as' => 'h2',
])

<div data-slot="transaction-detail-timeline" {{ $attributes->class(['flex flex-col gap-4 p-5 sm:p-6']) }}>
    @if (filled($heading))
        <{{ $as }} class="text-sm font-semibold">{{ $heading }}</{{ $as }}>
    @endif

    <ol class="flex flex-col">
        {{ $slot }}
    </ol>
</div>
