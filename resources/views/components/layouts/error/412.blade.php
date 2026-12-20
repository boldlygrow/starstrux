{{--
    <x-strux::layouts.error.412> — Precondition Problem: the page for a request whose precondition isn't met.

    Props
        exception  Throwable — Laravel's `$exception`; its message is the page's message   required

    Notes
        It shows the code 412, the title "Precondition Problem" and the exception's message, so raise it with what's
        missing and how to fix it: `abort(412, 'Connect an identity provider before you invite users.')`. Without a
        message the line under the title is empty.

    Example
        // resources/views/errors/412.blade.php
        <x-strux::layouts.error.412 :exception="$exception" />
--}}
<x-strux::layouts.error title="Precondition Problem" code="412" :message="$exception->getMessage()" />
