<?php

use BoldlyGrow\Starstrux\Identity;
use Illuminate\Auth\GenericUser;
use Illuminate\Database\Eloquent\Model;

/*
 * The layouts don't assume what the app has: favicons are linked only when the files exist, and the colour mode reads
 * the user's `ui_mode` without touching a missing attribute.
 */

class LayoutTestUser extends Model implements \Illuminate\Contracts\Auth\Authenticatable
{
    use \Illuminate\Auth\Authenticatable;

    protected $guarded = [];
}

beforeEach(function () {
    $this->withoutVite();
});

afterEach(function () {
    foreach (['favicon.png', 'favicon.svg', 'apple-touch-icon.png'] as $file) {
        @unlink(public_path($file));
    }
    Model::preventAccessingMissingAttributes(false);
});

describe('colour mode', function () {
    it('is dark for a guest', function () {
        expect(Identity::mode())->toBe('dark');
    });

    it('follows the user\'s ui_mode', function () {
        $this->actingAs((new LayoutTestUser)->forceFill(['id' => 1, 'ui_mode' => 'light']));
        expect(Identity::mode())->toBe('light');

        $this->actingAs((new LayoutTestUser)->forceFill(['id' => 1, 'ui_mode' => 'dark']));
        expect(Identity::mode())->toBe('dark');
    });

    it('is dark for a user without the column, even under strict models', function () {
        Model::preventAccessingMissingAttributes();
        $this->actingAs((new LayoutTestUser)->forceFill(['id' => 1]));

        expect(Identity::mode())->toBe('dark');
    });

    it('reads a non-Eloquent user too', function () {
        $this->actingAs(new GenericUser(['id' => 1, 'ui_mode' => 'light']));

        expect(Identity::mode())->toBe('light');
    });
});

describe('favicons', function () {
    it('links none when the app has none', function () {
        expect(Identity::favicons())->toBe([])
            ->and(Blade::render('<x-strux::layouts.guest><x-slot:head></x-slot:head><x-slot:content>Card</x-slot:content></x-strux::layouts.guest>'))->not->toContain('favicon');
    });

    it('links each file the app has', function () {
        @mkdir(public_path(), 0777, true);
        file_put_contents(public_path('favicon.svg'), '<svg/>');

        $html = Blade::render('<x-strux::layouts.guest><x-slot:head></x-slot:head><x-slot:content>Card</x-slot:content></x-strux::layouts.guest>');

        expect($html)->toContain('<link rel="icon" type="image/svg+xml" href="/favicon.svg">')
            ->not->toContain('/favicon.png')->not->toContain('apple-touch-icon');
    });
});

it('gives the guest layout\'s body a text colour that exists', function () {
    $html = Blade::render('<x-strux::layouts.guest><x-slot:head></x-slot:head><x-slot:content>Card</x-slot:content></x-strux::layouts.guest>');

    expect($html)->toContain('text-default')->not->toContain('text-fg-1');
});
