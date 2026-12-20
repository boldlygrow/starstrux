<?php

/*
 * <x-strux::activity-timeline.item>'s menu: the node becomes the menu button, named for the row, and its menu
 * (an <x-strux::dropdown>) is labelled by it.
 */

describe('activity-timeline menu', function () {
    it('makes the node a menu button named for the row, holding the menu\'s items', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::activity-timeline>
                <x-strux::activity-timeline.item tone="success" title="v2.4.1" at="2026-12-18 16:02">
                    <x-slot:menu>
                        <x-strux::dropdown.item href="/releases/v2.4.1">View Release Notes</x-strux::dropdown.item>
                        <x-strux::dropdown.item as="button">Roll Back to v2.4.1</x-strux::dropdown.item>
                    </x-slot:menu>
                </x-strux::activity-timeline.item>
            </x-strux::activity-timeline>
        BLADE);

        // The node holds a control, so it isn't hidden; the button opens beside it, and the menu takes its name
        expect($html)
            ->toMatch('/<span class="relative z-10 size-9\.5"\s*>\s*<div\s+x-data="struxDropdown"[^>]*data-placement="right-start"/')
            // named "{title} Actions", shown as a tooltip; its id (stable, from the row) labels the menu
            ->toMatch('/<button\s+type="button"\s+id="(atl-menu-[0-9a-f]+)"\s+data-dropdown-trigger\s+aria-controls="\1-menu"\s+class="[^"]*size-9\.5[^"]*rounded-lg[^"]*bg-emerald-500\/12[^"]*focus-visible:outline-control[^"]*"\s+aria-haspopup="menu"\s+aria-expanded="false"\s+aria-label="v2\.4\.1 Actions"/')
            ->toMatch('/role="tooltip"[^>]*>\s*v2\.4\.1 Actions\s*</')
            ->toMatch('/<div\s+id="(atl-menu-[0-9a-f]+)-menu"[^>]*popover="manual"[^>]*role="menu"\s+aria-orientation="vertical"\s+aria-labelledby="\1"/s')
            ->toMatch('/role="menuitem"[^>]*href="\/releases\/v2\.4\.1"[^>]*>.*?View Release Notes/s')
            ->toMatch('/<button\s+role="menuitem"[^>]*>.*?Roll Back to v2\.4\.1/s');
    });

    it('takes the button\'s name from menuLabel', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::activity-timeline>
                <x-strux::activity-timeline.item title="v2.4.1" menu-label="Actions for Release v2.4.1">
                    <x-slot:menu><x-strux::dropdown.item href="#">View Release Notes</x-strux::dropdown.item></x-slot:menu>
                </x-strux::activity-timeline.item>
            </x-strux::activity-timeline>
        BLADE);

        expect($html)->toContain('aria-label="Actions for Release v2.4.1"')->not->toContain('More for v2.4.1');
    });

    it('keeps the node decorative, with no menu, when the slot is empty', function () {
        $html = $this->render('<x-strux::activity-timeline><x-strux::activity-timeline.item title="v2.4.0" icon="phosphor-rocket-launch" /></x-strux::activity-timeline>');

        expect($html)
            ->toMatch('/<span class="relative z-10 size-9\.5"\s*aria-hidden="true"\s*>/')
            ->not->toContain('struxDropdown')
            ->not->toContain('aria-haspopup');
    });
});
