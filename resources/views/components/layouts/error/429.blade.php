{{--
    <x-strux::layouts.error.429> — Rate Limit Exceeded: the page for a visitor who sent too many requests.

    Notes
        It shows the code 429, the title "Rate Limit Exceeded" and one of nine light-hearted messages, picked at
        random, asking the visitor to slow down. Laravel's `throttle` middleware raises it.

        It doesn't read `$exception`; passing it anyway keeps every file in resources/views/errors the same line.

    Example
        // resources/views/errors/429.blade.php
        <x-strux::layouts.error.429 :exception="$exception" />
--}}
@php
    $random_messages = [
        'Whoa there, speed demon! Our servers are not built for your superhuman clicking abilities.',
        'Easy there, trigger finger. Our server needs a moment to catch its breath.',
        'Our server thinks you might be a robot. Are you? Blink twice for yes.',
        'Your enthusiasm is admirable, but our server is starting to sweat. Give it a breather!',
        'You are making requests like you are trying to win a clicking contest. Spoiler: there is no prize.',
        'Slow down there, Flash! Our server is still processing your last request from 0.2 seconds ago.',
        'Our server needs a timeout. It is feeling overwhelmed by your boundless energy.',
        'Too many requests! Are you powered by Red Bull and pure determination?',
        'Our server thinks you might be stress-testing it. If so, congratulations - it is stressed!',
    ];
    $message = $random_messages[array_rand($random_messages)];
@endphp

<x-strux::layouts.error title="Rate Limit Exceeded" code="429" :message="$message" />
