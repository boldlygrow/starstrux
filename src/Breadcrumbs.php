<?php

namespace BoldlyGrow\Starstrux;

use Closure;

/**
 * Where a page sits, for <x-strux::page-header>'s breadcrumb title ("Okta / Groups / dept-eng").
 *
 * The package doesn't know an app's sections or routes, so the app registers how to work out the trail, usually from
 * the current route, in a service provider:
 *
 *     Breadcrumbs::using(fn (): array => ResolvePageCrumbs::run());
 *
 * Each crumb is a parent of the page, outermost first, as ['label' => 'Okta', 'href' => route('okta.overview')]; the
 * page's own title isn't one. A page can pass its own `crumbs` to the page header instead, or [] for none.
 */
final class Breadcrumbs
{
    /** @var (Closure(): list<array{label: string, href?: string|null}>)|null */
    private static ?Closure $resolver = null;

    /**
     * @param  (Closure(): list<array{label: string, href?: string|null}>)|null  $resolver
     */
    public static function using(?Closure $resolver): void
    {
        self::$resolver = $resolver;
    }

    /**
     * The current page's parents, outermost first, or [] when the app registered no resolver
     *
     * @return list<array{label: string, href?: string|null}>
     */
    public static function current(): array
    {
        return self::$resolver === null ? [] : (self::$resolver)();
    }
}
