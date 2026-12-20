<?php

namespace BoldlyGrow\Starstrux\Tests\Components\EmptyData;

/**
 * The examples in the component's docblock, one Blade string each. An example
 * starts at the docblock's base indent after a blank line; `//` caption lines
 * are dropped.
 */
function examples(): array
{
    $source = (string) file_get_contents(__DIR__ . '/../../resources/views/components/empty-data/index.blade.php');
    preg_match('/\{\{--(.*?)--\}\}/s', $source, $doc);
    $examples = substr($doc[1], strpos($doc[1], "\n    Examples\n") + strlen("\n    Examples\n"));

    return array_map(
        fn (string $chunk) => trim((string) preg_replace('/^ {8}\/\/.*\n?/m', '', $chunk)),
        preg_split('/\n[ \t]*\n(?= {8}\S)/', rtrim($examples)),
    );
}

describe('empty-data', function () {
    it('says "No data" over three skeleton rows by default', function () {
        $html = $this->render('<x-strux::empty-data class="min-h-125" />');

        expect($html)
            ->toMatch('/^<div class="flex flex-col items-center justify-center p-6 text-center min-h-125">/')
            ->toMatch('/<div class="mb-5 flex w-48 flex-col items-center gap-1.5" aria-hidden="true">/')
            ->toContain('<p class="text-sm font-medium text-default">No data</p>')
            ->not->toContain('<svg')
            ->and(substr_count($html, 'rounded-lg border border-base bg-base'))->toBe(3);
    });

    it('draws a ring for the donut variant', function () {
        $html = $this->render('<x-strux::empty-data variant="donut" />');

        expect($html)->toContain('<div class="mb-3 size-16 rotate-45 rounded-full border-8 border-base border-t-strong border-s-subtle" aria-hidden="true"></div>')
            ->not->toContain('w-48');
    });

    it('takes a title, description and actions', function () {
        $html = $this->render('<x-strux::empty-data title="No Usage Yet" description="Usage appears after the first sign-in."><button>Invite Tenant</button></x-strux::empty-data>');

        expect($html)
            ->toContain('<p class="text-sm font-medium text-default">No Usage Yet</p>')
            ->toContain('<p class="mt-1 max-w-sm text-sm font-normal text-subtle">Usage appears after the first sign-in.</p>')
            ->toContain('<div class="mt-4 flex flex-wrap items-center justify-center gap-2"><button>Invite Tenant</button></div>');
    });

    it('draws no description or actions it is not given', function () {
        expect($this->render('<x-strux::empty-data />'))->not->toContain('max-w-sm')->not->toContain('justify-center gap-2');
    });

    it('swaps in your own illustration', function () {
        $html = $this->render('<x-strux::empty-data><x-slot:illustration><img src="/empty.svg" alt=""></x-slot:illustration></x-strux::empty-data>');

        expect($html)->toContain('<img src="/empty.svg" alt="">')->not->toContain('w-48')->not->toContain('rotate-45');
    });

    it('renders the same markup every time, so Livewire morphs nothing', function () {
        expect($this->render('<x-strux::empty-data />'))->toBe($this->render('<x-strux::empty-data />'));
    });

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade))->toContain('text-sm font-medium text-default');
    })->with(fn () => examples());
});
