<?php

/*
 * <x-strux::floating.script>: window.struxPlaceFloating, the placement the menus, tooltips, popovers and the select
 * share. Its behaviour is in tests/Browser/floating.spec.js; these check where it's defined and who loads it.
 */

$source = fn (string $view): string => (string) file_get_contents(__DIR__ . '/../../resources/views/components/' . $view . '.blade.php');

it('defines window.struxPlaceFloating once, in a nonced script behind a guard', function () {
    $html = $this->render('<x-strux::floating.script /><x-strux::floating.script />');

    expect(substr_count($html, 'window.struxPlaceFloating = (anchor, floating, options = {}) =>'))->toBe(2)
        ->and(substr_count($html, 'if (window.__struxFloating) {'))->toBe(2)
        ->and($html)->toMatch('/<script nonce="[^"]+">/')
        ->toContain("const { placement = 'bottom', gap = 8, margin = 8, flip = 'fit', matchWidth = false, maxHeight = false, minHeight = 0 } = options;");
});

it('is the only placement: the menu, tooltip and select scripts load it first and keep no copy of their own', function () use ($source) {
    foreach (['dropdown/script', 'tooltip/script', 'select/script'] as $view) {
        $code = preg_replace('/\{\{--.*?--\}\}/s', '', $source($view));

        expect(strpos($code, '<x-strux::floating.script />'))->toBeLessThan(strpos($code, '<script @cspNonce>'), $view)
            ->and($code)->toContain('window.struxPlaceFloating(')
            ->not->toMatch('/const struxPlace(Floating)? =/');
    }
});

it('passes each widget its own rules', function () use ($source) {
    expect($source('dropdown/script'))->toContain("placement: root.dataset.placement || 'bottom-start',", 'gap: Number(root.dataset.offset || 8),', "flip: 'room',", 'maxHeight: true,')
        ->and($source('tooltip/script'))->toContain("{ placement: root.dataset.placement || 'top', gap: 6 }", "{ placement: root.dataset.placement || 'top', gap: 8 }")
        ->and($source('select/script'))->toContain("flip: fixed ? 'fit' : 'room',", "matchWidth: root.dataset.width !== 'auto',", 'minHeight: 96,');
});

it('runs before the widgets on a page that has them, and the app layout loads it before their scripts', function () use ($source) {
    $html = $this->render(<<<'BLADE'
        <x-strux::tooltip text="Export the View"><button type="button">Export</button></x-strux::tooltip>
        <x-strux::select name="region" aria-label="Region" :options="['fra' => 'Frankfurt', 'ams' => 'Amsterdam']" />
        <x-strux::dropdown id="actions" trigger-label="Actions"><x-strux::dropdown.item href="#a">Archive</x-strux::dropdown.item></x-strux::dropdown>
    BLADE);
    $first = strpos($html, 'window.struxPlaceFloating = ');
    $layout = $source('layouts/app/index');

    expect($first)->not->toBeFalse()
        ->toBeLessThan(strpos($html, "Alpine.data('struxTooltip'"))
        ->toBeLessThan(strpos($html, "Alpine.data('struxSelect'"))
        ->toBeLessThan(strpos($html, "Alpine.data('struxDropdown'"))
        ->and(strpos($layout, '<x-strux::floating.script />'))
        ->toBeLessThan(strpos($layout, '<x-strux::tooltip.script />'))
        ->toBeLessThan(strpos($layout, '<x-strux::select.script />'))
        ->toBeLessThan(strpos($layout, '<x-strux::dropdown.script />'));
});
