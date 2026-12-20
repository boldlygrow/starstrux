<?php

use BoldlyGrow\Starstrux\View\Support\ActiveLabel;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;

/*
 * <x-strux::subnav>: the bar of section links, its folding list and toggle (Preline collapse), and its dropdown
 * sections (the struxDropdown menu button). Structure, ARIA and the hooks the scripts use.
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


// Makes the current request match a named route, for activeRoute
$onRoute = function (string $name, string $uri): void {
    $request = Request::create('http://localhost/' . $uri);
    $route = (new Route('GET', $uri, fn () => ''))->name($name);
    $route->bind($request);
    $request->setRouteResolver(fn () => $route);
    app()->instance('request', $request);
};

describe('subnav', function () {
    it('is a nav labelled Secondary whose links fold into a struxDisclosure region with the given id', function () {
        $html = $this->render('<x-strux::subnav id="ws-subnav"><a href="/t" id="link">Tenants</a></x-strux::subnav>');

        expect($html)->toMatch('/^<nav\s+aria-label="Secondary"\s+x-data="struxDisclosure"\s+data-region="ws-subnav"\s+x-on:strux-disclosure\.window="disclosureSync"\s+class="[^"]*\bborder-b\b[^"]*"\s*>/')
            ->toMatch('/<div id="ws-subnav" class="hidden [^"]*\blg:block\b[^"]*" x-bind:class="disclosureRegionClass">.*<a href="\/t" id="link">/s')
            ->toContain("window.Alpine.data('struxDisclosure'")
            ->not->toContain('hs-collapse');
    });

    it('scrolls the folded list past three quarters of the window, and lays it out in a row from lg', function () {
        expect($this->render('<x-strux::subnav id="s">X</x-strux::subnav>'))
            ->toMatch('/class="[^"]*\bmax-h-\[75vh\][^"]*\boverflow-y-auto\b[^"]*\blg:flex-row\b/');
    });

    it('takes a label, a max width and the caller\'s classes', function () {
        $html = $this->render('<x-strux::subnav id="s" label="Workspace" max-width="max-w-none" class="sticky top-0">X</x-strux::subnav>');

        expect($html)->toMatch('/<nav\s+aria-label="Workspace"[^>]*class="[^"]*\bsticky top-0"\s*>/')
            ->toMatch('/<div class="max-w-none mx-auto /')
            ->and($this->render('<x-strux::subnav id="s">X</x-strux::subnav>'))->toContain('<div class="max-w-340 mx-auto ');
    });

    it('falls back to the subnav id, the same on every render', function () {
        expect($this->render('<x-strux::subnav>X</x-strux::subnav>'))->toMatch('/data-region="subnav"/')->toContain('<div id="subnav" class="hidden ');
    });

    it('shows the actions at the end of the row from lg up, and renders nothing for them when empty', function () {
        expect($this->render('<x-strux::subnav id="s">X<x-slot:actions><button id="switch">Station</button></x-slot:actions></x-strux::subnav>'))
            ->toMatch('/<div class="hidden [^"]*\blg:flex\b[^"]*"><button id="switch">Station<\/button><\/div>/')
            ->and($this->render('<x-strux::subnav id="s">X</x-strux::subnav>'))->not->toContain('lg:flex"');
    });
});

describe('subnav.item', function () use ($onRoute) {
    it('is a link with its text, and no current marker by default', function () {
        $html = $this->render('<x-strux::subnav.item href="/plans">Plans</x-strux::subnav.item>');

        expect($html)->toMatch('/^<a\s+href="\/plans"\s+class="[^"]*\bfocus-visible:outline-2\b[^"]*\bfocus-visible:outline-control\b/')
            ->toMatch('/<span[^>]*>Plans<\/span>/')
            ->not->toContain('aria-current')
            ->not->toContain('outline-hidden')
            ->not->toContain('bg-primary/10');
    });

    it('marks the current page with aria-current and the accent tint, from `active` or a route', function () use ($onRoute) {
        expect($this->render('<x-strux::subnav.item href="/t" active>Tenants</x-strux::subnav.item>'))
            ->toMatch('/<a\s+href="\/t"\s+aria-current="page"\s+class="[^"]*\bbg-primary\/10\b/');

        $onRoute('tenants.show', 'tenants/acme');
        expect($this->render('<x-strux::subnav.item href="/t" active-route="tenants.*">Tenants</x-strux::subnav.item>'))->toContain('aria-current="page"')
            ->and($this->render('<x-strux::subnav.item href="/p" active-route="plans.*">Plans</x-strux::subnav.item>'))->not->toContain('aria-current');
    });

    it('shows its icon in the folded list only, hidden from assistive tech', function () {
        expect($this->render('<x-strux::subnav.item href="/t" icon="phosphor-buildings">Tenants</x-strux::subnav.item>'))
            ->toMatch('/<svg(?=[^>]*aria-hidden="true")[^>]*class="[^"]*\blg:hidden\b/')
            ->and($this->render('<x-strux::subnav.item href="/t">Tenants</x-strux::subnav.item>'))->not->toContain('<svg');
    });

    it('renders a brand badge by default, in any badge color', function () {
        expect($this->render('<x-strux::subnav.item href="/p" badge="New">Plans</x-strux::subnav.item>'))
            ->toMatch('/<span\s+class="[^"]*\bbg-brand\/10\b[^"]*"\s*>\s*<span>New<\/span>/')
            ->and($this->render('<x-strux::subnav.item href="/p" badge="2" badge-color="green">Plans</x-strux::subnav.item>'))
            ->toContain('bg-green-100')->not->toContain('bg-brand/10');
    });

    it('passes other attributes to the link', function () {
        expect($this->render('<x-strux::subnav.item href="/p" wire:navigate data-section="plans">Plans</x-strux::subnav.item>'))
            ->toMatch('/<a[^>]*wire:navigate[^>]*data-section="plans"/');
    });
});

describe('subnav.dropdown', function () {
    it('is a menu button that floats and opens on hover from lg, and folds inline below it', function () {
        $html = $this->render('<x-strux::subnav.dropdown label="Releases" id="rel"><x-strux::dropdown.item href="/r">All Releases</x-strux::dropdown.item></x-strux::subnav.dropdown>');

        expect($html)->toMatch('/^<div x-data="struxDropdown" data-dropdown data-hover data-state="closed" data-placement="bottom-start"/')
            ->toMatch('/<div\s+id="rel-menu"\s+data-dropdown-menu\s+data-state="closed"\s+popover="manual"/')
            // inline below lg: static, and shown while open
            ->toMatch('/id="rel-menu"[^>]*class="[^"]*\bmax-lg:static\b[^"]*\bmax-lg:data-\[state=open\]:block\b/s')
            ->toContain('window.Alpine.data(\'struxDropdown\'');
    });

    it('has a native button trigger named by its visible text, and a menu labelled by it', function () {
        $html = $this->render('<x-strux::subnav.dropdown label="Releases" badge="2" id="rel"><x-strux::dropdown.item href="/r">All Releases</x-strux::dropdown.item></x-strux::subnav.dropdown>');

        preg_match('/<button[^>]*>/', $html, $button);
        expect($button[0])->toContain('type="button"')->toContain('id="rel"')->toContain('aria-haspopup="menu"')
            ->toContain('aria-expanded="false"')->toContain('aria-controls="rel-menu"')->toContain('data-dropdown-trigger')
            // WCAG 2.5.3: no aria-label to drift from the text on screen
            ->not->toContain('aria-label')
            ->and($html)->toMatch('/<span class="[^"]*">Releases<\/span>\s*<span[^>]*>\s*<span>2<\/span>/')
            ->toMatch('/<div\s+id="rel-menu"[^>]*role="menu"\s+aria-orientation="vertical"\s+aria-labelledby="rel"/s')
            ->toMatch('/role="menuitem"[^>]*href="\/r"/');
    });

    it('marks the trigger when a row inside is current, and leaves the next dropdown alone', function () {
        $html = $this->render('<x-strux::subnav.dropdown label="Billing" id="a"><x-strux::dropdown.item href="/i" active aria-current="page">Invoices</x-strux::dropdown.item></x-strux::subnav.dropdown><x-strux::subnav.dropdown label="Releases" id="b"><x-strux::dropdown.item href="/r">All</x-strux::dropdown.item></x-strux::subnav.dropdown>');

        preg_match_all('/<button[^>]*class="([^"]*)"/', $html, $classes);
        expect($classes[1][0])->toContain('bg-primary/10')
            ->and($classes[1][1])->not->toContain('bg-primary/10')
            ->and(ActiveLabel::pull())->toBeNull();
    });

    it('marks the trigger from `active`', function () {
        expect($this->render('<x-strux::subnav.dropdown label="Billing" id="a" active>X</x-strux::subnav.dropdown>'))
            ->toMatch('/<button[^>]*class="[^"]*\bbg-primary\/10\b/');
    });

    it('shows a leading icon in the folded list only, a caret, and an id from its label', function () {
        $html = $this->render('<x-strux::subnav.dropdown label="Releases" icon="phosphor-package">X</x-strux::subnav.dropdown>');

        expect($html)->toMatch('/<button[^>]*id="subnav-dd-releases"/')
            ->toContain('aria-labelledby="subnav-dd-releases"')
            ->and(substr_count($html, '<svg'))->toBe(2)
            ->and($html)->toMatch('/<svg(?=[^>]*aria-hidden="true")[^>]*class="[^"]*\blg:hidden\b/')
            ->toMatch('/<svg(?=[^>]*aria-hidden="true")[^>]*class="[^"]*\bgroup-aria-expanded\/dropdown-trigger:rotate-180\b/');
    });

    it('merges the caller\'s attributes onto the wrapper', function () {
        expect($this->render('<x-strux::subnav.dropdown label="R" id="r" class="order-2" data-section="r">X</x-strux::subnav.dropdown>'))
            ->toMatch('/^<div x-data="struxDropdown"[^>]*class="[^"]*\border-2" data-section="r">/');
    });
});

describe('subnav.toggle', function () {
    it('is a remote struxDisclosure toggle for the subnav it names, labelled for assistive tech', function () {
        $html = $this->render('<x-strux::subnav.toggle for="ws-subnav" />');

        preg_match('/<button[^>]*>/', $html, $button);
        expect($button[0])->toContain('type="button"')->toContain('id="ws-subnav-toggle"')
            ->toContain('data-remote')->toContain('x-on:click="disclosureToggle"')->toContain('x-bind:aria-expanded="disclosureAriaExpanded"')
            ->toContain('aria-controls="ws-subnav"')
            ->toContain('aria-expanded="false"')->toContain('aria-label="Toggle navigation"')
            ->and($html)->toContain('<svg');
    });

    it('is an icon-only button, hidden from lg up', function () {
        expect($this->render('<x-strux::subnav.toggle for="s" />'))
            ->toMatch('/^<span class="contents lg:hidden" x-data="struxDisclosure">\s*<button[^>]*class="btn btn-secondary-outline btn-icon-only\b/');
    });

    it('takes an icon, a label and the caller\'s attributes', function () {
        $path = fn (string $svg): string => preg_match('/<path d="([^"]+)"/', $svg, $m) ? $m[1] : '';
        $html = $this->render('<x-strux::subnav.toggle for="s" icon="phosphor-list" label="Show Workspace Sections" class="ms-2" wire:key="t" />');

        expect($html)->toContain('aria-label="Show Workspace Sections"')
            ->toMatch('/<button[^>]*class="[^"]*\bms-2\b[^"]*"[^>]*wire:key="t"/')
            ->toContain($path($this->render('<x-icon name="phosphor-list" />')))
            ->and($this->render('<x-strux::subnav.toggle for="s" />'))->toContain($path($this->render('<x-icon name="phosphor-dots-three-vertical" />')));
    });
});

describe('subnav docblock examples', function () use ($examples) {
    it('renders', function (string $blade) {
        $html = $this->render($blade);

        expect(trim($html))->not->toBe('')->and($html)->not->toContain('<x-strux::');
    })->with(array_merge(...array_map($examples, ['subnav/index', 'subnav/item', 'subnav/dropdown', 'subnav/toggle'])));
});
