{{--
    <x-strux::layouts.error.403> — Access Request Required: the page for a signed-in user without the permission the
    page needs.

    Notes
        It shows the code 403, the title "Access Request Required" and, as the message, the session's
        `missing_permission` value when the app sets one (`session()->flash('missing_permission', …)` before it
        aborts), or else "You do not have permission to access this page." Name the permission and who grants it,
        such as "Ask a Redshirt Systems owner for the Billing Admin role."

        It doesn't read `$exception`; passing it anyway keeps every file in resources/views/errors the same line.

    Example
        // resources/views/errors/403.blade.php
        <x-strux::layouts.error.403 :exception="$exception" />
--}}
<x-strux::layouts.error title="Access Request Required" code="403" :message="session()->get('missing_permission', 'You do not have permission to access this page.')" />
