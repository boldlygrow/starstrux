<?php

/*
 * <x-strux::talent-card> and its parts: a small card with a cover, an avatar row, the name, details and tags (with a
 * hover disclosure for the overflow), and an actions row. Structure, ARIA and the hooks the scripts use.
 */

// The examples in a docblock's Examples section, with their // notes dropped. Examples are separated by blank lines;
// a blank line inside an example (its tags still open) doesn't end it.
$examples = function (string $view): array {
    $source = (string) file_get_contents(__DIR__ . '/../../resources/views/components/' . $view . '.blade.php');
    preg_match('/\{\{--(.*?)--\}\}/s', $source, $doc);
    $section = preg_split('/^\s*Examples?\s*$/m', $doc[1] ?? '', 2)[1] ?? '';
    $open = function (string $html): int {
        preg_match_all('~<(/?)([a-zA-Z][\w:.-]*)((?:[^>"\']|"[^"]*"|\'[^\']*\')*)>~', $html, $tags, PREG_SET_ORDER);
        $depth = 0;
        foreach ($tags as [, $closing, $name, $rest]) {
            if (! str_ends_with(trim($rest), '/') && ! in_array(strtolower($name), ['img', 'br', 'hr', 'input', 'meta', 'link'], true)) {
                $depth += $closing === '/' ? -1 : 1;
            }
        }

        return $depth;
    };
    $cases = [];
    $example = '';
    foreach (preg_split('/\n\s*\n/', $section) as $chunk) {
        $example = trim($example . "\n" . preg_replace('~^\s*//.*$~m', '', $chunk));
        if ($example !== '' && $open($example) === 0) {
            $cases[$view . ' #' . (count($cases) + 1)] = [$example];
            $example = '';
        }
    }
    if ($example !== '') {
        $cases[$view . ' #' . (count($cases) + 1)] = [$example];
    }

    return $cases;
};


describe('talent-card', function () {
    it('is a small card holding its parts, with the caller\'s attributes', function () {
        $html = $this->render('<x-strux::talent-card id="priya" wire:key="p-1" class="h-full"><p id="part">Part</p></x-strux::talent-card>');

        expect($html)->toMatch('/^<div\s+data-slot="card"\s+data-size="sm"[^>]*class="[^"]*\bh-full\b[^"]*" id="priya" wire:key="p-1"\s*>\s*<p id="part">Part<\/p>/');
    });
});

describe('talent-card.cover', function () {
    it('is a decorative tinted strip, grey without a colour', function (?string $color, string $class) {
        $html = $this->render('<x-strux::talent-card.cover :color="$color" />', ['color' => $color]);

        expect($html)->toMatch('/^<div data-slot="talent-card-cover" aria-hidden="true" class="[^"]*\bh-24\b[^"]*\b' . preg_quote($class, '/') . '(?=[\s"])/');
    })->with([
        'teal' => ['teal', 'bg-teal-500/15'],
        'pink' => ['pink', 'bg-pink-500/15'],
        'yellow' => ['yellow', 'bg-yellow-500/15'],
        'none' => [null, 'bg-muted'],
        'unknown' => ['chartreuse', 'bg-muted'],
    ]);

    it('shows an image first, then the slot, then the tint', function () {
        $image = $this->render('<x-strux::talent-card.cover src="/c.jpg" alt="" color="teal"><b>Slot</b></x-strux::talent-card.cover>');
        $slot = $this->render('<x-strux::talent-card.cover color="teal"><b>Slot</b></x-strux::talent-card.cover>');

        expect($image)->toContain('<img class="size-full object-cover" src="/c.jpg" alt="" />')->not->toContain('Slot')->not->toContain('bg-teal')
            ->and($slot)->toContain('<b>Slot</b>')->not->toContain('bg-teal')->not->toContain('aria-hidden')
            ->and($this->render('<x-strux::talent-card.cover src="/c.jpg" alt="Server room" />'))->toContain('alt="Server room"');
    });
});

describe('talent-card.avatar', function () {
    it('shows a photo with its alt text over the cover\'s edge', function () {
        $html = $this->render('<x-strux::talent-card.avatar src="/p.jpg" alt="Priya Raman" />');

        expect($html)->toMatch('/^<div data-slot="talent-card-avatar" class="[^"]*(?<=[\s"])-mt-10\.5\b/')
            ->toMatch('/<img class="[^"]*\bsize-15\.5\b[^"]*" src="\/p.jpg" alt="Priya Raman"/')
            ->not->toContain('role="img"');
    });

    it('makes initials one image named by alt, and leaves them as text without one', function () {
        expect($this->render('<x-strux::talent-card.avatar initials="MO" alt="Marcus Okafor" />'))
            ->toMatch('/<span\s+role="img" aria-label="Marcus Okafor"\s+class=/')
            ->toMatch('/>\s*MO\s*</')
            ->and($this->render('<x-strux::talent-card.avatar initials="MO" />'))
            ->not->toContain('role="img"')->not->toContain('aria-label')->toMatch('/>\s*MO\s*</');
    });

    it('tints the initials with the colour, grey without one', function () {
        expect($this->render('<x-strux::talent-card.avatar initials="MO" color="indigo" />'))->toContain('bg-indigo-500/15 text-indigo-800')
            ->and($this->render('<x-strux::talent-card.avatar initials="MO" />'))->toContain('bg-muted text-default');
    });

    it('shows the plan badge as a primary badge, and the actions at the end', function () {
        $html = $this->render('<x-strux::talent-card.avatar initials="MO" badge="Lead"><x-slot:actions><button id="fav">Fav</button></x-slot:actions></x-strux::talent-card.avatar>');

        expect($html)->toMatch('/<span\s+class="[^"]*\bbg-primary-100\b[^"]*"\s*>\s*<span>Lead<\/span>/')
            ->toMatch('/<div class="ms-auto [^"]*"><button id="fav">Fav<\/button><\/div>/')
            ->and($this->render('<x-strux::talent-card.avatar initials="MO" />'))->not->toContain('ms-auto')->not->toContain('bg-primary-100');
    });
});

describe('talent-card.action', function () {
    it('is a small icon-only button named by its label, with the label as a tooltip', function () {
        $html = $this->render('<x-strux::talent-card.action icon="phosphor-star" label="Add to Favorites" wire:click="favorite" />');

        expect($html)->toMatch('/<button\s+type="button"\s+class="btn btn-secondary-outline btn-sm btn-icon-only" aria-label="Add to Favorites" wire:click="favorite"/')
            ->toMatch('/role="tooltip"[^>]*>\s*Add to Favorites\s*</');
    });

    it('drops the tooltip for a dropdown trigger, keeping the name and the caller\'s classes', function () {
        $html = $this->render('<x-strux::talent-card.action icon="phosphor-dots-three-vertical" label="More Actions" :tooltip="false" class="ms-1" data-dropdown-trigger aria-haspopup="menu" aria-expanded="false" />');

        expect($html)->not->toContain('role="tooltip"')
            ->toMatch('/<button[^>]*class="[^"]*\bms-1\b[^"]*" aria-label="More Actions" data-dropdown-trigger="data-dropdown-trigger" aria-haspopup="menu" aria-expanded="false"/');
    });

    it('lets the caller\'s aria-label win, and renders a link with as="a"', function () {
        expect($this->render('<x-strux::talent-card.action icon="phosphor-star" label="Favorite" aria-label="Add Priya to Favorites" />'))
            ->toContain('aria-label="Add Priya to Favorites"')->not->toContain('aria-label="Favorite"')
            ->and($this->render('<x-strux::talent-card.action icon="phosphor-envelope" label="Email Priya" as="a" href="mailto:priya@example.com" />'))
            ->toMatch('/<a\s+href="mailto:priya@example.com"[^>]*aria-label="Email Priya"/');
    });
});

describe('talent-card.body, details and detail', function () {
    it('titles the body with the name as a card title, h2 by default', function () {
        $html = $this->render('<x-strux::talent-card.body name="Priya Raman"><p id="rest">Rest</p></x-strux::talent-card.body>');

        expect($html)->toMatch('/^<div\s+data-slot="card-content"\s+class="[^"]*\bgrow\b[^"]*"\s*>\s*<h2 data-slot="card-title"\s*>\s*Priya Raman\s*<\/h2>\s*<p id="rest">/');
    });

    it('takes h3 or h4 for the name, falls back to h2, and leaves it out without a name', function () {
        expect($this->render('<x-strux::talent-card.body name="P" as="h3" />'))->toContain('<h3 data-slot="card-title"')
            ->and($this->render('<x-strux::talent-card.body name="P" as="h4" />'))->toContain('<h4 data-slot="card-title"')
            ->and($this->render('<x-strux::talent-card.body name="P" as="div" />'))->toContain('<h2 data-slot="card-title"')
            ->and($this->render('<x-strux::talent-card.body>X</x-strux::talent-card.body>'))->not->toContain('card-title');
    });

    it('lists details as term and value pairs, with the caller\'s attributes on the value', function () {
        $html = $this->render('<x-strux::talent-card.details><x-strux::talent-card.detail label="Role" value="SRE" class="font-mono" /><x-strux::talent-card.detail label="Email"><a href="mailto:p@example.com">p@example.com</a></x-strux::talent-card.detail></x-strux::talent-card.details>');

        expect($html)->toMatch('/^<dl class="grid [^"]*">\s*<dt class="[^"]*\btext-subtle\b[^"]*">Role<\/dt>\s*<dd class="[^"]*\bfont-mono">\s*SRE\s*<\/dd>/')
            ->toMatch('/<dt[^>]*>Email<\/dt>\s*<dd[^>]*>\s*<a href="mailto:p@example.com">p@example.com<\/a>\s*<\/dd>\s*<\/dl>/');
    });
});

describe('talent-card.tags and tag', function () {
    it('shows every tag as a chip when there\'s no limit', function () {
        $html = $this->render('<x-strux::talent-card.tags :tags="[\'Kubernetes\', \'Go\']" />');

        expect(substr_count($html, 'h-7 items-center'))->toBe(2)
            ->and($html)->toMatch('/>\s*Kubernetes\s*<\/span>/')->not->toContain('struxDropdown');
    });

    it('puts the tags past the limit behind a +N button that opens a hover disclosure', function () {
        $html = $this->render('<x-strux::talent-card.tags id="skills" :tags="[\'A\', \'B\', \'C\', \'D\']" :limit="2" />');

        preg_match('/<button[^>]*>/s', $html, $button);
        expect($html)->toMatch('/<div x-data="struxDropdown" data-dropdown data-disclosure data-hover /')
            ->and($button[0])->toContain('type="button"')->toContain('id="skills"')->toContain('aria-expanded="false"')
            ->toContain('aria-controls="skills-more"')->toContain('data-dropdown-trigger')->not->toContain('aria-haspopup')
            ->toContain('focus-visible:outline-2')->not->toContain('aria-label')
            ->and($html)->toMatch('/>\s*\+2<span class="sr-only"> more tags<\/span>\s*<\/button>/')
            ->toMatch('/<div\s+id="skills-more"\s+data-dropdown-menu\s+data-state="closed"\s+popover="manual"\s+role="group"\s+aria-labelledby="skills"/')
            ->and(preg_replace('/\s+/', '', explode('data-dropdown-menu', $html)[1]))->toContain('>C</span>')->toContain('>D</span>')
            ->and(preg_replace('/\s+/', '', explode('struxDropdown', $html)[0]))->toContain('>A</span>')->toContain('>B</span>')->not->toContain('>C</span>');
    });

    it('needs no button when the tags fit the limit, and derives a stable id when it does', function () {
        $blade = '<x-strux::talent-card.tags :tags="[\'A\', \'B\']" :limit="1" />';
        preg_match('/<button[^>]*id="(talent-tags-[0-9a-f]+)"/', $this->render($blade), $id);

        expect($this->render('<x-strux::talent-card.tags :tags="[\'A\', \'B\']" :limit="2" />'))->not->toContain('<button')
            ->and($id)->not->toBeEmpty()
            ->and($this->render($blade))->toContain('id="' . $id[1] . '"');
    });

    it('renders the slot when no tags are given', function () {
        expect($this->render('<x-strux::talent-card.tags class="mt-1"><x-strux::talent-card.tag class="text-accent">On Call</x-strux::talent-card.tag></x-strux::talent-card.tags>'))
            ->toMatch('/^<div class="flex [^"]*\bmt-1">\s*<span class="[^"]*\brounded-md\b[^"]*\btext-accent">\s*On Call\s*<\/span>/');
    });
});

describe('talent-card.footer', function () {
    it('is a card footer under a hairline, sharing its width between its children', function () {
        expect($this->render('<x-strux::talent-card.footer><a href="/p" id="cta">View Profile</a></x-strux::talent-card.footer>'))
            ->toMatch('/^<div\s+data-slot="card-footer"\s+data-button-size="auto"\s+class="[^"]*\bborder-t\b[^"]*\[&amp;&gt;\*\]:flex-1"\s*>\s*<a href="\/p" id="cta">/');
    });
});

describe('talent-card docblock examples', function () use ($examples) {
    it('renders', function (string $blade) {
        $html = $this->render($blade);

        expect(trim($html))->not->toBe('')->and($html)->not->toContain('<x-strux::');
    })->with(array_merge(...array_map($examples, [
        'talent-card/index', 'talent-card/cover', 'talent-card/avatar', 'talent-card/action', 'talent-card/body',
        'talent-card/details', 'talent-card/detail', 'talent-card/tags', 'talent-card/tag', 'talent-card/footer',
    ])));
});
