<?php

namespace BoldlyGrow\Starstrux\Tests\Support;

use InvalidArgumentException;

/**
 * Resolves the theme's custom properties per mode, the way a browser would for an element on a page, and measures
 * contrast between them
 *
 * It reads the same files the apps import (theme-tokens.css, theme-light.css, theme-dark.css, theme-aliases.css,
 * theme-filament.css, the theme and the component CSS), plus Tailwind's default palette from tests/fixtures. A declaration on
 * `:root`, in `@theme`, or on a component selector applies in both modes; one on `.dark` (or a component's dark
 * selector) overrides it in dark mode. That is enough for the theme's flat token chains; it isn't a CSS engine.
 */
final class ThemeColors
{
    /** @var array{light: array<string, string>, dark: array<string, string>} */
    private array $modes = ['light' => [], 'dark' => []];

    /**
     * @param  list<string>  $files  CSS files, in import order
     */
    public function __construct(array $files)
    {
        foreach ($files as $file) {
            $css = preg_replace('~/\*.*?\*/~s', '', (string) file_get_contents($file));
            preg_match_all('~([^{}]+)\{([^{}]*)\}~', (string) $css, $blocks, PREG_SET_ORDER);
            foreach ($blocks as [, $selector, $body]) {
                $selector = trim((string) preg_replace('~\s+~', ' ', $selector));
                $selector = trim((string) preg_replace('~^@layer [\w-]+ ?\{?~', '', $selector));
                $targets = match (true) {
                    str_starts_with($selector, '@theme'),
                    in_array($selector, [':root', ':root, .dark', '[data-slot="chart"]'], true) => ['light', 'dark'],
                    in_array($selector, ['.dark', '[data-slot="chart"]:where(.dark, .dark *)'], true) => ['dark'],
                    default => [],
                };
                preg_match_all('~(--[\w-]+)\s*:\s*([^;]+);~', $body, $declarations, PREG_SET_ORDER);
                foreach ($declarations as [, $name, $value]) {
                    foreach ($targets as $mode) {
                        $this->modes[$mode][$name] = trim($value);
                    }
                }
            }
        }
    }

    /**
     * Whether a variable is declared for a mode at all
     */
    public function declares(string $mode, string $name): bool
    {
        return array_key_exists($name, $this->modes[$mode]);
    }

    /**
     * The colour a variable resolves to in a mode, following var() chains, as sRGB channels from 0 to 1
     *
     * @return array{float, float, float}
     */
    public function rgb(string $mode, string $name): array
    {
        return self::parse($this->resolve($mode, $name));
    }

    /**
     * WCAG 2.2 contrast ratio between two variables in a mode
     */
    public function contrast(string $mode, string $foreground, string $background): float
    {
        $a = self::luminance($this->rgb($mode, $foreground));
        $b = self::luminance($this->rgb($mode, $background));

        return (max($a, $b) + 0.05) / (min($a, $b) + 0.05);
    }

    public function resolve(string $mode, string $name, int $depth = 0): string
    {
        $value = $this->modes[$mode][$name] ?? null;
        if ($value === null || $depth > 20) {
            throw new InvalidArgumentException("{$name} isn't declared for {$mode} mode");
        }
        if (preg_match('~^var\((--[\w-]+)\)$~', $value, $m)) {
            return $this->resolve($mode, $m[1], $depth + 1);
        }

        return $value;
    }

    /**
     * @return array{float, float, float}
     */
    private static function parse(string $value): array
    {
        if (preg_match('~^#([0-9a-f]{3}|[0-9a-f]{6})$~i', $value, $m)) {
            $hex = strlen($m[1]) === 3 ? preg_replace('~(.)~', '$1$1', $m[1]) : $m[1];

            return [hexdec(substr($hex, 0, 2)) / 255, hexdec(substr($hex, 2, 2)) / 255, hexdec(substr($hex, 4, 2)) / 255];
        }
        if (preg_match('~^oklch\(\s*([\d.]+)(%?)\s+([\d.]+)\s+([\d.]+)\s*\)$~', $value, $m)) {
            return self::oklchToSrgb((float) $m[1] / ($m[2] === '%' ? 100 : 1), (float) $m[3], (float) $m[4]);
        }

        throw new InvalidArgumentException("Can't read the colour {$value}");
    }

    /**
     * CSS Color 4's OKLCH → OKLab → linear sRGB → sRGB, clamped to the gamut
     *
     * @return array{float, float, float}
     */
    private static function oklchToSrgb(float $l, float $c, float $h): array
    {
        $a = $c * cos(deg2rad($h));
        $b = $c * sin(deg2rad($h));
        $l_ = ($l + 0.3963377774 * $a + 0.2158037573 * $b) ** 3;
        $m_ = ($l - 0.1055613458 * $a - 0.0638541728 * $b) ** 3;
        $s_ = ($l - 0.0894841775 * $a - 1.2914855480 * $b) ** 3;
        $linear = [
            4.0767416621 * $l_ - 3.3077115913 * $m_ + 0.2309699292 * $s_,
            -1.2684380046 * $l_ + 2.6097574011 * $m_ - 0.3413193965 * $s_,
            -0.0041960863 * $l_ - 0.7034186147 * $m_ + 1.7076147010 * $s_,
        ];

        return array_map(function (float $x): float {
            $x = $x <= 0.0031308 ? 12.92 * $x : 1.055 * $x ** (1 / 2.4) - 0.055;

            return min(1.0, max(0.0, $x));
        }, $linear);
    }

    /**
     * @param  array{float, float, float}  $rgb
     */
    private static function luminance(array $rgb): float
    {
        [$r, $g, $b] = array_map(fn (float $c): float => $c <= 0.04045 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4, $rgb);

        return 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
    }
}
