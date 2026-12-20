<?php

namespace BoldlyGrow\Starstrux\Tests;

use Illuminate\Support\Facades\Blade;
use Orchestra\Testbench\TestCase as Base;

/**
 * Boots Starstrux the way an app does: Filament's standalone packages, Livewire in CSP-safe mode, the icon sets and the
 * package's own provider, with the CSP nonce directive the apps get from spatie/laravel-csp.
 */
abstract class TestCase extends Base
{
    protected function getPackageProviders($app): array
    {
        $filament = array_filter([
            'Filament\\Support\\SupportServiceProvider',
            'Filament\\Actions\\ActionsServiceProvider',
            'Filament\\Forms\\FormsServiceProvider',
            'Filament\\Infolists\\InfolistsServiceProvider',
            'Filament\\Notifications\\NotificationsServiceProvider',
            'Filament\\Schemas\\SchemasServiceProvider',
            'Filament\\Tables\\TablesServiceProvider',
        ], 'class_exists');

        return [
            ...$filament,
            \Livewire\LivewireServiceProvider::class,
            \BladeUI\Icons\BladeIconsServiceProvider::class,
            \Codeat3\BladePhosphorIcons\BladePhosphorIconsServiceProvider::class,
            \BoldlyGrow\Starstrux\StarstruxServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:' . base64_encode(random_bytes(32)));
        $app['config']->set('livewire.csp_safe', true);
    }

    protected function setUp(): void
    {
        parent::setUp();
        Blade::directive('cspNonce', fn () => 'nonce="test-nonce"');
    }

    protected function render(string $blade, array $data = []): string
    {
        return Blade::render($blade, $data);
    }
}
