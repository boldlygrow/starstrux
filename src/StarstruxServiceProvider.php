<?php

namespace BoldlyGrow\Starstrux;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class StarstruxServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // The app's name, artwork and links for the layouts (see Identity).
        $this->mergeConfigFrom(__DIR__ . '/../config/starstrux.php', 'starstrux');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([Console\ThemeCommand::class]);
        }

        $this->publishes([
            __DIR__ . '/../config/starstrux.php' => config_path('starstrux.php'),
        ], 'strux-config');

        // Filament needs Alpine's standard evaluator; relax CSP on the pages
        // where it runs (see Filament\FilamentCsp for the why and the how).
        \BoldlyGrow\Starstrux\Filament\FilamentCsp::register();
        $this->app['router']->aliasMiddleware('strux.filament-csp', \BoldlyGrow\Starstrux\Filament\RelaxCspForFilament::class);

        // Filament's own labels, headings and tooltips in Title Case ("Apply Filters", "Add Rule"), per the UI copy
        // standard. Laravel merges resources/lang/vendor/{namespace}/{locale}/{group}.php from every loader path over
        // the package's strings, so only the changed keys ship here. Regenerate with
        // scripts/titlecase-filament-lang.php after a Filament upgrade.
        $this->callAfterResolving('translation.loader', function ($loader): void {
            if ($loader instanceof \Illuminate\Translation\FileLoader) {
                $loader->addPath(__DIR__ . '/../resources/lang');
            }
        });

        // Filament overrides: our versions of Filament's table views come first
        // (resources/views/vendor/filament-tables, each change marked "STRUX:"),
        // and Table::columnSearches() switches the column-search row per table.
        $this->callAfterResolving('view', function ($view) {
            $view->prependNamespace('filament-tables', __DIR__ . '/../resources/views/vendor/filament-tables');
        });

        if (class_exists(\Filament\Tables\Table::class)) {
            \Filament\Tables\Table::macro('columnSearches', function (bool $condition = true) {
                /** @var \Filament\Tables\Table $this */
                return $this->extraAttributes(['data-strux-column-search' => $condition ? 'on' : 'off'], merge: true);
            });

            // A page that is only a table has no <x-strux::page-header>, so the
            // table's heading is the page's title and must be its <h1>
            // (axe page-has-heading-one). Table::pageTitle() says so: the
            // heading becomes an <h1> and the headings inside the table (empty
            // state, filter and column-manager modals) move down with it.
            // pageTitle(false) keeps Filament's default <h2>, for a table under
            // a page header. Same as ->rootHeadingLevel(1), by intent.
            \Filament\Tables\Table::macro('pageTitle', function (bool $condition = true) {
                /** @var \Filament\Tables\Table $this */
                return $this->rootHeadingLevel($condition ? 1 : 2);
            });

            // Tables have no vertical cell lines by default; Table::verticalLines()
            // turns them on for one table (false forces them off if the skin's
            // default ever changes). Read by components/filament.css.
            \Filament\Tables\Table::macro('verticalLines', function (bool $condition = true) {
                /** @var \Filament\Tables\Table $this */
                return $this->extraAttributes(['data-strux-vertical-lines' => $condition ? 'on' : 'off'], merge: true);
            });

            // Filament's own chrome icons (Heroicons) → Phosphor, the design
            // system's icon family. See Filament\Icons.
            \BoldlyGrow\Starstrux\Filament\Icons::register();

            // Every table's column manager lists columns three across, in a
            // panel sized for it. A table's own ->columnManagerColumns() /
            // ->columnManagerWidth() still wins (it runs after this).
            \Filament\Tables\Table::configureUsing(function (\Filament\Tables\Table $table): void {
                $table
                    ->columnManagerColumns(3)
                    ->columnManagerWidth(\Filament\Support\Enums\Width::TwoExtraLarge);
            });

            // Every select filter, ternaries included, is Filament's own select,
            // the one a multiple or searchable filter already gets: a filter
            // panel showed native <select>s ("-") next to them ("All"), and the
            // two looked and behaved differently. A table's own ->native() still
            // wins. Ternaries say "All" for "no choice", like every other filter.
            \Filament\Tables\Filters\SelectFilter::configureUsing(function (\Filament\Tables\Filters\SelectFilter $filter): void {
                $filter->native(false);
            });
            \Filament\Tables\Filters\TernaryFilter::configureUsing(function (\Filament\Tables\Filters\TernaryFilter $filter): void {
                $filter->placeholder(__('filament-tables::table.filters.select.placeholder'));
            });
        }

        // Register anonymous Blade components under the 'strux' namespace
        // Usage: <x-strux::button>, <x-strux::table.row>, etc.
        Blade::anonymousComponentPath(__DIR__ . '/../resources/views/components', 'strux');

        // Register class-based Blade components under the same 'strux' namespace.
        // A class at src/View/Components/NavBreadcrumbSelector.php resolves as
        // <x-strux::nav-breadcrumb-selector>. Laravel checks for a matching class
        // first, then falls back to the anonymous component path above — so the
        // two registrations coexist under one alias.
        Blade::componentNamespace('BoldlyGrow\\Starstrux\\View\\Components', 'strux');

        // Publish the frontend entry-point stubs. The package OWNS these files
        // for internal apps — running `vendor:publish --tag=strux-starter --force`
        // overwrites them with the canonical version. Drift is caught at Git
        // review. Stubs include the CSP-safe JS bootstrap, the
        // standard Vite config, and the Livewire config that enables the
        // CSP-safe bundle (csp_safe = true). Not package.json: the app owns its
        // dependencies (docs/installation.mdx lists the two Starstrux adds).
        $this->publishes([
            __DIR__ . '/../resources/stubs/vite.config.js'        => base_path('vite.config.js'),
            __DIR__ . '/../resources/stubs/config/livewire.php'   => config_path('livewire.php'),
            __DIR__ . '/../resources/stubs/resources/css/app.css' => resource_path('css/app.css'),
            __DIR__ . '/../resources/stubs/resources/js/app.js'   => resource_path('js/app.js'),
            __DIR__ . '/../resources/stubs/resources/js/csp-nonce.js' => resource_path('js/csp-nonce.js'),
        ], 'strux-starter');

        // Allow consuming apps to publish the page templates
        $this->publishes([
            __DIR__ . '/../page-templates' => resource_path('views/page-templates'),
        ], 'strux-templates');
    }
}
