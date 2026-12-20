<?php

/*
 * <x-strux::page-header>'s actions: the main action, other actions and the outline "…" menu joined in one group.
 */

describe('page-header menu', function () {
    it('joins the page header\'s main action, its other actions and the outline "…" in one 38px group', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::page-header title="Workspaces" :crumbs="[]">
                <x-slot:actions><x-strux::button variant="secondary-outline" text="Repository" /></x-slot:actions>
                <x-slot:primary><x-strux::button variant="secondary-outline" text="New Workspace" /></x-slot:primary>
                <x-slot:menu><x-strux::dropdown.item href="/export">Export CSV</x-strux::dropdown.item></x-slot:menu>
            </x-strux::page-header>
        BLADE);

        preg_match('/<div\s+role="group"\s+data-button-size="md".*?<\/div>\s*<!-- End Button Group -->/s', $html, $group);
        expect($group[0] ?? '')->toContain('aria-label="Workspaces"')
            ->toMatch('/New Workspace.*Repository.*aria-label="Workspaces Actions"/s')
            ->toMatch('/<button[^>]*class="[^"]*\bbtn btn-secondary-outline btn-icon-only"[^>]*data-dropdown-trigger/s');
    });
});
