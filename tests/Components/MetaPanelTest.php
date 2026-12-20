<?php

use Illuminate\Support\Str;

/*
 * <x-strux::meta-panel> and its parts. Structure and contract only (tags, attributes, the classes that carry a
 * prop's effect), so restyling doesn't break these.
 */

$examples = function (string $view): string {
    $source = file_get_contents(dirname(__DIR__, 2) . "/resources/views/components/meta-panel/{$view}.blade.php");
    preg_match('/\{\{--(.*?)--\}\}/s', $source, $doc);

    return Str::after($doc[1], "\n    Examples\n");
};

describe('meta-panel', function () {
    it('renders an aside named by its label', function () {
        $html = $this->render('<x-strux::meta-panel label="Profile Details">Body</x-strux::meta-panel>');

        expect($html)
            ->toMatch('/<aside\s[^>]*aria-label="Profile Details"/')
            ->toContain('data-slot="meta-panel"')
            ->toContain('divide-y')
            ->toContain('Body')
            ->not->toContain('border-e')
            ->not->toContain('border-s');
    });

    it('takes another root tag and passes attributes through', function () {
        $html = $this->render('<x-strux::meta-panel as="div" id="side" class="lg:w-80" />');

        expect($html)
            ->toMatch('/^\s*<div\s/')
            ->toContain('id="side"')
            ->toContain('lg:w-80')
            ->not->toContain('aria-label');
    });

    it('rules the edge that faces the content', function () {
        $start = $this->render('<x-strux::meta-panel side="start" />');
        $end = $this->render('<x-strux::meta-panel side="end" />');

        expect($start)->toContain('border-e')->toContain('pe-6')->not->toContain('border-s')
            ->and($end)->toContain('border-s')->toContain('ps-6')->not->toContain('border-e');
    });

});

describe('meta-panel.section', function () {
    it('renders a section with an h2 title and spaced rows', function () {
        $html = $this->render('<x-strux::meta-panel.section title="About"><p>Row</p></x-strux::meta-panel.section>');

        expect($html)
            ->toMatch('/<section\s[^>]*data-slot="meta-panel-section"/')
            ->toMatch('/<h2[^>]*>\s*About\s*<\/h2>/')
            ->toContain('first:pt-0')
            ->toContain('last:pb-0')
            ->toContain('gap-2')
            ->toContain('<p>Row</p>');
    });

    it('omits the heading without a title', function () {
        $html = $this->render('<x-strux::meta-panel.section>Rows</x-strux::meta-panel.section>');

        expect($html)->not->toContain('<h2')->not->toContain('meta-panel-heading');
    });

    it('sets the heading tag and the muted style', function () {
        $html = $this->render('<x-strux::meta-panel.section title="Help Topics" heading-as="h3" muted />');

        expect($html)
            ->toMatch('/<h3[^>]*class="[^"]*text-subtle[^"]*"[^>]*>\s*Help Topics/')
            ->not->toContain('<h2');
    });

    it('maps gap to the row spacing', function (string $gap, string $class) {
        $html = $this->render('<x-strux::meta-panel.section :gap="$gap">x</x-strux::meta-panel.section>', ['gap' => $gap]);

        expect($html)->toContain("flex flex-col {$class}");
    })->with([
        ['1', 'gap-1'],
        ['2', 'gap-2'],
        ['3', 'gap-3'],
        ['9', 'gap-2'],
    ]);

});

describe('meta-panel.section-header', function () {
    it('is an h2 at heading weight by default', function () {
        $html = $this->render('<x-strux::meta-panel.section-header>Organizations</x-strux::meta-panel.section-header>');

        expect($html)
            ->toMatch('/<h2\s[^>]*class="[^"]*font-medium[^"]*text-default/')
            ->toContain('Organizations');
    });

    it('is quieter when muted and takes another tag', function () {
        $html = $this->render('<x-strux::meta-panel.section-header as="p" muted class="mb-1">Help</x-strux::meta-panel.section-header>');

        expect($html)
            ->toMatch('/<p\s[^>]*class="[^"]*font-normal[^"]*text-subtle[^"]*mb-1/')
            ->not->toContain('font-medium');
    });

});

describe('meta-panel.detail', function () {
    it('renders a decorative icon, the label for screen readers and the value', function () {
        $html = $this->render('<x-strux::meta-panel.detail icon="phosphor-map-pin" label="Location">Leeds</x-strux::meta-panel.detail>');

        expect($html)
            ->toContain('data-slot="meta-panel-detail"')
            ->toMatch('/<svg[^>]*aria-hidden="true"/')
            ->toMatch('/<span class="sr-only">Location: <\/span>Leeds/')
            ->not->toContain('<a ');
    });

    it('makes the value a link, opening externally when asked', function () {
        $html = $this->render('<x-strux::meta-panel.detail label="Website" href="https://example.com" external>example.com</x-strux::meta-panel.detail>');

        expect($html)
            ->toMatch('/<a\s+href="https:\/\/example.com"\s+target="_blank" rel="noopener noreferrer"/')
            ->toContain('focus-visible:outline-2')
            ->toMatch('/Website: <\/span>example.com\s*<\/a>/');
    });

    it('opens a plain link in the same tab and works without icon or label', function () {
        $html = $this->render('<x-strux::meta-panel.detail href="mailto:a@example.com">a@example.com</x-strux::meta-panel.detail>');

        expect($html)
            ->toContain('href="mailto:a@example.com"')
            ->not->toContain('target="_blank"')
            ->not->toContain('<svg')
            ->not->toContain('sr-only');
    });

});

describe('meta-panel.link-item', function () {
    it('renders a boxed link with an icon tile and a decorative caret', function () {
        $html = $this->render('<x-strux::meta-panel.link-item href="/support" icon="phosphor-lifebuoy">Contact Support</x-strux::meta-panel.link-item>');

        expect($html)
            ->toMatch('/<a\s+href="\/support"\s+data-slot="meta-panel-link"/')
            ->toContain('text-primary')
            ->toContain('rtl:-scale-x-100')
            ->toContain('focus-visible:outline-2')
            ->toContain('Contact Support')
            ->not->toContain('target="_blank"');

        expect(substr_count($html, 'aria-hidden="true"'))->toBe(2);
    });

    it('takes an icon colour and opens externally', function () {
        $html = $this->render('<x-strux::meta-panel.link-item href="https://status.example.com" icon="phosphor-pulse" icon-class="text-icon-subtle" external>Status</x-strux::meta-panel.link-item>');

        expect($html)
            ->toContain('target="_blank" rel="noopener noreferrer"')
            ->toMatch('/<svg[^>]*class="size-4 text-icon-subtle"/')
            ->not->toMatch('/<svg[^>]*text-primary/');
    });

    it('swaps the tile for the media slot', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::meta-panel.link-item href="/x" icon="phosphor-lifebuoy">
                <x-slot:media><img src="/logo.svg" alt=""></x-slot:media>
                Docs
            </x-strux::meta-panel.link-item>
        BLADE);

        expect($html)->toContain('<img src="/logo.svg" alt="">')->not->toContain('rounded-md bg-muted');
    });

    it('needs an href', function () {
        $this->render('<x-strux::meta-panel.link-item>Docs</x-strux::meta-panel.link-item>');
    })->throws(Exception::class);

});

describe('meta-panel.entity', function () {
    it('renders initials as a decorative circle beside the name and meta', function () {
        $html = $this->render('<x-strux::meta-panel.entity name="Rachel Doe" meta="Platform team" initials="RD" />');

        expect($html)
            ->toContain('data-slot="meta-panel-entity"')
            ->toMatch('/<span class="relative[^"]*"\s+aria-hidden="true">/')
            ->toContain('rounded-full')
            ->toContain('RD')
            ->not->toContain('aria-label')
            ->toMatch('/<span class="truncate[^"]*">Rachel Doe<\/span>/')
            ->toContain('Platform team')
            ->not->toContain('<a ');
    });

    it('links the name and shows a photo with alt text', function () {
        $html = $this->render('<x-strux::meta-panel.entity name="Anna Richter" href="/people/anna" src="/anna.jpg" />');

        expect($html)
            ->toMatch('/<a\s+href="\/people\/anna"[^>]*>Anna Richter<\/a>/')
            ->toContain('src="/anna.jpg" alt="Anna Richter"')
            ->not->toContain('aria-hidden="true">');
    });

    it('uses the given alt text for the photo', function () {
        $html = $this->render('<x-strux::meta-panel.entity name="Anna Richter" src="/anna.jpg" alt="Anna at the summit" />');

        expect($html)->toContain('alt="Anna at the summit"');
    });

    it('swaps the avatar for media and ends the row with the action', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::meta-panel.entity name="Northwind Labs" class="p-3">
                <x-slot:media><img src="/nw.svg" alt=""></x-slot:media>
                <button type="button">Follow</button>
            </x-strux::meta-panel.entity>
        BLADE);

        expect($html)
            ->toContain('<img src="/nw.svg" alt="">')
            ->not->toContain('rounded-full')
            ->toContain('p-3')
            ->toMatch('/<div class="flex shrink-0[^"]*">\s*<button type="button">Follow<\/button>/');
    });

    it('needs a name', function () {
        $this->render('<x-strux::meta-panel.entity />');
    })->throws(Exception::class);

});

describe('meta-panel.show-more', function () {
    it('wires a struxDisclosure toggle to its region, which waits in x-cloak', function () {
        $html = $this->render('<x-strux::meta-panel.show-more id="more-people" label="2 more teammates"><p>Bob</p></x-strux::meta-panel.show-more>');

        expect($html)
            ->toMatch('/<div data-slot="meta-panel-more" x-data="struxDisclosure" data-strux-disclosure/')
            ->toMatch('/<button\s+type="button"\s+id="more-people-toggle"/')
            ->toContain('aria-expanded="false"')
            ->toContain('aria-controls="more-people"')
            ->toMatch('/x-on:click="disclosureReveal"\s+x-bind:aria-expanded="disclosureAriaExpanded"\s+x-show="disclosureCollapsed"/')
            ->toMatch('/<div\s+id="more-people"\s+role="region"\s+aria-labelledby="more-people-toggle"\s+tabindex="-1"[^>]*x-cloak\s+x-show="disclosureOpen"\s+x-collapse\.duration\.200ms/')
            ->toContain("window.Alpine.data('struxDisclosure'")
            ->not->toContain('hs-collapse')
            ->toContain('2 more teammates')
            ->toContain('<p>Bob</p>');
    });

    it('defaults its label and icon', function () {
        $html = $this->render('<x-strux::meta-panel.show-more>x</x-strux::meta-panel.show-more>');

        expect($html)->toContain('<span>Show more</span>')->toMatch('/<svg[^>]*aria-hidden="true"/');
    });

    it('derives an id that holds across renders and differs by content', function () {
        $blade = '<x-strux::meta-panel.show-more>{{ $rows }}</x-strux::meta-panel.show-more>';
        $id = fn (string $html) => preg_match('/aria-controls="([^"]+)"/', $html, $m) ? $m[1] : null;

        $first = $id($this->render($blade, ['rows' => 'Bob']));
        $again = $id($this->render($blade, ['rows' => 'Bob']));
        $other = $id($this->render($blade, ['rows' => 'Ella']));

        expect($first)->toStartWith('meta-panel-more-')
            ->and($again)->toBe($first)
            ->and($other)->not->toBe($first);
    });

    it('spaces the revealed rows by gap', function () {
        $html = $this->render('<x-strux::meta-panel.show-more gap="3">x</x-strux::meta-panel.show-more>');

        expect($html)->toContain('flex flex-col gap-3');
    });

});

it('renders the docblock examples', function (string $view, array $expected) use ($examples) {
    $html = $this->render($examples($view));

    foreach ($expected as $text) {
        expect($html)->toContain($text);
    }
})->with([
    'index' => ['index', ['aria-label="Profile Details"', 'aria-label="Help"', 'Getting Started Guide']],
    'section' => ['section', ['Time Zone', 'Anna Richter', 'Contact Support']],
    'section-header' => ['section-header', ['Organizations', 'View All', 'Teammates']],
    'detail' => ['detail', ['Organization: ', 'href="mailto:priya.shah@example.com"', 'target="_blank"']],
    'link-item' => ['link-item', ['Getting Started Guide', 'href="https://status.example.com"']],
    'entity' => ['entity', ['Message', 'alt="Anna Richter"', '4 apps · 9 members', 'Owner']],
    'show-more' => ['show-more', ['2 more teammates', 'Ella Laudrup', 'aria-controls="meta-panel-more-']],
]);
