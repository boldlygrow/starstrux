<?php

/*
 * <x-strux::stats-table> and its parts: the panel, the toolbar, the table and its cells, and the stats column's
 * cards, legends and bars.
 */

// The path data of a Phosphor icon, to tell which icon rendered.
function statsTableIconPath(string $name): string
{
    preg_match('/ d="([^"]+)"/', svg($name)->toHtml(), $path);

    return $path[1];
}

describe('stats-table', function () {
    it('fills the default height and holds the table region', function () {
        $html = $this->render('<x-strux::stats-table id="panel"><div data-test="table"></div></x-strux::stats-table>');

        expect($html)
            ->toMatch('/<div class="h-\[calc\(100dvh-62px\)\] lg:h-full [^"]*" id="panel">/')
            ->toContain('data-test="table"')
            ->not->toContain('lg:w-80');
    });

    it('takes the height from the prop', function () {
        expect($this->render('<x-strux::stats-table height="h-full" />'))
            ->toMatch('/<div class="h-full [^"]*">/')
            ->not->toContain('100dvh');
    });

    it('renders the header slot first and the aside at asideWidth, after the table from lg', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::stats-table aside-width="lg:w-96">
                <x-slot:header><div data-test="header"></div></x-slot:header>
                <x-slot:aside><div data-test="aside"></div></x-slot:aside>
                <div data-test="table"></div>
            </x-strux::stats-table>
        BLADE);

        expect($html)
            ->toMatch('/data-test="header".*data-test="table".*<div class="lg:w-96">\s*<div data-test="aside">/s')
            ->toMatch('/<div class="order-1[^"]*lg:order-2[^"]*">\s*<div class="lg:w-96">/');
    });
});

describe('stats-table.header', function () {
    it('renders the title as an h2 with the count beside it', function () {
        $html = $this->render('<x-strux::stats-table.header title="Subscribers" count="1,810" class="sticky" />');

        expect($html)
            ->toMatch('/<div class="[^"]*\bsticky\b">/')
            ->toMatch('/<h2[^>]*>\s*Subscribers\s*<span[^>]*>1,810<\/span>\s*<\/h2>/');
    });

    it('shows a zero count and hides a null one', function () {
        expect($this->render('<x-strux::stats-table.header title="Subscribers" :count="0" />'))->toMatch('/<span[^>]*>0<\/span>/')
            ->and($this->render('<x-strux::stats-table.header title="Subscribers" />'))->not->toContain('<span');
    });

    it('takes the heading level from as, falling back to h2', function () {
        expect($this->render('<x-strux::stats-table.header title="Audit Log" as="h1" />'))->toMatch('/<h1[^>]*>\s*Audit Log/')
            ->and($this->render('<x-strux::stats-table.header title="Audit Log" as="h3" />'))->toMatch('/<h3[^>]*>/')
            ->and($this->render('<x-strux::stats-table.header title="Audit Log" as="div" />'))->toMatch('/<h2[^>]*>/');
    });

    it('renders actions, search and filters, the second row only when needed', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::stats-table.header title="Subscribers">
                <x-slot:actions><button type="button" data-test="action">Add</button></x-slot:actions>
                <x-slot:search><input type="search" data-test="search" aria-label="Search"></x-slot:search>
                <x-slot:filters><select data-test="filter" aria-label="Plan"></select></x-slot:filters>
            </x-strux::stats-table.header>
        BLADE);

        expect($html)->toMatch('/data-test="action".*data-test="search".*data-test="filter"/s')
            ->and(substr_count($this->render('<x-strux::stats-table.header title="A" />'), 'flex-wrap'))->toBe(1)
            ->and($this->render('<x-strux::stats-table.header title="A"><x-slot:filters><span data-test="f"></span></x-slot:filters></x-strux::stats-table.header>'))
            ->toContain('data-test="f"');
    });
});

describe('stats-table.table', function () {
    it('renders the caption, the head row, the rows and the footer', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::stats-table.table caption="Subscribers" id="subscribers">
                <x-slot:head><th scope="col">Name</th></x-slot:head>
                <tr data-test="row"></tr>
                <x-slot:footer><nav data-test="pagination"></nav></x-slot:footer>
            </x-strux::stats-table.table>
        BLADE);

        expect($html)
            ->toMatch('/<div class="relative overflow-x-auto"\s*>\s*<table class="[^"]*" id="subscribers">/')
            ->toContain('<caption class="sr-only">Subscribers</caption>')
            ->toMatch('/<thead>\s*<tr>\s*<th scope="col">Name<\/th>\s*<\/tr>\s*<\/thead>/')
            ->toMatch('/<tbody[^>]*>\s*<tr data-test="row"><\/tr>\s*<\/tbody>/')
            ->toMatch('/<\/table>.*<div class="mt-auto">\s*<nav data-test="pagination">/s');
    });

    it('leaves out the caption, head and footer when they are not given', function () {
        expect($this->render('<x-strux::stats-table.table />'))
            ->not->toContain('<caption')->not->toContain('<thead')->not->toContain('mt-auto');
    });
});

describe('stats-table.th', function () {
    it('renders a column header with an eyebrow label', function () {
        expect($this->render('<x-strux::stats-table.th class="min-w-72">Subscriber</x-strux::stats-table.th>'))
            ->toMatch('/<th scope="col" class="eyebrow [^"]*\btext-start\b[^"]*\bmin-w-72\b">Subscriber<\/th>/');
    });

    it('aligns from the align prop', function () {
        expect($this->render('<x-strux::stats-table.th align="end">Opened</x-strux::stats-table.th>'))->toContain('text-end')
            ->and($this->render('<x-strux::stats-table.th align="center">Opened</x-strux::stats-table.th>'))->toContain('text-center');
    });
});

describe('stats-table.cell', function () {
    it('renders the slot in a cell, with attributes on the <td>', function () {
        expect($this->render('<x-strux::stats-table.cell class="text-end">94</x-strux::stats-table.cell>'))
            ->toMatch('/<td class="[^"]*\btext-default\b[^"]*\btext-end\b">\s*94\s*<\/td>/');
    });

    it('leads with a decorative icon', function () {
        $html = $this->render('<x-strux::stats-table.cell icon="phosphor-user-plus">Signed up</x-strux::stats-table.cell>');

        expect($html)
            ->toContain(statsTableIconPath('phosphor-user-plus'))
            ->toMatch('/<svg aria-hidden="true"[^>]*>.*<\/svg>\s*Signed up/s');
    });

    it('steps muted text down to the supporting style', function () {
        expect($this->render('<x-strux::stats-table.cell muted>—</x-strux::stats-table.cell>'))
            ->toContain('text-subtle')->not->toContain('text-default');
    });
});

describe('stats-table.person-cell', function () {
    it('links the name and joins the details with hidden dots', function () {
        $html = $this->render('<x-strux::stats-table.person-cell name="Dana Whitfield" href="/subscribers/1" avatar="/img/people/dana.jpg" :meta="[\'dana@northwind.example\', \'Since 2025-03-11\']" />');

        expect($html)
            ->toMatch('/<p[^>]*>\s*<a href="\/subscribers\/1"[^>]*>Dana Whitfield<\/a>\s*<\/p>/')
            ->toMatch('/aria-hidden="true">\s*<img class="[^"]*\brounded-full\b[^"]*" src="\/img\/people\/dana\.jpg"/')
            ->toMatch('/<span>dana@northwind\.example<\/span>\s*<span aria-hidden="true">·<\/span>\s*<span>Since 2025-03-11<\/span>/');
    });

    it('links to # by default, shows the person glyph without an image, and no details line without meta', function () {
        $html = $this->render('<x-strux::stats-table.person-cell name="Ravi Menon" />');

        expect($html)
            ->toContain('href="#"')
            ->toContain(statsTableIconPath('phosphor-user'))
            ->not->toContain('<img')
            ->and(preg_match_all('/<p\b/', $html))->toBe(1);
    });
});

describe('stats-table.status-cell', function () {
    it('renders a decorative dot in the default chart colour and the label', function () {
        expect($this->render('<x-strux::stats-table.status-cell label="Free" />'))
            ->toMatch('/<span class="[^"]*\bbg-chart-1\b" aria-hidden="true"><\/span>\s*Free/');
    });

    it('takes the dot colour from color and adds the detail line', function () {
        $html = $this->render('<x-strux::stats-table.status-cell label="Paid" color="bg-chart-3" detail="Team plan" />');

        expect($html)->toContain('bg-chart-3')->not->toContain('bg-chart-1')->toMatch('/<span[^>]*>Team plan<\/span>/');
    });
});

describe('stats-table.action-cell', function () {
    it('links at the row\'s end with a caret by default', function () {
        $html = $this->render('<x-strux::stats-table.action-cell href="/subscribers/1">Details<span class="sr-only"> for Dana Whitfield</span></x-strux::stats-table.action-cell>');

        expect($html)
            ->toMatch('/<td class="[^"]*\btext-end\b[^"]*">\s*<a href="\/subscribers\/1"/')
            ->toContain('Details<span class="sr-only"> for Dana Whitfield</span>')
            ->toContain(statsTableIconPath('phosphor-caret-right'))
            ->toMatch('/<svg aria-hidden="true"/');
    });

    it('takes the icon from the prop', function () {
        expect($this->render('<x-strux::stats-table.action-cell href="/posts/9/edit" icon="phosphor-arrow-up-right">Edit</x-strux::stats-table.action-cell>'))
            ->toContain(statsTableIconPath('phosphor-arrow-up-right'))
            ->not->toContain(statsTableIconPath('phosphor-caret-right'));
    });
});

describe('stats-table.stat-group', function () {
    it('stacks cards in one column, three across from md, one again from lg', function () {
        expect($this->render('<x-strux::stats-table.stat-group class="mt-2"><div data-test="card"></div></x-strux::stats-table.stat-group>'))
            ->toMatch('/<div class="grid grid-cols-1 [^"]*md:grid-cols-3[^"]*lg:grid-cols-1[^"]*\bmt-2\b">\s*<div data-test="card">/');
    });
});

describe('stats-table.stat-card', function () {
    it('renders the title, period and body', function () {
        $html = $this->render('<x-strux::stats-table.stat-card title="Plans" subtitle="Last 7 days" class="bg-muted"><div data-test="body"></div></x-strux::stats-table.stat-card>');

        expect($html)
            ->toMatch('/<div class="[^"]*\bbg-muted\b">/')
            ->toMatch('/<p[^>]*>Plans<\/p>/')
            ->toMatch('/<span[^>]*>Last 7 days<\/span>/')
            ->toContain('data-test="body"')
            ->not->toContain('<button')
            ->not->toContain('<a ');
    });

    it('shows a rise in the success tone with an arrow and a hidden "Up"', function () {
        $html = $this->render('<x-strux::stats-table.stat-card title="Emails" delta="5%" trend="up" />');

        expect($html)
            ->toContain('text-emerald-700')
            ->toContain(statsTableIconPath('phosphor-arrow-up'))
            ->toMatch('/<span class="sr-only">Up<\/span>\s*5%/');
    });

    it('shows a fall in the danger tone with a hidden "Down"', function () {
        $html = $this->render('<x-strux::stats-table.stat-card title="Plans" delta="12.9%" trend="down" />');

        expect($html)
            ->toContain('text-red-700')
            ->toContain(statsTableIconPath('phosphor-arrow-down'))
            ->toMatch('/<span class="sr-only">Down<\/span>\s*12\.9%/');
    });

    it('lets tone override the colour the trend picks', function () {
        expect($this->render('<x-strux::stats-table.stat-card title="Churn" delta="3%" trend="up" tone="negative" />'))
            ->toContain('text-red-700')->not->toContain('text-emerald-700')
            ->and($this->render('<x-strux::stats-table.stat-card title="Failures" delta="3%" trend="down" tone="positive" />'))
            ->toContain('text-emerald-700');
    });

    it('shows a delta without an arrow or direction word when there is no trend', function () {
        expect($this->render('<x-strux::stats-table.stat-card title="Plans" delta="0%" />'))
            ->toContain('0%')->not->toContain('sr-only');
    });

    it('renders the action as a link with actionHref, a button without', function () {
        expect($this->render('<x-strux::stats-table.stat-card title="Plans" action-label="View All" action-href="/reports/plans" />'))
            ->toMatch('/<a\s+href="\/reports\/plans"/')
            ->toContain('View All')
            ->and($this->render('<x-strux::stats-table.stat-card title="Plans" action-label="View All" />'))
            ->toMatch('/<button\s+type="button"/')
            ->toContain('View All');
    });
});

describe('stats-table.stat-legend', function () {
    it('renders the swatch and label above the value, in the default chart colour', function () {
        expect($this->render('<x-strux::stats-table.stat-legend value="1,301" label="Free" />'))
            ->toMatch('/<span class="[^"]*\bbg-chart-primary\b" aria-hidden="true"><\/span>\s*Free\s*<\/span>\s*<span[^>]*>1,301<\/span>/');
    });

    it('takes the swatch from the prop, hatched when striped, and aligns to the end', function () {
        expect($this->render('<x-strux::stats-table.stat-legend value="89" label="Sent" swatch="bg-primary" />'))->toContain('bg-primary')
            ->and($this->render('<x-strux::stats-table.stat-legend value="509" label="Paid" swatch="striped" align="end" />'))
            ->toContain('repeating-linear-gradient')
            ->toContain('--strux-stripe-color')
            ->not->toContain(' striped')
            ->toMatch('/<div class="[^"]*\bitems-end\b/');
    });
});

describe('stats-table.split-bar', function () {
    it('draws segments as one image named by their labels and shares', function () {
        $html = $this->render('<x-strux::stats-table.split-bar class="mt-3" :segments="[[\'percent\' => 72, \'label\' => \'Free\'], [\'percent\' => 28, \'label\' => \'Paid\', \'striped\' => true]]" />');

        expect($html)
            ->toMatch('/<div role="img" aria-label="Free 72%, Paid 28%" class="[^"]*\bmt-3\b">/')
            ->toMatch('/<span\s+class="[^"]*\bbg-primary\b"\s+style="width: 72%"/')
            ->toMatch('/<span\s+class="[^"]*repeating-linear-gradient[^"]*"\s+style="width: 28%"/');
    });

    it('takes a segment colour and a custom label', function () {
        $html = $this->render('<x-strux::stats-table.split-bar label="Direct traffic leads" :segments="[[\'percent\' => 55, \'label\' => \'Direct\', \'color\' => \'bg-chart-2\']]" />');

        expect($html)->toContain('aria-label="Direct traffic leads"')->toContain('bg-chart-2');
    });

    it('draws count ticks with the first ones lit for dots', function () {
        $html = $this->render('<x-strux::stats-table.split-bar variant="dots" :count="5" :filled="2" />');

        expect($html)->toContain('aria-label="2 of 5"')
            ->and(preg_match_all('/<span class="[^"]*\bbg-primary\b"><\/span>/', $html))->toBe(2)
            ->and(preg_match_all('/<span class="[^"]*\bbg-surface-1\b"><\/span>/', $html))->toBe(3);
    });
});

describe('stats-table.bar-list', function () {
    it('renders a row per item with its label, value and a hidden bar at its share', function () {
        $html = $this->render('<x-strux::stats-table.bar-list class="mt-1" :items="$items" />', ['items' => [
            ['label' => 'Free', 'value' => '1,301', 'percent' => 100],
            ['label' => 'Team', 'value' => '289', 'percent' => 22],
            ['label' => 'Over', 'value' => '1', 'percent' => 140],
            ['label' => 'None', 'value' => '0'],
        ]]);

        expect($html)
            ->toMatch('/<ul class="[^"]*\bmt-1\b">/')
            ->toMatch('/>Team<\/span>\s*<span[^>]*>289<\/span>/')
            ->toContain('style="width: 22%"')
            ->toContain('style="width: 100%"')
            ->not->toContain('140%')
            ->toContain('style="width: 0%"')
            ->and(substr_count($html, '<li'))->toBe(4)
            ->and(substr_count($html, 'aria-hidden="true"'))->toBe(4);
    });
});

describe('stats-table docblock examples', function () {
    it('renders the panel example', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::stats-table>
                <x-slot:header>
                    <x-strux::stats-table.header title="Subscribers" count="1,810">
                        <x-slot:actions>
                            <x-strux::button size="sm" prefixIcon="phosphor-plus" text="Add Subscriber" />
                        </x-slot:actions>
                        <x-slot:search>
                            <x-strux::input name="q" type="search" placeholder="Search subscribers" aria-label="Search subscribers" icon="phosphor-magnifying-glass" />
                        </x-slot:search>
                        <x-slot:filters>
                            <x-strux::select name="plan" placeholder="All plans" :options="['free' => 'Free', 'paid' => 'Paid']" />
                        </x-slot:filters>
                    </x-strux::stats-table.header>
                </x-slot:header>

                <x-slot:aside>
                    <x-strux::stats-table.stat-group>
                        <x-strux::stats-table.stat-card title="Plans" subtitle="Last 7 days"
                            delta="12.9%" trend="down" actionLabel="View All" actionHref="/reports/plans">
                            <div class="grid grid-cols-2 gap-2">
                                <x-strux::stats-table.stat-legend value="1,301" label="Free" />
                                <x-strux::stats-table.stat-legend value="509" label="Paid" swatch="striped" align="end" />
                            </div>
                            <x-strux::stats-table.split-bar :segments="[
                                ['percent' => 72, 'label' => 'Free'],
                                ['percent' => 28, 'label' => 'Paid', 'striped' => true],
                            ]" />
                        </x-strux::stats-table.stat-card>

                        <x-strux::stats-table.stat-card title="Tiers">
                            <x-strux::stats-table.bar-list :items="[
                                ['label' => 'Free', 'value' => '1,301', 'percent' => 100],
                                ['label' => 'Team', 'value' => '289', 'percent' => 22],
                                ['label' => 'Enterprise', 'value' => '120', 'percent' => 9],
                            ]" />
                        </x-strux::stats-table.stat-card>
                    </x-strux::stats-table.stat-group>
                </x-slot:aside>

                <x-strux::stats-table.table caption="Subscribers">
                    <x-slot:head>
                        <x-strux::stats-table.th class="min-w-72">Subscriber</x-strux::stats-table.th>
                        <x-strux::stats-table.th class="min-w-40">Plan</x-strux::stats-table.th>
                        <x-strux::stats-table.th class="min-w-30" align="end">Emails Opened</x-strux::stats-table.th>
                        <x-strux::stats-table.th><span class="sr-only">Actions</span></x-strux::stats-table.th>
                    </x-slot:head>

                    <tr>
                        <x-strux::stats-table.person-cell name="Dana Whitfield" href="/subscribers/1"
                            avatar="/img/people/dana.jpg"
                            :meta="['dana@northwind.example', 'Since 2025-03-11']" />
                        <x-strux::stats-table.status-cell label="Free" color="bg-chart-1" />
                        <x-strux::stats-table.cell class="text-end">94</x-strux::stats-table.cell>
                        <x-strux::stats-table.action-cell href="/subscribers/1">Details<span class="sr-only"> for Dana Whitfield</span></x-strux::stats-table.action-cell>
                    </tr>
                </x-strux::stats-table.table>
            </x-strux::stats-table>
        BLADE);

        expect(substr_count($html, '<th scope="col"'))->toBe(4)
            ->and($html)
            ->toContain('aria-label="Free 72%, Paid 28%"')
            ->toContain('href="/reports/plans"')
            ->toContain('Enterprise')
            ->toContain('Add Subscriber');
    });

    it('renders the header, table, cell and stat-card examples', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::stats-table.header title="Subscribers" count="1,810">
                <x-slot:actions>
                    <x-strux::button size="sm" prefixIcon="phosphor-plus" text="Add Subscriber" as="a" href="/subscribers/create" />
                </x-slot:actions>
                <x-slot:search>
                    <x-strux::input name="q" type="search" placeholder="Search subscribers" aria-label="Search subscribers" icon="phosphor-magnifying-glass" />
                </x-slot:search>
                <x-slot:filters>
                    <x-strux::select name="state" placeholder="All states" :options="[
                        'active' => 'Active', 'paused' => 'Paused', 'pending' => 'Pending',
                    ]" />
                    <x-strux::select name="plan" placeholder="All plans" :options="[
                        'free' => 'Free', 'paid' => 'Paid',
                    ]" />
                </x-slot:filters>
            </x-strux::stats-table.header>
            <x-strux::stats-table.header title="Audit Log" as="h1" />

            <x-strux::stats-table.table caption="Subscribers">
                <x-slot:head>
                    <x-strux::stats-table.th class="min-w-72">Subscriber</x-strux::stats-table.th>
                    <x-strux::stats-table.th class="min-w-40">Plan</x-strux::stats-table.th>
                    <x-strux::stats-table.th><span class="sr-only">Actions</span></x-strux::stats-table.th>
                </x-slot:head>
                <tr>
                    <x-strux::stats-table.person-cell name="Dana Whitfield" href="/subscribers/1"
                        :meta="['dana@northwind.example', 'Since 2025-03-11']" />
                    <x-strux::stats-table.status-cell label="Free" />
                    <x-strux::stats-table.action-cell href="/subscribers/1">Details</x-strux::stats-table.action-cell>
                </tr>
                <tr>
                    <x-strux::stats-table.person-cell name="Ravi Menon" href="/subscribers/5" :meta="['ravi@northwind.example']" />
                    <x-strux::stats-table.status-cell label="Paid" color="bg-chart-3" detail="Team plan" />
                    <x-strux::stats-table.cell icon="phosphor-envelope-simple">Subscribed to the newsletter</x-strux::stats-table.cell>
                    <x-strux::stats-table.cell muted>—</x-strux::stats-table.cell>
                    <x-strux::stats-table.action-cell href="/posts/9/edit" icon="phosphor-arrow-up-right">Edit</x-strux::stats-table.action-cell>
                </tr>
                <x-slot:footer>
                    <x-strux::pagination :current-page="1" :total-pages="73" url-pattern="?page={page}" />
                </x-slot:footer>
            </x-strux::stats-table.table>

            <x-strux::stats-table.stat-card title="Emails" subtitle="Last 7 days" delta="5%" trend="up">
                <div class="grid grid-cols-2 gap-2">
                    <x-strux::stats-table.stat-legend value="89" label="Sent" swatch="bg-primary" />
                    <x-strux::stats-table.stat-legend value="71" label="Opened" swatch="bg-surface-1" align="end" />
                </div>
                <x-strux::stats-table.split-bar variant="dots" :count="19" :filled="12" label="12 of 19 emails opened" />
            </x-strux::stats-table.stat-card>

            <x-strux::stats-table.stat-card title="Engagement">
                <x-strux::stat-cluster>
                    <x-strux::stat-cluster.supporting value="1,810" label="Subscribers" />
                    <x-strux::stat-cluster.primary value="86%" label="Open Rate" :threshold="86" />
                </x-strux::stat-cluster>
            </x-strux::stats-table.stat-card>

            <x-strux::stats-table.split-bar :segments="[
                ['percent' => 55, 'label' => 'Direct', 'color' => 'bg-chart-2'],
                ['percent' => 45, 'label' => 'Referral', 'color' => 'bg-chart-4'],
            ]" />
        BLADE);

        expect($html)
            ->toMatch('/<h1[^>]*>\s*Audit Log/')
            ->toContain('?page=2')
            ->toContain('aria-label="12 of 19 emails opened"')
            ->toContain('aria-label="Direct 55%, Referral 45%"')
            ->toContain('Open Rate');
    });
});
