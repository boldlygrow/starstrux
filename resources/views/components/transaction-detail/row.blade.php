{{--
    <x-strux::transaction-detail.row> — One label and its value in a
    <x-strux::transaction-detail.section>.

    Props
        label      string — what the value is                               required
        value      string|null — the value as text; when empty, the slot    null
                   is used
        emphasize  bool — the value in semibold, for the amounts that       false
                   matter (sent, received)

    Slots
        default  the value with markup (a link, a badge), when `value` is  optional
                 empty

    Notes
        A <div> holding one <dt> and one <dd>: the shape a <dl> allows, so
        the label stays tied to its value. Long values (an IBAN, an email)
        wrap rather than overflow.

    Examples
        <x-strux::transaction-detail.row label="Amount sent" value="100.00 USD" emphasize />
        <x-strux::transaction-detail.row label="SWIFT / BIC" value="NWLBGB2L" />

        <x-strux::transaction-detail.row label="Reference">
            <x-strux::text-link :href="route('transfers.show', $transfer)">TRF-80F3G87491</x-strux::text-link>
        </x-strux::transaction-detail.row>
--}}
@props([
    'label',
    'value' => null,
    'emphasize' => false,
])

<div data-slot="transaction-detail-row" {{ $attributes->class(['grid grid-cols-1 gap-0.5 text-sm sm:grid-cols-2 sm:gap-4']) }}>
    <dt class="font-normal text-subtle">{{ $label }}</dt>
    <dd @class(['min-w-0 [overflow-wrap:anywhere]', 'font-semibold' => $emphasize])>
        @if (filled($value))
            {{ $value }}
        @else
            {{ $slot }}
        @endif
    </dd>
</div>
