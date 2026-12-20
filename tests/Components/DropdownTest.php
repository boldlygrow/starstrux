<?php

/*
 * <x-strux::dropdown>: the struxDropdown menu button. Its accessible names (the trigger is named by its visible
 * text, or by `label` when it shows none, and the menu is labelled by the trigger only when the trigger carries the
 * id the menu points at), the ARIA and data attributes the script works from, and its triggers. The behaviour is
 * in tests/Browser/dropdown.spec.js.
 */

describe('dropdown names', function () {
    it('names a trigger with text by its text', function () {
        $html = $this->render('<x-strux::dropdown id="sort" triggerLabel="Sort"><x-strux::dropdown.item href="#">Name</x-strux::dropdown.item></x-strux::dropdown>');

        expect($html)->toContain('id="sort"')->toContain('aria-label="Sort"')->toContain('aria-labelledby="sort"');
    });

    it('names an icon-only trigger "More Actions" by default, never "Dropdown"', function () {
        $html = $this->render('<x-strux::dropdown id="row" icon="phosphor-dots-three-vertical"><x-strux::dropdown.item href="#">Edit</x-strux::dropdown.item></x-strux::dropdown>');

        expect($html)->toContain('aria-label="More Actions"')->not->toContain('aria-label="Dropdown"');
    });

    it('takes the name of an icon-only trigger from label', function () {
        $html = $this->render('<x-strux::dropdown id="row" icon="phosphor-dots-three-vertical" label="Actions for Ada Lovelace"><x-strux::dropdown.item href="#">Edit</x-strux::dropdown.item></x-strux::dropdown>');

        expect($html)->toContain('aria-label="Actions for Ada Lovelace"')->toContain('aria-labelledby="row"');
    });

    it('keeps the visible text as the name when a label is also given', function () {
        $html = $this->render('<x-strux::dropdown id="sort" triggerLabel="Sort" label="Sort By"><x-strux::dropdown.item href="#">Name</x-strux::dropdown.item></x-strux::dropdown>');

        expect($html)->toContain('aria-label="Sort"')->not->toContain('aria-label="Sort By"');
    });

    it('labels the menu by a custom trigger that carries the id', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::dropdown id="more">
                <x-slot:trigger><button id="more" type="button" data-dropdown-trigger aria-label="More">…</button></x-slot:trigger>
                <x-strux::dropdown.item href="#">Archive</x-strux::dropdown.item>
            </x-strux::dropdown>
        BLADE);

        expect($html)->toContain('aria-labelledby="more"')->not->toMatch('/role="menu"[^>]*aria-label="/');
    });

    it('names the menu from label when a custom trigger lacks the id, instead of pointing at nothing', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::dropdown label="Page Actions">
                <x-slot:trigger><button type="button" data-dropdown-trigger aria-label="Page Actions">…</button></x-slot:trigger>
                <x-strux::dropdown.item href="#">Archive</x-strux::dropdown.item>
            </x-strux::dropdown>
        BLADE);

        expect($html)->not->toContain('aria-labelledby')->toMatch('/role="menu"\s+aria-orientation="vertical"\s+aria-label="Page Actions"/');
    });

    it('labels the page header\'s "…" menu by its button, named "{Title} Actions"', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::page-header title="Okta Connection">
                <x-slot:menu><x-strux::dropdown.item href="#">Rename</x-strux::dropdown.item></x-slot:menu>
            </x-strux::page-header>
        BLADE);

        preg_match('/<div[^>]*role="menu"[^>]*>/', $html, $menu);
        expect($menu[0] ?? '')->toContain('aria-labelledby="page-actions-okta-connection-actions"')
            ->and($html)->toMatch('/<button[^>]*id="page-actions-okta-connection-actions"[^>]*data-dropdown-trigger[^>]*aria-haspopup="menu"[^>]*aria-expanded="false"[^>]*aria-controls="page-actions-okta-connection-actions-menu"[^>]*aria-label="Okta Connection Actions"/');
    });
});

describe('dropdown trigger', function () {
    it('shows an icon-only dropdown trigger\'s name as a tooltip, and leaves a labelled trigger alone', function () {
        $icon = $this->render('<x-strux::dropdown icon="phosphor-dots-three-vertical" label="Row Actions" id="row"><x-strux::dropdown.item href="#">Edit</x-strux::dropdown.item></x-strux::dropdown>');
        $text = $this->render('<x-strux::dropdown triggerLabel="Sort" id="sort"><x-strux::dropdown.item href="#">Name</x-strux::dropdown.item></x-strux::dropdown>');

        expect($icon)->toMatch('/<div[^>]*>\s*<button\s+id="row"[^>]*data-dropdown-trigger/')->toMatch('/role="tooltip"[^>]*>\s*Row Actions\s*</')
            ->and($text)->toMatch('/x-data="struxDropdown"[^>]*>\s*<button\s+id="sort"/')->not->toContain('role="tooltip"');
    });

    it('sizes a dropdown\'s button trigger', function () {
        expect($this->render('<x-strux::dropdown nav trigger-label="Filter" size="md"><x-strux::dropdown.item href="/a">All</x-strux::dropdown.item></x-strux::dropdown>'))
            ->toMatch('/class="group\/dropdown-trigger btn btn-secondary\s*"/')
            ->and($this->render('<x-strux::dropdown icon="phosphor-dots-three-vertical" label="More" size="lg"><x-strux::dropdown.item href="/a">A</x-strux::dropdown.item></x-strux::dropdown>'))
            ->toContain('btn btn-secondary btn-lg btn-icon-only')
            ->and($this->render('<x-strux::dropdown icon="phosphor-dots-three-vertical" label="More"><x-strux::dropdown.item href="/a">A</x-strux::dropdown.item></x-strux::dropdown>'))
            ->toContain('btn btn-secondary btn-sm btn-icon-only');
    });
});

describe('dropdown behaviour hooks', function () {
    it('is a struxDropdown root holding the trigger and a popover menu that the trigger controls', function () {
        $html = $this->render('<x-strux::dropdown id="sort" trigger-label="Sort" class="ms-2"><x-strux::dropdown.item href="#">Name</x-strux::dropdown.item></x-strux::dropdown>');

        expect($html)
            ->toMatch('/^\s*<div\s+x-data="struxDropdown"\s+data-dropdown\s+data-state="closed"\s+data-placement="bottom-start"\s+data-auto-close="true"\s+class="relative inline-flex ms-2"/')
            ->toMatch('/<button\s+id="sort"\s+type="button"\s+data-dropdown-trigger[^>]*aria-haspopup="menu"\s+aria-expanded="false"\s+aria-controls="sort-menu"/')
            ->toMatch('/<div\s+id="sort-menu"\s+data-dropdown-menu\s+data-state="closed"\s+popover="manual"\s+tabindex="-1"/')
            ->toMatch('/role="menu"\s+aria-orientation="vertical"\s+aria-labelledby="sort"/')
            // the caret turns while the menu is open, from the trigger's aria-expanded
            ->toContain('group-aria-expanded/dropdown-trigger:rotate-180')
            ->not->toContain('hs-dropdown')
            ->not->toContain('--placement')
            ->and(substr_count($html, "window.Alpine.data('struxDropdown'"))->toBe(1);
    });

    it('includes its script once however many dropdowns a page has', function () {
        $html = $this->render('<x-strux::dropdown id="a" trigger-label="A">x</x-strux::dropdown><x-strux::dropdown id="b" trigger-label="B">y</x-strux::dropdown>');

        expect(substr_count($html, "window.Alpine.data('struxDropdown'"))->toBe(1)
            ->and($html)->toContain('<script nonce="test-nonce">');
    });

    it('maps align and the older placement names to a side and an edge', function () {
        expect($this->render('<x-strux::dropdown id="a" align="end">x</x-strux::dropdown>'))->toContain('data-placement="bottom-end"')
            ->and($this->render('<x-strux::dropdown id="a" placement="top-right">x</x-strux::dropdown>'))->toContain('data-placement="top-end"')
            ->and($this->render('<x-strux::dropdown id="a" placement="top-left">x</x-strux::dropdown>'))->toContain('data-placement="top-start"')
            ->and($this->render('<x-strux::dropdown id="a" placement="right-start">x</x-strux::dropdown>'))->toContain('data-placement="right-start"');
    });

    it('takes autoClose as true, inside, outside or false', function () {
        expect($this->render('<x-strux::dropdown id="a">x</x-strux::dropdown>'))->toContain('data-auto-close="true"')
            ->and($this->render('<x-strux::dropdown id="a" auto-close="inside">x</x-strux::dropdown>'))->toContain('data-auto-close="inside"')
            ->and($this->render('<x-strux::dropdown id="a" auto-close="outside">x</x-strux::dropdown>'))->toContain('data-auto-close="outside"')
            ->and($this->render('<x-strux::dropdown id="a" auto-close="false">x</x-strux::dropdown>'))->toContain('data-auto-close="false"')
            ->and($this->render('<x-strux::dropdown id="a" :auto-close="false">x</x-strux::dropdown>'))->toContain('data-auto-close="false"');
    });

    it('makes a panel of other controls a disclosure with :menu="false"', function () {
        $html = $this->render('<x-strux::dropdown id="f" trigger-label="Filter" :menu="false"><input type="checkbox" aria-label="Team"></x-strux::dropdown>');

        expect($html)->toContain('data-disclosure')
            ->not->toMatch('/<button[^>]*aria-haspopup/')
            ->toMatch('/<div\s+id="f-menu"[^>]*role="group"[^>]*aria-labelledby="f"/s')
            ->not->toContain('role="menu"');
    });

    it('derives a stable id from its names and items when none is given', function () {
        $blade = '<x-strux::dropdown label="Row Actions" icon="phosphor-dots-three-vertical"><x-strux::dropdown.item href="/edit/4">Edit</x-strux::dropdown.item></x-strux::dropdown>';
        preg_match('/<button\s+id="(dropdown-[0-9a-f]{10})"/', $this->render($blade), $id);

        expect($id)->not->toBeEmpty()
            ->and($this->render($blade))->toContain('id="' . $id[1] . '"')->toContain('aria-labelledby="' . $id[1] . '"')
            ->and($this->render('<x-strux::dropdown label="Row Actions" icon="phosphor-dots-three-vertical"><x-strux::dropdown.item href="/edit/5">Edit</x-strux::dropdown.item></x-strux::dropdown>'))
            ->not->toContain('id="' . $id[1] . '"');
    });

    it('takes every item out of the tab order, and marks a disabled one', function () {
        expect($this->render('<x-strux::dropdown.item href="/a">A</x-strux::dropdown.item>'))->toMatch('/<a\s+role="menuitem"\s+href="\/a"\s+tabindex="-1"/')
            ->and($this->render('<x-strux::dropdown.item as="button" disabled>B</x-strux::dropdown.item>'))
            ->toMatch('/<button\s+role="menuitem"\s+type="button"\s+disabled\s+tabindex="-1"\s+aria-disabled="true"/')
            ->and($this->render('<x-strux::dropdown.item href="/c" disabled>C</x-strux::dropdown.item>'))
            ->not->toContain('href=')->toContain('aria-disabled="true"');
    });

    it('takes a custom trigger, and keeps the legacy one working by its aria-haspopup', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::dropdown id="acct" align="end">
                <x-slot:trigger><button type="button" id="acct" aria-haspopup="menu" aria-expanded="false">Account</button></x-slot:trigger>
                <x-strux::dropdown.item href="/account">Account</x-strux::dropdown.item>
            </x-strux::dropdown>
        BLADE);

        expect($html)->toContain('aria-labelledby="acct"')->toContain('id="acct-menu"')->toContain('popover="manual"');
    });
});
