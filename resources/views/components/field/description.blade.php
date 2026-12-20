{{--
    <x-strux::field.description> — Muted help text for a field or field set.

    Notes
        12px, regular (400), text-subtle: field help steps down from the
        14px label in size, weight and colour.
        Give it an `id` and reference that id from the control's
        aria-describedby so screen readers announce it with the field.
        Links inside are underlined automatically.

    Examples
        <x-strux::field.description id="domain-help">
            Users from other domains are treated as external.
        </x-strux::field.description>
--}}

<p
    data-slot="field-description"
    {{ $attributes->class([
        'text-xs leading-snug font-normal text-subtle group-data-[orientation=horizontal]/field:text-balance',
        'last:mt-0 nth-last-2:-mt-1 [[data-variant=legend]+&]:-mt-1.5',
        '[&>a]:underline [&>a]:underline-offset-4 [&>a:hover]:text-primary',
    ]) }}
>
    {{ $slot }}
</p>
