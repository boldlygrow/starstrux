{{--
    <x-strux::layouts.error.400> — Bad Request: the page for a request the app can't read.

    Props
        exception  Throwable — Laravel's `$exception`; it chooses the message   null

    Notes
        It renders the same page as <x-strux::layouts.error.404>: the code 404, the title "Not Found" and the same
        message, picked at random: one of twelve about a mistyped URL or, when the exception's message starts with
        "No query results for model" (Laravel's ModelNotFoundException, from route model binding or `findOrFail()`),
        one of ten about a record that doesn't exist.

        The file is a copy of 404's, so a 400 currently reads as a 404.

    Example
        // resources/views/errors/400.blade.php
        <x-strux::layouts.error.400 :exception="$exception" />
--}}
@php
    $page_messages = [
        'Nice try, but that URL does not exist. Did you let autocorrect help you type that?',
        'We admire your creativity, but that is not a real URL. Points for imagination though!',
        'You have discovered a URL that exists only in an alternate dimension. Impressive!',
        'That is not a valid URL, but we appreciate you testing our 404 page. Quality assurance!',
        'Did you just keyboard smash and hope for the best? We respect the strategy.',
        'That is not a real page, but your typo skills are legendary. Truly an art form.',
        'We checked our servers. That URL never existed. Did you dream it into being?',
        'You have created a URL masterpiece, but it is abstract art - we cannot display it.',
        'That is not a real URL. Did your cat walk across the keyboard again?',
        'You have invented a new URL! Unfortunately, we have not invented the page to go with it yet.',
        'That URL does not exist, but we admire your confidence in typing it anyway.',
        'We are pretty sure you just made that up. Our servers are confused and slightly offended.',
    ];

    $record_messages = [
        'That record ID does not exist. Did you make it up or did it escape into the wild?',
        'We searched high and low for that record. It is nowhere to be found in our database.',
        'That record ID is as mythical as a unicorn. Pretty sure it never existed.',
        'We checked every table, every index, every backup. That record is not here.',
        'You are looking for a record that exists only in parallel universe database.',
        'That ID is not in our system. Did you copy it from another dimension?',
        'Our database says that record never existed. Are you sure you did not dream it?',
        'That ID does not compute. Our database is giving us the silent treatment.',
        'Our database shrugged and said it has never seen that record before in its life.',
        'You have found the one ID that our database cannot find. Congratulations on the impossible.',
    ];

    if (isset($exception) && Str::startsWith($exception->getMessage(), 'Record not found')) {
        $message = $page_messages[array_rand($page_messages)];
    } elseif (isset($exception) && Str::startsWith($exception->getMessage(), 'No query results for model')) {
        $message = $record_messages[array_rand($record_messages)];
    } else {
        $message = $page_messages[array_rand($page_messages)];
    }
@endphp

<x-strux::layouts.error title="Not Found" code="404" :message="$message" />
