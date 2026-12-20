<?php

describe('searchbox', function () {
    it('is a search field with a magnifier, its attributes on the input, and no combobox', function () {
        $html = $this->render('<x-strux::searchbox name="q" placeholder="e.g. billing" wire:model.live.debounce.200ms="query" />');

        expect($html)->toMatch('/<input[^>]*type="search"[^>]*>/')
            ->toMatch('/<input[^>]*id="search-q"/')
            ->toMatch('/<input[^>]*wire:model\.live\.debounce\.200ms="query"/')
            ->toMatch('/<input[^>]*aria-label="e\.g\. billing"/')
            ->not->toContain('combobox')
            ->not->toContain('data-hs-')
            ->not->toContain('role="region"');
    });

    it('shows a labelled panel of results only when there are some', function () {
        $html = $this->render('<x-strux::searchbox name="q"><a href="/teams/1">Billing</a></x-strux::searchbox>');

        expect($html)->toMatch('/<div id="search-q-results" role="region" aria-label="Search Results"[^>]*>\s*<a href="\/teams\/1">Billing<\/a>/');
    });
});
