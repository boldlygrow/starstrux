<?php

/*
 * <x-strux::project-card>: one project at a glance, on a small card. These hold the contract (each part, prop and
 * slot, the accessible names), not class strings, apart from the classes that carry behaviour.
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

it('is a small card that takes the caller\'s attributes', function () use ($xpath) {
    $root = $xpath($this->render('<x-strux::project-card id="project-7" class="h-full" wire:key="p7"><span>Body</span></x-strux::project-card>'))
        ->query('//body/*')->item(0);

    expect($root->getAttribute('data-slot'))->toBe('card')
        ->and($root->getAttribute('data-size'))->toBe('sm')
        ->and($root->getAttribute('id'))->toBe('project-7')
        ->and($root->getAttribute('class'))->toContain('h-full')
        ->and($root->getAttribute('wire:key'))->toBe('p7')
        ->and($root->textContent)->toContain('Body');
});

it('renders the header title as a card title with the full text in a tooltip', function () use ($xpath) {
    $dom = $xpath($this->render('<x-strux::project-card.header title="Customer Portal Redesign" subtitle="Acme Corp" class="custom-header" />'));

    $header = $dom->query('//*[@data-slot="project-card-header"]')->item(0);
    $title = $dom->query('//h2[@data-slot="card-title"]')->item(0);
    $tooltip = $dom->query('//*[@role="tooltip"]')->item(0);

    expect($header->getAttribute('class'))->toContain('custom-header')
        ->and(trim($title->textContent))->toBe('Customer Portal Redesign')
        ->and(explode(' ', $title->getAttribute('class')))->toContain('truncate')
        ->and($title->parentNode->getAttribute('x-data'))->toBe('struxTooltip')
        ->and(trim($tooltip->textContent))->toBe('Customer Portal Redesign')
        ->and($header->textContent)->toContain('Acme Corp');
});

it('drops the title tooltip, the subtitle and the logo tile when they are not asked for', function () use ($xpath) {
    $dom = $xpath($this->render('<x-strux::project-card.header title="Station Rollout" :title-tooltip="false" />'));

    expect($dom->query('//*[@role="tooltip"]')->length)->toBe(0)
        ->and($dom->query('//*[@x-data="struxTooltip"]')->length)->toBe(0)
        ->and($dom->query('//img')->length)->toBe(0)
        ->and($dom->query('//p')->length)->toBe(0)
        ->and(trim($dom->query('//*[@data-slot="project-card-header"]')->item(0)->textContent))->toBe('Station Rollout');
});

it('follows a surrounding page-body level for the header title', function () {
    expect($this->render('<x-strux::page-body level="3"><x-strux::project-card.header title="Station Rollout" :title-tooltip="false" /></x-strux::page-body>'))
        ->toMatch('/<h3[^>]*data-slot="card-title"[^>]*>\s*Station Rollout\s*<\/h3>/');
});

it('shows the logo from logoSrc, or the logo slot instead of it', function () use ($xpath) {
    $src = $xpath($this->render('<x-strux::project-card.header title="Portal" logo-src="/img/logos/acme.svg" logo-alt="Acme Corp" />'));
    $slot = $xpath($this->render(<<<'BLADE'
        <x-strux::project-card.header title="Portal" logo-src="/img/logos/acme.svg">
            <x-slot:logo><span data-test="logo">A</span></x-slot:logo>
        </x-strux::project-card.header>
    BLADE));
    $noAlt = $xpath($this->render('<x-strux::project-card.header title="Portal" logo-src="/img/logos/acme.svg" />'));

    expect($src->query('//img[@src="/img/logos/acme.svg"][@alt="Acme Corp"]')->length)->toBe(1)
        ->and($noAlt->query('//img[@alt=""]')->length)->toBe(1)
        ->and($slot->query('//*[@data-test="logo"]')->length)->toBe(1)
        ->and($slot->query('//img')->length)->toBe(0);
});

it('puts the menu slot at the end of the header', function () use ($xpath) {
    $dom = $xpath($this->render(<<<'BLADE'
        <x-strux::project-card.header title="Portal">
            <x-slot:menu><button type="button" data-test="menu">Actions</button></x-slot:menu>
        </x-strux::project-card.header>
    BLADE));

    $header = $dom->query('//*[@data-slot="project-card-header"]')->item(0);
    $last = $dom->query('./*[last()]', $header)->item(0);

    expect($dom->query('.//*[@data-test="menu"]', $last)->length)->toBe(1);
});

it('lays the stats out in the number of columns asked for', function (mixed $columns, string $class) use ($xpath) {
    $stats = $xpath($this->render('<x-strux::project-card.stats :columns="$columns" class="custom-stats"><x-strux::project-card.stat value="1" label="A" /></x-strux::project-card.stats>', ['columns' => $columns]))
        ->query('//*[@data-slot="project-card-stats"]')->item(0);

    expect(explode(' ', $stats->getAttribute('class')))->toContain('grid', $class, 'custom-stats');
})->with([
    'two' => [2, 'grid-cols-2'],
    'three' => [3, 'grid-cols-3'],
    'four' => ['4', 'grid-cols-4'],
    'anything else' => [7, 'grid-cols-3'],
]);

it('defaults the stats to three columns', function () use ($xpath) {
    $stats = $xpath($this->render('<x-strux::project-card.stats />'))->query('//*[@data-slot="project-card-stats"]')->item(0);

    expect(explode(' ', $stats->getAttribute('class')))->toContain('grid-cols-3');
});

it('renders a stat value over its label, with the slot when there is no value', function () use ($xpath) {
    $value = $xpath($this->render('<x-strux::project-card.stat value="34" label="Tasks" class="custom-stat" />'))->query('//body/div')->item(0);
    $zero = $this->render('<x-strux::project-card.stat :value="0" label="Done" />');
    $slot = $this->render('<x-strux::project-card.stat label="Budget Left">$12.4k</x-strux::project-card.stat>');
    $bare = $this->render('<x-strux::project-card.stat value="8" />');

    expect($value->getAttribute('class'))->toContain('custom-stat')
        ->and(preg_replace('/\s+/', ' ', trim($value->textContent)))->toBe('34 Tasks')
        ->and($zero)->toMatch('/>0<\/span>/')
        ->and($slot)->toContain('$12.4k')->toContain('Budget Left')
        ->and(substr_count($bare, '<span'))->toBe(1);
});

it('renders meta rows as a description list with text, a person or markup', function () use ($xpath) {
    $dom = $xpath($this->render(<<<'BLADE'
        <x-strux::project-card.meta class="custom-meta">
            <x-strux::project-card.meta-row label="Due Date" value="2026-07-12" class="custom-row" />
            <x-strux::project-card.meta-row label="Owner" value="Dana Reyes" avatar="/img/dana.jpg" />
            <x-strux::project-card.meta-row label="Lead" value="Sam Patel" initials="SP" />
            <x-strux::project-card.meta-row label="Category" value="ignored">
                <x-strux::project-card.category color="teal">Billing</x-strux::project-card.category>
            </x-strux::project-card.meta-row>
        </x-strux::project-card.meta>
    BLADE));

    $dl = $dom->query('//dl[@data-slot="project-card-meta"]')->item(0);
    $dd = fn (string $label) => $dom->query("//dt[normalize-space()='{$label}']/following-sibling::dd")->item(0);

    expect($dl->getAttribute('class'))->toContain('custom-meta')
        ->and($dom->query('./div[dt][dd]', $dl)->length)->toBe(4)
        ->and($dom->query('./div', $dl)->item(0)->getAttribute('class'))->toContain('custom-row')
        ->and(trim($dd('Due Date')->textContent))->toBe('2026-07-12')
        ->and(trim($dd('Owner')->textContent))->toBe('Dana Reyes')
        ->and($dom->query('.//*[@aria-hidden="true"]//img[@src="/img/dana.jpg"]', $dd('Owner'))->length)->toBe(1)
        ->and($dom->query('.//*[@aria-hidden="true"]', $dd('Lead'))->item(0)->textContent)->toContain('SP')
        ->and(trim($dd('Category')->textContent))->toBe('Billing');
});

it('colours the category dot from the palette, a hex colour or gray', function (string $color, string $expect) use ($xpath) {
    $chip = $xpath($this->render('<x-strux::project-card.category :color="$color" class="custom-chip">Billing</x-strux::project-card.category>', ['color' => $color]))
        ->query('//body/span')->item(0);
    $dot = $chip->getElementsByTagName('span')->item(0);

    expect($chip->getAttribute('class'))->toContain('custom-chip')
        ->and(trim($chip->textContent))->toBe('Billing')
        ->and($dot->getAttribute('aria-hidden'))->toBe('true')
        ->and($dot->getAttribute('class') . ' ' . $dot->getAttribute('style'))->toContain($expect);
})->with([
    'palette' => ['purple', 'bg-purple-500'],
    'orange' => ['orange', 'bg-orange-500'],
    'hex' => ['#d946ef', 'background-color: #d946ef'],
    'gray' => ['gray', 'text-icon-subtle'],
    'unknown' => ['mauve', 'text-icon-subtle'],
    'not a hex' => ['#zzz; color: red', 'text-icon-subtle'],
]);

it('defaults the category to gray', function () {
    expect($this->render('<x-strux::project-card.category>Billing</x-strux::project-card.category>'))
        ->toContain('text-icon-subtle')->not->toContain('style=');
});

it('renders the footer as a divided card footer with counts and a named progress bar', function () use ($xpath) {
    $dom = $xpath($this->render(<<<'BLADE'
        <x-strux::project-card.footer :progress="38" class="custom-footer">
            <x-strux::project-card.footer-stat icon="phosphor-chats" label="comments">2</x-strux::project-card.footer-stat>
            <x-strux::project-card.footer-stat icon="phosphor-paperclip" label="attachments">1</x-strux::project-card.footer-stat>
        </x-strux::project-card.footer>
    BLADE));

    $footer = $dom->query('//*[@data-slot="card-footer"]')->item(0);
    $bar = $dom->query('//*[@role="progressbar"]')->item(0);

    expect(explode(' ', $footer->getAttribute('class')))->toContain('border-t', 'mt-auto', 'custom-footer')
        ->and($bar->getAttribute('aria-valuenow'))->toBe('38')
        ->and($bar->getAttribute('aria-label'))->toBe('38% complete')
        ->and($bar->textContent)->toContain('38%')
        ->and(preg_replace('/\s+/', ' ', $footer->textContent))->toContain('2 comments')->toContain('1 attachments')
        ->and($dom->query('//*[contains(@class, "bg-emerald-500")]')->length)->toBe(1);
});

it('clamps the progress, takes another colour and runs the bar full width without counts', function () use ($xpath) {
    $over = $xpath($this->render('<x-strux::project-card.footer :progress="140" progress-color="warning" />'))->query('//*[@role="progressbar"]')->item(0);
    $under = $xpath($this->render('<x-strux::project-card.footer :progress="-5" />'))->query('//*[@role="progressbar"]')->item(0);

    expect($over->getAttribute('aria-valuenow'))->toBe('100')
        ->and(explode(' ', $over->getAttribute('class')))->toContain('w-full')
        ->and($over->ownerDocument->saveHTML($over))->toContain('bg-amber-500')
        ->and($under->getAttribute('aria-valuenow'))->toBe('0');
});

it('leaves the bar out when there is no progress', function () {
    expect($this->render('<x-strux::project-card.footer><x-strux::project-card.footer-stat label="comments">2</x-strux::project-card.footer-stat></x-strux::project-card.footer>'))
        ->not->toContain('progressbar')->toContain('comments');
});

it('renders a footer stat with a decorative icon and an optional screen-reader word', function () use ($xpath) {
    $stat = $xpath($this->render('<x-strux::project-card.footer-stat icon="phosphor-chats" label="comments" class="custom-stat">2</x-strux::project-card.footer-stat>'))->query('//body/span')->item(0);
    $bare = $this->render('<x-strux::project-card.footer-stat>5</x-strux::project-card.footer-stat>');

    expect($stat->getAttribute('class'))->toContain('custom-stat')
        ->and($stat->getElementsByTagName('svg')->item(0)->getAttribute('aria-hidden'))->toBe('true')
        ->and(trim($stat->getElementsByTagName('span')->item(0)->textContent))->toBe('comments')
        ->and($stat->getElementsByTagName('span')->item(0)->getAttribute('class'))->toBe('sr-only')
        ->and($bare)->not->toContain('<svg')->not->toContain('sr-only')->toContain('5');
});

it('renders its docblock examples', function (string $view) use ($examples) {
    $html = $this->render($examples($view));

    expect(trim($html))->not->toBe('')->not->toContain('{{');
})->with([
    'project-card' => 'project-card/index',
    'project-card.header' => 'project-card/header',
    'project-card.stats' => 'project-card/stats',
    'project-card.stat' => 'project-card/stat',
    'project-card.meta' => 'project-card/meta',
    'project-card.meta-row' => 'project-card/meta-row',
    'project-card.category' => 'project-card/category',
    'project-card.footer' => 'project-card/footer',
    'project-card.footer-stat' => 'project-card/footer-stat',
]);
