<?php

namespace BoldlyGrow\Starstrux\Filament;

use Closure;
use Illuminate\Http\Request;

/**
 * Route middleware (`strux.filament-csp`) for pages whose Filament components
 * mount lazily, after the page's Livewire script tag has rendered. Forces the
 * standard bundle and relaxed policy for the whole request.
 */
class RelaxCspForFilament
{
    public function handle(Request $request, Closure $next)
    {
        FilamentCsp::relax();

        return $next($request);
    }
}
