<?php

use BoldlyGrow\Starstrux\StarstruxServiceProvider;
use Illuminate\Support\ServiceProvider;

/*
 * The starter files an app publishes with `vendor:publish --tag=strux-starter`: under a strict CSP, the <style>
 * elements Livewire creates at runtime take the request's nonce from csp-nonce.js, which app.js imports first. No
 * Preline: Starstrux's interactive components are its own Alpine components.
 */

it('publishes the CSP nonce module with app.js, imported first, and no Preline', function () {
    $paths = ServiceProvider::pathsToPublish(StarstruxServiceProvider::class, 'strux-starter');
    $targets = array_map(fn (string $to): string => str_replace(base_path() . '/', '', $to), array_values($paths));
    $app = (string) file_get_contents(__DIR__ . '/../resources/stubs/resources/js/app.js');
    $module = (string) file_get_contents(__DIR__ . '/../resources/stubs/resources/js/csp-nonce.js');

    expect($targets)->toContain('resources/js/csp-nonce.js')->toContain('resources/js/app.js')
        ->and($app)->toContain("import './csp-nonce';")->not->toContain('preline')->not->toContain('HSStaticMethods')
        ->and((string) file_get_contents(__DIR__ . '/../resources/stubs/resources/css/app.css'))->not->toContain('preline')
        ->and($module)->toContain("document.querySelector('style[nonce], script[nonce]')?.nonce")
        ->toContain("element.setAttribute('nonce', nonce)");
});
