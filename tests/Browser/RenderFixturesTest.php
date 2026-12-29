<?php

/*
 * Renders the browser fixtures (tests/Browser/fixtures/*.blade.php) into tests/Browser/build/*.html, each a page with
 * Starstrux's CSS, a strict Content Security Policy and Livewire's CSP build of Alpine, for the Playwright specs beside
 * this file. It runs only when asked (`npm run test:browser` sets STRUX_BROWSER_BUILD); in `composer test` it's skipped.
 */

use Illuminate\Support\Facades\Blade;

it('renders the browser fixtures', function () {
    if (! getenv('STRUX_BROWSER_BUILD')) {
        $this->markTestSkipped('Set STRUX_BROWSER_BUILD=1 (npm run test:browser) to render the browser fixtures.');
    }

    $dir = __DIR__;
    @mkdir("$dir/build", 0777, true);
    $only = getenv('STRUX_BROWSER_FIXTURE') ?: null;
    $rendered = 0;

    foreach (glob("$dir/fixtures/*.blade.php") as $fixture) {
        $name = basename($fixture, '.blade.php');
        if ($only !== null && $name !== $only) {
            continue;
        }

        $html = Blade::render(file_get_contents($fixture));
        file_put_contents("$dir/build/$name.html", strux_browser_page($name, $html));
        $rendered++;
    }

    expect($rendered)->toBeGreaterThan(0);
});

/**
 * One fixture as a page. A fixture that renders a whole document (a layout) keeps it, with the CSP, the CSS and
 * Livewire's script put in; a fragment is wrapped in a plain page on the shell's background.
 */
function strux_browser_page(string $name, string $html): string
{
    $csp = "default-src 'self'; script-src 'self' 'nonce-test-nonce'; style-src 'self' 'nonce-test-nonce'; "
        . "style-src-attr 'unsafe-inline'; img-src 'self' data:; font-src 'self' data:";
    $head = '<meta http-equiv="Content-Security-Policy" content="' . $csp . '">'
        . '<link rel="stylesheet" href="app.css">';
    // As in an app: the nonce helper first (Livewire injects <style> tags of its own), then Livewire's CSP build.
    $livewire = '<script src="/resources/stubs/resources/js/csp-nonce.js"></script>'
        . '<script src="/vendor/livewire/livewire/dist/livewire.csp.min.js" data-csrf="test" data-update-uri="/livewire/update" data-navigate-once="true"></script>';

    // The test app has no Google Fonts directive and no published Livewire assets: drop the one, point at the other.
    $html = preg_replace('/^\s*@googlefonts\(.*\)\s*$/m', '', $html);
    $html = preg_replace('#<script[^>]*src="[^"]*livewire[^"]*\.js[^"]*"[^>]*></script>#', '', $html);

    if (str_contains($html, '<html')) {
        $html = preg_replace('/<head>/', '<head>' . $head, $html, 1);

        return preg_replace('#</body>#', $livewire . '</body>', $html, 1);
    }

    return '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8">' . $head
        . '<title>' . e($name) . '</title></head>'
        . '<body class="bg-subtle text-default text-base"><main id="fixture" class="p-6">' . $html . '</main>'
        . $livewire . '</body></html>';
}
