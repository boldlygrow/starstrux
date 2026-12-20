<?php

/*
 * <x-strux::empty-illustration> and its two drawings. Asserts structure, text and the decorative drawings' contract
 * (hidden from screen readers, sized by a class), not whole class strings.
 */

/** The examples in a component's docblock, one renderable block each (lines starting // are notes) */
function emptyIllustrationDocExamples(string $view): array
{
    $source = file_get_contents(dirname(__DIR__, 2) . "/resources/views/components/{$view}.blade.php");
    preg_match('/\{\{--(.*?)--\}\}/s', $source, $docblock);
    $examples = preg_split('/^\s*Examples\s*$/m', $docblock[1] ?? '', 2)[1] ?? '';

    return array_values(array_filter(array_map(
        fn (string $block) => trim(implode("\n", array_filter(explode("\n", $block), fn (string $line) => ! str_starts_with(ltrim($line), '//')))),
        preg_split('/\n\s*\n/', $examples),
    )));
}

describe('empty-illustration', function () {
    it('draws the list illustration by default, with nothing else', function () {
        $html = $this->render('<x-strux::empty-illustration />');

        expect(substr_count($html, 'aria-hidden="true"'))->toBe(1)
            ->and(substr_count($html, 'rounded-lg border border-base bg-base'))->toBe(3)
            ->and($html)->not->toContain('<p')
            ->not->toContain('<svg');
    });

    it('draws the bars with variant="bars" and nothing with variant="none"', function () {
        expect($this->render('<x-strux::empty-illustration variant="bars" />'))
            ->toContain('aspect-3/1')
            ->not->toContain('rounded-lg border border-base bg-base')
            ->and($this->render('<x-strux::empty-illustration variant="none" title="No Usage Yet" />'))
            ->not->toContain('aria-hidden');
    });

    it('shows the title and the description', function () {
        $html = $this->render('<x-strux::empty-illustration title="No Tenants Yet" description="Tenants appear once a trial link is redeemed." />');

        expect($html)
            ->toMatch('/<p class="[^"]*font-semibold[^"]*">No Tenants Yet<\/p>/')
            ->toMatch('/<p class="[^"]*text-subtle[^"]*">Tenants appear once a trial link is redeemed\.<\/p>/')
            ->and(strpos($html, 'aria-hidden'))->toBeLessThan(strpos($html, 'No Tenants Yet'));
    });

    it('shows a description without a title, and a title without a description', function () {
        expect($this->render('<x-strux::empty-illustration description="Only this." />'))
            ->toContain('Only this.')
            ->not->toContain('font-semibold')
            ->and($this->render('<x-strux::empty-illustration title="Only this" />'))
            ->toContain('Only this')
            ->not->toContain('text-subtle');
    });

    it('puts the default slot in an action row after the text', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::empty-illustration title="No Archived Notifications">
                <x-strux::button text="Notification Settings" variant="secondary" size="sm" />
            </x-strux::empty-illustration>
        BLADE);

        expect($html)->toContain('Notification Settings')
            ->and(strpos($html, 'No Archived Notifications'))->toBeLessThan(strpos($html, 'Notification Settings'));
    });

    it('swaps the built-in drawing for the illustration slot', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::empty-illustration variant="bars" title="Search the Directory">
                <x-slot:illustration><img src="/img/search.svg" alt="" /></x-slot:illustration>
            </x-strux::empty-illustration>
        BLADE);

        expect($html)->toContain('<img src="/img/search.svg" alt="" />')
            ->not->toContain('aspect-3/1')
            ->not->toContain('aria-hidden');
    });

    it('merges attributes onto the root', function () {
        expect($this->render('<x-strux::empty-illustration class="min-h-96" id="empty-tenants" />'))
            ->toMatch('/^<div class="[^"]*min-h-96" id="empty-tenants">/');
    });

    it('renders its docblock examples', function () {
        $examples = emptyIllustrationDocExamples('empty-illustration/index');

        expect($examples)->toHaveCount(4);
        foreach ($examples as $example) {
            expect($this->render($example))->toMatch('/<p class="[^"]*font-semibold[^"]*">/');
        }
    });
});

describe('empty-illustration drawings', function () {
    it('hides each drawing from screen readers and draws no image', function (string $view) {
        expect($this->render("<x-strux::empty-illustration.{$view} />"))
            ->toMatch('/^<div aria-hidden="true" class="/')
            ->not->toContain('<svg')
            ->not->toContain('<img');
    })->with(['list', 'bars']);

    it('is 12rem wide by default, and a width class replaces that', function (string $view) {
        expect($this->render("<x-strux::empty-illustration.{$view} />"))
            ->toMatch('/\bw-48\b/')
            ->and($this->render("<x-strux::empty-illustration.{$view} class=\"w-36 mx-auto\" />"))
            ->toMatch('/\bw-36\b/')
            ->not->toMatch('/\bw-48\b/');
    })->with(['list', 'bars']);

    it('keeps the default width beside a class that is not a width', function () {
        expect($this->render('<x-strux::empty-illustration.list class="mx-auto min-w-0" />'))
            ->toMatch('/\bw-48\b/');
    });

    it('draws three record rows, fading out', function () {
        $html = $this->render('<x-strux::empty-illustration.list />');

        expect(substr_count($html, 'rounded-lg border border-base bg-base'))->toBe(3)
            ->and($html)->toContain('opacity-60')
            ->toContain('opacity-30');
    });

    it('draws ten bars over a baseline', function () {
        $html = $this->render('<x-strux::empty-illustration.bars />');

        expect(substr_count($html, '<span class="h-'))->toBe(10)
            ->and($html)->toContain('border-b border-base');
    });

    it('renders its docblock examples', function (string $view) {
        $examples = emptyIllustrationDocExamples("empty-illustration/{$view}");

        expect($examples)->toHaveCount(1);
        foreach ($examples as $example) {
            expect(substr_count($this->render($example), 'aria-hidden="true"'))->toBe(2);
        }
    })->with(['list', 'bars']);
});
