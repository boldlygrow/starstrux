<?php

use Illuminate\Support\Facades\Route;

/*
 * <x-strux::onboarding>: a setup guide on Preline's accordion contract, with its progress checklist, rows, options and
 * page shell. These hold the contract (ids, ARIA, the Preline hooks, each prop and slot), not class strings, apart
 * from the classes that carry behaviour.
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

$classes = fn (DOMElement $el) => explode(' ', preg_replace('/\s+/', ' ', trim($el->getAttribute('class'))));

$guide = <<<'BLADE'
    <x-strux::onboarding class="custom-guide" wire:key="guide">
        <x-slot:sidebar>
            <x-strux::onboarding.progress :completed="1" :total="3">
                <x-strux::onboarding.progress-item state="complete" title="Connect Your Identity Provider" />
                <x-strux::onboarding.progress-item state="current" title="Create Your First Tenant" />
                <x-strux::onboarding.progress-item state="upcoming" title="Invite Your Team" />
            </x-strux::onboarding.progress>
        </x-slot:sidebar>

        <x-slot:footnote>
            <x-strux::onboarding.footnote>You can change any of this later in Settings.</x-strux::onboarding.footnote>
        </x-slot:footnote>

        <x-strux::onboarding.step title="Connect Your Identity Provider" complete>Step one</x-strux::onboarding.step>
        <x-strux::onboarding.step title="Create Your First Tenant" open description="A tenant is one customer's isolated environment.">Step two</x-strux::onboarding.step>
    </x-strux::onboarding>
BLADE;

describe('onboarding', function () use ($xpath, $classes, $guide) {
    it('renders a card with the progress, the footnote and an accordion group of steps', function () use ($xpath, $classes, $guide) {
        $dom = $xpath($this->render($guide));

        $root = $dom->query('//body/*')->item(0);
        $group = $dom->query('//*[@data-strux-accordion]')->item(0);

        expect($root->getAttribute('data-slot'))->toBe('card')
            ->and($classes($root))->toContain('custom-guide')
            ->and($root->getAttribute('wire:key'))->toBe('guide')
            ->and($group->getAttribute('x-data'))->toBe('struxAccordion')
            ->and($group->hasAttribute('data-single'))->toBeFalse()
            ->and($group->getAttribute('x-on:strux-disclosure-open'))->toBe('accordionCloseOthers')
            ->and($group->getAttribute('x-on:keydown'))->toBe('accordionMove')
            ->and($dom->query('./*[@data-strux-disclosure]', $group)->length)->toBe(2)
            ->and($dom->query('//section[@aria-label="Setup progress"]')->length)->toBe(1)
            ->and($root->textContent)->toContain('You can change any of this later in Settings.');
    });

    it('shows the footnote from md up only', function () use ($xpath, $classes, $guide) {
        $dom = $xpath($this->render($guide));
        $note = $dom->query('//*[contains(text(), "You can change any of this")]/ancestor::div[contains(@class, "md:block")][1]')->item(0);

        expect($classes($note))->toContain('hidden', 'md:block');
    });

    it('opens one step at a time when alwaysOpen is false', function () use ($xpath) {
        $dom = $xpath($this->render('<x-strux::onboarding :always-open="false"><x-slot:sidebar>Progress</x-slot:sidebar><x-strux::onboarding.step title="One">Body</x-strux::onboarding.step></x-strux::onboarding>'));

        expect($dom->query('//*[@data-strux-accordion][@data-single]')->length)->toBe(1);
    });

    it('lets the steps take the full width without a sidebar', function () use ($xpath, $classes) {
        $dom = $xpath($this->render('<x-strux::onboarding><x-strux::onboarding.step title="One">Body</x-strux::onboarding.step></x-strux::onboarding>'));
        $group = $dom->query('//*[@data-strux-accordion]')->item(0);

        expect($classes($group))->toContain('md:col-span-3')
            ->and($dom->query('//*[contains(@class, "bg-muted")]')->length)->toBe(0);
    });
});

describe('onboarding.step', function () use ($xpath, $classes) {
    it('wires the toggle and the region for struxDisclosure and assistive tech', function () use ($xpath, $classes) {
        $dom = $xpath($this->render('<x-strux::onboarding.step title="Create Your First Tenant" description="A tenant is one customer\'s isolated environment." open class="custom-step" wire:key="s2">Step body</x-strux::onboarding.step>'));

        $root = $dom->query('//body/div')->item(0);
        $button = $dom->query('//button')->item(0);
        $body = $dom->query('//*[@role="region"]')->item(0);

        expect($root->getAttribute('id'))->toBe('onboarding-step-create-your-first-tenant')
            ->and($root->getAttribute('x-data'))->toBe('struxDisclosure')
            ->and($root->hasAttribute('data-open'))->toBeTrue()
            ->and($classes($root))->toContain('custom-step')
            ->and($root->getAttribute('wire:key'))->toBe('s2')
            ->and($button->getAttribute('type'))->toBe('button')
            ->and($button->getAttribute('id'))->toBe('onboarding-step-create-your-first-tenant-toggle')
            ->and($button->hasAttribute('data-disclosure-trigger'))->toBeTrue()
            ->and($button->getAttribute('x-on:click'))->toBe('disclosureToggle')
            ->and($button->getAttribute('x-bind:aria-expanded'))->toBe('disclosureAriaExpanded')
            ->and($button->getAttribute('aria-expanded'))->toBe('true')
            ->and($button->getAttribute('aria-controls'))->toBe('onboarding-step-create-your-first-tenant-body')
            ->and($body->getAttribute('id'))->toBe('onboarding-step-create-your-first-tenant-body')
            ->and($body->getAttribute('x-show'))->toBe('disclosureOpen')
            ->and($body->hasAttribute('x-collapse.duration.200ms'))->toBeTrue()
            ->and($body->hasAttribute('x-cloak'))->toBeFalse()
            ->and($body->getAttribute('aria-labelledby'))->toBe('onboarding-step-create-your-first-tenant-toggle')
            ->and($body->textContent)->toContain("A tenant is one customer's isolated environment.")->toContain('Step body');
    });

    it('starts closed by default and keeps a caller id', function () use ($xpath, $classes) {
        $dom = $xpath($this->render('<x-strux::onboarding.step id="tenant-step" title="Create Your First Tenant">Body</x-strux::onboarding.step>'));

        $root = $dom->query('//body/div')->item(0);

        expect($root->getAttribute('id'))->toBe('tenant-step')
            ->and($root->hasAttribute('data-open'))->toBeFalse()
            ->and($dom->query('//button')->item(0)->getAttribute('aria-expanded'))->toBe('false')
            ->and($dom->query('//button')->item(0)->getAttribute('aria-controls'))->toBe('tenant-step-body')
            ->and($dom->query('//*[@id="tenant-step-body"]')->item(0)->hasAttribute('x-cloak'))->toBeTrue()
            ->and($dom->query('//p')->length)->toBe(0);
    });

    it('puts the toggle in a heading, an h2 or the page-body level', function () use ($xpath) {
        $h2 = $xpath($this->render('<x-strux::onboarding.step title="Invite Your Team">Body</x-strux::onboarding.step>'));
        $h3 = $xpath($this->render('<x-strux::page-body level="3"><x-strux::onboarding.step title="Invite Your Team">Body</x-strux::onboarding.step></x-strux::page-body>'));

        expect($h2->query('//div[@data-strux-disclosure]/h2/button[@data-disclosure-trigger]')->length)->toBe(1)
            ->and($h3->query('//h3/button[@data-disclosure-trigger]')->length)->toBe(1);
    });

    it('says a step is complete in words, inside the toggle', function () use ($xpath) {
        $done = $xpath($this->render('<x-strux::onboarding.step title="Connect" complete>Body</x-strux::onboarding.step>'))->query('//button')->item(0);
        $todo = $xpath($this->render('<x-strux::onboarding.step title="Connect">Body</x-strux::onboarding.step>'))->query('//button')->item(0);

        expect(preg_replace('/\s+/', ' ', trim($done->textContent)))->toBe('Connect Complete')
            ->and(trim($todo->textContent))->toBe('Connect')
            ->and((new DOMXPath($todo->ownerDocument))->query('.//svg[@aria-hidden="true"]', $todo)->length)->toBe(1);
    });
});

describe('onboarding.progress', function () use ($xpath, $classes) {
    it('writes the completed line from the counts, or the label', function () use ($xpath) {
        $counts = $xpath($this->render('<x-strux::onboarding.progress :completed="2" :total="3"><x-strux::onboarding.progress-item title="A" /></x-strux::onboarding.progress>'));
        $label = $xpath($this->render('<x-strux::onboarding.progress label="One Step Left" :completed="2" :total="3" />'));
        $partial = $xpath($this->render('<x-strux::onboarding.progress :completed="2" />'));

        expect(trim($counts->query('//section/p')->item(0)->textContent))->toBe('2 of 3 completed')
            ->and(trim($label->query('//section/p')->item(0)->textContent))->toBe('One Step Left')
            ->and($partial->query('//section/p')->length)->toBe(0);
    });

    it('is a named section holding an ordered list, renamed by aria-label', function () use ($xpath, $classes) {
        $default = $xpath($this->render('<x-strux::onboarding.progress class="custom-progress"><x-strux::onboarding.progress-item title="A" /></x-strux::onboarding.progress>'));
        $renamed = $xpath($this->render('<x-strux::onboarding.progress aria-label="Workspace setup" />'));

        $section = $default->query('//section')->item(0);

        expect($section->getAttribute('aria-label'))->toBe('Setup progress')
            ->and($classes($section))->toContain('custom-progress')
            ->and($default->query('//section/ol[@role="list"]/li')->length)->toBe(1)
            ->and($renamed->query('//section')->item(0)->getAttribute('aria-label'))->toBe('Workspace setup');
    });
});

describe('onboarding.progress-item', function () use ($xpath, $classes) {
    it('marks each state for sight and for screen readers', function (string $state, ?string $current, string $sr) use ($xpath) {
        $li = $xpath($this->render('<ol><x-strux::onboarding.progress-item :state="$state" title="Create Your First Tenant" /></ol>', ['state' => $state]))
            ->query('//li')->item(0);
        $srText = trim((new DOMXPath($li->ownerDocument))->query('.//*[contains(@class, "sr-only")]', $li)->item(0)?->textContent ?? '');

        expect($li->getAttribute('aria-current') ?: null)->toBe($current)
            ->and($srText)->toBe($sr)
            ->and(preg_replace('/\s+/', ' ', trim($li->textContent)))->toBe(trim("{$sr} Create Your First Tenant"));
    })->with([
        'complete' => ['complete', null, 'Completed:'],
        'current' => ['current', 'step', ''],
        'upcoming' => ['upcoming', null, ''],
        'unknown' => ['skipped', null, ''],
    ]);

    it('defaults to upcoming, hides its connector and takes attributes', function () use ($xpath, $classes) {
        $html = $this->render('<ol><x-strux::onboarding.progress-item title="Invite Your Team" class="custom-item" /></ol>');
        $li = $xpath($html)->query('//li')->item(0);

        expect($classes($li))->toContain('custom-item')
            ->and($html)->toContain('border-dashed')
            ->and($xpath($html)->query('//li//span[contains(@class, "group-last/progress:hidden")][@aria-hidden="true"]')->length)->toBe(1);
    });
});

describe('onboarding.list and onboarding.item', function () use ($xpath, $classes) {
    it('draws hairlines between rows', function () use ($xpath, $classes) {
        $list = $xpath($this->render('<x-strux::onboarding.list class="mt-5"><x-strux::onboarding.item title="A" /><x-strux::onboarding.item title="B" /></x-strux::onboarding.list>'))
            ->query('//body/div')->item(0);

        expect($classes($list))->toContain('divide-y', 'mt-5')
            ->and($list->childNodes->length)->toBeGreaterThan(1);
    });

    it('renders an item with an icon tile, a title, a description and a trailing slot', function () use ($xpath, $classes) {
        $dom = $xpath($this->render(<<<'BLADE'
            <x-strux::onboarding.item title="Set a Spending Limit" description="Alerts at 80% of the limit." icon="phosphor-wallet" class="custom-item">
                <x-strux::button variant="secondary" size="sm" text="Start" />
            </x-strux::onboarding.item>
        BLADE));

        $row = $dom->query('//body/div')->item(0);

        expect($classes($row))->toContain('custom-item')
            ->and($dom->query('.//span/svg[@aria-hidden="true"]', $row)->length)->toBe(1)
            ->and(trim($dom->query('.//p', $row)->item(0)->textContent))->toBe('Set a Spending Limit')
            ->and(trim($dom->query('.//p', $row)->item(1)->textContent))->toBe('Alerts at 80% of the limit.')
            ->and(trim($dom->query('.//button', $row)->item(0)->textContent))->toBe('Start');
    });

    it('takes media instead of the icon, and leaves out what is not given', function () use ($xpath) {
        $media = $xpath($this->render(<<<'BLADE'
            <x-strux::onboarding.item title="Jordan Cole" icon="phosphor-user">
                <x-slot:media><span data-test="avatar">JC</span></x-slot:media>
            </x-strux::onboarding.item>
        BLADE));
        $bare = $xpath($this->render('<x-strux::onboarding.item title="Jordan Cole" />'));

        expect($media->query('//*[@data-test="avatar"]')->length)->toBe(1)
            ->and($media->query('//svg')->length)->toBe(0)
            ->and($bare->query('//body/div/*')->length)->toBe(1)
            ->and($bare->query('//p')->length)->toBe(1);
    });
});

describe('onboarding.option', function () use ($xpath, $classes) {
    it('is a row-wide label for a native checkbox named by the title', function () use ($xpath, $classes) {
        $dom = $xpath($this->render(<<<'BLADE'
            <x-strux::onboarding.option name="integrations[]" value="slack" title="Slack" description="Posts deploy events to a channel" checked wire:model.live="integrations.slack" class="custom-option">
                <x-slot:icon><img src="/img/logos/slack.svg" alt="" /></x-slot:icon>
            </x-strux::onboarding.option>
        BLADE));

        $label = $dom->query('//body/label')->item(0);
        $input = $dom->query('//input')->item(0);
        $id = $input->getAttribute('id');

        expect($label->getAttribute('for'))->toBe($id)
            ->and($id)->toBe('onboarding-option-integrations-slack-slack')
            ->and($classes($label))->toContain('custom-option', 'cursor-pointer')
            ->and($label->hasAttribute('wire:model.live'))->toBeFalse()
            ->and($input->getAttribute('type'))->toBe('checkbox')
            ->and($input->getAttribute('name'))->toBe('integrations[]')
            ->and($input->getAttribute('value'))->toBe('slack')
            ->and($input->hasAttribute('checked'))->toBeTrue()
            ->and($input->hasAttribute('disabled'))->toBeFalse()
            ->and($input->getAttribute('wire:model.live'))->toBe('integrations.slack')
            ->and($input->getAttribute('aria-labelledby'))->toBe("{$id}-title")
            ->and(trim($dom->query("//*[@id='{$id}-title']")->item(0)->textContent))->toBe('Slack')
            ->and($input->getAttribute('aria-describedby'))->toBe("{$id}-description")
            ->and(trim($dom->query("//*[@id='{$id}-description']")->item(0)->textContent))->toBe('Posts deploy events to a channel')
            ->and($classes($input))->toContain('focus-visible:outline-2')
            ->and($dom->query('//img[@src="/img/logos/slack.svg"]')->length)->toBe(1);
    });

    it('leaves out the name, value and description when they are not given', function () use ($xpath) {
        $dom = $xpath($this->render('<x-strux::onboarding.option title="GitHub" />'));
        $input = $dom->query('//input')->item(0);

        expect($input->hasAttribute('name'))->toBeFalse()
            ->and($input->hasAttribute('value'))->toBeFalse()
            ->and($input->hasAttribute('checked'))->toBeFalse()
            ->and($input->hasAttribute('aria-describedby'))->toBeFalse()
            ->and($input->getAttribute('id'))->toBe('onboarding-option-github');
    });

    it('takes a caller id and a disabled state', function () use ($xpath, $classes) {
        $dom = $xpath($this->render('<x-strux::onboarding.option id="opt-gh" title="GitHub" disabled />'));
        $input = $dom->query('//input')->item(0);

        expect($input->getAttribute('id'))->toBe('opt-gh')
            ->and($input->hasAttribute('disabled'))->toBeTrue()
            ->and($dom->query('//label')->item(0)->getAttribute('for'))->toBe('opt-gh')
            ->and($classes($dom->query('//label')->item(0)))->toContain('cursor-not-allowed')->not->toContain('cursor-pointer');
    });

    it('keeps the same default id on every render', function () {
        $render = fn () => $this->render('<x-strux::onboarding.option name="integrations[]" value="pagerduty" title="PagerDuty" />');

        expect($render())->toBe($render());
    });
});

describe('onboarding.section', function () use ($xpath, $classes) {
    it('is a group named by its title', function () use ($xpath, $classes) {
        $dom = $xpath($this->render('<x-strux::onboarding.section title="Invite by Email" class="mt-5"><input type="email" aria-label="Email addresses" /></x-strux::onboarding.section>'));
        $group = $dom->query('//body/div')->item(0);

        expect($group->getAttribute('role'))->toBe('group')
            ->and($group->getAttribute('aria-label'))->toBe('Invite by Email')
            ->and($classes($group))->toContain('mt-5')
            ->and(trim($dom->query('.//p', $group)->item(0)->textContent))->toBe('Invite by Email')
            ->and($dom->query('.//input', $group)->length)->toBe(1);
    });

    it('is a plain wrapper without a title, and takes its own aria-label', function () use ($xpath) {
        $plain = $xpath($this->render('<x-strux::onboarding.section>Content</x-strux::onboarding.section>'))->query('//body/div')->item(0);
        $renamed = $xpath($this->render('<x-strux::onboarding.section title="Invite" aria-label="Invite teammates">Content</x-strux::onboarding.section>'))->query('//body/div')->item(0);

        expect($plain->hasAttribute('role'))->toBeFalse()
            ->and(trim($plain->textContent))->toBe('Content')
            ->and($renamed->getAttribute('aria-label'))->toBe('Invite teammates');
    });
});

describe('onboarding.nav', function () use ($xpath, $classes) {
    it('draws a back and a next button as links or buttons', function () use ($xpath, $classes) {
        $links = $xpath($this->render('<x-strux::onboarding.nav back-label="Back" back-href="/setup/1" next-label="Continue" next-href="/setup/3" class="custom-nav" />'));
        $buttons = $xpath($this->render('<x-strux::onboarding.nav back-label="Back" next-label="Continue" />'));

        expect($classes($links->query('//body/div')->item(0)))->toContain('custom-nav')
            ->and(trim($links->query('//a[@href="/setup/1"]')->item(0)->textContent))->toBe('Back')
            ->and(trim($links->query('//a[@href="/setup/3"]')->item(0)->textContent))->toBe('Continue')
            ->and($classes($links->query('//a[@href="/setup/3"]')->item(0)))->toContain('btn-primary')
            ->and($buttons->query('//button[@type="button"]')->length)->toBe(2)
            ->and($buttons->query('//a')->length)->toBe(0);
    });

    it('draws next alone at the end, and nothing without labels or slots', function () use ($xpath, $classes) {
        $next = $xpath($this->render('<x-strux::onboarding.nav next-label="Get Started" />'));
        $empty = $xpath($this->render('<x-strux::onboarding.nav />'));

        expect($next->query('//button')->length)->toBe(1)
            ->and($classes($next->query('//button/parent::div')->item(0)))->toContain('ms-auto')
            ->and($empty->query('//body/div/*')->length)->toBe(0);
    });

    it('lets the slots replace the buttons', function () use ($xpath) {
        $dom = $xpath($this->render(<<<'BLADE'
            <x-strux::onboarding.nav back-label="Ignored" next-label="Ignored">
                <x-slot:back><button type="button" wire:click="previousStep">Previous</button></x-slot:back>
                <x-slot:next><button type="submit">Finish Setup</button></x-slot:next>
            </x-strux::onboarding.nav>
        BLADE));

        expect($dom->query('//button')->item(0)->getAttribute('wire:click'))->toBe('previousStep')
            ->and($dom->query('//button[@type="submit"]')->length)->toBe(1)
            ->and($dom->query('//body')->item(0)->textContent)->not->toContain('Ignored');
    });
});

describe('onboarding.footnote', function () use ($xpath, $classes) {
    it('renders the note with a decorative icon, info by default', function () use ($xpath, $classes) {
        $info = $this->render('<x-icon name="phosphor-info" />');
        $html = $this->render('<x-strux::onboarding.footnote class="custom-note">You can change any of this later.</x-strux::onboarding.footnote>');
        $lock = $this->render('<x-strux::onboarding.footnote icon="phosphor-lock-simple">Private.</x-strux::onboarding.footnote>');
        $path = fn (string $svg) => preg_replace('/^.*?<path d="([^"]+)".*$/s', '$1', $svg);

        $note = $xpath($html)->query('//body/div')->item(0);

        expect($classes($note))->toContain('custom-note')
            ->and(trim($note->textContent))->toBe('You can change any of this later.')
            ->and($xpath($html)->query('//svg[@aria-hidden="true"]')->length)->toBe(1)
            ->and($html)->toContain($path($info))
            ->and($lock)->not->toContain($path($info));
    });
});

describe('onboarding.shell', function () use ($xpath, $classes) {
    it('renders the branding, an h1 title and the subtitle above the content', function () use ($xpath, $classes) {
        $dom = $xpath($this->render(<<<'BLADE'
            <x-strux::onboarding.shell title="Set Up Your Workspace" subtitle="Three steps, about 10 minutes." class="custom-shell">
                <x-slot:branding><span data-test="brand">Brand</span></x-slot:branding>
                <p data-test="content">Content</p>
            </x-strux::onboarding.shell>
        BLADE));

        $root = $dom->query('//body/div')->item(0);
        $column = $dom->query('./div', $root)->item(0);

        expect($classes($root))->toContain('custom-shell')
            ->and($classes($column))->toContain('max-w-4xl', 'mx-auto')
            ->and(trim($dom->query('//h1')->item(0)->textContent))->toBe('Set Up Your Workspace')
            ->and($dom->query('//h1/following-sibling::p')->item(0)->textContent)->toContain('Three steps, about 10 minutes.')
            ->and($dom->query('//*[@data-test="brand"]/following::h1')->length)->toBe(1)
            ->and($dom->query('//h1/following::*[@data-test="content"]')->length)->toBe(1);
    });

    it('takes a column width and leaves out an empty heading block', function () use ($xpath, $classes) {
        $dom = $xpath($this->render('<x-strux::onboarding.shell width="max-w-2xl"><p>Content</p></x-strux::onboarding.shell>'));
        $column = $dom->query('//body/div/div')->item(0);

        expect($classes($column))->toContain('max-w-2xl')->not->toContain('max-w-4xl')
            ->and($dom->query('//h1')->length)->toBe(0)
            ->and($dom->query('./*', $column)->length)->toBe(1);
    });
});

it('renders its docblock examples', function (string $view) use ($examples) {
    Route::get('/setup/{step}', fn () => '')->name('setup.step');
    app('router')->getRoutes()->refreshNameLookups();

    $html = $this->render($examples($view));

    expect(trim($html))->not->toBe('')->not->toContain('{{');
})->with([
    'onboarding' => 'onboarding/index',
    'onboarding.shell' => 'onboarding/shell',
    'onboarding.progress' => 'onboarding/progress',
    'onboarding.progress-item' => 'onboarding/progress-item',
    'onboarding.step' => 'onboarding/step',
    'onboarding.list' => 'onboarding/list',
    'onboarding.item' => 'onboarding/item',
    'onboarding.option' => 'onboarding/option',
    'onboarding.section' => 'onboarding/section',
    'onboarding.nav' => 'onboarding/nav',
    'onboarding.footnote' => 'onboarding/footnote',
]);
