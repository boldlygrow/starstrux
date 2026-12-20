<?php

/*
 * <x-strux::page-tabs>: a card of headline-number tabs, the struxTabs component. These hold the contract (ids, ARIA,
 * the Alpine bindings, each prop and slot), not class strings, apart from the classes that carry behaviour.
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

$strip = <<<'BLADE'
    <x-strux::page-tabs id="usage" aria-label="Usage" class="mt-4" wire:key="usage-card">
        <x-slot:tabs>
            <x-strux::page-tabs.tab name="tenants" active icon="phosphor-buildings" value="1,379" trend="up" trend-value="4%">Active Tenants</x-strux::page-tabs.tab>
            <x-strux::page-tabs.tab name="deploys" value="214" trend="down" trend-value="12%" class="custom-tab">Deploys</x-strux::page-tabs.tab>
        </x-slot:tabs>

        <x-strux::page-tabs.panel name="tenants" active>Tenants chart</x-strux::page-tabs.panel>
        <x-strux::page-tabs.panel name="deploys" class="custom-panel">Deploys chart</x-strux::page-tabs.panel>
    </x-strux::page-tabs>
BLADE;

it('renders a card with a named tablist that carries the id', function () use ($xpath, $strip) {
    $dom = $xpath($this->render($strip));

    $root = $dom->query('//body/*')->item(0);
    expect($root->getAttribute('data-slot'))->toBe('card')
        ->and($root->getAttribute('class'))->toContain('mt-4')
        ->and($root->getAttribute('wire:key'))->toBe('usage-card')
        ->and($root->getAttribute('x-data'))->toBe('struxTabs')
        ->and($root->hasAttribute('data-strux-tabs'))->toBeTrue();

    $tablist = $dom->query('//*[@role="tablist"]')->item(0);
    expect($tablist->getAttribute('id'))->toBe('usage')
        ->and($tablist->getAttribute('aria-label'))->toBe('Usage')
        ->and($tablist->getAttribute('aria-orientation'))->toBe('horizontal')
        ->and($tablist->getAttribute('x-on:keydown'))->toBe('tabsMove')
        ->and($dom->query('.//button[@role="tab"]', $tablist)->length)->toBe(2);
});

it('wires each tab to its panel for struxTabs and assistive tech', function () use ($xpath, $strip) {
    $dom = $xpath($this->render($strip));

    foreach (['tenants', 'deploys'] as $name) {
        $tab = $dom->query("//button[@id='usage-tab-{$name}']")->item(0);
        $panel = $dom->query("//div[@id='usage-panel-{$name}']")->item(0);

        expect($tab->getAttribute('type'))->toBe('button')
            ->and($tab->getAttribute('role'))->toBe('tab')
            ->and($tab->getAttribute('aria-controls'))->toBe("usage-panel-{$name}")
            ->and($tab->getAttribute('x-on:click'))->toBe('tabsSelect')
            ->and($tab->getAttribute('x-bind:aria-selected'))->toBe('tabsAriaSelected')
            ->and($tab->getAttribute('x-bind:tabindex'))->toBe('tabsTabStop')
            ->and($panel->getAttribute('role'))->toBe('tabpanel')
            ->and($panel->getAttribute('aria-labelledby'))->toBe("usage-tab-{$name}")
            ->and($panel->getAttribute('x-bind:hidden'))->toBe('tabsPanelHidden')
            ->and($panel->getAttribute('x-bind:tabindex'))->toBe('tabsPanelStop');
    }
});

it('marks the active tab and hides the other panels', function () use ($xpath, $strip) {
    $dom = $xpath($this->render($strip));

    $active = $dom->query("//button[@id='usage-tab-tenants']")->item(0);
    $idle = $dom->query("//button[@id='usage-tab-deploys']")->item(0);

    expect($active->getAttribute('aria-selected'))->toBe('true')
        ->and($active->getAttribute('tabindex'))->toBe('0')
        ->and($idle->getAttribute('aria-selected'))->toBe('false')
        ->and($idle->getAttribute('tabindex'))->toBe('-1')
        ->and($dom->query("//div[@id='usage-panel-tenants']")->item(0)->hasAttribute('hidden'))->toBeFalse()
        ->and($dom->query("//div[@id='usage-panel-deploys']")->item(0)->hasAttribute('hidden'))->toBeTrue();
});

it('merges attributes onto the tab and the panel', function () use ($xpath, $strip) {
    $dom = $xpath($this->render($strip));

    expect($dom->query("//button[@id='usage-tab-deploys']")->item(0)->getAttribute('class'))->toContain('custom-tab')
        ->and($dom->query("//div[@id='usage-panel-deploys']")->item(0)->getAttribute('class'))->toContain('custom-panel');
});

it('falls back to the page-tabs prefix and names the tablist Tabs by default', function () use ($xpath) {
    $dom = $xpath($this->render(<<<'BLADE'
        <x-strux::page-tabs>
            <x-slot:tabs><x-strux::page-tabs.tab name="a" active>A</x-strux::page-tabs.tab></x-slot:tabs>
            <x-strux::page-tabs.panel name="a" active>Panel A</x-strux::page-tabs.panel>
        </x-strux::page-tabs>
    BLADE));

    $tablist = $dom->query('//*[@role="tablist"]')->item(0);
    expect($tablist->getAttribute('aria-label'))->toBe('Tabs')
        ->and($tablist->hasAttribute('id'))->toBeFalse()
        ->and($dom->query("//button[@id='page-tabs-tab-a'][@aria-controls='page-tabs-panel-a']")->length)->toBe(1)
        ->and($dom->query("//div[@id='page-tabs-panel-a'][@aria-labelledby='page-tabs-tab-a']")->length)->toBe(1);
});

it('pads the panels by default and runs them edge to edge when padded is false', function () use ($xpath) {
    $blade = fn (string $padded) => <<<BLADE
        <x-strux::page-tabs id="p" {$padded}>
            <x-slot:tabs><x-strux::page-tabs.tab name="a" active>A</x-strux::page-tabs.tab></x-slot:tabs>
            <x-strux::page-tabs.panel name="a" active>Panel A</x-strux::page-tabs.panel>
        </x-strux::page-tabs>
    BLADE;

    $padded = $xpath($this->render($blade('')))->query('//*[@data-slot="page-tabs-panels"]')->item(0);
    $flush = $xpath($this->render($blade(':padded="false"')))->query('//*[@data-slot="page-tabs-panels"]')->item(0);

    expect($padded->getAttribute('class'))->toContain('px-6')
        ->and($flush->getAttribute('class'))->not->toContain('px-6')
        ->and($flush->textContent)->toContain('Panel A');
});

it('shows the label, the value from md up and a decorative icon', function () use ($xpath, $strip) {
    $tab = $xpath($this->render($strip))->query("//button[@id='usage-tab-tenants']")->item(0);
    $dom = $tab->ownerDocument;
    $x = new DOMXPath($dom);

    $icon = $x->query('.//svg', $tab)->item(0);
    $value = $x->query('.//span[contains(@class, "md:flex")]', $tab)->item(0);

    expect($tab->textContent)->toContain('Active Tenants')
        ->and($icon->getAttribute('aria-hidden'))->toBe('true')
        ->and($icon->getAttribute('class'))->toContain('lg:block')
        ->and(explode(' ', $value->getAttribute('class')))->toContain('hidden')
        ->and($value->textContent)->toContain('1,379');
});

it('says the direction of a trend in words, not only in colour', function () use ($xpath) {
    $render = fn (string $attrs) => $xpath($this->render(
        "<x-strux::page-tabs id=\"t\"><x-slot:tabs><x-strux::page-tabs.tab name=\"a\" active value=\"10\" {$attrs}>A</x-strux::page-tabs.tab></x-slot:tabs></x-strux::page-tabs>"
    ))->query('//button[@role="tab"]')->item(0);

    $up = $render('trend="up" trend-value="4%"');
    $down = $render('trend="down" trend-value="12%"');
    $sideways = $render('trend="flat" trend-value="0%"');
    $valueOnly = $render('trend-value="3%"');

    $srText = fn (DOMElement $el) => trim((new DOMXPath($el->ownerDocument))->query('.//*[contains(@class, "sr-only")]', $el)->item(0)?->textContent ?? '');

    expect($srText($up))->toBe('Up')
        ->and($up->textContent)->toContain('4%')
        ->and($up->ownerDocument->saveHTML($up))->toContain('text-emerald-700')
        ->and($srText($down))->toBe('Down')
        ->and($down->textContent)->toContain('12%')
        ->and($down->ownerDocument->saveHTML($down))->toContain('text-red-700')
        ->and($srText($sideways))->toBe('')
        ->and($sideways->textContent)->not->toContain('0%')
        ->and($valueOnly->textContent)->not->toContain('3%');
});

it('leaves out the value row when a tab has no value', function () use ($xpath) {
    $tab = $xpath($this->render(
        '<x-strux::page-tabs id="t"><x-slot:tabs><x-strux::page-tabs.tab name="a" trend="up" trend-value="4%">Only a Label</x-strux::page-tabs.tab></x-slot:tabs></x-strux::page-tabs>'
    ))->query('//button[@role="tab"]')->item(0);

    expect(trim(preg_replace('/\s+/', ' ', $tab->textContent)))->toBe('Only a Label')
        ->and($tab->getAttribute('aria-selected'))->toBe('false');
});

it('renders its docblock examples', function (string $view) use ($examples) {
    $html = $this->render($examples($view));

    expect($html)->toContain('role="tab')->not->toContain('{{');
})->with([
    'page-tabs' => 'page-tabs/index',
    'page-tabs.tab' => 'page-tabs/tab',
    'page-tabs.panel' => 'page-tabs/panel',
]);
