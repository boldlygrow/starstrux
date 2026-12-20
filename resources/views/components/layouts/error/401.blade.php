{{--
    <x-strux::layouts.error.401> — Authentication Required: the page for a visitor who has to sign in first.

    Notes
        It shows the code 401, the title "Authentication Required" and a fixed message asking the visitor to sign
        in. Laravel's `auth` middleware sends a guest to the sign-in page instead, so this shows for `abort(401)`
        and other 401 HTTP exceptions.

        It doesn't read `$exception`; passing it anyway keeps every file in resources/views/errors the same line.

    Example
        // resources/views/errors/401.blade.php
        <x-strux::layouts.error.401 :exception="$exception" />
--}}
<x-strux::layouts.error title="Authentication Required" code="401" message="This page cannot access this page until you sign in." />
