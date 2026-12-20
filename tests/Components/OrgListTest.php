<?php

/*
 * <x-strux::org-list> and its rows: list semantics, the name link, the logo order, and the Leave button's dialog hook.
 */

describe('org-list', function () {
    it('renders a list that keeps its list role, with attributes on the <ul>', function () {
        $html = $this->render('<x-strux::org-list class="max-w-lg" id="orgs"><li>Row</li></x-strux::org-list>');

        expect($html)
            ->toMatch('/<ul role="list" class="[^"]*\bmax-w-lg\b"[^>]*id="orgs">\s*<li>Row<\/li>\s*<\/ul>/');
    });
});

describe('org-list.item', function () {
    it('renders a <li> with the name as a link and the slot as the membership line', function () {
        $html = $this->render('<x-strux::org-list.item name="Northwind" href="/orgs/northwind">Owner · 4 projects</x-strux::org-list.item>');

        expect($html)
            ->toMatch('/^\s*<li/')
            ->toMatch('/<p[^>]*>\s*<a href="\/orgs\/northwind"[^>]*>Northwind<\/a>\s*<\/p>/')
            ->toMatch('/<p[^>]*text-subtle[^>]*>Owner · 4 projects<\/p>/');
    });

    it('renders the name as text without href, and no membership line without a slot', function () {
        $html = $this->render('<x-strux::org-list.item name="Acme Corp" />');

        expect($html)
            ->not->toContain('<a ')
            ->toMatch('/<p[^>]*>\s*Acme Corp\s*<\/p>/')
            ->and(preg_match_all('/<p\b/', $html))->toBe(1);
    });

    it('takes the logo from the slot first, in a hidden 32px box', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::org-list.item name="Northwind" logo-src="/img/orgs/northwind.svg" initials="NW">
                <x-slot:logo><svg data-test="logo"></svg></x-slot:logo>
            </x-strux::org-list.item>
        BLADE);

        expect($html)
            ->toMatch('/<span class="[^"]*\bsize-8\b[^"]*" aria-hidden="true"><svg data-test="logo"><\/svg><\/span>/')
            ->not->toContain('/img/orgs/northwind.svg')
            ->not->toContain('NW');
    });

    it('falls back to logoSrc with logoAlt, then to initials', function () {
        expect($this->render('<x-strux::org-list.item name="Globex" logo-src="/img/orgs/globex.svg" logo-alt="Globex logo" initials="GX" />'))
            ->toMatch('/<img src="\/img\/orgs\/globex\.svg" alt="Globex logo"/')
            ->not->toContain('GX')
            ->and($this->render('<x-strux::org-list.item name="Globex" logo-src="/img/orgs/globex.svg" />'))
            ->toContain('alt=""')
            ->and($this->render('<x-strux::org-list.item name="Globex" initials="GX" />'))
            ->toMatch('/aria-hidden="true">\s*<span[^>]*>\s*GX\s*<\/span>/');
    });

    it('opens the leave dialog from a Leave button named for the organization', function () {
        $html = $this->render('<x-strux::org-list.item name="Northwind" leave-modal="#leave-organization" />');

        expect($html)
            ->toMatch('/<button[^>]*type="button"[^>]*data-strux-open="leave-organization"/')
            ->toContain('aria-haspopup="dialog"')
            ->toContain('aria-label="Leave Northwind"')
            ->toMatch('/>\s*Leave\s*</');
    });

    it('labels the Leave button from leaveLabel', function () {
        expect($this->render('<x-strux::org-list.item name="Northwind" leave-modal="#leave" leave-label="Leave Organization" />'))
            ->toContain('aria-label="Leave Organization Northwind"')
            ->toContain('Leave Organization');
    });

    it('renders no action without leaveModal or the actions slot', function () {
        expect($this->render('<x-strux::org-list.item name="Northwind" />'))->not->toContain('<button');
    });

    it('lets the actions slot replace the Leave button', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::org-list.item name="Acme Corp" leave-modal="#leave">
                <x-slot:actions><a href="/orgs/acme/settings" data-test="manage">Manage</a></x-slot:actions>
            </x-strux::org-list.item>
        BLADE);

        expect($html)->toContain('data-test="manage"')->not->toContain('data-strux-open');
    });

    it('merges attributes onto the <li>', function () {
        expect($this->render('<x-strux::org-list.item name="A" class="bg-muted" wire:key="org-1" />'))
            ->toMatch('/<li class="[^"]*\bbg-muted\b"[^>]*wire:key="org-1"/');
    });
});

describe('org-list docblock examples', function () {
    it('renders the list example', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::org-list>
                <x-strux::org-list.item name="Northwind" href="/orgs/northwind" logo-src="/img/orgs/northwind.svg" leave-modal="#leave-organization">
                    Owner · 4 projects
                </x-strux::org-list.item>
                <x-strux::org-list.item name="Globex" href="/orgs/globex" initials="GX" leave-modal="#leave-organization">
                    Member · 1 project
                </x-strux::org-list.item>
            </x-strux::org-list>
        BLADE);

        expect(substr_count($html, '<li'))->toBe(2)
            ->and(substr_count($html, 'data-strux-open="leave-organization"'))->toBe(2);
    });

    it('renders the custom-action example', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::org-list class="max-w-lg">
                <x-strux::org-list.item name="Acme Corp" href="/orgs/acme" initials="AC">
                    Admin · 12 projects
                    <x-slot:actions>
                        <x-strux::button text="Manage" variant="secondary-outline" size="sm" as="a" href="/orgs/acme/settings" />
                    </x-slot:actions>
                </x-strux::org-list.item>
            </x-strux::org-list>
        BLADE);

        expect($html)->toContain('href="/orgs/acme/settings"')->toContain('Admin · 12 projects');
    });

    it('renders the item examples', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::org-list>
                <x-strux::org-list.item name="Northwind" href="/orgs/northwind" leave-modal="#leave-organization">
                    <x-slot:logo><svg viewBox="0 0 32 32"></svg></x-slot:logo>
                    Owner · 4 projects
                </x-strux::org-list.item>
                <x-strux::org-list.item name="Globex" href="/orgs/globex" logo-src="/img/orgs/globex.svg" leave-modal="#leave-organization">
                    Member · 1 project
                </x-strux::org-list.item>
                <x-strux::org-list.item name="Acme Corp" initials="AC">
                    Admin · 12 projects
                    <x-slot:actions>
                        <x-strux::button text="Manage" variant="secondary-outline" size="sm" as="a" href="/orgs/acme/settings" />
                    </x-slot:actions>
                </x-strux::org-list.item>
            </x-strux::org-list>
        BLADE);

        expect(substr_count($html, '<li'))->toBe(3)->and($html)->toContain('viewBox="0 0 32 32"');
    });
});
