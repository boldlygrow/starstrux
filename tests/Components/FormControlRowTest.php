<?php

use Illuminate\Support\Str;

/*
 * <x-strux::form-control-row>: a boxed label and one compact control.
 */

$examples = fn (string $view): string => preg_replace('~^\s*//.*$~m', '', Str::after(
    Str::betweenFirst((string) file_get_contents(dirname(__DIR__, 2) . "/resources/views/components/{$view}.blade.php"), '{{--', '--}}'),
    "\n    Examples",
));

describe('form-control-row', function () use ($examples) {
    it('labels the control it points at, and keeps the control outside the label', function () {
        $html = $this->render('<x-strux::form-control-row label="Charge tax" for="taxable"><input type="checkbox" id="taxable"></x-strux::form-control-row>');

        expect($html)
            ->toMatch('/<label\s+for="taxable"\s+class="[^"]*font-medium text-foreground[^"]*">\s*<span>Charge tax<\/span>\s*<\/label>/')
            ->toMatch('/<\/label>\s*<div class="flex shrink-0 items-center">\s*<input type="checkbox" id="taxable">\s*<\/div>/');
    });

    it('reads the description out as part of the label', function () {
        $html = $this->render('<x-strux::form-control-row label="Charge tax" for="taxable" description="Adds tax at checkout."><input type="checkbox" id="taxable"></x-strux::form-control-row>');

        expect($html)->toMatch('/<label[^>]*>\s*<span>Charge tax<\/span>\s*<span class="text-xs font-normal text-subtle">Adds tax at checkout\.<\/span>\s*<\/label>/');
    });

    it('is plain text without a control id', function () {
        $html = $this->render('<x-strux::form-control-row label="Charge tax"><input type="checkbox" aria-label="Charge tax"></x-strux::form-control-row>');

        expect($html)->toMatch('/<p\s+class="[^"]*">\s*<span>Charge tax<\/span>/')->not->toContain('<label');
    });

    it('boxes the row and passes attributes to it', function () {
        expect($this->render('<x-strux::form-control-row label="On sale" class="mt-2" wire:key="sale">A</x-strux::form-control-row>'))
            ->toMatch('/^\s*<div class="[^"]*rounded-lg border border-base[^"]* mt-2" wire:key="sale">/');
    });

    it('needs a label', function () {
        expect(fn () => $this->render('<x-strux::form-control-row>A</x-strux::form-control-row>'))->toThrow(Exception::class);
    });

    it('renders its docblock examples', function () use ($examples) {
        $html = $this->render($examples('form-control-row/index'));

        expect($html)
            ->toMatch('/<label\s+for="switch-available"/')
            ->toContain('id="switch-available"')
            ->toMatch('/<label\s+for="switch-taxable"/')
            ->toContain('Adds tax to this product at checkout.');
    });
});
