<?php

use Illuminate\Support\Str;

/*
 * <x-strux::integration-card> and its parts. Structure and contract only (tags, attributes, the classes that carry a
 * prop's effect), so restyling doesn't break these.
 */

$examples = function (string $view): string {
    $source = file_get_contents(dirname(__DIR__, 2) . "/resources/views/components/integration-card/{$view}.blade.php");
    preg_match('/\{\{--(.*?)--\}\}/s', $source, $doc);

    return Str::after($doc[1], "\n    Examples\n");
};

describe('integration-card', function () {
    it('renders a card with the name and description, and nothing else by default', function () {
        $html = $this->render('<x-strux::integration-card name="Slack" description="Post alerts to a channel." />');

        expect($html)
            ->toMatch('/^\s*<div\s+data-slot="integration-card"\s+data-variant="card"/')
            ->toContain('rounded-xl border')
            ->toMatch('/<p class="[^"]*font-semibold[^"]*">Slack<\/p>/')
            ->toContain('Post alerts to a channel.')
            ->not->toContain('<img')
            ->not->toContain('type="checkbox"')
            ->not->toContain('class="btn')
            ->not->toContain('border-t');
    });

    it('needs a name', function () {
        $this->render('<x-strux::integration-card />');
    })->throws(Exception::class);

    it('frames a logo URL in a tile, or shows it bare', function () {
        $tiled = $this->render('<x-strux::integration-card name="Slack" logo="/slack.svg" />');
        $bare = $this->render('<x-strux::integration-card name="Slack" logo="/slack.svg" :logo-tile="false" />');

        expect($tiled)->toMatch('/<span class="[^"]*size-10 rounded-lg border[^"]*">\s*<img src="\/slack.svg" alt=""/')
            ->and($bare)->toContain('<img src="/slack.svg" alt=""')->not->toContain('size-10 rounded-lg border');
    });

    it('takes logo markup from the logo slot', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::integration-card name="Bank Transfer">
                <x-slot:logo><span class="mark">B</span></x-slot:logo>
            </x-strux::integration-card>
        BLADE);

        expect($html)->toContain('<span class="mark">B</span>')->not->toContain('<img');
    });

    it('renders the built-in Connect toggle and action on a ruled footer', function () {
        $html = $this->render('<x-strux::integration-card name="Slack" connect-name="integrations[slack]" connected action-label="View Integration" action-href="/integrations/slack" />');

        expect($html)
            ->toContain('mt-auto border-t')
            ->toMatch('/<input\s+type="checkbox"\s+id="integration-connect-integrationsslack"\s+name="integrations\[slack\]"\s+value="1"\s+checked/')
            ->toContain('<span class="sr-only"> Slack</span>')
            ->toMatch('/<a\s+href="\/integrations\/slack"[^>]*class="btn btn-secondary-outline btn-sm"/')
            ->toContain('View Integration');
    });

    it('renders the action as a button without an href, and an unchecked toggle by default', function () {
        $html = $this->render('<x-strux::integration-card name="Slack" connect-name="slack" action-label="Manage" />');

        expect($html)
            ->toMatch('/<button\s+type="button"[^>]*class="btn btn-secondary-outline btn-sm"/')
            ->not->toMatch('/value="1"\s+checked/');
    });

    it('lets the toggle and action slots replace the built-ins', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::integration-card name="Sentry" connect-name="sentry" action-label="Ignored">
                <x-slot:toggle><span>My Switch</span></x-slot:toggle>
                <x-slot:action><span>My Action</span></x-slot:action>
            </x-strux::integration-card>
        BLADE);

        expect($html)
            ->toContain('<span>My Switch</span>')
            ->toContain('<span>My Action</span>')
            ->not->toContain('type="checkbox"')
            ->not->toContain('Ignored');
    });

    it('renders extra body content from the default slot', function () {
        $html = $this->render('<x-strux::integration-card name="PayPal"><ul><li>1 business day.</li></ul></x-strux::integration-card>');

        expect($html)->toContain('<ul><li>1 business day.</li></ul>');
    });

    it('renders a row as an li with the controls at its end', function () {
        $html = $this->render('<x-strux::integration-card as="li" variant="row" name="PayPal" connect-name="paypal" action-label="Connect with PayPal" class="first:pt-6" />');

        expect($html)
            ->toMatch('/^\s*<li\s+data-slot="integration-card"\s+data-variant="row"/')
            ->toContain('first:pt-6')
            ->not->toContain('rounded-xl')
            ->not->toContain('border-t')
            ->toContain('shrink-0')
            ->toContain('Connect with PayPal')
            ->toMatch('/<\/li>\s*$/');
    });
});

describe('integration-card.connect', function () {
    it('is a visually hidden checkbox inside its label', function () {
        $html = $this->render('<x-strux::integration-card.connect name="integrations[github]" integration="GitHub" wire:model.live="connections.github" />');

        expect($html)
            ->toMatch('/<label\s+for="integration-connect-integrationsgithub"/')
            ->toMatch('/<input\s+type="checkbox"\s+id="integration-connect-integrationsgithub"\s+name="integrations\[github\]"\s+value="1"/')
            ->toContain('wire:model.live="connections.github"')
            ->toMatch('/class="peer sr-only"/')
            ->toContain('has-focus-visible:outline-2')
            ->toContain('has-checked:')
            ->toMatch('/<span class="peer-checked:hidden">Connect<span class="sr-only"> GitHub<\/span><\/span>/')
            ->toMatch('/<span class="hidden[^"]*peer-checked:inline-flex">.*<span>Connected<span class="sr-only"> GitHub<\/span><\/span>/s')
            ->not->toMatch('/\s(checked|disabled)\s*>/');
    });

    it('starts checked or disabled, with its own id, value and labels', function () {
        $html = $this->render('<x-strux::integration-card.connect name="x" id="slack-toggle" value="on" checked disabled connect-label="Link" connected-label="Linked" />');

        expect($html)
            ->toContain('for="slack-toggle"')
            ->toContain('id="slack-toggle"')
            ->toContain('value="on"')
            ->toMatch('/\schecked/')
            ->toMatch('/\sdisabled/')
            ->toContain('cursor-not-allowed')
            ->toContain('>Link</span>')
            ->toContain('<span>Linked</span>')
            ->not->toContain('sr-only">');
    });

    it('derives the same id on every render', function () {
        $one = $this->render('<x-strux::integration-card.connect name="integrations[slack]" />');
        $two = $this->render('<x-strux::integration-card.connect name="integrations[slack]" />');

        expect($one)->toBe($two);
    });

    it('needs a name', function () {
        $this->render('<x-strux::integration-card.connect />');
    })->throws(Exception::class);
});

describe('integration-card.grid', function () {
    it('is a container-width grid that takes classes', function () {
        $html = $this->render('<x-strux::integration-card.grid class="xl:grid-cols-3!"><div>Card</div></x-strux::integration-card.grid>');

        expect($html)
            ->toMatch('/<div data-slot="integration-grid" class="grid grid-cols-\[repeat\(auto-fill,[^"]*xl:grid-cols-3!"/')
            ->toContain('<div>Card</div>');
    });
});

it('renders the docblock examples', function (string $view, array $expected) use ($examples) {
    $html = $this->render($examples($view));

    foreach ($expected as $text) {
        expect($html)->toContain($text);
    }
})->with([
    'index' => ['index', ['Post deploy and incident alerts', 'name="integrations[slack]"', 'View Integration', 'Add Bank Account', '<li', 'name="integrations[sentry]"']],
    'connect' => ['connect', ['name="integrations[slack]"', 'wire:model.live="connections.github"', 'sr-only"> GitHub']],
    'grid' => ['grid', ['Slack', 'GitHub', 'PagerDuty', 'data-slot="integration-grid"']],
]);
