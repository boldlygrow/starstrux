<?php

/*
 * <x-strux::marketshare-card> and its legend: the chart mount point passed through untouched (the app's renderer
 * finds it by id and data attributes), the empty-state fallbacks, the slots, and the docblock examples.
 */

if (! function_exists('marketshareCardExamples')) {
    function marketshareCardExamples(string $file): string
    {
        $source = file_get_contents(__DIR__ . '/../../resources/views/components/marketshare-card/' . $file);
        preg_match('/\{\{--(.*?)--\}\}/s', $source, $doc);
        $examples = substr($doc[1], strpos($doc[1], 'Examples') + strlen('Examples'));

        return collect(explode("\n", $examples))->reject(fn ($line) => str_starts_with(trim($line), '//'))->implode("\n");
    }
}

describe('marketshare-card', function () {
    it('renders a card titled Market Share by default, with the built-in empty state', function () {
        $html = $this->render('<x-strux::marketshare-card />');

        expect($html)
            ->toContain('data-slot="card"')
            ->toMatch('/<h2 data-slot="card-title"\s*>\s*Market Share\s*<\/h2>/')
            ->toContain('Nothing to Show Yet')
            ->toContain('The breakdown appears once there is data for it.')
            ->not->toContain('<ul')
            ->not->toContain('data-slot="card-footer"')
            ->not->toContain('data-slot="card-action"');
    });

    it('hands the chart mount point to the page untouched, with no script or chart config of its own', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::marketshare-card title="Tenants by Plan">
                <div id="hs-market-share-donut-chart" data-series="[52,31,17]" data-hs-chart="donut"></div>
            </x-strux::marketshare-card>
        BLADE);

        expect($html)
            ->toMatch('/<h2 data-slot="card-title"\s*>\s*Tenants by Plan\s*<\/h2>/')
            ->toMatch('/<div class="w-full flex-1">\s*<div id="hs-market-share-donut-chart" data-series="\[52,31,17\]" data-hs-chart="donut"><\/div>/')
            ->not->toContain('Nothing to Show Yet')
            ->not->toContain('<script');
    });

    it('takes the empty state text from props, or the empty slot instead', function () {
        $props = $this->render('<x-strux::marketshare-card empty-title="No Plan Data" empty-description="Plans appear after the first trial." />');
        $slot = $this->render('<x-strux::marketshare-card><x-slot:empty><p>Custom empty</p></x-slot:empty></x-strux::marketshare-card>');

        expect($props)->toContain('No Plan Data')->toContain('Plans appear after the first trial.')
            ->and($slot)->toContain('<p>Custom empty</p>')->not->toContain('The breakdown appears once');
    });

    it('renders the legend as a list, the actions in the header and the footer under a line', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::marketshare-card>
                <div id="chart"></div>
                <x-slot:actions><button type="button">Export</button></x-slot:actions>
                <x-slot:legend>
                    <x-strux::marketshare-card.legend-item>Scale</x-strux::marketshare-card.legend-item>
                </x-slot:legend>
                <x-slot:footer><a href="/reports">View Full Report</a></x-slot:footer>
            </x-strux::marketshare-card>
        BLADE);

        expect($html)
            ->toMatch('/<div data-slot="card-action" data-button-size="sm" class="[^"]*">\s*<button type="button">Export<\/button>/')
            ->toMatch('/<ul role="list"[^>]*>\s*<li[^>]*>/')
            ->toMatch('/data-slot="card-footer"\s+data-button-size="auto"\s+class="[^"]*border-t[^"]*"[^>]*>\s*<a href="\/reports">View Full Report<\/a>/');
    });

    it('passes extra attributes to the card', function () {
        expect($this->render('<x-strux::marketshare-card class="h-full" data-test="share" />'))
            ->toMatch('/data-slot="card"[^>]*class="[^"]*h-full/')
            ->toContain('data-test="share"');
    });
});

describe('marketshare-card.legend-item', function () {
    it('maps each colour to its chart token, primary by default and for anything unknown', function (string $color, string $class) {
        $html = $this->render('<x-strux::marketshare-card.legend-item :color="$color">Series</x-strux::marketshare-card.legend-item>', ['color' => $color]);

        expect($html)->toMatch('/<span class="size-2.5 shrink-0 rounded-full ' . preg_quote($class, '/') . '" aria-hidden="true"><\/span>\s*Series/');
    })->with([
        ['primary', 'bg-chart-primary'],
        ['1', 'bg-chart-1'],
        ['6', 'bg-chart-6'],
        ['10', 'bg-chart-10'],
        ['purple', 'bg-chart-primary'],
    ]);

    it('renders a list item with the series name and the caller attributes', function () {
        $html = $this->render('<x-strux::marketshare-card.legend-item data-series="0">Scale</x-strux::marketshare-card.legend-item>');

        expect($html)->toMatch('/<li class="[^"]*" data-series="0">/')->toContain('bg-chart-primary')->toContain('Scale');
    });

    it('accepts the colour as an integer', function () {
        expect($this->render('<x-strux::marketshare-card.legend-item :color="3">C</x-strux::marketshare-card.legend-item>'))->toContain('bg-chart-3');
    });
});

it('renders the docblock examples', function (string $file) {
    expect($this->render(marketshareCardExamples($file)))->not->toBeEmpty();
})->with(['index.blade.php', 'legend-item.blade.php']);
