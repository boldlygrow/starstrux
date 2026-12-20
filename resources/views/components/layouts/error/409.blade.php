{{--
    <x-strux::layouts.error.409> — Preexisting Conflict: the page for a request that clashes with something that
    already exists.

    Props
        exception  Throwable — Laravel's `$exception`; its message is the page's message   required

    Notes
        It shows the code 409, the title "Preexisting Conflict" and the exception's message, so raise it with the
        message the visitor reads: `abort(409, 'Redshirt Systems already has a workspace named acme-prod.')`.
        Without a message the line under the title is empty.

    Example
        // resources/views/errors/409.blade.php
        <x-strux::layouts.error.409 :exception="$exception" />
--}}
<x-strux::layouts.error title="Preexisting Conflict" code="409" :message="$exception->getMessage()" />
