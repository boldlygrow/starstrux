<?php

/*
 * <x-strux::button-group> with a dropdown in it: the group passes its corners to the buttons inside the children
 * that wrap them (a tooltip, a dropdown).
 */

describe('button-group children', function () {
    it('joins a button with a tooltip and a dropdown in a group, passing the corners to the buttons inside them', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::button-group aria-label="Health">
                <x-strux::button size="sm" variant="secondary" icon="phosphor-warning" tone="warning" tooltip="Needs Attention" aria-label="Needs Attention" />
                <x-strux::dropdown icon="phosphor-dots-three-vertical" align="end" label="Health Actions" id="health-actions">
                    <x-strux::dropdown.item as="button">Check Again</x-strux::dropdown.item>
                </x-strux::dropdown>
            </x-strux::button-group>
        BLADE);

        preg_match('/<div\s+role="group"[^>]*?class="([^"]*)"/', html_entity_decode($html), $group);
        expect($group[1] ?? '')->toContain('[&>*:first-child:not(:only-child)_.btn]:rounded-r-none!')
            ->toContain('[&>*:last-child:not(:only-child)_.btn]:rounded-l-none!')
            ->toContain('[&>*:focus-within]:z-10')
            // the tooltip's wrapper comes first and the dropdown last, each holding its .btn
            // its first child is the tooltip's wrapper (the tooltip's script sits inside it), its last the dropdown
            ->and($html)->toMatch('/role="group"[^>]*>\s*<div\s+x-data="struxTooltip"\s+data-placement="top"[^>]*>\s*<button[^>]*class="btn btn-secondary btn-sm btn-icon-only"/s')
            ->toMatch('/<div\s+x-data="struxDropdown"[^>]*>\s*<div[^>]*>\s*<button\s+id="health-actions"[^>]*class="[^"]*btn btn-secondary btn-sm btn-icon-only/s')
            // the menu and its script stay inside the dropdown, so the dropdown is the group's last child
            ->toMatch('/<\/script>\s*<\/div>\s*<\/div>\s*<!-- End Button Group -->/');
    });
});
