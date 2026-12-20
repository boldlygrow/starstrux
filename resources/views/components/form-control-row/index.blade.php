{{--
    <x-strux::form-control-row> — A small boxed row: a label at the start and
    one compact control (a switch, a checkbox, a short select) at the end. For
    a yes/no option that sits among a form's fields, such as whether a product
    is on sale.

    Props
        label        string — what the control sets                        required
        for          string — id of the control, so clicking the label     null
                     works it (a <x-strux::switch name="x"> has the id
                     "switch-x")
        description  string — one line on what the option does            null

    Slots
        default      the control                                           required

    Notes
        The control sits beside the <label>, not inside it: Starstrux
        controls carry a <label> of their own, and labels can't nest. Point
        `for` at the control's id instead. The description is part of the
        label, so it's read out with the control's name.

        Without `for` the label is plain text; give the control its own name
        (an aria-label) then.

    Examples
        <x-strux::form-control-row label="Available for Sale" for="switch-available">
            <x-strux::switch name="available" checked />
        </x-strux::form-control-row>

        <x-strux::form-control-row
            label="Charge Tax"
            description="Adds tax to this product at checkout."
            for="switch-taxable"
        >
            <x-strux::switch name="taxable" />
        </x-strux::form-control-row>
--}}
@props([
    'label',
    'for' => null,
    'description' => null,
])

@php
    $nameTag = filled($for) ? 'label' : 'p';
@endphp

<div {{ $attributes->class(['flex w-full items-center gap-3 rounded-lg border border-base bg-field px-3 py-2.5']) }}>
    <{{ $nameTag }} @if (filled($for)) for="{{ $for }}" @endif class="flex min-w-0 flex-1 flex-col gap-0.5 text-sm font-medium text-foreground">
        <span>{{ $label }}</span>
        @if (filled($description))
            <span class="text-xs font-normal text-subtle">{{ $description }}</span>
        @endif
    </{{ $nameTag }}>

    <div class="flex shrink-0 items-center">
        {{ $slot }}
    </div>
</div>
