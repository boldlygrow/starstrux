<?php

namespace BoldlyGrow\Starstrux\Filament;

use Illuminate\Support\Facades\Request;
use Livewire\Mechanisms\FrontendAssets\FrontendAssets;

/**
 * Relaxed CSP wherever Filament runs.
 *
 * Apps on this design system run Livewire's CSP-safe bundle (`livewire.csp_safe`
 * = true), whose Alpine evaluator rejects arrow functions, `async`, object
 * shorthand and globals such as `JSON`. Filament 5 uses all of them in its
 * markup and in the Alpine expressions its PHP classes generate, so under the
 * CSP-safe bundle its tables, filters, selects and actions fail to start.
 *
 * Decision (2026-10): don't fight it. On any request where a Filament Livewire
 * component mounts, this class:
 *   1. switches Livewire to the standard bundle for that page — it points the
 *      script tag at Livewire's own script route with `?strux-bundle=full`, and
 *      serves the standard file when that marker comes back; and
 *   2. records that the request is relaxed, so {@see FilamentCspPreset} adds
 *      `'unsafe-eval'` to `script-src` for that response only.
 * Every other page keeps the CSP-safe bundle and the strict policy.
 *
 * Lazy-mounted Filament components (Livewire `lazy`) mount on a later request,
 * after the page's script tag is out. For those pages call
 * `FilamentCsp::relax()` in the controller, or add the `strux.filament-csp`
 * route middleware.
 */
class FilamentCsp
{
    public const QUERY_MARKER = 'strux-bundle';

    protected static bool $relaxed = false;

    /** Filament contracts whose components need the standard Alpine bundle. */
    protected const FILAMENT_CONTRACTS = [
        'Filament\Tables\Contracts\HasTable',
        'Filament\Schemas\Contracts\HasSchemas',
        'Filament\Actions\Contracts\HasActions',
        'Filament\Forms\Contracts\HasForms',
    ];

    public static function register(): void
    {
        if (! class_exists(\Livewire\Livewire::class)) {
            return;
        }

        // The script request that carries our marker gets the standard file.
        // Runs at boot, before Livewire's script route decides which file to
        // serve from `livewire.csp_safe`. Only on that request: on a page, the
        // marker would switch the page to the standard bundle while its policy
        // stays strict, so a crafted link could stop the page's scripts.
        if (Request::query(static::QUERY_MARKER) === 'full' && static::isScriptRequest()) {
            config(['livewire.csp_safe' => false]);
        }

        \Livewire\on('mount', function ($component) {
            foreach (static::FILAMENT_CONTRACTS as $contract) {
                if (interface_exists($contract) && $component instanceof $contract) {
                    static::relax();

                    return;
                }
            }
        });
    }

    /** Use the standard bundle and relaxed policy for the current request. */
    public static function relax(): void
    {
        if (static::$relaxed || ! config('livewire.csp_safe')) {
            static::$relaxed = true;

            return;
        }

        static::$relaxed = true;

        $route = app(FrontendAssets::class)->javaScriptRoute;

        if ($route && ! config('livewire.asset_url')) {
            config([
                'livewire.csp_safe' => false,
                'livewire.asset_url' => url($route->uri) . '?' . static::QUERY_MARKER . '=full',
            ]);
        }
    }

    /** Whether this request is for Livewire's JavaScript file ({prefix}/livewire.js or livewire.min.js). */
    protected static function isScriptRequest(): bool
    {
        return (bool) preg_match('~/livewire(\.min)?\.js$~', '/' . ltrim(Request::path(), '/'));
    }

    public static function isRelaxed(): bool
    {
        return static::$relaxed;
    }

    /** For long-running workers (Octane) and tests. */
    public static function reset(): void
    {
        static::$relaxed = false;
    }
}
