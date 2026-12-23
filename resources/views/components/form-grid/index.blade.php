{{--
    <x-strux::form-grid> — Puts fields side by side when the form has room:
    its columns follow the form's own width, not the window's, so a form in
    the shell beside the nav panel, in a drawer or in a side column never
    squeezes its fields.

    Layout only. Each child is one whole field (a <x-strux::field>, or a
    control with its own label), so its label, control and help text stay
    together in their cell.

    Props
        cols    1 | 2 | 3 | 4 — the most columns, when the form is wide      2
                enough: two from 32rem of form, three from 48rem, four
                from 64rem (a field never narrower than about 15rem)
        from    no longer used: columns follow the form's width (the         null
                breakpoints `sm`, `md`, `lg` from before are ignored)

    Notes
        The grid sits in an `@container` wrapper (data-slot="form-grid"), so
        its column counts are container queries. Attributes go on the grid.
        Gaps are 12px, and 20px once there are columns, the same as the
        stack of fields in a <x-strux::form-section>.

        A field that takes more than one column goes in a
        <x-strux::form-grid.span> (`cols` 2, 3 or full), which spans only
        when the grid has the columns for it.

    Examples
        <x-strux::form-grid :cols="2">
            <x-strux::field>
                <x-strux::field.label for="input-name">Workspace Name</x-strux::field.label>
                <x-strux::input name="name" placeholder="e.g. Nordhavn Shipping" />
            </x-strux::field>
            <x-strux::field>
                <x-strux::field.label for="input-slug">Slug</x-strux::field.label>
                <x-strux::input name="slug" placeholder="e.g. nordhavn-shipping" />
            </x-strux::field>
        </x-strux::form-grid>

        // Up to three columns, the street taking two of them
        <x-strux::form-grid :cols="3">
            <x-strux::form-grid.span :cols="2">
                <x-strux::field>
                    <x-strux::field.label for="input-street">Street Address</x-strux::field.label>
                    <x-strux::input name="street" />
                </x-strux::field>
            </x-strux::form-grid.span>
            <x-strux::field>
                <x-strux::field.label for="input-zip">Postal Code</x-strux::field.label>
                <x-strux::input name="zip" />
            </x-strux::field>
        </x-strux::form-grid>
--}}
@props([
    'cols' => 2,
    'from' => null,
])

@php
    // Whole class names, so Tailwind's scanner finds every one. Each count adds the narrower ones below it, so a
    // three-column grid is two columns at a middling width.
    $columns = [
        1 => '',
        2 => '@lg:grid-cols-2',
        3 => '@lg:grid-cols-2 @3xl:grid-cols-3',
        4 => '@lg:grid-cols-2 @3xl:grid-cols-3 @5xl:grid-cols-4',
    ];
    $columnClass = $columns[(int) $cols] ?? $columns[2];
@endphp

<div data-slot="form-grid" class="@container">
    <div {{ $attributes->class(['grid grid-cols-1 gap-3', '@lg:gap-5' => (int) $cols !== 1, $columnClass]) }}>
        {{ $slot }}
    </div>
</div>
