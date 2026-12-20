<?php

/*
 * <x-strux::sidebar> and <x-strux::sidebar-icon> are drawers over the page below lg, so their surface is opaque.
 */

it('gives the sidebar drawers an opaque surface, never a translucent one', function (string $blade) {
    $html = $this->render($blade);

    expect($html)->toContain('bg-subtle')->not->toMatch('/\bbg-black\/\d+/');
})->with([
    'sidebar' => '<x-strux::sidebar id="nav"><x-strux::sidebar.item href="/">Home</x-strux::sidebar.item></x-strux::sidebar>',
    'sidebar-icon' => '<x-strux::sidebar-icon id="rail" />',
    'sidebar-icon, level 2' => '<x-strux::sidebar-icon id="rail" :level="2" />',
]);
