<?php

use Illuminate\Support\Str;

/*
 * <x-strux::form-save-bar>: the floating bar of a form with unsaved changes, closed through Preline's HSRemoveElement.
 */

$examples = fn (string $view): string => preg_replace('~^\s*//.*$~m', '', Str::after(
    Str::betweenFirst((string) file_get_contents(dirname(__DIR__, 2) . "/resources/views/components/{$view}.blade.php"), '{{--', '--}}'),
    "\n    Examples",
));

describe('form-save-bar', function () use ($examples) {
    it('is a named region pinned to the bottom of the window', function () {
        $html = $this->render('<x-strux::form-save-bar id="bar"><button type="submit">Save changes</button></x-strux::form-save-bar>');

        expect($html)
            ->toMatch('/^\s*<div\s+id="bar"\s+x-data="struxDismiss" data-strux-dismiss x-bind:hidden="dismissHidden"\s+role="region"\s+aria-label="Unsaved changes"\s+class="[^"]*fixed inset-x-0 bottom-0 z-50[^"]*max-w-md/')
            ->toContain('transition-discrete duration-200 [&amp;[hidden]]:translate-y-5 [&amp;[hidden]]:opacity-0')
            ->toMatch('/<div class="ms-auto flex items-center gap-2">\s*<button type="submit">Save changes<\/button>/');
    });

    it('lets clicks through around the bar but not on it', function () {
        expect($this->render('<x-strux::form-save-bar>A</x-strux::form-save-bar>'))
            ->toMatch('/class="pointer-events-none fixed/')
            ->toMatch('/<div class="pointer-events-auto[^"]*bg-raised[^"]*">/');
    });

    it('closes through struxDismiss with a named button', function () {
        expect($this->render('<x-strux::form-save-bar id="bar">A</x-strux::form-save-bar>'))
            ->toMatch('/<button\s+type="button"\s+class="btn btn-ghost btn-sm btn-icon-only" aria-label="Close" x-on:click="dismissHide"/')
            ->toContain("window.Alpine.data('struxDismiss'");
    });

    it('needs no id: the bar has none unless one is passed', function () {
        expect($this->render('<x-strux::form-save-bar>A</x-strux::form-save-bar>'))
            ->toMatch('/^\s*<div\s+x-data="struxDismiss"/')->not->toContain('id="form-save-bar-');
    });

    it('takes its name and the close button\'s from its props', function () {
        expect($this->render('<x-strux::form-save-bar label="Unsaved product changes" close-label="Hide">A</x-strux::form-save-bar>'))
            ->toContain('aria-label="Unsaved product changes"')
            ->toContain('aria-label="Hide"');
    });

    it('has no close button when not dismissible', function () {
        expect($this->render('<x-strux::form-save-bar :dismissible="false">A</x-strux::form-save-bar>'))
            ->not->toContain('struxDismiss')
            ->not->toContain('<button');
    });

    it('puts the start slot before the actions, and leaves it out when empty', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::form-save-bar :dismissible="false">
                <x-slot:start><a href="/delete">Delete</a></x-slot:start>
                <button type="submit">Save changes</button>
            </x-strux::form-save-bar>
        BLADE);

        expect($html)->toMatch('/<div class="flex items-center gap-2">\s*<a href="\/delete">Delete<\/a>\s*<\/div>\s*<div class="ms-auto/')
            ->and($this->render('<x-strux::form-save-bar>A</x-strux::form-save-bar>'))->not->toContain('<div class="flex items-center gap-2">');
    });

    it('passes attributes to the bar', function () {
        expect($this->render('<x-strux::form-save-bar x-show="dirty" x-cloak>A</x-strux::form-save-bar>'))
            ->toMatch('/class="[^"]*" x-show="dirty" x-cloak="x-cloak"\s*>/');
    });

    it('renders its docblock examples', function () use ($examples) {
        $html = $this->render($examples('form-save-bar/index'), ['isDirty' => true]);

        expect($html)
            ->toContain('aria-label="Unsaved Product Changes"')
            ->toMatch('/>\s*Delete\s*</')
            ->toContain('wire:click="save"')
            ->and(substr_count($html, 'role="region"'))->toBe(2)
            ->and(substr_count($html, 'x-on:click="dismissHide"'))->toBe(1);
    });
});

describe('form-save-bar.divider', function () use ($examples) {
    it('is a decorative upright rule', function () {
        expect($this->render('<x-strux::form-save-bar.divider class="mx-1" />'))
            ->toMatch('/^\s*<span aria-hidden="true" class="h-5 w-px shrink-0 bg-border mx-1"><\/span>/');
    });

    it('renders its docblock examples', function () use ($examples) {
        expect($this->render($examples('form-save-bar/divider')))->toContain('aria-hidden="true"')->toContain('Save Changes');
    });
});
