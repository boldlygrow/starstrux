<?php

/*
 * Native controls follow the mode: date and month pickers, scrollbars and form widgets.
 */

it('sets color-scheme for each mode', function () {
    $css = __DIR__ . '/../../resources/css';

    expect((string) file_get_contents("{$css}/theme-light.css"))->toMatch('/:root \{[^}]*color-scheme: light;/')
        ->and((string) file_get_contents("{$css}/theme-dark.css"))->toMatch('/\.dark \{[^}]*color-scheme: dark;/');
});
