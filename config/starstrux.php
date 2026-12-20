<?php

/*
 * Starstrux: what the layouts need to know about the app.
 *
 * Starstrux ships no brand of its own. Its layouts take the app's name, artwork and links from here. Publish this
 * file with `php artisan vendor:publish --tag=strux-config` to set them; anything left null is left out.
 */

return [

    /*
     * The app's name, in page titles, meta tags and the logo's text fallback. Null uses config('app.name').
     */
    'name' => null,

    /*
     * One sentence about the app, for the description and social meta tags. Null leaves them out.
     */
    'description' => null,

    /*
     * The image for link previews (og:image), as an absolute URL or a path in public/. Null leaves it out.
     */
    'og_image' => null,

    /*
     * The app's artwork, as URLs or paths in public/: the wordmark (<x-strux::logo>) and the square mark
     * (<x-strux::logomark>, in the rail). `dark` is for dark mode and falls back to `light`. A component's slot wins
     * over these. With neither, the logo shows the app's name and the logomark its initial.
     */
    'logo' => [
        'light' => null,
        'dark' => null,
    ],

    'logomark' => [
        'light' => null,
        'dark' => null,
    ],

    /*
     * The publisher's colours, on every page. Null keeps the compiled theme's (themes/starstrux.css, or the app's
     * own theme file).
     *
     *   accent  The interactive colour: buttons, links, focus rings, checked controls, the current nav item. A named
     *           colour (pink, red, orange, green, teal, blue, violet, purple, gray; nebula is the default theme's) or
     *           a hex colour for a palette of your own. Starstrux builds the 13 steps from it, each at the contrast
     *           the system needs, with dark mode's own for a named colour. See docs/theming/accents.mdx.
     *   brand   The logo colour: brand marks, brand badges and brand alerts. A hex, used as given for marks, or a
     *           library name. Brand text uses darker and lighter steps built from it, so any colour stays readable.
     *
     * Check the colours with `php artisan strux:theme`.
     */
    'theme' => [
        'accent' => null,
        'brand' => null,
    ],

    /*
     * Organizations whose tenant workspaces override the publisher's colours, keyed by however the app names the
     * current organization. An entry's `theme` takes `accent` and `brand`, as above; what it leaves out comes from
     * `theme`. Keep the list in the deployment, in this file or one it requires:
     *
     *     'organizations' => require __DIR__ . '/organizations.php',
     *
     * The app names the current organization per request, usually in middleware:
     *
     *     config(['starstrux.organization' => $organization->slug]);
     */
    'organization' => null,

    'organizations' => [
        // 'acme' => ['theme' => ['accent' => 'teal', 'brand' => '#0f766e']],
    ],

    /*
     * The footer on guest pages (layouts.guest) and the help link on error pages (layouts.error). `owner` is the
     * copyright holder. Each link is a URL; a null link is left out.
     */
    'footer' => [
        'owner' => null,
        'links' => [
            'website' => null,
            'terms' => null,
            'privacy' => null,
            'docs' => null,
            'help' => null,
        ],
    ],

];
