<?php

namespace BoldlyGrow\Starstrux\Filament;

use Spatie\Csp\Directive;
use Spatie\Csp\Keyword;
use Spatie\Csp\Policy;
use Spatie\Csp\Preset;

/**
 * spatie/laravel-csp preset: adds `'unsafe-eval'` to `script-src` on responses
 * where Filament ran ({@see FilamentCsp}), because the standard Alpine bundle
 * evaluates expressions with `new Function`. Other responses are untouched.
 *
 * Add it to the app's `config/csp.php` presets. The policy is built after the
 * response renders, so the flag is set by then.
 */
class FilamentCspPreset implements Preset
{
    public function configure(Policy $policy): void
    {
        if (FilamentCsp::isRelaxed()) {
            $policy->add(Directive::SCRIPT, Keyword::UNSAFE_EVAL);
        }
    }
}
