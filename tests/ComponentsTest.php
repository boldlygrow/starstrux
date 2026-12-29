<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use BoldlyGrow\Starstrux\Breadcrumbs;
use BoldlyGrow\Starstrux\Toast;

/*
 * Render checks for the components. These assert structure (what's there, which attributes carry what) rather than
 * whole class strings, so restyling doesn't break them. Where a test does name a class, it's the one that carries the
 * component's contract, such as the palette a badge's tone picks.
 */

it('compiles every Blade view in the package', function () {
    $root = realpath(__DIR__ . '/../resources/views');
    $failed = [];
    $appComponents = [];
    $stubs = sys_get_temp_dir() . '/strux-stub-components-' . getmypid();
    @mkdir($stubs, 0777, true);
    Blade::anonymousComponentPath($stubs);
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root)) as $file) {
        if (! str_ends_with($file->getFilename(), '.blade.php')) {
            continue;
        }
        // A component the package doesn't define gets an empty stub, so compiling can go on, and is reported below
        for ($try = 0; ; $try++) {
            try {
                $php = Blade::compileString(file_get_contents($file->getPathname()));
                break;
            } catch (InvalidArgumentException $e) {
                if ($try > 20 || ! preg_match('/component \[([^\]]+)\]/', $e->getMessage(), $missing)) {
                    throw $e;
                }
                $stub = $stubs . '/' . str_replace('.', '/', $missing[1]) . '.blade.php';
                @mkdir(dirname($stub), 0777, true);
                file_put_contents($stub, '{{ $slot ?? \'\' }}');
                $appComponents[$missing[1]] = true;
            }
        }
        $tmp = tempnam(sys_get_temp_dir(), 'blade');
        file_put_contents($tmp, $php);
        exec('php -l ' . escapeshellarg($tmp) . ' 2>&1', $out, $code);
        unlink($tmp);
        if ($code !== 0) {
            $failed[] = str_replace($root . '/', '', $file->getPathname());
        }
    }
    // Starstrux has no brand of its own and needs nothing from the app: a component the app would have to
    // provide (ui-blade's layouts used x-nav.global and x-turnstile.scripts) fails here
    expect($failed)->toBe([])->and(array_keys($appComponents))->toBe([]);
});

it('lists every name a component reads with @aware in its @props too', function () {
    // @props unsets each variable named after an attribute it doesn't list. A name read with @aware and passed to
    // the component itself would otherwise be unset ("Undefined variable") or fall back to a default, and would land
    // on the root element as well. Listed, the value passed wins over the parent's and stays off the root.
    $root = realpath(__DIR__ . '/../resources/views/components');
    // The arrays are the package's own literals
    $names = function (string $array): array {
        $list = eval("return {$array};");

        return array_map(fn ($key, $value) => is_int($key) ? $value : $key, array_keys($list), $list);
    };
    $unlisted = [];
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)) as $file) {
        if (! str_ends_with($file->getFilename(), '.blade.php')) {
            continue;
        }
        $code = preg_replace('/\{\{--.*?--\}\}/s', '', (string) file_get_contents($file->getPathname()));
        if (! preg_match('/^@aware\s*\((\[.*?\])\)\s*$/ms', $code, $aware)) {
            continue;
        }
        $props = preg_match('/^@props\s*\((\[.*?\])\)\s*$/ms', $code, $m) ? $names($m[1]) : [];
        if ($missing = array_diff($names($aware[1]), $props)) {
            $unlisted[] = substr($file->getPathname(), strlen($root) + 1) . ': ' . implode(', ', $missing);
        }
    }

    expect($unlisted)->toBe([]);
});

describe('page-header', function () {
    it('renders a list page header with one primary action and no tabs', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::page-header title="Directory Users" description="Everyone your sources know about.">
                <x-slot:primary><x-strux::button text="Import Users" /></x-slot:primary>
            </x-strux::page-header>
        BLADE);

        expect($html)
            ->toContain('data-slot="page-header"')
            ->toMatch('/<h1[^>]*>\s*<span data-slot="crumb-trail"[^>]*>\s*<span data-slot="crumb-trail-title"[^>]*>Directory Users<\/span>\s*<\/span>\s*<\/h1>/')
            ->toContain('Everyone your sources know about.')
            ->toContain('Import Users')
            ->not->toContain('<nav')
            ->not->toContain('More Actions');
    });

    it('renders a record header with its meta, badges, a menu and link tabs, and no icon tile', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::page-header title="Engineering" eyebrow="Okta Group" icon="phosphor-users-three">
                <x-slot:badges><x-strux::badge rounded="md" color="success">Additive</x-strux::badge></x-slot:badges>
                <x-slot:ids><x-strux::code-chip value="oktgrp_01hq8xyzabc123def456ghi789" /></x-slot:ids>
                <x-slot:meta><span>Synced 2026-11-11 14:05 UTC</span></x-slot:meta>
                <x-slot:actions><x-strux::button variant="secondary-outline" text="Sync Now" /></x-slot:actions>
                <x-slot:primary><x-strux::button text="Change Mode" /></x-slot:primary>
                <x-slot:menu><x-strux::dropdown.item href="#">Rename</x-strux::dropdown.item></x-slot:menu>
                <x-slot:tabs>
                    <x-strux::page-header.tab href="/members" active :badge="1379">Members</x-strux::page-header.tab>
                    <x-strux::page-header.tab href="/apps">Apps</x-strux::page-header.tab>
                </x-slot:tabs>
            </x-strux::page-header>
        BLADE);

        expect($html)
            ->not->toContain('data-slot="page-header-icon"')
            ->toContain('Okta Group')
            ->toContain('Additive')
            ->toContain('oktgrp_01hq8xyzabc123def456ghi789')
            ->toContain('aria-label="Engineering Actions"')
            ->toContain('aria-haspopup="menu"')
            ->toContain('Rename')
            ->toContain('<nav aria-label="Page Views"')
            ->toMatch('/<a\s+href="\/members"\s+aria-current="page"/')
            ->toContain('1,379')
            ->not->toMatch('/<a\s+href="\/apps"\s+aria-current/');
    });

    it('shows a breadcrumb in place of the eyebrow', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::page-header title="Members" eyebrow="Hidden">
                <x-slot:breadcrumb><span>Okta › Groups</span></x-slot:breadcrumb>
            </x-strux::page-header>
        BLADE);

        expect($html)->toContain('Okta › Groups')->not->toContain('Hidden');
    });
});

describe('card padding compatibility', function () {
    it('keeps the side padding on a body with the deprecated :padded="false"', function () {
        $old = $this->render('<x-strux::card><x-strux::card.body :padded="false">Old</x-strux::card.body></x-strux::card>');
        $default = $this->render('<x-strux::card><x-strux::card.body>New</x-strux::card.body></x-strux::card>');

        expect($old)->toContain('px-6')
            ->and($default)->toContain('px-6');
    });

    it('drops the side padding on a flush body', function () {
        $html = $this->render('<x-strux::card><x-strux::card.body flush><table></table></x-strux::card.body></x-strux::card>');

        preg_match('/<div\s+data-slot="card-content"[^>]*>/', $html, $body);
        expect($body[0])->not->toContain('px-6');
    });

    it('keeps the muted and glow options from main', function () {
        $html = $this->render('<x-strux::card glow muted>Plan</x-strux::card>');

        expect($html)->toContain('data-glow')->toContain('data-muted')->toContain('inert');
    });
});

describe('toasts', function () {
    it('flashes toasts for the next page, in order', function () {
        Toast::success('Settings Saved');
        Toast::danger('Sync Failed', 'Okta returned 401.');

        expect(session(Toast::SESSION_KEY))->toBe([
            ['status' => 'success', 'title' => 'Settings Saved'],
            ['status' => 'danger', 'title' => 'Sync Failed', 'body' => 'Okta returned 401.'],
        ]);
    });

    it('refuses a status the stack has no style for', function () {
        Toast::payload('error', 'Nope');
    })->throws(InvalidArgumentException::class);

    it('renders flashed toasts into the stack for its script to show', function () {
        Toast::info('Copied');
        $html = $this->render('<x-strux::toast.container />');

        expect($html)
            ->toContain('x-data="struxToasts"')
            ->toContain('x-on:strux-toast.window="add($event.detail)"')
            ->toContain(e(json_encode([['status' => 'info', 'title' => 'Copied']])))
            ->toContain('aria-live="polite"')
            ->toContain("Alpine.data('struxToasts'")
            ->toContain('nonce="test-nonce"')
            ->not->toContain('data-forward');
    });

    it('hands toasts to Filament on a Filament page', function () {
        expect($this->render('<x-strux::toast.container forward-to-filament />'))->toContain('data-forward="filament"');
    });

    it('uses only CSP-safe expressions in its Alpine attributes', function () {
        $html = $this->render('<x-strux::toast.container />');
        preg_match_all('/\s(x-[a-z:.-]+|@[a-z.-]+)="([^"]*)"/', $html, $m);

        foreach ($m[2] as $expression) {
            expect($expression)->not->toContain('=>')->not->toContain('`')->not->toContain('...');
        }
    });
});

describe('chart', function () {
    it('renders a labelled canvas, its config and a data table', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::chart type="bar" label="Joiners per week" id="joiners" unit=" people"
                :labels="['Oct 14', 'Oct 21']"
                :series="[['name' => 'Joiners', 'data' => [12, 9.5], 'color' => 'success']]" />
        BLADE);

        preg_match('/<script type="application\/json" x-ref="config">(.*?)<\/script>/s', $html, $json);
        $config = json_decode(html_entity_decode($json[1]), true);

        expect($html)
            ->toContain('x-data="struxChart"')
            ->toContain('wire:ignore')
            ->toContain('role="img" aria-label="Joiners per week"')
            ->toContain('style="height: 240px"')
            ->toContain('<caption>Joiners per week</caption>')
            ->toContain('<th scope="row">Oct 14</th>')
            ->toContain('12 people')
            ->toContain('9.5 people')
            ->toContain("Alpine.data('struxChart'")
            ->and($config['id'])->toBe('joiners')
            ->and($config['type'])->toBe('bar')
            ->and($config['legend'])->toBeFalse()
            ->and($config['series'][0]['data'])->toEqual([12, 9.5]);
    });

    it('shows the empty state, without loading the script, when there is no data', function () {
        $html = $this->render('<x-strux::chart label="Nothing yet" :labels="[]" :series="[]" />');

        expect($html)->toContain('No data yet.')->not->toContain('x-data="struxChart"')->not->toContain("Alpine.data('struxChart'");
    });

    it('turns the legend on for a donut and for several series', function () {
        $donut = $this->render('<x-strux::chart type="donut" label="Groups by mode" :labels="[\'Monitored\', \'Additive\']" :series="[[\'name\' => \'Groups\', \'data\' => [40, 8]]]" />');
        $lines = $this->render('<x-strux::chart label="Two" :labels="[\'a\']" :series="[[\'name\' => \'A\', \'data\' => [1]], [\'name\' => \'B\', \'data\' => [2]]]" />');

        expect($donut)->toContain('"legend":true')
            ->and($lines)->toContain('"legend":true');
    });

    it('steps a chart of counts in whole numbers from zero, on the value axis, in every rebuild', function () {
        $counts = $this->render('<x-strux::chart type="bar" label="Deploys per day" :labels="[\'Mon\']" :series="[[\'name\' => \'Deploys\', \'data\' => [2]]]" integer />');
        $plain = $this->render('<x-strux::chart label="Latency" :labels="[\'Mon\']" :series="[[\'name\' => \'p95\', \'data\' => [0.4]]]" />');
        $script = (string) file_get_contents(__DIR__ . '/../resources/views/components/chart/script.blade.php');

        // build() makes the options both at first draw and when the theme switches (retheme), so the rule lives there
        expect($counts)->toContain('"integer":true')
            ->and($plain)->toContain('"integer":false')
            ->and($script)->toMatch('/if \(cfg\.integer && !donut\) \{\s*const valueAxis = cfg\.horizontal \? \'x\' : \'y\';/')
            ->toContain('beginAtZero: true,')->toContain('{ precision: 0 }')
            ->toMatch('/retheme\(\) \{.*?const built = this\.build\(state\.config\);.*?state\.chart\.options = built\.options;/s');
    });

    it('escapes data that would close its JSON block', function () {
        $html = $this->render('<x-strux::chart label="x" :labels="[\'</script><b>\']" :series="[[\'name\' => \'A\', \'data\' => [1]]]" />');

        expect($html)->not->toContain('</script><b>');
    });
});

describe('badge tones', function () {
    it('picks the palette recipe for each tone', function (string $tone, string $text) {
        $html = $this->render('<x-strux::badge :tone="$tone">State</x-strux::badge>', ['tone' => $tone]);

        expect($html)->toContain($text);
    })->with([
        'info is sky' => ['info', 'text-sky-800'],
        'success is green' => ['success', 'text-green-800'],
        'warning is yellow' => ['warning', 'text-yellow-800'],
        'danger is the destructive red' => ['danger', 'text-destructive'],
        'primary is the theme primary' => ['primary', 'text-primary-800'],
    ]);

    it('renders a neutral tone, and any tone it doesn\'t know, as gray', function (mixed $tone) {
        $html = $this->render('<x-strux::badge :tone="$tone">State</x-strux::badge>', ['tone' => $tone]);

        expect($html)->toContain('bg-muted text-foreground');
    })->with([
        'neutral' => ['neutral'],
        'Filament\'s gray' => ['gray'],
        'an unknown name' => ['mauve'],
        'a Filament colour array' => [[50 => '#fff']],
    ]);

    it('lets a tone win over a colour', function () {
        expect($this->render('<x-strux::badge tone="danger" color="green">Failed</x-strux::badge>'))
            ->toContain('text-destructive')
            ->not->toContain('text-green-');
    });

    it('reads a tone name given as a colour as that tone, and keeps palette colours as they were', function () {
        expect($this->render('<x-strux::badge color="success">Synced</x-strux::badge>'))->toContain('text-green-')
            ->and($this->render('<x-strux::badge color="teal">Teal</x-strux::badge>'))->toContain('text-teal-')
            ->and($this->render('<x-strux::badge color="sky" variant="outline">Sky</x-strux::badge>'))->toContain('text-sky-700')
            ->and($this->render('<x-strux::badge color="nonsense">Gray</x-strux::badge>'))->toContain('bg-muted text-foreground');
    });
});

describe('page-body', function () {
    it('is one white surface edge to edge when flush, with no gutter, margin, corners or ring', function () {
        $html = $this->render('<x-strux::page-body flush><table></table></x-strux::page-body>');

        expect(trim($html))->toStartWith('<div data-slot="page-body" data-flush class="flex flex-col shell-page:min-h-0 shell-page:flex-1 shell-page:overflow-y-auto shell-page:bg-base"')
            ->not->toContain('gap-4 p-4')
            ->not->toContain('m-2')
            ->not->toContain('rounded')
            ->not->toContain('ring-');
    });

    it('draws no surface of its own, so its cards sit on the shell, and starts at the top', function () {
        $html = $this->render('<x-strux::page-body><x-strux::card>One</x-strux::card></x-strux::page-body>');

        expect(trim($html))->toStartWith('<div data-slot="page-body" class="flex flex-col gap-4 p-4 shell-page:min-h-0 shell-page:flex-1 shell-page:overflow-y-auto"')
            ->not->toContain('justify-center')
            ->not->toMatch('/data-slot="page-body"[^>]*\b(?:shell-page:)?bg-base\b/')
            ->not->toMatch('/data-slot="page-body"[^>]*\bring-1\b/');
    });

    it('puts a light page in a 42rem column, centred across, its layout grids one column', function () {
        $html = $this->render('<x-strux::page-body narrow><div class="grid lg:grid-cols-3">x</div></x-strux::page-body>');

        expect(trim($html))->toMatch('/^<div data-slot="page-body" data-narrow class="[^"]*\bitems-center \*:w-full \*:max-w-2xl \[&amp;&gt;\.grid\]:grid-cols-1"/')
            ->and($this->render('<x-strux::page-body flush narrow><table></table></x-strux::page-body>'))->not->toContain('max-w-2xl');
    });

    it('wraps the content in the page gutter and merges the caller\'s attributes', function () {
        $html = $this->render('<x-strux::page-body id="body" wire:key="b"><p>Content</p></x-strux::page-body>');

        expect(trim($html))
            ->toStartWith('<div data-slot="page-body" class="flex flex-col gap-4 p-4 shell-page:min-h-0')
            ->toContain('id="body"')
            ->toContain('wire:key="b"')
            ->toEndWith('><p>Content</p></div>');
    });
});

describe('card title levels', function () {
    it('makes a card title an h2 by default, the level under the page header', function () {
        expect($this->render('<x-strux::card><x-strux::card.header><x-strux::card.title>Members</x-strux::card.title></x-strux::card.header></x-strux::card>'))
            ->toMatch('/<h2 data-slot="card-title"[^>]*>\s*Members\s*<\/h2>/');
    });

    it('takes its default level from the page body around it', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::page-body level="3">
                <x-strux::card><x-strux::card.header><x-strux::card.title>Nested</x-strux::card.title></x-strux::card.header></x-strux::card>
            </x-strux::page-body>
        BLADE);

        expect($html)
            ->toMatch('/<h3 data-slot="card-title"[^>]*>\s*Nested\s*<\/h3>/')
            ->not->toContain('level=');
    });

    it('lets an explicit level win over the page body, including the h2 pages already pass', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::page-body level="3">
                <x-strux::card><x-strux::card.title as="h2">Explicit</x-strux::card.title></x-strux::card>
                <x-strux::card><x-strux::card.title as="div">Plain</x-strux::card.title></x-strux::card>
            </x-strux::page-body>
        BLADE);

        expect($html)
            ->toMatch('/<h2 data-slot="card-title"[^>]*>\s*Explicit\s*<\/h2>/')
            ->toMatch('/<div data-slot="card-title"[^>]*>\s*Plain\s*<\/div>/');
    });

    it('ignores a level that is not a heading level, from any ancestor', function (string $level) {
        $html = $this->render('<x-strux::page-body level="' . $level . '"><x-strux::card><x-strux::card.title>Odd</x-strux::card.title></x-strux::card></x-strux::page-body>');

        expect($html)->toMatch('/<h2 data-slot="card-title"[^>]*>\s*Odd\s*<\/h2>/');
    })->with(['red', '1', '7', '']);

    it('gives an empty state a card-level heading, h2 by default, and h3 inside a titled card', function () {
        expect($this->render('<x-strux::card-empty-state title="No Members Yet" />'))
            ->toMatch('/<h2 class="[^"]*">No Members Yet<\/h2>/')
            ->and($this->render('<x-strux::card-empty-state as="h3" title="No Members Yet" />'))
            ->toMatch('/<h3 class="[^"]*">No Members Yet<\/h3>/')
            ->and($this->render('<x-strux::page-body level="3"><x-strux::card-empty-state title="Nothing" /></x-strux::page-body>'))
            ->toMatch('/<h3 class="[^"]*">Nothing<\/h3>/');
    });

    it('makes kanban columns h2 and cards h3 under the page header, and follows a level', function () {
        $board = '<x-strux::kanban id="t" label="Tasks"><x-strux::kanban.column key="todo" title="To Do"><x-strux::kanban.card key="1" title="Review Okta Admins" /></x-strux::kanban.column></x-strux::kanban>';

        expect($this->render('<x-strux::page-body>' . $board . '</x-strux::page-body>'))
            ->toMatch('/<h2 class="[^"]*">\s*To Do/')
            ->toMatch('/<h3 class="[^"]*">\s*Review Okta Admins/')
            ->and($this->render(str_replace('label="Tasks"', 'label="Tasks" level="3"', $board)))
            ->toMatch('/<h3 class="[^"]*">\s*To Do/')
            ->toMatch('/<h4 class="[^"]*">\s*Review Okta Admins/');
    });

    it('keeps the section pill a div', function () {
        expect($this->render('<x-strux::card section><x-strux::card.title as="section">Plan</x-strux::card.title></x-strux::card>'))
            ->toContain('data-slot="card-section-title"')
            ->not->toContain('<h2');
    });
});

describe('mobile fallback', function () {
    $visit = function (?string $referer): string {
        $server = ['HTTP_USER_AGENT' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) Mobile/15E148'];
        if ($referer !== null) {
            $server['HTTP_REFERER'] = $referer;
        }
        $request = Request::create('http://localhost/directory/users', 'GET', server: $server);
        app()->instance('request', $request);
        url()->setRequest($request);

        return Blade::render('<x-strux::layouts.app.mobile-fallback />');
    };

    it('goes back with a plain link, not an inline handler the CSP blocks', function () use ($visit) {
        $html = $visit('http://localhost/okta/groups?page=2');

        expect($html)
            ->toMatch('/<a[^>]*href="http:\/\/localhost\/okta\/groups\?page=2"[^>]*>/')
            ->toContain('Go Back')
            ->not->toContain('onclick')
            ->not->toContain('history.back');
    });

    it('links home when the previous page is another site, the same page, or unknown', function (?string $referer) use ($visit) {
        expect($visit($referer))->toMatch('/<a[^>]*href="http:\/\/localhost"[^>]*>/');
    })->with([
        'another site' => ['https://evil.example.com/phish'],
        'the same page' => ['http://localhost/directory/users'],
        'no referrer' => [null],
    ]);

    it('never turns a script referrer into a script link', function () use ($visit) {
        // Laravel's url()->to() reads a non-URL referrer as a path on this site
        expect($visit('javascript:alert(1)'))->not->toMatch('/href="javascript:/i');
    });
});

describe('focus indicators', function () {
    it('shows the 2px focus ring on nav items, in both variants, without an outline-hidden that cancels it', function (string $variant) {
        $html = $this->render('<x-strux::navs variant="' . $variant . '"><x-strux::navs.item href="/tasks">Tasks</x-strux::navs.item></x-strux::navs>');

        expect($html)
            ->toContain('focus-visible:outline-2')
            ->toContain('focus-visible:outline-control')
            // Tailwind 4's outline-hidden sets --tw-outline-style: none, which outline-2 then inherits
            ->not->toContain('outline-hidden');
    })->with(['default', 'bar-underline']);

    it('underlines a text link inside running text, where colour alone is under 3:1', function () {
        $css = (string) file_get_contents(__DIR__ . '/../resources/css/components/text-link.css');
        $index = (string) file_get_contents(__DIR__ . '/../resources/css/index.css');

        expect($this->render('<p>Retired rules are kept. <x-strux::text-link href="/rulesets">See their rulesets</x-strux::text-link>.</p>'))
            ->toContain('data-slot="text-link"')
            ->and($css)->toContain(':where(p, li, dd, td, th, figcaption, blockquote, label) [data-slot="text-link"]')
            ->toContain('text-decoration-line: underline')
            ->and($index)->toContain("@import './components/text-link.css';");
    });
});

describe('card-alert', function () {
    it('names its variant and severity in the class its recipe hangs on', function () {
        $html = $this->render('<x-strux::card-alert title="Heads Up" role="note">Body</x-strux::card-alert>');

        expect($html)
            ->toContain('card-alert-soft-info')
            ->toContain('role="note"')
            ->toContain('Heads Up');
    });
});

describe('floating labels', function () {
    it('floats the label in full ink at the body weight, not translucent grey', function (string $blade) {
        preg_match('/<label[^>]*>/', $this->render($blade), $label);

        expect($label[0])->toContain('text-foreground')->toContain('font-normal')->not->toContain('font-light')->not->toContain('text-foreground/');
    })->with([
        'input' => ['<x-strux::input name="email" label="Email Address" />'],
        'textarea' => ['<x-strux::textarea name="note" label="Note" />'],
    ]);

    it('names a select in the fields\' grey, medium, with wider tracking, like an eyebrow', function () {
        preg_match('/<label[^>]*>/', $this->render('<x-strux::select name="role" label="Role" :options="[\'a\' => \'A\']" />'), $label);

        expect($label[0])->toContain('text-field-subtle')->not->toContain('text-primary')->toContain('font-medium')->toContain('tracking-wider')->not->toContain('font-light');
    });
});

describe('page-header status and meta', function () {
    it('ends the description with the sync time, and puts the IDs and state in the shell\'s bar', function () {
        $html = $this->render('<x-strux::page-header title="Nordhavn Shipping" :crumbs="[]" description="Nordhavn Shipping ApS" status="warning" status-label="Degraded"><x-slot:meta><span>Synced 07:42 UTC</span></x-slot:meta><x-slot:ids><x-strux::code-chip value="rswks_01" prefix="id" /></x-slot:ids></x-strux::page-header>');

        expect($html)->toMatch('/<p class="truncate text-sm font-normal @max-xl\/page-header:hidden">\s*<span class="@max-xl\/page-header:hidden">Nordhavn Shipping ApS\s*<span class="text-subtle" aria-hidden="true"> · <\/span><span class="[^"]*\bfont-mono\b[^"]*"><span>Synced 07:42 UTC<\/span><\/span><\/span>\s*<\/p>/')
            // Each slot is printed once
            ->and(substr_count($html, 'Synced 07:42 UTC'))->toBe(1)
            ->and(substr_count($html, '>rswks_01</code>'))->toBe(1)
            ->and(substr_count($html, 'Degraded'))->toBe(1)
            // The IDs and state sit in the bar's place in the shell, over its empty box
            ->and($html)->toMatch('/<div data-slot="page-header-bar" class="mt-1\.5 [^"]*\bshell:absolute shell:inset-x-0 shell:top-15\b[^"]*">.*rswks_01.*Degraded/s')
            ->toMatch('/<div class="hidden h-11 border-b shell:block"><\/div>\s*<\/header>/');
    });

    it('shows the sync time alone on the description\'s line when there is no description', function () {
        $html = $this->render('<x-strux::page-header title="Okta" :crumbs="[]"><x-slot:meta><span>Synced 07:42 UTC</span></x-slot:meta></x-strux::page-header>');

        expect($html)->toMatch('/<p class="truncate text-sm font-normal[^"]*">\s*<span class="@max-xl\/page-header:hidden">\s*<span class="[^"]*\bfont-mono\b/')
            ->not->toContain('aria-hidden="true"> · </span>');
    });

    it('has no bar when a page has no tabs, IDs or state: a simple form, or a list without views', function () {
        expect($this->render('<x-strux::page-header title="New Station" :crumbs="[]" />'))
            ->not->toContain('h-11')
            ->toMatch('/<\/div>\s*<\/div>\s*<\/header>/');
    });

    it('puts a wizard form\'s sections in the bar as anchor tabs, each landing on its form section', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::page-header title="New Workspace" :crumbs="[]" tabs-label="Sections">
                <x-slot:tabs>
                    <x-strux::page-header.tab href="#hosting">Hosting</x-strux::page-header.tab>
                    <x-strux::page-header.tab href="#customer">Customer</x-strux::page-header.tab>
                </x-slot:tabs>
            </x-strux::page-header>
            <x-strux::form-section variant="divider" number="1" title="Hosting" id="hosting"><p>Fields</p></x-strux::form-section>
            <x-strux::form-section title="Customer" id="customer"><p>Fields</p></x-strux::form-section>
        BLADE);

        expect($html)->toContain('<nav aria-label="Sections"')->toContain('href="#hosting"')->not->toContain('aria-current')
            ->toMatch('/<section[^>]*\bid="hosting"[^>]*\bscroll-mt-4\b|<section[^>]*\bscroll-mt-4\b[^>]*\bid="hosting"/s')
            ->toMatch('/<section[^>]*\bid="customer"/')
            ->toContain('id="hosting-title"');
    });

    it('makes the tabs row the 44px bar in the shell, with the sync time on the description\'s line', function () {
        $html = $this->render('<x-strux::page-header title="Nordhavn Shipping" :crumbs="[]"><x-slot:meta><span>Synced 07:42 UTC</span></x-slot:meta><x-slot:tabs><x-strux::page-header.tab href="/o" active>Overview</x-strux::page-header.tab></x-slot:tabs></x-strux::page-header>');

        expect($html)->toContain('<div data-slot="page-header-bar" class="flex items-stretch gap-x-6 border-b px-4 max-md:flex-wrap shell:h-11">')
            ->toMatch('/<\/h1>\s*<p[^>]*>\s*<span[^>]*>\s*<span class="[^"]*"><span>Synced 07:42 UTC<\/span>/')
            ->not->toContain('shell:block"></div>');
    });

    it('keeps the record\'s state whole in the tabs row: the tabs scroll and the IDs go before it is cut', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::page-header title="Platform Team" :crumbs="[]" status="success" status-label="Active">
                <x-slot:ids><x-strux::code-chip value="rsteam_01jfz8q2w7xk4m9d3t6c5vbn0a" prefix="id" /></x-slot:ids>
                <x-slot:badges><x-strux::badge rounded="md">Read Only</x-strux::badge></x-slot:badges>
                <x-slot:trailing><x-strux::page-header.bookmark /></x-slot:trailing>
                <x-slot:tabs><x-strux::page-header.tab href="/o" active>Overview</x-strux::page-header.tab></x-slot:tabs>
            </x-strux::page-header>
        BLADE);
        preg_match('/<nav [^>]*>/', $html, $nav);
        preg_match('/<\/nav>\s*<div class="([^"]*)">/', $html, $tail);

        // The tabs can shrink, scrolling, so they never push the state out of the row
        expect($nav[0])->toMatch('/class="[^"]*\bmin-w-0\b[^"]*\boverflow-x-auto\b/')->not->toContain('shrink-0');
        // The tail isn't clipped, so it's never narrower than the state, badges and bookmark, which don't shrink
        expect($tail[1] ?? '')->toMatch('/\bgrow\b/')->not->toContain('overflow-hidden')->not->toMatch('/\bmin-w-0\b/')
            ->and($html)->toMatch('/<span[^>]*class="[^"]*\bshrink-0\b[^"]*"[^>]*>\s*<span>Active<\/span>/')
            ->toContain('<div class="flex shrink-0 items-center gap-2">')
            ->toContain('data-slot="page-header-trailing" class="flex shrink-0 items-center"');
        // The IDs take only the room left (no width of their own), the first shortening; under 20rem only the first
        // shows, and under 7rem none: an ID goes whole
        expect($html)->toMatch('/<div class="@container\/ids flex w-0 min-w-0 grow justify-end max-md:justify-start">\s*<div class="[^"]*\boverflow-hidden\b[^"]*@max-xs\/ids:\[&>\*:not\(:first-child\)\]:hidden @max-\[7rem\]\/ids:hidden">.*?rsteam_01jfz8q2w7xk4m9d3t6c5vbn0a/s');
        // Below md the row wraps: the IDs, state and badges take a row of their own, from its start
        expect($html)->toContain('<div data-slot="page-header-bar" class="flex items-stretch gap-x-6 border-b px-4 max-md:flex-wrap shell:h-11">')
            ->and($tail[1] ?? '')->toContain('max-md:w-full max-md:justify-start');
    });

    afterEach(fn () => Breadcrumbs::using(null));

    it('shows a record\'s state as a badge after its IDs and times, with no icon tile', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::page-header title="Okta Production" icon="phosphor-plugs-connected" status="success" status-label="Connected">
                <x-slot:meta><span>Last Synced 2026-12-11 09:00 UTC</span></x-slot:meta>
                <x-slot:badges><x-strux::badge rounded="md">Read Only</x-strux::badge></x-slot:badges>
            </x-strux::page-header>
        BLADE);

        expect($html)
            ->not->toContain('data-slot="page-header-icon"')
            ->toMatch('/Last Synced 2026-12-11 09:00 UTC.*Connected.*Read Only/s');
    });

    it('puts the sync time at the end of the description, and the IDs, then the state and badges, at the end of the tabs row (under the title when there are no tabs)', function () {
        $withTabs = $this->render(<<<'BLADE'
            <x-strux::page-header title="Okta Production" status="success" status-label="Connected">
                <x-slot:meta><span>Last Synced 2026-12-11 09:00 UTC</span></x-slot:meta>
                <x-slot:ids><x-strux::code-chip value="okitg_01abc" prefix="id" /></x-slot:ids>
                <x-slot:badges><x-strux::badge rounded="md">Read Only</x-strux::badge></x-slot:badges>
                <x-slot:tabs><x-strux::page-header.tab href="/settings" active>Settings</x-strux::page-header.tab></x-slot:tabs>
            </x-strux::page-header>
        BLADE);
        $withoutTabs = $this->render(<<<'BLADE'
            <x-strux::page-header title="Okta Production">
                <x-slot:ids><x-strux::code-chip value="okitg_01abc" /></x-slot:ids>
            </x-strux::page-header>
        BLADE);

        expect($withTabs)->toMatch('/<\/h1>\s*<p[^>]*>.*?Last Synced 2026-12-11 09:00 UTC.*?<\/p>/s')
            ->toMatch('/<\/nav>.*?okitg_01abc.*?Connected.*?Read Only/s')
            ->not->toMatch('/<\/nav>.*Last Synced/s')
            ->and($withoutTabs)->toMatch('/<\/h1>.*?okitg_01abc/s')->not->toContain('<nav');
    });

    it('writes the title as its breadcrumb, from the crumbs it is given', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::page-header title="dept-eng" eyebrow="Okta Group" :crumbs="[['label' => 'Okta', 'href' => '/okta'], ['label' => 'Groups', 'href' => '/okta/groups']]" />
        BLADE);

        preg_match('/<h1[^>]*>.*?<\/h1>/s', $html, $h1);
        expect($h1[0])
            ->toMatch('/<a href="\/okta"[^>]*>Okta<\/a>.*?<a href="\/okta\/groups"[^>]*>Groups<\/a>.*?<span data-slot="crumb-trail-title"[^>]*>dept-eng<\/span>/s')
            ->toMatch('/aria-hidden="true"> <span[^>]*>\/<\/span> <\/span>/');
        expect($html)->not->toContain('Okta Group');
    });

    it('sets the whole breadcrumb title at text-h1, parents included', function () {
        $html = $this->render('<x-strux::page-header title="Nordhavn Shipping" :crumbs="[[\'label\' => \'Workspaces\', \'href\' => \'/workspaces\']]" />');

        expect($html)->toMatch('/<h1 class="[^"]*\btext-h1\b[^"]*">\s*<span data-slot="crumb-trail"[^>]*>\s*<span data-slot="crumb-trail-parents"[^>]*>\s*<a href="\/workspaces"/')
            ->not->toMatch('/<h1 class="[^"]*\btext-sm\b/');
    });

    it('keeps the page\'s own name whole: the parents are what shorten', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::page-header title="Platform Team" :crumbs="[['label' => 'Customers', 'href' => '/customers'], ['label' => 'Northwind Traders', 'href' => '/customers/northwind']]" />
        BLADE);
        $tag = function (string $pattern) use ($html): string {
            preg_match($pattern, $html, $m);

            return $m[0] ?? '';
        };

        // The title never shrinks: it keeps its width and truncates only when it alone is wider than the heading
        $title = $tag('/<span data-slot="crumb-trail-title"[^>]*>/');
        expect($title)->toMatch('/class="[^"]*\bshrink-0\b/')->toMatch('/class="[^"]*\bmax-w-full\b/')
            ->not->toMatch('/class="[^"]*\bmin-w-0\b/');
        // The parents shrink, each to an ellipsis no narrower than a 24px target, and clip from the start edge
        expect($tag('/<span data-slot="crumb-trail-parents"[^>]*>/'))->toMatch('/class="[^"]*\bmin-w-0\b[^"]*\bjustify-end\b[^"]*\boverflow-hidden\b/')
            ->and($tag('/<a href="\/customers"[^>]*>/'))->toMatch('/class="[^"]*\bmin-w-6 truncate\b/')
            ->and($tag('/<a href="\/customers\/northwind"[^>]*>/'))->toMatch('/class="[^"]*\bmin-w-6 truncate\b/');
    });

    it('on a narrow title row, shows the page\'s own name alone, its nearest parent under it, and no description or times', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::page-header title="Platform Team" description="Northwind's engineering platform group" :crumbs="[['label' => 'Customers', 'href' => '/customers'], ['label' => 'Northwind Traders', 'href' => '/customers/northwind']]">
                <x-slot:meta><span>Synced 2026-12-19 09:24 UTC</span></x-slot:meta>
            </x-strux::page-header>
        BLADE);
        preg_match('/<p [^>]*>(.*?)<\/p>/s', $html, $line);

        // The title row is the container; under 36rem its h1 hides every parent, at its own size (text-h1)
        expect($html)->toMatch('/<div data-slot="page-header-title" class="@container\/page-header /')
            ->toMatch('/<h1 class="[^"]*\btext-h1\b[^"]*@max-xl\/page-header:\[&_\[data-slot=crumb-trail-parents\]\]:hidden"/')
            // The line under it: the nearest parent's link, shown only then, and the description and times hidden then
            ->and($line[1] ?? '')->toMatch('/<span data-slot="page-header-parent" class="hidden @max-xl\/page-header:inline"><a href="\/customers\/northwind"[^>]*>Northwind Traders<\/a><\/span>/')
            ->toMatch('/<span class="@max-xl\/page-header:hidden">Northwind&#039;s engineering platform group.*?Synced 2026-12-19 09:24 UTC/s')
            ->not->toContain('href="/customers"');
        // With no description, the line is there only for the parent; with no parent, it goes with the description
        expect($this->render('<x-strux::page-header title="Platform Team" :crumbs="[[\'label\' => \'Customers\', \'href\' => \'/customers\']]" />'))
            ->toMatch('/<p class="truncate text-sm font-normal hidden @max-xl\/page-header:block">/')
            ->and($this->render('<x-strux::page-header title="Customers" description="Everyone who buys from Redshirt." :crumbs="[]" />'))
            ->toMatch('/<p class="truncate text-sm font-normal @max-xl\/page-header:hidden">/')->not->toContain('page-header-parent');
    });

    it('on a narrow title row, shows the main action as its icon, named by its label, which is its tooltip', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::page-header title="Platform Team" :crumbs="[]">
                <x-slot:primary><x-strux::button variant="secondary-outline" prefix-icon="phosphor-arrows-clockwise" text="Sync Now" /></x-slot:primary>
                <x-slot:menu><x-strux::dropdown.item href="/r">Rename</x-strux::dropdown.item></x-slot:menu>
            </x-strux::page-header>
        BLADE);
        preg_match('/<div\s+x-data="struxTooltip"[^>]*data-slot="page-header-action"[^>]*>\s*(<button[^>]*>)/s', $html, $action);

        // The actions say how they narrow; the main action sits in a tooltip that carries its label, and is named by it,
        // so the tooltip names it rather than describing it a second time
        expect($html)->toMatch('/<div data-slot="page-header-actions"\s+data-narrow="icon"/')
            ->toMatch('/data-slot="page-header-action"[^>]*>.*?<span[^>]*role="tooltip"[^>]*>Sync Now<\/span>/s')
            ->and($action[1] ?? '')->toContain('aria-label="Sync Now"')->not->toContain('aria-describedby');
    });

    it('on a narrow title row, keeps the words of an action without an icon, or a form\'s Cancel and Save, a size down', function () {
        $noIcon = $this->render('<x-strux::page-header title="Platform Team" :crumbs="[]"><x-slot:primary><x-strux::button variant="secondary-outline" text="Sync Now" /></x-slot:primary></x-strux::page-header>');
        $form = $this->render('<x-strux::page-header title="New Team" :crumbs="[]" form="new-team" cancel-href="/teams" submit-text="Create Team" />');
        $iconAndForm = $this->render('<x-strux::page-header title="Edit Team" :crumbs="[]" form="edit-team"><x-slot:primary><x-strux::button variant="secondary-outline" prefix-icon="phosphor-eye" text="Preview" /></x-slot:primary></x-strux::page-header>');

        expect($noIcon)->toMatch('/data-narrow="small"/')->not->toContain('page-header-action"')
            ->and($form)->toMatch('/data-narrow="small"/')->toContain('Cancel')->toContain('Create Team')
            // Beside a form's Cancel and Save, even an action with an icon keeps its words
            ->and($iconAndForm)->toMatch('/data-narrow="small"/')->not->toContain('data-slot="page-header-action"');
        // The sizes are component CSS, since the buttons' are: a 38px square for the icon, 32px for the rest
        $css = (string) file_get_contents(__DIR__ . '/../resources/css/components/page-header.css');
        expect($css)->toContain('@container page-header (width < 36rem)')
            ->toMatch('/\[data-narrow="icon"\] \[data-slot="page-header-action"\] \.btn \{[^}]*width: 38px;[^}]*font-size: 0;/s')
            ->toMatch('/\[data-narrow="small"\] \.btn \{[^}]*height: 32px;/s')
            ->toMatch('/@container page-header \(width >= 36rem\) \{\s*\[data-slot="page-header-action"\] > \[role="tooltip"\] \{\s*display: none;/');
    });

    it('keeps the IDs and state on one row under the title, so the state never wraps to a row of its own', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::page-header title="Nordhavn Shipping" status="warning" status-label="Degraded">
                <x-slot:meta><span>Synced 2026-12-19 07:42 UTC</span></x-slot:meta>
                <x-slot:ids>
                    <x-strux::code-chip value="rswks_01ma3ggrt9mhsb2wfzz5dhvtyb" prefix="id" />
                    <x-strux::code-chip value="nordhavn-shipping" prefix="slug" />
                </x-slot:ids>
            </x-strux::page-header>
        BLADE);

        preg_match('/<\/h1>.*?<div data-slot="page-header-bar" class="(mt-1\.5 [^"]*)">(.*?)<\/header>/s', $html, $row);
        expect($row[2] ?? '')->toMatch('/rswks_01ma3ggrt9mhsb2wfzz5dhvtyb.*?nordhavn-shipping.*?Degraded/s')
            ->not->toContain('Synced')
            // From sm up the first chip starts at 7rem and grows to its full width, so the row breaks only when it no
            // longer fits even shortened; the chips are items of the row itself
            ->toMatch('/<div class="contents [^"]*\[&>\*:first-child\]:min-w-28[^"]*sm:\[&>\*:first-child\]:basis-28">/')
            // In the shell the row sits in the 44px bar under the title row, on one line
            ->and($row[1] ?? '')->toContain('shell:absolute shell:inset-x-0 shell:top-15 shell:mt-0 shell:h-11 shell:flex-nowrap');
    });

    it('shows no avatar in the title, even when one is passed', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::page-header title="Wren Odell" :crumbs="[['label' => 'Directory', 'href' => '/directory']]">
                <x-slot:avatar><x-strux::avatar size="xs" initials="WO" /></x-slot:avatar>
            </x-strux::page-header>
        BLADE);

        expect($html)->not->toContain('WO');
    });

    it('asks the app for the crumbs when the page passes none, and shows the title alone for []', function () {
        Breadcrumbs::using(fn (): array => [['label' => 'Directory', 'href' => '/directory']]);

        expect($this->render('<x-strux::page-header title="Users" />'))->toMatch('/<a href="\/directory"[^>]*>Directory<\/a>/')
            ->and($this->render('<x-strux::page-header title="Users" :crumbs="[]" />'))->not->toContain('href="/directory"');
    });
});

describe('describe-card title row', function () {
    it('puts the title in a row along the top, with its meta and a bordered menu on the right', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::describe-card as="h2" title="Identities">
                <x-slot:meta><x-strux::badge rounded="md">2</x-strux::badge></x-slot:meta>
                <x-slot:menu><x-strux::dropdown.item href="/identities">View Identities</x-strux::dropdown.item></x-slot:menu>
                <x-strux::describe-card.item label="Okta" value="wodell@example.com" />
            </x-strux::describe-card>
        BLADE);

        expect($html)
            ->toMatch('/<div class="-mx-2 -mt-4 mb-4 flex min-h-12[^"]*border-b[^"]*">\s*<h2 class="eyebrow[^"]*">Identities<\/h2>/')
            ->toMatch('/>2<\/span>.*?aria-label="Identities Actions"/s')
            ->toMatch('/class="[^"]*btn-secondary[^"]*"[^>]*aria-label="Identities Actions"|aria-label="Identities Actions"[^>]*class="[^"]*btn-secondary/s')
            ->toContain('View Identities');
    });

    it('puts a picture beside the details, outside the list', function () {
        $html = $this->render('<x-strux::describe-card title="Person"><x-slot:aside><x-strux::avatar size="xl" initials="WO" /></x-slot:aside><x-strux::describe-card.item label="Name" value="Wren" /></x-strux::describe-card>');

        expect($html)->toMatch('/<dl class="flex min-w-0 flex-1[^"]*">.*?<\/dl>\s*<div class="shrink-0">.*?WO/s');
    });

    it('gives every titled card the row, and a card without a title none', function () {
        expect($this->render('<x-strux::describe-card title="Person" />'))->toMatch('/border-b[^"]*">\s*<h3 class="eyebrow[^"]*">Person<\/h3>/')
            ->and($this->render('<x-strux::describe-card><x-strux::describe-card.item label="Name" value="Wren" /></x-strux::describe-card>'))->not->toContain('min-h-12');
    });
});

describe('activity-timeline subtitle', function () {
    it('centres the title and subtitle on the node together, and links the title', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::activity-timeline>
                <x-strux::activity-timeline.item title="Ada Keyes" href="/people/ada" subtitle="VP Engineering" initials="AK" />
            </x-strux::activity-timeline>
        BLADE);

        expect($html)
            ->toMatch('/<div class="flex min-h-9\.5 flex-col justify-center">.*?<a href="\/people\/ada"[^>]*>Ada Keyes<\/a>.*?<p class="text-subtle[^"]*">VP Engineering<\/p>\s*<\/div>/s')
            ->not->toContain('pt-2.25');
    });

    it('puts a note after the title, outside its link', function () {
        $html = $this->render('<x-strux::activity-timeline><x-strux::activity-timeline.item title="Leo Vance" href="/people/leo" note="(Direct Manager)" initials="LV" /></x-strux::activity-timeline>');

        expect($html)->toMatch('/>Leo Vance<\/a>\s*<span class="text-subtle font-normal">\(Direct Manager\)<\/span>/');
    });
});

describe('button tone and button-group children', function () {
    it('colours only a button\'s icons with its tone', function () {
        $html = $this->render('<x-strux::button size="sm" variant="secondary" prefix-icon="phosphor-warning" tone="warning" text="Needs Attention" />');
        $plain = $this->render('<x-strux::button size="sm" variant="secondary" prefix-icon="phosphor-warning" text="Needs Attention" />');

        expect($html)->toMatch('/<svg[^>]*class="[^"]*text-amber-700 dark:text-amber-300[^"]*"/')
            ->toMatch('/<button[^>]*class="(?![^"]*text-amber)[^"]*btn-secondary[^"]*"/')
            ->and($plain)->not->toContain('text-amber-700');
    });

});

describe('card menu', function () {
    it('puts a "…" named "{title} Actions" at the top right, with its items, then Copy Link to the card', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::card>
                <x-strux::card.header>
                    <x-strux::card.title>Busiest Stations</x-strux::card.title>
                    <x-strux::card.menu title="Busiest Stations">
                        <x-strux::dropdown.item href="/stations">View All Stations</x-strux::dropdown.item>
                    </x-strux::card.menu>
                </x-strux::card.header>
            </x-strux::card>
        BLADE);

        expect($html)
            // the header's action slot, carrying the card's link target
            ->toMatch('/<div\s+data-slot="card-action"\s+data-card-menu\s+data-button-size="sm"\s+id="busiest-stations"/')
            ->toMatch('/<button\s+id="menu-busiest-stations"[^>]*aria-label="Busiest Stations Actions"/')
            ->toMatch('/role="tooltip"[^>]*>\s*Busiest Stations Actions\s*</')
            ->toMatch('/View All Stations.*?role="separator".*?Copy Link to This Card/s')
            ->toMatch('/<button\s+role="menuitem"[^>]*x-data="copyLink"[^>]*data-url="#busiest-stations"[^>]*data-copied="Link copied"/')
            ->toContain("Alpine.data('copyLink'")
            // alone, without a group around one button
            ->not->toContain('role="group"');
    });

    it('joins the card\'s icon action to the menu in a group named by the card', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::card.menu title="Members">
                <x-slot:actions><x-strux::button size="sm" variant="secondary" icon="phosphor-user-plus" tooltip="Invite People" aria-label="Invite People" /></x-slot:actions>
                <x-strux::dropdown.item href="/members">View All Members</x-strux::dropdown.item>
            </x-strux::card.menu>
        BLADE);

        expect($html)->toMatch('/role="group"[^>]*aria-label="Members"|aria-label="Members"[^>]*role="group"|role="group"\s+class="[^"]*"\s+aria-label="Members"/s')
            ->toMatch('/aria-label="Invite People".*?aria-label="Members Actions"/s');
    });

    it('has the link alone when the card has nothing else, and takes another name, anchor or no link', function () {
        $alone = $this->render('<x-strux::card.menu title="Deploys per Day" />');
        $custom = $this->render('<x-strux::card.menu title="Deploys" label="Deploy Chart Actions" anchor="deploys-chart" :copy-link="false"><x-strux::dropdown.item href="#">Open</x-strux::dropdown.item></x-strux::card.menu>');

        expect($alone)->toContain('Copy Link to This Card')->not->toContain('role="separator"')->toContain('data-url="#deploys-per-day"')
            ->and($custom)->toContain('id="deploys-chart"')->toContain('aria-label="Deploy Chart Actions"')->not->toContain('Copy Link');
    });

});

describe('code-chip', function () {
    it('shows the value in code with a named copy button', function () {
        $html = $this->render('<x-strux::code-chip value="okgrp_01abc" label="Okta ID" />');

        expect($html)
            ->toContain('x-data="copyText"')
            ->toContain('data-copy-text="okgrp_01abc"')
            ->toMatch('/<code[^>]*>okgrp_01abc<\/code>/')
            ->toContain('aria-label="Copy Okta ID"')
            ->toContain('aria-live="polite"')
            ->toContain("Alpine.data('copyText'")
            ->toContain('nonce="test-nonce"');
    });

    it('names the column in a prefix segment that the copy leaves out', function () {
        $html = $this->render('<x-strux::code-chip value="okgrp_01abc" prefix="vendor_id" label="Okta ID" />');
        $bare = $this->render('<x-strux::code-chip value="okgrp_01abc" />');

        expect($html)
            ->toMatch('/<span\s+data-slot="code-chip-prefix"[^>]*>vendor_id<\/span>/')
            ->toContain('data-copy-text="okgrp_01abc"')
            ->toMatch('/<code[^>]*>okgrp_01abc<\/code>/')
            ->and($bare)->not->toContain('code-chip-prefix');
    });

    it('draws in role tokens, with nothing set for dark mode alone', function () {
        // The chip's own markup, without its script
        $html = strstr($this->render('<x-strux::code-chip value="okgrp_01abc" prefix="id" />'), '<script', true);

        expect($html)->not->toContain('dark:')
            ->not->toMatch('/\b(?:border-border|border-line-\d|bg-card|text-foreground)\b/')
            ->toMatch('/<span\s+x-data="copyText"[^>]*class="[^"]*\bborder-base\b/')
            ->toMatch('/data-slot="code-chip-prefix" class="[^"]*\bbg-base\b[^"]*\bborder-base\b/')
            ->toMatch('/<code class="[^"]*\btext-default\b/');
    });

    it('uses only CSP-safe expressions in its Alpine attributes', function () {
        preg_match_all('/\s(x-[a-z:.-]+|@[a-z.-]+)="([^"]*)"/', $this->render('<x-strux::code-chip value="x" />'), $m);

        foreach ($m[2] as $expression) {
            expect($expression)->not->toContain('=>')->not->toContain('`')->not->toContain('...');
        }
    });
});

describe('section dividers', function () {
    it('titles a section with an uppercase label, a step number and a heading element', function () {
        $html = $this->render('<x-strux::divider-hr-labeled as="h2" number="2">Sync</x-strux::divider-hr-labeled>');

        expect($html)
            ->toMatch('/<h2[^>]*class="[^"]*uppercase/')
            ->toMatch('/>2<\/span>\s*<span>Sync<\/span>/')
            ->toContain('after:border-card-line');
    });

    it('keeps the plain divider as it was', function () {
        expect($this->render('<x-strux::divider-hr-labeled>Or sign in with</x-strux::divider-hr-labeled>'))
            ->toContain('py-3')
            ->toContain('before:me-6')
            ->not->toContain('uppercase');
    });

    it('stacks form sections without their own card in the divider variant', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::form-section variant="divider" number="1" id="conn" title="Connection" description="How the app signs in.">
                <p>Fields</p>
            </x-strux::form-section>
        BLADE);

        expect($html)
            ->toMatch('/<section[^>]*aria-labelledby="conn-title"/')
            ->toMatch('/<h2[^>]*id="conn-title"/')
            ->toContain('How the app signs in.')
            ->not->toContain('data-slot="card"');
    });
});

describe('table search', function () {
    it('is a plain field with the control border, not a filled surface', function () {
        preg_match('/<input[^>]*type="search"[^>]*>/s', $this->render('<x-strux::data-table.search name="q" />'), $input);

        expect($input[0])->toContain('border-input-line')->not->toContain('bg-surface');
    });
});

describe('rail-item badge', function () {
    it('puts the count on the icon\'s corner and reads its meaning after the label', function () {
        $html = $this->render('<x-strux::app-sidebar.rail-item href="/notices" icon="phosphor-bell" label="Notifications" :badge="3" badge-label="3 unread" />');

        expect($html)
            ->toMatch('/<a[^>]*aria-label="Notifications, 3 unread"/')
            ->toMatch('/<span[^>]*data-slot="badge"[^>]*aria-hidden="true"[^>]*>3<\/span>/')
            ->toContain('role="tooltip"')
            ->toMatch('/class="[^"]*\brelative\b/');
    });

    it('works on a button, and falls back to the badge text when there\'s no label for it', function () {
        $html = $this->render('<x-strux::app-sidebar.rail-item as="button" icon="phosphor-bell" label="Notifications" badge="New" />');

        expect($html)
            ->toMatch('/<button[^>]*type="button"/')
            ->toMatch('/<button[^>]*aria-label="Notifications, New"/')
            ->toMatch('/data-slot="badge"[^>]*>New<\/span>/');
    });

    it('shows 99+ past two digits', function () {
        expect($this->render('<x-strux::app-sidebar.rail-item href="/" icon="phosphor-bell" label="Notifications" :badge="1250" badge-label="1,250 unread" />'))
            ->toMatch('/data-slot="badge"[^>]*>99\+<\/span>/')
            ->toContain('aria-label="Notifications, 1,250 unread"');
    });

    it('renders no badge for nothing, an empty string or zero, and keeps the plain label', function (mixed $badge) {
        $html = $this->render('<x-strux::app-sidebar.rail-item href="/" icon="phosphor-bell" label="Notifications" :badge="$badge" badge-label="0 unread" />', ['badge' => $badge]);

        expect($html)
            ->not->toContain('data-slot="badge"')
            ->toContain('aria-label="Notifications"');
    })->with([
        'null' => [null],
        'empty' => [''],
        'zero' => [0],
        'zero as text' => ['0'],
    ]);
});

describe('active label', function () {
    it('shows a nav dropdown\'s active item in its trigger, with no class from the app', function () {
        $html = $this->render('<x-strux::dropdown nav icon="phosphor-list"><x-strux::dropdown.item href="#">Overview</x-strux::dropdown.item><x-strux::dropdown.item href="#" active>Members</x-strux::dropdown.item></x-strux::dropdown>');

        expect(class_exists(\App\View\Support\ActiveLabel::class))->toBeFalse()
            ->and($html)->toMatch('/<button[^>]*aria-label="Members"/');
    });

    it('never carries an active label over to the next dropdown', function () {
        $html = $this->render('<x-strux::dropdown nav icon="phosphor-list"><x-strux::dropdown.item href="#" active>Members</x-strux::dropdown.item></x-strux::dropdown><x-strux::dropdown nav icon="phosphor-list"><x-strux::dropdown.item href="#">Overview</x-strux::dropdown.item></x-strux::dropdown>');

        expect(substr_count($html, 'aria-label="Members"'))->toBe(1)
            ->and($html)->toMatch('/<button[^>]*aria-label="More Actions"/');
    });
});

describe('identity', function () {
    it('shows the app\'s name when it has no logo, and its initial as the logomark', function () {
        config(['starstrux.name' => 'Redshirt Systems']);

        expect($this->render('<x-strux::logo />'))->toContain('>Redshirt Systems</span>')->not->toContain('<svg')
            ->and($this->render('<x-strux::logomark />'))->toMatch('/role="img" aria-label="Redshirt Systems"[^>]*>R<\\/span>/');
    });

    it('falls back to the app name from config/app.php', function () {
        config(['app.name' => 'Daystrom', 'starstrux.name' => null]);

        expect($this->render('<x-strux::logo />'))->toContain('>Daystrom</span>');
    });

    it('shows the configured artwork, a dark version in dark mode, and the slot over both', function () {
        config(['starstrux.name' => 'Redshirt Systems', 'starstrux.logo' => ['light' => 'brand/logo.svg', 'dark' => 'https://cdn.example.com/logo-dark.svg']]);
        $html = $this->render('<x-strux::logo />');

        expect($html)->toMatch('/<img src="http:\\/\\/localhost\\/brand\\/logo.svg" alt="Redshirt Systems"[^>]*dark:hidden/')
            ->toMatch('/<img src="https:\\/\\/cdn.example.com\\/logo-dark.svg" alt="Redshirt Systems"[^>]*dark:block/')
            ->and($this->render('<x-strux::logo><b>Mark</b></x-strux::logo>'))->toContain('<b>Mark</b>')->not->toContain('<img');
    });

    it('uses one image in both modes when there is no dark version', function () {
        config(['starstrux.logomark' => ['light' => 'brand/mark.svg', 'dark' => null]]);

        expect(substr_count($this->render('<x-strux::logomark />'), '<img'))->toBe(1);
    });

    it('renders the app layout\'s rail and section nav from slots, with the app\'s name in the title', function () {
        config(['starstrux.name' => 'Redshirt Systems', 'starstrux.description' => 'Storage, provisioned.']);
        $html = $this->render('<x-strux::layouts.app title="Silos"><x-slot:head></x-slot:head><x-slot:rail><nav id="the-rail"></nav></x-slot:rail><x-slot:nav><aside id="the-nav"></aside></x-slot:nav><p id="the-page">Page</p></x-strux::layouts.app>');

        expect($html)->toContain('<title>Silos - Redshirt Systems</title>')
            ->toContain('<meta name="description" content="Storage, provisioned.">')
            ->toMatch('/id="the-rail".*id="the-nav".*<main[^>]*data-shell="page"[^>]*>\\s*<p id="the-page">/s')
            ->not->toContain('og:image')
            ->not->toContain('Provisionr');
    });

    it('renders a guest page\'s extra head content, and no footer until the app configures one', function () {
        $this->withoutVite();
        config(['starstrux.name' => 'Redshirt Systems']);
        $html = $this->render('<x-strux::layouts.guest title="Sign In"><x-slot:head><script id="challenge"></script></x-slot:head><x-slot:content>Card</x-slot:content></x-strux::layouts.guest>');

        expect($html)->toContain('<title>Sign In - Redshirt Systems</title>')
            ->toMatch('/<script id="challenge"><\\/script>\\s*<\\/head>/')
            ->not->toContain('<footer');
    });

    it('builds the footer and the error page\'s help link from config', function () {
        $this->withoutVite();
        config(['starstrux.footer' => ['owner' => 'Boldly Grow', 'links' => ['terms' => 'https://example.com/terms', 'help' => 'https://example.com/help']]]);
        $footer = $this->render('<x-strux::layouts.footer />');
        $error = $this->render('<x-strux::layouts.error code="404" title="Not Found" message="Gone." />');

        expect($footer)->toContain('© ' . now()->year . ' Boldly Grow')->toContain('href="https://example.com/terms"')
            ->toContain('Terms of Service')->not->toContain('Privacy Policy')
            ->and($error)->toContain('href="https://example.com/help"');
    });

    it('leaves out the error page\'s help link when the app has none', function () {
        $this->withoutVite();
        expect($this->render('<x-strux::layouts.error code="404" title="Not Found" message="Gone." />'))->not->toContain('Need Help?');
    });
});

describe('rail links', function () {
    it('opens an external link in a new tab, at exactly the URL it was given', function () {
        $html = $this->render('<x-strux::sidebar-icon.item href="https://docs.example.com/start?tab=1" icon="phosphor-book-open-text" external>Read the Docs</x-strux::sidebar-icon.item>');

        expect($html)->toContain('href="https://docs.example.com/start?tab=1"')
            ->toContain('target="_blank" rel="noopener noreferrer"')
            ->not->toContain('utm_');
    });
});

describe('type: titles 600, labels 500, body and supporting text 400', function () {
    it('sets card titles in the title size at 600, and card descriptions in text-sm in the secondary grey', function () {
        $css = (string) file_get_contents(__DIR__ . '/../resources/css/components/card.css');
        $tokens = (string) file_get_contents(__DIR__ . '/../resources/css/theme-tokens.css');

        expect($tokens)->toContain('--text-title--font-weight: 600;')
            ->and($css)->toMatch('/\[data-slot="card-title"\] \{[^}]*font-size: var\(--text-title\)[^}]*font-weight: var\(--text-title--font-weight\)/')
            ->toMatch('/\[data-slot="card-description"\] \{[^}]*font-size: var\(--text-sm\)[^}]*color: var\(--text-subtle\)/');
    });

    it('sets the page title at 600', function () {
        expect($this->render('<x-strux::page-header title="Directory Users" :crumbs="[]" />'))
            ->toMatch('/<h1 class="[^"]*font-semibold[^"]*">\s*<span[^>]*>\s*<span[^>]*>\s*Directory Users\s*<\/span>\s*<\/span>\s*<\/h1>/');
    });

    it('sets checkbox and radio labels at 500 in the text colour, with or without a description', function (string $blade) {
        expect($this->render($blade))->toMatch('/<span class="[^"]*font-medium text-foreground[^"]*">\s*Users\s*<\/span>|<label[^>]*class="[^"]*font-medium text-foreground[^"]*">\s*Users\s*<\/label>/');
    })->with([
        'checkbox' => ['<x-strux::checkbox name="u" label="Users" />'],
        'checkbox with a description' => ['<x-strux::checkbox name="u" label="Users" description="Every user." />'],
        'radio' => ['<x-strux::radio name="u" value="1" label="Users" />'],
        'radio with a description' => ['<x-strux::radio name="u" value="1" label="Users" description="Every user." />'],
    ]);

    it('sets the current tab at 500', function () {
        expect($this->render('<x-strux::page-header.tab href="#" active>Members</x-strux::page-header.tab>'))
            ->toMatch('/aria-current="page"[^>]*class="[^"]*font-medium/');
    });

    it('sets field help at 12px in the secondary grey', function () {
        expect($this->render('<x-strux::field.description>Your org\'s address.</x-strux::field.description>'))
            ->toMatch('/class="[^"]*text-xs[^"]*text-subtle/');
    });
});

describe('shape', function () {
    it('draws a badge as a 4px status rectangle unless it asks for a pill', function () {
        expect($this->render('<x-strux::badge tone="success">Active</x-strux::badge>'))->toContain('rounded-sm')->not->toContain('rounded-full')
            ->and($this->render('<x-strux::badge tone="success" rounded="pill">Active</x-strux::badge>'))->toContain('rounded-full');
    });

    it('draws an avatar as a 6px square at every size, and a circle on request', function (string $size) {
        expect($this->render('<x-strux::avatar initials="AL" size="' . $size . '" />'))->toContain('rounded-md')->not->toContain('rounded-sm')
            ->and($this->render('<x-strux::avatar initials="AL" size="' . $size . '" shape="circle" />'))->toContain('rounded-full');
    })->with(['xs', 'md', 'xl']);
});

describe('the shell', function () {
    it('draws the shell from a page\'s own header and body, so a Livewire page keeps its header in its component', function () {
        $html = $this->render('<x-strux::layouts.app><x-slot:head></x-slot:head><x-slot:rail><x-strux::app-sidebar.rail><x-slot:header><a href="/">Home</a></x-slot:header></x-strux::app-sidebar.rail></x-slot:rail><x-slot:nav><x-strux::app-sidebar.panel /></x-slot:nav><div wire:id="abc"><x-strux::page-header title="Workspaces" :crumbs="[]" /><x-strux::page-body><p id="the-page">Page</p></x-strux::page-body></div></x-strux::layouts.app>');

        // No inset of the layout's own: the page's header, then its page-body, which is the inset from md up
        expect($html)->toMatch('/<main\s+id="main"\s+tabindex="-1"\s+data-shell="page"\s+class="[^"]*\bmd:overflow-hidden\b[^"]*"\s*>\s*<div wire:id="abc"><header data-slot="page-header" class="shrink-0 text-foreground">/')
            ->toMatch('/<div data-slot="page-body" class="[^"]*\bshell-page:min-h-0 shell-page:flex-1 shell-page:overflow-y-auto"\s*>\s*<p id="the-page">/')
            ->not->toContain('data-shell-header')
            ->toMatch('/<aside aria-label="Primary" class="flex w-16 shrink-0 flex-col border-e border-base">/')
            ->toMatch('/<aside aria-label="Secondary" class="w-65 shrink-0 overflow-y-auto border-e border-base">/')
            ->not->toContain('[&_[data-rail-header]]:border-b');
    });

    it('keeps the header slot working: the header on the shell, the layout\'s inset around the page', function () {
        $html = $this->render('<x-strux::layouts.app><x-slot:head></x-slot:head><x-slot:header><x-strux::page-header title="Workspaces" :crumbs="[]" /></x-slot:header><p id="the-page">Page</p></x-strux::layouts.app>');

        expect($html)->toMatch('/data-shell="slot"[^>]*>\s*<div data-shell-header class="shrink-0">\s*<header data-slot="page-header"/')
            ->toMatch('/<\/header>\s*<\/div>\s*<div class="[^"]*\bmd:m-2\b[^"]*\bmd:rounded-xl\b[^"]*\bmd:bg-base\b[^"]*\bmd:ring-1 md:ring-border\b[^"]*">\s*<p id="the-page">/');
    });

    it('runs the header\'s line across the rail when there is no nav panel', function () {
        $html = $this->render('<x-strux::layouts.app><x-slot:head></x-slot:head><x-slot:rail><x-strux::app-sidebar.rail><x-slot:header><a href="/">Home</a></x-slot:header></x-strux::app-sidebar.rail></x-slot:rail><x-slot:header><x-strux::page-header title="Fleet" :crumbs="[]" /></x-slot:header><p>Page</p></x-strux::layouts.app>');

        // Laravel 13.49's @class writes & as &amp; in the attribute; the browser reads both the same
        expect(html_entity_decode($html))->toContain('<div class="contents [&_[data-rail-header]]:border-b [&_[data-rail-header]]:border-base">')
            ->toMatch('/<div data-rail-header class="grid h-15 shrink-0 place-items-center"><a href="\/">/');
    });

    it('keeps <main> as the inset, with the header inside it, for a page with no page-body', function () {
        $html = $this->render('<x-strux::layouts.app><x-slot:head></x-slot:head><x-strux::page-header title="Fleet" :crumbs="[]" /><p>A table</p></x-strux::layouts.app>');
        $css = (string) file_get_contents(__DIR__ . '/../resources/css/components/shell.css');

        expect($html)->toContain('data-shell="page"')->not->toContain('data-slot="page-body"')
            ->and($css)->toMatch('/\[data-shell="page"\]:not\(:has\(\[data-slot="page-body"\]\)\) \{\s*margin: calc\(var\(--spacing\) \* 2\);\s*overflow-y: auto;\s*border-radius: var\(--radius-xl\);\s*background-color: var\(--bg-base\);\s*box-shadow: 0 0 0 1px var\(--color-border\);/')
            ->toMatch('/\[data-shell="page"\] > \[wire\\\\:id\] \{\s*display: contents;/');
    });

    it('defines the shell variant for a header in the layout\'s header slot, from md up', function () {
        $css = (string) file_get_contents(__DIR__ . '/../resources/css/index.css');

        expect($css)->toMatch('/@custom-variant shell \{\s*@media \(width >= theme\(--breakpoint-md\)\) \{\s*:where\(\[data-shell-header\], \[data-shell="page"\]:has\(\[data-slot="page-body"\]\)\) & \{\s*@slot;/')
            ->toMatch('/@custom-variant shell-page \{\s*@media \(width >= theme\(--breakpoint-md\)\) \{\s*:where\(\[data-shell="page"\]\) & \{\s*@slot;/')
            ->toContain("@import './components/shell.css';");
    });

    it('marks the current sidebar row with an accent bar on its tint', function () {
        $css = (string) file_get_contents(__DIR__ . '/../resources/css/components/sidebar-item.css');

        expect($css)->toMatch('/\.sidebar-item\[aria-current="page"\] \{\s*border-color: transparent;\s*box-shadow: inset 2px 0 0 var\(--primary\);/');
    });
});

describe('settings-row label width', function () {
    it('gives the label a third of the row by default, and the control the rest', function () {
        $html = $this->render('<x-strux::settings-row label="Region"><select></select></x-strux::settings-row>');

        expect($html)->toMatch('/<div class="sm:w-1\/3 min-w-0 shrink-0">/')->toContain('<div class="min-w-0 sm:flex-1">')
            ->not->toContain('label-width');
    });

    it('takes the width from its section, so every row lines up', function (string $section) {
        $html = $this->render("<x-strux::{$section} title=\"Sync\" label-width=\"1/4\"><x-strux::settings-row label=\"Region\">A</x-strux::settings-row><x-strux::settings-row label=\"Zone\">B</x-strux::settings-row></x-strux::{$section}>");

        expect(substr_count($html, 'sm:w-1/4'))->toBe(2)->and($html)->not->toContain('sm:w-1/3');
    })->with(['settings-block', 'form-section']);

    it('lets a row override its section', function () {
        $html = $this->render('<x-strux::settings-block title="Sync" label-width="1/4"><x-strux::settings-row label="Region">A</x-strux::settings-row><x-strux::settings-row label="Notes" label-width="1/2">B</x-strux::settings-row></x-strux::settings-block>');

        expect(substr_count($html, 'sm:w-1/4'))->toBe(1)->and(substr_count($html, 'sm:w-1/2'))->toBe(1);
    });
});

describe('text colours', function () {
    it('draws no translucent text: secondary text is text-subtle', function () {
        $found = [];
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__ . '/../resources/views/components')) as $file) {
            // Legacy .alt components are kept for old pages and never used in new ones
            if (! str_ends_with($file->getFilename(), '.blade.php') || $file->getFilename() === 'alt.blade.php') {
                continue;
            }
            $view = preg_replace('/\{\{--.*?--\}\}/s', '', (string) file_get_contents($file->getPathname()));
            if (preg_match('~(?<![\w-])(?:[a-z-]+:)*text-(?:foreground|white|black|current)/\d+~', $view, $m)) {
                $found[] = basename(dirname($file->getPathname())) . '/' . $file->getFilename() . ': ' . $m[0];
            }
        }

        expect($found)->toBe([]);
    });
});

describe('Developer menu rows', function () {
    it('writes a CLI command out whole, with Docs and a terminal button that copies it', function () {
        $html = $this->render('<x-strux::dropdown.command command="redshirt workspaces:describe --id=rswks_01abc" docs="https://docs.example/cli/workspaces/describe" name="redshirt workspaces:describe" />');

        expect($html)
            ->toContain('data-copy-text="redshirt workspaces:describe --id=rswks_01abc"')
            ->toContain('href="https://docs.example/cli/workspaces/describe"')
            ->toContain('aria-label="Copy redshirt workspaces:describe"')
            ->toContain('x-on:click="copy()"')
            ->toMatch('/Docs for redshirt workspaces:describe.*Copy redshirt workspaces:describe/s');
    });

    it('shows an API endpoint\'s title and request, then Docs, then the buttons it is given', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::dropdown.endpoint title="Describe a Workspace" request="GET /v1/workspaces/rswks_01abc" docs="https://docs.example/api/describe-a-workspace">
                <button type="button" title="View JSON">JSON</button>
            </x-strux::dropdown.endpoint>
        BLADE);

        expect($html)
            ->toContain('Describe a Workspace')
            ->toContain('GET /v1/workspaces/rswks_01abc')
            ->toMatch('/aria-label="Docs for Describe a Workspace".*title="View JSON"/s');
    });
});

describe('Drawer tools', function () {
    it('offers a Download button, without View or Copy Link when there is no page', function () {
        $html = $this->render('<x-strux::drawer-tools download="/json/directory_user.describe/rswks_01abc" download-label="Download JSON" />');

        expect($html)
            ->toContain('href="/json/directory_user.describe/rswks_01abc"')
            ->toContain('aria-label="Download JSON"')
            ->toContain(' download')
            ->not->toContain('Copy Link')
            ->not->toContain('x-data="copyLink"');
    });

    it('keeps View and Copy Link for a record with a page', function () {
        expect($this->render('<x-strux::drawer-tools url="/directory/users/rswks_01abc" record-label="User" />'))
            ->toContain('View User')
            ->toContain('Copy Link')
            ->not->toContain('Download');
    });
});

describe('progress timeline links', function () {
    it('keeps a step without a link as plain text', function () {
        $html = $this->render('<x-strux::progress-timeline><x-strux::progress-timeline.step status="complete" title="Terms of Service" /></x-strux::progress-timeline>');

        expect($html)->toContain('Terms of Service')->not->toContain('<a ')->not->toContain('struxTooltip');
    });

    it('links a step\'s title, with its row as the target, and keeps the current step marked', function () {
        $html = $this->render('<x-strux::progress-timeline><x-strux::progress-timeline.step status="current" title="Profile Mapping" href="/onboarding/identities" /></x-strux::progress-timeline>');

        expect($html)
            ->toContain('aria-current="step"')
            ->toMatch('#<a href="/onboarding/identities" class="[^"]*after:inset-0[^"]*">Profile Mapping</a>#');
    });

    it('puts a tooltip on a step that says why it can\'t be opened', function () {
        $html = $this->render('<x-strux::progress-timeline><x-strux::progress-timeline.step title="Groups to Manage" tooltip="Complete the earlier steps to unlock this one." /></x-strux::progress-timeline>');

        expect($html)
            ->toContain('x-data="struxTooltip"')
            ->toContain('Complete the earlier steps to unlock this one.')
            ->toContain('data-placement="right"')
            ->not->toContain('<a ');
    });

    it('lets the keyboard reach the tooltip on a step without a link', function () {
        $html = $this->render('<x-strux::progress-timeline><x-strux::progress-timeline.step title="Groups to Manage" tooltip="Complete the earlier steps to unlock this one." /></x-strux::progress-timeline>');

        expect($html)->toMatch('/<p\s+tabindex="0"[^>]*aria-describedby="strux-tooltip-[0-9a-f]+"/');
    });
});

describe('one button size per row', function () {
    it('defines the row sizes in buttons.css, after the size and icon-only rules they override', function () {
        $css = (string) file_get_contents(__DIR__ . '/../resources/css/components/buttons.css');

        expect($css)->toContain(':where([data-button-size="auto"]:has(.btn:not(.btn-sm, .btn-lg))) .btn.btn-sm {')
            ->toContain(':where([data-button-size="auto"]:has(.btn-lg)) .btn:not(.btn-lg) {')
            ->toMatch('/\[data-button-size="sm"\] \.btn \{\s*height: 32px;/')
            ->toMatch('/\[data-button-size="md"\] \.btn \{\s*height: 38px;/')
            ->toMatch('/\[data-button-size="lg"\] \.btn \{\s*height: 44px;/')
            ->and(strpos($css, '/* ----- One size per row'))->toBeGreaterThan(strpos($css, '.btn-icon-only.btn-lg {'));
    });

    it('lets a button group take its largest button\'s size, or the size it is given', function () {
        expect($this->render('<x-strux::button-group><x-strux::button text="Day" /></x-strux::button-group>'))->toContain('data-button-size="auto"')
            ->and($this->render('<x-strux::button-group size="sm"><x-strux::button text="Day" /></x-strux::button-group>'))->toContain('data-button-size="sm"')
            ->and($this->render('<x-strux::button-group size="huge"><x-strux::button text="Day" /></x-strux::button-group>'))->toContain('data-button-size="auto"');
    });

    it('marks the rows Starstrux draws: footers grow to their largest button, a card header is small', function () {
        expect($this->render('<x-strux::card.footer><x-strux::button text="Save" /></x-strux::card.footer>'))->toContain('data-button-size="auto"')
            ->and($this->render('<x-strux::modal.footer><x-strux::button text="Save" /></x-strux::modal.footer>'))->toContain('<footer data-button-size="auto"')
            ->and($this->render('<x-strux::card.action><x-strux::button text="Export" /></x-strux::card.action>'))->toContain('data-slot="card-action" data-button-size="sm"')
            ->and($this->render('<x-strux::card.menu title="Members" />'))->toMatch('/data-card-menu\s+data-button-size="sm"/');
    });

});

describe('soft buttons', function () {
    it('draws a soft button in each tone, and a group keeps it', function (string $tone) {
        expect($this->render('<x-strux::button variant="' . $tone . '-soft" text="State" />'))->toContain('btn btn-' . $tone . '-soft')
            ->and($this->render('<x-strux::button-group><x-strux::button variant="' . $tone . '-soft" text="A" /><x-strux::button text="B" /></x-strux::button-group>'))
            ->toMatch('/btn-' . $tone . '-soft.*btn-' . $tone . '-soft/s');
    })->with(['success', 'warning', 'danger', 'info', 'neutral']);

    it('has a recipe for each tone, light and dark', function () {
        $css = (string) file_get_contents(__DIR__ . '/../resources/css/components/buttons.css');

        foreach (['success', 'warning', 'danger', 'info', 'neutral'] as $tone) {
            expect($css)->toMatch('/\.btn-' . $tone . '-soft \{\s*--btn-soft-fill:/');
        }
        expect($css)->toMatch('/\.dark \.btn-warning-soft \{\s*--btn-soft-fill: color-mix/');
    });
});

describe('one style per button group', function () {
    $buttons = fn (string $html): array => preg_match_all('/<(?:button|a)\b[^>]*\bclass="((?:[^"]*\s)?btn(?:\s[^"]*)?)"/', $html, $m) ? $m[1] : [];

    it('gives every button the first one\'s style when the group sets none', function () use ($buttons) {
        $classes = $buttons($this->render('<x-strux::button-group><x-strux::button variant="secondary" text="Day" /><x-strux::button text="Week" /><x-strux::button variant="danger-outline" text="Month" /></x-strux::button-group>'));

        expect($classes)->toHaveCount(3)->each->toContain('btn-secondary')
            ->and(implode(' ', $classes))->not->toContain('btn-primary')->not->toContain('btn-danger-outline');
    });

    it('gives every button the group\'s variant, a dropdown\'s trigger too, and keeps their sizes and icon tones', function () use ($buttons) {
        $html = $this->render(<<<'BLADE'
            <x-strux::button-group variant="secondary-outline" aria-label="Health">
                <x-strux::button size="sm" variant="secondary" icon="phosphor-warning" tone="warning" aria-label="Needs Attention" />
                <x-strux::dropdown icon="phosphor-dots-three-vertical" label="Health Actions"><x-strux::dropdown.item href="/a">Check Again</x-strux::dropdown.item></x-strux::dropdown>
            </x-strux::button-group>
        BLADE);

        expect($buttons($html))->toHaveCount(2)->each(fn ($c) => $c->toContain('btn-secondary-outline')->toContain('btn-sm'))
            ->and($html)->toContain('aria-label="Health Actions"');
    });

    it('makes the page header\'s group outline, even a filled main action passed to it', function () use ($buttons) {
        $html = $this->render('<x-strux::page-header title="Workspaces" :crumbs="[]"><x-slot:primary><x-strux::button text="New Workspace" /></x-slot:primary><x-slot:menu><x-strux::dropdown.item href="/e">Export CSV</x-strux::dropdown.item></x-slot:menu></x-strux::page-header>');

        expect($buttons($html))->toHaveCount(2)->each->toContain('btn-secondary-outline')
            ->and($html)->not->toContain('btn-primary');
    });

    it('puts a record\'s IDs and state at the right end of the shell\'s bar', function () {
        expect($this->render('<x-strux::page-header title="Nordhavn Shipping" :crumbs="[]" status="warning" status-label="Degraded"><x-slot:ids><x-strux::code-chip value="rswks_01" prefix="id" /></x-slot:ids></x-strux::page-header>'))
            ->toMatch('/<div data-slot="page-header-bar" class="mt-1\.5 [^"]*\bshell:justify-end\b/');
    });
});

describe('the "…" icon', function () {
    $vertical = function (): string {
        $svg = (string) file_get_contents(__DIR__ . '/../vendor/codeat3/blade-phosphor-icons/resources/svg/dots-three-vertical.svg');
        preg_match('/\sd="([^"]+)"/', $svg, $m);

        return $m[1];
    };

    it('is the vertical dots on the page header, a card and a timeline item', function () use ($vertical) {
        $d = $vertical();

        expect($this->render('<x-strux::page-header title="Workspaces" :crumbs="[]"><x-slot:menu><x-strux::dropdown.item href="/a">A</x-strux::dropdown.item></x-slot:menu></x-strux::page-header>'))->toContain($d)
            ->and($this->render('<x-strux::card.menu title="Members" />'))->toContain($d)
            ->and($this->render('<x-strux::activity-timeline.item title="v2.4.1" time="2026-12-19"><x-slot:menu><x-strux::dropdown.item href="/a">A</x-strux::dropdown.item></x-slot:menu></x-strux::activity-timeline.item>'))->toContain($d);
    });
});

describe('card-clipboard', function () {
    $card = '<x-strux::card-clipboard title="Plan a Database Upgrade" group="prompts">Plan an upgrade of nordhavn-prod with the least downtime.</x-strux::card-clipboard>';

    it('is a details card: its title the summary, its text under it with a copy button', function () use ($card) {
        $html = $this->render($card);

        expect($html)->toMatch('/<details\s+x-data="codeBlockCopy"\s+name="prompts"\s+class="group\/clip bg-card[^"]*border-card-line"\s*>/')
            ->toMatch('/<summary class="[^"]*list-none[^"]*">\s*<span class="min-w-0 flex-1">Plan a Database Upgrade<\/span>/')
            ->toMatch('/<p x-ref="body" class="[^"]*whitespace-pre-line wrap-anywhere">Plan an upgrade of nordhavn-prod with the least downtime\.<\/p>/')
            ->toMatch('/<button[^>]*aria-label="Copy prompt: Plan a Database Upgrade"[^>]*x-on:click="copy\(\)"/s')
            ->toMatch('/<span x-show="copied" x-cloak class="[^"]*">Copied<\/span>/');
    });

    it('opens on load when asked, and never cuts its title or text off', function () use ($card) {
        expect($this->render('<x-strux::card-clipboard title="Draft a Status Update" open>Draft it.</x-strux::card-clipboard>'))->toMatch('/<details\s+x-data="codeBlockCopy"\s+open\s/')
            ->and($this->render($card))->not->toContain('truncate')->not->toContain('line-clamp');
    });

    it('takes its copy button\'s name', function () {
        expect($this->render('<x-strux::card-clipboard title="Server URL" copy-label="Copy the server URL">https://mcp.example.com</x-strux::card-clipboard>'))
            ->toContain('aria-label="Copy the server URL"');
    });
});

describe('the page header\'s bookmark', function () {
    it('puts a trailing toggle at the bar\'s right end, after the state', function () {
        $html = $this->render('<x-strux::page-header title="Nordhavn Shipping" :crumbs="[]" status="warning" status-label="Degraded"><x-slot:ids><x-strux::code-chip value="nordhavn-shipping" prefix="slug" /></x-slot:ids><x-slot:trailing><x-strux::page-header.bookmark /></x-slot:trailing></x-strux::page-header>');

        expect($html)->toMatch('/Degraded.*<div data-slot="page-header-trailing" class="flex shrink-0 items-center">.*aria-label="Bookmark Page"/s');
    });

    it('shows the trailing toggle with no other facts, and keeps its name when pressed', function () {
        expect($this->render('<x-strux::page-header title="Overview" :crumbs="[]"><x-slot:trailing><x-strux::page-header.bookmark /></x-slot:trailing></x-strux::page-header>'))
            ->toContain('data-slot="page-header-trailing"')
            ->and($this->render('<x-strux::page-header.bookmark />'))->toMatch('/aria-pressed="false"\s+aria-label="Bookmark Page"/')
            ->and($this->render('<x-strux::page-header.bookmark :active="true" wire:click="toggle" />'))
            ->toMatch('/aria-pressed="true"\s+aria-label="Bookmark Page"\s+class="[^"]*text-accent"\s+wire:click="toggle"/');
    });
});

describe('a form\'s Cancel and Save in the page header', function () {
    it('puts Cancel and a Save that submits the form by id at the title row\'s right, with no empty group', function () {
        $html = $this->render('<x-strux::page-header title="New Workspace" :crumbs="[]" form="new-workspace" submit-text="Create Workspace" cancel-href="/workspaces" submit-target="save" />');

        expect($html)->not->toContain('role="group"')
            ->toMatch('/<div data-slot="page-header-form" data-button-size="md" class="flex shrink-0 items-center gap-2">\s*<a[^>]*href="\/workspaces"[^>]*class="[^"]*\bbtn-secondary\b[^"]*"[^>]*>.*?Cancel.*?<\/a>\s*<button\s+type="submit"\s+class="btn btn-primary" form="new-workspace" wire:target="save"/s');
    });

    it('puts Save last, after the main action and the "…" group', function () {
        $html = $this->render('<x-strux::page-header title="Edit Workspace" :crumbs="[]" form="edit-workspace"><x-slot:menu><x-strux::dropdown.item href="/d">Delete Workspace</x-strux::dropdown.item></x-slot:menu></x-strux::page-header>');

        expect($html)->toMatch('/role="group".*Edit Workspace Actions.*<\/div>\s*<!-- End Button Group -->.*<button\s+type="submit"[^>]*form="edit-workspace"[^>]*>.*Save Changes/s')
            ->not->toContain('>Cancel<');
    });

    it('takes custom buttons in its formActions slot', function () {
        expect($this->render('<x-strux::page-header title="New Workspace" :crumbs="[]"><x-slot:formActions><button id="mine">Draft</button></x-slot:formActions></x-strux::page-header>'))
            ->toMatch('/<div data-slot="page-header-form" data-button-size="md" class="flex shrink-0 items-center gap-2">\s*<button id="mine">Draft<\/button>/');
    });
});

describe('card state', function () {
    it('shows a card\'s state as a small badge at the title row\'s right, before its actions and "…"', function () {
        $html = $this->render('<x-strux::card.menu title="Health" status="warning" status-label="Degraded"><x-slot:actions><x-strux::button size="sm" variant="secondary" icon="phosphor-user-plus" aria-label="Invite" /></x-slot:actions></x-strux::card.menu>');

        expect($html)->toMatch('/data-card-menu[^>]*class="[^"]*\bms-auto flex items-start gap-2\b[^"]*"\s*>\s*<div data-slot="card-badges" class="flex min-h-8 min-w-0 flex-wrap content-center items-center justify-end gap-1 @max-sm\/card-header:max-w-48">.*?Degraded.*?<\/div>\s*(?:<!--[^>]*-->\s*)?<div\s+role="group"/s');
    });

    it('takes the state as a button of the page\'s own, for a wire:click', function () {
        $html = $this->render('<x-strux::card.menu title="Rollout"><x-slot:statusButton><x-strux::button size="sm" variant="info-soft" text="Paused" wire:click="resume" /></x-slot:statusButton></x-strux::card.menu>');

        expect($html)->toMatch('/data-slot="card-badges".*<button[^>]*class="btn btn-info-soft btn-sm"[^>]*wire:click="resume"/s');
    });

    it('adds no badge row without a state or badges, and ignores a state that isn\'t one', function () {
        expect($this->render('<x-strux::card.menu title="Health" />'))->not->toContain('card-badges')->not->toContain('ms-auto flex items-start gap-2')
            ->and($this->render('<x-strux::card.menu title="Health" status="shiny" status-label="Shiny" />'))->not->toContain('Shiny');
    });

    it('leaves the card title a bare heading', function () {
        expect($this->render('<x-strux::card.title>Health</x-strux::card.title>'))->toMatch('/^\s*<h2 data-slot="card-title"\s*>\s*Health\s*<\/h2>\s*$/');
    });
});

describe('form fields in grey', function () {
    it('draws a field\'s floating label, help text and icons in the fields\' grey', function () {
        $input = $this->render('<x-strux::input name="domain" label="Domain" helper-text="Lowercase only." icon="phosphor-globe" />');
        $select = $this->render('<x-strux::select name="station" label="Station" helper-text="Where it runs." :options="[\'a\' => \'A\']" />');
        $textarea = $this->render('<x-strux::textarea name="notes" label="Notes" helper-text="Staff only." />');

        expect($input)->toContain('text-field-subtle')->not->toMatch('/(?<![\w-])text-muted-foreground/')
            ->and($select)->toMatch('/<label[^>]*uppercase[^>]*text-field-subtle/s')->not->toMatch('/<label[^>]*text-primary/s')
            ->and($textarea)->toContain('text-field-subtle')->not->toMatch('/(?<![\w-])text-muted-foreground/');
    });

    it('hides a textarea\'s placeholder under its resting floating label, so the two never overlap', function () {
        $html = $this->render('<x-strux::textarea name="notes" label="Notes" placeholder="Anything the team should know" />');

        expect($html)->toMatch('/<textarea[^>]*class="[^"]*\bplaceholder:text-transparent\b[^"]*\bfocus:placeholder:text-placeholder\b/s')
            ->and($this->render('<x-strux::textarea name="notes" placeholder="Anything" />'))->not->toContain('placeholder:text-transparent');
    });
});
