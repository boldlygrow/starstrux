{{--
    <x-strux::layouts.error.502> — Server Configuration Error: the page for a bad response from a server upstream.

    Notes
        It shows the code 502, the title "Server Configuration Error" and a fixed message asking the visitor to try
        again later. A 502 from a load balancer in front of the app never reaches Laravel, so this shows only for
        `abort(502)`.

        It doesn't read `$exception`; passing it anyway keeps every file in resources/views/errors the same line.

    Example
        // resources/views/errors/502.blade.php
        <x-strux::layouts.error.502 :exception="$exception" />
--}}
<x-strux::layouts.error title="Server Configuration Error" code="502" message="We are teaching our load balancer about work-life balance. Ironic, we know. Please try again later." />
