{{--
    <x-strux::layouts.error.422> — Validation Error: the page for a request the app can't process as sent.

    Props
        exception  Throwable — Laravel's `$exception`; its message is the page's message   required

    Notes
        It shows the code 422, the title "Validation Error" and the exception's message. A failed form validation
        doesn't reach it: Laravel redirects back with the errors, which show under their fields. It's for
        `abort(422, '…')` and other 422 HTTP exceptions, so give it the fix:
        `abort(422, 'The import file has no email column. Add one and upload it again.')`.

    Example
        // resources/views/errors/422.blade.php
        <x-strux::layouts.error.422 :exception="$exception" />
--}}
<x-strux::layouts.error title="Validation Error" code="422" :message="$exception->getMessage()" />
