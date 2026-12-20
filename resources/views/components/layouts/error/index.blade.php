{{--
    <x-strux::layouts.error> — A whole page for an HTTP error: the status code, a title and a message, centred, with
    a Go Back button and, when the app sets a help link, a Need Help? button.

    It's a full HTML document, with its own <html>, <head> and <body>, so an error view renders it alone, with no
    other layout around it. The app's name, description, link-preview image and favicons come from
    config/starstrux.php (see BoldlyGrow\Starstrux\Identity), and dark mode follows the signed-in user's `ui_mode`,
    as in <x-strux::layouts.app>.

    Starstrux has a page on it for each status an app usually raises: <x-strux::layouts.error.400>, .401, .403,
    .404, .409, .412, .422, .429, .500, .501, .502 and .503. Each sets the code, the title and the message, so an
    app's error view is one line.

    Props
        code     string — the status code, in large type                                                     ''
        title    string — what went wrong, in Title Case; it starts the <title> too, before the app's name   ''
        message  string — one or two sentences under the title                                               ''

    Notes
        Laravel renders `resources/views/errors/{code}.blade.php` for an HTTP exception with that status (`abort()`,
        a model that isn't found, a failed authorization, too many requests, maintenance mode) and passes the view
        the exception as `$exception`. To use a Starstrux page, write that file as one line that renders it and
        passes the exception on (the examples). A status with no file falls back to `errors/4xx` or `errors/5xx`
        when the app has them, then to Laravel's own page.

        Always pass `:exception`. The view gets `$exception`, but the components inside it don't: 409, 412 and 422
        show its message and fail without it, and 404 reads it to choose its message. The other pages ignore it, so
        every file can be the same line.

        Go Back links to the previous URL (`url()->previous()`). Need Help? links to the app's help link
        (`config('starstrux.footer.links.help')`) and opens in a new tab; without one, only Go Back shows. The
        <head> loads the app's Vite entries (resources/css/app.css and resources/js/app.js), its fonts
        (`@googlefonts`) and <x-strux::theme.style>.

    Examples
        // resources/views/errors/404.blade.php
        <x-strux::layouts.error.404 :exception="$exception" />

        // A status Starstrux has no page for: resources/views/errors/402.blade.php
        <x-strux::layouts.error
            code="402"
            title="Payment Required"
            message="Your trial ended on 2026-12-01. Add a payment method in Billing to keep using it."
        />
--}}
@props([
    'code' => '',
    'title' => '',
    'message' => '',
])

@php
    $appName = \BoldlyGrow\Starstrux\Identity::name();
    $appDescription = \BoldlyGrow\Starstrux\Identity::description();
    $ogImage = \BoldlyGrow\Starstrux\Identity::image('og_image');
    $help = \BoldlyGrow\Starstrux\Identity::link('help');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => \BoldlyGrow\Starstrux\Identity::mode() === 'dark'])>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @if ($appDescription)
        <meta name="description" content="{{ $appDescription }}">
    @endif
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $appName }}">
    @if ($appDescription)
        <meta property="og:description" content="{{ $appDescription }}">
    @endif
    <meta property="og:url" content="{{ url()->current() }}" />
    @if ($ogImage)
        <meta property="og:image" content="{{ $ogImage }}" />
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:image" content="{{ $ogImage }}">
    @endif
    <meta name="twitter:title" content="{{ $appName }}">

    <title>{{ ($title ? $title . ' - ' : '') . $appName }}</title>

    <link href="{{ url()->current() }}" rel="canonical" />
    @foreach (\BoldlyGrow\Starstrux\Identity::favicons() as $favicon)
        <link {{ new \Illuminate\View\ComponentAttributeBag($favicon) }}>
    @endforeach

    @googlefonts(['nonce' => Illuminate\Support\Facades\Vite::cspNonce()])
    @googlefonts(['font' => 'mono', 'nonce' => Illuminate\Support\Facades\Vite::cspNonce()])
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-strux::theme.style />
</head>

<body class="bg-background-2 page-bg-gradient text-fg-1 flex min-h-screen items-center justify-center p-4">
    <div class="w-full max-w-sm space-y-4 text-center">
        <div class="text-foreground text-7xl font-semibold leading-none">
            {{ $code }}
        </div>
        <div class="text-foreground text-3xl font-medium">
            {{ $title }}
        </div>
        <div class="text-muted-foreground-1">
            {{ $message }}
        </div>
        <div class="w-full space-x-3 pt-2">
            <x-strux::button variant="primary" size="md" text="Go Back" prefix-icon="phosphor-arrow-circle-left" as="a" :href="url()->previous()" />
            @if ($help)
                <x-strux::button :href="$help" prefixIcon="phosphor-bug" text="Need Help?" as="a" variant="danger" external />
            @endif
        </div>
    </div>
</body>

</html>
