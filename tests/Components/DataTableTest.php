<?php

namespace BoldlyGrow\Starstrux\Tests\Components\DataTable;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;

/**
 * The examples in a component's docblock, one Blade string each. An example
 * starts at the docblock's base indent after a blank line; `//` caption lines
 * are dropped.
 */
function examples(string $file): array
{
    $source = (string) file_get_contents(__DIR__ . '/../../resources/views/components/data-table/' . $file . '.blade.php');
    preg_match('/\{\{--(.*?)--\}\}/s', $source, $doc);
    $examples = substr($doc[1], strpos($doc[1], "\n    Examples\n") + strlen("\n    Examples\n"));

    return array_map(
        fn (string $chunk) => trim((string) preg_replace('/^ {8}\/\/.*\n?/m', '', $chunk)),
        preg_split('/\n[ \t]*\n(?= {8}\S)/', rtrim($examples)),
    );
}

/** Data the examples reference. */
function exampleData(): array
{
    $customer = (object) ['name' => 'Amanda Harvey', 'email' => 'amanda@example.com'];
    $entry = (object) [
        'id' => 4,
        'title' => 'Clear Setup Guide',
        'body' => 'The guide got our first tenant running in under ten minutes.',
        'rating' => 4,
        'customer' => $customer,
        'created_at' => Carbon::parse('2026-10-14 11:20:00', 'UTC'),
    ];

    return [
        'feedback' => new LengthAwarePaginator([$entry], 30, 10, 1, ['path' => '/feedback']),
        'tenants' => new LengthAwarePaginator([], 1379, 25, 1, ['path' => '/tenants']),
        'entry' => $entry,
        'statuses' => ['published'],
        'plans' => [],
        'tenant' => (object) ['id' => 9, 'name' => 'Acme Corp'],
        'app' => (object) ['name' => 'Billing Insights', 'icon_url' => '/img/billing.png', 'url' => '/apps/billing'],
        'user' => (object) ['name' => 'Rachel Doe', 'email' => 'rachel@example.com', 'avatar_url' => '/img/rachel.png'],
        'perPage' => 25,
        'page' => 2,
        'pages' => 5,
    ];
}

function table(string $inner = '', string $props = ''): string
{
    return <<<BLADE
        <x-strux::data-table {$props}>
            <x-slot:head>
                <x-strux::data-table.header-cell label="Name" />
            </x-slot:head>
            <tr><x-strux::data-table.cell>Acme Corp</x-strux::data-table.cell></tr>
            {$inner}
        </x-strux::data-table>
        BLADE;
}

describe('data-table', function () {
    it('sits in a card by default, with the table full bleed and its outer columns on the card padding', function () {
        $html = $this->render(table(props: 'caption="Tenants" class="mt-4" id="tenants"'));

        expect($html)
            ->toMatch('/^\s*<div\s+data-slot="card"/')
            ->toMatch('/data-slot="card"[^>]*class="[^"]*\bmt-4\b/s')
            ->toContain('id="tenants"')
            ->toContain('<caption class="sr-only">Tenants</caption>')
            ->toContain('[&amp;_tr&gt;:first-child]:ps-6')
            ->toMatch('/<thead>\s*<tr class="border-b border-base">\s*<th\s+scope="col"/')
            ->toMatch('/<tbody class="[^"]*divide-subtle[^"]*">\s*<tr><td/');
    });

    it('renders bare with card="false", attributes on its wrapper and no side alignment', function () {
        $html = $this->render(table(props: ':card="false" class="mt-4"'));

        expect($html)
            ->not->toContain('data-slot="card"')
            ->toMatch('/^\s*<div class="flex flex-col gap-4 mt-4">/')
            ->not->toContain(':first-child]:ps-6');
    });

    it('draws no caption without one', function () {
        expect($this->render(table()))->not->toContain('<caption');
    });

    it('puts the toolbar and footer in padded rows, divided from the table by hairlines', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::data-table>
                <x-slot:toolbar><span id="tb">Toolbar</span></x-slot:toolbar>
                <tr><td>Row</td></tr>
                <x-slot:footer><span id="ft">Footer</span></x-slot:footer>
            </x-strux::data-table>
            BLADE);

        expect($html)
            ->toContain('<div data-slot="data-table-toolbar" class="px-6"><span id="tb">Toolbar</span></div>')
            ->toContain('<div data-slot="data-table-footer" class="px-6"><span id="ft">Footer</span></div>')
            ->toMatch('/<div data-slot="data-table-scroll" class="overflow-x-auto[^"]*border-t border-base border-b border-base">/')
            ->not->toContain('<thead>');
    });

    it('draws no hairlines around the table with no toolbar or footer', function () {
        expect($this->render(table()))
            ->toMatch('/<div data-slot="data-table-scroll" class="overflow-x-auto[^"]*\[scrollbar-width:thin\]">/');
    });

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade, exampleData()))->toContain('<table')->toContain('<caption');
    })->with(fn () => [examples('index')[0]]);

    it('renders its bare docblock example', function () {
        expect($this->render(examples('index')[1], exampleData()))
            ->toContain('Workspace members')
            ->not->toContain('data-slot="card"');
    });
});

describe('data-table.header-cell', function () {
    it('is a plain column header by default', function () {
        $html = $this->render('<x-strux::data-table.header-cell label="Status" class="min-w-80" />');

        expect($html)
            // the eyebrow's own weight, as Filament's column headers have it
            ->toMatch('/<th\s+scope="col"\s+class="[^"]*eyebrow text-xs[^"]*min-w-80"\s*>\s*Status\s*<\/th>/')
            ->not->toContain('font-medium')
            ->not->toContain('aria-sort')
            ->not->toContain('struxDropdown');
    });

    it('turns a sortable label into the trigger of its column menu', function () {
        $html = $this->render('<x-strux::data-table.header-cell label="Received" sortable sort="desc" id="col-received"><x-strux::dropdown.item as="button">Newest First</x-strux::dropdown.item></x-strux::data-table.header-cell>');

        expect($html)
            ->toMatch('/<th\s+scope="col"\s+aria-sort="descending"/')
            ->toMatch('/<div\s+x-data="struxDropdown"[^>]*>\s*<button\s+type="button"\s+id="col-received"\s+data-dropdown-trigger\s/')
            ->toContain('aria-haspopup="menu"')
            ->toContain('aria-expanded="false"')
            ->toContain('aria-controls="col-received-menu"')
            ->toMatch('/<div\s+id="col-received-menu"\s+data-dropdown-menu[^>]*popover="manual"/')
            ->toContain('aria-label="Received: sort and column options"')
            ->toMatch('/role="menu"[^>]*aria-labelledby="col-received"/s')
            ->toContain('Newest First');
    });

    it('reads aria-sort ascending, and ignores a sort it does not know', function () {
        expect($this->render('<x-strux::data-table.header-cell label="Name" sort="asc" />'))->toContain('aria-sort="ascending"')
            ->and($this->render('<x-strux::data-table.header-cell label="Name" sort="up" />'))->not->toContain('aria-sort');
    });

    it('gives a sortable column with no menu items a plain label', function () {
        expect($this->render('<x-strux::data-table.header-cell label="Name" sortable />'))
            ->not->toContain('struxDropdown')
            ->toContain('Name');
    });

    it('shows the slot in place of the label when not sortable', function () {
        $html = $this->render('<x-strux::data-table.header-cell label="Ignored"><span class="sr-only">Actions</span></x-strux::data-table.header-cell>');

        expect($html)->toContain('<span class="sr-only">Actions</span>')->not->toContain('Ignored');
    });

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade))->toContain('<th');
    })->with(fn () => examples('header-cell'));
});

describe('data-table.checkbox-cell', function () {
    it('is a select-all <th> in the header', function () {
        $html = $this->render('<x-strux::data-table.checkbox-cell header wire:model.live="selectAll" />');

        expect($html)
            ->toMatch('/^\s*<th scope="col"/')
            ->toMatch('/<input\s+type="checkbox"[^>]*aria-label="Select all rows"/s')
            ->toContain('wire:model.live="selectAll"');
    });

    it('is a select-row <td> in the body, passing name, value and state to the input', function () {
        $html = $this->render('<x-strux::data-table.checkbox-cell name="selected[]" value="9" checked disabled label="Select Acme Corp" />');

        preg_match('/<input[^>]*>/s', $html, $input);

        expect($html)->toMatch('/^\s*<td class="[^"]*align-top/')
            ->and($input[0])
            ->toContain('name="selected[]"')
            ->toContain('value="9"')
            ->toMatch('/\schecked\s/')
            ->toMatch('/\sdisabled\s/')
            ->toContain('aria-label="Select Acme Corp"');
    });

    it('names a body checkbox "Select row" by default', function () {
        expect($this->render('<x-strux::data-table.checkbox-cell />'))->toContain('aria-label="Select row"');
    });

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade, exampleData()))->toContain('type="checkbox"');
    })->with(fn () => examples('checkbox-cell'));
});

describe('data-table.cell', function () {
    it('keeps content on one line and shrinks to fit by default', function () {
        expect(trim($this->render('<x-strux::data-table.cell class="text-end">$126.00</x-strux::data-table.cell>')))
            ->toBe('<td class="px-4 py-3 align-top text-sm text-default w-px whitespace-nowrap text-end">$126.00</td>');
    });

    it('wraps with nowrap="false"', function () {
        expect($this->render('<x-strux::data-table.cell :nowrap="false">Text</x-strux::data-table.cell>'))
            ->not->toContain('whitespace-nowrap')
            ->not->toContain('w-px');
    });

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade))->toContain('<td');
    })->with(fn () => examples('cell'));
});

describe('data-table.cell-item', function () {
    it('links the title when there is an href, with a visible focus ring', function () {
        $html = $this->render('<x-strux::data-table.cell-item title="Billing Insights" href="/apps/billing" />');

        expect($html)->toMatch('/<a\s+href="\/apps\/billing"\s+class="[^"]*focus-visible:outline-control[^"]*"\s*>Billing Insights<\/a>/');
    });

    it('prints the title as text without an href, and the slot wins over the title', function () {
        expect($this->render('<x-strux::data-table.cell-item title="Billing Insights" />'))->toContain('<span class="min-w-0 font-medium text-default">Billing Insights</span>')->not->toContain('<a ')
            ->and($this->render('<x-strux::data-table.cell-item title="Ignored"><b>Billing</b></x-strux::data-table.cell-item>'))->toContain('<b>Billing</b>')->not->toContain('Ignored');
    });

    it('hides the initials tile from screen readers instead of labelling a bare span', function () {
        $html = $this->render('<x-strux::data-table.cell-item initials="BI" title="Billing Insights" />');

        expect($html)->toMatch('/<span class="relative inline-flex[^"]*" aria-hidden="true">/')
            ->not->toContain('aria-label=');
    });

    it('makes the thumbnail decorative unless alt says more than the title', function () {
        expect($this->render('<x-strux::data-table.cell-item image="/a.png" title="Billing Insights" />'))->toMatch('/<img [^>]*src="\/a.png" alt=""/')
            ->and($this->render('<x-strux::data-table.cell-item image="/a.png" title="Billing Insights" alt="Bar chart logo" />'))->toContain('alt="Bar chart logo"');
    });

    it('draws no thumbnail with neither an image nor initials', function () {
        expect($this->render('<x-strux::data-table.cell-item title="Billing Insights" />'))->not->toContain('size-9.5');
    });

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade, exampleData()))->toContain('Billing Insights');
    })->with(fn () => examples('cell-item'));
});

describe('data-table.cell-person', function () {
    it('stacks the name, the second line and the meta line with its icon', function () {
        $html = $this->render('<x-strux::data-table.cell-person name="Amanda Harvey" description="amanda@example.com" meta="Workspace owner" initials="AH"><span id="extra">Admin</span></x-strux::data-table.cell-person>');

        expect($html)
            ->toContain('<span class="font-medium text-default">Amanda Harvey</span>')
            ->toContain('<span class="font-normal text-subtle">amanda@example.com</span>')
            ->toMatch('/<span class="mt-1 flex[^"]*">\s*<svg aria-hidden="true"[^>]*>.*?<\/svg>\s*Workspace owner/s')
            ->toContain('<span id="extra">Admin</span>')
            ->toMatch('/<span class="relative inline-flex[^"]*" aria-hidden="true">/');
    });

    it('drops the meta icon when metaIcon is empty, and the lines it is not given', function () {
        $html = $this->render('<x-strux::data-table.cell-person name="Amanda Harvey" meta="Owner" meta-icon="" />');

        expect($html)->not->toContain('<svg')->not->toContain('text-subtle">amanda');
    });

    it('requires a name', function () {
        $this->render('<x-strux::data-table.cell-person />');
    })->throws(\Exception::class);

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade, exampleData()))->toContain('font-medium text-default');
    })->with(fn () => examples('cell-person'));
});

describe('data-table.cell-text', function () {
    it('wraps, with a title, body, top and footer', function () {
        $html = $this->render('<x-strux::data-table.cell-text title="Slow Exports"><x-slot:top><i>stars</i></x-slot:top> Body text <x-slot:footer><i>reply</i></x-slot:footer></x-strux::data-table.cell-text>');

        expect($html)
            ->not->toContain('whitespace-nowrap')
            ->toContain('<div class="mb-1"><i>stars</i></div>')
            ->toContain('<span class="font-medium text-default">Slow Exports</span>')
            ->toMatch('/<div class="font-normal text-subtle">\s*Body text\s*<\/div>/')
            ->toContain('<div class="mt-2"><i>reply</i></div>');
    });

    it('clamps the body to 1 to 5 lines and ignores anything else', function () {
        expect($this->render('<x-strux::data-table.cell-text :clamp="2">Body</x-strux::data-table.cell-text>'))->toContain('class="font-normal text-subtle line-clamp-2"')
            ->and($this->render('<x-strux::data-table.cell-text :clamp="9">Body</x-strux::data-table.cell-text>'))->not->toContain('line-clamp');
    });

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade))->toContain('font-normal text-subtle');
    })->with(fn () => examples('cell-text'));
});

describe('data-table.rating', function () {
    it('reads as one image named by the rating', function () {
        $html = $this->render('<x-strux::data-table.rating :value="3.6" />');

        expect($html)->toMatch('/^\s*<span role="img" aria-label="Rated 4 out of 5 stars"/')
            ->and(substr_count($html, '<svg'))->toBe(5)
            ->and(substr_count($html, 'text-icon"'))->toBe(4)
            ->and(substr_count($html, 'text-icon-subtle'))->toBe(1)
            ->and(substr_count($html, 'aria-hidden="true"'))->toBe(5);
    });

    it('keeps the value between 0 and max, and takes a custom name', function () {
        expect($this->render('<x-strux::data-table.rating :value="12" :max="10" />'))->toContain('Rated 10 out of 10 stars')
            ->and($this->render('<x-strux::data-table.rating :value="3" label="Average rating: 3 of 5" />'))->toContain('aria-label="Average rating: 3 of 5"');
    });

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade, exampleData()))->toContain('role="img"');
    })->with(fn () => examples('rating'));
});

describe('data-table.reply', function () {
    it('is a figure: the caption over the quote', function () {
        $html = $this->render('<x-strux::data-table.reply>Thanks.</x-strux::data-table.reply>');

        expect($html)
            ->toMatch('/<figure class="[^"]*">\s*<figcaption[^>]*>\s*<svg aria-hidden="true".*?<\/svg>\s*You replied with\s*<\/figcaption>\s*<blockquote[^>]*>Thanks.<\/blockquote>\s*<\/figure>/s');
    });

    it('takes its own caption and icon', function () {
        expect($this->render('<x-strux::data-table.reply label="Support answered" icon="">Fixed.</x-strux::data-table.reply>'))
            ->toContain('Support answered')->not->toContain('<svg');
    });

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade))->toContain('<blockquote');
    })->with(fn () => examples('reply'));
});

describe('data-table.cell-status', function () {
    it('wraps a badge, passing colour, icon and variant through', function () {
        $html = $this->render('<x-strux::data-table.cell-status color="red" variant="outline" icon="phosphor-warning">Rejected</x-strux::data-table.cell-status>');

        expect($html)->toMatch('/<td[^>]*>\s*<span\s+class="[^"]*border-destructive[^"]*bg-transparent|<td[^>]*>\s*<span\s+class="[^"]*bg-transparent[^"]*border-destructive/s')
            ->toContain('<svg')
            ->toContain('<span>Rejected</span>');
    });

    it('is a gray soft badge by default', function () {
        expect($this->render('<x-strux::data-table.cell-status>Draft</x-strux::data-table.cell-status>'))->toContain('bg-muted text-foreground');
    });

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade))->toContain('<td');
    })->with(fn () => examples('cell-status'));
});

describe('data-table.cell-date', function () {
    it('prints the date in mono, in a <time> when given a datetime', function () {
        expect($this->render('<x-strux::data-table.cell-date datetime="2026-10-14">2026-10-14</x-strux::data-table.cell-date>'))
            ->toContain('<time datetime="2026-10-14" class="font-mono text-xs leading-5 text-subtle">2026-10-14</time>')
            ->and($this->render('<x-strux::data-table.cell-date>2026-10-14</x-strux::data-table.cell-date>'))
            ->toContain('<span class="font-mono text-xs leading-5 text-subtle">2026-10-14</span>');
    });

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade, exampleData()))->toContain('2026-10-14');
    })->with(fn () => examples('cell-date'));
});

describe('data-table.cell-actions', function () {
    it('shows the action and a named menu button that opens the menu', function () {
        $html = $this->render('<x-strux::data-table.cell-actions action-label="Open" id="row-9" class="bg-muted"><x-strux::dropdown.item as="button">Delete</x-strux::dropdown.item></x-strux::data-table.cell-actions>');

        expect($html)
            ->toMatch('/^\s*<td class="[^"]*bg-muted">/')
            ->toMatch('/<button\s+type="button"\s+class="btn btn-secondary-outline btn-sm"\s*>.*?Open/s')
            ->toMatch('/x-data="struxDropdown"[^>]*data-placement="bottom-end"[^>]*>\s*<button\s+type="button"\s+class="btn btn-ghost btn-sm btn-icon-only" data-dropdown-trigger="data-dropdown-trigger" id="row-9" aria-label="More actions" aria-haspopup="menu" aria-expanded="false" aria-controls="row-9-menu"/')
            ->toMatch('/role="menu"[^>]*aria-labelledby="row-9"/s')
            ->toContain('Delete');
    });

    it('drops the menu without items and the action without a label', function () {
        $html = $this->render('<x-strux::data-table.cell-actions />');

        expect($html)->not->toContain('struxDropdown')->not->toContain('<button');
    });

    it('takes your own action and a custom menu name', function () {
        $html = $this->render('<x-strux::data-table.cell-actions action-label="Ignored" menu-label="More actions for Acme Corp"><x-slot:action><a href="/reply">Reply</a></x-slot:action><x-strux::dropdown.item as="button">Delete</x-strux::dropdown.item></x-strux::data-table.cell-actions>');

        expect($html)->toContain('<a href="/reply">Reply</a>')
            ->not->toContain('Ignored')
            ->toContain('aria-label="More actions for Acme Corp"');
    });

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade, exampleData()))->toContain('data-dropdown-trigger');
    })->with(fn () => examples('cell-actions'));

    it('keeps the menu button\'s id across renders without an id', function () {
        $blade = '<x-strux::data-table.cell-actions><x-strux::dropdown.item as="button" wire:click="delete(4)">Delete</x-strux::dropdown.item></x-strux::data-table.cell-actions>';
        preg_match('/id="(data-table-actions-[0-9a-f]+)"/', $this->render($blade), $id);

        expect($id)->not->toBeEmpty()->and($this->render($blade))->toContain('id="' . $id[1] . '"');
    });
});

describe('data-table.toolbar', function () {
    it('puts the slot at the start and the actions at the end', function () {
        $html = $this->render('<x-strux::data-table.toolbar class="mb-2"><i>search</i><x-slot:actions><i>filter</i></x-slot:actions></x-strux::data-table.toolbar>');

        expect($html)->toMatch('/^<div class="flex flex-wrap items-center gap-3 mb-2">\s*<div class="w-full sm:w-80"><i>search<\/i><\/div>\s*<div class="ms-auto flex[^"]*"><i>filter<\/i><\/div>/');
    });

    it('has no end without actions', function () {
        expect($this->render('<x-strux::data-table.toolbar>Search</x-strux::data-table.toolbar>'))->not->toContain('ms-auto');
    });

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade))->toContain('type="search"')->toContain('Export CSV');
    })->with(fn () => examples('toolbar'));
});

describe('data-table.search', function () {
    it('is a named search field with a stable id and a hidden clear button', function () {
        $html = $this->render('<x-strux::data-table.search name="q" wire:model.live="search" />');

        preg_match('/<input[^>]*>/s', $html, $input);

        expect($input[0])
            ->toContain('type="search"')
            ->toContain('id="data-table-search-q"')
            ->toContain('name="q"')
            ->toContain('placeholder="Search"')
            ->toContain('aria-label="Search table"')
            ->toContain('x-ref="input"')
            ->toContain('x-on:input="sync()"')
            ->toContain('wire:model.live="search"')
            ->toContain('h-9.5')
            ->and($html)
            ->toContain('x-data="struxTableSearch"')
            ->toMatch('/<button\s+type="button"[^>]*aria-label="Clear search"\s+x-show="filled"\s+x-on:click="clear\(\)"\s+x-cloak/s');
    });

    it('takes a value, placeholder, label and id', function () {
        $html = $this->render('<x-strux::data-table.search name="q" value="acme" placeholder="Search tenants" label="Search tenants" id="tenant-search" />');

        expect($html)->toContain('value="acme"')->toContain('placeholder="Search tenants"')
            ->toContain('aria-label="Search tenants"')->toContain('id="tenant-search"');
    });

    it('keeps every Alpine expression to one call or name, for the CSP build', function () {
        preg_match_all('/\s(?:x-[\w:.-]+|@[\w.-]+)="([^"]*)"/', $this->render('<x-strux::data-table.search />'), $m);

        expect($m[1])->not->toBeEmpty()->each->toMatch('/^[A-Za-z_$][\w$.]*(\(\))?$/');
    });

    it('brings its Alpine component once per page', function () {
        $html = $this->render('<x-strux::data-table.search name="a" /><x-strux::data-table.search name="b" />');

        expect(substr_count($html, "Alpine.data('struxTableSearch'"))->toBe(1)
            ->and($html)->toContain('<script nonce="test-nonce">')
            ->toContain('window.__struxTableSearch');
    });

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade))->toContain('type="search"');
    })->with(fn () => examples('search'));
});

describe('data-table.filter-dropdown', function () {
    it('is a small outline button that names its count and keeps its panel open while ticking', function () {
        $html = $this->render('<x-strux::data-table.filter-dropdown label="Plan" :count="1" id="plan-filter" class="ms-2"><x-strux::checkbox name="plan[]" value="team" label="Team" /></x-strux::data-table.filter-dropdown>');

        expect($html)
            ->toMatch('/x-data="struxDropdown"[^>]*data-placement="bottom-end"\s+data-auto-close="inside"\s+data-disclosure\s+class="[^"]*ms-2"/')
            ->toMatch('/<button\s+type="button"\s+class="btn btn-secondary-outline btn-sm" data-dropdown-trigger="data-dropdown-trigger" id="plan-filter" aria-expanded="false" aria-controls="plan-filter-menu"/')
            ->not->toMatch('/<button[^>]*aria-haspopup/')
            ->not->toContain('role="menu"')
            ->toContain('<span class="sr-only">, 1 active</span>')
            ->toMatch('/<span class="[^"]*rounded-full[^"]*" aria-hidden="true">1<\/span>/')
            ->toMatch('/role="group"[^>]*aria-labelledby="plan-filter"/s')
            ->toContain('Team');
    });

    it('hides the count when null, shows a zero, and opens from the start edge', function () {
        expect($this->render('<x-strux::data-table.filter-dropdown>x</x-strux::data-table.filter-dropdown>'))->not->toContain('active</span>')->toContain('Filter')
            ->and($this->render('<x-strux::data-table.filter-dropdown :count="0" align="start">x</x-strux::data-table.filter-dropdown>'))->toContain(', 0 active')->toContain('data-placement="bottom-start"');
    });

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade, exampleData()))->toContain('type="checkbox"');
    })->with(fn () => examples('filter-dropdown'));
});

describe('data-table.footer', function () {
    it('shows the count with a thousands separator, the start slot and the pager', function () {
        $html = $this->render('<x-strux::data-table.footer :count="1379" label="tenants"><x-slot:start><i>per page</i></x-slot:start><nav>pager</nav></x-strux::data-table.footer>');

        expect($html)->toMatch('/<span class="font-medium tabular-nums text-default">1,379<\/span>\s*tenants/')
            ->toContain('<i>per page</i>')
            ->toContain('<div class="ms-auto flex items-center"><nav>pager</nav></div>');
    });

    it('says "results" by default and drops the count when there is none', function () {
        expect($this->render('<x-strux::data-table.footer :count="3">x</x-strux::data-table.footer>'))->toMatch('/3<\/span>\s*results/')
            ->and($this->render('<x-strux::data-table.footer>x</x-strux::data-table.footer>'))->not->toContain('<p');
    });

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade, exampleData()))->toContain('<nav');
    })->with(fn () => examples('footer'));
});
