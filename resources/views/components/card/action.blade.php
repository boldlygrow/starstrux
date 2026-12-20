{{--
    <x-strux::card.action> — The header's action: at the right of the
    title's line in <x-strux::card.header>, the description running the full
    width under both. It moves under the title only when it doesn't fit
    beside 12rem of title. With the header's `icon`, it's a third column
    spanning the title and description. Prefer icon buttons with a tooltip
    and a matching aria-label, alone or in a <x-strux::button-group> with a
    "…" dropdown, so the action fits on the title's line.

    Notes
        Must be a direct child of <x-strux::card.header> — the header detects it
        through data-slot="card-action".

    Examples
        <x-strux::card.header>
            <x-strux::card.title>API tokens</x-strux::card.title>
            <x-strux::card.description>Tokens used by the strux CLI.</x-strux::card.description>
            <x-strux::card.action>
                <x-strux::button size="sm" text="New token" />
            </x-strux::card.action>
        </x-strux::card.header>
--}}

<div data-slot="card-action" data-button-size="sm" {{ $attributes->class(['col-start-2 row-span-2 row-start-1 self-start justify-self-end']) }}>
    {{ $slot }}
</div>
