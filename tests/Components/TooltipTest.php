<?php

/*
 * <x-strux::tooltip> and <x-strux::popover>: the markup their Alpine components (struxTooltip, struxPopover, in
 * <x-strux::tooltip.script>) work on, and the ARIA that ties each one to its trigger. Behaviour (delays, Escape,
 * placement) is in tests/Browser/tooltip.spec.js and popover.spec.js.
 */

$xpath = function (string $html): DOMXPath {
    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="utf-8"?><body>' . $html . '</body>');
    libxml_clear_errors();

    return new DOMXPath($doc);
};

describe('tooltip', function () use ($xpath) {
    it('wraps its content in struxTooltip with a native popover bubble, and loads its script once', function () use ($xpath) {
        $html = $this->render('<x-strux::tooltip text="One" placement="right"><button type="button">A</button></x-strux::tooltip><x-strux::tooltip text="Two"><button type="button">B</button></x-strux::tooltip>');
        $dom = $xpath($html);
        $root = $dom->query('//div[@x-data="struxTooltip"]')->item(0);
        $bubble = $dom->query('span[@role="tooltip"]', $root)->item(0);

        expect($dom->query('//div[@x-data="struxTooltip"]')->length)->toBe(2)
            ->and($root->getAttribute('data-placement'))->toBe('right')
            ->and($root->getAttribute('x-on:focusin'))->toBe('tooltipFocusIn')
            ->and($root->getAttribute('x-on:mouseenter'))->toBe('tooltipEnter')
            ->and(explode(' ', $root->getAttribute('class')))->toContain('inline-block')
            ->and($bubble->getAttribute('popover'))->toBe('manual')
            ->and($bubble->getAttribute('x-bind:style'))->toBe('tooltipStyle')
            ->and(trim($bubble->textContent))->toBe('One')
            // `fixed` and as wide as its text up to 20rem, so a long tooltip wraps rather than widening the page
            ->and(explode(' ', $bubble->getAttribute('class')))->toContain('fixed', 'w-max', 'max-w-xs', 'whitespace-normal')
            ->and(substr_count($html, "Alpine.data('struxTooltip'"))->toBe(1)
            ->and($html)->not->toContain('hs-tooltip')
            ->and((string) file_get_contents(__DIR__ . '/../../resources/views/components/layouts/app/index.blade.php'))->toContain('<x-strux::tooltip.script />');
    });

    it('falls back to the top for a placement it doesn\'t know, and is a passthrough without text', function () {
        expect($this->render('<x-strux::tooltip text="Hi" placement="sideways"><button type="button">A</button></x-strux::tooltip>'))
            ->toContain('data-placement="top"')
            ->and(trim($this->render('<x-strux::tooltip :text="null"><button type="button">A</button></x-strux::tooltip>')))
            ->toBe('<button type="button">A</button>');
    });

    it('describes its first focusable element, keeping a description it already has', function () use ($xpath) {
        $dom = $xpath($this->render('<x-strux::tooltip text="Save your work"><span class="me-1">Hi</span><a>No href</a><button type="button" aria-describedby="help">Save</button><button type="button">More</button></x-strux::tooltip>'));
        $id = $dom->query('//span[@role="tooltip"]')->item(0)->getAttribute('id');

        expect($id)->toStartWith('strux-tooltip-')
            ->and($dom->query('//button')->item(0)->getAttribute('aria-describedby'))->toBe("help {$id}")
            ->and($dom->query('//button')->item(1)->hasAttribute('aria-describedby'))->toBeFalse()
            ->and($dom->query('//a')->item(0)->hasAttribute('aria-describedby'))->toBeFalse();
    });

    it('counts anything with a non-negative tabindex as focusable, even with a > in an attribute', function () {
        expect($this->render('<x-strux::tooltip text="Copy"><span tabindex="-1">x</span><span tabindex="0" x-show="a > b">Copy</span></x-strux::tooltip>'))
            ->toMatch('/<span tabindex="0" x-show="a > b" aria-describedby="strux-tooltip-[0-9a-f]+">/');
    });

    it('leaves an icon-only control named by the same words alone: the tooltip is its name', function () use ($xpath) {
        $dom = $xpath($this->render('<x-strux::tooltip text="Invite People"><button type="button" aria-label="invite  people">+</button></x-strux::tooltip>'));

        expect($dom->query('//button')->item(0)->hasAttribute('aria-describedby'))->toBeFalse();
    });

    it('keeps a tab\'s bubble out of the accessibility tree, since a tab list may own only tabs', function () use ($xpath) {
        $tab = $xpath($this->render('<x-strux::tooltip text="Access"><button type="button" role="tab" aria-label="Access, 2" tabindex="-1">A</button></x-strux::tooltip>'));
        $button = $xpath($this->render('<x-strux::tooltip text="Export"><button type="button">A</button></x-strux::tooltip>'));

        expect($tab->query('//span[@role="tooltip"]')->item(0)->getAttribute('aria-hidden'))->toBe('true')
            ->and($button->query('//span[@role="tooltip"]')->item(0)->hasAttribute('aria-hidden'))->toBeFalse();
    });

    it('describes a disabled control when nothing can take focus, so a screen reader still hears why', function () use ($xpath) {
        $dom = $xpath($this->render('<x-strux::tooltip text="Read-only access"><button type="button" disabled>Edit</button></x-strux::tooltip>'));
        $id = $dom->query('//span[@role="tooltip"]')->item(0)->getAttribute('id');

        expect($dom->query('//button')->item(0)->getAttribute('aria-describedby'))->toBe($id)
            ->and($this->render('<x-strux::tooltip text="Locked"><span>Locked</span></x-strux::tooltip>'))->not->toContain('aria-describedby');
    });

    it('gives the same bubble the same id on every render, and different tooltips different ids', function () {
        $one = '<x-strux::tooltip text="Export"><button type="button">A</button></x-strux::tooltip>';
        preg_match_all('/id="(strux-tooltip-[0-9a-f]+)"/', $this->render($one) . $this->render($one) . $this->render('<x-strux::tooltip text="Export"><button type="button">B</button></x-strux::tooltip>'), $ids);

        expect($ids[1][0])->toBe($ids[1][1])->not->toBe($ids[1][2]);
    });
});

describe('button with a tooltip', function () use ($xpath) {
    it('is described by its tooltip, or named by it when icon-only', function () use ($xpath) {
        $text = $xpath($this->render('<x-strux::button text="Export" tooltip="Download the rows on screen" />'));
        $icon = $xpath($this->render('<x-strux::button icon="phosphor-user-plus" tooltip="Invite People" aria-label="Invite People" />'));

        expect($text->query('//button')->item(0)->getAttribute('aria-describedby'))
            ->toBe($text->query('//span[@role="tooltip"]')->item(0)->getAttribute('id'))
            ->and($icon->query('//button')->item(0)->hasAttribute('aria-describedby'))->toBeFalse()
            ->and($icon->query('//span[@role="tooltip"]')->item(0)->textContent)->toBe('Invite People');
    });

    it('stays focusable while disabled with a reason, so the keyboard reaches it; natively disabled without one', function () use ($xpath) {
        $reason = $xpath($this->render('<x-strux::button text="Save" type="submit" disabled disabledTooltip="Fill in all required fields" />'))->query('//button')->item(0);
        $plain = $xpath($this->render('<x-strux::button text="Save" disabled />'))->query('//button')->item(0);
        $loading = $xpath($this->render('<x-strux::button text="Save" loading tooltip="Saving" />'))->query('//button')->item(0);

        expect($reason->hasAttribute('disabled'))->toBeFalse()
            ->and($reason->getAttribute('aria-disabled'))->toBe('true')
            ->and($reason->getAttribute('aria-describedby'))->toStartWith('strux-tooltip-')
            ->and($plain->hasAttribute('disabled'))->toBeTrue()
            ->and($plain->hasAttribute('aria-disabled'))->toBeFalse()
            ->and($loading->hasAttribute('disabled'))->toBeTrue();
    });

    it('lets the tooltip stop an aria-disabled trigger\'s clicks on the way down', function () {
        expect($this->render('<x-strux::button text="Save" disabled disabledTooltip="Fill in all required fields" />'))
            ->toContain('x-on:click.capture="tooltipGuard"')
            ->and((string) file_get_contents(__DIR__ . '/../../resources/views/components/tooltip/script.blade.php'))
            ->toContain("closest('[aria-disabled=\"true\"]')");
    });
});

describe('popover', function () use ($xpath) {
    it('makes the trigger\'s own button a disclosure button for a native popover panel', function () use ($xpath) {
        $dom = $xpath($this->render(<<<'BLADE'
            <x-strux::popover id="sync" placement="bottom">
                <x-slot:trigger>
                    <button type="button" class="btn">About Sync</button>
                </x-slot:trigger>
                <p>Every 15 minutes.</p>
            </x-strux::popover>
        BLADE));
        $root = $dom->query('//div[@x-data="struxPopover"]')->item(0);
        $button = $dom->query('//button')->item(0);
        $panel = $dom->query('//*[@popover]')->item(0);

        expect($root->getAttribute('id'))->toBe('sync')
            ->and($root->getAttribute('data-placement'))->toBe('bottom')
            ->and($root->getAttribute('data-on'))->toBe('click')
            ->and($dom->query('//button')->length)->toBe(1)
            ->and($button->getAttribute('popovertarget'))->toBe('sync-panel')
            ->and($button->getAttribute('aria-controls'))->toBe('sync-panel')
            ->and($button->getAttribute('aria-expanded'))->toBe('false')
            ->and($button->getAttribute('x-bind:aria-expanded'))->toBe('popoverOpen')
            ->and($panel->getAttribute('id'))->toBe('sync-panel')
            ->and($panel->getAttribute('popover'))->toBe('auto')
            ->and($panel->getAttribute('x-on:beforetoggle'))->toBe('popoverToggle')
            ->and(trim($panel->textContent))->toBe('Every 15 minutes.')
            ->and($dom->query('//*[@tabindex]')->length)->toBe(0);
    });

    it('wraps a trigger with no button of its own in one, named by `label`, with a stable panel id', function () use ($xpath) {
        // On lines of their own: Blade reads `/></x-slot:trigger>` run together as text
        $blade = <<<'BLADE'
            <x-strux::popover label="About Members" on="hover">
                <x-slot:trigger>
                    <x-icon name="phosphor-info" class="size-4" aria-hidden="true" />
                </x-slot:trigger>
                Members see what is shared.
            </x-strux::popover>
        BLADE;
        $dom = $xpath($this->render($blade));
        $button = $dom->query('//button')->item(0);

        expect($button->getAttribute('aria-label'))->toBe('About Members')
            ->and($button->getAttribute('popovertarget'))->toStartWith('strux-popover-')
            ->and($button->getAttribute('popovertarget'))->toBe($xpath($this->render($blade))->query('//button')->item(0)->getAttribute('popovertarget'))
            ->and($this->render($blade))->toMatch('/<button[^>]*aria-label="About Members"[^>]*>\s*<svg/')
            ->and($dom->query('//div[@x-data="struxPopover"]')->item(0)->getAttribute('data-on'))->toBe('hover');
    });
});
