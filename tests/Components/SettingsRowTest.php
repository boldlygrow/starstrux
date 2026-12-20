<?php

use Illuminate\Support\Str;

/*
 * <x-strux::settings-row>: one setting, its label column lined up across a section.
 */

$examples = fn (string $view): string => preg_replace('~^\s*//.*$~m', '', Str::after(
    Str::betweenFirst((string) file_get_contents(dirname(__DIR__, 2) . "/resources/views/components/{$view}.blade.php"), '{{--', '--}}'),
    "\n    Examples",
));

describe('settings-row', function () use ($examples) {
    it('names the setting in plain text when there is no control id', function () {
        $html = $this->render('<x-strux::settings-row label="Region"><select></select></x-strux::settings-row>');

        expect($html)
            ->toMatch('/<p\s+class="[^"]*font-medium text-foreground[^"]*">Region<\/p>/')
            ->not->toContain('<label');
    });

    it('makes the label a label for the control when given its id', function () {
        $html = $this->render('<x-strux::settings-row label="Region" for="region"><select id="region"></select></x-strux::settings-row>');

        expect($html)->toMatch('/<label\s+for="region"\s+class="[^"]*font-medium text-foreground[^"]*">Region<\/label>/');
    });

    it('describes the setting under the label, with an id the control can point at', function () {
        $html = $this->render('<x-strux::settings-row label="Region" for="region" description="Where data is stored."><select id="region"></select></x-strux::settings-row>');

        expect($html)->toMatch('/<p\s+id="region-description"\s+class="[^"]*text-xs[^"]*text-subtle[^"]*">Where data is stored\.<\/p>/');
    });

    it('gives the description no id when there is no control to describe', function () {
        $html = $this->render('<x-strux::settings-row label="Region" description="Where data is stored.">A</x-strux::settings-row>');

        expect($html)->toContain('Where data is stored.')->not->toContain('-description');
    });

    it('takes a rich description from the slot over the prop', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::settings-row label="Region" description="Plain">
                <x-slot:description>See <a href="/docs">the docs</a></x-slot:description>
                A
            </x-strux::settings-row>
        BLADE);

        expect($html)->toContain('See <a href="/docs">the docs</a>')->not->toContain('Plain');
    });

    it('leaves the description out when there is none', function () {
        expect($this->render('<x-strux::settings-row label="Region">A</x-strux::settings-row>'))->not->toContain('text-subtle');
    });

    it('puts the control in the rest of the row beside the label column', function () {
        $html = $this->render('<x-strux::settings-row label="Region"><select name="r"></select></x-strux::settings-row>');

        expect($html)
            ->toMatch('/^<div class="[^"]*flex flex-col[^"]*sm:flex-row sm:items-center"/')
            ->toMatch('/<div class="min-w-0 sm:flex-1">\s*<select name="r"><\/select>\s*<\/div>/');
    });

    it('sizes the label column from its labelWidth', function (string $width, string $class) {
        expect($this->render("<x-strux::settings-row label=\"Region\" label-width=\"{$width}\">A</x-strux::settings-row>"))
            ->toContain("<div class=\"{$class} min-w-0 shrink-0\">");
    })->with([
        ['1/4', 'sm:w-1/4'],
        ['1/3', 'sm:w-1/3'],
        ['1/2', 'sm:w-1/2'],
        ['3/4', 'sm:w-1/3'],
    ]);

    it('lines up with a divider section of a form', function () {
        $html = $this->render('<x-strux::form-section variant="divider" title="Sync" label-width="1/2"><x-strux::settings-row label="Region">A</x-strux::settings-row></x-strux::form-section>');

        expect($html)->toContain('sm:w-1/2')->not->toContain('label-width');
    });

    it('stacks the control under the label in the stacked layout', function () {
        $html = $this->render('<x-strux::settings-row layout="stacked" label="Quiet hours" description="UTC."><input name="from" aria-label="Start"></x-strux::settings-row>');

        expect($html)
            ->not->toContain('sm:flex-row')
            ->not->toContain('sm:w-1/3')
            ->toMatch('/<div class="flex flex-col gap-1">\s*<p\s+class="[^"]*">Quiet hours<\/p>\s*<p\s+class="[^"]*">UTC\.<\/p>\s*<\/div>\s*<div class="min-w-0">\s*<input name="from"/');
    });

    it('drops the label area of a stacked row with nothing in it', function () {
        expect($this->render('<x-strux::settings-row layout="stacked"><input name="x" aria-label="X"></x-strux::settings-row>'))
            ->not->toContain('gap-1');
    });

    it('spaces rows for a ruled list and passes attributes to the row', function () {
        $html = $this->render('<x-strux::settings-row label="Region" class="px-5" wire:key="region">A</x-strux::settings-row>');

        expect($html)->toMatch('/^<div class="[^"]*py-4 first:pt-0 last:pb-0[^"]*px-5" wire:key="region">/');
    });

    it('renders its docblock examples', function () use ($examples) {
        $html = $this->render($examples('settings-row/index'));

        expect($html)
            ->toContain('Pause Notifications')
            ->toMatch('/<label\s+for="digest-frequency"/')
            ->toContain('id="digest-frequency-description"')
            ->toContain('aria-label="Quiet Hours Start"')
            ->toContain('aria-label="Quiet Hours End"')
            ->and(substr_count($html, 'sm:w-1/4'))->toBe(2);
    });
});
