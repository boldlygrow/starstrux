<?php

use Illuminate\Support\Str;

/*
 * <x-strux::form-media>: a named grid of image tiles, each removable, and the dropzone that adds more.
 */

$examples = fn (string $view): string => preg_replace('~^\s*//.*$~m', '', Str::after(
    Str::betweenFirst((string) file_get_contents(dirname(__DIR__, 2) . "/resources/views/components/{$view}.blade.php"), '{{--', '--}}'),
    "\n    Examples",
));

$fileInput = function (string $html): string {
    preg_match('/<input\s+type="file"[^>]*>/s', $html, $input);

    return $input[0] ?? '';
};

describe('form-media', function () use ($examples) {
    it('is a named list, two across on a phone and four from md up', function () {
        expect($this->render('<x-strux::form-media><li>A</li></x-strux::form-media>'))
            ->toMatch('/^\s*<ul role="list" aria-label="Images" class="grid grid-cols-2 gap-3 md:grid-cols-4">\s*<li>A<\/li>\s*<\/ul>/');
    });

    it('takes its name and tiles per row from its props', function (int $cols) {
        expect($this->render("<x-strux::form-media label=\"Product images\" :cols=\"{$cols}\"><li>A</li></x-strux::form-media>"))
            ->toContain('aria-label="Product images"')
            ->toContain("md:grid-cols-{$cols}");
    })->with([2, 3, 5, 6]);

    it('falls back to four per row', function () {
        expect($this->render('<x-strux::form-media :cols="9"><li>A</li></x-strux::form-media>'))->toContain('md:grid-cols-4');
    });

    it('passes attributes to the list', function () {
        expect($this->render('<x-strux::form-media class="mb-4" wire:sortable="reorder"><li>A</li></x-strux::form-media>'))
            ->toMatch('/<ul[^>]*class="[^"]* mb-4" wire:sortable="reorder">/');
    });

    it('renders its docblock examples, with only tiles in the list', function () use ($examples) {
        $html = $this->render($examples('form-media/index'));

        expect($html)
            ->toMatch('/<ul role="list" aria-label="Product Images"[^>]*>\s*<li/')
            ->toMatch('/<ul role="list" aria-label="Gallery" class="[^"]*md:grid-cols-3">\s*<li/')
            ->toContain('id="dropzone-images"');
    });
});

describe('form-media.item', function () use ($examples) {
    it('shows the image in a tile that its remove button hides (struxDismiss)', function () {
        $html = $this->render('<x-strux::form-media.item id="shot-1" src="/a.jpg" alt="Side view" />');

        expect($html)
            ->toMatch('/^\s*<li\s+id="shot-1"\s+x-data="struxDismiss" data-strux-dismiss x-bind:hidden="dismissHidden"\s+class="relative[^"]*\[&amp;\[hidden\]\]:opacity-0"/')
            ->toMatch('/<img src="\/a\.jpg" alt="Side view" class="[^"]*object-cover">/')
            ->toMatch('/<button\s+type="button"\s+class="btn btn-secondary btn-sm btn-icon-only absolute end-2 top-2" aria-label="Remove image" x-on:click="dismissHide"/')
            ->toContain("window.Alpine.data('struxDismiss'")
            ->not->toContain('data-hs-');
    });

    it('needs no id: the tile has none unless one is passed', function () {
        $html = $this->render('<x-strux::form-media.item src="/a.jpg" />');

        expect($html)->toMatch('/^\s*<li\s+x-data="struxDismiss"/')->not->toContain('id="form-media-item-')->toContain('alt=""');
    });

    it('names the remove button from removeLabel', function () {
        expect($this->render('<x-strux::form-media.item src="/a.jpg" alt="Side view" remove-label="Remove side view" />'))
            ->toContain('aria-label="Remove side view"');
    });

    it('drops the remove button when not removable', function () {
        expect($this->render('<x-strux::form-media.item src="/a.jpg" :removable="false" />'))
            ->not->toContain('<button')->not->toContain('struxDismiss');
    });

    it('puts the slot on the tile and attributes on the list item', function () {
        $html = $this->render('<x-strux::form-media.item src="/a.jpg" class="ring-1" wire:key="a"><span class="absolute">Cover</span></x-strux::form-media.item>');

        expect($html)
            ->toMatch('/<li\s+x-data="struxDismiss"[^>]*class="[^"]* ring-1" wire:key="a"\s*>/')
            ->toMatch('/<span class="absolute">Cover<\/span>\s*<\/li>/');
    });

    it('renders its docblock examples', function () use ($examples) {
        $html = $this->render($examples('form-media/item'));

        expect($html)->toContain('aria-label="Remove Side View"')->toContain('>Cover</span>')->and(substr_count($html, '<li'))->toBe(2);
    });
});

describe('form-media.dropzone', function () use ($examples, $fileInput) {
    it('labels a hidden file input with the whole prompt', function () use ($fileInput) {
        $html = $this->render('<x-strux::form-media.dropzone name="images" />');

        expect($html)
            ->toMatch('/<label for="dropzone-images" class="[^"]*focus-within:outline-2[^"]*">\s*Drop your files here or\s*<span class="[^"]*text-primary[^"]*underline[^"]*">browse<\/span>\s*<input/')
            ->and($fileInput($html))
            ->toContain('id="dropzone-images"')
            ->toContain('name="images"')
            ->toContain('class="sr-only"')
            ->not->toContain('multiple')
            ->not->toContain('accept=')
            ->not->toContain('aria-describedby');
    });

    it('takes its id, prompt and browse text from its props', function () {
        $html = $this->render('<x-strux::form-media.dropzone name="docs" id="contract-files" title="Drag contracts here or" browse-label="choose files" />');

        expect($html)->toContain('for="contract-files"')->toContain('id="contract-files"')
            ->toContain('Drag contracts here or')->toContain('>choose files</span>');
    });

    it('accepts several files of a type when asked', function () use ($fileInput) {
        expect($fileInput($this->render('<x-strux::form-media.dropzone name="images" multiple accept="image/*" />')))
            ->toContain(' multiple ')
            ->toContain('accept="image/*"');
    });

    it('describes the input with the hint', function () use ($fileInput) {
        $html = $this->render('<x-strux::form-media.dropzone name="images" hint="PNG or JPG, up to 5 MB." />');

        expect($fileInput($html))->toContain('aria-describedby="dropzone-images-hint"')
            ->and($html)->toMatch('/<p id="dropzone-images-hint" class="[^"]*text-subtle">PNG or JPG, up to 5 MB\.<\/p>/');
    });

    it('shows an upload glyph unless the icon slot replaces it', function () {
        expect($this->render('<x-strux::form-media.dropzone name="images" />'))
            ->toMatch('/<span class="[^"]*rounded-full bg-muted[^"]*" aria-hidden="true">/')
            ->and($this->render('<x-strux::form-media.dropzone name="pdf"><x-slot:icon><b>PDF</b></x-slot:icon></x-strux::form-media.dropzone>'))
            ->toContain('<b>PDF</b>')
            ->not->toContain('rounded-full bg-muted');
    });

    it('puts class on the area and everything else on the input', function () use ($fileInput) {
        $html = $this->render('<x-strux::form-media.dropzone name="images" class="mt-4" wire:model="images" />');

        expect($html)->toMatch('/^\s*<div class="[^"]*border-dashed[^"]* mt-4">/')
            ->and($fileInput($html))->toContain('wire:model="images"')->not->toContain('mt-4');
    });

    it('renders its docblock examples', function () use ($examples) {
        $html = $this->render($examples('form-media/dropzone'));

        expect($html)
            ->toContain('id="dropzone-images"')
            ->toContain('wire:model="attachments"')
            ->toContain('accept="application/pdf"')
            ->and(substr_count($html, 'type="file"'))->toBe(3);
    });
});
