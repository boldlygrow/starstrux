<?php

use Illuminate\Support\Str;

/*
 * <x-strux::recipient-detail> and its parts. Structure and contract only (tags, attributes, the classes that carry a
 * prop's effect), so restyling doesn't break these.
 */

$examples = function (string $view): string {
    $source = file_get_contents(dirname(__DIR__, 2) . "/resources/views/components/recipient-detail/{$view}.blade.php");
    preg_match('/\{\{--(.*?)--\}\}/s', $source, $doc);

    return Str::after($doc[1], "\n    Examples\n");
};

describe('recipient-detail', function () {
    it('stacks the header above the sections, attributes on the root', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::recipient-detail id="recipient" wire:key="r-1">
                <x-slot:header><div>Header</div></x-slot:header>
                <section>One</section>
                <section>Two</section>
            </x-strux::recipient-detail>
        BLADE);

        expect($html)
            ->toMatch('/^\s*<div data-slot="recipient-detail"[^>]*id="recipient"/')
            ->toContain('wire:key="r-1"')
            ->toMatch('/Header.*<div class="flex flex-col gap-4">\s*<section>One<\/section>\s*<section>Two<\/section>/s');
    });

    it('works without a header', function () {
        $html = $this->render('<x-strux::recipient-detail><p>Body</p></x-strux::recipient-detail>');

        expect($html)->toContain('<p>Body</p>')->not->toContain('Header');
    });
});

describe('recipient-detail.header', function () {
    it('renders the name as an h1 beside a decorative initials avatar', function () {
        $html = $this->render('<x-strux::recipient-detail.header name="Isabella Cruz" initials="ic" />');

        expect($html)
            ->toContain('data-slot="recipient-detail-header"')
            ->toMatch('/<h1[^>]*>Isabella Cruz<\/h1>/')
            ->toContain('size-14')
            ->toContain('rounded-full')
            ->toContain('uppercase')
            ->toMatch('/<span class="relative[^"]*"\s+aria-hidden="true">/')
            ->toContain('ic')
            ->not->toContain('aria-label');
    });

    it('gives a photo its alt text, the name by default', function () {
        $byName = $this->render('<x-strux::recipient-detail.header name="Costa Quinn" avatar="/costa.jpg" />');
        $given = $this->render('<x-strux::recipient-detail.header name="Costa Quinn" avatar="/costa.jpg" alt="Costa at the office" />');

        expect($byName)->toContain('src="/costa.jpg" alt="Costa Quinn"')->not->toContain('aria-hidden')
            ->and($given)->toContain('alt="Costa at the office"');
    });

    it('keeps the corner mark readable', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::recipient-detail.header name="Costa Quinn" initials="CQ">
                <x-slot:badge><img src="/bank.svg" alt="Northwind Bank"></x-slot:badge>
            </x-strux::recipient-detail.header>
        BLADE);

        expect($html)
            ->toContain('<img src="/bank.svg" alt="Northwind Bank">')
            ->toContain('-bottom-1 -end-1')
            ->not->toContain('aria-hidden="true"')
            ->not->toContain('aria-label');
    });

    it('takes a heading tag and renders the actions', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::recipient-detail.header name="Isabella Cruz" as="h2" class="mb-2">
                <x-slot:actions><button type="button">Send Money</button></x-slot:actions>
            </x-strux::recipient-detail.header>
        BLADE);

        expect($html)
            ->toMatch('/<h2[^>]*>Isabella Cruz<\/h2>/')
            ->not->toContain('<h1')
            ->toContain('mb-2')
            ->toMatch('/<div class="flex flex-wrap items-center gap-2">\s*<button type="button">Send Money<\/button>/');
    });

    it('needs a name', function () {
        $this->render('<x-strux::recipient-detail.header />');
    })->throws(Exception::class);
});

describe('recipient-detail.section', function () {
    it('is a small card section labelled by its h2 title', function () {
        $html = $this->render('<x-strux::recipient-detail.section title="Account Details"><p>Body</p></x-strux::recipient-detail.section>');

        expect($html)
            ->toMatch('/<section\s+data-slot="card"\s+data-size="sm"[^>]*aria-labelledby="recipient-section-account-details"/')
            ->toContain('data-slot="card-header"')
            ->toContain('border-b')
            ->toMatch('/<h2 data-slot="card-title" id="recipient-section-account-details">\s*Account Details\s*<\/h2>/')
            ->toMatch('/data-slot="card-content"\s+class="[^"]*"\s*>\s*<p>Body<\/p>/')
            ->not->toContain('-my-2');
    });

    it('takes a heading tag, and the title id from an id passed in', function () {
        $html = $this->render('<x-strux::recipient-detail.section id="settings" title="Account Settings" as="h3" />');

        expect($html)
            ->toContain('id="settings"')
            ->toContain('aria-labelledby="settings-title"')
            ->toMatch('/<h3 data-slot="card-title" id="settings-title">/');
    });

    it('derives the same title id on every render', function () {
        $one = $this->render('<x-strux::recipient-detail.section title="Transactions" />');
        $two = $this->render('<x-strux::recipient-detail.section title="Transactions" />');

        expect($one)->toBe($two)->toContain('id="recipient-section-transactions"');
    });

    it('tightens the body around padded rows when flush', function () {
        $html = $this->render('<x-strux::recipient-detail.section title="Transactions" flush>Rows</x-strux::recipient-detail.section>');

        expect($html)->toMatch('/data-slot="card-content"\s+class="[^"]*-my-2/');
    });

    it('needs a title', function () {
        $this->render('<x-strux::recipient-detail.section>Body</x-strux::recipient-detail.section>');
    })->throws(Exception::class);
});

describe('recipient-detail.detail-list', function () {
    it('is a dl laid out in two columns from sm', function () {
        $html = $this->render('<x-strux::recipient-detail.detail-list class="max-w-md">Rows</x-strux::recipient-detail.detail-list>');

        expect($html)->toMatch('/<dl data-slot="recipient-detail-list" class="[^"]*sm:grid-cols-\[[^"]*max-w-md"/');
    });
});

describe('recipient-detail.detail-row', function () {
    it('renders a dt and dd pair on the list subgrid', function () {
        $html = $this->render('<x-strux::recipient-detail.detail-row label="Account Type" value="Personal" />');

        expect($html)
            ->toMatch('/<div data-slot="recipient-detail-row" class="[^"]*sm:grid-cols-subgrid/')
            ->toMatch('/<dt[^>]*>Account Type<\/dt>/')
            ->toMatch('/<dd[^>]*>Personal<\/dd>/');
    });

    it('takes a rich value from the slot when value is empty', function () {
        $html = $this->render('<x-strux::recipient-detail.detail-row label="Email"><a href="mailto:a@example.com">a@example.com</a></x-strux::recipient-detail.detail-row>');

        expect($html)->toMatch('/<dd[^>]*><a href="mailto:a@example.com">a@example.com<\/a><\/dd>/');
    });

    it('escapes the value', function () {
        $html = $this->render('<x-strux::recipient-detail.detail-row label="Note" value="<b>x</b>" />');

        expect($html)->toContain('&lt;b&gt;x&lt;/b&gt;')->not->toContain('<b>x</b>');
    });

    it('needs a label', function () {
        $this->render('<x-strux::recipient-detail.detail-row value="x" />');
    })->throws(Exception::class);
});

it('renders the docblock examples', function (string $view, array $expected) use ($examples) {
    $html = $this->render($examples($view));

    foreach ($expected as $text) {
        expect($html)->toContain($text);
    }
})->with([
    'index' => ['index', ['<h1', 'Send Money', 'aria-labelledby="recipient-section-account-details"', 'GB29 NWBK 6016 1331 9268 19', 'Trusted Recipient', 'Recent Transactions']],
    'header' => ['header', ['Isabella Cruz', 'Request Money', 'alt="Costa Quinn"', 'alt="Northwind Bank"']],
    'section' => ['section', ['isabella.cruz@example.com', 'aria-labelledby="recipient-section-transactions"', '-my-2']],
    'detail-list' => ['detail-list', ['Account Holder', 'max-w-md', 'GB29 NWBK']],
    'detail-row' => ['detail-row', ['<dl', 'Personal', 'href="mailto:isabella.cruz@example.com"']],
]);
