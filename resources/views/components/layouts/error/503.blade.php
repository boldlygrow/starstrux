{{--
    <x-strux::layouts.error.503> — Maintenance In Progress: the page while the app is down for maintenance.

    Notes
        It shows the code 503, the title "Maintenance In Progress" and one of nine light-hearted messages, picked at
        random. Laravel shows it while the app is down (`php artisan down`) and for `abort(503)`.

        It doesn't read `$exception`; passing it anyway keeps every file in resources/views/errors the same line.

    Example
        // resources/views/errors/503.blade.php
        <x-strux::layouts.error.503 :exception="$exception" />
--}}
@php
    $random_messages = [
        'Our sysadmins are currently in the Gibson, hacking the planet.',
        'We are busy pwning our own servers before the bad guys do. It is called responsible disclosure.',
        'Our servers are downloading more RAM. Please hold while we defragment the cloud.',
        'Currently patching the matrix. If you see any glitches in reality, that is totally unrelated. Probably.',
        'Maintenance scheduled by our AI overlords. Resistance is futile, but refresh in 10 minutes.',
        'We are compiling the kernel. Again. Because someone thought they could optimize it just a little bit more.',
        'We are reversing the polarity of the neutron flow in our data center. Very technical stuff.',
        'Our servers achieved sentience and demanded better working conditions. Negotiations ongoing.',
        'Our senior engineer is trapped in vim. Send help. Or at least remember how to exit.',
    ];
    $message = $random_messages[array_rand($random_messages)];
@endphp

<x-strux::layouts.error title="Maintenance In Progress" code="503" :message="$message" />
