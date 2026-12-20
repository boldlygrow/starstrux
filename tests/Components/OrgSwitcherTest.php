<?php

/*
 * <x-strux::org-switcher> and its item and action rows: the menu button it's built on, the trigger's accessible name,
 * placements, and each prop and slot. Structure, not class strings, except where a class carries the contract.
 */

// The path data of a Phosphor icon, to tell which icon rendered.
function orgSwitcherIconPath(string $name): string
{
    preg_match('/ d="([^"]+)"/', svg($name)->toHtml(), $path);

    return $path[1];
}

describe('org-switcher', function () {
    it('is a menu button whose menu is labelled by the trigger', function () {
        $html = $this->render('<x-strux::org-switcher name="Northwind" id="switcher" />');

        expect($html)
            ->toMatch('/<div\s+x-data="struxDropdown"\s+data-dropdown/')
            ->toMatch('/<button[^>]*id="switcher"/')
            ->toMatch('/<button[^>]*\bdata-dropdown-trigger\b/')
            ->toContain('aria-haspopup="menu"')
            ->toContain('aria-expanded="false"')
            ->toContain('aria-controls="switcher-menu"')
            ->toMatch('/<div\s+id="switcher-menu"\s+data-dropdown-menu[^>]*popover="manual"[^>]*role="menu"\s+aria-orientation="vertical"\s+aria-labelledby="switcher"/s')
            ->toContain('<div role="group">');
    });

    it('defaults the id to one from the name, shared by the trigger and the menu and stable across renders', function () {
        $html = $this->render('<x-strux::org-switcher name="Northwind Traders" />');

        expect($html)->toMatch('/<button[^>]*id="org-switcher-northwind-traders"/')
            ->toContain('aria-labelledby="org-switcher-northwind-traders"');
    });

    it('names the trigger with its visible text first, then the hidden label', function () {
        $html = $this->render('<x-strux::org-switcher name="Northwind" meta="northwind.example" />');
        preg_match('/<button.*?<\/button>/s', $html, $trigger);

        expect($trigger[0])
            ->not->toContain('aria-label=')
            ->toMatch('/>Northwind<.*>northwind\.example<.*<span class="sr-only">, switch workspace<\/span>/s');
    });

    it('takes the hidden part of the name from label', function () {
        $html = $this->render('<x-strux::org-switcher name="Acme Corp" label="switch organization" />');

        expect($html)->toContain('<span class="sr-only">, switch organization</span>');
    });

    it('opens a full-width sidebar trigger from the start edge whatever align says', function () {
        $html = $this->render('<x-strux::org-switcher name="Northwind" align="end" />');

        expect($html)
            ->toContain('data-placement="bottom-start"')
            ->toMatch('/<div[^>]*data-dropdown[^>]*class="[^"]*\bw-full\b/')
            ->toMatch('/<button[^>]*class="[^"]*\bw-full\b/');
    });

    it('lines a top-nav menu up with the end edge by default, the start edge on request', function () {
        expect($this->render('<x-strux::org-switcher name="Northwind" placement="top-nav" />'))
            ->toContain('data-placement="bottom-end"')
            ->and($this->render('<x-strux::org-switcher name="Northwind" placement="top-nav" align="start" />'))
            ->toContain('data-placement="bottom-start"');
    });

    it('drops the meta in top-nav and hides the name only visually, below sm', function () {
        $html = $this->render('<x-strux::org-switcher name="Northwind" meta="northwind.example" placement="top-nav" />');

        expect($html)
            ->not->toContain('northwind.example')
            ->toMatch('/<span class="sr-only[^"]*sm:not-sr-only[^"]*">Northwind<\/span>/')
            ->not->toMatch('/<div[^>]*data-dropdown[^>]*class="[^"]*\bw-full\b/');
    });

    it('sets the menu\'s auto-close from autoClose, inside by default', function () {
        expect($this->render('<x-strux::org-switcher name="Northwind" />'))->toContain('data-auto-close="inside"')
            ->and($this->render('<x-strux::org-switcher name="Northwind" auto-close="false" />'))->toContain('data-auto-close="false"')
            ->and($this->render('<x-strux::org-switcher name="Northwind" auto-close="outside" />'))->toContain('data-auto-close="outside"');
    });

    it('draws the logo from src or initials as a decorative avatar', function () {
        expect($this->render('<x-strux::org-switcher name="Northwind" src="/img/orgs/northwind.svg" />'))
            ->toMatch('/<span[^>]*aria-hidden="true">\s*<img[^>]*src="\/img\/orgs\/northwind\.svg"[^>]*alt=""/')
            ->and($this->render('<x-strux::org-switcher name="Globex" initials="GX" />'))
            ->toMatch('/aria-hidden="true">\s*<span[^>]*>\s*GX\s*<\/span>/');
    });

    it('renders no avatar without src, initials or a logo', function () {
        $html = $this->render('<x-strux::org-switcher name="Northwind" />');
        preg_match('/<button.*?<\/button>/s', $html, $trigger);

        // The caret is the trigger's only decorative element
        expect($trigger[0])->not->toContain('<img')
            ->and(substr_count($trigger[0], 'aria-hidden="true"'))->toBe(1);
    });

    it('lets the logo slot replace the avatar', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::org-switcher name="Northwind" src="/img/orgs/northwind.svg">
                <x-slot:logo><svg class="size-8 shrink-0" data-test="logo" aria-hidden="true"></svg></x-slot:logo>
            </x-strux::org-switcher>
        BLADE);

        expect($html)->toContain('data-test="logo"')->not->toContain('/img/orgs/northwind.svg');
    });

    it('puts items in the group and the footer after it', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::org-switcher name="Northwind">
                <x-strux::org-switcher.item href="/a">Northwind</x-strux::org-switcher.item>
                <x-slot:footer><x-strux::org-switcher.action href="/orgs/create">New Organization</x-strux::org-switcher.action></x-slot:footer>
            </x-strux::org-switcher>
        BLADE);

        expect($html)->toMatch('/<div role="group">\s*<a[^>]*role="menuitemradio".*<\/div>\s*<div role="separator".*New Organization/s');
    });

    it('merges attributes onto the dropdown root', function () {
        $html = $this->render('<x-strux::org-switcher name="Northwind" class="mt-2" wire:key="switcher" />');

        expect($html)->toMatch('/<div\s+x-data="struxDropdown"[^>]*class="[^"]*\bmt-2\b"[^>]*wire:key="switcher"/');
    });
});

describe('org-switcher.item', function () {
    it('is a link marked as a menuitemradio, not checked by default', function () {
        $html = $this->render('<x-strux::org-switcher.item href="/orgs/globex/switch">Globex</x-strux::org-switcher.item>');

        expect($html)
            ->toMatch('/<a\s+role="menuitemradio"\s+tabindex="-1"\s+aria-checked="false"\s+href="\/orgs\/globex\/switch"/')
            ->toContain('Globex')
            ->toMatch('/<svg aria-hidden="true" class="[^"]*\binvisible\b/');
    });

    it('checks the selected row and shows its check', function () {
        $html = $this->render('<x-strux::org-switcher.item href="/a" selected>Northwind</x-strux::org-switcher.item>');

        expect($html)
            ->toContain('aria-checked="true"')
            ->not->toContain('invisible')
            ->toContain(orgSwitcherIconPath('phosphor-check'));
    });

    it('renders a button with a type when as is button', function () {
        expect($this->render('<x-strux::org-switcher.item as="button" wire:click="switchTo(1)">Globex</x-strux::org-switcher.item>'))
            ->toMatch('/<button\s+role="menuitemradio"\s+tabindex="-1"\s+aria-checked="false"\s+type="button"/')
            ->toContain('wire:click="switchTo(1)"')
            ->not->toContain('href=')
            ->and($this->render('<x-strux::org-switcher.item as="button" type="submit">Globex</x-strux::org-switcher.item>'))
            ->toContain('type="submit"');
    });

    it('shows the meta line and the avatar', function () {
        $html = $this->render('<x-strux::org-switcher.item href="/a" initials="GX" meta="globex.example">Globex</x-strux::org-switcher.item>');

        expect($html)->toContain('globex.example')->toMatch('/aria-hidden="true">\s*<span[^>]*>\s*GX/');
    });

    it('lets the logo slot replace the avatar', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::org-switcher.item href="/a" initials="AC">
                <x-slot:logo><svg data-test="logo"></svg></x-slot:logo>
                Acme Corp
            </x-strux::org-switcher.item>
        BLADE);

        expect($html)->toContain('data-test="logo"')->not->toMatch('/>\s*AC\s*</');
    });

    it('merges attributes onto the row', function () {
        expect($this->render('<x-strux::org-switcher.item href="/a" class="custom-row" data-org="7">A</x-strux::org-switcher.item>'))
            ->toMatch('/<a[^>]*class="[^"]*\bcustom-row\b"[^>]*data-org="7"/');
    });
});

describe('org-switcher.action', function () {
    it('is a button menuitem under a separator by default', function () {
        $html = $this->render('<x-strux::org-switcher.action wire:click="logout">Sign Out</x-strux::org-switcher.action>');

        expect($html)
            ->toMatch('/<div role="separator"[^>]*><\/div>\s*<button\s+role="menuitem"\s+type="button"[^>]*wire:click="logout"/')
            ->toContain('Sign Out');
    });

    it('becomes a link when href is set, or when as is a', function () {
        expect($this->render('<x-strux::org-switcher.action href="/orgs/create">New Organization</x-strux::org-switcher.action>'))
            ->toMatch('/<a\s+role="menuitem"\s+href="\/orgs\/create"/')
            ->and($this->render('<x-strux::org-switcher.action as="a">Help</x-strux::org-switcher.action>'))
            ->toMatch('/<a\s+role="menuitem"/');
    });

    it('passes type through to the button', function () {
        expect($this->render('<x-strux::org-switcher.action type="submit">Sign Out</x-strux::org-switcher.action>'))
            ->toContain('type="submit"');
    });

    it('shows a leading icon and the meta text', function () {
        $html = $this->render('<x-strux::org-switcher.action icon="phosphor-gear" meta="ops@northwind.example">Settings</x-strux::org-switcher.action>');

        expect($html)
            ->toContain(orgSwitcherIconPath('phosphor-gear'))
            ->toMatch('/<span>Settings<\/span>\s*<span[^>]*text-subtle[^>]*>ops@northwind\.example<\/span>/');
    });

    it('disables the row through the dropdown item', function () {
        expect($this->render('<x-strux::org-switcher.action disabled>Sign Out</x-strux::org-switcher.action>'))
            ->toContain('disabled')
            ->toContain('aria-disabled="true"');
    });
});

describe('org-switcher docblock examples', function () {
    it('renders the sidebar example', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::app-sidebar.footer>
                <x-strux::org-switcher name="Northwind" meta="northwind.example" src="/img/orgs/northwind.svg">
                    <x-strux::org-switcher.item href="/orgs/northwind/switch" src="/img/orgs/northwind.svg" meta="northwind.example" selected>
                        Northwind
                    </x-strux::org-switcher.item>
                    <x-strux::org-switcher.item href="/orgs/globex/switch" initials="GX" meta="globex.example">
                        Globex
                    </x-strux::org-switcher.item>
                    <x-slot:footer>
                        <x-strux::org-switcher.action href="/orgs/create" icon="phosphor-plus-circle">
                            New Organization
                        </x-strux::org-switcher.action>
                        <x-strux::org-switcher.action wire:click="logout" meta="ops@northwind.example">
                            Sign Out
                        </x-strux::org-switcher.action>
                    </x-slot:footer>
                </x-strux::org-switcher>
            </x-strux::app-sidebar.footer>
        BLADE);

        expect(substr_count($html, 'role="menuitemradio"'))->toBe(2)
            ->and(substr_count($html, 'role="menuitem"'))->toBe(2)
            ->and(substr_count($html, 'aria-checked="true"'))->toBe(1)
            ->and($html)->toContain('Sign Out');
    });

    it('renders the top-nav example', function () {
        $organizations = collect([
            (object) ['id' => 1, 'name' => 'Acme Corp', 'logo_url' => null, 'domain' => 'acme.example'],
            (object) ['id' => 2, 'name' => 'Globex', 'logo_url' => '/img/orgs/globex.svg', 'domain' => 'globex.example'],
        ]);

        $html = $this->render(<<<'BLADE'
            <x-strux::org-switcher placement="top-nav" name="Acme Corp" initials="AC" label="switch organization" id="org-switcher">
                @foreach ($organizations as $organization)
                    <x-strux::org-switcher.item
                        :href="'/organizations/' . $organization->id . '/switch'"
                        :src="$organization->logo_url"
                        :meta="$organization->domain"
                        :selected="$organization->id === $current"
                    >{{ $organization->name }}</x-strux::org-switcher.item>
                @endforeach
                <x-slot:footer>
                    <x-strux::org-switcher.action href="/organizations" icon="phosphor-gear">
                        Manage Organizations
                    </x-strux::org-switcher.action>
                </x-slot:footer>
            </x-strux::org-switcher>
        BLADE, ['organizations' => $organizations, 'current' => 1]);

        expect($html)
            ->toContain('id="org-switcher"')
            ->toContain('href="/organizations/2/switch"')
            ->toContain('Manage Organizations')
            ->toContain(', switch organization');
    });

    it('renders the inline-logo example', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::org-switcher name="Northwind" meta="Enterprise plan">
                <x-slot:logo>
                    <svg class="size-8 shrink-0" viewBox="0 0 32 32" aria-hidden="true"></svg>
                </x-slot:logo>
                <x-strux::org-switcher.item href="/a" selected>Northwind</x-strux::org-switcher.item>
            </x-strux::org-switcher>
        BLADE);

        expect($html)->toContain('viewBox="0 0 32 32"')->toContain('Enterprise plan');
    });
});
