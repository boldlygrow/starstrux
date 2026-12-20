<?php

use Illuminate\Support\Facades\Route;

/*
 * <x-strux::detail-layout> and its parts: the two-column grid and its options, the panel (a card), sections, link
 * rows, meta lines and addresses, and the docblock examples.
 */

$detailLayoutExamples = function (string $file): string {
    $source = (string) file_get_contents(__DIR__ . '/../../resources/views/components/detail-layout/' . $file . '.blade.php');
    preg_match('/\n    Examples\n(.*?)\n--\}\}/s', $source, $match);

    return implode("\n", array_filter(
        explode("\n", $match[1] ?? ''),
        fn (string $line) => ! str_starts_with(ltrim($line), '//'),
    ));
};

describe('detail-layout', function () {
    $layout = '<x-strux::detail-layout %s>Main<x-slot:aside>Side</x-slot:aside></x-strux::detail-layout>';

    it('puts the main content in the wide column and the aside in a sticky side column on the end', function () use ($layout) {
        $html = $this->render(sprintf($layout, ''));

        expect($html)
            ->toMatch('/<div\s+data-slot="detail-layout"\s+class="[^"]*lg:grid-cols-\[minmax\(0,2fr\)_minmax\(0,1fr\)\]/')
            ->toMatch('/<aside\s+class="[^"]*lg:sticky[^"]*"\s*>\s*Side\s*<\/aside>/')
            ->not->toContain('lg:order-first')
            ->not->toContain('aria-label')
            ->and(strpos($html, 'Main'))->toBeLessThan(strpos($html, 'Side'));
    });

    it('moves the side column to the start from lg up, keeping it after the main content in the source', function () use ($layout) {
        $html = $this->render(sprintf($layout, 'side="start"'));

        expect($html)
            ->toContain('lg:grid-cols-[minmax(0,1fr)_minmax(0,2fr)]')
            ->toMatch('/<aside\s+class="[^"]*lg:order-first/')
            ->and(strpos($html, 'Main'))->toBeLessThan(strpos($html, 'Side'));
    });

    it('stops the side column sticking with :sticky="false"', function () use ($layout) {
        expect($this->render(sprintf($layout, ':sticky="false"')))->not->toContain('lg:sticky');
    });

    it('names the aside landmark with asideLabel', function () use ($layout) {
        expect($this->render(sprintf($layout, 'aside-label="Customer"')))->toMatch('/<aside\s+aria-label="Customer"/');
    });

    it('merges attributes onto the grid', function () use ($layout) {
        expect($this->render(sprintf($layout, 'id="order" class="mt-4"')))
            ->toMatch('/<div\s+data-slot="detail-layout"\s+class="[^"]*\bmt-4\b[^"]*"\s+id="order"/');
    });
});

describe('detail-layout.panel', function () {
    it('is a small card with a divided title bar, the title an h2 by default', function () {
        $html = $this->render('<x-strux::detail-layout.panel title="Customer">Body</x-strux::detail-layout.panel>');

        expect($html)
            ->toMatch('/data-slot="card"\s+data-size="sm"/')
            ->toMatch('/<div\s+data-slot="card-header"[^>]*class="[^"]*border-b/')
            ->toMatch('/<h2 data-slot="card-title"\s*>\s*Customer\s*<\/h2>/')
            ->toContain('Body');
    });

    it('takes the heading element from as, and refuses anything else', function (string $as, string $tag) {
        expect($this->render('<x-strux::detail-layout.panel title="Customer" as="' . $as . '">x</x-strux::detail-layout.panel>'))
            ->toMatch('/<' . $tag . ' data-slot="card-title"/');
    })->with([
        'h3' => ['h3', 'h3'],
        'h4' => ['h4', 'h4'],
        'div' => ['div', 'div'],
        'not a heading' => ['span', 'h2'],
    ]);

    it('puts the actions at the end of the title bar', function () {
        $html = $this->render('<x-strux::detail-layout.panel title="History">x <x-slot:actions><button type="button">Filter</button></x-slot:actions></x-strux::detail-layout.panel>');

        expect($html)->toMatch('/<div data-slot="card-action"[^>]*>\s*<button type="button">Filter<\/button>/');
    });

    it('draws the title bar for actions alone, and leaves it out with neither', function () {
        expect($this->render('<x-strux::detail-layout.panel>x <x-slot:actions><button>A</button></x-slot:actions></x-strux::detail-layout.panel>'))
            ->toContain('data-slot="card-header"')
            ->not->toContain('data-slot="card-title"')
            ->and($this->render('<x-strux::detail-layout.panel>x</x-strux::detail-layout.panel>'))
            ->not->toContain('data-slot="card-header"');
    });

    it('drops the body\'s side padding when flush', function () {
        $padded = $this->render('<x-strux::detail-layout.panel>x</x-strux::detail-layout.panel>');
        $flush = $this->render('<x-strux::detail-layout.panel flush>x</x-strux::detail-layout.panel>');

        expect($padded)->toMatch('/data-slot="card-content"\s+class="[^"]*\bpx-6\b/')
            ->and($flush)->not->toMatch('/data-slot="card-content"\s+class="[^"]*\bpx-6\b/');
    });

    it('merges attributes onto the card', function () {
        expect($this->render('<x-strux::detail-layout.panel id="p1" class="extra" wire:key="p">x</x-strux::detail-layout.panel>'))
            ->toMatch('/data-slot="card"[^>]*class="[^"]*\bextra\b[^"]*"[^>]*id="p1"[^>]*wire:key="p"/');
    });
});

describe('detail-layout.section', function () {
    it('heads the section with an h3 label and its action', function () {
        $html = $this->render('<x-strux::detail-layout.section title="Contact">Body <x-slot:action><a href="/edit">Edit</a></x-slot:action></x-strux::detail-layout.section>');

        expect($html)
            ->toMatch('/<h3 class="eyebrow text-xs">Contact<\/h3>/')
            ->toMatch('/<div class="[^"]*shrink-0[^"]*">\s*<a href="\/edit">Edit<\/a>/')
            ->toContain('Body');
    });

    it('takes the label element from as, and refuses anything else', function (string $as, string $tag) {
        expect($this->render('<x-strux::detail-layout.section title="Contact" as="' . $as . '">x</x-strux::detail-layout.section>'))
            ->toMatch('/<' . $tag . ' class="eyebrow text-xs">Contact/');
    })->with([
        'h4' => ['h4', 'h4'],
        'div' => ['div', 'div'],
        'not allowed' => ['h2', 'h3'],
    ]);

    it('has no heading row without a title or an action', function () {
        expect($this->render('<x-strux::detail-layout.section>Body</x-strux::detail-layout.section>'))
            ->not->toContain('eyebrow')
            ->not->toContain('min-h-5');
    });

    it('separates itself from the section before it, more closely when tight', function () {
        $html = $this->render('<x-strux::detail-layout.section>x</x-strux::detail-layout.section>');
        $tight = $this->render('<x-strux::detail-layout.section tight>x</x-strux::detail-layout.section>');

        expect($html)->toContain('not-first:border-t')->toContain('not-first:pt-4')
            ->and($tight)->toContain('not-first:border-t')->toContain('not-first:pt-2')->not->toContain('not-first:pt-4');
    });
});

describe('detail-layout.row', function () {
    it('is a link with a decorative icon tile and caret', function () {
        $html = $this->render('<x-strux::detail-layout.row href="/orders" icon="phosphor-basket">7 Orders</x-strux::detail-layout.row>');

        expect($html)
            ->toMatch('/<a href="\/orders" data-slot="detail-layout-row"/')
            ->toContain('focus-visible:outline-control')
            ->toMatch('/<span class="[^"]*size-9\.5[^"]*" aria-hidden="true">\s*<svg/')
            ->toMatch('/<svg aria-hidden="true" class="[^"]*\bsize-4\b/')
            ->toContain('7 Orders');
    });

    it('drops the caret with :chevron="false"', function () {
        expect(substr_count($this->render('<x-strux::detail-layout.row href="/x" icon="phosphor-basket" :chevron="false">x</x-strux::detail-layout.row>'), '<svg'))->toBe(1);
    });

    it('lets the media slot replace the icon', function () {
        $html = $this->render('<x-strux::detail-layout.row href="/x" icon="phosphor-basket">Dana Ruiz <x-slot:media><span class="my-avatar">DR</span></x-slot:media></x-strux::detail-layout.row>');

        expect($html)->toContain('<span class="my-avatar">DR</span>')->not->toContain('size-9.5');
    });

    it('passes attributes such as wire:navigate to the link', function () {
        expect($this->render('<x-strux::detail-layout.row href="/x" wire:navigate>x</x-strux::detail-layout.row>'))->toMatch('/<a[^>]*wire:navigate/');
    });

    it('needs an href', function () {
        $this->render('<x-strux::detail-layout.row>x</x-strux::detail-layout.row>');
    })->throws(ErrorException::class);
});

describe('detail-layout.meta', function () {
    it('reads the label to screen readers before the value, beside a decorative icon', function () {
        $html = $this->render('<x-strux::detail-layout.meta icon="phosphor-envelope-simple" label="Email">dana@northwind.example</x-strux::detail-layout.meta>');

        expect($html)
            ->toMatch('/<span class="[^"]*" aria-hidden="true">\s*<svg/')
            ->toMatch('/<span class="sr-only">Email <\/span>\s*dana@northwind\.example/');
    });

    it('renders just the value without an icon or a label', function () {
        expect($this->render('<x-strux::detail-layout.meta>Visa ending 7887</x-strux::detail-layout.meta>'))
            ->toContain('Visa ending 7887')->not->toContain('<svg')->not->toContain('sr-only');
    });
});

describe('detail-layout.address', function () {
    it('is an upright <address> that takes attributes', function () {
        expect($this->render('<x-strux::detail-layout.address class="max-w-xs">12 Harbour Street<br>Leith</x-strux::detail-layout.address>'))
            ->toMatch('/<address data-slot="detail-layout-address" class="[^"]*\bnot-italic\b[^"]*\bmax-w-xs\b[^"]*">\s*12 Harbour Street<br>Leith\s*<\/address>/');
    });
});

it('renders the docblock examples', function (string $file, array $expect) use ($detailLayoutExamples) {
    foreach (['customers.show', 'customers.edit', 'orders.index', 'orders.shipping.edit', 'invoices.show'] as $name) {
        Route::get(str_replace('.', '/', $name) . '/{record?}', fn () => '')->name($name);
    }
    Route::getRoutes()->refreshNameLookups();

    $html = $this->render($detailLayoutExamples($file), [
        'customer' => 42,
        'order' => 32543,
        'invoice' => 9,
    ]);

    expect($html)->toContain(...$expect);
})->with([
    'layout' => ['index', ['aria-label="Customer"', 'Order 32543', 'Dana Ruiz', 'dana.ruiz@northwind.example', 'http://localhost/customers/edit/42', 'Filters']],
    'panel' => ['panel', ['Billing Address', 'Show Comments', 'History']],
    'section' => ['section', ['7 Orders', 'Shipping Address', 'Leith, EH6 6QB', 'http://localhost/orders/shipping/edit/32543']],
    'row' => ['row', ['Dana Ruiz', '7 Orders', 'Latest Invoice', 'http://localhost/invoices/show/9']],
    'meta' => ['meta', ['dana.ruiz@northwind.example', '+44 20 7946 0958', 'Visa ending 7887']],
    'address' => ['address', ['12 Harbour Street', 'San Francisco, CA 94111']],
]);
