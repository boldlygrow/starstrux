{{--
    <x-strux::form-media> — The images already attached to a record (product
    photos, a gallery), as a grid of tiles: two across on a phone, `cols`
    across from `md` up.

    Subcomponents
        <x-strux::form-media.item>      One image tile, with a remove button.
        <x-strux::form-media.dropzone>  The area to drop or choose new files.

    Props
        cols    2 | 3 | 4 | 5 | 6 — tiles per row from md up               4
        label   string — the list's accessible name                         'Images'

    Notes
        A named list (<ul role="list" aria-label>), so a screen reader
        announces what the images are and how many there are. Its children
        are <x-strux::form-media.item> tiles only.

        The dropzone goes after the list, not in it: put both in the same
        <x-strux::form-section>, which spaces them.

    Examples
        <x-strux::form-section title="Media">
            <x-strux::form-media label="Product Images">
                <x-strux::form-media.item src="/img/product-front.jpg" alt="Front view" />
                <x-strux::form-media.item src="/img/product-side.jpg" alt="Side view" />
            </x-strux::form-media>

            <x-strux::form-media.dropzone name="images" hint="PNG or JPG, up to 5 MB each." multiple accept="image/*" />
        </x-strux::form-section>

        // Three across
        <x-strux::form-media :cols="3" label="Gallery">
            <x-strux::form-media.item src="/img/office-1.jpg" alt="Reception" />
        </x-strux::form-media>
--}}
@props([
    'cols' => 4,
    'label' => 'Images',
])

@php
    // Whole class names, so Tailwind's scanner finds every one.
    $perRow = [
        2 => 'md:grid-cols-2',
        3 => 'md:grid-cols-3',
        4 => 'md:grid-cols-4',
        5 => 'md:grid-cols-5',
        6 => 'md:grid-cols-6',
    ][(int) $cols] ?? 'md:grid-cols-4';
@endphp

<ul role="list" aria-label="{{ $label }}" {{ $attributes->class(['grid grid-cols-2 gap-3', $perRow]) }}>
    {{ $slot }}
</ul>
