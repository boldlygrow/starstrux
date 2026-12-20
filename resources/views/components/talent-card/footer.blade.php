{{--
    <x-strux::talent-card.footer> — The actions row at the bottom of a talent
    card, under a hairline (an <x-strux::card.footer divider>). Each child
    takes an equal share of the width.

    Slots
        default  <x-strux::button>s, with `block` so each fills its share;
                 the main action primary, the other secondary

    Examples
        <x-strux::talent-card.footer>
            <x-strux::button text="Message" variant="secondary" prefix-icon="phosphor-chat-circle" block wire:click="message" />
            <x-strux::button text="View Profile" block as="a" href="/people/priya" />
        </x-strux::talent-card.footer>

        <x-strux::talent-card.footer>
            <x-strux::button text="View Profile" block as="a" href="/people/marcus" />
        </x-strux::talent-card.footer>
--}}
<x-strux::card.footer divider {{ $attributes->class(['mt-auto gap-2 [&>*]:flex-1']) }}>
    {{ $slot }}
</x-strux::card.footer>
