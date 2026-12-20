<?php

namespace BoldlyGrow\Starstrux\Tests\Components\WelcomeHeader;

/**
 * The examples in the component's docblock, one Blade string each. An example
 * starts at the docblock's base indent after a blank line.
 */
function examples(): array
{
    $source = (string) file_get_contents(__DIR__ . '/../../resources/views/components/welcome-header/index.blade.php');
    preg_match('/\{\{--(.*?)--\}\}/s', $source, $doc);
    $examples = substr($doc[1], strpos($doc[1], "\n    Examples\n") + strlen("\n    Examples\n"));

    return array_map(
        fn (string $chunk) => trim((string) preg_replace('/^ {8}\/\/.*\n?/m', '', $chunk)),
        preg_split('/\n[ \t]*\n(?= {8}\S)/', rtrim($examples)),
    );
}

describe('welcome-header', function () {
    it('greets with an h2 above the content after it', function () {
        $html = $this->render('<x-strux::welcome-header title="Welcome to Redshirt" class="mb-6" />');

        expect($html)
            ->toMatch('/^<header class="relative z-10 flex[^"]*mb-6">/')
            ->toContain('<h2 class="text-xl font-semibold tracking-tight text-default">Welcome to Redshirt</h2>')
            ->not->toContain('<p')
            ->not->toContain('shrink-0 flex-wrap');
    });

    it('takes the heading tag from `as` and a line under the title', function () {
        $html = $this->render('<x-strux::welcome-header as="h1" title="Good Morning, James" subtitle="Two stations need a release update." />');

        expect($html)->toContain('<h1 class="text-xl font-semibold tracking-tight text-default">Good Morning, James</h1>')
            ->toContain('<p class="text-sm font-normal text-subtle">Two stations need a release update.</p>');
    });

    it('puts the actions at the end', function () {
        expect($this->render('<x-strux::welcome-header title="Welcome"><a href="/guide">Setup Guide</a></x-strux::welcome-header>'))
            ->toMatch('/<div class="flex shrink-0 flex-wrap items-center gap-2"><a href="\/guide">Setup Guide<\/a><\/div>\s*<\/header>/');
    });

    it('requires a title', function () {
        $this->render('<x-strux::welcome-header />');
    })->throws(\Exception::class);

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade))->toContain('<header');
    })->with(fn () => examples());
});
