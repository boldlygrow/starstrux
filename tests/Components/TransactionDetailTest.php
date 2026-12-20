<?php

use Illuminate\Support\Facades\Route;

/*
 * <x-strux::transaction-detail> and its parts: the two-sided card, the updates timeline, the detail sections and
 * their definition lists, and the docblock examples.
 */

$transactionDetailExamples = function (string $file): string {
    $source = (string) file_get_contents(__DIR__ . '/../../resources/views/components/transaction-detail/' . $file . '.blade.php');
    preg_match('/\n    Examples\n(.*?)\n--\}\}/s', $source, $match);

    return implode("\n", array_filter(
        explode("\n", $match[1] ?? ''),
        fn (string $line) => ! str_starts_with(ltrim($line), '//'),
    ));
};

// Every <dl> holds only <div>s, each with one <dt> then one <dd> (axe's definition-list and dlitem rules)
$definitionListsAreWellFormed = function (string $html): array {
    $dom = new DOMDocument();
    @$dom->loadHTML('<html><body>' . $html . '</body></html>');
    $problems = [];
    foreach ($dom->getElementsByTagName('dl') as $dl) {
        foreach ($dl->childNodes as $child) {
            if ($child instanceof DOMText && trim($child->textContent) === '') {
                continue;
            }
            if (! $child instanceof DOMElement || $child->tagName !== 'div') {
                $problems[] = 'dl child: ' . ($child instanceof DOMElement ? $child->tagName : trim($child->textContent));

                continue;
            }
            $tags = [];
            foreach ($child->childNodes as $cell) {
                if ($cell instanceof DOMElement) {
                    $tags[] = $cell->tagName;
                } elseif (trim($cell->textContent) !== '') {
                    $tags[] = '#text';
                }
            }
            if ($tags !== ['dt', 'dd']) {
                $problems[] = 'row: ' . implode(',', $tags);
            }
        }
    }

    return $problems;
};

$card = <<<'BLADE'
    <x-strux::transaction-detail id="trf" class="mt-4">
        <x-strux::transaction-detail.timeline>
            <x-strux::transaction-detail.update time="2026-10-13 18:49 UTC">Transfer created</x-strux::transaction-detail.update>
            <x-strux::transaction-detail.update time="2026-10-13 18:52 UTC" state="success" title="Payment Sent">Paid</x-strux::transaction-detail.update>
        </x-strux::transaction-detail.timeline>
        <x-strux::transaction-detail.details>
            <x-strux::transaction-detail.section heading="Transfer">
                <x-strux::transaction-detail.row label="Amount sent" value="100.00 USD" emphasize />
                <x-strux::transaction-detail.row label="Transfer fee" value="1.20 USD" />
            </x-strux::transaction-detail.section>
            <x-strux::transaction-detail.section heading="Recipient">
                <x-strux::transaction-detail.row label="Reference"><a href="/t/1">TRF-1</a></x-strux::transaction-detail.row>
            </x-strux::transaction-detail.section>
        </x-strux::transaction-detail.details>
    </x-strux::transaction-detail>
BLADE;

describe('transaction-detail', function () use ($card, $definitionListsAreWellFormed) {
    it('is a card with the two sides divided, side by side from md up, and takes attributes', function () use ($card) {
        $html = $this->render($card);

        preg_match('/<div data-slot="transaction-detail" class="([^"]*)"/', $html, $root);

        expect(explode(' ', $root[1]))->toContain('md:grid-cols-2', 'divide-y', 'md:divide-y-0', 'md:divide-x', 'rounded-xl', 'border', 'bg-base', 'mt-4')
            ->and($html)->toContain('id="trf"')
            ->and(strpos($html, 'Transfer created'))->toBeLessThan(strpos($html, 'Amount sent'));
    });

    it('keeps every definition list to dt/dd pairs in div rows', function () use ($card, $definitionListsAreWellFormed) {
        $html = $this->render($card);

        expect(substr_count($html, '<dl'))->toBe(2)
            ->and($definitionListsAreWellFormed($html))->toBe([]);
    });
});

describe('transaction-detail.timeline', function () {
    it('heads an ordered list of updates with "Updates" as an h2 by default', function () {
        $html = $this->render('<x-strux::transaction-detail.timeline><li>u</li></x-strux::transaction-detail.timeline>');

        expect($html)
            ->toMatch('/<h2 class="[^"]*">Updates<\/h2>/')
            ->toMatch('/<ol class="[^"]*">\s*<li>u<\/li>\s*<\/ol>/');
    });

    it('takes the heading and its element, and leaves the heading out when empty', function () {
        expect($this->render('<x-strux::transaction-detail.timeline heading="Refund" as="h3"><li>u</li></x-strux::transaction-detail.timeline>'))
            ->toMatch('/<h3 class="[^"]*">Refund<\/h3>/')
            ->and($this->render('<x-strux::transaction-detail.timeline heading=""><li>u</li></x-strux::transaction-detail.timeline>'))
            ->not->toContain('<h2')->not->toContain('Updates');
    });
});

describe('transaction-detail.update', function () {
    it('is a list item: decorative node, connector, then time, title and text in that order', function () {
        $html = $this->render('<x-strux::transaction-detail.update time="2026-10-13 18:52 UTC" title="Payment Sent">Paid to Northwind Labs</x-strux::transaction-detail.update>');

        expect($html)
            ->toMatch('/<li data-slot="transaction-detail-update" data-state="default" class="[^"]*\bgroup\/update\b/')
            ->toMatch('/<span class="[^"]*group-last\/update:hidden[^"]*" aria-hidden="true"><\/span>/')
            ->toMatch('/<span class="[^"]*rounded-full border[^"]*" aria-hidden="true">\s*<svg/')
            ->and(strpos($html, '2026-10-13 18:52 UTC'))->toBeLessThan(strpos($html, 'Payment Sent'))
            ->and(strpos($html, 'Payment Sent'))->toBeLessThan(strpos($html, 'Paid to Northwind Labs'));
    });

    it('uses a check by default and takes another icon', function () {
        $check = $this->render('<x-icon name="phosphor-check" />');
        $clock = $this->render('<x-icon name="phosphor-clock" />');
        $path = fn (string $svg) => preg_replace('/^.*?(<path[^>]*>).*$/s', '$1', $svg);

        expect($this->render('<x-strux::transaction-detail.update time="t">x</x-strux::transaction-detail.update>'))->toContain($path($check))
            ->and($this->render('<x-strux::transaction-detail.update time="t" icon="phosphor-clock">x</x-strux::transaction-detail.update>'))->toContain($path($clock));
    });

    it('fills the node in green for a success state', function () {
        $html = $this->render('<x-strux::transaction-detail.update time="t" state="success">x</x-strux::transaction-detail.update>');

        expect($html)->toContain('data-state="success"')->toContain('bg-emerald-600')
            ->and($this->render('<x-strux::transaction-detail.update time="t">x</x-strux::transaction-detail.update>'))->not->toContain('emerald');
    });

    it('leaves out the title and the text when they are empty', function () {
        $html = $this->render('<x-strux::transaction-detail.update time="2026-10-13 18:49 UTC" />');

        expect($html)->toContain('2026-10-13 18:49 UTC')->not->toContain('font-semibold')->not->toMatch('/<div>\s*<\/div>/');
    });

    it('needs a time', function () {
        $this->render('<x-strux::transaction-detail.update>x</x-strux::transaction-detail.update>');
    })->throws(ErrorException::class);
});

describe('transaction-detail.details', function () {
    it('divides its sections with dashed rules', function () {
        expect($this->render('<x-strux::transaction-detail.details><div>a</div><div>b</div></x-strux::transaction-detail.details>'))
            ->toMatch('/<div class="divide-y divide-dashed divide-base">\s*<div>a<\/div>/');
    });

    it('pins the actions to the top end corner, only when given', function () {
        expect($this->render('<x-strux::transaction-detail.details>s <x-slot:actions><button type="button" aria-label="Download Receipt">D</button></x-slot:actions></x-strux::transaction-detail.details>'))
            ->toMatch('/<div class="absolute end-3 top-3[^"]*">\s*<button type="button" aria-label="Download Receipt">/')
            ->and($this->render('<x-strux::transaction-detail.details>s</x-strux::transaction-detail.details>'))
            ->not->toContain('absolute');
    });
});

describe('transaction-detail.section', function () {
    it('heads a definition list, h2 by default or the element in as', function () {
        expect($this->render('<x-strux::transaction-detail.section heading="Transfer"><div><dt>a</dt><dd>b</dd></div></x-strux::transaction-detail.section>'))
            ->toMatch('/<h2 class="[^"]*">Transfer<\/h2>\s*<dl class="[^"]*">\s*<div><dt>a<\/dt>/')
            ->and($this->render('<x-strux::transaction-detail.section heading="Recipient" as="h3">x</x-strux::transaction-detail.section>'))
            ->toMatch('/<h3 class="[^"]*">Recipient<\/h3>/');
    });

    it('needs a heading', function () {
        $this->render('<x-strux::transaction-detail.section>x</x-strux::transaction-detail.section>');
    })->throws(ErrorException::class);
});

describe('transaction-detail.row', function () {
    it('is one dt/dd pair in a div', function () {
        expect($this->render('<x-strux::transaction-detail.row label="Transfer fee" value="1.20 USD" />'))
            ->toMatch('/<div data-slot="transaction-detail-row" class="[^"]*">\s*<dt class="[^"]*">Transfer fee<\/dt>\s*<dd class="[^"]*">\s*1\.20 USD\s*<\/dd>\s*<\/div>/');
    });

    it('sets an emphasized value in semibold', function () {
        expect($this->render('<x-strux::transaction-detail.row label="Amount sent" value="100.00 USD" emphasize />'))->toMatch('/<dd class="[^"]*\bfont-semibold\b/')
            ->and($this->render('<x-strux::transaction-detail.row label="Fee" value="1.20 USD" />'))->not->toContain('font-semibold');
    });

    it('uses the slot when value is empty, and the value when both are given', function () {
        expect($this->render('<x-strux::transaction-detail.row label="Reference"><a href="/t/1">TRF-1</a></x-strux::transaction-detail.row>'))->toContain('<a href="/t/1">TRF-1</a>')
            ->and($this->render('<x-strux::transaction-detail.row label="Reference" value="TRF-2"><a href="/t/1">TRF-1</a></x-strux::transaction-detail.row>'))->toContain('TRF-2')->not->toContain('TRF-1');
    });

    it('merges attributes onto the row', function () {
        expect($this->render('<x-strux::transaction-detail.row label="Fee" value="1" wire:key="fee" />'))->toMatch('/<div data-slot="transaction-detail-row"[^>]*wire:key="fee"/');
    });
});

it('renders the docblock examples', function (string $file, array $expect) use ($transactionDetailExamples, $definitionListsAreWellFormed) {
    Route::get('transfers/{transfer}', fn () => '')->name('transfers.show');
    Route::getRoutes()->refreshNameLookups();

    $html = $this->render($transactionDetailExamples($file), ['transfer' => 'TRF-80F3G87491']);

    expect($html)->toContain(...$expect)
        ->and($definitionListsAreWellFormed(preg_replace('/>\s*\.\.\.\s*</', '><', $html)))->toBe([]); // "..." stands for rows in the examples
})->with([
    'card' => ['index', ['Payment Sent', 'Northwind Labs', 'GB33 BUKB 2020 1555 5555 55', 'aria-label="Download Receipt"']],
    'timeline' => ['timeline', ['Updates', 'Refund Issued', '<h3']],
    'update' => ['update', ['Transfer created', 'Payment Sent', "Waiting for the recipient's bank"]],
    'details' => ['details', ['Amount sent', 'Harbour Bank', 'aria-label="Download Receipt"']],
    'section' => ['section', ['Transfer fee', 'billing@northwind.example']],
    'row' => ['row', ['NWLBGB2L', 'http://localhost/transfers/TRF-80F3G87491']],
]);
