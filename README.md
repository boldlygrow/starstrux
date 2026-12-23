# Starstrux

Boldly Grow's UI library for Laravel: Blade components, design tokens and a
Filament table skin for calm, dense, exact operator and admin screens, in light
and dark mode, WCAG 2.2 AA by default. A product wears its own colours through
a theme file, so no product forks the library.

Its interactive components (menus, dialogs, tabs, tooltips, the select) are
its own Alpine components, accessible and safe under a strict Content Security
Policy, with no UI JavaScript library.

Starstrux started as a copy of Provisionr's ui-blade at `b78f4b82`
(2026-12-04). [docs/internal/design-spec.md](docs/internal/design-spec.md) says what it is, what
changed at the fork, and where it's going.

## Quick start

```bash
composer require boldlygrow/starstrux

# vite.config.js, resources/css/app.css, resources/js/app.js, config/livewire.php
php artisan vendor:publish --tag=strux-starter
# config/starstrux.php: the app's name, logo, logomark and footer links
php artisan vendor:publish --tag=strux-config

npm install @tailwindcss/forms
npm run dev
```

Then build pages from components, on the package layout:

```blade
<x-strux::layouts.app title="Directory Users">
    <x-slot:rail><x-nav.global /></x-slot:rail>

    <x-strux::page-header title="Directory Users" description="Everyone your sources know about.">
        <x-slot:primary>
            <x-strux::button text="Import Users" prefix-icon="phosphor-upload-simple" />
        </x-slot:primary>
    </x-strux::page-header>

    <x-strux::page-body>
        <x-strux::card-alert severity="warning" title="Token Expiring">
            Reconnect to keep the sync running.
        </x-strux::card-alert>
    </x-strux::page-body>
</x-strux::layouts.app>
```

The package owns the published entry files: publish again with `--force` to
pick up changes to them. [docs/installation.mdx](docs/installation.mdx)
walks through what they do.

## Themes

A theme sets values, never roles: the accent ramp and the logo colour.
Most products need no theme file: they name an accent in `config/starstrux.php`
(`theme.accent`, see [docs/theming/accents.mdx](docs/theming/accents.mdx)). The starter `app.css` imports the default,
`resources/css/themes/starstrux.css`. A product keeps its own theme file in its
own repo and imports it there instead. The brand-theme skill
(`.claude/skills/brand-theme`) generates an accent ramp for a new hue that
keeps every contrast target. See [docs/theming/custom-themes.mdx](docs/theming/custom-themes.mdx).

## Troubleshooting — "my change isn't showing up"

When an edit to the package doesn't appear in the consuming app, the cause is almost always a stale cache.

**Blade component or view edit not appearing?** Laravel caches compiled Blade templates. Already-compiled callers keep pointing at the previous version of a component until they're recompiled — this also bites when a component is moved between filesystem layouts (e.g. `foo.blade.php` → `foo/index.blade.php`).

```bash
php artisan view:clear
```

**CSS or JS edit not appearing?** Vite needs to be running, or the assets need to be rebuilt.

```bash
npm run dev      # watch mode — picks up changes automatically (preferred during development)
npm run build    # one-shot build (use after pulling, or for static checking)
```

If neither of those resolves it, also try clearing the route/config caches (`php artisan optimize:clear`) and a hard browser refresh.

## Documentation

`docs/` is the source of Starstrux's documentation site (Mintlify: `docs/docs.json`
holds its navigation). Start with:

- [Quickstart](docs/quickstart.mdx) and [Installation](docs/installation.mdx): the setup, including the strict CSP
- [Design principles](docs/design/principles.mdx), [Tokens](docs/design/tokens.mdx), [Writing](docs/design/writing.mdx) and [Accessibility](docs/design/accessibility.mdx)
- [Accents](docs/theming/accents.mdx) and [Custom themes](docs/theming/custom-themes.mdx)
- Page patterns: [the app shell](docs/patterns/app-shell.mdx), [the page header](docs/patterns/page-header.mdx), [forms](docs/patterns/forms.mdx), [cards](docs/patterns/cards.mdx), [buttons](docs/patterns/buttons.mdx), [lists](docs/patterns/lists.mdx) and [diagrams](docs/patterns/diagrams.mdx)
- [Livewire and CSP](docs/integrations/livewire-and-csp.mdx) and [Filament tables](docs/integrations/filament.mdx)
- [Build with AI agents](docs/ai/overview.mdx): the skills, the design lint and prompts
- [Contributing](docs/contributing/index.mdx), [Architecture](docs/contributing/architecture.mdx) and [Building interactive components](docs/contributing/interactive-components.mdx)
- [Components](docs/components/overview.mdx): the reference, generated from each component's docblock by `composer docs:components`

Maintainers' records, unpublished: the [design spec](docs/internal/design-spec.md),
the [2026-11 design brief](docs/internal/light-mode-brief.md) and the
[accessibility audit](docs/internal/accessibility-audit.md). `.claude/skills/`
holds the design language, component design, page composition, review and copy
guides that coding agents follow (see `CLAUDE.md`).

## Requirements

- PHP 8.4+
- Laravel 13.46+
- Livewire 4.4.9+, which brings Alpine
- `filament/tables` 5.12 (`~5.12.5`)
- Tailwind CSS v4 and Vite

## License

Apache License 2.0, copyright Boldly Grow Holdings LLC: see [LICENSE](LICENSE)
and [NOTICE](NOTICE). Starstrux began as a copy of Provisionr's ui-blade, parts
of its component markup began from Preline UI's free examples, and it adapts
code from shadcn/ui and Filament; their notices are in
[THIRD-PARTY-NOTICES.md](THIRD-PARTY-NOTICES.md).
