<?php

use Illuminate\Support\Str;

/*
 * <x-strux::form-image-picker>: one image, with upload and remove buttons over a hidden file input.
 */

$examples = fn (string $view): string => preg_replace('~^\s*//.*$~m', '', Str::after(
    Str::betweenFirst((string) file_get_contents(dirname(__DIR__, 2) . "/resources/views/components/{$view}.blade.php"), '{{--', '--}}'),
    "\n    Examples",
));

$fileInput = function (string $html): string {
    preg_match('/<input\s+type="file"[^>]*>/s', $html, $input);

    return $input[0] ?? '';
};

describe('form-image-picker', function () use ($examples, $fileInput) {
    it('keeps a visually hidden file input in the form, named and accepting images', function () use ($fileInput) {
        $input = $fileInput($this->render('<x-strux::form-image-picker name="avatar" />'));

        expect($input)
            ->toContain('id="avatar-picker"')
            ->toContain('name="avatar"')
            ->toContain('accept="image/*"')
            ->toContain('x-ref="file"')
            ->toContain('class="peer sr-only"');
    });

    it('takes the input id and accept from its props', function () use ($fileInput) {
        $input = $fileInput($this->render('<x-strux::form-image-picker name="logo" id="org-logo" accept="image/png" />'));

        expect($input)->toContain('id="org-logo"')->toContain('accept="image/png"');
    });

    it('labels the input', function () {
        expect($this->render('<x-strux::form-image-picker name="logo" label="Logo" />'))
            ->toMatch('/<label\s+data-slot="field-label"\s+for="logo-picker"[^>]*>\s*Logo\s*<\/label>/');
    });

    it('has no label without the prop', function () {
        expect($this->render('<x-strux::form-image-picker name="logo" />'))->not->toContain('<label');
    });

    it('shows the current image, round by default and square on request', function () {
        expect($this->render('<x-strux::form-image-picker name="logo" src="/logo.png" alt="Current logo" />'))
            ->toMatch('/<img src="\/logo\.png" alt="Current logo" class="[^"]*rounded-full[^"]*peer-focus-visible:outline-2/')
            ->and($this->render('<x-strux::form-image-picker name="logo" src="/logo.png" square />'))
            ->toMatch('/<img src="\/logo\.png" alt="" class="[^"]*rounded-xl/');
    });

    it('shows an empty decorative tile with no image', function () {
        $html = $this->render('<x-strux::form-image-picker name="logo" />');

        expect($html)->not->toContain('<img')->toMatch('/<span aria-hidden="true" class="[^"]*rounded-full[^"]*bg-muted/');
    });

    it('describes the input with the hint, keeping a caller\'s description', function () use ($fileInput) {
        $html = $this->render('<x-strux::form-image-picker name="logo" hint="Square, at least 100px." aria-describedby="logo-rules" />');

        expect($fileInput($html))->toContain('aria-describedby="logo-rules logo-picker-hint"')
            ->and($html)->toMatch('/<p id="logo-picker-hint" class="[^"]*text-subtle">Square, at least 100px\.<\/p>/');
    });

    it('opens the file input from the upload button and shows a remove button', function () {
        $html = $this->render('<x-strux::form-image-picker name="logo" upload-label="Upload logo" remove-label="Remove logo" />');

        expect($html)
            ->toMatch('/<button\s+type="button"\s+class="btn btn-secondary btn-sm" x-on:click="\$refs\.file\.click\(\)"\s*>.*?Upload logo/s')
            ->toMatch('/<button\s+type="button"\s+class="btn btn-danger-outline btn-sm"\s*>.*?Remove logo/s')
            ->toMatch('/^\s*<div x-data class="/');
    });

    it('uses its default button text', function () {
        expect($this->render('<x-strux::form-image-picker name="logo" />'))->toContain('Upload photo')->toContain('Delete');
    });

    it('drops the remove button when not removable', function () {
        expect($this->render('<x-strux::form-image-picker name="logo" :removable="false" />'))
            ->not->toContain('btn-danger-outline')
            ->toContain('Upload photo');
    });

    it('replaces both buttons with the actions slot', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::form-image-picker name="logo">
                <x-slot:actions><button type="button" x-on:click="$refs.file.click()">Replace</button></x-slot:actions>
            </x-strux::form-image-picker>
        BLADE);

        expect($html)->toContain('>Replace</button>')->not->toContain('Upload photo')->not->toContain('btn-danger-outline');
    });

    it('puts class on the wrapper and everything else on the input', function () use ($fileInput) {
        $html = $this->render('<x-strux::form-image-picker name="logo" class="mt-4" wire:model="logo" />');

        expect($html)->toMatch('/<div x-data class="flex flex-col gap-2 mt-4">/')
            ->and($fileInput($html))->toContain('wire:model="logo"')->not->toContain('mt-4');
    });

    it('renders its docblock examples', function () use ($examples) {
        $html = $this->render($examples('form-image-picker/index'));

        expect($html)
            ->toContain('alt="Current product thumbnail"')
            ->toContain('id="thumbnail-picker-hint"')
            ->toMatch('/for="logo-picker"/')
            ->toContain('wire:click="removeLogo"');
    });
});
