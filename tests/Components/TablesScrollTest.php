<?php

/*
 * <x-strux::tables>' scroll area: focusable, named and given the kit's focus ring when labelled, and `relative`, so
 * screen-reader-only text stays inside it.
 */

it('makes a labelled scroll area a focusable, named region', function () {
    $html = $this->render('<x-strux::tables label="Invoices"><tbody><tr><td>INV-1</td></tr></tbody></x-strux::tables>');

    expect($html)->toMatch('/<div class="relative overflow-x-auto focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-control"\s+tabindex="0" role="region" aria-label="Invoices"\s*>/');
});

it('adds no tab stop without a label', function () {
    $html = $this->render('<x-strux::tables><tbody><tr><td>INV-1</td></tr></tbody></x-strux::tables>');

    expect($html)->toContain('<div class="relative overflow-x-auto"')->not->toContain('tabindex')->not->toContain('role="region"')
        ->not->toContain('focus-visible:-outline-offset-2');
});
