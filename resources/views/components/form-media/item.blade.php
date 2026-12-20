{{--
    <x-strux::form-media.item> — One image tile in a <x-strux::form-media>
    list, with a remove button in its top corner.

    Props
        src          string — the image's URL                               required
        alt          string — the image's alt text                          ''
        id           string — the tile's id                                 null
        removable    bool — show the remove button                          true
        removeLabel  string — the remove button's accessible name           'Remove image'

    Slots
        default      more on the tile (a "Cover" badge, a drag handle),     optional
                     positioned by you: the tile is `relative`

    Notes
        The remove button hides the tile in the browser, fading it out over
        200ms (`struxDismiss`, <x-strux::dismiss.script>, CSP-safe), and
        moves focus to the next control (the next tile's remove button), or
        the previous one at the end. When removing has to reach the server,
        set :removable="false" and put your own button (wire:click) in the
        default slot.

        Give every image an alt that says what it shows; the remove button's
        name can then name it too, e.g. remove-label="Remove Side View".

    Examples
        <x-strux::form-media label="Product Images">
            <x-strux::form-media.item src="/img/product-side.jpg" alt="Side view" remove-label="Remove Side View" />

            // Removed on the server, marked as the cover image
            <x-strux::form-media.item src="/img/product-front.jpg" alt="Front view" :removable="false">
                <div class="absolute bottom-2 start-2"><x-strux::badge>Cover</x-strux::badge></div>
            </x-strux::form-media.item>
        </x-strux::form-media>
--}}
@props([
    'src',
    'alt' => '',
    'id' => null,
    'removable' => true,
    'removeLabel' => 'Remove image',
])

<li
    @if (filled($id)) id="{{ $id }}" @endif
    @if ($removable) x-data="struxDismiss" data-strux-dismiss x-bind:hidden="dismissHidden" @endif
    {{ $attributes->class(['relative transition-[opacity,display] transition-discrete duration-200 [&[hidden]]:opacity-0']) }}
>
    <img src="{{ $src }}" alt="{{ $alt }}" class="block h-44 w-full rounded-lg border border-base bg-muted object-cover">

    @if ($removable)
        <x-strux::button
            variant="secondary"
            size="sm"
            icon="phosphor-x"
            class="absolute end-2 top-2"
            :aria-label="$removeLabel"
            x-on:click="dismissHide"
        />
    @endif

    {{ $slot }}
</li>
@if ($removable)
    @once
        <x-strux::dismiss.script />
    @endonce
@endif
