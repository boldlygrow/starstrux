<?php

/*
 * <x-strux::layouts.app> renders the page once at every width: one <main>, so a Livewire component on the page mounts
 * once. Below `md` it shows the narrow-window fallback, or, `responsive`, the page under the app's `topbar`.
 */

function appLayout(string $attributes = '', string $slots = ''): string
{
    return Blade::render(<<<BLADE
        <x-strux::layouts.app title="Silos" {$attributes}>
            <x-slot:head></x-slot:head>
            <x-slot:rail><nav id="the-rail"></nav></x-slot:rail>
            <x-slot:nav><aside id="the-nav"></aside></x-slot:nav>
            {$slots}
            <section id="the-page">Silos</section>
        </x-strux::layouts.app>
    BLADE);
}

describe('layouts.app', function () {
    it('renders the page once, in one main, by default', function () {
        $html = appLayout();

        expect(substr_count($html, 'id="the-page"'))->toBe(1)
            ->and(preg_match_all('/<main\b/', $html))->toBe(1)
            ->and($html)->toContain('hidden md:flex md:flex-1 md:overflow-hidden')
            ->toContain('too narrow to display this page');
    });

    it('keeps the mobile slot as the fallback, without a second copy of the page', function () {
        $html = appLayout('', '<x-slot:mobile><p id="the-fallback">Use a wider window.</p></x-slot:mobile>');

        expect(substr_count($html, 'id="the-page"'))->toBe(1)
            ->and($html)->toContain('id="the-fallback"');
    });

    it('shows the page at every width when responsive, under the top bar, with no fallback', function () {
        $html = appLayout('responsive', '<x-slot:topbar><header id="the-topbar"></header></x-slot:topbar><x-slot:mobile><p id="the-fallback"></p></x-slot:mobile>');

        expect(substr_count($html, 'id="the-page"'))->toBe(1)
            ->and($html)->toContain('id="the-topbar"')
            ->toMatch('/<div class="shrink-0 md:hidden">\s*<header id="the-topbar">/')
            ->not->toContain('id="the-fallback"')
            ->not->toContain('hidden md:flex md:flex-1')
            ->toContain('class="flex flex-1 overflow-hidden"');
    });

    it('hides the rail and the section nav below md, and lays them out untouched from md', function () {
        $html = appLayout('responsive');

        expect($html)->toMatch('/<div class="hidden md:contents">\s*<nav id="the-rail">/')
            ->toMatch('/<div class="hidden md:contents">\s*<aside id="the-nav">/');
    });

    it('leaves out the top bar when the layout isn\'t responsive', function () {
        $html = appLayout('', '<x-slot:topbar><header id="the-topbar"></header></x-slot:topbar>');

        expect($html)->not->toContain('id="the-topbar"');
    });
});
