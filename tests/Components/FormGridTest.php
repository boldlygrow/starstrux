<?php

use Illuminate\Support\Str;

/*
 * <x-strux::form-grid>: fields side by side, one column on a phone.
 */

$examples = fn (string $view): string => preg_replace('~^\s*//.*$~m', '', Str::after(
    Str::betweenFirst((string) file_get_contents(dirname(__DIR__, 2) . "/resources/views/components/{$view}.blade.php"), '{{--', '--}}'),
    "\n    Examples",
));

describe('form-grid', function () use ($examples) {
    it('is one column, in a container, and two from 32rem of form by default', function () {
        expect($this->render('<x-strux::form-grid><p>A</p><p>B</p></x-strux::form-grid>'))
            ->toMatch('/^\s*<div data-slot="form-grid" class="@container">\s*<div class="grid grid-cols-1 gap-3 @lg:gap-5 @lg:grid-cols-2">\s*<p>A<\/p><p>B<\/p>\s*<\/div>\s*<\/div>/');
    });

    it('follows the form\'s width up to its column count', function (int $cols, string $class) {
        expect($this->render("<x-strux::form-grid :cols=\"{$cols}\">A</x-strux::form-grid>"))->toContain($class);
    })->with([
        [3, '@lg:grid-cols-2 @3xl:grid-cols-3"'],
        [4, '@lg:grid-cols-2 @3xl:grid-cols-3 @5xl:grid-cols-4"'],
    ]);

    it('stays one column with cols 1, and ignores the old breakpoints', function () {
        expect($this->render('<x-strux::form-grid :cols="1" from="md">A</x-strux::form-grid>'))
            ->toContain('class="grid grid-cols-1 gap-3"')->not->toContain('md:')->not->toContain('@lg:');
    });

    it('falls back to two columns for values it doesn\'t know', function () {
        expect($this->render('<x-strux::form-grid :cols="7" from="xl">A</x-strux::form-grid>'))
            ->toContain('@lg:grid-cols-2"')
            ->not->toContain('grid-cols-7')
            ->not->toContain('xl:');
    });

    it('passes attributes to the grid', function () {
        expect($this->render('<x-strux::form-grid class="mt-4" data-test="grid">A</x-strux::form-grid>'))
            ->toMatch('/<div class="grid[^"]* mt-4" data-test="grid">/');
    });

    it('spans a field across columns only when the grid has them', function (string $cols, string $class) {
        expect($this->render("<x-strux::form-grid.span cols=\"{$cols}\">A</x-strux::form-grid.span>"))
            ->toContain("<div data-slot=\"form-grid-span\" class=\"min-w-0 {$class}\">");
    })->with([
        ['2', '@lg:col-span-2'],
        ['3', '@lg:col-span-2 @3xl:col-span-3'],
        ['full', 'col-span-full'],
    ]);

    it('renders its docblock examples, every field labelled', function () use ($examples) {
        $html = $this->render($examples('form-grid/index'));

        expect($html)
            ->toMatch('/<label\s+data-slot="field-label"\s+for="input-street"/')
            ->toMatch('/<label\s+data-slot="field-label"\s+for="input-zip"/')
            ->toContain('id="input-street"')
            ->toContain('@3xl:grid-cols-3')
            ->toMatch('/data-slot="form-grid-span" class="min-w-0 @lg:col-span-2">\s*<div[^>]*data-slot="field"/');
    });
});
