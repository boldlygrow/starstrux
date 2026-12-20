{{--
    <x-strux::layouts.error.501> — Not Implemented: the page for a feature the app hasn't built yet.

    Notes
        It shows the code 501, the title "Not Implemented" and a fixed message that the feature isn't built yet.
        Raise it with `abort(501)`.

        It doesn't read `$exception`; passing it anyway keeps every file in resources/views/errors the same line.

    Example
        // resources/views/errors/501.blade.php
        <x-strux::layouts.error.501 :exception="$exception" />
--}}
<x-strux::layouts.error title="Not Implemented" code="501" message="We have not implement this functionality yet." />
