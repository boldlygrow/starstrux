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

    it('puts the nav panel in a dialog, once, when the rail has a toggle for it', function () {
        $html = Blade::render(<<<'BLADE'
            <x-strux::layouts.app title="Silos">
                <x-slot:head></x-slot:head>
                <x-slot:rail><x-strux::app-sidebar.rail /></x-slot:rail>
                <x-slot:nav><aside id="the-nav"></aside></x-slot:nav>
                <p>Silos</p>
            </x-strux::layouts.app>
        BLADE);

        expect(substr_count($html, 'id="the-nav"'))->toBe(1)
            ->and($html)->toMatch('/<dialog\s+id="strux-shell-nav"\s+data-shell-nav\s+data-strux-dialog\s+data-close-at="64rem"[^>]*\bopen:flex lg:contents\b[^>]*><aside id="the-nav">/')
            ->toMatch('/<button[^>]*aria-label="Navigation Panel"[^>]*data-strux-nav-toggle[^>]*aria-controls="strux-shell-nav"/')
            ->toContain('data-shell-has-nav')
            // The script runs in <head>, before a hidden panel could show
            ->and(strpos($html, '__struxShellNav'))->toBeLessThan(strpos($html, '</head>'));
    });

    it('keeps the panel docked, with no script, when nothing on the page could bring it back', function () {
        expect(appLayout())->not->toContain('data-shell-nav')->not->toContain('__struxShellNav')->not->toContain('data-shell-has-nav');
    });

    it('draws the shell from 744px, an iPad mini in portrait', function () {
        $css = (string) file_get_contents(__DIR__ . '/../../resources/css/theme-tokens.css');

        expect($css)->toContain('--breakpoint-md: 46.5rem;');
    });

    it('is compact on touch screens only, never for a narrow or zoomed desktop window', function () {
        $css = (string) file_get_contents(__DIR__ . '/../../resources/css/theme-compact.css');

        preg_match_all('/@media[^{]*/', $css, $media);
        expect($media[0])->toHaveCount(1)
            ->and($media[0][0])->toContain('(pointer: coarse)')
            ->and((string) file_get_contents(__DIR__ . '/../../resources/css/index.css'))->toContain("@import './theme-compact.css';");
    });

    it('leaves out the top bar when the layout isn\'t responsive', function () {
        $html = appLayout('', '<x-slot:topbar><header id="the-topbar"></header></x-slot:topbar>');

        expect($html)->not->toContain('id="the-topbar"');
    });
});
