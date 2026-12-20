<?php

/*
 * <x-strux::tabs> and <x-strux::card-tabs>: the struxTabs component. These hold the contract (ids, ARIA, the Alpine
 * bindings, the server-rendered selection), not class strings.
 */

describe('tabs', function () {
    $blade = <<<'BLADE'
        <x-strux::tabs id="account" label="Account Sections" class="mt-2">
            <x-slot:tabs>
                <x-strux::tabs.tab name="profile" active>Profile</x-strux::tabs.tab>
                <x-strux::tabs.tab name="security" :badge="2">Security</x-strux::tabs.tab>
            </x-slot:tabs>
            <x-strux::tabs.panel name="profile" active>Profile body</x-strux::tabs.panel>
            <x-strux::tabs.panel name="security">Security body</x-strux::tabs.panel>
        </x-strux::tabs>
    BLADE;

    it('is a struxTabs root around a named, horizontal tablist', function () use ($blade) {
        $html = $this->render($blade);

        expect($html)
            ->toMatch('/^<div x-data="struxTabs" data-strux-tabs class="mt-2">/')
            ->toMatch('/<div\s+id="account"\s+class="flex gap-x-1 "\s+aria-label="Account Sections"\s+role="tablist"\s+aria-orientation="horizontal"\s+x-on:keydown="tabsMove"/')
            ->toContain("window.Alpine.data('struxTabs'")
            ->not->toContain('hs-tab')
            ->not->toContain('data-hs-');
    });

    it('renders the selected tab in the tab order and the others out of it, each bound to struxTabs', function () use ($blade) {
        $html = $this->render($blade);

        expect($html)
            ->toMatch('/<button\s+type="button"\s+id="account-tab-profile"\s+role="tab"\s+aria-selected="true"\s+aria-controls="account-panel-profile"\s+tabindex="0"\s+x-on:click="tabsSelect"\s+x-bind:aria-selected="tabsAriaSelected"\s+x-bind:tabindex="tabsTabStop"/')
            ->toMatch('/id="account-tab-security"\s+role="tab"\s+aria-selected="false"\s+aria-controls="account-panel-security"\s+tabindex="-1"/')
            ->toMatch('/<span class="group-aria-selected:[^"]*">\s*2\s*<\/span>/');
    });

    it('renders panels labelled by their tab, hidden unless active', function () use ($blade) {
        $html = $this->render($blade);

        expect($html)
            ->toMatch('/<div\s+id="account-panel-profile"\s+role="tabpanel"\s+aria-labelledby="account-tab-profile"\s+x-bind:hidden="tabsPanelHidden"\s+x-bind:tabindex="tabsPanelStop"/')
            ->toMatch('/<div\s+id="account-panel-security"\s+role="tabpanel"\s+aria-labelledby="account-tab-security"\s+hidden\s+x-bind:hidden="tabsPanelHidden"/');
    });

    it('falls back to the tabs prefix on the tablist, the tabs and the panels alike', function () {
        $html = $this->render('<x-strux::tabs><x-slot:tabs><x-strux::tabs.tab name="a" active>A</x-strux::tabs.tab></x-slot:tabs><x-strux::tabs.panel name="a" active>x</x-strux::tabs.panel></x-strux::tabs>');

        expect($html)->toMatch('/id="tabs"\s+class="[^"]*"\s+aria-label="Tabs"/')
            ->toContain('id="tabs-tab-a"')
            ->toContain('aria-controls="tabs-panel-a"')
            ->toContain('id="tabs-panel-a"')
            ->not->toMatch('/id="tabs-[0-9a-f]{13}"/');
    });
});

describe('card-tabs', function () {
    $blade = <<<'BLADE'
        <x-strux::card-tabs name="org" active="members" aria-label="Organization" :tabs="[
            ['id' => 'overview', 'label' => 'Overview'],
            ['id' => 'members', 'label' => 'Members', 'badge' => 12],
        ]">
            <x-strux::card-tabs.panel id="overview">Overview body</x-strux::card-tabs.panel>
            <x-strux::card-tabs.panel id="members" active>Members body</x-strux::card-tabs.panel>
        </x-strux::card-tabs>
    BLADE;

    it('drives the tabs and the phone select from one struxTabs selection', function () use ($blade) {
        $html = $this->render($blade);

        expect($html)
            ->toMatch('/<div x-data="struxTabs" data-strux-tabs class="flex flex-col/')
            ->toMatch('/<select\s+id="org-select"\s+x-model="tabsSelected"/')
            ->toMatch('/<option\s+value="org-tab-members"\s+selected/')
            ->toMatch('/role="tablist"\s+aria-label="Organization"\s+aria-orientation="horizontal"\s+x-on:keydown="tabsMove"/')
            ->toMatch('/id="org-tab-members"\s+aria-controls="org-panel-members"\s+aria-selected="true"\s+tabindex="0"\s+x-on:click="tabsSelect"/')
            ->toMatch('/id="org-tab-overview"\s+aria-controls="org-panel-overview"\s+aria-selected="false"\s+tabindex="-1"/')
            ->not->toContain('data-hs-');
    });

    it('hides the panels that are not active, each bound to struxTabs', function () use ($blade) {
        $html = $this->render($blade);

        expect($html)
            ->toMatch('/id="org-panel-overview"\s+role="tabpanel"\s+aria-labelledby="org-tab-overview"\s+hidden\s+x-bind:hidden="tabsPanelHidden"/')
            ->toMatch('/id="org-panel-members"\s+role="tabpanel"\s+aria-labelledby="org-tab-members"\s+x-bind:hidden="tabsPanelHidden"/');
    });
});
