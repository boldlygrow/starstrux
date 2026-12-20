<?php

namespace BoldlyGrow\Starstrux\Tests\Components\SettingsBlock;

/**
 * The examples in a component's docblock, one Blade string each. An example
 * starts at the docblock's base indent after a blank line; `//` caption lines
 * are dropped.
 */
function examples(string $file): array
{
    $source = (string) file_get_contents(__DIR__ . '/../../resources/views/components/settings-block/' . $file . '.blade.php');
    preg_match('/\{\{--(.*?)--\}\}/s', $source, $doc);
    $examples = substr($doc[1], strpos($doc[1], "\n    Examples\n") + strlen("\n    Examples\n"));

    return array_map(
        fn (string $chunk) => trim((string) preg_replace('/^ {8}\/\/.*\n?/m', '', $chunk)),
        preg_split('/\n[ \t]*\n(?= {8}\S)/', rtrim($examples)),
    );
}

describe('settings-block', function () {
    it('puts the title and description on the left and the settings on a padded surface on the right', function () {
        $html = $this->render('<x-strux::settings-block title="Sync" description="When data is copied." class="mt-2" id="sync"><p id="fields">Fields</p></x-strux::settings-block>');

        expect($html)
            ->toMatch('/^\s*<div class="grid grid-cols-1[^"]*not-first:border-t not-first:border-base md:grid-cols-3 mt-2" id="sync">/')
            ->toContain('<h2 class="text-title text-default">Sync</h2>')
            ->toContain('<p class="text-sm font-normal text-subtle">When data is copied.</p>')
            ->toMatch('/<div class="flex min-w-0 flex-col md:col-span-2">\s*<div class="flex flex-col gap-5 rounded-xl border border-base bg-base text-default shadow-2xs px-6 py-5">\s*<p id="fields">Fields<\/p>/');
    });

    it('takes the heading tag from `as`', function () {
        expect($this->render('<x-strux::settings-block title="Sync" as="h3">x</x-strux::settings-block>'))
            ->toContain('<h3 class="text-title text-default">Sync</h3>');
    });

    it('takes rich description content from a slot, over the prop', function () {
        $html = $this->render('<x-strux::settings-block title="Sync" description="Ignored"><x-slot:description>Read the <a href="/docs">sync guide</a>.</x-slot:description> x</x-strux::settings-block>');

        expect($html)->toMatch('/<div class="text-sm font-normal text-subtle">\s*Read the <a href="\/docs">sync guide<\/a>.\s*<\/div>/')
            ->not->toContain('Ignored');
    });

    it('adds the aside under the description', function () {
        expect($this->render('<x-strux::settings-block title="Sync"><x-slot:aside><a href="/docs">Docs</a></x-slot:aside> x</x-strux::settings-block>'))
            ->toContain('<div class="mt-1.5"><a href="/docs">Docs</a></div>');
    });

    it('draws no title or description it is not given', function () {
        expect($this->render('<x-strux::settings-block>x</x-strux::settings-block>'))->not->toContain('<h2')->not->toContain('<p');
    });

    it('leaves the padding to the content with padded="false"', function () {
        expect($this->render('<x-strux::settings-block :padded="false"><ul></ul></x-strux::settings-block>'))
            ->toContain('<div class="flex flex-col gap-5 rounded-xl border border-base bg-base text-default shadow-2xs">');
    });

    it('draws no surface with card="false"', function () {
        expect($this->render('<x-strux::settings-block :card="false"><div id="own">Own</div></x-strux::settings-block>'))
            ->not->toContain('rounded-xl')
            ->toMatch('/<div class="flex min-w-0 flex-col md:col-span-2">\s*<div id="own">Own<\/div>/');
    });

    it('puts the actions under the surface, at its end', function () {
        $html = $this->render('<x-strux::settings-block title="Sync">x<x-slot:actions><button>Save</button></x-slot:actions></x-strux::settings-block>');

        expect($html)->toMatch('/<\/div>\s*<div data-button-size="auto" class="flex flex-wrap items-center gap-2 justify-end pt-4">\s*<button>Save<\/button>/');
    });

    it('gives every settings row the label width, and lets a row keep its own', function () {
        $html = $this->render('<x-strux::settings-block title="Sync" label-width="1/2"><x-strux::settings-row label="Region">A</x-strux::settings-row><x-strux::settings-row label="Zone">B</x-strux::settings-row><x-strux::settings-row label="Notes" label-width="1/4">C</x-strux::settings-row></x-strux::settings-block>');

        expect(substr_count($html, 'sm:w-1/2'))->toBe(2)
            ->and(substr_count($html, 'sm:w-1/4'))->toBe(1)
            ->and($html)->not->toContain('sm:w-1/3');
    });

    it('leaves rows at a third without a label width', function () {
        expect(substr_count($this->render('<x-strux::settings-block><x-strux::settings-row label="Region">A</x-strux::settings-row></x-strux::settings-block>'), 'sm:w-1/3'))->toBe(1);
    });

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade))->toContain('md:grid-cols-3');
    })->with(fn () => examples('index'));

    it('uses Starstrux form parts in its examples, not raw labels or palette greys', function () {
        $doc = implode("\n", examples('index'));

        expect($doc)->not->toMatch('/<label\b/')->not->toMatch('/\b(?:text|bg|border)-(?:gray|slate|zinc|neutral)-\d/')->not->toContain('.alt');
    });
});

describe('settings-block.actions', function () {
    it('lines the buttons up at the end by default', function () {
        expect($this->render('<x-strux::settings-block.actions class="mt-6"><button>Save</button></x-strux::settings-block.actions>'))
            ->toMatch('/^<div data-button-size="auto" class="flex flex-wrap items-center gap-2 justify-end pt-4 mt-6">/');
    });

    it('lines them up at the start with align="start"', function () {
        expect($this->render('<x-strux::settings-block.actions align="start">x</x-strux::settings-block.actions>'))
            ->toContain('justify-start')->not->toContain('justify-end');
    });

    it('sticks to the bottom on the canvas colour with sticky', function () {
        expect($this->render('<x-strux::settings-block.actions sticky>x</x-strux::settings-block.actions>'))
            ->toContain('sticky bottom-0 z-10 mt-4 border-t border-base bg-base py-3')
            ->not->toContain('pt-4');
    });

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade))->toContain('btn');
    })->with(fn () => examples('actions'));
});
