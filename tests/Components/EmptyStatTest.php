<?php

/*
 * <x-strux::empty-stat>: a card holding a stat, with an optional icon tile and supporting line. Asserts structure and
 * text, not class strings.
 */

/** The examples in a component's docblock, one renderable block each (lines starting // are notes) */
function emptyStatDocExamples(string $view): array
{
    $source = file_get_contents(dirname(__DIR__, 2) . "/resources/views/components/{$view}.blade.php");
    preg_match('/\{\{--(.*?)--\}\}/s', $source, $docblock);
    $examples = preg_split('/^\s*Examples\s*$/m', $docblock[1] ?? '', 2)[1] ?? '';

    return array_values(array_filter(array_map(
        fn (string $block) => trim(implode("\n", array_filter(explode("\n", $block), fn (string $line) => ! str_starts_with(ltrim($line), '//')))),
        preg_split('/\n\s*\n/', $examples),
    )));
}

describe('empty-stat', function () {
    it('renders a small card with the label and a zero by default', function () {
        $html = $this->render('<x-strux::empty-stat label="Active Tenants" />');

        expect($html)
            ->toContain('data-slot="card"')
            ->toContain('data-size="sm"')
            ->toMatch('/<span class="eyebrow[^"]*">Active Tenants<\/span>/')
            ->toMatch('/<span class="font-mono[^"]*">0<\/span>/')
            ->not->toContain('<svg')
            ->not->toContain('text-subtle');
    });

    it('shows the value it is given, zero included', function (mixed $value, string $shown) {
        expect($this->render('<x-strux::empty-stat label="Deploys" :value="$value" />', ['value' => $value]))
            ->toMatch('/<span class="font-mono[^"]*">' . preg_quote($shown, '/') . '<\/span>/');
    })->with([
        'a string' => ['$1,280.00', '$1,280.00'],
        'an int' => [128, '128'],
        'zero' => [0, '0'],
    ]);

    it('adds the supporting line', function () {
        expect($this->render('<x-strux::empty-stat label="Active Tenants" sub="Counted once a trial link is redeemed." />'))
            ->toMatch('/<p class="[^"]*text-subtle[^"]*">Counted once a trial link is redeemed\.<\/p>/');
    });

    it('puts the slot on the supporting line, after sub', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::empty-stat label="Open Requests" value="128" sub="since 2026-10-01">
                <x-strux::badge tone="success" size="sm">+12%</x-strux::badge>
            </x-strux::empty-stat>
        BLADE);

        expect($html)->toContain('+12%')
            ->and(strpos($html, 'since 2026-10-01'))->toBeLessThan(strpos($html, '+12%'));
    });

    it('shows the slot without sub', function () {
        expect($this->render('<x-strux::empty-stat label="Open Requests"><span>trend</span></x-strux::empty-stat>'))
            ->toContain('<span>trend</span>');
    });

    it('draws the icon as a decorative tile', function () {
        expect($this->render('<x-strux::empty-stat label="Active Tenants" icon="phosphor-buildings" />'))
            ->toMatch('/<span class="[^"]*size-9\.5[^"]*" aria-hidden="true">\s*<svg/');
    });

    it('merges attributes onto the card', function () {
        expect($this->render('<x-strux::empty-stat label="Active Tenants" class="col-span-2" id="tenants-tile" wire:key="t" />'))
            ->toMatch('/<div[^>]*data-slot="card"[^>]*>/')
            ->toContain('id="tenants-tile"')
            ->toContain('wire:key="t"')
            ->toMatch('/class="[^"]*col-span-2/');
    });

    it('renders its docblock examples', function () {
        $examples = emptyStatDocExamples('empty-stat/index');

        expect($examples)->toHaveCount(3);
        foreach ($examples as $example) {
            expect($this->render($example))->toContain('data-slot="card"');
        }
    });
});
