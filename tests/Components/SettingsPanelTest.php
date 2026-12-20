<?php

use Illuminate\Support\Str;

/*
 * <x-strux::settings-panel>: one large card for a whole settings tab.
 */

$examples = fn (string $view): string => preg_replace('~^\s*//.*$~m', '', Str::after(
    Str::betweenFirst((string) file_get_contents(dirname(__DIR__, 2) . "/resources/views/components/{$view}.blade.php"), '{{--', '--}}'),
    "\n    Examples",
));

describe('settings-panel', function () use ($examples) {
    it('titles the panel with an h2 and a description, then stacks the sections', function () {
        $html = $this->render('<x-strux::settings-panel title="Notifications" description="Choose what we email you about."><p>One</p><p>Two</p></x-strux::settings-panel>');

        expect($html)
            ->toMatch('/^\s*<div class="[^"]*rounded-xl border border-base bg-base p-5[^"]*md:p-8/')
            ->toMatch('/<h2 class="text-lg font-semibold text-foreground">Notifications<\/h2>/')
            ->toMatch('/<p class="[^"]*text-subtle">Choose what we email you about\.<\/p>/')
            ->toMatch('/<div class="space-y-8">\s*<p>One<\/p><p>Two<\/p>\s*<\/div>/');
    });

    it('takes the heading tag from as', function () {
        expect($this->render('<x-strux::settings-panel title="Notifications" as="h1">A</x-strux::settings-panel>'))
            ->toMatch('/<h1 class="[^"]*">Notifications<\/h1>/');
    });

    it('has no header without a title, description or actions', function () {
        expect($this->render('<x-strux::settings-panel>A</x-strux::settings-panel>'))
            ->not->toContain('<h2')
            ->not->toContain('xl:mb-8');
    });

    it('puts the actions at the end of the header, under the title on a phone', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::settings-panel title="Integrations">
                <x-slot:actions><input type="search" aria-label="Search integrations"></x-slot:actions>
                A
            </x-strux::settings-panel>
        BLADE);

        expect($html)->toMatch('/<div class="[^"]*flex flex-col gap-3 sm:flex-row sm:items-center[^"]*">.*<h2[^>]*>Integrations<\/h2>.*<div class="flex shrink-0 items-center gap-2">\s*<input type="search" aria-label="Search integrations">/s');
    });

    it('passes attributes to the panel', function () {
        expect($this->render('<x-strux::settings-panel class="mt-6" id="notifications">A</x-strux::settings-panel>'))
            ->toMatch('/^\s*<div class="[^"]* mt-6" id="notifications">/');
    });

    it('renders its docblock examples', function () use ($examples) {
        $html = $this->render($examples('settings-panel/index'));

        expect($html)
            ->toMatch('/<h1 class="[^"]*">Notifications<\/h1>/')
            ->toMatch('/<h1 class="[^"]*">Integrations<\/h1>/')
            ->toContain('New Sign-In')
            ->toContain('id="input-digest_at-description"')
            ->toContain('aria-label="Search Integrations"')
            ->toContain('Slack')
            ->toMatch('/<hr class="border-base">/');
    });
});

describe('settings-panel.divider', function () use ($examples) {
    it('is a rule in the base line colour that takes classes', function () {
        expect($this->render('<x-strux::settings-panel.divider class="my-2" />'))->toMatch('/^\s*<hr class="border-base my-2">/');
    });

    it('renders its docblock examples', function () use ($examples) {
        expect($this->render($examples('settings-panel/divider')))->toContain('<hr class="border-base">');
    });
});
