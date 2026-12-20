<?php

/*
 * <x-strux::card.menu>'s state and badges: before the "…" (an <x-strux::dropdown>), in order.
 */

describe('card menu state', function () {
    it('puts more badges before the state, in order, the state next to the "…"', function () {
        $html = $this->render('<x-strux::card.menu title="v2.4.1" status="info" status-label="Rolling Out"><x-slot:badges><x-strux::badge size="sm" rounded="md">Canary</x-strux::badge><x-strux::badge size="sm" rounded="md">Hotfix</x-strux::badge></x-slot:badges></x-strux::card.menu>');

        expect($html)->toMatch('/data-slot="card-badges".*Canary.*Hotfix.*Rolling Out.*<\/div>\s*<div\s+x-data="struxDropdown"/s');
    });

    it('makes a state with somewhere to go a soft button in its colours, on its own before the "…"', function () {
        $html = $this->render('<x-strux::card.menu title="Domain" status="warning" status-label="Not Verified" status-href="/verify" />');

        expect($html)->toMatch('/data-slot="card-badges"[^>]*>\s*<a\s[^>]*href="\/verify"[^>]*class="btn btn-warning-soft btn-sm shrink-0"[^>]*>.*?Not Verified.*?<\/a>\s*<\/div>\s*<div\s+x-data="struxDropdown"/s')
            ->not->toContain('role="group"');
    });
});
