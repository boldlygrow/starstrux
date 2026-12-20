<?php

namespace BoldlyGrow\Starstrux\Console;

use BoldlyGrow\Starstrux\Theme\Branding;
use BoldlyGrow\Starstrux\Theme\Ramp;
use Illuminate\Console\Command;
use Throwable;

/**
 * Checks the colours in config/starstrux.php: the publisher's, and each organization's over them
 *
 * A row per theme, with the light-mode accent and brand text it builds. Warns about an accent that reads as a status
 * (Ramp::RESERVED) or as grey, and fails on a colour it can't read, which pages would skip.
 */
class ThemeCommand extends Command
{
    protected $signature = 'strux:theme {--css : Also print the CSS each theme adds to its pages}';

    protected $description = "Check the publisher's and each organization's colours in config/starstrux.php";

    public function handle(): int
    {
        $publisher = (array) config('starstrux.theme', []);
        $themes = ['Publisher' => [
            'accent' => self::filled($publisher['accent'] ?? null),
            'brand' => self::filled($publisher['brand'] ?? null),
        ]];
        foreach ((array) config('starstrux.organizations', []) as $key => $entry) {
            $own = (array) (((array) $entry)['theme'] ?? []);
            $themes[(string) $key] = [
                'accent' => self::filled($own['accent'] ?? null) ?? $themes['Publisher']['accent'],
                'brand' => self::filled($own['brand'] ?? null) ?? $themes['Publisher']['brand'],
            ];
        }

        $rows = [];
        $css = [];
        $failed = false;
        foreach ($themes as $name => $settings) {
            $notes = [];
            $accent = $brand = '(compiled theme)';
            try {
                if ($settings['accent'] !== null) {
                    $ramp = Branding::accentRamp($settings['accent']);
                    $accent = "{$settings['accent']} → " . Ramp::hex($ramp[600]);
                    $notes = array_merge($notes, self::accentWarnings($settings['accent']));
                }
            } catch (Throwable $e) {
                [$accent, $failed, $notes[]] = ["{$settings['accent']} (skipped)", true, $e->getMessage()];
            }
            try {
                if ($settings['brand'] !== null) {
                    $colours = Branding::brandColours($settings['brand']);
                    $brand = "{$settings['brand']} → text " . Ramp::hex(self::oklch($colours['strong']));
                }
            } catch (Throwable $e) {
                [$brand, $failed, $notes[]] = ["{$settings['brand']} (skipped)", true, $e->getMessage()];
            }
            $rows[] = [$name, $accent, $brand, implode(' ', $notes) ?: 'OK'];
            $css[$name] = Branding::rules(Branding::variables($settings, fn () => null), Branding::darkVariables($settings, fn () => null)) ?? '(none)';
        }

        $this->table(['Theme', 'Accent (light mode)', 'Brand', 'Notes'], $rows);

        if ($this->option('css')) {
            foreach ($css as $name => $rule) {
                $this->line("<comment>{$name}</comment>: {$rule}");
            }
        }

        if ($failed) {
            $this->error('Some colours can\'t be read. Pages skip them and keep the compiled colour.');

            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    /**
     * @return list<string>
     */
    private static function accentWarnings(string $accent): array
    {
        if (array_key_exists($accent, Branding::DEPRECATED)) {
            return ["\"{$accent}\" is from before the named set: use " . Branding::DEPRECATED[$accent][2] . '.'];
        }
        if (! str_starts_with($accent, '#')) {
            return [];
        }
        [, $C, $H] = Ramp::hexToOklch($accent);
        if ($C < 0.04) {
            return ['Reads as grey: buttons and links won\'t look interactive.'];
        }
        $meaning = Ramp::reservedMeaning($H);

        return $meaning === null ? [] : ["Hue " . round($H) . "° reads as {$meaning}: buttons and links will look like a status."];
    }

    /**
     * @return array{float, float, float}
     */
    private static function oklch(string $css): array
    {
        preg_match('~oklch\(([\d.]+) ([\d.]+) ([\d.]+)\)~', $css, $m);

        return [(float) $m[1], (float) $m[2], (float) $m[3]];
    }

    private static function filled(mixed $value): ?string
    {
        return is_string($value) && trim($value) !== '' ? trim($value) : null;
    }
}
