{{--
    <x-strux::form-save-bar.divider> — A short upright rule between two
    actions in the save bar. Decorative, so hidden from screen readers.

    Examples
        <x-strux::button variant="ghost" size="sm" text="Discard" />
        <x-strux::form-save-bar.divider />
        <x-strux::button size="sm" text="Save Changes" />
--}}
<span aria-hidden="true" {{ $attributes->class(['h-5 w-px shrink-0 bg-border']) }}></span>
