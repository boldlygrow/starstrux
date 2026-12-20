<?php

use Illuminate\Support\Str;

/*
 * <x-strux::form-repeater>: rows of fields, from the server or added and removed in the browser (struxRepeater).
 */

$examples = fn (string $view): string => preg_replace('~^\s*//.*$~m', '', Str::after(
    Str::betweenFirst((string) file_get_contents(dirname(__DIR__, 2) . "/resources/views/components/{$view}.blade.php"), '{{--', '--}}'),
    "\n    Examples",
));

describe('form-repeater', function () use ($examples) {
    it('is a struxRepeater named by its id, with the list of rows it adds to', function () {
        $html = $this->render('<x-strux::form-repeater id="variants"><p>Rows</p></x-strux::form-repeater>');

        expect($html)
            ->toMatch('/^<div x-data="struxRepeater" data-repeater="variants" x-on:strux-repeater-add\.window="repeaterAdd" class="flex flex-col gap-2">/')
            ->toMatch('/<div id="variants-wrapper" data-repeater-rows class="[^"]*">\s*<p>Rows<\/p>\s*<\/div>/')
            ->toContain("window.Alpine.data('struxRepeater'")
            ->not->toContain('aria-hidden');
    });

    it('shows the column headings from md up, hidden from screen readers', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::form-repeater id="variants">
                <x-slot:head><x-strux::form-repeater.heading :span="6">Size</x-strux::form-repeater.heading></x-slot:head>
                <p>Rows</p>
            </x-strux::form-repeater>
        BLADE);

        expect($html)->toMatch('/<div aria-hidden="true" class="hidden[^"]*md:grid md:grid-cols-12">\s*<div class="col-span-6[^"]*">\s*Size/');
    });

    it('sets the grid of the headings and the rows from cols', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::form-repeater id="opts" :cols="6">
                <x-slot:head><x-strux::form-repeater.heading :span="5">Option</x-strux::form-repeater.heading></x-slot:head>
                <x-strux::form-repeater.row><x-strux::form-repeater.cell :span="5">A</x-strux::form-repeater.cell></x-strux::form-repeater.row>
            </x-strux::form-repeater>
        BLADE);

        expect(substr_count($html, 'md:grid-cols-6'))->toBe(2)->and($html)->not->toContain('md:grid-cols-12');
    });

    it('passes attributes to the repeater', function () {
        expect($this->render('<x-strux::form-repeater id="v" class="mt-2" wire:key="v">A</x-strux::form-repeater>'))
            ->toMatch('/^\s*<div x-data="struxRepeater"[^>]*class="flex flex-col gap-2 mt-2" wire:key="v">/');
    });

    it('renders its docblock examples', function () use ($examples) {
        $html = $this->render($examples('form-repeater/index'));

        expect($html)
            ->toContain('id="variants-wrapper"')
            ->toMatch('/<template\s+id="variants-template"\s+data-repeater-template>/')
            ->toMatch('/<label\s+for="variant-size-__index__"/')
            ->toContain('id="variant-size-__index__"')
            ->toMatch('/<label\s+for="variant-size-1"/')
            ->toContain('id="variant-size-1"')
            ->toContain('x-on:click="repeaterRemoveRow"')
            ->toContain('data-repeater-target="options" data-limit="10"')
            ->toContain('id="options-template"')
            ->toMatch('/<label for="option-1"/')
            ->not->toContain('id="input-sizes[]"');
    });
});

describe('form-repeater.row', function () use ($examples) {
    it('puts the template row in a <template>, which never shows or submits', function () {
        $html = $this->render('<x-strux::form-repeater id="variants"><x-strux::form-repeater.row template>A</x-strux::form-repeater.row></x-strux::form-repeater>');

        expect($html)->toMatch('/<template\s+id="variants-template"\s+data-repeater-template>\s*<div\s+data-repeater-row\s+class="grid grid-cols-2[^"]*"\s*>\s*A\s*<\/div>\s*<\/template>/')
            ->not->toContain('ignore-for-count');
    });

    it('leaves other rows visible and without an id', function () {
        $html = $this->render('<x-strux::form-repeater id="variants"><x-strux::form-repeater.row>A</x-strux::form-repeater.row></x-strux::form-repeater>');

        expect($html)
            ->toMatch('/<div\s+data-repeater-row\s+class="grid grid-cols-2[^"]*md:grid-cols-12[^"]*"\s*>\s*A/')
            ->not->toContain('id="variants-template"')
            ->not->toMatch('/<template\s/');
    });

    it('rules rows apart on a phone only', function () {
        expect($this->render('<x-strux::form-repeater id="v"><x-strux::form-repeater.row>A</x-strux::form-repeater.row></x-strux::form-repeater>'))
            ->toContain('max-md:not-last:border-b max-md:not-last:border-subtle max-md:not-last:pb-5');
    });

    it('puts a template row outside a repeater in a <template> without an id', function () {
        expect($this->render('<x-strux::form-repeater.row template>A</x-strux::form-repeater.row>'))
            ->toMatch('/^\s*<template\s+data-repeater-template>/')
            ->not->toContain('id=');
    });

    it('passes attributes to the row', function () {
        expect($this->render('<x-strux::form-repeater id="v"><x-strux::form-repeater.row wire:key="row-1">A</x-strux::form-repeater.row></x-strux::form-repeater>'))
            ->toContain('wire:key="row-1"');
    });

    it('renders its docblock examples', function () use ($examples) {
        expect(substr_count($this->render($examples('form-repeater/row')), 'grid grid-cols-2'))->toBe(2);
    });
});

describe('form-repeater.cell', function () use ($examples) {
    it('labels the control it points at, the label hidden from md up', function () {
        $html = $this->render('<x-strux::form-repeater.cell :span="3" label="Price" for="price-1"><input id="price-1"></x-strux::form-repeater.cell>');

        expect($html)
            ->toMatch('/^\s*<div class="col-span-1 md:col-span-3">/')
            ->toMatch('/<label for="price-1" class="[^"]*md:sr-only">Price<\/label>\s*<input id="price-1">/');
    });

    it('wraps the control in its label without an id, so copied rows stay named', function () {
        $html = $this->render('<x-strux::form-repeater.cell label="Price"><input name="prices[]"></x-strux::form-repeater.cell>');

        expect($html)->toMatch('/<label class="flex flex-col gap-1\.5">\s*<span class="[^"]*md:sr-only">Price<\/span>\s*<input name="prices\[\]">\s*<\/label>/');
    });

    it('is just the control without a label', function () {
        expect($this->render('<x-strux::form-repeater.cell><input name="x" aria-label="X"></x-strux::form-repeater.cell>'))
            ->not->toContain('<label');
    });

    it('takes the whole row on a phone when full', function () {
        expect($this->render('<x-strux::form-repeater.cell :span="12" full>A</x-strux::form-repeater.cell>'))
            ->toMatch('/<div class="col-span-full md:col-span-12">/');
    });

    it('falls back to one column for a span it doesn\'t know', function () {
        expect($this->render('<x-strux::form-repeater.cell :span="20">A</x-strux::form-repeater.cell>'))->toContain('md:col-span-1');
    });

    it('renders its docblock examples', function () use ($examples) {
        $html = $this->render($examples('form-repeater/cell'));

        expect($html)->toMatch('/<label for="variant-size-1"/')->toMatch('/<label class="flex flex-col gap-1\.5">\s*<span[^>]*>Price<\/span>/');
    });
});

describe('form-repeater.heading', function () use ($examples) {
    it('spans its columns', function () {
        expect($this->render('<x-strux::form-repeater.heading :span="4">Quantity</x-strux::form-repeater.heading>'))
            ->toMatch('/^\s*<div class="col-span-4 text-sm font-medium text-foreground">\s*Quantity\s*<\/div>/');
    });

    it('keeps the column but hides the text when srOnly', function () {
        expect($this->render('<x-strux::form-repeater.heading srOnly>Actions</x-strux::form-repeater.heading>'))
            ->toMatch('/<div class="col-span-1[^"]*">\s*<span class="sr-only">Actions<\/span>/');
    });

    it('renders its docblock examples', function () use ($examples) {
        expect($this->render($examples('form-repeater/heading')))->toContain('col-span-3')->toContain('<span class="sr-only">Actions</span>');
    });
});

describe('form-repeater.add', function () use ($examples) {
    it('asks its repeater for a row, by id, as a struxRepeaterAdd', function () {
        $html = $this->render('<x-strux::form-repeater.add id="variants">Add variant</x-strux::form-repeater.add>');

        expect($html)
            ->toMatch('/<button\s+type="button"\s+class="btn btn-secondary btn-sm" x-data="struxRepeaterAdd" data-repeater-target="variants" x-on:click="repeaterAddRequest" x-on:strux-repeater-count\.window="repeaterAddCount" x-bind:disabled="repeaterAddFull"/')
            ->toContain('Add variant')
            ->toContain("window.Alpine.data('struxRepeaterAdd'")
            ->not->toContain('data-limit');
    });

    it('carries the limit when set', function () {
        expect($this->render('<x-strux::form-repeater.add id="options" limit="5">Add option</x-strux::form-repeater.add>'))
            ->toContain('data-repeater-target="options" data-limit="5"');
    });

    it('passes attributes to the button', function () {
        expect($this->render('<x-strux::form-repeater.add id="v" class="me-auto" wire:loading.attr="disabled">Add</x-strux::form-repeater.add>'))
            ->toMatch('/class="btn btn-secondary btn-sm me-auto"/')->toContain('wire:loading.attr="disabled"');
    });

    it('renders its docblock examples', function () use ($examples) {
        expect(substr_count($this->render($examples('form-repeater/add')), 'x-data="struxRepeaterAdd"'))->toBe(2);
    });
});

describe('form-repeater.remove', function () use ($examples) {
    it('deletes its row in the browser (removeRow), named by its label', function () {
        $html = $this->render('<x-strux::form-repeater.remove />');

        expect($html)
            ->toMatch('/^\s*<div class="col-span-full flex md:justify-end md:col-span-1">/')
            ->toMatch('/<button\s+type="button"\s+class="btn btn-ghost btn-sm" x-on:click="repeaterRemoveRow" aria-label="Delete"/')
            ->toMatch('/<svg aria-hidden="true" class="hidden size-4 shrink-0 md:block"/')
            ->toContain('<span class="md:hidden">Delete</span>');
    });

    it('takes its label and span from its props', function () {
        expect($this->render('<x-strux::form-repeater.remove label="Delete variant" :span="2" />'))
            ->toContain('aria-label="Delete variant"')
            ->toContain('<span class="md:hidden">Delete variant</span>')
            ->toContain('md:col-span-2');
    });

    it('passes attributes to the button, and leaves a row with wire:click to the server', function () {
        expect($this->render('<x-strux::form-repeater.remove wire:click="removeVariant(3)" />'))
            ->toMatch('/<button[^>]*wire:click="removeVariant\(3\)"/')
            ->not->toContain('repeaterRemoveRow');
    });

    it('renders its docblock examples', function () use ($examples) {
        expect($this->render($examples('form-repeater/remove')))->toContain('aria-label="Delete Variant"');
    });
});
