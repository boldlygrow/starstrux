{{--
    <x-strux::form-repeater> — Rows of the same fields that people add to and
    remove from: a product's variants, the options of a list. Rows come
    from the server (a Livewire form adds and removes them itself), or the
    browser copies a template row each time the add button is pressed and
    takes a row away when its delete button is.

    From `md` up the rows share one column grid under a row of column
    headings. On a phone each row stacks its cells two across, with a label
    over every field, and a rule between rows.

    Props
        id      string — names the repeater for its add button; the     required
                list of rows is "{id}-wrapper"
        cols    int, 1 to 12 — columns in the grid from md up              12

    Slots
        head     the column headings, <x-strux::form-repeater.heading>      optional
        default  the rows, <x-strux::form-repeater.row>, and the template   required
                 row if the browser adds rows

    Subcomponents
        <x-strux::form-repeater.heading>  A column heading (`span`, `srOnly`).
        <x-strux::form-repeater.row>      One row; `template` makes it the
                                          <template> that gets copied.
        <x-strux::form-repeater.cell>     One field (`span`, `full`, `label`,
                                          `for`).
        <x-strux::form-repeater.remove>   The row's delete button.
        <x-strux::form-repeater.add>      The add button (`id`, `limit`), usually
                                          in the section's footer.

    Notes
        In the browser (`struxRepeater` and `struxRepeaterAdd`,
        <x-strux::form-repeater.script>, CSP-safe): the add button copies
        the template row to the end of the list and moves focus to its first
        field; in the copy, `__index__` in any id, for, name or aria-*
        attribute becomes a number no other row uses, so every copy's
        controls get their own ids and names (template controls without an
        id get none). A row's delete button removes it and moves focus to
        the next row's first field (the previous row's at the end, the add
        button when none are left). With a `limit` the add button turns
        disabled once the rows reach it. Rows the browser added are the
        page's, not the server's: in a Livewire form, add and remove rows
        with wire:click instead (a delete button with wire:click doesn't
        remove the row itself).

        Accessibility: the column headings are aria-hidden. Every cell keeps
        its own <label>, shown on a phone and visually hidden from md up,
        where the heading row stands in for it.

    Examples
        <x-strux::form-repeater id="variants">
            <x-slot:head>
                <x-strux::form-repeater.heading :span="2">Size</x-strux::form-repeater.heading>
                <x-strux::form-repeater.heading :span="2">Colour</x-strux::form-repeater.heading>
                <x-strux::form-repeater.heading :span="3">Price</x-strux::form-repeater.heading>
                <x-strux::form-repeater.heading :span="4">Quantity</x-strux::form-repeater.heading>
                <x-strux::form-repeater.heading :span="1" srOnly>Actions</x-strux::form-repeater.heading>
            </x-slot:head>

            // The template, copied by the add button: __index__ becomes the new row's number
            <x-strux::form-repeater.row template>
                <x-strux::form-repeater.cell :span="2" label="Size" for="variant-size-__index__"><x-strux::input name="sizes[]" id="variant-size-__index__" /></x-strux::form-repeater.cell>
                <x-strux::form-repeater.cell :span="2" label="Colour" for="variant-colour-__index__"><x-strux::input name="colours[]" id="variant-colour-__index__" /></x-strux::form-repeater.cell>
                <x-strux::form-repeater.cell :span="3" label="Price" for="variant-price-__index__"><x-strux::input name="prices[]" id="variant-price-__index__" /></x-strux::form-repeater.cell>
                <x-strux::form-repeater.cell :span="4" label="Quantity" for="variant-quantity-__index__"><x-strux::input name="quantities[]" id="variant-quantity-__index__" value="10" /></x-strux::form-repeater.cell>
                <x-strux::form-repeater.remove label="Delete Variant" />
            </x-strux::form-repeater.row>

            // A row from the server
            <x-strux::form-repeater.row>
                <x-strux::form-repeater.cell :span="2" label="Size" for="variant-size-1">
                    <x-strux::input name="sizes[]" id="variant-size-1" value="M" />
                </x-strux::form-repeater.cell>
                <x-strux::form-repeater.cell :span="2" label="Colour" for="variant-colour-1">
                    <x-strux::input name="colours[]" id="variant-colour-1" value="Slate" />
                </x-strux::form-repeater.cell>
                <x-strux::form-repeater.cell :span="3" label="Price" for="variant-price-1">
                    <x-strux::input name="prices[]" id="variant-price-1" value="49.00" />
                </x-strux::form-repeater.cell>
                <x-strux::form-repeater.cell :span="4" label="Quantity" for="variant-quantity-1">
                    <x-strux::input name="quantities[]" id="variant-quantity-1" value="12" />
                </x-strux::form-repeater.cell>
                <x-strux::form-repeater.remove label="Delete Variant" />
            </x-strux::form-repeater.row>
        </x-strux::form-repeater>

        // In a section, with the add button in the footer
        <x-strux::form-section title="Options">
            <x-strux::form-repeater id="options" :cols="6">
                <x-strux::form-repeater.row template>
                    <x-strux::form-repeater.cell :span="5" full label="Option"><x-strux::input name="options[]" id="" /></x-strux::form-repeater.cell>
                    <x-strux::form-repeater.remove label="Delete Option" />
                </x-strux::form-repeater.row>
                <x-strux::form-repeater.row>
                    <x-strux::form-repeater.cell :span="5" full label="Option" for="option-1"><x-strux::input name="options[]" id="option-1" value="Gift wrap" /></x-strux::form-repeater.cell>
                    <x-strux::form-repeater.remove label="Delete Option" />
                </x-strux::form-repeater.row>
            </x-strux::form-repeater>
            <x-slot:footer>
                <x-strux::form-repeater.add id="options" :limit="10" class="me-auto">Add Option</x-strux::form-repeater.add>
            </x-slot:footer>
        </x-strux::form-section>
--}}
@props([
    'id',
    'cols' => 12,
])

@php
    // Whole class names, so Tailwind's scanner finds every one.
    $grid = [
        1 => 'md:grid-cols-1', 2 => 'md:grid-cols-2', 3 => 'md:grid-cols-3', 4 => 'md:grid-cols-4',
        5 => 'md:grid-cols-5', 6 => 'md:grid-cols-6', 7 => 'md:grid-cols-7', 8 => 'md:grid-cols-8',
        9 => 'md:grid-cols-9', 10 => 'md:grid-cols-10', 11 => 'md:grid-cols-11', 12 => 'md:grid-cols-12',
    ][(int) $cols] ?? 'md:grid-cols-12';
@endphp

<div x-data="struxRepeater" data-repeater="{{ $id }}" x-on:strux-repeater-add.window="repeaterAdd" {{ $attributes->class(['flex flex-col gap-2']) }}>
    @isset($head)
        <div aria-hidden="true" class="hidden gap-x-5 md:grid {{ $grid }}">
            {{ $head }}
        </div>
    @endisset

    <div id="{{ $id }}-wrapper" data-repeater-rows class="flex flex-col gap-5">
        {{ $slot }}
    </div>
</div>
@once
    <x-strux::form-repeater.script />
@endonce
