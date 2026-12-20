<?php

namespace BoldlyGrow\Starstrux\Theme;

use InvalidArgumentException;
use Throwable;

/**
 * The colours a request wears: the publisher's theme from config/starstrux.php, with the current organization's
 * override on top
 *
 * The publisher (the app's deployment) sets `theme.accent` and `theme.brand`. An organization
 * in `organizations` can set either for its tenant workspaces; what it leaves out comes from the publisher, and what
 * neither sets comes from the compiled theme. The app names the current organization per request, usually in
 * middleware: `config(['starstrux.organization' => $organization->slug])`. css() turns the result into CSS variables
 * that <x-strux::theme.style> prints after the app's stylesheet, so nothing is rebuilt per organization.
 *
 * The accent is a library name (self::LIBRARY) or a hex colour, from which Ramp builds the 13 steps. The brand is the
 * logo colour: a hex, used as given, or a library name. Brand text uses two steps generated from it, so it stays
 * readable whatever colour the logo is.
 */
final class Branding
{
    /**
     * Named accents, like Tailwind's palette: pink, red, orange, green, teal, blue, violet, purple and gray, picked by
     * name (config/starstrux.php `theme.accent`, per publisher or organization). Chosen from rendered rounds, and
     * placed beside the status colours rather than on them: red at 10 (crimson, beside danger's rose at 18 and red at
     * 27), orange at 41 (between danger's red and warning's amber at 58), green at 153 (beside success at 168), blue
     * at 242 (beside info at 257). Each is Ramp::blend at its OKLCH hue, at Ramp::LIGHT_STRENGTH in light mode and
     * Ramp::DARK_STRENGTH in dark mode, so it's as strong as its hue allows, a little calmer in dark mode.
     *
     *   hue      the OKLCH hue
     *   darker   light mode's steps from 400 down, that many steps darker: the red, so it reads red, not pink
     *   neutral  the gray: a charcoal in light mode (Ramp::grey), and in dark mode light fills with dark text and marks
     *            on them (self::GRAY_DARK)
     *
     * `nebula` is the default theme's accent, as themes/starstrux.css compiles it.
     *
     * @var array<string, array{hue?: int, darker?: int, neutral?: bool}|null>
     */
    public const LIBRARY = [
        'nebula' => null,
        'pink' => ['hue' => 342],
        'red' => ['hue' => 10, 'darker' => 2],
        'orange' => ['hue' => 41],
        'green' => ['hue' => 153],
        'teal' => ['hue' => 197],
        'blue' => ['hue' => 242],
        'violet' => ['hue' => 289],
        'purple' => ['hue' => 307],
        'gray' => ['neutral' => true],
    ];

    /**
     * Names from before the set, at their old Tailwind hue and chroma, in both modes. Each still works, and
     * `php artisan strux:theme` names the colour that replaces it.
     *
     * @var array<string, array{float, float, string}> name => [OKLCH hue, chroma, replacement]
     */
    public const DEPRECATED = [
        'fuchsia' => [322.896, 0.293, 'pink'],
        'indigo' => [276.966, 0.262, 'violet'],
        'cyan' => [221.723, 0.126, 'teal or blue'],
    ];

    /** The gray's light mode: Ramp::grey at this factor, a charcoal (#343434 at the 600 step) */
    private const GRAY_LIGHT = 0.22;

    /**
     * The gray's dark mode, step => OKLCH lightness: light fills (the primary button near white), light text, and 950
     * dark for the text and marks on them (--text-on-accent and the --on-accent-* marks)
     */
    private const GRAY_DARK = [
        50 => 0.25, 100 => 0.29, 200 => 0.35, 300 => 0.55, 400 => 0.97, 450 => 0.985, 500 => 0.99, 550 => 0.985,
        600 => 0.965, 700 => 0.93, 800 => 0.85, 900 => 0.70, 950 => 0.18,
    ];

    /**
     * This request's settings: `accent` and `brand`, each null where the compiled theme applies
     *
     * @return array{accent: ?string, brand: ?string}
     */
    public static function settings(): array
    {
        $publisher = (array) config('starstrux.theme', []);
        $organization = (array) (self::organization()['theme'] ?? []);

        return [
            'accent' => self::filled($organization['accent'] ?? null) ?? self::filled($publisher['accent'] ?? null),
            'brand' => self::filled($organization['brand'] ?? null) ?? self::filled($publisher['brand'] ?? null),
        ];
    }

    /**
     * The current organization's entry in `organizations`, if the app named one that's there
     *
     * @return array<string, mixed>|null
     */
    public static function organization(): ?array
    {
        $key = config('starstrux.organization');
        if (! is_string($key) && ! is_int($key)) {
            return null;
        }
        $entry = ((array) config('starstrux.organizations', []))[$key] ?? null;

        return is_array($entry) ? $entry : null;
    }

    /**
     * The 13 accent steps for a setting, step => OKLCH
     *
     * @return array<int, array{float, float, float}>
     *
     * @throws InvalidArgumentException for a name that isn't in the library, or a malformed hex
     */
    public static function accentRamp(string $accent): array
    {
        $accent = trim($accent);
        if (str_starts_with($accent, '#')) {
            return Ramp::fromHex($accent);
        }
        if (array_key_exists($accent, self::DEPRECATED)) {
            [$hue, $chroma] = self::DEPRECATED[$accent];

            return Ramp::atHue($hue, $chroma / Ramp::DEFAULT[600][1]);
        }
        $entry = self::entry($accent);

        return match (true) {
            $entry === null => Ramp::DEFAULT,
            isset($entry['neutral']) => Ramp::grey(self::GRAY_LIGHT),
            default => Ramp::blend($entry['hue'], Ramp::LIGHT_STRENGTH, $entry['darker'] ?? 0),
        };
    }

    /**
     * A named accent's dark-mode steps, step => OKLCH, or null where the light-mode steps serve both modes (a hex, the
     * default, a deprecated name)
     *
     * @return array<int, array{float, float, float}>|null
     *
     * @throws InvalidArgumentException for a name that isn't in the library, or a malformed hex
     */
    public static function accentDarkRamp(string $accent): ?array
    {
        $accent = trim($accent);
        if (str_starts_with($accent, '#')) {
            Ramp::normalizeHex($accent);

            return null;
        }
        if (array_key_exists($accent, self::DEPRECATED)) {
            return null;
        }
        $entry = self::entry($accent);

        return match (true) {
            $entry === null => null,
            isset($entry['neutral']) => array_map(fn (float $L): array => [$L, 0.0, 0.0], self::GRAY_DARK),
            default => Ramp::blend($entry['hue'], Ramp::DARK_STRENGTH),
        };
    }

    /**
     * Text and marks on a dark-mode accent fill, where they aren't white: the gray's, dark on its light fills
     *
     * @return array<string, string> CSS variable => value
     */
    public static function onAccentDark(string $accent): array
    {
        if (! isset(self::entry(trim($accent), false)['neutral'])) {
            return [];
        }
        $ink = Ramp::hex([self::GRAY_DARK[950], 0.0, 0.0]);
        $fill = '%23' . substr($ink, 1);
        $svg = fn (string $attrs, string $body): string => "url(\"data:image/svg+xml,%3csvg viewBox='0 0 16 16' {$attrs} xmlns='http://www.w3.org/2000/svg'%3e{$body}%3c/svg%3e\")";

        return [
            '--text-on-accent' => Ramp::css([self::GRAY_DARK[950], 0.0, 0.0]),
            '--on-accent-check' => $svg("fill='{$fill}'", "%3cpath d='M12.207 4.793a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0l-2-2a1 1 0 011.414-1.414L6.5 9.086l4.293-4.293a1 1 0 011.414 0z'/%3e"),
            '--on-accent-dot' => $svg("fill='{$fill}'", "%3ccircle cx='8' cy='8' r='3'/%3e"),
            '--on-accent-dash' => $svg("fill='none'", "%3cpath stroke='{$fill}' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M4 8h8'/%3e"),
        ];
    }

    /**
     * A name's library entry
     *
     * @return array{hue?: int, darker?: int, neutral?: bool}|null
     *
     * @throws InvalidArgumentException for a name that isn't in the library, unless $strict is false
     */
    private static function entry(string $name, bool $strict = true): ?array
    {
        if (! array_key_exists($name, self::LIBRARY)) {
            if (! $strict) {
                return null;
            }

            throw new InvalidArgumentException("Unknown colour \"{$name}\": use a hex colour or one of " . implode(', ', array_keys(self::LIBRARY)));
        }

        return self::LIBRARY[$name];
    }

    /**
     * The brand colours for a setting, as CSS values: the logo colour, and brand text for light mode (the ramp's 700
     * step, 6.75:1 on white) and dark mode (its 450 step, the accent's dark-mode text step)
     *
     * @return array{logo: string, strong: string, bright: string}
     *
     * @throws InvalidArgumentException for a name that isn't in the library, or a malformed hex
     */
    public static function brandColours(string $brand): array
    {
        $brand = trim($brand);
        $hex = str_starts_with($brand, '#');
        $ramp = $hex ? Ramp::fromHex($brand) : self::accentRamp($brand);

        return [
            'logo' => $hex ? Ramp::normalizeHex($brand) : Ramp::css($ramp[500]),
            'strong' => Ramp::css($ramp[700]),
            'bright' => Ramp::css($ramp[450]),
        ];
    }

    /**
     * This request's CSS variables, as a `:root` rule and, for a named accent, a `.dark` rule with its dark-mode
     * steps; null when the compiled theme applies as it is
     */
    public static function css(): ?string
    {
        // A bad entry in a deployment's config shouldn't take its pages down: the compiled colour applies, and
        // `php artisan strux:theme` names the entry.
        $report = function (Throwable $e): void {
            report($e);
        };
        $settings = self::settings();

        return self::rules(self::variables($settings, $report), self::darkVariables($settings, fn () => null));
    }

    /**
     * The `:root` and `.dark` rules for two sets of variables, or null when both are empty
     *
     * @param  array<string, string>  $vars
     * @param  array<string, string>  $dark
     */
    public static function rules(array $vars, array $dark): ?string
    {
        if ($vars === [] && $dark === []) {
            return null;
        }

        return ($vars === [] ? '' : self::rule($vars)) . ($dark === [] ? '' : '.dark{' . self::declarations($dark) . '}');
    }

    /**
     * The dark-mode CSS variables for a pair of settings: a named accent's dark-mode steps, and the gray's text and
     * marks on its light fills
     *
     * @param  array{accent: ?string, brand: ?string}  $settings
     * @param  (callable(Throwable): void)|null  $onError  called for a setting that can't be read; null rethrows
     * @return array<string, string>
     */
    public static function darkVariables(array $settings, ?callable $onError = null): array
    {
        if ($settings['accent'] === null) {
            return [];
        }
        try {
            $vars = [];
            foreach (self::accentDarkRamp($settings['accent']) ?? [] as $step => $oklch) {
                $vars["--color-accent-{$step}"] = Ramp::css($oklch);
            }

            return $vars + self::onAccentDark($settings['accent']);
        } catch (Throwable $e) {
            $onError === null ? throw $e : $onError($e);

            return [];
        }
    }

    /**
     * The CSS variables for a pair of settings
     *
     * @param  array{accent: ?string, brand: ?string}  $settings
     * @param  (callable(Throwable): void)|null  $onError  called for a setting that can't be read; null rethrows
     * @return array<string, string>
     */
    public static function variables(array $settings, ?callable $onError = null): array
    {
        $vars = [];
        foreach (['accent', 'brand'] as $kind) {
            if ($settings[$kind] === null) {
                continue;
            }
            try {
                if ($kind === 'accent') {
                    foreach (self::accentRamp($settings['accent']) as $step => $oklch) {
                        $vars["--color-accent-{$step}"] = Ramp::css($oklch);
                    }
                } else {
                    $brand = self::brandColours($settings['brand']);
                    $vars['--color-brand'] = $brand['logo'];
                    $vars['--color-brand-strong'] = $brand['strong'];
                    $vars['--color-brand-bright'] = $brand['bright'];
                }
            } catch (Throwable $e) {
                $onError === null ? throw $e : $onError($e);
            }
        }

        return $vars;
    }

    /**
     * @param  array<string, string>  $vars
     */
    public static function rule(array $vars): string
    {
        return ':root{' . self::declarations($vars) . '}';
    }

    /**
     * @param  array<string, string>  $vars
     */
    private static function declarations(array $vars): string
    {
        return implode(';', array_map(fn (string $k, string $v): string => "{$k}:{$v}", array_keys($vars), $vars));
    }

    private static function filled(mixed $value): ?string
    {
        return is_string($value) && trim($value) !== '' ? trim($value) : null;
    }
}
