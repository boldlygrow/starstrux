<?php

/*
 * <x-strux::event-timeline>, its day headings and its entries. Asserts the list structure, text, nodes and the
 * connector contract, not whole class strings.
 */

/** The examples in a component's docblock, one renderable block each (lines starting // are notes) */
function eventTimelineDocExamples(string $view): array
{
    $source = file_get_contents(dirname(__DIR__, 2) . "/resources/views/components/{$view}.blade.php");
    preg_match('/\{\{--(.*?)--\}\}/s', $source, $docblock);
    $examples = preg_split('/^\s*Examples\s*$/m', $docblock[1] ?? '', 2)[1] ?? '';

    return array_values(array_filter(array_map(
        fn (string $block) => trim(implode("\n", array_filter(explode("\n", $block), fn (string $line) => ! str_starts_with(ltrim($line), '//')))),
        preg_split('/\n\s*\n/', $examples),
    )));
}

describe('event-timeline', function () {
    it('is an ordered list whose items are the day headings and the entries', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::event-timeline>
                <x-strux::event-timeline.group>Today</x-strux::event-timeline.group>
                <x-strux::event-timeline.item title="Release 4.2.0 deployed" time="5 minutes ago" />
                <x-strux::event-timeline.item title="Tenant created" time="16:56 UTC" />
            </x-strux::event-timeline>
        BLADE);

        expect($html)
            ->toMatch('/^<ol class="[^"]*">/')
            ->toMatch('/<\/ol>$/')
            ->and(substr_count($html, '<li '))->toBe(3)
            ->and(preg_match('/<ol[^>]*>\s*<li /', $html))->toBe(1);
    });

    it('merges attributes onto the list', function () {
        expect($this->render('<x-strux::event-timeline id="history" wire:poll.30s class="mt-4" />'))
            ->toMatch('/^<ol class="[^"]*mt-4" id="history" wire:poll\.30s(="")?>/');
    });

    it('renders its docblock examples', function () {
        $examples = eventTimelineDocExamples('event-timeline/index');

        expect($examples)->toHaveCount(2);
        foreach ($examples as $example) {
            expect($this->render($example))->toStartWith('<ol ')->toContain('eyebrow');
        }
    });
});

describe('event-timeline.group', function () {
    it('is a list item holding an h3 label by default, with a decorative rule', function () {
        expect($this->render('<x-strux::event-timeline.group>Today</x-strux::event-timeline.group>'))
            ->toMatch('/^<li class="[^"]*">\s*<h3 class="eyebrow[^"]*">Today<\/h3>\s*<span class="[^"]*" aria-hidden="true"><\/span>\s*<\/li>$/');
    });

    it('takes h4 or div, and falls back to h3 for anything else', function (string $as, string $tag) {
        expect($this->render('<x-strux::event-timeline.group :as="$as">2026-10-13</x-strux::event-timeline.group>', ['as' => $as]))
            ->toMatch("/<{$tag} class=\"eyebrow[^\"]*\">2026-10-13<\\/{$tag}>/");
    })->with([
        'h4' => ['h4', 'h4'],
        'div' => ['div', 'div'],
        'h2 is not allowed' => ['h2', 'h3'],
        'nonsense' => ['span', 'h3'],
    ]);

    it('drops the space above it when it opens the timeline', function () {
        expect($this->render('<x-strux::event-timeline.group>Today</x-strux::event-timeline.group>'))
            ->toContain('not-first:pt-');
    });

    it('merges attributes onto the list item', function () {
        expect($this->render('<x-strux::event-timeline.group id="day-2026-10-13">2026-10-13</x-strux::event-timeline.group>'))
            ->toMatch('/^<li class="[^"]*" id="day-2026-10-13">/');
    });

    it('renders its docblock examples', function () {
        $examples = eventTimelineDocExamples('event-timeline/group');

        expect($examples)->toHaveCount(1)
            ->and(substr_count($this->render($examples[0]), '<li '))->toBe(3);
    });
});

describe('event-timeline.item', function () {
    it('shows the title, then the time under it', function () {
        $html = $this->render('<x-strux::event-timeline.item title="Invoice sent to Acme Corp" time="16:57 UTC" />');

        expect($html)
            ->toMatch('/^<li class="[^"]*">/')
            ->toMatch('/<p class="[^"]*font-medium[^"]*">Invoice sent to Acme Corp<\/p>\s*<p class="[^"]*text-subtle[^"]*">16:57 UTC<\/p>/');
    });

    it('needs no props: a body alone gets a plain dot', function () {
        $html = $this->render('<x-strux::event-timeline.item><textarea name="comment"></textarea></x-strux::event-timeline.item>');

        expect($html)
            ->toContain('<span class="size-2 rounded-full bg-current text-icon-subtle" aria-hidden="true"></span>')
            ->toMatch('/<div class="">\s*<textarea name="comment"><\/textarea>\s*<\/div>/')
            ->not->toContain('<p ')
            ->not->toContain('<svg');
    });

    it('leaves the body unwrapped by a paragraph, spaced under the title', function () {
        expect($this->render('<x-strux::event-timeline.item title="Release deployed"><a href="/releases/4.2.0">View Release</a></x-strux::event-timeline.item>'))
            ->toMatch('/<div class="mt-2">\s*<a href="\/releases\/4\.2\.0">View Release<\/a>\s*<\/div>/');
    });

    it('draws an icon in a decorative ring in place of the dot', function () {
        $html = $this->render('<x-strux::event-timeline.item title="Domain verified" icon="phosphor-check-circle" />');

        expect($html)
            ->toMatch('/<span class="[^"]*rounded-full border border-base bg-base[^"]*" aria-hidden="true">\s*<svg/')
            ->not->toContain('size-2 rounded-full bg-current');
    });

    it('puts the marker slot on the line, over the icon, and leaves it announced', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::event-timeline.item title="Dana Ruiz commented" icon="phosphor-check-circle">
                <x-slot:marker><img src="/img/dana.jpg" alt="Dana Ruiz" class="size-6 rounded-full" /></x-slot:marker>
            </x-strux::event-timeline.item>
        BLADE);

        expect($html)
            ->toMatch('/<div class="flex size-6 shrink-0 items-center justify-center">\s*<img src="\/img\/dana\.jpg" alt="Dana Ruiz"/')
            ->not->toContain('<svg')
            ->not->toContain('bg-current');
    });

    it('draws the connector down to the next entry, and none from the last', function () {
        expect($this->render('<x-strux::event-timeline.item title="Plan changed" />'))
            ->toMatch('/<span class="[^"]*border-s border-base group-last\/event:hidden" aria-hidden="true"><\/span>/')
            ->toContain('group/event');
    });

    it('merges attributes onto the list item', function () {
        expect($this->render('<x-strux::event-timeline.item title="Plan changed" wire:key="event-9" id="event-9" />'))
            ->toMatch('/^<li class="[^"]*" wire:key="event-9" id="event-9">/');
    });

    it('renders its docblock examples', function () {
        $examples = eventTimelineDocExamples('event-timeline/item');

        expect($examples)->toHaveCount(3);
        foreach ($examples as $example) {
            expect($this->render($example))->toStartWith('<li ');
        }
    });
});
