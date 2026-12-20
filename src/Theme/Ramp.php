<?php

namespace BoldlyGrow\Starstrux\Theme;

use InvalidArgumentException;

/**
 * Builds an accent ramp at any hue that keeps every contrast in the system
 *
 * Every accent contrast (text and focus on cards, labels on the primary button, checkmarks on fills, in both modes)
 * was tuned against the default accent's steps. A ramp whose steps have the same WCAG luminance as the default's
 * keeps all of them, whatever its hue. So each step keeps the default's luminance: its OKLCH lightness is solved for
 * that luminance at the new hue, and its chroma is the default's, scaled, then cut to what sRGB can show. This is the
 * brand-theme skill's brand-ramp.py in PHP, with binary searches so it's fast enough to run on a request.
 */
final class Ramp
{
    /** The default accent (themes/starstrux.css, ui-blade's Nebula), step => [OKLCH L, C, H] */
    public const DEFAULT = [
        50 => [0.977, 0.015, 314.2], 100 => [0.949, 0.034, 313.0], 200 => [0.902, 0.067, 313.2],
        300 => [0.830, 0.122, 313.9], 400 => [0.727, 0.204, 313.8], 450 => [0.687, 0.237, 313.4],
        500 => [0.647, 0.270, 313.0], 550 => [0.611, 0.278, 312.8], 600 => [0.575, 0.286, 312.6],
        700 => [0.507, 0.253, 312.9], 800 => [0.445, 0.214, 314.2], 900 => [0.391, 0.173, 315.3],
        950 => [0.292, 0.143, 314.2],
    ];

    /**
     * Hues that already mean something (OKLCH degrees): an accent there reads as a status. The brand-theme skill's
     * rule: reds and hot pinks read as danger, oranges as warning, greens as success, blues as info and the tertiary
     * button. Each band runs past the status colours' own hues to the nearest Tailwind colours that read the same.
     */
    public const RESERVED = [
        'danger' => [[345, 360], [0, 30]],
        'warning' => [[30, 100]],
        'success' => [[110, 175]],
        'info' => [[230, 268]],
    ];

    /**
     * How strong a named accent is (Ramp::blend): at every step, this share of the way from a calm accent (CALM, the
     * default's chroma scaled down) to the most chroma sRGB can show there. Dark mode is a little calmer, so its solid
     * fills don't glow on the dark page. Chosen from renders of the named accents in both modes.
     */
    public const CALM = 0.30;

    public const LIGHT_STRENGTH = 5 / 6;

    public const DARK_STRENGTH = 2 / 3;

    /** @var array<string, array<int, array{float, float, float}>> */
    private static array $memo = [];

    /**
     * The ramp at a hue, step => [L, C, H]
     *
     * @return array<int, array{float, float, float}>
     */
    public static function atHue(float $hue, float $chromaScale = 1.0): array
    {
        $hue = fmod(fmod($hue, 360) + 360, 360);
        $key = round($hue, 3) . '/' . round($chromaScale, 3);

        return self::$memo[$key] ??= array_map(function (array $step) use ($hue, $chromaScale): array {
            [$L0, $C0, $H0] = $step;
            $target = self::luminance(self::linearRgb($L0, self::fitChroma($L0, $C0, $H0), $H0));
            [$L, $C] = self::matchLuminance($target, $C0 * $chromaScale, $hue);

            return [round($L, 3), round($C, 3), round($hue, 1)];
        }, self::DEFAULT);
    }

    /**
     * A named accent's ramp, step => [L, C, H]: at a hue, $strength of the way from calm (self::CALM) to the gamut's
     * limit at each step, each step at the default's luminance, so every contrast holds. A hue whose gamut reaches far
     * (pink, purple) comes out more vivid than one whose gamut stops short (teal). With $darker, the steps from 400
     * down take the luminance of the step that many places darker: a red that reads red, not pink.
     *
     * @return array<int, array{float, float, float}>
     */
    public static function blend(float $hue, float $strength, int $darker = 0): array
    {
        $hue = fmod(fmod($hue, 360) + 360, 360);
        $key = 'blend/' . round($hue, 3) . '/' . round($strength, 4) . '/' . $darker;

        return self::$memo[$key] ??= (function () use ($hue, $strength, $darker): array {
            $ramp = [];
            foreach (self::DEFAULT as $step => [, $C0]) {
                $target = self::stepLuminance($step);
                $calm = self::matchLuminance($target, $C0 * self::CALM, $hue)[1];
                $full = self::matchLuminance($target, $C0, $hue)[1];
                $chroma = $calm + $strength * ($full - $calm);
                [$L, $C] = self::matchLuminance($darker > 0 && $step >= 400 ? self::stepLuminance($step, $darker) : $target, $chroma, $hue);
                $ramp[$step] = [round($L, 3), round($C, 3), round($hue, 1)];
            }

            return $ramp;
        })();
    }

    /**
     * A grey ramp, step => [L, 0, 0]: each step at the default's luminance, the steps from 400 down at $factor of it
     * (below 1, darker: 0.22 gives a charcoal whose 600 step is 12.5:1 with white)
     *
     * @return array<int, array{float, float, float}>
     */
    public static function grey(float $factor = 1.0): array
    {
        $ramp = [];
        foreach (array_keys(self::DEFAULT) as $step) {
            $target = self::stepLuminance($step) * ($step >= 400 ? $factor : 1.0);
            $ramp[$step] = [round(self::matchLuminance($target, 0.0, 0.0)[0], 3), 0.0, 0.0];
        }

        return $ramp;
    }

    /**
     * The ramp for a colour: its hue, and its chroma relative to the default's 600 step, so a muted colour gives a
     * muted ramp and a grey gives a grey one
     *
     * @return array<int, array{float, float, float}>
     */
    public static function fromHex(string $hex): array
    {
        [, $C, $H] = self::hexToOklch($hex);

        return self::atHue($C < 0.002 ? 0.0 : $H, min(1.0, $C / self::DEFAULT[600][1]));
    }

    /**
     * A hex colour as #rrggbb, lower case
     *
     * @throws InvalidArgumentException when it isn't one
     */
    public static function normalizeHex(string $hex): string
    {
        if (! preg_match('/^#?([0-9a-f]{6}|[0-9a-f]{3})$/i', trim($hex), $m)) {
            throw new InvalidArgumentException("Not a hex colour: {$hex}");
        }

        return '#' . strtolower(strlen($m[1]) === 3 ? (string) preg_replace('/(.)/', '$1$1', $m[1]) : $m[1]);
    }

    /**
     * A colour's reserved meaning, if its hue sits where a status colour does
     */
    public static function reservedMeaning(float $hue): ?string
    {
        $hue = fmod(fmod($hue, 360) + 360, 360);
        foreach (self::RESERVED as $meaning => $bands) {
            foreach ($bands as [$from, $to]) {
                if ($hue >= $from && $hue <= $to) {
                    return $meaning;
                }
            }
        }

        return null;
    }

    /**
     * @param  array{float, float, float}  $oklch
     */
    public static function css(array $oklch): string
    {
        return sprintf('oklch(%.3f %.3f %.1f)', $oklch[0], $oklch[1], $oklch[2]);
    }

    /**
     * @param  array{float, float, float}  $oklch
     */
    public static function hex(array $oklch): string
    {
        return '#' . implode('', array_map(
            fn (float $v): string => sprintf('%02X', (int) round(self::encode($v) * 255)),
            self::linearRgb(...$oklch),
        ));
    }

    /**
     * WCAG contrast between two colours
     *
     * @param  array{float, float, float}|string  $a  OKLCH or hex
     * @param  array{float, float, float}|string  $b  OKLCH or hex
     */
    public static function contrast(array|string $a, array|string $b): float
    {
        [$la, $lb] = array_map(
            fn (array|string $c): float => self::luminance(is_string($c) ? self::linearRgb(...self::hexToOklch($c)) : self::linearRgb(...$c)),
            [$a, $b],
        );

        return (max($la, $lb) + 0.05) / (min($la, $lb) + 0.05);
    }

    /**
     * @return array{float, float, float} OKLCH
     */
    public static function hexToOklch(string $hex): array
    {
        $h = substr(self::normalizeHex($hex), 1);
        [$r, $g, $b] = array_map(fn (string $c): float => self::decode(hexdec($c) / 255), str_split($h, 2));

        $l = 0.4122214708 * $r + 0.5363325363 * $g + 0.0514459929 * $b;
        $m2 = 0.2119034982 * $r + 0.6806995451 * $g + 0.1073969566 * $b;
        $s = 0.0883024619 * $r + 0.2817188376 * $g + 0.6299787005 * $b;
        [$l, $m2, $s] = [self::cbrt($l), self::cbrt($m2), self::cbrt($s)];

        $L = 0.2104542553 * $l + 0.7936177850 * $m2 - 0.0040720468 * $s;
        $A = 1.9779984951 * $l - 2.4285922050 * $m2 + 0.4505937099 * $s;
        $B = 0.0259040371 * $l + 0.7827717662 * $m2 - 0.8086757660 * $s;
        $H = rad2deg(atan2($B, $A));

        return [$L, sqrt($A * $A + $B * $B), $H < 0 ? $H + 360 : $H];
    }

    /**
     * @return array{float, float, float} linear sRGB
     */
    private static function linearRgb(float $L, float $C, float $H): array
    {
        $a = $C * cos(deg2rad($H));
        $b = $C * sin(deg2rad($H));
        $l = ($L + 0.3963377774 * $a + 0.2158037573 * $b) ** 3;
        $m = ($L - 0.1055613458 * $a - 0.0638541728 * $b) ** 3;
        $s = ($L - 0.0894841775 * $a - 1.2914855480 * $b) ** 3;

        return [
            4.0767416621 * $l - 3.3077115913 * $m + 0.2309699292 * $s,
            -1.2684380046 * $l + 2.6097574011 * $m - 0.3413193965 * $s,
            -0.0041960863 * $l - 0.7034186147 * $m + 1.7076147010 * $s,
        ];
    }

    private static function inGamut(array $rgb): bool
    {
        foreach ($rgb as $v) {
            if ($v < -1e-6 || $v > 1 + 1e-6) {
                return false;
            }
        }

        return true;
    }

    private static function luminance(array $rgb): float
    {
        [$r, $g, $b] = array_map(fn (float $v): float => max(0.0, min(1.0, $v)), $rgb);

        return 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
    }

    /** The largest chroma up to $C that sRGB can show at this lightness and hue */
    private static function fitChroma(float $L, float $C, float $H): float
    {
        if (self::inGamut(self::linearRgb($L, $C, $H))) {
            return $C;
        }
        [$lo, $hi] = [0.0, $C];
        for ($i = 0; $i < 24; $i++) {
            $mid = ($lo + $hi) / 2;
            self::inGamut(self::linearRgb($L, $mid, $H)) ? $lo = $mid : $hi = $mid;
        }

        return $lo;
    }

    /** The default's luminance at a step, or at the step $darker places darker (past 950, 0.6 of it per place) */
    private static function stepLuminance(int $step, int $darker = 0): float
    {
        $steps = array_keys(self::DEFAULT);
        $index = (int) array_search($step, $steps, true) + $darker;
        $over = max(0, $index - (count($steps) - 1));
        [$L0, $C0, $H0] = self::DEFAULT[$steps[min($index, count($steps) - 1)]];

        return self::luminance(self::linearRgb($L0, self::fitChroma($L0, $C0, $H0), $H0)) * 0.6 ** $over;
    }

    /** The lightness (and its fitted chroma) whose luminance is $target */
    private static function matchLuminance(float $target, float $C0, float $H): array
    {
        [$lo, $hi] = [0.0, 1.0];
        for ($i = 0; $i < 40; $i++) {
            $L = ($lo + $hi) / 2;
            self::luminance(self::linearRgb($L, self::fitChroma($L, $C0, $H), $H)) < $target ? $lo = $L : $hi = $L;
        }

        return [$L, self::fitChroma($L, $C0, $H)];
    }

    private static function encode(float $v): float
    {
        $v = max(0.0, min(1.0, $v));

        return $v <= 0.0031308 ? 12.92 * $v : 1.055 * $v ** (1 / 2.4) - 0.055;
    }

    private static function decode(float $v): float
    {
        return $v <= 0.04045 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4;
    }

    private static function cbrt(float $v): float
    {
        return $v < 0 ? -((-$v) ** (1 / 3)) : $v ** (1 / 3);
    }
}
