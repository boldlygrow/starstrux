{{--
    <x-strux::logo> — The app's wordmark, for sign-in pages, error pages and
    the narrow-window fallback. Starstrux ships no artwork: the app supplies
    it, as a slot or in config/starstrux.php.

    Props
        height   Tailwind height class for an image or the text fallback   'h-7'

    Slots
        default  the app's own markup (an <svg> component, an <img>),
                 sized by the caller. Wins over config

    Notes
        Without a slot it shows config('starstrux.logo.light'), and
        config('starstrux.logo.dark') in dark mode (falling back to the
        light one), with the app's name as the alt text. With neither, it
        shows the app's name as text, so a page is never without one.

    Examples
        <x-strux::logo />
        <x-strux::logo height="h-10" />
        <x-strux::logo><x-app-wordmark class="h-7" /></x-strux::logo>
--}}
@props([
    'height' => 'h-7',
])

@php
    $name = \BoldlyGrow\Starstrux\Identity::name();
    $light = \BoldlyGrow\Starstrux\Identity::image('logo.light');
    $dark = \BoldlyGrow\Starstrux\Identity::image('logo.dark');
@endphp

@if ($slot->isNotEmpty())
    <span {{ $attributes->class(['inline-flex shrink-0 items-center']) }}>{{ $slot }}</span>
@elseif ($light && $dark !== $light)
    <img src="{{ $light }}" alt="{{ $name }}" {{ $attributes->class([$height, 'block w-auto shrink-0 dark:hidden']) }} />
    <img src="{{ $dark }}" alt="{{ $name }}" {{ $attributes->class([$height, 'hidden w-auto shrink-0 dark:block']) }} />
@elseif ($light)
    <img src="{{ $light }}" alt="{{ $name }}" {{ $attributes->class([$height, 'block w-auto shrink-0']) }} />
@else
    <span {{ $attributes->class([$height, 'inline-flex shrink-0 items-center text-lg font-semibold text-default']) }}>{{ $name }}</span>
@endif
