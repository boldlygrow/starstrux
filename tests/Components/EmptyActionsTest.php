<?php

/*
 * <x-strux::empty-actions> and its link tiles. Asserts structure, names and the layout contract, not whole class
 * strings.
 */

/** The examples in a component's docblock, one renderable block each (lines starting // are notes) */
function emptyActionsDocExamples(string $view): array
{
    $source = file_get_contents(dirname(__DIR__, 2) . "/resources/views/components/{$view}.blade.php");
    preg_match('/\{\{--(.*?)--\}\}/s', $source, $docblock);
    $examples = preg_split('/^\s*Examples\s*$/m', $docblock[1] ?? '', 2)[1] ?? '';

    return array_values(array_filter(array_map(
        fn (string $block) => trim(implode("\n", array_filter(explode("\n", $block), fn (string $line) => ! str_starts_with(ltrim($line), '//')))),
        preg_split('/\n\s*\n/', $examples),
    )));
}

describe('empty-actions', function () {
    it('lays the tiles out in a scrolling row by default, each a fixed width', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::empty-actions>
                <x-strux::empty-actions.card href="/apps/new" title="Add an App" />
            </x-strux::empty-actions>
        BLADE);

        expect($html)
            ->toMatch('/<div class="[^"]*overflow-x-auto[^"]*">/')
            ->toMatch('/<a href="\/apps\/new" class="[^"]*\bw-64\b[^"]*shrink-0/');
    });

    it('fills a grid with layout="grid", the tiles taking their cell', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::empty-actions layout="grid">
                <x-strux::empty-actions.card href="/apps/new" title="Add an App" />
            </x-strux::empty-actions>
        BLADE);

        expect($html)
            ->toMatch('/<div class="grid [^"]*">/')
            ->not->toContain('overflow-x-auto')
            ->not->toMatch('/\bw-64\b/');
    });

    it('merges attributes onto the row', function () {
        expect($this->render('<x-strux::empty-actions id="first-steps" aria-label="First steps" />'))
            ->toContain('id="first-steps"')
            ->toContain('aria-label="First steps"');
    });

    it('renders its docblock examples', function () {
        $examples = emptyActionsDocExamples('empty-actions/index');

        expect($examples)->toHaveCount(2);
        foreach ($examples as $example) {
            expect(substr_count($this->render($example), '<a href='))->toBeGreaterThanOrEqual(2);
        }
    });
});

describe('empty-actions.card', function () {
    it('is one link whose name is its title and description', function () {
        $html = $this->render('<x-strux::empty-actions.card href="/plans/new" title="Create a Plan" description="Set what a tenant gets." />');

        expect($html)
            ->toMatch('/^<a href="\/plans\/new"/')
            ->toMatch('/<span class="[^"]*font-semibold[^"]*">Create a Plan<\/span>/')
            ->toMatch('/<span class="[^"]*text-subtle[^"]*">Set what a tenant gets\.<\/span>/')
            ->toMatch('/<\/a>$/')
            ->and(substr_count($html, '<a '))->toBe(1);
    });

    it('links to # by default and leaves out what it was not given', function () {
        $html = $this->render('<x-strux::empty-actions.card title="Create a Plan" />');

        expect($html)->toContain('href="#"')
            ->not->toContain('text-subtle')
            ->not->toContain('<svg')
            ->not->toContain('aria-hidden');
    });

    it('draws the icon in a decorative accent tile', function () {
        expect($this->render('<x-strux::empty-actions.card title="Create a Plan" icon="phosphor-receipt" />'))
            ->toMatch('/<span class="[^"]*bg-primary\/10[^"]*" aria-hidden="true">\s*<svg/');
    });

    it('puts the visual slot in place of the icon, hidden from screen readers', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::empty-actions.card title="Connect GitHub" icon="phosphor-receipt">
                <x-slot:visual><img src="/img/github-mark.svg" alt="" /></x-slot:visual>
            </x-strux::empty-actions.card>
        BLADE);

        expect($html)
            ->toMatch('/<span class="[^"]*" aria-hidden="true"><img src="\/img\/github-mark\.svg" alt="" \/><\/span>/')
            ->not->toContain('<svg');
    });

    it('shows a focus outline and takes the accent on hover and focus', function () {
        expect($this->render('<x-strux::empty-actions.card title="Create a Plan" />'))
            ->toContain('focus-visible:outline-2')
            ->toContain('group-hover/action:text-primary')
            ->toContain('group-focus-visible/action:text-primary');
    });

    it('merges attributes onto the link', function () {
        expect($this->render('<x-strux::empty-actions.card href="/plans/new" title="Create a Plan" wire:navigate target="_self" />'))
            ->toMatch('/^<a href="\/plans\/new"[^>]*wire:navigate[^>]*target="_self"/');
    });

    it('renders its docblock examples', function () {
        $examples = emptyActionsDocExamples('empty-actions/card');

        expect($examples)->toHaveCount(2);
        foreach ($examples as $example) {
            expect($this->render($example))->toStartWith('<a href=');
        }
    });
});
