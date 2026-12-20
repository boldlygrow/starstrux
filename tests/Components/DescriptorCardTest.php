<?php

/*
 * <x-strux::descriptor-card> and its group: the title, description and call to action, the three layouts, the icon
 * prop and slot, the media panel's fill, the decoration layer, dismissing (CSP-safe Alpine), and the docblock
 * examples.
 */

if (! function_exists('descriptorCardExamples')) {
    function descriptorCardExamples(string $file): string
    {
        $source = file_get_contents(__DIR__ . '/../../resources/views/components/descriptor-card/' . $file);
        preg_match('/\{\{--(.*?)--\}\}/s', $source, $doc);
        $examples = substr($doc[1], strpos($doc[1], 'Examples') + strlen('Examples'));
        $examples = str_replace('" ... />', '" />', $examples);

        return collect(explode("\n", $examples))->reject(fn ($line) => str_starts_with(trim($line), '//'))->implode("\n");
    }
}

describe('descriptor-card', function () {
    it('renders a card with an h3 title and a description, vertical by default', function () {
        $html = $this->render('<x-strux::descriptor-card title="Connect a Station" description="Tenants run in a station\'s project." />');

        expect($html)
            ->toContain('data-slot="card"')
            ->toMatch('/<h3 data-slot="card-title"\s*>\s*Connect a Station\s*<\/h3>/')
            ->toMatch('/<p data-slot="card-description" class="mt-2">\s*Tenants run in a station&#039;s project.\s*<\/p>/')
            ->not->toContain('@container')
            ->not->toContain('x-data')
            ->not->toContain('<a');
    });

    it('renders the title in the element `as` names, falling back to h3', function () {
        expect($this->render('<x-strux::descriptor-card title="T" as="h2" />'))->toMatch('/<h2 data-slot="card-title"/')
            ->and($this->render('<x-strux::descriptor-card title="T" as="div" />'))->toMatch('/<div data-slot="card-title"/')
            ->and($this->render('<x-strux::descriptor-card title="T" as="section" />'))->toMatch('/<h3 data-slot="card-title"/');
    });

    it('renders the default slot under the description', function () {
        expect($this->render('<x-strux::descriptor-card title="T"><p>Extra</p></x-strux::descriptor-card>'))
            ->toMatch('/<div class="mt-4"><p>Extra<\/p><\/div>/');
    });

    it('renders a card link from ctaLabel, with its href and icon', function () {
        $html = $this->render('<x-strux::descriptor-card title="T" cta-label="Add Station" cta-href="/stations/create" />');
        $caret = $this->render('<x-strux::descriptor-card title="T" cta-label="Go" />');
        $arrow = $this->render('<x-strux::descriptor-card title="T" cta-label="Go" cta-icon="phosphor-arrow-right" />');

        expect($html)->toMatch('/<a\s+href="\/stations\/create"[^>]*>\s*Add Station\s*<svg/')
            ->and($caret)->toContain('href="#"')
            ->and($arrow)->toContain('<svg')->not->toBe($caret);
    });

    it('lets the footer slot replace the call to action', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::descriptor-card title="T" cta-label="Ignored">
                <x-slot:footer><button type="button">Invite Members</button></x-slot:footer>
            </x-strux::descriptor-card>
        BLADE);

        expect($html)->toContain('<button type="button">Invite Members</button>')->not->toContain('Ignored');
    });

    it('goes horizontal when the media slot is filled, with a muted panel by default', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::descriptor-card title="T">
                <x-slot:media><img src="/preview.svg" alt=""></x-slot:media>
            </x-strux::descriptor-card>
        BLADE);

        expect($html)
            ->toContain('@container')
            ->toContain('@lg:flex-row')
            ->toMatch('/<div class="overflow-hidden rounded-lg @lg:w-2\/5 @lg:shrink-0 bg-muted">\s*<img src="\/preview.svg" alt="">/');
    });

    it('keeps a media slot fill and its other attributes', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::descriptor-card title="T">
                <x-slot:media class="bg-primary/10" data-test="media"><img src="/p.svg" alt=""></x-slot:media>
            </x-strux::descriptor-card>
        BLADE);

        expect($html)->toContain('bg-primary/10')->toContain('data-test="media"')->not->toContain('bg-muted');
    });

    it('leaves the media out of the vertical and centered layouts', function (string $layout) {
        $html = $this->render(<<<'BLADE'
            <x-strux::descriptor-card title="T" :layout="$layout">
                <x-slot:media><img src="/p.svg" alt=""></x-slot:media>
            </x-strux::descriptor-card>
        BLADE, ['layout' => $layout]);

        expect($html)->not->toContain('/p.svg')->not->toContain('@container');
    })->with(['vertical', 'centered']);

    it('centres the centered layout', function () {
        expect($this->render('<x-strux::descriptor-card layout="centered" title="Invite Your Team" />'))
            ->toMatch('/data-slot="card-content"\s+class="[^"]*py-5 text-center/')
            ->toContain('items-center');
    });

    it('renders the icon prop in a decorative tile, and the icon slot in its place', function () {
        $prop = $this->render('<x-strux::descriptor-card title="T" icon="phosphor-plugs-connected" />');
        $slot = $this->render('<x-strux::descriptor-card title="T" icon="phosphor-house"><x-slot:icon><span class="custom-visual">AC</span></x-slot:icon></x-strux::descriptor-card>');

        expect($prop)->toMatch('/<span class="flex size-10[^"]*" aria-hidden="true">\s*<svg/')
            ->and($slot)->toContain('<span class="custom-visual">AC</span>')->not->toContain('size-10');
    });

    it('layers the decoration under the content', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::descriptor-card title="T">
                <x-slot:decoration><div class="absolute top-5">Ornament</div></x-slot:decoration>
            </x-strux::descriptor-card>
        BLADE);

        expect($html)
            ->toMatch('/data-slot="card"[^>]*class="[^"]*\brelative overflow-hidden\b/')
            ->toMatch('/data-slot="card-content"\s+class="[^"]*relative z-10/')
            ->toMatch('/<\/div>\s*<div class="absolute top-5">Ornament<\/div>\s*<\/div>\s*$/');
    });

    it('adds a dismiss button that hides the card with CSP-safe Alpine', function () {
        $html = $this->render('<x-strux::descriptor-card title="T" dismissible />');

        expect($html)
            ->toContain('x-data="{ open: true }"')
            ->toContain('x-show="open"')
            ->toMatch('/<button[^>]*aria-label="Dismiss"[^>]*x-on:click="open = false"/s');

        preg_match_all('/\s(x-[\w:.-]+|@[\w.-]+)="([^"]*)"/', $html, $m, PREG_SET_ORDER);
        foreach ($m as [, , $expression]) {
            expect($expression)->not->toContain('=>')->not->toContain('`')->not->toContain('...');
        }
    });

    it('passes extra attributes to the card', function () {
        expect($this->render('<x-strux::descriptor-card title="T" class="h-full" data-test="intro" />'))
            ->toMatch('/data-slot="card"[^>]*class="[^"]*h-full/')
            ->toContain('data-test="intro"');
    });

    it('requires a title', function () {
        expect(fn () => $this->render('<x-strux::descriptor-card />'))->toThrow(Exception::class, 'Undefined variable $title');
    });
});

describe('descriptor-card.group', function () {
    it('stacks one column by default', function () {
        expect($this->render('<x-strux::descriptor-card.group><p>a</p></x-strux::descriptor-card.group>'))
            ->toContain('class="grid grid-cols-1 gap-4"')
            ->toContain('<p>a</p>');
    });

    it('lays out two or three columns', function () {
        expect($this->render('<x-strux::descriptor-card.group :columns="2" />'))->toContain('sm:grid-cols-2')->not->toContain('lg:grid-cols-3')
            ->and($this->render('<x-strux::descriptor-card.group :columns="3" />'))->toContain('sm:grid-cols-2')->toContain('lg:grid-cols-3')
            ->and($this->render('<x-strux::descriptor-card.group columns="3" />'))->toContain('lg:grid-cols-3');
    });

    it('narrows to a centred column', function () {
        expect($this->render('<x-strux::descriptor-card.group narrow />'))->toContain('mx-auto w-full max-w-3xl')
            ->and($this->render('<x-strux::descriptor-card.group />'))->not->toContain('max-w-3xl');
    });
});

it('renders the docblock examples', function (string $file) {
    expect($this->render(descriptorCardExamples($file)))->not->toBeEmpty();
})->with(['index.blade.php', 'group.blade.php']);
