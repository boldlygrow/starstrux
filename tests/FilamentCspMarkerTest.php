<?php

use BoldlyGrow\Starstrux\Filament\FilamentCsp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request as RequestFacade;

/*
 * `?strux-bundle=full` asks for Livewire's standard bundle. It's honoured only on Livewire's script request: on a page
 * it would switch the page's bundle while its policy stays strict.
 */

function registerFor(string $uri): bool
{
    app()->instance('request', Request::create($uri));
    RequestFacade::clearResolvedInstance('request');
    config(['livewire.csp_safe' => true]);
    FilamentCsp::register();

    return (bool) config('livewire.csp_safe');
}

it('serves the standard bundle when Livewire\'s script request carries the marker', function (string $uri) {
    expect(registerFor($uri))->toBeFalse();
})->with(['/livewire/livewire.js?strux-bundle=full', '/livewire/livewire.min.js?strux-bundle=full', '/livewire-1a2b3c/livewire.js?strux-bundle=full']);

it('ignores the marker on any other request', function (string $uri) {
    expect(registerFor($uri))->toBeTrue();
})->with(['/dashboard?strux-bundle=full', '/livewire/update?strux-bundle=full', '/livewire.json?strux-bundle=full', '/livewire/livewire.js?strux-bundle=csp']);
