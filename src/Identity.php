<?php

namespace BoldlyGrow\Starstrux;

use Illuminate\Database\Eloquent\Model;

/**
 * The app's identity as the layouts show it: its name, description, artwork and links, from config/starstrux.php
 *
 * Starstrux has no brand of its own, so every layout asks here instead of naming a product.
 */
final class Identity
{
    public static function name(): string
    {
        return (string) (config('starstrux.name') ?? config('app.name', 'Laravel'));
    }

    public static function description(): ?string
    {
        return config('starstrux.description');
    }

    /**
     * An artwork setting as a URL: `logo.light`, `logomark.dark`, `og_image`. A dark version falls back to the light one
     */
    public static function image(string $key): ?string
    {
        $value = config("starstrux.{$key}");
        if (blank($value) && str_ends_with($key, '.dark')) {
            $value = config('starstrux.' . substr($key, 0, -strlen('.dark')) . '.light');
        }

        return self::url($value);
    }

    /**
     * The colour mode for this request: the signed-in user's `ui_mode` attribute when it says 'light' or 'dark', and
     * dark otherwise. Read from the model's attributes, so a user table without the column (or a model that prevents
     * access to missing attributes, Model::shouldBeStrict()) just gets dark.
     */
    public static function mode(): string
    {
        $user = auth()->user();
        $mode = match (true) {
            $user instanceof Model => $user->getAttributes()['ui_mode'] ?? null,
            is_object($user) => $user->ui_mode ?? null,
            default => null,
        };

        return $mode === 'light' ? 'light' : 'dark';
    }

    /**
     * The favicon links for the files the app has in public/: favicon.png, favicon.svg and apple-touch-icon.png.
     * One that isn't there is left out, rather than linked and 404ing.
     *
     * @return list<array<string, string>> each link's attributes
     */
    public static function favicons(): array
    {
        $links = [
            'favicon.png' => ['rel' => 'icon', 'sizes' => 'any'],
            'favicon.svg' => ['rel' => 'icon', 'type' => 'image/svg+xml'],
            'apple-touch-icon.png' => ['rel' => 'apple-touch-icon'],
        ];

        $found = [];
        foreach ($links as $file => $attributes) {
            if (is_file(public_path($file))) {
                $found[] = $attributes + ['href' => '/' . $file];
            }
        }

        return $found;
    }

    /**
     * A footer link (`website`, `terms`, `privacy`, `docs`, `help`), or null when the app hasn't set it
     */
    public static function link(string $name): ?string
    {
        return self::url(config("starstrux.footer.links.{$name}"));
    }

    private static function url(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        return preg_match('~^(https?:)?//~', $value) ? $value : asset($value);
    }
}
