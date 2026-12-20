<?php

use Illuminate\Support\Facades\Route;

/*
 * <x-strux::location-card> and its row: the card and its title, the three body states, the header actions and
 * footer, the row's named progress bar, and the docblock examples.
 */

$locationCardExamples = function (string $file): string {
    $source = (string) file_get_contents(__DIR__ . '/../../resources/views/components/location-card/' . $file . '.blade.php');
    preg_match('/\n    Examples\n(.*?)\n--\}\}/s', $source, $match);

    return implode("\n", array_filter(
        array_map(
            fn (string $line) => preg_replace('/\s+\/\/ .*$/', '', $line), // a note after an example
            explode("\n", $match[1] ?? ''),
        ),
        fn (string $line) => ! str_starts_with(ltrim($line), '//'),
    ));
};

describe('location-card', function () {
    it('is a small card titled "Location" by default, its title an h2', function () {
        $html = $this->render('<x-strux::location-card><x-strux::location-card.row label="Europe" :percent="100" value="41%" /></x-strux::location-card>');

        expect($html)
            ->toMatch('/data-slot="card"\s+data-size="sm"/')
            ->toMatch('/<h2 data-slot="card-title"\s*>\s*Location\s*<\/h2>/');
    });

    it('takes its title, and its heading level from the page body', function () {
        expect($this->render('<x-strux::location-card title="Tenants by Region" />'))->toMatch('/<h2 data-slot="card-title"\s*>\s*Tenants by Region/')
            ->and($this->render('<x-strux::page-body level="3"><x-strux::location-card /></x-strux::page-body>'))->toMatch('/<h3 data-slot="card-title"/');
    });

    it('lists the rows when there are any', function () {
        $html = $this->render('<x-strux::location-card><x-strux::location-card.row label="Europe" :percent="100" value="41%" /><x-strux::location-card.row label="Other" :percent="7" value="3%" /></x-strux::location-card>');

        expect($html)
            ->toMatch('/<ul class="[^"]*">\s*<li data-slot="location-card-row"/')
            ->toContain('Europe')->toContain('Other')
            ->not->toContain('Nothing to Show Yet');
    });

    it('shows the built-in empty state with its default copy when there are no rows', function () {
        $html = $this->render('<x-strux::location-card />');

        expect($html)
            ->toContain('Nothing to Show Yet')
            ->toContain('The breakdown appears once there is data for it.')
            ->not->toContain('<ul');
    });

    it('takes the empty state copy from its props', function () {
        expect($this->render('<x-strux::location-card empty-title="No Tenants Yet" empty-description="Tenants appear here once a customer redeems a trial link." />'))
            ->toContain('No Tenants Yet')
            ->toContain('Tenants appear here once a customer redeems a trial link.');
    });

    it('lets the empty slot replace the built-in empty state', function () {
        $html = $this->render('<x-strux::location-card><x-slot:empty><p class="my-empty">Nothing yet</p></x-slot:empty></x-strux::location-card>');

        expect($html)->toContain('<p class="my-empty">Nothing yet</p>')->not->toContain('Nothing to Show Yet');
    });

    it('puts the actions in the header, and only when given', function () {
        expect($this->render('<x-strux::location-card><x-slot:actions><button type="button">Menu</button></x-slot:actions></x-strux::location-card>'))
            ->toMatch('/<div data-slot="card-action"[^>]*>\s*<button type="button">Menu<\/button>/')
            ->and($this->render('<x-strux::location-card />'))->not->toContain('data-slot="card-action"');
    });

    it('puts the footer under a divider, and only when given', function () {
        expect($this->render('<x-strux::location-card><x-slot:footer><a href="/reports">View Full Report</a></x-slot:footer></x-strux::location-card>'))
            ->toMatch('/<div\s+data-slot="card-footer"\s+data-button-size="auto"\s+class="[^"]*border-t[^"]*"\s*>\s*<a href="\/reports">View Full Report<\/a>/')
            ->and($this->render('<x-strux::location-card />'))->not->toContain('data-slot="card-footer"');
    });

    it('merges attributes onto the card', function () {
        expect($this->render('<x-strux::location-card id="regions" class="h-full" />'))
            ->toMatch('/data-slot="card"[^>]*class="[^"]*\bh-full\b[^"]*"[^>]*id="regions"/');
    });
});

describe('location-card.row', function () {
    it('shows the label, a progress bar named by it, and the value', function () {
        $html = $this->render('<x-strux::location-card.row label="Europe" :percent="65" value="41%" />');

        expect($html)
            ->toMatch('/<li data-slot="location-card-row"/')
            ->toMatch('/<span[^>]*>Europe<\/span>/')
            ->toMatch('/aria-label="Europe"\s+role="progressbar"\s+aria-valuenow="65"\s+aria-valuemin="0"\s+aria-valuemax="100"/')
            ->toContain('width: 65%;')
            ->toMatch('/<span[^>]*tabular-nums[^>]*>41%<\/span>/');
    });

    it('clamps the percent to 0–100 and defaults it to 0', function (string $percent, int $expected) {
        expect($this->render('<x-strux::location-card.row label="x" ' . $percent . ' value="v" />'))
            ->toContain('aria-valuenow="' . $expected . '"');
    })->with([
        'over' => [':percent="140"', 100],
        'under' => [':percent="-5"', 0],
        'missing' => ['', 0],
        'string' => ['percent="42"', 42],
    ]);

    it('needs a label and a value', function (string $blade) {
        $this->render($blade);
    })->with([
        'label' => ['<x-strux::location-card.row value="1" />'],
        'value' => ['<x-strux::location-card.row label="x" />'],
    ])->throws(ErrorException::class);

    it('merges attributes onto the list item', function () {
        expect($this->render('<x-strux::location-card.row label="x" value="1" wire:key="r1" />'))->toMatch('/<li[^>]*wire:key="r1"/');
    });
});

it('renders the docblock examples', function (string $file, array $expect) use ($locationCardExamples) {
    Route::get('reports/regions', fn () => '')->name('reports.regions');
    Route::getRoutes()->refreshNameLookups();

    expect($this->render($locationCardExamples($file), ['placeholders' => range(1, 3)]))->toContain(...$expect);
})->with([
    'card' => ['index', ['Tenants by Region', 'North America', 'View Full Report', 'http://localhost/reports/regions', 'Share Report', 'Nothing to Show Yet', '—']],
    'row' => ['row', ['Europe', 'Asia Pacific', 'aria-valuenow="44"', '—']],
]);
