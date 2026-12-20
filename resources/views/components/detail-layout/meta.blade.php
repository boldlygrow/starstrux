{{--
    <x-strux::detail-layout.meta> — An icon and a value on one line, for
    contact details, a card number and similar facts in a side-column
    section. The icon says what the value is to sighted users; `label` says
    it to screen readers.

    Props
        icon   string|null — Phosphor icon before the value (decorative)   null
        label  string|null — visually hidden name for the value ("Email"),  null
                 read before it

    Slots
        default  the value                                                 required

    Notes
        Each meta is its own block. In a <x-strux::detail-layout.section>
        they stack 8px apart; elsewhere space them with the parent's gap.
        Long values (an email address) wrap rather than overflow.

    Examples
        <x-strux::detail-layout.meta icon="phosphor-envelope-simple" label="Email">
            dana.ruiz@northwind.example
        </x-strux::detail-layout.meta>

        <x-strux::detail-layout.meta icon="phosphor-phone" label="Phone">
            +44 20 7946 0958
        </x-strux::detail-layout.meta>

        <x-strux::detail-layout.meta icon="phosphor-credit-card" label="Card">
            Visa ending 7887
        </x-strux::detail-layout.meta>
--}}
@props([
    'icon' => null,
    'label' => null,
])

<div data-slot="detail-layout-meta" {{ $attributes->class(['flex items-start gap-2 text-sm text-default']) }}>
    @if (filled($icon))
        <span class="flex h-5 shrink-0 items-center" aria-hidden="true">
            <x-icon :name="$icon" class="size-4 text-icon-subtle" />
        </span>
    @endif

    <span class="min-w-0 [overflow-wrap:anywhere]">
        @if (filled($label))
            <span class="sr-only">{{ $label }} </span>
        @endif
        {{ $slot }}
    </span>
</div>
