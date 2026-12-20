{{--
    <x-strux::logomark> — The app's square mark, for the rail's header and
    other tight spots. Starstrux ships no artwork: the app supplies it, as a
    slot or in config/starstrux.php.

    Props
        size     Tailwind size class                                       'size-7'

    Slots
        default  the app's own markup (an <svg> component, an <img>). Wins
                 over config

    Notes
        Without a slot it shows config('starstrux.logomark.light'), and
        config('starstrux.logomark.dark') in dark mode (falling back to the
        light one), with the app's name as the alt text. With neither, it
        shows the name's initial on an accent tile (the filled primary's
        colours, 5.2:1 light, 4.8:1 dark), named for the app.
        Put it in a link that names where it goes: <a href="/" aria-label="Home">.

    Examples
        <x-strux::logomark size="size-8" />
        <x-strux::logomark><x-app-mark class="size-8" /></x-strux::logomark>
--}}
@props([
    'size' => 'size-7',
])

@php
    $name = \BoldlyGrow\Starstrux\Identity::name();
    $light = \BoldlyGrow\Starstrux\Identity::image('logomark.light');
    $dark = \BoldlyGrow\Starstrux\Identity::image('logomark.dark');
@endphp

@if ($slot->isNotEmpty())
    <span {{ $attributes->class([$size, 'inline-flex shrink-0 items-center justify-center']) }}>{{ $slot }}</span>
@elseif ($light && $dark !== $light)
    <img src="{{ $light }}" alt="{{ $name }}" {{ $attributes->class([$size, 'block shrink-0 object-contain dark:hidden']) }} />
    <img src="{{ $dark }}" alt="{{ $name }}" {{ $attributes->class([$size, 'hidden shrink-0 object-contain dark:block']) }} />
@elseif ($light)
    <img src="{{ $light }}" alt="{{ $name }}" {{ $attributes->class([$size, 'block shrink-0 object-contain']) }} />
@else
    <span role="img" aria-label="{{ $name }}" {{ $attributes->class([$size, 'inline-flex shrink-0 items-center justify-center rounded-lg bg-primary text-sm font-semibold text-primary-foreground']) }}>{{ mb_strtoupper(mb_substr($name, 0, 1)) }}</span>
@endif
