<?php

use Illuminate\Support\Str;

/*
 * <x-strux::team-table> and its parts. Structure and contract only (tags, attributes, the classes that carry a
 * prop's effect), so restyling doesn't break these.
 */

$examples = function (string $view): string {
    $source = file_get_contents(dirname(__DIR__, 2) . "/resources/views/components/team-table/{$view}.blade.php");
    preg_match('/\{\{--(.*?)--\}\}/s', $source, $doc);

    return Str::after($doc[1], "\n    Examples\n");
};

describe('team-table', function () {
    it('renders a semantic table with the default headings', function () {
        $html = $this->render('<x-strux::team-table><tr><td>Row</td></tr></x-strux::team-table>');

        expect($html)
            ->toContain('data-slot="team-table"')
            ->toContain('overflow-x-auto')
            ->toMatch('/<th scope="col"[^>]*>Team<\/th>/')
            ->toMatch('/<th scope="col"[^>]*>Description<\/th>/')
            ->toMatch('/<th scope="col"[^>]*>Members<\/th>/')
            ->toMatch('/<th scope="col"[^>]*><span class="sr-only">Actions<\/span><\/th>/')
            ->toMatch('/<tbody[^>]*>\s*<tr><td>Row<\/td><\/tr>\s*<\/tbody>/')
            ->not->toContain('<caption');

        expect(substr_count($html, 'scope="col"'))->toBe(4);
    });

    it('takes custom headings and a screen-reader caption', function () {
        $html = $this->render(
            '<x-strux::team-table caption="Teams you can join" :headings="$headings" />',
            ['headings' => ['Squad', 'Mission', 'People', 'Manage']],
        );

        expect($html)
            ->toContain('<caption class="sr-only">Teams you can join</caption>')
            ->toMatch('/>Squad<\/th>/')
            ->toMatch('/>Mission<\/th>/')
            ->toMatch('/>People<\/th>/')
            ->toContain('<span class="sr-only">Manage</span>')
            ->not->toContain('>Team</th>');
    });

    it('falls back to the default for a missing heading', function () {
        $html = $this->render('<x-strux::team-table :headings="[\'Squad\']" />');

        expect($html)->toMatch('/>Squad<\/th>/')->toMatch('/>Description<\/th>/')->toContain('sr-only">Actions');
    });

    it('stacks the toolbar, the table and the footer, attributes on the root', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::team-table id="teams" class="mt-2">
                <x-slot:toolbar><div>Toolbar</div></x-slot:toolbar>
                <x-slot:footer><p>Footer</p></x-slot:footer>
            </x-strux::team-table>
        BLADE);

        expect($html)
            ->toMatch('/^\s*<div data-slot="team-table"[^>]*class="[^"]*mt-2/')
            ->toMatch('/^\s*<div data-slot="team-table"[^>]*id="teams"/')
            ->toMatch('/Toolbar.*<table.*<\/table>.*Footer/s');
    });
});

describe('team-table.row', function () {
    it('renders the four cells with name, tags, description, meta and members', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::team-table.row
                name="platform"
                href="/teams/platform"
                icon="phosphor-hash"
                :tags="['Infrastructure', 'On call']"
                description="Runs the stations."
                meta="Updated 2026-11-30"
                :avatars="[['initials' => 'AH', 'alt' => 'Amanda Harvey'], ['src' => '/lc.jpg', 'alt' => 'Lewis Clarke']]"
                wire:key="team-1"
            />
        BLADE);

        expect($html)
            ->toMatch('/^\s*<tr data-slot="team-table-row" wire:key="team-1"/')
            ->and(substr_count($html, '<td'))->toBe(4);

        expect($html)
            ->toMatch('/<a\s+href="\/teams\/platform"[^>]*>\s*<svg[^>]*aria-hidden="true"[^>]*>.*<span>platform<\/span>\s*<\/a>/s')
            ->toMatch('/<li>\s*<span[^>]*>\s*<span>Infrastructure<\/span>/')
            ->toContain('<span>On call</span>')
            ->toContain('<p class="font-normal text-subtle">Runs the stations.</p>')
            ->toContain('Updated 2026-11-30')
            ->toContain('<span class="sr-only">Amanda Harvey, Lewis Clarke</span>')
            ->toMatch('/<div class="flex items-center gap-1.5"\s+aria-hidden="true"\s*>/')
            ->toContain('AH')
            ->toContain('src="/lc.jpg" alt=""')
            ->not->toContain('aria-label="Amanda Harvey"');
    });

    it('shows a plain name without href, and the slot when description is empty', function () {
        $html = $this->render('<x-strux::team-table.row name="data"><em>Warehouse</em></x-strux::team-table.row>');

        expect($html)
            ->toMatch('/<span class="inline-flex[^"]*">\s*<span>data<\/span>/')
            ->not->toContain('<a ')
            ->toContain('<em>Warehouse</em>')
            ->not->toContain('<ul')
            ->not->toContain('avatar');
    });

    it('prefers the description prop over the slot', function () {
        $html = $this->render('<x-strux::team-table.row name="data" description="Prop">Slot</x-strux::team-table.row>');

        expect($html)->toContain('Prop')->not->toContain('Slot');
    });

    it('caps the faces at maxAvatars and counts the rest', function () {
        $avatars = array_map(fn ($i) => ['initials' => "M{$i}", 'alt' => "Member {$i}"], range(1, 6));
        $html = $this->render('<x-strux::team-table.row name="data" :avatars="$avatars" :max-avatars="3" />', ['avatars' => $avatars]);

        expect($html)
            ->toContain('M3')
            ->not->toContain('>M4<')
            ->not->toMatch('/\s+M4\s+/')
            ->toMatch('/<span class="[^"]*text-subtle[^"]*">\+3<\/span>/')
            ->toContain('Member 1, Member 2, Member 3, Member 4, Member 5, Member 6');
    });

    it('shows the last face instead of a +1', function () {
        $avatars = array_map(fn ($i) => ['initials' => "M{$i}", 'alt' => "Member {$i}"], range(1, 5));
        $html = $this->render('<x-strux::team-table.row name="data" :avatars="$avatars" />', ['avatars' => $avatars]);

        expect($html)->toContain('M5')->not->toContain('+1');
    });

    it('leaves faces without names readable', function () {
        $html = $this->render('<x-strux::team-table.row name="data" :avatars="[[\'initials\' => \'AB\']]" />');

        expect($html)->toContain('AB')->not->toContain('aria-hidden')->not->toContain('sr-only');
    });

    it('replaces the faces with the members slot', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::team-table.row name="data" :avatars="[['initials' => 'AB', 'alt' => 'A B']]">
                <x-slot:members><span>12 people</span></x-slot:members>
            </x-strux::team-table.row>
        BLADE);

        expect($html)->toContain('<span>12 people</span>')->not->toContain('AB');
    });

    it('ends the row with the actions and a named menu', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::team-table.row name="platform" href="/teams/platform">
                <x-slot:actions><button type="button">Leave Team</button></x-slot:actions>
                <x-slot:menu><x-strux::dropdown.item as="button">Edit Team</x-strux::dropdown.item></x-slot:menu>
            </x-strux::team-table.row>
        BLADE);

        preg_match('/id="(team-row-[0-9a-f]+-menu)"/', $html, $id);

        expect($id)->not->toBeEmpty()
            ->and($html)
            ->toContain('<button type="button">Leave Team</button>')
            ->toContain('x-data="struxDropdown"')
            ->toMatch('/<button[^>]*data-dropdown-trigger/')
            ->toContain('aria-controls="' . $id[1] . '-menu"')
            ->toContain('aria-haspopup="menu"')
            ->toContain('aria-expanded="false"')
            ->toContain('aria-label="Actions for platform"')
            ->toContain('role="menu"')
            ->toContain('aria-labelledby="' . $id[1] . '"')
            ->toContain('Edit Team');

        $again = $this->render('<x-strux::team-table.row name="platform" href="/teams/platform"><x-slot:menu>x</x-slot:menu></x-strux::team-table.row>');
        expect($again)->toContain('id="' . $id[1] . '"');
    });

    it('has no menu button without the menu slot', function () {
        $html = $this->render('<x-strux::team-table.row name="platform" />');

        expect($html)->not->toContain('struxDropdown')->not->toContain('aria-haspopup');
    });
});

describe('team-table.toolbar', function () {
    it('puts filters and search at the start and the actions at the end', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::team-table.toolbar class="mb-2">
                <x-slot:filters><div>Filters</div></x-slot:filters>
                <x-slot:search><input type="search"></x-slot:search>
                <button type="button">Add Team</button>
            </x-strux::team-table.toolbar>
        BLADE);

        expect($html)
            ->toMatch('/data-slot="team-table-toolbar" class="[^"]*flex-wrap[^"]*mb-2/')
            ->toMatch('/Filters.*<input type="search">.*<div class="ms-auto[^"]*">\s*<button type="button">Add Team/s');
    });

    it('drops the empty groups', function () {
        $html = $this->render('<x-strux::team-table.toolbar><button type="button">Add</button></x-strux::team-table.toolbar>');
        $bare = $this->render('<x-strux::team-table.toolbar><x-slot:search><input></x-slot:search></x-strux::team-table.toolbar>');

        expect($html)->not->toContain('min-w-0 flex-wrap')
            ->and($bare)->not->toContain('ms-auto');
    });
});

describe('team-table.filters', function () {
    it('is a labelled group', function () {
        $html = $this->render('<x-strux::team-table.filters>x</x-strux::team-table.filters>');

        expect($html)->toMatch('/<div\s+data-slot="team-table-filters"[^>]*role="group" aria-label="Filters"/');
    });

    it('takes a label, and lets an aria-label or role passed in win', function () {
        $labelled = $this->render('<x-strux::team-table.filters label="Filter Teams" />');
        $override = $this->render('<x-strux::team-table.filters label="Ignored" aria-label="Filter teams" role="tablist" />');

        expect($labelled)->toContain('aria-label="Filter Teams"')
            ->and($override)->toContain('aria-label="Filter teams"')->toContain('role="tablist"')
            ->not->toContain('Ignored')->not->toContain('role="group"');
    });
});

describe('team-table.filter', function () {
    it('is a toggle button that reports its state', function () {
        $on = $this->render('<x-strux::team-table.filter active wire:click="filter(\'all\')">All</x-strux::team-table.filter>');
        $off = $this->render('<x-strux::team-table.filter>Archived</x-strux::team-table.filter>');

        expect($on)
            ->toMatch('/<button\s+data-slot="team-table-filter"\s+type="button"\s+aria-pressed="true"/')
            ->toContain('wire:click="filter(\'all\')"')
            ->toContain('bg-base')
            ->toContain('focus-visible:outline-2')
            ->and($off)->toContain('aria-pressed="false"')->not->toContain('bg-base');
    });

    it('is a link with href, current when active', function () {
        $on = $this->render('<x-strux::team-table.filter href="?state=open" active>Open</x-strux::team-table.filter>');
        $off = $this->render('<x-strux::team-table.filter href="?state=archived">Archived</x-strux::team-table.filter>');

        expect($on)->toMatch('/<a\s+data-slot="team-table-filter"\s+href="\?state=open"\s+aria-current="page"/')
            ->not->toContain('aria-pressed')
            ->and($off)->toContain('href="?state=archived"')->not->toContain('aria-current');
    });

    it('shows a count after the label, zero included', function () {
        $html = $this->render('<x-strux::team-table.filter :count="12">Open</x-strux::team-table.filter>');
        $zero = $this->render('<x-strux::team-table.filter :count="0">Open</x-strux::team-table.filter>');
        $none = $this->render('<x-strux::team-table.filter>Open</x-strux::team-table.filter>');

        expect($html)->toMatch('/Open\s*<span class="[^"]*tabular-nums">12<\/span>/')
            ->and($zero)->toContain('tabular-nums">0</span>')
            ->and($none)->not->toContain('tabular-nums');
    });
});

it('renders the docblock examples', function (string $view, array $expected) use ($examples) {
    $html = $this->render($examples($view));

    foreach ($expected as $text) {
        expect($html)->toContain($text);
    }
})->with([
    'index' => ['index', ['Teams you belong to or can join', 'aria-label="Filter Teams"', 'Leave Team', 'aria-label="Actions for platform"', '>Squad</th>', '1 squad']],
    'row' => ['row', ['A team lead reviews your request.', 'Join Team', '+2', 'Uma Nair, Liam Perez, Gia Tran, Ken Sato, Ola Berg, Pat Quinn', 'Delete Team']],
    'toolbar' => ['toolbar', ['data-strux-open="add-team-modal"', 'aria-pressed="true"', 'Sort']],
    'filters' => ['filters', ['aria-label="Filter Teams"', 'aria-current="page"', 'tabular-nums">3</span>']],
    'filter' => ['filter', ['aria-pressed="true"', 'wire:click="filter(\'archived\')"', 'href="?state=open"']],
]);
