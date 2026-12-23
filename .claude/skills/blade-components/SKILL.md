---
name: blade-components
description: "Use whenever building or editing a Blade component: a Starstrux component (used as <x-strux::…>, in the boldlygrow/starstrux package) or one of a product's own under its resources/views/components/ (used as <x-…>), including an interactive one (a menu, dialog, tabs, tooltip, picker) built on Alpine. Activate on requests like 'create a Blade component for X', 'build a combobox/datepicker/popover', 'make this open on Enter', 'add a new x-component', 'add a prop to x-strux::…', or any work touching files in resources/views/components/. Covers which library a component belongs in, file layout (folder + index.blade.php), anonymous vs class-based components, slot vs prop design, $attributes merge, role tokens, component CSS (Starstrux only), inline docblock format, interactive components on Alpine (the patterns, the WAI-ARIA keyboard maps, Livewire morphs, the top layer, browser tests), Alpine under the strict CSP, common pitfalls (conditional component wrap, nested Blade comments), worked examples (card, button, tooltip), and the index of Starstrux's components."
license: Apache-2.0
metadata:
  author: boldlygrow
---

# Blade Components

Pages and Livewire views consume `<x-strux::card>`, `<x-strux::modal>`, `<x-strux::dropdown>` and the product's own `<x-…>` components, never hand-written widget markup. This skill is the playbook for adding one: the **mechanics** (files, props, slots, docblocks) and, for anything interactive, how to build it on Alpine the way Starstrux's own widgets are built. Starstrux uses no UI JavaScript library: every menu, dialog, tab set, tooltip and picker is its own small Alpine component.

Starstrux's files are named here from the package root: this repository, or `vendor/boldlygrow/starstrux/` in a product.

## Two libraries

| | Starstrux | A product |
|---|---|---|
| What | The design system: about 135 general components | The app shell and the parts that know the product's models, enums, routes and gates |
| Where | `resources/views/components/` of the `boldlygrow/starstrux` package (`vendor/boldlygrow/starstrux/…` in a product) | The product's `resources/views/components/`, listed in its docs (such as `docs/internal/components.md`) |
| Used as | `<x-strux::card>`, `<x-strux::card.header>` | `<x-layouts.app>`, `<x-nav.global>` (no namespace) |
| Classes | `src/View/Components/`, `BoldlyGrow\Starstrux\View\Components` | `app/View/Components/`, `App\View\Components` |
| Component CSS | `resources/css/components/<name>.css` in Starstrux | None. Utilities and role tokens only |
| How to change it | A pull request to Starstrux, then `composer update boldlygrow/starstrux` in the product. **Never edit `vendor/`**: Composer overwrites it | Edit it in the product |

[[component-design]] decides which library a new component belongs in. In
short: if it would make sense in another Boldly Grow product, it's Starstrux.

The **look** comes from elsewhere — decide it before writing markup: [[component-design]] (reuse ladder, spec, and the recipe book of exact class strings) and [[design-language]] (taste and the rules behind them). A wrapper whose classes don't come from a recipe or a composed component is a new style, and needs a design decision first.

## Where the markup comes from

Check first that nothing in Starstrux's `resources/views/components/` (and, in a product, its own) already does the job: many components exist. A new one is designed from its job ([[component-design]]: the reuse ladder, the spec, the recipe book), with markup written for Starstrux. **Never copy markup from a paid UI kit or template** (Preline Pro, Tailwind UI, paid shadcnblocks and the like): their licences forbid redistribution in an open-source library. Copying from an MIT-licensed source means keeping its notice in `THIRD-PARTY-NOTICES.md`; writing it fresh is simpler.

- **Semantic HTML over `div`**: a card is a `<div>`, but a card *header* can become `<header>`, a footer `<footer>`, navigation `<nav>`. Use judgment.
- **Required props**: declare without a default (`@props(['href'])`) so Blade throws a clear error if omitted. Optional props get a default (`'icon' => 'phosphor-arrow-right'`).
- **Dynamic tags** for headings/wrappers: `<{{ $as }}>...</{{ $as }}>` lets callers pick the semantic level.

## Interactive components: building on Alpine

Starstrux's interactive components are its own Alpine components, registered
under the strict CSP. Build a new one the same way, so every widget behaves
like the rest. The documentation site's page for people,
`docs/contributing/interactive-components.mdx`, follows this section:
change the two together, in the same pull request. Copy from the closest
existing one:

| Widget | Alpine component | Script | Pattern |
|---|---|---|---|
| Modal, drawer, docked panel | `struxDialog` | `overlay/script.blade.php` | Native `<dialog>` with `showModal()`; WAI-ARIA dialog |
| Collapsible group, minify toggle | `struxCollapsible`, `struxMinify` | `overlay/script.blade.php` | Disclosure |
| Menu | `struxDropdown` | `dropdown/script.blade.php` | WAI-ARIA menu button, in the top layer |
| Tabs | `struxTabs` | `tabs/script.blade.php` | WAI-ARIA tabs |
| Accordion, show more | `struxAccordion`, `struxDisclosure` | `disclosure/script.blade.php` | WAI-ARIA accordion and disclosure |
| Dismiss | `struxDismiss` | `dismiss/script.blade.php` | Hide, then move focus somewhere sensible |
| Repeater | `struxRepeater` | `form-repeater/script.blade.php` | `<template>` rows with unique names |
| Tooltip, popover | `struxTooltip`, `struxPopover` | `tooltip/script.blade.php` | WAI-ARIA tooltip; disclosure on `popover="auto"` |
| Select | `struxSelect` | `select/script.blade.php` | WAI-ARIA select-only and editable combobox |

### The recipe

1. **Find the pattern.** Read the WAI-ARIA Authoring Practices pattern for
   the widget (roles, states, the full keyboard map) before writing markup.
   A widget without an APG pattern is a disclosure or a non-modal dialog.
2. **Write the markup in Blade.** The roles and the ARIA state the server
   knows (`aria-expanded="false"`, `aria-selected="true"` on the open tab)
   are in the HTML, so the page is right before Alpine starts. Content that
   starts hidden uses `x-cloak`, not `hidden`: a server-rendered `hidden`
   would be copied over an open region by a Livewire morph.
3. **Register the behaviour in `<name>/script.blade.php`**: a
   `<script @cspNonce>` that defines the component with `Alpine.data()`,
   guarded by a `window.__strux<Name>` flag, registering on `alpine:init`, or
   at once when Alpine is already running (`wire:navigate` doesn't fire
   `alpine:init` again). The component includes its script with
   `@once <x-strux::<name>.script /> @endonce`, and `layouts.app` includes it
   too, because a widget that first arrives in a Livewire update doesn't run
   the scripts inside it.
4. **Wire the markup to it** with names only: `x-data="struxThing"`,
   `x-on:click="thingToggle"`, `x-bind:aria-expanded="thingExpanded"`. Alpine's
   CSP build parses attributes, so no arrow functions, template literals,
   object literals or calls with arguments in them; put the logic in the
   component.
5. **Prefix every member with the widget's name** (`menuOpen`, `tabsSelect`,
   `selectChoose`). Alpine merges nested scopes, so a plain `show` or
   `close` in a tooltip answers calls meant for the tabs it sits in.
6. **Style state with ARIA and `data-*` variants**: `aria-expanded:`,
   `group-aria-expanded:`, `aria-selected:`, `data-[state=open]:`, `open:` and
   `backdrop:` for `<dialog>`. The look comes from the recipe book; motion
   is 120ms for small things, 200ms for panels, and off under
   `prefers-reduced-motion`.

### Things that float

Menus, tooltips, popovers and select lists open in the browser's **top
layer** (`popover="manual"`, or `popover="auto"` where the browser should
close it on Escape and outside clicks), so no `overflow` or stacking context
clips them. Position them with `window.struxPlaceFloating(anchor, floating,
options)`, the one placement the menus, tooltips, popovers and the select
share: on the placement's side, flipped to the side with room, height capped
when asked, shifted to stay in the window. It's defined by
`<x-strux::floating.script>`, which `layouts.app` loads and each of those
scripts loads first; a new floating widget's script does the same. Its
docblock lists the options and which widget uses which. Don't use
Livewire's bundled `x-anchor`: its Floating UI treats `container-type` as a
containing block (forms, card headers and field groups set it) and doesn't
know the top layer, so it misplaces anything inside them.

Escape closes the innermost thing only: call `preventDefault()` and
`stopPropagation()`, so a menu's Escape doesn't also close the dialog it's
in. Return focus to the trigger when a floating thing closes with focus
inside it.

### Livewire

- **Morphs keep Alpine state**, so state bound with `x-bind` survives a
  server update. Attributes a script sets directly don't: a `<dialog>`
  opened with `showModal()` is `wire:ignore.self`, or a morph would drop its
  `open`.
- **Ids are stable across renders**: from an `id` prop or a slug of a prop,
  never `uniqid()`, or every update breaks `aria-controls` and
  `aria-labelledby`.
- **Form values live in real controls.** A custom control keeps a native
  input or `<select>` with the value, so a plain form submits it and
  `wire:model` works with no app JavaScript: when the person chooses, set
  its value and dispatch `input` and `change` (and `blur` for `.blur`); when
  Livewire sets the value, the display follows (`struxSelect` intercepts the
  value setters and resyncs after each commit).
- **`wire:click` on an item still runs**: close the widget after the click,
  never instead of it.

### Test it

- **PHP** (`tests/Components/<Name>Test.php`): the structure the script
  relies on: roles, ARIA, ids, the Alpine component's name.
- **Browser** (`tests/Browser/`, see CONTRIBUTING.md): a fixture in
  `tests/Browser/fixtures/` and a spec that walks the pointer path and the
  full keyboard map, Escape and focus return, with `expectAccessible()` and
  `expectNoErrors()`, which fails on any CSP refusal. Run
  `npm run test:browser`.
- **Look at it** in both modes next to its closest sibling before review
  ([[design-review]]).

### A widget a product needs that Starstrux doesn't have

Starstrux removed the widgets no product used (datepicker, number and PIN
inputs, stepper, tree view, tag input, command palette). When a product
needs one, try the browser first (`<input type="date">`, `type="number"`,
`<details>`, `<dialog>`); if that isn't enough, build it with this recipe
as a Starstrux component, with its spec and browser test, in its own pull
request.

## Alpine under the strict CSP

Apps built on Starstrux run a strict Content Security Policy, and Livewire 4 ships the CSP-safe Alpine build (`csp_safe => true`; never import `alpinejs` or call `Alpine.start()`). Alpine expressions in markup can't use **arrow functions, template literals or bracket access**. Keep an expression to a property, a call or a toggle (`x-show="open"`, `@click="open = !open"`, `x-data="{ open: false }"`), and move anything bigger into a registered component, where ordinary JavaScript is fine. In a product, register it in `resources/js/app.js`:

```js
document.addEventListener('alpine:init', () => {
    Alpine.data('copyField', () => ({
        copied: false,
        copy(text) {
            navigator.clipboard.writeText(text).then(() => (this.copied = true));
        },
    }));
});
```

```blade
<div x-data="copyField">
    <x-strux::button variant="secondary-outline" size="sm" text="Copy ID" x-on:click="copy('{{ $record->id }}')" />
</div>
```

Livewire creates `<style>` elements in JavaScript (the `wire:navigate` progress bar, view transitions) with no nonce option, so a strict `style-src` blocks them and reports a violation on every page that navigates. The starter's `resources/js/csp-nonce.js`, imported first in `app.js`, stamps the request's nonce on every `<style>` created after boot; a product with its own `app.js` copies it from `resources/stubs/resources/js/`.

PHP inside `{{ }}` or `@js()` is rendered on the server, so bracket access there is fine. Starstrux components register their own Alpine components through their `.script` partials (`<x-strux::toast.script>`, `<x-strux::chart.script>`), nonce'd inline scripts. The design lint's `alpine-csp` rule catches the three patterns.

## Common pitfalls

### Don't conditionally open/close a component tag with `@if` / `@endif`

This pattern looks reasonable but breaks Blade's component compiler — it emits an orphan `<?php endif; ?>` and the compiled view produces empty output (silently — no error in tinker, just blank HTML):

```blade
{{-- BAD: produces broken compiled PHP --}}
@if ($effectiveTooltip)<x-strux::tooltip :text="$effectiveTooltip">@endif
    <button>...</button>
@if ($effectiveTooltip)</x-strux::tooltip>@endif
```

The fix: make the wrapped component a **passthrough** when its driving prop is null, then always wrap unconditionally. The component file does the conditional internally, around plain HTML (which the compiler doesn't track for tag-balance):

```blade
{{-- tooltip/index.blade.php — passthrough when text is null --}}
@if (filled($text))
    <div x-data="struxTooltip" ...>
        {{ $slot }}
        <span role="tooltip" popover="manual" ...>{{ $text }}</span>
    </div>
@else
    {{ $slot }}
@endif
```

Then the caller always wraps:

```blade
{{-- GOOD: always wraps; tooltip is a no-op when $effectiveTooltip is null --}}
<x-strux::tooltip :text="$effectiveTooltip">
    <button>...</button>
</x-strux::tooltip>
```

This pattern (component-as-passthrough when its key prop is empty) is generally useful — apply it to any wrapper that should sometimes be transparent.

### Don't combine multiple display utilities on the same element

`hidden inline-block` on the same element is ambiguous — Tailwind's CSS source order decides the winner (typically `inline-block` wins, since `hidden` comes first alphabetically). Result: an element you thought was hidden is visible.

For elements whose visibility is toggled by Livewire (`wire:loading.inline-block`) or Alpine (`x-show`), keep the **default class string display-utility-free** and let the directive set the display value when active:

```blade
{{-- BAD: hidden + inline-block conflict; spinner always visible --}}
<span class="animate-spin inline-block hidden" wire:loading.inline-block></span>

{{-- GOOD: hidden by default; wire:loading.inline-block overrides to inline-block during load --}}
<span class="animate-spin hidden" wire:loading.inline-block></span>
```

### Nested `{{-- --}}` markers inside a docblock close it early

Already covered in the docblock guidance above — but worth restating because the failure mode is loud (Blade tries to evaluate example code as live PHP) and the cause is non-obvious. Use `// note` inside example blocks, never `{{-- note --}}`.

### List every `@aware` name in `@props` too

`@props` unsets each variable named after an attribute it doesn't list. So a name the component reads with `@aware` but leaves out of `@props` breaks when someone passes it to the component itself: the page fails with `Undefined variable`, or a fallback such as `$id ?? 'tabs'` quietly drops the value, and the attribute lands on the root element as well. Put `@aware` first, then list the same names in `@props` with a `null` default (the real default stays in `@aware`). The value passed to the component then wins over the parent's and stays off the root. `ComponentsTest` checks every component for this.

```blade
@aware(['id' => 'nav'])

@props([
    'id' => null,
    'url',
])
```

## Worked example: the card

Starstrux's card lives in `resources/views/components/card/`. Nine files, one root + eight children. Its proportions follow shadcn/ui's Card (see [[shadcnblocks-port]]): the root owns vertical rhythm (`py-5 gap-5`, one step tighter than shadcn's `py-6 gap-6`), each section owns horizontal padding (`px-6`).

### Before (single file, raw colors, string props)

```blade
@props(['title' => '', 'subtitle' => '', 'body' => '', 'link_href' => '', 'link_icon' => '', 'link_text' => ''])

<div class="flex flex-col bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-2xs rounded-xl">
    <div class="p-4">
        @if($title != '')
        <h3 class="font-semibold text-white dark:text-gray-200">{{ $title }}</h3>
        @endif
        ...
    </div>
</div>
```

Problems: title invisible in light mode (`text-white`), no `$attributes` merge, content locked into string props, raw palette colors with `dark:` doublets.

### After (root container)

`resources/views/components/card/index.blade.php`:

Simplified (the real file adds `size`, `as`, `section`, `glow`, `bg`):

```blade
<div data-slot="card" data-size="{{ $size }}" {{ $attributes->class([
    'group/card flex flex-col rounded-xl border bg-card text-foreground shadow-2xs dark:inset-shadow-[0_1px_0_var(--card-highlight)]',
    'gap-5 py-5' => $size === 'default',
    'gap-3.5 py-3.5' => $size === 'sm',
]) }}>
    {{ $slot }}
</div>
```

### Children

`card/header.blade.php` — a wrapping flex row: a `card.action` child sits at the right of the title's line and moves under the title only when it doesn't fit beside 12rem of it; the description and anything else take full lines (with `icon` it's a grid instead); `divider` adds an edge-to-edge border. Simplified:

```blade
@props(['divider' => false])

<div data-slot="card-header" {{ $attributes->class([
    'flex flex-wrap items-center gap-x-2 gap-y-1 px-6 group-data-[size=sm]/card:px-4',
    '[&>[data-slot=card-title]]:grow [&>[data-slot=card-title]]:basis-48 [&>[data-slot=card-action]]:order-1',
    '[&>:not([data-slot=card-title]):not([data-slot=card-action])]:basis-full [&>[data-slot=card-title]~:not([data-slot=card-action])]:order-2',
    'border-b border-card-divider pb-5 group-data-[size=sm]/card:pb-3.5' => $divider,
]) }}>
    {{ $slot }}
</div>
```

`card/title.blade.php`: dynamic heading tag via `as`, `h2` by default, or the level of the `<x-strux::page-body level="…">` around it (read with `@aware`). Its default size/weight lives in `resources/css/components/card.css` (components layer) so it beats the h1–h6 base defaults but loses to any utility a caller passes:

```blade
@aware(['level' => null])
@props(['level' => null, 'as' => null])

@php($as = filled($as) ? $as : 'h' . ($level ?: 2))

<{{ $as }} data-slot="card-title" {{ $attributes }}>
    {{ $slot }}
</{{ $as }}>
```

`card/subtitle.blade.php` — eyebrow text. Every uppercase label in the library uses the `eyebrow` utility (`resources/css/components/eyebrow.css`: the subtle grey, semibold, wider tracking (0.05em), no size) — never restate `uppercase tracking-* font-* text-*` in a wrapper:

```blade
<p {{ $attributes->class(['eyebrow text-xs']) }}>
    {{ $slot }}
</p>
```

`card/body.blade.php` — `flush` drops the side padding, for edge-to-edge tables (`padded` is a deprecated no-op kept for old callers):

```blade
@props(['flush' => false, 'padded' => true])

<div data-slot="card-content" {{ $attributes->class(['text-foreground leading-normal text-base', 'px-6 group-data-[size=sm]/card:px-4' => ! $flush]) }}>
    {{ $slot }}
</div>
```

`card/footer.blade.php` — mirror of header:

```blade
@props(['divider' => false])

<div data-slot="card-footer" {{ $attributes->class(['flex items-center px-6 group-data-[size=sm]/card:px-4', 'border-t border-card-divider pt-5 group-data-[size=sm]/card:pt-3.5' => $divider]) }}>
    {{ $slot }}
</div>
```

`card/link.blade.php` — branded link with trailing icon:

```blade
@props(['href', 'icon' => 'phosphor-arrow-right'])

<a
    href="{{ $href }}"
    {{ $attributes->class([
        'inline-flex items-center gap-x-1 text-sm font-semibold rounded-lg border border-transparent text-primary decoration-2 hover:text-primary-hover hover:underline focus:underline focus:outline-hidden focus:text-primary-focus disabled:opacity-50 disabled:pointer-events-none',
    ]) }}
>
    {{ $slot }}
    <x-icon name="{{ $icon }}" class="size-4 shrink-0" />
</a>
```

### Calling it

Slot-only (the existing call sites continue to work unchanged):

```blade
<x-strux::card>
    <h3 class="font-semibold text-foreground">Details</h3>
    <dl>...</dl>
</x-strux::card>
```

Composed with subcomponents:

```blade
<x-strux::card class="max-w-md">
    <x-strux::card.header divider>
        <x-strux::card.subtitle>Stats</x-strux::card.subtitle>
        <x-strux::card.title>Active users</x-strux::card.title>
    </x-strux::card.header>
    <x-strux::card.body>
        <p>1,247 today</p>
    </x-strux::card.body>
    <x-strux::card.footer>
        <x-strux::card.link href="{{ route('users.index') }}">View all</x-strux::card.link>
    </x-strux::card.footer>
</x-strux::card>
```

## Pre-commit checklist for a new wrapper

- [ ] It's in the right library: Starstrux for a general design-system part (changed in the Starstrux repository, never in `vendor/`), the product's `resources/views/components/` for a part that knows its models.
- [ ] Component lives in its own folder with `index.blade.php` (even standalone components — no flat `foo.blade.php` files).
- [ ] File opens with a `{{-- ... --}}` docblock listing props (with types/defaults), subcomponents, notes, and 2–3 examples.
- [ ] Root element merges `$attributes` (`->class([...])` or `->merge([...])`).
- [ ] All colors use semantic tokens — zero `dark:` variants for color, zero raw palette classes (`gray-*`, `cyan-*`, `white`, `black`).
- [ ] Content is in slots; props are only behavioral flags or required attributes.
- [ ] Required props declared without defaults so omission throws.
- [ ] Truthy `@if($x)` checks, not `@if($x !== '')`.
- [ ] An interactive component follows its WAI-ARIA pattern and the recipe under "Interactive components: building on Alpine": its script registered and included, members prefixed, ids stable, a morph-safe state, a browser test.
- [ ] No Alpine expression with an arrow function, a template literal or bracket access; anything bigger is an `Alpine.data()` component.
- [ ] Every appearance class comes from [[component-design]]'s recipe book or a composed component (no new tints, radii, heights or prop names).
- [ ] Tested in both light and dark mode at the consuming page; axe (WCAG 2.1 A/AA) clean in both.
- [ ] `python3 <design-review's folder>/scripts/design-lint.py resources/views/components/<name>` — no errors, warnings justified. (The folder is `.claude/skills/design-review/` in Starstrux, and `vendor/boldlygrow/starstrux/.claude/skills/design-review/` in a product.)
- [ ] Added a row to [[component-design]]'s catalog (`references/catalog.md`) and regenerated the component reference (`composer docs:components`) for a Starstrux component, or listed it in the product's own docs.
- [ ] For a Starstrux component that's new or whose look changed: captured its documentation screenshots again (`npm run docs:screenshots -- <page>`, its page's name in `docs/components/`) and committed `docs/images/components/` with it.

## Build / verify after edits

If a frontend change isn't reflected, the user needs `composer dev` (or `npm run dev`) running, or `npm run build` for a one-shot. After CSS-affecting changes, ask whether they're running the dev server. In a product, after a Starstrux update (`composer update boldlygrow/starstrux`), a rebuild picks up its views and CSS, because `app.css` scans the package's views with `@source`.

## Components index

Starstrux's components are listed by job in [[component-design]]'s catalog (`references/catalog.md`), and each one's full reference (props, slots, notes, examples) is its docblock, which `composer docs:components` turns into the documentation site's component pages. Sources are under the package root (`vendor/boldlygrow/starstrux/` in a product). A product's own components are listed in its docs (such as `docs/internal/components.md`).
