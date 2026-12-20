<?php

/*
 * <x-strux::projects-card>: a card of project rows with optional tabs (struxTabs). These hold the contract (ids, ARIA,
 * the Alpine bindings and Preline hooks, each prop and slot), not class strings, apart from the classes that carry
 * behaviour.
 */

$xpath = function (string $html): DOMXPath {
    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="utf-8"?><body>' . $html . '</body>');
    libxml_clear_errors();

    return new DOMXPath($doc);
};

// The Examples section of a component's docblock, as Blade: `//` notes dropped, `...` placeholders emptied
$examples = function (string $view): string {
    $source = file_get_contents(__DIR__ . "/../../resources/views/components/{$view}.blade.php");
    preg_match('/^ {4}Examples\n(.*?)^--\}\}/ms', $source, $match);

    return str_replace(['...', '…'], '', preg_replace('/^\s*\/\/.*$/m', '', $match[1]));
};

$card = <<<'BLADE'
    <x-strux::projects-card id="team-projects" title="Projects" class="h-full" wire:key="projects">
        <x-slot:toolbar>
            <x-strux::projects-card.toolbar search-name="q" search-placeholder="Search projects" search-label="Search projects">
                <x-strux::button size="sm" prefixIcon="phosphor-plus" text="New Project" />
            </x-strux::projects-card.toolbar>
        </x-slot:toolbar>

        <x-slot:tabs>
            <x-strux::projects-card.tab name="open" active icon="phosphor-folder-open" :count="2">Open</x-strux::projects-card.tab>
            <x-strux::projects-card.tab name="closed" :count="0">Closed</x-strux::projects-card.tab>
            <x-strux::projects-card.tab name="archived">Archived</x-strux::projects-card.tab>
        </x-slot:tabs>

        <x-strux::projects-card.panel name="open" active>
            <x-strux::projects-card.list>
                <x-strux::projects-card.row title="Billing Migration" href="/projects/1" meta="Updated 2026-12-03" icon="phosphor-credit-card">
                    <x-strux::projects-card.actions>
                        <x-strux::projects-card.action icon="phosphor-copy" label="Duplicate Project" wire:click="duplicate(1)" />
                        <x-strux::projects-card.action icon="phosphor-pencil-simple" label="Edit Project" as="a" href="/projects/1/edit" />
                    </x-strux::projects-card.actions>
                </x-strux::projects-card.row>
                <x-strux::projects-card.row title="Station Rollout" />
            </x-strux::projects-card.list>
            <x-strux::projects-card.footer href="/projects">View All Projects</x-strux::projects-card.footer>
        </x-strux::projects-card.panel>

        <x-strux::projects-card.panel name="closed">
            <x-strux::empty-state heading="No Closed Projects" size="sm" />
        </x-strux::projects-card.panel>

        <x-strux::projects-card.panel name="archived">Archived rows</x-strux::projects-card.panel>
    </x-strux::projects-card>
BLADE;

it('renders a card with the title as a heading and the toolbar beside it', function () use ($xpath, $card) {
    $dom = $xpath($this->render($card));

    $root = $dom->query('//body/*')->item(0);
    $header = $dom->query('//*[@data-slot="projects-card-header"]')->item(0);

    expect($root->getAttribute('data-slot'))->toBe('card')
        ->and($root->getAttribute('class'))->toContain('h-full')
        ->and($root->getAttribute('wire:key'))->toBe('projects')
        ->and($root->hasAttribute('id'))->toBeFalse()
        ->and(trim($dom->query('.//h2[@data-slot="card-title"]', $header)->item(0)->textContent))->toBe('Projects')
        ->and($dom->query('.//input[@type="search"]', $header)->length)->toBe(1)
        ->and($header->textContent)->toContain('New Project');
});

it('follows a surrounding page-body level for the title', function () {
    expect($this->render('<x-strux::page-body level="3"><x-strux::projects-card title="Projects" /></x-strux::page-body>'))
        ->toMatch('/<h3[^>]*data-slot="card-title"[^>]*>\s*Projects\s*<\/h3>/');
});

it('leaves out the header without a title or toolbar, and the tablist without tabs', function () use ($xpath) {
    $dom = $xpath($this->render(<<<'BLADE'
        <x-strux::projects-card>
            <x-strux::projects-card.list>
                <x-strux::projects-card.row title="Billing Migration" />
            </x-strux::projects-card.list>
        </x-strux::projects-card>
    BLADE));

    expect($dom->query('//*[@data-slot="projects-card-header"]')->length)->toBe(0)
        ->and($dom->query('//*[@role="tablist"]')->length)->toBe(0)
        ->and($dom->query('//*[@x-data]')->length)->toBe(0)
        ->and($dom->query('//*[@data-slot="projects-card-panels"]')->item(0)->textContent)->toContain('Billing Migration');
});

it('names the tablist after the title and gives it the id', function () use ($xpath, $card) {
    $tablist = $xpath($this->render($card))->query('//*[@role="tablist"]')->item(0);

    expect($tablist->getAttribute('id'))->toBe('team-projects')
        ->and($tablist->getAttribute('aria-label'))->toBe('Projects')
        ->and($tablist->getAttribute('aria-orientation'))->toBe('horizontal');
});

it('names an untitled tablist Tabs and falls back to the projects-card prefix', function () use ($xpath) {
    $dom = $xpath($this->render(<<<'BLADE'
        <x-strux::projects-card>
            <x-slot:tabs><x-strux::projects-card.tab name="open" active>Open</x-strux::projects-card.tab></x-slot:tabs>
            <x-strux::projects-card.panel name="open" active>Rows</x-strux::projects-card.panel>
        </x-strux::projects-card>
    BLADE));

    $tablist = $dom->query('//*[@role="tablist"]')->item(0);

    expect($tablist->getAttribute('aria-label'))->toBe('Tabs')
        ->and($tablist->hasAttribute('id'))->toBeFalse()
        ->and($dom->query("//button[@id='projects-card-tab-open'][@aria-controls='projects-card-panel-open'][@tabindex='0']")->length)->toBe(1)
        ->and($dom->query("//div[@id='projects-card-panel-open'][@role='tabpanel'][@aria-labelledby='projects-card-tab-open']")->length)->toBe(1);
});

it('wires each tab to its panel and marks the active pair', function () use ($xpath, $card) {
    $dom = $xpath($this->render($card));

    foreach (['open' => true, 'closed' => false, 'archived' => false] as $name => $active) {
        $tab = $dom->query("//button[@id='team-projects-tab-{$name}']")->item(0);
        $panel = $dom->query("//div[@id='team-projects-panel-{$name}']")->item(0);

        expect($tab->getAttribute('type'))->toBe('button')
            ->and($tab->getAttribute('role'))->toBe('tab')
            ->and($tab->getAttribute('aria-selected'))->toBe($active ? 'true' : 'false')
            ->and($tab->getAttribute('aria-controls'))->toBe("team-projects-panel-{$name}")
            ->and($tab->getAttribute('tabindex'))->toBe($active ? '0' : '-1')
            ->and($tab->getAttribute('x-bind:aria-selected'))->toBe('tabsAriaSelected')
            ->and($panel->getAttribute('role'))->toBe('tabpanel')
            ->and($panel->getAttribute('aria-labelledby'))->toBe("team-projects-tab-{$name}")
            ->and($panel->getAttribute('x-bind:hidden'))->toBe('tabsPanelHidden')
            ->and($panel->hasAttribute('hidden'))->toBe(! $active);
    }
});

it('shows a tab count, zero included, as part of its name', function () use ($xpath, $card) {
    $dom = $xpath($this->render($card));
    $name = fn (string $tab) => trim(preg_replace('/\s+/', ' ', $dom->query("//button[@id='team-projects-tab-{$tab}']")->item(0)->textContent));

    expect($name('open'))->toBe('Open 2')
        ->and($name('closed'))->toBe('Closed 0')
        ->and($name('archived'))->toBe('Archived')
        ->and($dom->query("//button[@id='team-projects-tab-open']//svg[@aria-hidden='true']")->length)->toBe(1)
        ->and($dom->query("//button[@id='team-projects-tab-closed']//svg")->length)->toBe(0);
});

it('renders a row with an icon tile, a title link, meta and its actions', function () use ($xpath, $card) {
    $dom = $xpath($this->render($card));
    $row = $dom->query('//a[@href="/projects/1"]/ancestor::div[contains(@class, "not-first:border-t")][1]')->item(0);

    expect($row)->not->toBeNull()
        ->and(trim($dom->query('.//a[@href="/projects/1"]', $row)->item(0)->textContent))->toBe('Billing Migration')
        ->and($row->textContent)->toContain('Updated 2026-12-03')
        ->and($dom->query('.//span[contains(@class, "size-9.5")]/svg[@aria-hidden="true"]', $row)->length)->toBe(1)
        ->and($dom->query('.//*[@aria-label="Duplicate Project"]', $row)->length)->toBe(1);
});

it('renders a row without href, meta, icon or actions as plain text', function () use ($xpath) {
    $dom = $xpath($this->render('<x-strux::projects-card.row title="Station Rollout" class="custom-row" />'));
    $row = $dom->query('//body/div')->item(0);

    expect($row->getAttribute('class'))->toContain('custom-row')
        ->and($dom->query('.//a', $row)->length)->toBe(0)
        ->and($dom->query('.//svg', $row)->length)->toBe(0)
        ->and(trim($row->textContent))->toBe('Station Rollout');
});

it('puts the media slot in the tile instead of the icon', function () {
    $html = $this->render(<<<'BLADE'
        <x-strux::projects-card.row title="Partner Portal" icon="phosphor-handshake">
            <x-slot:media><img src="/img/logos/partner.svg" alt="" /></x-slot:media>
        </x-strux::projects-card.row>
    BLADE);

    expect($html)->toContain('src="/img/logos/partner.svg"')->not->toContain('<svg');
});

it('renders an action as a ghost icon button named by its label, with a keyboard tooltip', function () use ($xpath) {
    $dom = $xpath($this->render('<x-strux::projects-card.action icon="phosphor-copy" label="Duplicate Project" wire:click="duplicate(1)" class="custom-action" />'));

    $button = $dom->query('//button')->item(0);
    $tooltip = $dom->query('//*[@role="tooltip"]')->item(0);

    expect($button->getAttribute('type'))->toBe('button')
        ->and($button->getAttribute('aria-label'))->toBe('Duplicate Project')
        ->and($button->getAttribute('wire:click'))->toBe('duplicate(1)')
        ->and(explode(' ', $button->getAttribute('class')))->toContain('btn-ghost', 'btn-sm', 'btn-icon-only', 'custom-action')
        ->and($button->parentNode->getAttribute('x-data'))->toBe('struxTooltip')
        ->and(trim($tooltip->textContent))->toBe('Duplicate Project');
});

it('renders an action as a link, a submit button or a disabled button', function () use ($xpath) {
    $link = $xpath($this->render('<x-strux::projects-card.action icon="phosphor-pencil-simple" label="Edit Project" as="a" href="/projects/1/edit" />'));
    $submit = $xpath($this->render('<x-strux::projects-card.action icon="phosphor-check" label="Save Project" type="submit" />'));
    $disabled = $xpath($this->render('<x-strux::projects-card.action icon="phosphor-archive" label="Close Project" disabled />'));

    expect($link->query('//a[@href="/projects/1/edit"][@aria-label="Edit Project"]')->length)->toBe(1)
        ->and($link->query('//button')->length)->toBe(0)
        ->and($submit->query('//button[@type="submit"]')->length)->toBe(1)
        // disabled with its label as the tooltip: still focusable, so the keyboard reaches the label
        ->and($disabled->query('//button[@aria-disabled="true"][not(@disabled)]')->length)->toBe(1)
        ->and(trim($disabled->query('//*[@role="tooltip"]')->item(0)->textContent))->toBe('Close Project');
});

it('groups actions side by side', function () use ($xpath) {
    $dom = $xpath($this->render(<<<'BLADE'
        <x-strux::projects-card.actions aria-label="Project actions">
            <x-strux::projects-card.action icon="phosphor-copy" label="Duplicate Project" />
            <x-strux::projects-card.action icon="phosphor-archive" label="Close Project" />
        </x-strux::projects-card.actions>
    BLADE));

    $group = $dom->query('//body/div')->item(0);

    expect($group->getAttribute('aria-label'))->toBe('Project actions')
        ->and($dom->query('.//button[@aria-label]', $group)->length)->toBe(2);
});

it('renders the footer link with a decorative icon, the default caret or another', function () use ($xpath) {
    $html = $this->render('<x-strux::projects-card.footer href="/projects" class="custom-footer">View All Projects</x-strux::projects-card.footer>');
    $arrow = $this->render('<x-strux::projects-card.footer href="/projects" icon="phosphor-arrow-right">View All</x-strux::projects-card.footer>');
    $path = fn (string $icon) => preg_replace('/^.*?<path d="([^"]+)".*$/s', '$1', $this->render("<x-icon name=\"{$icon}\" />"));

    $dom = $xpath($html);
    $link = $dom->query('//a[@href="/projects"]')->item(0);

    expect($dom->query('//body/div')->item(0)->getAttribute('class'))->toContain('custom-footer')
        ->and(trim(preg_replace('/\s+/', ' ', $link->textContent)))->toBe('View All Projects')
        ->and($dom->query('//a/svg[@aria-hidden="true"]')->length)->toBe(1)
        ->and($html)->toContain($path('phosphor-caret-right'))
        ->and($arrow)->toContain($path('phosphor-arrow-right'))->not->toContain($path('phosphor-caret-right'));
});

it('shows a labelled search field only when the toolbar has a search name', function () use ($xpath) {
    $search = $xpath($this->render('<x-strux::projects-card.toolbar search-name="q" search-placeholder="Search projects" search-label="Search all projects" class="custom-toolbar" />'));
    $defaults = $xpath($this->render('<x-strux::projects-card.toolbar search-name="term" />'));
    $none = $xpath($this->render('<x-strux::projects-card.toolbar><x-strux::button size="sm" text="New Project" /></x-strux::projects-card.toolbar>'));

    $input = $search->query('//input')->item(0);

    expect($search->query('//body/div')->item(0)->getAttribute('class'))->toContain('custom-toolbar')
        ->and($input->getAttribute('type'))->toBe('search')
        ->and($input->getAttribute('name'))->toBe('q')
        ->and($input->getAttribute('id'))->toBe('input-q')
        ->and($input->getAttribute('placeholder'))->toBe('Search projects')
        ->and($input->getAttribute('aria-label'))->toBe('Search all projects')
        ->and($defaults->query('//input')->item(0)->getAttribute('placeholder'))->toBe('Search')
        ->and($defaults->query('//input')->item(0)->getAttribute('aria-label'))->toBe('Search')
        ->and($none->query('//input')->length)->toBe(0)
        ->and($none->query('//button')->item(0)->textContent)->toContain('New Project');
});

it('insets the list to the card gutter', function () use ($xpath) {
    $list = $xpath($this->render('<x-strux::projects-card.list class="custom-list"><span>Row</span></x-strux::projects-card.list>'))->query('//body/div')->item(0);

    expect(explode(' ', $list->getAttribute('class')))->toContain('px-6', 'custom-list')
        ->and($list->textContent)->toContain('Row');
});

it('renders its docblock examples', function (string $view) use ($examples) {
    $html = $this->render($examples($view), ['project' => (object) ['id' => 7]]);

    expect(trim($html))->not->toBe('')->not->toContain('{{');
})->with([
    'projects-card' => 'projects-card/index',
    'projects-card.toolbar' => 'projects-card/toolbar',
    'projects-card.tab' => 'projects-card/tab',
    'projects-card.panel' => 'projects-card/panel',
    'projects-card.list' => 'projects-card/list',
    'projects-card.row' => 'projects-card/row',
    'projects-card.actions' => 'projects-card/actions',
    'projects-card.action' => 'projects-card/action',
    'projects-card.footer' => 'projects-card/footer',
]);
