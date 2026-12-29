<?php

/*
 * <x-strux::sidebar variant="drawer">: navigation on phones. A struxDialog drawer at every width that closes itself at
 * md, never opens by itself, and has a close button. And the docked variants, drawers below lg.
 */

function drawer(string $extra = ''): string
{
    return Blade::render('<x-strux::sidebar id="mobile-nav" variant="drawer" ariaLabel="Menu" ' . $extra . '><x-strux::sidebar.item href="/" active>Home</x-strux::sidebar.item></x-strux::sidebar>');
}

describe('sidebar drawer', function () {
    it('is a struxDialog drawer that closes itself at md and never opens by itself', function () {
        $html = drawer();

        expect($html)->toMatch('/<dialog\s+id="mobile-nav"\s+data-strux-dialog\s+data-close-at="46.5rem"\s+x-data="struxDialog"/')
            ->toContain('wire:ignore.self')
            ->toContain('overlay-dialog overlay-drawer')
            ->not->toMatch('/<dialog[^>]*\sopen[\s>]/')->not->toContain('lg:block');
    });

    it('is a named dialog with the opaque surface', function () {
        expect(drawer())->toMatch('/<dialog[^>]*tabindex="-1"[^>]*class="[^"]*bg-subtle[^"]*"[^>]*aria-label="Menu"/')
            ->not->toContain('<aside');
    });

    it('has a close button for itself', function () {
        expect(drawer())->toMatch('/<button[^>]*aria-label="Close Menu"[^>]*data-strux-close/');
    });

    it('keeps its header slot beside the close button', function () {
        $html = Blade::render('<x-strux::sidebar id="mobile-nav" variant="drawer"><x-slot:header><span id="the-logo">Logo</span></x-slot:header></x-strux::sidebar>');

        expect($html)->toContain('id="the-logo"')->toContain('aria-label="Close Sidebar"');
    });

    it('adds no banner landmark: its header row is a div', function () {
        expect(drawer())->not->toContain('<header');
    });

    it('docks the default sidebar from lg, a drawer below it', function () {
        $html = Blade::render('<x-strux::sidebar id="nav" />');

        expect($html)->toMatch('/<dialog\s+id="nav"\s+data-strux-dialog\s+data-close-at="64rem"/')
            ->toContain('lg:block lg:translate-none')->not->toContain('Close Sidebar');
    });

    it('minifies the push-mini sidebar with a pressed toggle', function () {
        $html = Blade::render('<x-strux::sidebar id="nav" variant="push-mini"><x-strux::sidebar.item href="/">Home</x-strux::sidebar.item></x-strux::sidebar>');

        expect($html)->toContain('has-data-minified:w-16')
            ->toContain('x-data="struxMinify" x-bind:data-minified="minifiedState"')
            ->toMatch('/<button[^>]*x-on:click="toggle"[^>]*x-bind:aria-pressed="pressedState"[^>]*aria-label="Minify Navigation"/')
            // Minified, the row keeps its name; without a header the rows start below the toggle
            ->toMatch('/<span class="in-data-minified:sr-only[^"]*">Home<\/span>/')
            ->toMatch('/<nav class="[^"]*\bpt-12"/');
    });

    it('collapses a sidebar group with struxCollapsible, its ids from the label', function () {
        $html = Blade::render('<x-strux::sidebar.group label="Settings" collapsible><x-strux::sidebar.item href="/p">Profile</x-strux::sidebar.item></x-strux::sidebar.group>');

        expect($html)->toContain('x-data="struxCollapsible" data-open="true"')
            ->toMatch('/<button id="sidebar-group-settings-toggle"[^>]*aria-expanded="true"[^>]*aria-controls="sidebar-group-settings-content"/')
            ->toMatch('/<div id="sidebar-group-settings-content" role="region"\s+aria-labelledby="sidebar-group-settings-toggle"\s+x-show="open" x-collapse\.duration\.200ms/')
            ->not->toContain('x-cloak')->not->toContain('hs-accordion');
    });

    it('is the icon rail as a drawer below lg, docked from lg', function () {
        $html = Blade::render('<x-strux::sidebar-icon id="rail" />');

        expect($html)->toMatch('/<dialog\s+id="rail"\s+data-strux-dialog\s+data-close-at="64rem"/')
            ->toContain('lg:block lg:translate-none')->toContain('w-16');
    });
});
