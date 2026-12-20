{{--
    <x-strux::layouts.error.500> — You Found a Bug: the page for an error the app didn't handle.

    Notes
        It shows the code 500, the title "You Found a Bug" and "The bug report has already been submitted. We will
        have it fixed shortly." Laravel shows it only with `APP_DEBUG` off; with it on, the exception page shows
        instead. The message assumes the app reports exceptions (to an error tracker, say).

        It doesn't read `$exception`; passing it anyway keeps every file in resources/views/errors the same line.

    Example
        // resources/views/errors/500.blade.php
        <x-strux::layouts.error.500 :exception="$exception" />
--}}
<x-strux::layouts.error title="You Found a Bug" code="500" message="The bug report has already been submitted. We will have it fixed shortly." />
