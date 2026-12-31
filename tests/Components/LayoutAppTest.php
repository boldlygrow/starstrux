<?php

/*
 * <x-strux::layouts.app> renders the page once at every width: one <main>, so a Livewire component on the page mounts
 * once. Below `md` the page sits under a top bar whose menu opens the rail and the nav panel; an app can keep a fallback there.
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
            ->and($html)->toContain('class="flex flex-1 md:overflow-hidden"')
            ->toMatch('/<header data-shell-topbar class="[^"]*\bmd:hidden\b[^"]*">\s*<button[^>]*aria-label="Menu"/')
            ->not->toContain('too narrow to display this page');
    });

    it('is as tall as the window that shows, not the part behind Safari\'s toolbar, which cut off a page\'s last button', function () {
        expect(appLayout())->toMatch('/<body class="[^"]*\bmin-h-dvh\b[^"]*\bmd:h-dvh\b[^"]*"/')->not->toMatch('/<body class="[^"]*\bh-screen\b/');
    });

    it('shows the fallback below md instead when responsive is off', function () {
        expect(appLayout(':responsive="false"'))->toContain('hidden md:flex md:flex-1 md:overflow-hidden')
            ->toContain('too narrow to display this page')
            ->not->toContain('data-shell-topbar');
    });

    it('keeps the mobile slot as the fallback, without a second copy of the page', function () {
        $html = appLayout('', '<x-slot:mobile><p id="the-fallback">Use a wider window.</p></x-slot:mobile>');

        expect(substr_count($html, 'id="the-page"'))->toBe(1)
            ->and($html)->toContain('id="the-fallback"')->toContain('hidden md:flex md:flex-1 md:overflow-hidden');
    });

    it('shows the page at every width when responsive, under the top bar, with no fallback', function () {
        $html = appLayout('responsive', '<x-slot:topbar><header id="the-topbar"></header></x-slot:topbar><x-slot:mobile><p id="the-fallback"></p></x-slot:mobile>');

        expect(substr_count($html, 'id="the-page"'))->toBe(1)
            ->and($html)->toContain('id="the-topbar"')
            ->toMatch('/<div data-shell-topbar class="sticky top-0 [^"]*\bmd:hidden">\s*<header id="the-topbar">/')
            ->not->toContain('id="the-fallback"')
            ->not->toContain('hidden md:flex md:flex-1')
            ->not->toContain('aria-label="Menu"')
            ->toContain('class="flex flex-1 md:overflow-hidden"');
    });

    it('puts the rail and the nav panel, once each, in the one drawer', function () {
        expect(appLayout())->toMatch('/<dialog\s+id="strux-shell-nav".*?<div class="contents">\s*<nav id="the-rail"><\/nav><\/div>\s*<div data-shell-panel class="contents">\s*<aside id="the-nav"><\/aside><\/div>\s*<\/dialog>/s')
            ->and(substr_count(appLayout(), 'id="the-rail"'))->toBe(1);
    });

    it('draws no drawer and no top bar for a page with neither a rail nor a nav panel', function () {
        $html = Blade::render('<x-strux::layouts.app title="Silos"><x-slot:head></x-slot:head><p>Silos</p></x-strux::layouts.app>');

        expect($html)->not->toContain('data-shell-topbar')->not->toContain('strux-shell-nav')->not->toContain('__struxShellNav');
    });

    it('makes the panel a drawer below lg when the rail has a toggle for it', function () {
        $html = Blade::render(<<<'BLADE'
            <x-strux::layouts.app title="Silos">
                <x-slot:head></x-slot:head>
                <x-slot:rail><x-strux::app-sidebar.rail /></x-slot:rail>
                <x-slot:nav><aside id="the-nav"></aside></x-slot:nav>
                <p>Silos</p>
            </x-strux::layouts.app>
        BLADE);

        expect(substr_count($html, 'id="the-nav"'))->toBe(1)
            ->and($html)->toMatch('/<dialog\s+id="strux-shell-nav"\s+data-shell-nav\s+data-strux-dialog\s+data-close-at="64rem"/')
            ->toMatch('/<button[^>]*aria-label="Navigation Panel"[^>]*data-strux-nav-toggle[^>]*aria-controls="strux-shell-nav"/')
            ->toContain('data-shell-has-nav')
            // The script runs in <head>, before a hidden panel could show
            ->and(strpos($html, '__struxShellNav'))->toBeLessThan(strpos($html, '</head>'));
    });

    it('keeps the panel docked from md when nothing on the rail could bring it back', function () {
        expect(appLayout())->toContain('data-close-at="46.5rem"')->not->toContain('data-shell-has-nav');
    });

    it('draws the shell from 744px, an iPad mini in portrait', function () {
        $css = (string) file_get_contents(__DIR__ . '/../../resources/css/theme-tokens.css');

        expect($css)->toContain('--breakpoint-md: 46.5rem;');
    });

    it('is compact on touch screens only, never for a narrow or zoomed desktop window', function () {
        $css = (string) file_get_contents(__DIR__ . '/../../resources/css/theme-compact.css');

        preg_match_all('/@media[^{]*/', $css, $media);
        expect($media[0])->toHaveCount(3)->each->toContain('(pointer: coarse)')
            ->and((string) file_get_contents(__DIR__ . '/../../resources/css/index.css'))->toContain("@import './theme-compact.css';");
    });

    it('leaves out the top bar when the layout isn\'t responsive', function () {
        $html = appLayout(':responsive="false"', '<x-slot:topbar><header id="the-topbar"></header></x-slot:topbar>');

        expect($html)->not->toContain('id="the-topbar"');
    });
});
