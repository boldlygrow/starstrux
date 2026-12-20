{{--
    <x-strux::recipient-detail.detail-row> — One label and its value in a
    <x-strux::recipient-detail.detail-list>.

    Props
        label    string — the term (<dt>)                                     required
        value    string | null — the value (<dd>); the slot is used when      null
                 this is empty

    Slots
        default  a value with markup: a link, a badge, a copy button

    Notes
        A <div> holding a <dt> and a <dd>, which HTML allows inside a <dl>.
        From sm up it spans both of the list's columns as a subgrid. Long
        values (addresses, IBANs) wrap anywhere instead of overflowing.

    Examples
        <x-strux::recipient-detail.detail-list>
            <x-strux::recipient-detail.detail-row label="Account Type" value="Personal" />

            <x-strux::recipient-detail.detail-row label="Email">
                <x-strux::text-link href="mailto:isabella.cruz@example.com">isabella.cruz@example.com</x-strux::text-link>
            </x-strux::recipient-detail.detail-row>
        </x-strux::recipient-detail.detail-list>
--}}
@props([
    'label',
    'value' => null,
])

<div data-slot="recipient-detail-row" {{ $attributes->class(['grid gap-0.5 sm:col-span-2 sm:grid-cols-subgrid sm:py-1.5']) }}>
    <dt class="text-sm font-normal text-subtle">{{ $label }}</dt>
    <dd class="text-sm font-medium text-default [overflow-wrap:anywhere]">{{ filled($value) ? $value : $slot }}</dd>
</div>
