{{--
    <x-strux::layouts.guest> — Signed-out pages: sign-in, magic link, a
    workspace picker. The app's logo above one centred card, and the footer.

    Props
        maxWidth     Tailwind max-width class for the column               'max-w-sm'
        title        string — the page title, before the app's name         null
        description  string — the meta description; defaults to the app's  null

    Slots
        content      the card                                               required
        banner       a line above the card
        footer       links under the card
        head         extra <head> content, such as a bot challenge's
                     script (<x-turnstile.scripts>), after the Vite assets

    Notes
        The app's name, description, link-preview image and footer links
        come from config/starstrux.php (see BoldlyGrow\Starstrux\Identity).

    Example
        <x-strux::layouts.guest title="Sign In">
            <x-slot:content><x-strux::card>…</x-strux::card></x-slot:content>
        </x-strux::layouts.guest>
--}}
@props([
    'maxWidth' => 'max-w-sm',
    'title' => null,
    'description' => null,
])

@php
    $appName = \BoldlyGrow\Starstrux\Identity::name();
    $metaDescription = $description ?? \BoldlyGrow\Starstrux\Identity::description();
    $ogImage = \BoldlyGrow\Starstrux\Identity::image('og_image');
    // Canonical names the app's configured URL (APP_URL), not whichever
    // hostname served the request, so a deployment reachable under several
    // hosts consolidates them onto one. Trailing slashes are dropped.
    $canonicalUrl = rtrim(config('app.url'), '/') . rtrim(request()->getPathInfo(), '/');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => \BoldlyGrow\Starstrux\Identity::mode() === 'dark'])>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @if ($metaDescription)
        <meta name="description" content="{{ $metaDescription }}">
    @endif
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $appName }}">
    <meta property="og:title" content="{{ $title ?: $appName }}">
    @if ($metaDescription)
        <meta property="og:description" content="{{ $metaDescription }}">
        <meta name="twitter:description" content="{{ $metaDescription }}">
    @endif
    <meta property="og:url" content="{{ $canonicalUrl }}" />
    @if ($ogImage)
        <meta property="og:image" content="{{ $ogImage }}" />
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:image" content="{{ $ogImage }}">
    @endif
    <meta name="twitter:title" content="{{ $title ?: $appName }}">

    <title>{{ $title ? "$title - " : '' }}{{ $appName }}</title>

    <link href="{{ $canonicalUrl }}" rel="canonical" />
    @foreach (\BoldlyGrow\Starstrux\Identity::favicons() as $favicon)
        <link {{ new \Illuminate\View\ComponentAttributeBag($favicon) }}>
    @endforeach

    @googlefonts(['nonce' => Illuminate\Support\Facades\Vite::cspNonce()])
    @googlefonts(['font' => 'mono', 'nonce' => Illuminate\Support\Facades\Vite::cspNonce()])
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-strux::theme.style />
    @livewireStyles
    {{ $head ?? '' }}
</head>

<body class="bg-background-2 page-bg-gradient text-default flex min-h-screen flex-col">

    <main class="flex flex-1 items-center justify-center p-4">
        <div class="{{ $maxWidth }} w-full">
            {{-- Logo --}}
            <div class="mb-16 flex justify-center">
                <a href="{{ url('/') }}">
                    <x-strux::logo height="h-10" />
                </a>
            </div>

            {{-- Banner --}}
            @isset($banner)
                <div class="text-fg-3 my-6 text-center text-sm">
                    {{ $banner }}
                </div>
            @endisset

            {{-- Card --}}
            {{ $content }}

            {{-- Footer links --}}
            @isset($footer)
                <div class="text-secondary mt-6 text-center text-sm">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </main>

    <x-strux::layouts.footer />

    {{-- Loads Livewire's runtime, which bundles and starts Alpine. Required here
         because guest pages render no Livewire component, so Livewire's automatic
         script injection never fires — and app.js no longer starts Alpine itself. --}}
    @livewireScripts

</body>

</html>
