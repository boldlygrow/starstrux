<?php

/*
 * <x-strux::event-log> and its parts: day groups as named sections over an ordered list, entries with their node,
 * line, time, body and slots, the hover-and-focus actions, and the docblock examples.
 */

$eventLogExamples = function (string $file): string {
    $source = (string) file_get_contents(__DIR__ . '/../../resources/views/components/event-log/' . $file . '.blade.php');
    preg_match('/\n    Examples\n(.*?)\n--\}\}/s', $source, $match);

    return implode("\n", array_filter(
        explode("\n", $match[1] ?? ''),
        fn (string $line) => ! str_starts_with(ltrim($line), '//'),
    ));
};

describe('event-log', function () {
    it('stacks its days and merges attributes onto the root', function () {
        $html = $this->render('<x-strux::event-log id="log" class="mt-2" wire:poll.5s>days</x-strux::event-log>');

        expect($html)
            ->toMatch('/<div\s+data-slot="event-log"[^>]*class="[^"]*\bflex-col\b[^"]*\bmt-2\b/')
            ->toContain('id="log"')
            ->toContain('wire:poll.5s')
            ->toContain('days');
    });
});

describe('event-log.day', function () {
    it('is a section named by its date, with the date as a heading over an ordered list', function () {
        $html = $this->render('<x-strux::event-log.day date="Today"><li>entry</li></x-strux::event-log.day>');

        expect($html)
            ->toMatch('/<section\s+data-slot="event-log-day"[^>]*aria-label="Today"/')
            ->toMatch('/<h3[^>]*>Today<\/h3>/')
            ->toMatch('/<ol[^>]*>\s*<li>entry<\/li>\s*<\/ol>/');
    });

    it('puts the entries on a card by default, and not with :card="false"', function () {
        $onCard = $this->render('<x-strux::event-log.day date="Today"><li>e</li></x-strux::event-log.day>');
        $bare = $this->render('<x-strux::event-log.day date="Today" :card="false"><li>e</li></x-strux::event-log.day>');

        preg_match('/<ol class="([^"]*)"/', $onCard, $card);

        expect(explode(' ', $card[1]))->toContain('border', 'bg-base', 'rounded-xl')
            ->and($bare)->toMatch('/<ol class="flex flex-col">/');
    });

    it('lets a caller replace the section name', function () {
        expect($this->render('<x-strux::event-log.day date="Today" aria-label="Events today"><li>e</li></x-strux::event-log.day>'))
            ->toContain('aria-label="Events today"')
            ->not->toContain('aria-label="Today"');
    });

    it('needs a date', function () {
        $this->render('<x-strux::event-log.day><li>e</li></x-strux::event-log.day>');
    })->throws(ErrorException::class);
});

describe('event-log.entry', function () {
    it('is a list item with a connector that stops at the last entry', function () {
        $html = $this->render('<x-strux::event-log.entry icon="phosphor-ticket">Ticket opened</x-strux::event-log.entry>');

        expect($html)
            ->toMatch('/<li\s+data-slot="event-log-entry"\s+class="[^"]*\bgroup\/entry\b/')
            ->toMatch('/<span class="[^"]*group-last\/entry:hidden[^"]*" aria-hidden="true"><\/span>/')
            ->toContain('Ticket opened');
    });

    it('shows the time after the line', function () {
        $html = $this->render('<x-strux::event-log.entry time="11:27 UTC">Ticket opened</x-strux::event-log.entry>');

        expect($html)->toMatch('/Ticket opened\s*<span[^>]*>11:27 UTC<\/span>\s*<\/p>/');
    });

    it('leaves the time out when there is none', function () {
        expect($this->render('<x-strux::event-log.entry>Ticket opened</x-strux::event-log.entry>'))->not->toContain('font-mono');
    });

    it('draws an icon node, a plain circle without an icon, both decorative', function () {
        $withIcon = $this->render('<x-strux::event-log.entry icon="phosphor-ticket">x</x-strux::event-log.entry>');
        $plain = $this->render('<x-strux::event-log.entry>x</x-strux::event-log.entry>');
        $circle = $this->render('<x-icon name="phosphor-circle" />');

        expect($withIcon)->toMatch('/<span class="[^"]*rounded-full bg-muted[^"]*" aria-hidden="true">\s*<svg/')
            ->and($plain)->toContain(trim(preg_replace('/<svg[^>]*>/', '', $circle)));
    });

    it('draws the actor avatar instead of the icon, hidden from screen readers', function () {
        $image = $this->render('<x-strux::event-log.entry avatar="/img/dana.jpg" icon="phosphor-ticket">x</x-strux::event-log.entry>');
        $initials = $this->render('<x-strux::event-log.entry initials="DR">x</x-strux::event-log.entry>');

        expect($image)->toMatch('/<span class="flex" aria-hidden="true">\s*<span[^>]*>\s*<img[^>]*src="\/img\/dana\.jpg"/')
            ->not->toContain('bg-muted')
            ->and($initials)->toMatch('/<span class="flex" aria-hidden="true">.*DR/s');
    });

    it('lets the marker slot replace the node', function () {
        $html = $this->render('<x-strux::event-log.entry icon="phosphor-ticket" initials="DR">x <x-slot:marker><span class="my-marker">M</span></x-slot:marker></x-strux::event-log.entry>');

        expect($html)->toContain('<span class="my-marker">M</span>')->not->toContain('bg-muted')->not->toContain('>DR<');
    });

    it('puts the source mark on the node, decoratively', function () {
        $html = $this->render('<x-strux::event-log.entry icon="phosphor-ticket">x <x-slot:source><i class="channel-logo"></i></x-slot:source></x-strux::event-log.entry>');

        expect($html)->toMatch('/<span class="absolute[^"]*" aria-hidden="true">\s*<i class="channel-logo"><\/i>/');
    });

    it('renders the body under the line in the default colour', function () {
        $html = $this->render('<x-strux::event-log.entry>Dana replied<x-slot:body><p>Retrying the invite now.</p></x-slot:body></x-strux::event-log.entry>');

        expect($html)->toMatch('/<div class="[^"]*\btext-default\b[^"]*">\s*<p>Retrying the invite now\.<\/p>/')
            ->and(strpos($html, 'Dana replied'))->toBeLessThan(strpos($html, 'Retrying'));
    });

    it('sets the actions in their own column, revealed on hover and on keyboard focus from md up', function () {
        $html = $this->render('<x-strux::event-log.entry>x<x-slot:actions><button type="button">Reply</button></x-slot:actions></x-strux::event-log.entry>');

        expect($html)
            ->toContain('grid grid-cols-[minmax(0,1fr)_auto]')
            ->toMatch('/<div class="[^"]*md:opacity-0[^"]*md:group-hover\/entry:opacity-100[^"]*md:group-focus-within\/entry:opacity-100[^"]*">\s*<button type="button">Reply<\/button>/');
    });

    it('has no actions column without actions', function () {
        expect($this->render('<x-strux::event-log.entry>x</x-strux::event-log.entry>'))
            ->not->toContain('grid-cols-[minmax(0,1fr)_auto]')
            ->not->toContain('md:opacity-0');
    });

    it('merges attributes onto the list item', function () {
        expect($this->render('<x-strux::event-log.entry wire:key="e-1" class="extra">x</x-strux::event-log.entry>'))
            ->toMatch('/<li[^>]*class="[^"]*\bextra\b[^"]*"[^>]*wire:key="e-1"/');
    });
});

describe('event-log.actions', function () {
    it('is a strip around the caller\'s buttons that takes attributes', function () {
        $html = $this->render('<x-strux::event-log.actions role="group" aria-label="Reply actions"><button type="button">Reply</button></x-strux::event-log.actions>');

        expect($html)
            ->toMatch('/<div\s+data-slot="event-log-actions"\s+class="[^"]*\bborder-base\b[^"]*"\s+role="group"\s+aria-label="Reply actions">\s*<button type="button">Reply<\/button>/');
    });
});

it('nests entries inside a day as list items of its list', function () {
    $html = $this->render(<<<'BLADE'
        <x-strux::event-log>
            <x-strux::event-log.day date="Today">
                <x-strux::event-log.entry icon="phosphor-ticket">One</x-strux::event-log.entry>
                <x-strux::event-log.entry icon="phosphor-ticket">Two</x-strux::event-log.entry>
            </x-strux::event-log.day>
        </x-strux::event-log>
    BLADE);

    $dom = new DOMDocument();
    @$dom->loadHTML($html);
    $ol = $dom->getElementsByTagName('ol')->item(0);
    $items = array_values(array_filter(iterator_to_array($ol->childNodes), fn ($node) => $node instanceof DOMElement));

    expect($items)->toHaveCount(2)
        ->and(array_map(fn (DOMElement $li) => $li->tagName, $items))->toBe(['li', 'li']);
});

it('renders the docblock examples', function (string $file, array $expect) use ($eventLogExamples) {
    expect($this->render($eventLogExamples($file)))->toContain(...$expect);
})->with([
    'log' => ['index', ['Today', '2026-10-12', '#4512', 'Dana Ruiz', 'DR', '16:49 UTC']],
    'day' => ['day', ['2026-10-14', 'Yesterday', '#4498']],
    'entry' => ['entry', ['opened by email', 'Reply', 'src="/img/dana.jpg"', 'In Progress']],
    'actions' => ['actions', ['Reply', 'aria-label="Edit Message"', 'aria-label="Delete Message"', 'role="group"']],
]);
