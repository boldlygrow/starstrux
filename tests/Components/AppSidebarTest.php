<?php

use Illuminate\Http\Request;
use Illuminate\Routing\Route;

/*
 * <x-strux::app-sidebar> and its parts: the rail and panel the app layout places, and the rows inside them. Structure
 * and attributes, not class strings, except the column sizes the shell depends on.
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

describe('app-sidebar.rail', function () {
    it('is a 64px column labelled Primary, with its destinations in a nav labelled Sections', function () {
        $html = $this->render('<x-strux::app-sidebar.rail><x-strux::app-sidebar.rail-item href="/tenants" icon="phosphor-buildings" label="Tenants" /></x-strux::app-sidebar.rail>');

        expect($html)->toMatch('/<aside aria-label="Primary" class="flex w-16 shrink-0 flex-col border-e border-base">/')
            ->toMatch('/<nav aria-label="Sections"[^>]*>.*href="\/tenants".*<\/nav>/s');
    });

    it('takes its own names, and merges the caller\'s classes', function () {
        $html = $this->render('<x-strux::app-sidebar.rail label="Main" aria-label="Areas" class="bg-base" />');

        expect($html)->toMatch('/<aside aria-label="Main" class="flex w-16 shrink-0 flex-col border-e border-base bg-base">/')
            ->toContain('<nav aria-label="Areas"');
    });

    it('puts the header above the destinations and the footer below them', function () {
        $html = $this->render('<x-strux::app-sidebar.rail><x-slot:header><a href="/" id="home">Home</a></x-slot:header><a href="/t" id="dest">T</a><x-slot:footer><a href="/help" id="help">Help</a></x-slot:footer></x-strux::app-sidebar.rail>');

        expect($html)->toMatch('/<div data-rail-header class="[^"]*\bh-15\b[^"]*"><a href="\/" id="home">.*<nav[^>]*>\s*<a href="\/t" id="dest">.*<\/nav>\s*<div class="[^"]*">\s*<a href="\/help" id="help">/s');
    });

    it('lets the destinations scroll on their own in a short window', function () {
        expect($this->render('<x-strux::app-sidebar.rail />'))->toMatch('/<nav[^>]*class="[^"]*\bmin-h-0\b[^"]*\bflex-1\b[^"]*\boverflow-y-auto\b/');
    });

    it('renders no header or footer row without the slots', function () {
        $html = $this->render('<x-strux::app-sidebar.rail />');

        expect($html)->not->toContain('data-rail-header')
            ->toMatch('/<\/nav>\s*<\/aside>/');
    });
});

describe('app-sidebar.rail-item', function () use ($onRoute) {
    it('is a link named by its label, with the label as a right-hand tooltip', function () {
        $html = $this->render('<x-strux::app-sidebar.rail-item href="/tenants" icon="phosphor-buildings" label="Tenants" />');

        expect($html)->toMatch('/<a[^>]*href="\/tenants"[^>]*aria-label="Tenants"/')
            ->toContain('data-placement="right"')
            ->toMatch('/role="tooltip"[^>]*>\s*Tenants\s*</')
            // named by its label, so the tooltip with the same words doesn't describe it a second time
            ->not->toContain('aria-describedby')
            ->not->toContain('aria-current');
    });

    it('marks the current section from `active` or a matching route', function () use ($onRoute) {
        expect($this->render('<x-strux::app-sidebar.rail-item href="/tenants" icon="phosphor-buildings" label="Tenants" active />'))
            ->toContain('aria-current="page"');

        $onRoute('tenants.show', 'tenants/acme');
        expect($this->render('<x-strux::app-sidebar.rail-item href="/tenants" icon="phosphor-buildings" label="Tenants" active-route="tenants.*" />'))
            ->toContain('aria-current="page"')
            ->and($this->render('<x-strux::app-sidebar.rail-item href="/plans" icon="phosphor-tag" label="Plans" active-route="plans.*" />'))
            ->not->toContain('aria-current');
    });

    it('uses the tooltip in place of the label when one is given', function () {
        $html = $this->render('<x-strux::app-sidebar.rail-item href="#" icon="phosphor-chart-line" label="Usage" tooltip="Usage reports arrive in release 4.3" disabled />');

        expect($html)->toContain('aria-label="Usage reports arrive in release 4.3"')
            ->toMatch('/role="tooltip"[^>]*>\s*Usage reports arrive in release 4.3\s*</')
            ->toMatch('/<a[^>]*\bdisabled\b/');
    });

    it('renders a submit button for a form, and opens an external link in a new tab', function () {
        expect($this->render('<x-strux::app-sidebar.rail-item as="button" type="submit" icon="phosphor-sun" label="Switch to Light Mode" />'))
            ->toMatch('/<button[^>]*type="submit"[^>]*aria-label="Switch to Light Mode"/')
            ->and($this->render('<x-strux::app-sidebar.rail-item href="https://docs.example.com" icon="phosphor-book-open-text" label="Docs" external />'))
            ->toContain('target="_blank" rel="noopener noreferrer"');
    });

    it('passes other attributes to the link, and keeps iconClass off it', function () {
        $html = $this->render('<x-strux::app-sidebar.rail-item href="/t" icon="phosphor-buildings" label="Tenants" icon-class="size-6" wire:navigate data-test="rail" />');

        expect($html)->toMatch('/<a[^>]*wire:navigate[^>]*data-test="rail"/')->not->toContain('icon-class')->not->toContain('size-6');
    });
});

describe('app-sidebar.panel', function () {
    it('is a 260px scrolling column labelled Secondary, holding a full-height stack', function () {
        $html = $this->render('<x-strux::app-sidebar.panel><p id="inside">Nav</p></x-strux::app-sidebar.panel>');

        expect($html)->toMatch('/<aside aria-label="Secondary" class="w-65 shrink-0 overflow-y-auto border-e border-base">\s*<div class="flex min-h-full flex-col"><p id="inside">Nav<\/p><\/div>/');
    });

    it('takes a name, a width and the caller\'s classes', function () {
        expect($this->render('<x-strux::app-sidebar.panel aria-label="Tenants" width="w-72" class="bg-base" />'))
            ->toContain('<aside aria-label="Tenants" class="w-72 shrink-0 overflow-y-auto border-e border-base bg-base">');
    });
});

describe('app-sidebar', function () {
    it('puts the rail before a panel named Sidebar, both in one row', function () {
        $html = $this->render('<x-strux::app-sidebar><x-slot:rail><aside id="the-rail"></aside></x-slot:rail><p id="nav">Nav</p></x-strux::app-sidebar>');

        expect($html)->toMatch('/^<div\s+class="flex h-full shrink-0">\s*<aside id="the-rail"><\/aside>\s*<aside aria-label="Sidebar" class="w-65 [^"]*">\s*<div[^>]*><p id="nav">Nav<\/p>/');
    });

    it('takes an id, a panel name and width, and ignores dismissible', function () {
        $html = $this->render('<x-strux::app-sidebar id="shell-nav" aria-label="Workspace" width="w-72" dismissible>X</x-strux::app-sidebar>');

        expect($html)->toMatch('/<div\s+id="shell-nav"\s+class="flex h-full shrink-0">/')
            ->toContain('<aside aria-label="Workspace" class="w-72 ')
            ->not->toContain('dismissible');
    });

    it('renders only the panel without a rail', function () {
        expect(substr_count($this->render('<x-strux::app-sidebar>X</x-strux::app-sidebar>'), '<aside'))->toBe(1);
    });
});

describe('app-sidebar.header, nav and footer', function () {
    it('gives the header a 60px row with a hairline under it', function () {
        expect($this->render('<x-strux::app-sidebar.header class="gap-4"><span id="h">Help</span></x-strux::app-sidebar.header>'))
            ->toMatch('/<div data-slot="sidebar-header" class="[^"]*\bh-15\b[^"]*\bborder-b\b[^"]*\bborder-base\b[^"]*\bgap-4">\s*<span id="h">Help<\/span>/');
    });

    it('labels the nav, and lets its collapsible groups open on their own', function () {
        $html = $this->render('<x-strux::app-sidebar.nav />');

        expect($html)->toMatch('/<nav aria-label="Sidebar navigation" class="space-y-1 p-3">/')
            ->not->toContain('hs-accordion')
            ->and($this->render('<x-strux::app-sidebar.nav aria-label="Tenants" />'))->toContain('<nav aria-label="Tenants"');
    });

    it('pins the footer to the bottom with a hairline above it, unless divider is off', function () {
        expect($this->render('<x-strux::app-sidebar.footer>Org</x-strux::app-sidebar.footer>'))
            ->toMatch('/<div class="[^"]*\bmt-auto\b[^"]*\bborder-t\b[^"]*">\s*Org/')
            ->and($this->render('<x-strux::app-sidebar.footer :divider="false">Org</x-strux::app-sidebar.footer>'))
            ->toContain('mt-auto')->not->toContain('border-t');
    });
});

describe('app-sidebar.group and item', function () use ($onRoute) {
    it('labels a group with an eyebrow and lists its rows', function () {
        $html = $this->render('<x-strux::app-sidebar.group label="Tenants"><x-strux::app-sidebar.item href="/t">All Tenants</x-strux::app-sidebar.item></x-strux::app-sidebar.group>');

        expect($html)->toMatch('/<span class="eyebrow[^"]*">\s*Tenants\s*<\/span>\s*<ul[^>]*>\s*<li[^>]*>.*href="\/t"/s');
    });

    it('turns the label into the toggle of a collapsible group, closed when open is off', function () {
        $html = $this->render('<x-strux::app-sidebar.group label="Billing" collapsible :open="false"><x-strux::app-sidebar.item href="/b">Plans</x-strux::app-sidebar.item></x-strux::app-sidebar.group>');

        expect($html)->toContain('x-data="struxCollapsible" data-open="false"')
            ->toMatch('/<button[^>]*x-on:click="toggle"[^>]*aria-expanded="false"[^>]*aria-controls="sidebar-group-billing-content"/')
            ->toMatch('/<div id="sidebar-group-billing-content" role="region"[^>]*x-show="open"[^>]*x-cloak/')
            ->and($this->render('<x-strux::app-sidebar.group label="Billing" collapsible>X</x-strux::app-sidebar.group>'))
            ->toContain('aria-expanded="true"');
    });

    it('renders a row as a link with its icon, label and count', function () {
        $html = $this->render('<x-strux::app-sidebar.item href="/tenants/trials" icon="phosphor-hourglass" :badge="14">Trials</x-strux::app-sidebar.item>');

        expect($html)->toMatch('/<a\s+href="\/tenants\/trials"[^>]*class="sidebar-item"/')
            ->toContain('<svg')
            ->toMatch('/>Trials<\/span>/')
            ->toMatch('/<span[^>]*>\s*14\s*<\/span>/')
            ->not->toContain('aria-current');
    });

    it('marks the current page from `active` or a matching route', function () use ($onRoute) {
        expect($this->render('<x-strux::app-sidebar.item href="/t" active>All</x-strux::app-sidebar.item>'))->toContain('aria-current="page"');

        $onRoute('tenants.index', 'tenants');
        expect($this->render('<x-strux::app-sidebar.item href="/t" active-route="tenants.index">All</x-strux::app-sidebar.item>'))->toContain('aria-current="page"');
    });

    it('locks a disabled row out of the tab order, never current, still explaining itself', function () {
        $html = $this->render('<x-strux::app-sidebar.item href="/creds" icon="phosphor-key" active disabled tooltip="Connect a station first.">Credentials</x-strux::app-sidebar.item>');

        expect($html)->toContain('aria-disabled="true" tabindex="-1"')
            ->not->toContain('href="/creds"')
            ->not->toContain('aria-current')
            ->toMatch('/role="tooltip"[^>]*>\s*Connect a station first.\s*</')
            ->toContain('data-placement="right"');
    });

    it('opens an external row in a new tab, takes a tooltip placement, and keeps tile off the link', function () {
        $html = $this->render('<x-strux::app-sidebar.item href="https://docs.example.com" external tooltip="Docs" tooltip-placement="bottom" tile>API</x-strux::app-sidebar.item>');

        expect($html)->toContain('target="_blank" rel="noopener noreferrer"')
            ->toContain('data-placement="bottom"')
            ->not->toContain('tile');
    });
});

describe('app-sidebar.bar, quick-actions and search', function () {
    it('draws the 44px row under the panel header, level with the page header\'s bar', function () {
        expect($this->render('<x-strux::app-sidebar.bar><p id="inside">Row</p></x-strux::app-sidebar.bar>'))
            ->toMatch('/<div data-slot="sidebar-bar" class="flex h-11 w-full shrink-0 items-center border-b border-base px-3">\\s*<p id="inside">/');
    });

    it('puts the section\'s quick actions in a full-width secondary button\'s menu', function () {
        $html = $this->render('<x-strux::app-sidebar.quick-actions><x-strux::dropdown.item href="/w/new">New Workspace</x-strux::dropdown.item></x-strux::app-sidebar.quick-actions>');

        expect($html)->toContain('data-slot="sidebar-bar"')
            ->toMatch('/x-data="struxDropdown"[^>]*class="[^"]*\\bw-full\\b[^"]*\\[&>\\[data-dropdown-trigger\\]\\]:w-full/')
            ->toMatch('/<button\\s+id="quick-actions"\\s+type="button"\\s+data-dropdown-trigger\\s+class="[^"]*\\bbtn btn-secondary btn-sm\\b/')
            ->toMatch('/aria-label="Quick Actions"\\s*>\\s*<svg[^>]*>.*?<\\/svg>\\s*Quick Actions/s')
            ->toContain('aria-labelledby="quick-actions"')
            ->toContain('href="/w/new"');
    });

    it('takes its own label, icon and id', function () {
        $html = $this->render('<x-strux::app-sidebar.quick-actions label="Create" icon="phosphor-plus" id="create-menu"><x-strux::dropdown.item href="/x">X</x-strux::dropdown.item></x-strux::app-sidebar.quick-actions>');

        expect($html)->toContain('id="create-menu"')->toContain('aria-label="Create"')->not->toContain('Quick Actions');
    });

    it('searches the section\'s records with a GET form, the field named by its placeholder', function () {
        $html = $this->render('<x-strux::app-sidebar.search action="/workspaces" placeholder="Search Workspaces" value="nord" wire:model.live="search" />');

        expect($html)->toContain('data-slot="sidebar-bar"')
            ->toContain('<form method="GET" action="/workspaces" role="search" class="w-full">')
            ->toContain('<span class="sr-only">Search Workspaces</span>')
            ->toMatch('/<input\\s+type="search"\\s+name="search"\\s+value="nord"\\s+placeholder="Search Workspaces"\\s+class="[^"]*\\bborder-control\\b[^"]*\\bfocus:ring-control\\b[^"]*" wire:model.live="search"/');
    });
});

describe('app-sidebar.tabs', function () {
    $strip = <<<'BLADE'
        <x-strux::app-sidebar.tabs id="ws" label="Workspace Tools" default="navigate">
            <x-slot:tabs>
                <x-strux::app-sidebar.tab name="navigate" icon="phosphor-compass" label="Navigate" />
                <x-strux::app-sidebar.tab name="actions" icon="phosphor-lightning-fill" label="Actions" accent />
                <x-strux::app-sidebar.tab name="search" icon="phosphor-magnifying-glass" label="Search" />
            </x-slot:tabs>
            <x-strux::app-sidebar.tab-panel name="navigate"><x-strux::app-sidebar.nav aria-label="Pages"><x-strux::app-sidebar.item href="/overview">Overview</x-strux::app-sidebar.item></x-strux::app-sidebar.nav></x-strux::app-sidebar.tab-panel>
            <x-strux::app-sidebar.tab-panel name="actions"><x-strux::app-sidebar.nav aria-label="Actions"><x-strux::app-sidebar.item as="button" icon="phosphor-play" wire:click="provision">Provision Server</x-strux::app-sidebar.item></x-strux::app-sidebar.nav></x-strux::app-sidebar.tab-panel>
            <x-strux::app-sidebar.tab-panel name="search"><x-strux::app-sidebar.search-panel url="/search" placeholder="Search Workspaces" :icons="['phosphor-buildings']" /></x-strux::app-sidebar.tab-panel>
        </x-strux::app-sidebar.tabs>
    BLADE;

    it('draws a tablist of icon tabs, the default selected and in the tab order', function () use ($strip) {
        $html = $this->render($strip);

        expect($html)->toMatch('/x-data="struxNavTabs"\s+x-on:keydown\.window="navTabsShortcut"\s+data-nav-tabs="ws"/')
            ->toMatch('/<div role="tablist" aria-label="Workspace Tools" class="nav-tabs" x-on:keydown="navTabsMove">/')
            ->toMatch('/x-data="struxTooltip"[^>]*class="[^"]*nav-tab-cell[^"]*"/')
            ->toMatch('/<button\s+type="button"\s+role="tab"\s+id="ws-tab-navigate"\s+aria-controls="ws-panel-navigate"\s+aria-selected="true"\s+aria-label="Navigate"\s+tabindex="0"\s+data-tab="navigate"\s+x-on:click="navTabsSelect"/')
            ->toMatch('/id="ws-tab-actions"[^>]*aria-selected="false"[^>]*tabindex="-1"[^>]*class="[^"]*nav-tab nav-tab-accent/s');
    });

    it('labels each panel by its tab and hides all but the default', function () use ($strip) {
        $html = $this->render($strip);

        expect($html)->toMatch('/<div\s+role="tabpanel"\s+id="ws-panel-navigate"\s+aria-labelledby="ws-tab-navigate"\s+data-tab-panel="navigate"\s*>/')
            ->toMatch('/<div\s+role="tabpanel"\s+id="ws-panel-actions"\s+aria-labelledby="ws-tab-actions"\s+data-tab-panel="actions"\s+hidden/');
    });

    it('draws an action in the panel\'s item style as a button', function () use ($strip) {
        expect($this->render($strip))->toMatch('/<button\s+type="button"\s+class="sidebar-item"\s+wire:click="provision"\s*>/')
            ->and($this->render('<x-strux::app-sidebar.item href="/x">X</x-strux::app-sidebar.item>'))->toMatch('/<a\s+href="\/x"\s+class="sidebar-item"/');
    });

    it('puts search in its tab: a combobox field, a live status line, a listbox, and the icons results may name', function () use ($strip) {
        $html = $this->render($strip);

        expect($html)->toMatch('/x-data="struxNavSearch" data-url="\/search" data-hint="Search pages and records\."/')
            ->toMatch('/<input[^>]*id="ws-search"[^>]*role="combobox"[^>]*aria-expanded="false"[^>]*aria-autocomplete="list"[^>]*aria-controls="ws-search-results"[^>]*data-nav-search-input/s')
            ->toMatch('/<p data-nav-search-status role="status" class="[^"]*">Search pages and records\.<\/p>/')
            ->toContain('<div id="ws-search-results" role="listbox" aria-label="Results" data-nav-search-results')
            ->toMatch('/<template data-nav-search-icon="phosphor-buildings"><svg/');
    });

    it('registers its Alpine components once, and the app layout loads them', function () use ($strip) {
        $html = $this->render($strip);
        $script = (string) file_get_contents(__DIR__ . '/../../resources/views/components/app-sidebar/script.blade.php');

        expect(substr_count($html, "Alpine.data('struxNavTabs'"))->toBe(1)
            ->and($script)->toContain("Alpine.data('struxNavSearch'", 'textContent', "['http:', 'https:'].includes(parsed.protocol)")
            ->not->toContain('innerHTML')
            ->and((string) file_get_contents(__DIR__ . '/../../resources/views/components/layouts/app/index.blade.php'))->toContain('<x-strux::app-sidebar.script />');
    });

    it('has a recipe of its own: equal cells, dividers, a tint on hover, a tint and underline when selected', function () {
        $css = (string) file_get_contents(__DIR__ . '/../../resources/css/components/nav-tabs.css');

        expect($css)->toMatch('/\.nav-tabs \{[^}]*height: calc\(var\(--spacing\) \* 11\);[^}]*border-bottom: 1px solid var\(--border-base\);/')
            ->toMatch('/\.nav-tab-cell \{[^}]*flex: 1 1 0;/')
            ->toMatch('/\.nav-tab-cell \+ \.nav-tab-cell \{\s*border-inline-start: 1px solid var\(--border-base\);/')
            ->toMatch('/\.nav-tab\[aria-selected="true"\] \{[^}]*box-shadow: inset 0 -2px 0 var\(--primary\);/')
            ->and((string) file_get_contents(__DIR__ . '/../../resources/css/index.css'))->toContain("@import './components/nav-tabs.css';");
    });
});

describe('app-sidebar.search-panel and tab-panel ids', function () {
    it('names the search field and its results from the tabs\' id, or from one of its own', function () {
        $inTabs = $this->render('<x-strux::app-sidebar.tabs id="ws"><x-strux::app-sidebar.tab-panel name="search"><x-strux::app-sidebar.search-panel url="/search" /></x-strux::app-sidebar.tab-panel></x-strux::app-sidebar.tabs>');
        $own = $this->render('<x-strux::app-sidebar.tabs id="ws"><x-strux::app-sidebar.tab-panel name="search"><x-strux::app-sidebar.search-panel id="find" url="/search" /></x-strux::app-sidebar.tab-panel></x-strux::app-sidebar.tabs>');

        expect($this->render('<x-strux::app-sidebar.search-panel url="/search" />'))->toMatch('/<input[^>]*id="nav-search"[^>]*aria-controls="nav-search-results"/s')
            ->and($inTabs)->toMatch('/<input[^>]*id="ws-search"[^>]*aria-controls="ws-search-results"/s')
            ->and($this->render('<x-strux::app-sidebar.search-panel id="find" url="/search" />'))->toMatch('/<input[^>]*id="find-search"[^>]*aria-controls="find-search-results"/s')
            ->toContain('<div id="find-search-results" role="listbox"')
            ->not->toMatch('/<div x-data="struxNavSearch"[^>]*\sid=/')
            ->and($own)->toMatch('/<input[^>]*id="find-search"/s')->not->toContain('ws-search');
    });

    it('names a tab panel from the tabs\' id, or from one of its own', function () {
        expect($this->render('<x-strux::app-sidebar.tabs id="ws"><x-strux::app-sidebar.tab-panel name="docs">Docs</x-strux::app-sidebar.tab-panel></x-strux::app-sidebar.tabs>'))
            ->toMatch('/<div\s+role="tabpanel"\s+id="ws-panel-docs"\s+aria-labelledby="ws-tab-docs"/')
            ->and($this->render('<x-strux::app-sidebar.tab-panel id="tools" name="docs">Docs</x-strux::app-sidebar.tab-panel>'))
            ->toMatch('/<div\s+role="tabpanel"\s+id="tools-panel-docs"\s+aria-labelledby="tools-tab-docs"\s+data-tab-panel="docs"\s+hidden\s*>/');
    });
});

describe('app-sidebar in the app layout', function () {
    it('keeps the rail and panel sizes the shell lines up with', function () {
        $html = $this->render('<x-strux::layouts.app><x-slot:head></x-slot:head><x-slot:rail><x-strux::app-sidebar.rail /></x-slot:rail><x-slot:nav><x-strux::app-sidebar.panel /></x-slot:nav><p>Page</p></x-strux::layouts.app>');

        expect($html)->toMatch('/<aside aria-label="Primary" class="flex w-16 shrink-0 flex-col border-e border-base">.*<aside aria-label="Secondary" class="w-65 shrink-0 overflow-y-auto border-e border-base">.*<main/s');
    });
});

describe('app-sidebar docblock examples', function () use ($examples) {
    it('renders', function (string $blade) {
        $html = $this->render($blade, ['unread' => 3]);

        expect(trim($html))->not->toBe('')->and($html)->not->toContain('<x-strux::');
    })->with(array_merge(...array_map($examples, [
        'app-sidebar/index', 'app-sidebar/rail', 'app-sidebar/rail-item', 'app-sidebar/panel', 'app-sidebar/header',
        'app-sidebar/nav', 'app-sidebar/group', 'app-sidebar/item', 'app-sidebar/footer', 'app-sidebar/bar',
        'app-sidebar/quick-actions', 'app-sidebar/search', 'app-sidebar/tabs', 'app-sidebar/tab', 'app-sidebar/tab-panel', 'app-sidebar/search-panel',
    ])));
});
