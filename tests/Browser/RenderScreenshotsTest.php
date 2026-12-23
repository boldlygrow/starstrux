<?php

/*
 * Renders the documentation's screenshots as pages, for bin/docs-screenshots.mjs to capture: one page per component
 * page in docs/components/, from the examples in the component's docblock (parsed by bin/docs-components, as the
 * reference is), and one per page in tests/Browser/screenshots/pages/. tests/Browser/screenshots/config.php says
 * which examples, at what width, in what pose, and which components draw nothing. It writes
 * tests/Browser/build/screenshots/<name>.html and manifest.json. It runs only when asked (`npm run docs:screenshots`
 * sets STRUX_SCREENSHOTS_BUILD); in `composer test` it's skipped.
 */

use BoldlyGrow\Starstrux\Filament\RecordActions;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Tables\TableComponent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\HtmlString;
use Illuminate\Support\ViewErrorBag;
use Livewire\Livewire;
use Symfony\Component\Routing\Exception\RouteNotFoundException;

/** Every named route resolves: the examples link to routes an app has (route('users.show', $user)) and this one hasn't. */
class ScreenshotUrlGenerator extends UrlGenerator
{
    public function route($name, $parameters = [], $absolute = true)
    {
        try {
            return parent::route($name, $parameters, $absolute);
        } catch (RouteNotFoundException) {
            return '/' . str_replace('.', '/', $name);
        }
    }
}

/** Redshirt Systems' directory, for the pages' Filament table. */
class ScreenshotDirectoryUser extends Model
{
    protected $table = 'screenshot_directory_users';

    protected $guarded = [];

    protected $casts = ['last_seen_at' => 'datetime'];
}

/** The Users list's table, as an app builds it with Starstrux's Filament helpers. */
class ScreenshotDirectoryUsersTable extends TableComponent
{
    public function table(Table $table): Table
    {
        return $table
            ->query(ScreenshotDirectoryUser::query())
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')->description(fn (ScreenshotDirectoryUser $user) => $user->email)->searchable()->sortable(),
                TextColumn::make('department')->sortable(),
                TextColumn::make('source')->badge()->color('gray'),
                TextColumn::make('status')->badge()->color(fn (string $state) => match ($state) {
                    'Active' => 'success',
                    'Suspended' => 'danger',
                    default => 'warning',
                }),
                TextColumn::make('last_seen_at')->label('Last Sign-in')->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('department')->options(['Engineering' => 'Engineering', 'Finance' => 'Finance', 'People' => 'People', 'Sales' => 'Sales']),
            ])
            ->recordActions(RecordActions::menu([
                Action::make('view')->label('View User')->url(fn (ScreenshotDirectoryUser $user) => '/directory/users/' . $user->id),
                Action::make('suspend')->label('Suspend')->color('danger'),
            ]));
    }

    public function render(): string
    {
        return '<div>{{ $this->table }}</div>';
    }
}

it('renders the screenshot pages', function () {
    if (! getenv('STRUX_SCREENSHOTS_BUILD')) {
        $this->markTestSkipped('Set STRUX_SCREENSHOTS_BUILD=1 (npm run docs:screenshots) to render the screenshot pages.');
    }

    $root = dirname(__DIR__, 2);
    $here = __DIR__ . '/screenshots';
    $config = require "$here/config.php";
    $out = __DIR__ . '/build/screenshots';
    @mkdir($out, 0777, true);
    $only = array_filter(explode(',', (string) getenv('STRUX_SCREENSHOTS_ONLY')));

    // As an app: its name, the docs site's accent, no Vite, an empty error bag, the app's own components, and one
    // fixed moment, so "2 hours ago" reads the same on every run.
    config([
        'app.name' => 'Redshirt Systems',
        'starstrux.name' => 'Redshirt Systems',
        'starstrux.theme.accent' => $config['accent'],
        'starstrux.footer.owner' => 'Redshirt Systems',
        'starstrux.footer.links' => [
            'website' => 'https://redshirt.example',
            'terms' => 'https://redshirt.example/terms',
            'privacy' => 'https://redshirt.example/privacy',
            'docs' => 'https://docs.redshirt.example',
            'help' => 'https://help.redshirt.example',
        ],
    ]);
    $this->withoutVite();
    // The flag and vendor-logo icon sets, which apps install with the package and the test case doesn't boot.
    app()->register(\OutheBox\BladeFlags\BladeFlagsServiceProvider::class);
    app()->register(\BladeUI\SelfhstIcons\BladeSelfhstIconsServiceProvider::class);
    View::share('errors', new ViewErrorBag);
    Blade::anonymousComponentPath("$here/components");
    app()->instance('url', new ScreenshotUrlGenerator(app('router')->getRoutes(), app('request'), config('app.asset_url')));
    Carbon::setTestNow('2026-12-19 09:30:00 UTC');
    mt_srand(42);

    if (! defined('DOCS_COMPONENTS_LIBRARY')) {
        define('DOCS_COMPONENTS_LIBRARY', true);
    }
    require_once "$root/bin/docs-components";
    $reference = new ComponentReference($root);
    $reference->build();

    $manifest = [];
    $failed = [];
    $render = function (string $name, array $shot, Closure $blade, string $target) use (&$manifest, &$failed, $out) {
        try {
            $manifest[] = strux_screenshot($name, $shot, $blade(), $out, $target);
        } catch (Throwable $e) {
            $failed[] = "$name: " . preg_replace('/\s+/', ' ', $e->getMessage());
        }
    };
    foreach ($reference->pages as $slug => $page) {
        $shot = $config['components'][$slug] ?? [];
        if (($only !== [] && ! in_array($slug, $only, true)) || isset($shot['skip'])) {
            continue;
        }
        $render($slug, $shot, fn () => strux_screenshot_blade($reference, $page, $shot, $here), "docs/images/components/$slug");
    }
    foreach ($config['pages'] as $name => $shot) {
        if (($only !== [] || ! getenv('STRUX_SCREENSHOTS_PAGES')) && ! in_array($name, $only, true)) {
            continue;
        }
        $render($name, $shot, fn () => (string) file_get_contents("$here/pages/$name.blade.php"), $shot['out']);
    }

    file_put_contents("$out/manifest.json", json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    expect($failed)->toBe([], "These screenshots didn't render; fix them in tests/Browser/screenshots/config.php.")
        ->and($manifest)->not->toBeEmpty();
});

/** The Blade for a component page's screenshot: its setup, then the examples the config names, or its own Blade. */
function strux_screenshot_blade(ComponentReference $reference, array $page, array $shot, string $here): string
{
    $setup = $shot['setup'] ?? '';
    if (isset($shot['file'])) {
        return $setup . file_get_contents("$here/{$shot['file']}");
    }
    if (isset($shot['blade'])) {
        return $setup . $shot['blade'];
    }

    $lines = [];
    foreach ($page['main']['sections'] ?? [] as $section) {
        if ($section['key'] === 'examples') {
            $lines = $section['lines'];
        }
    }
    $examples = array_values(array_filter($reference->examples($lines), fn ($e) => trimBlank($e['code']) !== []));
    if ($examples === []) {
        throw new RuntimeException('no examples in its docblock: give it `blade` or `skip`');
    }

    $blade = $setup;
    $class = $shot['class'] ?? '';
    foreach ($shot['examples'] ?? [0] as $index) {
        if (! isset($examples[$index])) {
            throw new RuntimeException("no example $index");
        }
        // A `// note` line reads as a comment in the docs' code, and as text in Blade: drop it.
        $code = preg_replace('#^\s*//.*\n?#m', '', implode("\n", trimBlank($examples[$index]['code'])));
        $blade .= "<div data-shot-example class=\"$class\">\n$code\n</div>\n";
    }

    return $blade;
}

/** Renders one screenshot's page to $out/$name.html, and returns its line in the manifest. */
function strux_screenshot(string $name, array $shot, string $blade, string $out, string $target): array
{
    $html = Blade::render($blade, strux_screenshot_data());
    $width = $shot['width'] ?? 640;
    $full = (bool) ($shot['full'] ?? false);
    file_put_contents("$out/$name.html", strux_screenshot_page($name, $html, $width, $full, $shot['layout'] ?? 'column'));

    return [
        'name' => $name,
        'page' => "tests/Browser/build/screenshots/$name.html",
        'out' => $target,
        'viewport' => $shot['viewport'] ?? [max(1280, $width + 48), 800],
        'full' => $full,
        'pose' => $shot['pose'] ?? [],
        'crop' => $shot['crop'] ?? null,
        'split' => (bool) ($shot['split'] ?? false),
    ];
}

/**
 * The variables the examples use, as an app's controller would pass them: Redshirt Systems' people, teams and
 * records. A screenshot's `setup` can override any of them.
 */
function strux_screenshot_data(): array
{
    $person = fn (int $id, string $name, string $email, string $photo) => (object) [
        'id' => $id,
        'name' => $name,
        'email' => $email,
        'avatar_url' => "/img/people/$photo.jpg",
        'avatar' => null,
        'role' => 'admin',
        'timezone' => 'Europe/London',
        'country_code' => 'gb',
    ];
    $dana = $person(1, 'Dana Ruiz', 'dana.ruiz@redshirt.example', 'dana');
    $people = [
        $dana,
        $person(2, 'Priya Natarajan', 'priya@redshirt.example', 'priya'),
        $person(3, 'Ravi Menon', 'ravi@redshirt.example', 'ravi'),
        $person(4, 'Mei Tanaka', 'mei@redshirt.example', 'mei'),
        $person(5, 'Costa Quinn', 'costa@redshirt.example', 'costa-quinn'),
        $person(6, 'Anna Richter', 'anna@redshirt.example', 'anna-richter'),
    ];

    $feedback = collect([
        ['Priya Natarajan', 'priya@northwind.example', 'Faster group sync', 'Group changes in Okta take a few minutes to show. Could they arrive within the minute?', '2026-12-18'],
        ['Ravi Menon', 'ravi@globex.example', 'Export to CSV', 'We report on joiners every month and copy the table by hand today.', '2026-12-17'],
        ['Mei Tanaka', 'mei@initech.example', 'Dark mode is lovely', 'The new dark mode is much easier on the eyes on night shifts.', '2026-12-15'],
    ])->map(fn ($row, $i) => (object) [
        'id' => 101 + $i,
        'customer' => (object) ['name' => $row[0], 'email' => $row[1]],
        'title' => $row[2],
        'body' => $row[3],
        'created_at' => Carbon::parse($row[4] . ' 10:00:00'),
    ]);

    return [
        'user' => $dana,
        'customer' => $dana,
        'row' => $dana,
        'members' => array_map(fn ($p) => ['src' => null, 'alt' => $p->name, 'initials' => implode('', array_map(fn ($w) => $w[0], explode(' ', $p->name)))], $people),
        'users' => new LengthAwarePaginator(collect($people), 248, 25, 3, ['path' => '/users']),
        'feedback' => new LengthAwarePaginator($feedback, 3, 25, 1, ['path' => '/feedback']),
        'statuses' => ['published'],
        'comment' => (object) ['created_at' => Carbon::parse('2026-12-19 08:12:00')],
        'state' => new class {
            public function getColor(): string
            {
                return 'warning';
            }

            public function getLabel(): string
            {
                return 'Syncing';
            }
        },
        'on' => true,
        'allOn' => false,
        'anyOn' => true,
        'installScript' => "curl -fsSL https://get.redshirt.example/agent.sh | sh\nredshirt-agent connect --workspace rswks_01ma3ggrt9mhsb2wfzz5dhvtyb",
        'group' => (object) ['id' => 'rsgrp_01jx4w0d8c2pd6s3n7kq5vbz1e', 'vendor_id' => '00g9x2k4m7p1q8r5s3t6'],
        'regions' => ['us' => 'United States', 'eu' => 'European Union', 'uk' => 'United Kingdom'],
        'roles' => ['admin' => 'Admin', 'member' => 'Member', 'viewer' => 'Viewer'],
        'plans' => ['team' => 'Team', 'business' => 'Business', 'enterprise' => 'Enterprise'],
        'countries' => ['gb' => 'United Kingdom', 'ie' => 'Ireland', 'us' => 'United States', 'ca' => 'Canada', 'de' => 'Germany'],
        'timezones' => ['Europe/London' => 'Europe/London', 'Europe/Dublin' => 'Europe/Dublin', 'America/New_York' => 'America/New_York'],
        'projects' => [(object) ['id' => 1, 'name' => 'Okta Rollout'], (object) ['id' => 2, 'name' => 'Access Review Q1']],
        'results' => [(object) ['id' => 1, 'name' => 'Billing'], (object) ['id' => 2, 'name' => 'Billing Operations']],
        'record' => (object) ['summary' => 'Synced from Okta every 15 minutes. Last change by Dana Ruiz.'],
        'columns' => [['key' => 'todo', 'title' => 'To Do', 'count' => 3], ['key' => 'doing', 'title' => 'In Progress', 'count' => 2], ['key' => 'done', 'title' => 'Done', 'count' => 4]],
        'exception' => null,
        'page' => 3,
        'pages' => 10,
        'usersTable' => strux_screenshot_users_table(...),
    ];
}

/** The Users list's Filament table, rendered once, over Redshirt's directory in an in-memory SQLite table. */
function strux_screenshot_users_table(): HtmlString
{
    static $html = null;
    if ($html !== null) {
        return $html;
    }

    config(['database.default' => 'screenshots', 'database.connections.screenshots' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']]);
    Schema::create('screenshot_directory_users', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email');
        $table->string('department');
        $table->string('source');
        $table->string('status');
        $table->timestamp('last_seen_at')->nullable();
        $table->timestamps();
    });
    $people = [
        ['Dana Ruiz', 'Engineering', 'Okta', 'Active', '2026-12-19 07:12'],
        ['Priya Natarajan', 'Engineering', 'Okta', 'Active', '2026-12-19 08:41'],
        ['Ravi Menon', 'Finance', 'Workday', 'Active', '2026-12-18 16:05'],
        ['Mei Tanaka', 'People', 'Workday', 'Joining', null],
        ['Costa Quinn', 'Sales', 'Okta', 'Active', '2026-12-17 11:30'],
        ['Anna Richter', 'Finance', 'Okta', 'Suspended', '2026-11-02 09:15'],
        ['Jonah Abara', 'Engineering', 'Okta', 'Active', '2026-12-19 09:02'],
        ['Lucia Ferreira', 'Sales', 'Workday', 'Active', '2026-12-16 14:48'],
        ['Samir Haddad', 'People', 'Okta', 'Active', '2026-12-18 10:20'],
        ['Hana Kowalski', 'Engineering', 'Okta', 'Active', '2026-12-19 06:55'],
    ];
    foreach ($people as [$name, $department, $source, $status, $seen]) {
        ScreenshotDirectoryUser::create([
            'name' => $name,
            'email' => strtolower(str_replace(' ', '.', $name)) . '@redshirt.example',
            'department' => $department,
            'source' => $source,
            'status' => $status,
            'last_seen_at' => $seen,
        ]);
    }

    return $html = new HtmlString(Livewire::test(ScreenshotDirectoryUsersTable::class)->html());
}

/**
 * One screenshot as a page: Starstrux's CSS with Filament's under it, the fonts an app loads, the accent, and Livewire's
 * CSP build of Alpine. A whole document (a layout) keeps its own body; a fragment sits in #shot, a frame $width wide on
 * the docs page's own background, white in light mode and the ink-950 page in dark.
 */
function strux_screenshot_page(string $name, string $html, int $width, bool $full, string $layout): string
{
    $head = '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'
        . '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400..700&family=Geist:wght@600..700&family=Red+Hat+Mono:wght@400..600&display=block">'
        . '<link rel="stylesheet" href="app.css">'
        . '<style nonce="test-nonce">html:not(.dark) body[data-shot] { background: var(--bg-base); } html.dark body[data-shot] { background: var(--bg-subtle); }</style>'
        . Blade::render('<x-strux::theme.style />')
        // Chart.js, which an app provides: <x-strux::chart> asks for it.
        . '<script nonce="test-nonce">window.struxChartJs = () => import("https://cdn.jsdelivr.net/npm/chart.js@4.5.1/auto/+esm").then((m) => m.Chart);</script>';
    // A page with a Filament component gets what an app's Filament page gets: Filament's Alpine components, and
    // Livewire's full build in place of the CSP build (BoldlyGrow\Starstrux\Filament\FilamentCsp).
    $filament = (bool) preg_match('/x-data="\s*(filament|notificationsComponent)/', $html);
    $livewire = '<script src="/resources/stubs/resources/js/csp-nonce.js"></script>';
    if ($filament) {
        foreach (['support', 'actions', 'forms', 'schemas', 'tables', 'notifications'] as $package) {
            $livewire .= "<script src=\"/vendor/filament/$package/dist/index.js\"></script>";
        }
    }
    $livewire .= '<script src="/vendor/livewire/livewire/dist/' . ($filament ? 'livewire.min.js' : 'livewire.csp.min.js')
        . '" data-csrf="test" data-update-uri="/livewire/update" data-navigate-once="true"></script>';

    // The test app has no Google Fonts directive and no published Livewire assets: drop the one, point at the other.
    $html = preg_replace('/@googlefonts\((?:[^()]|\([^()]*\))*\)/', '', $html);
    $html = preg_replace('#<script[^>]*src="[^"]*livewire[^"]*\.js[^"]*"[^>]*></script>#', '', $html);

    if (str_contains($html, '<html')) {
        $html = preg_replace('/<head>/', '<head>' . $head, $html, 1);

        return preg_replace('#</body>#', $livewire . '</body>', $html, 1);
    }

    $stack = $layout === 'row' ? 'flex flex-wrap items-start gap-8' : 'flex flex-col gap-8';
    $frame = $full
        ? '<div id="shot" class="p-6">' . $html . '</div>'
        : '<main class="p-6"><div id="shot" class="' . $stack . '" style="width: ' . $width . 'px">' . $html . '</div></main>';

    return '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8">' . $head
        . '<title>' . e($name) . '</title></head>'
        . '<body data-shot class="text-default text-base">' . $frame . $livewire . '</body></html>';
}
