{{--
    <x-strux::field.group> — Vertical stack of fields (gap-6, a step tighter than shadcn's gap-7).

    Also the size container for <x-strux::field orientation="responsive">:
    those fields switch to side-by-side when THIS element is at least @md
    (28rem) wide, regardless of viewport width. Nested groups tighten to
    gap-3.

    Examples
        <x-strux::field.group>
            <x-strux::field>...</x-strux::field>
            <x-strux::field>...</x-strux::field>
        </x-strux::field.group>
--}}

<div
    data-slot="field-group"
    {{ $attributes->class(['group/field-group @container/field-group flex w-full flex-col gap-6 [&>[data-slot=field-group]]:gap-3']) }}
>
    {{ $slot }}
</div>
