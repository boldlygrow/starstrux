{{--
    <x-strux::layouts.app.mobile-fallback> — What <x-strux::layouts.app> shows below `md` instead of the page: the
    app's logo, a line saying why the page isn't shown and, on a phone, a Go Back button.

    A part of the app layout. The layout renders it in place of the page below the `md` breakpoint, unless the
    layout has `responsive` or the page fills its `mobile` slot. Pages don't use it directly.

    Notes
        The line depends on the visitor's User-Agent. On a phone or tablet (Android, iPhone, iPad and the like) it
        says the page isn't supported on mobile devices and offers Go Back. In a desktop browser that's only narrow,
        it asks the visitor to widen the window, with no button.

        Go Back is a plain link, not `history.back()`: the apps' CSP blocks inline handlers. It goes to the previous
        page when that's another page on this site, and to the home page otherwise (no referrer, the same page, or
        another site).

    Example
        // What <x-strux::layouts.app> renders below `md`, with no `mobile` slot
        <x-strux::layouts.app.mobile-fallback />
--}}
@php
    // The desktop layout is hidden below the `md` breakpoint, so this fallback
    // renders both for genuine mobile devices AND for desktop browsers that are
    // simply too narrow. Detect which case we're in from the User-Agent so the
    // message tells the visitor something they can actually act on.
    $isMobileDevice = (bool) preg_match(
        '/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini|Mobile|Silk/i',
        (string) request()->userAgent()
    );

    // Go Back is a plain link, not onclick="history.back()": the apps' CSP has
    // no 'unsafe-inline' for scripts, so an inline handler is blocked and the
    // button did nothing. The link goes to the previous page when that's
    // another page on this site, and to the home page otherwise (no referrer,
    // the same page, or another site).
    $previous = url()->previous();
    $sameSite = parse_url($previous, PHP_URL_HOST) === request()->getHost()
        && in_array(parse_url($previous, PHP_URL_SCHEME), ['http', 'https'], true);
    $samePage = strtok($previous, '#') === request()->fullUrl();
    $backUrl = $sameSite && ! $samePage ? $previous : url('/');
@endphp

<div class="flex min-h-dvh flex-col items-center justify-center gap-6 p-6 text-center">
    <x-strux::logo />

    @if ($isMobileDevice)
        <p class="text-primary max-w-sm text-base">
            This page needs a wider screen. Turn your device sideways, or open the page on a tablet or computer.
        </p>
        <x-strux::button as="a" :href="$backUrl" text="Go Back" variant="secondary" prefixIcon="phosphor-arrow-left" />
    @else
        <p class="text-primary max-w-sm text-base">
            Your browser window is too narrow to display this page. Please widen your browser to continue.
        </p>
    @endif
</div>
