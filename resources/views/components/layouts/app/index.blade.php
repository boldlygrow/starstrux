{{--
    <x-strux::layouts.app> — The signed-in shell: the app's icon rail, its
    section nav, then the page in <main>. The app owns its navigation and
    passes it in, so the layout has no app classes in it.

    Props
        title       string — the page title, before the app's name in <title>  ''
        responsive  bool — show the page on phones and in narrow windows,    true, unless
                    below `md`. False shows the narrow-window fallback       `mobile` is
                    there instead                                            filled

    Slots
        default   the page: its <x-strux::page-header> first, then its
                  <x-strux::page-body> (`flush` for a table edge to edge).
                  From `md` up the header sits on the shell, its 60px title
                  row continuing the nav panel header's line and its 44px bar
                  (the tabs, or a record's IDs and state) the panel's bar, and
                  the page-body fills the rest under it, scrolling on its own,
                  its cards on the shell (`narrow` for a light page).
                  A Livewire page puts both in its root, so its header's
                  wire: actions and updates stay in the component. A page
                  with no page-body keeps <main> as the inset, the header
                  inside it. Below `md` the page is edge to edge and the
                  document scrolls
        header    older (0.2.4): the page header, for a controller page; the
                  layout then draws the inset around the default slot. Not
                  for a Livewire page: a slot renders outside the component,
                  so its wire: actions and updates never reach the header
        rail      the 64px icon rail: an <x-strux::app-sidebar.rail>
        nav       the section's 260px nav panel: an <x-strux::app-sidebar.panel>.
                  Leave it out for a page with no section nav. Docked from
                  `lg`, a drawer below it; the rail's toggle hides, shows and
                  opens it
        head      replaces the default @vite(['resources/css/app.css',
                  'resources/js/app.js']) in <head>
        topbar    replaces the top bar the layout draws below `md`, where the
                  rail and nav are hidden: a menu button that opens them in
                  a drawer, and the app's logo, linked home. A button of
                  yours with `data-strux-nav-toggle` opens the same drawer
        mobile    what to show below `md` instead of the page

    Notes
        The app's name, description and link-preview image come from
        config/starstrux.php (see BoldlyGrow\Starstrux\Identity). Dark mode
        follows the signed-in user's `ui_mode` attribute ('dark' unless it
        says 'light'); a user without the column gets dark. Favicons are
        linked for the files the app has in public/: favicon.png,
        favicon.svg and apple-touch-icon.png. Most apps wrap this in their own layout component that
        fills `rail` and `nav` once, so pages pass only the title and slot.

        The page renders once, in the one <main>, at every width, so a
        Livewire component on it mounts once, and so do the rail and nav:
        they sit in one <dialog>, docked or a drawer by the window's width.

        Phones: below `md` the page is full width under a top bar whose menu
        opens the rail and the nav panel together. The document scrolls, so
        Safari's toolbar gets out of the way. On a form page the header, with
        Save, stays in view instead of the top bar. Lay pages out so they fit
        (`grid sm:grid-cols-3`, not `grid grid-cols-3`); tables scroll
        sideways on their own.

        Tablets: `md` is 744px, so an iPad in portrait gets the shell, not
        the fallback. The nav panel is a drawer there, opened by the button
        <x-strux::app-sidebar.rail> has under its logomark
        (<x-strux::layouts.app.nav-toggle>); from `lg` that button hides the
        docked panel and the browser remembers it. An app whose own rail has
        no such button keeps the panel docked at every width. On a touch
        screen under 1280px everything is tighter (theme-compact.css), and in
        a short window (a tablet in landscape) the page header's title row
        scrolls away while its bar stays, except on a form page and over a
        flush list.

        An app that kept a phone header or drawer in `mobile` drops the slot:
        the layout has both now.

    Example
        <x-strux::layouts.app title="Directory Users">
            <x-slot:rail><x-nav.global /></x-slot:rail>
            <x-slot:nav><x-nav.directory /></x-slot:nav>
            <x-strux::page-header title="Directory Users">…</x-strux::page-header>
            <x-strux::page-body flush>{{ $this->table }}</x-strux::page-body>
        </x-strux::layouts.app>

        // A top bar of your own on phones, its button opening the same drawer
        <x-strux::layouts.app title="Directory Users">
            <x-slot:rail><x-nav.global /></x-slot:rail>
            <x-slot:nav><x-nav.directory /></x-slot:nav>
            <x-slot:topbar>
                <header class="flex h-14 items-center justify-between px-3">
                    <a href="{{ url('/') }}"><x-strux::logomark /></a>
                    <x-strux::button variant="ghost" icon="phosphor-list" aria-label="Menu" aria-haspopup="dialog" data-strux-nav-toggle />
                </header>
            </x-slot:topbar>
            <x-strux::page-header title="Directory Users" />
        </x-strux::layouts.app>
--}}
@props([
    'title' => '',
    'responsive' => null,
])

@php
    $appName = \BoldlyGrow\Starstrux\Identity::name();
    $appDescription = \BoldlyGrow\Starstrux\Identity::description();
    $ogImage = \BoldlyGrow\Starstrux\Identity::image('og_image');

    // The page shows at every width, unless the app fills `mobile` or passes `:responsive="false"`
    $responsive ??= ! isset($mobile);

    // The nav panel can be hidden, and is a drawer below `lg`, on a page whose rail has a button to bring it back:
    // <x-strux::app-sidebar.rail>'s own, or one the app put in its rail. Without one the panel stays docked from `md`.
    $navToggles = isset($nav) && isset($rail) && str_contains((string) $rail, 'data-strux-nav-toggle');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => \BoldlyGrow\Starstrux\Identity::mode() === 'dark'])>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @if ($appDescription)
        <meta name="description" content="{{ $appDescription }}">
    @endif
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $appName }}">
    @if ($appDescription)
        <meta property="og:description" content="{{ $appDescription }}">
    @endif
    <meta property="og:url" content="{{ url()->current() }}" />
    @if ($ogImage)
        <meta property="og:image" content="{{ $ogImage }}" />
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:image" content="{{ $ogImage }}">
    @endif
    <meta name="twitter:title" content="{{ $appName }}">

    <title>{{ $title ? "$title - " : '' }}{{ $appName }}</title>

    <link href="{{ url()->current() }}" rel="canonical" />
    @foreach (\BoldlyGrow\Starstrux\Identity::favicons() as $favicon)
        <link {{ new \Illuminate\View\ComponentAttributeBag($favicon) }}>
    @endforeach

    @googlefonts(['nonce' => Illuminate\Support\Facades\Vite::cspNonce()])
    @googlefonts(['font' => 'mono', 'nonce' => Illuminate\Support\Facades\Vite::cspNonce()])
    {{-- App-specific head content (Vite assets, additional meta, etc.) --}}
    @isset($head)
        {{ $head }}
    @else
        {{-- Filament needs no @filamentStyles/@filamentScripts here: its colour
             variables live in app.css and its package JS is imported by app.js,
             so both ship inside the Vite bundle. See resources/js/filament.js. --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endisset
    <x-strux::theme.style />
    @if (isset($rail) || isset($nav))
        {{-- In <head>, so a panel the person has hidden doesn't flash up first --}}
        <x-strux::layouts.app.nav-script />
    @endif
    @livewireStyles
</head>

{{-- Below `md` the document scrolls, so Safari's toolbar shrinks as you read. From `md` the shell fills the window and the
     page scrolls inside it. --}}
<body class="bg-background-1 flex min-h-dvh w-full flex-col md:h-dvh md:overflow-hidden">

    {{-- The shell: the global icon rail on the left, then the content column
         with the section nav beside the page. A row (not a stacked column) so
         the rail runs the full height beside the content. It holds the one
         <main>, so the page renders once at every width. --}}
    <div @class([
        'flex flex-1 md:overflow-hidden' => $responsive,
        'hidden md:flex md:flex-1 md:overflow-hidden' => ! $responsive,
    ]) @if ($navToggles) data-shell-has-nav @endif>

        {{-- Skip to main content (WCAG 2.4.1 — Bypass Blocks). Visually hidden
             until focused; jumps focus past the nav rail to the page's <main>. --}}
        <a class="bg-primary text-primary-foreground focus:outline-hidden focus-visible:ring-primary focus-visible:ring-offset-background-2 sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-50 focus:rounded-md focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus-visible:ring-2 focus-visible:ring-offset-2" href="#main">
            Skip to main content
        </a>

        {{-- Navigation: the 64px icon rail (level 1), then the section's
             260px panel (level 2), an <x-strux::app-sidebar.rail> and an
             <x-strux::app-sidebar.panel> the app passes in. Rendered once, in
             one <dialog> run by struxDialog (components/shell.css):
               from `lg`      both docked, as if the dialog weren't there
               `md` to `lg`   the rail docked; the rail's toggle opens the
                              dialog, the panel beside the rail over the page
               below `md`     both in the drawer, opened by the top bar
             A rail with no toggle keeps the panel docked from `md`.
             Docked, it's a group to a screen reader, not a dialog: the
             nav-script takes the role off while the drawer is open. --}}
        @if (isset($rail) || isset($nav))
            <dialog
                id="strux-shell-nav"
                data-shell-nav
                data-strux-dialog
                data-close-at="{{ $navToggles ? '64rem' : '46.5rem' }}"
                x-data="struxDialog"
                x-on:close="closed"
                x-on:keydown="keydown"
                x-on:pointerdown="press"
                x-on:click="release"
                wire:ignore.self
                tabindex="-1"
                role="group"
                aria-label="Navigation"
                class="overlay-dialog overlay-drawer fixed inset-y-0 start-0 end-auto m-0 h-full max-h-none max-w-[90vw] bg-subtle p-0 text-default outline-hidden open:flex"
            >
                @isset($rail)
                    {{-- With no nav panel beside it, the rail's logomark row draws the header's line too, so it runs
                         across the screen --}}
                    <div @class(['contents', '[&_[data-rail-header]]:border-b [&_[data-rail-header]]:border-base' => ! isset($nav)])>{{ $rail }}</div>
                @endisset
                @isset($nav)
                    <div data-shell-panel class="contents">{{ $nav }}</div>
                @endisset
            </dialog>
        @endif
        {{-- End of Navigation --}}

        {{-- Content Column --}}
        <div class="flex min-w-0 flex-1 flex-col md:overflow-hidden">

            {{-- Top Bar: below `md`, in place of the rail. It stays in view as
                 the page scrolls, except on a form page, whose header (with
                 Save) does instead. The app's `topbar` slot replaces it. --}}
            @if ($responsive && isset($topbar))
                <div data-shell-topbar class="sticky top-0 z-20 shrink-0 bg-subtle md:hidden">{{ $topbar }}</div>
            @elseif ($responsive && (isset($rail) || isset($nav)))
                <header data-shell-topbar class="sticky top-0 z-20 flex h-14 shrink-0 items-center gap-2 border-b border-base bg-subtle px-2 md:hidden">
                    <x-strux::button variant="ghost" icon="phosphor-list" aria-label="Menu" aria-haspopup="dialog" aria-controls="strux-shell-nav" aria-expanded="false" data-strux-nav-toggle />
                    <a href="{{ url('/') }}" class="flex min-w-0 items-center rounded-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control"><x-strux::logo height="h-6" /></a>
                </header>
            @endif

            <div class="flex flex-1 md:overflow-hidden">

                {{-- The page. From `md` up its header sits on the shell, its 60px title row from the window's top edge, so its
                     line meets the nav panel header's, and its 44px bar meets the panel's bar. Under it the page-body
                     fills the rest of the window and scrolls; it draws no surface, so the page's cards sit on the shell,
                     each with its own edge (a flush body is one panel for its table). A page draws both itself
                     (`data-shell="page"`): its <x-strux::page-header> first, then its <x-strux::page-body>
                     (resources/css/components/shell.css), so a Livewire page keeps its header inside its component. The
                     `header` slot (0.2.4) still works for a controller page: the layout then draws an inset around the
                     default slot. Below `md` the header and the body follow each other down the page, on the shell too. --}}
                <main
                    id="main"
                    tabindex="-1"
                    data-shell="{{ isset($header) ? 'slot' : 'page' }}"
                    class="flex min-w-0 flex-1 flex-col md:overflow-hidden"
                >
                    @isset($header)
                        <div data-shell-header class="shrink-0">{{ $header }}</div>
                        <div class="min-w-0 flex-1 md:m-2 md:overflow-y-auto md:rounded-xl md:bg-base md:ring-1 md:ring-border">
                            {{ $slot }}
                        </div>
                    @else
                        {{ $slot }}
                    @endisset
                </main>

            </div>


        </div>
        {{-- End of Content Column --}}

    </div>
    {{-- End of the shell --}}

    {{-- Narrow-window fallback, below `md` with `:responsive="false"` or a `mobile` slot:
         the app's `mobile` slot, or a message that the page needs a wider
         window. Never the page itself, which is already in <main>. --}}
    @unless ($responsive)
        <div class="md:hidden">
            @isset($mobile)
                {{ $mobile }}
            @else
                <x-strux::layouts.app.mobile-fallback />
            @endisset
        </div>
    @endunless
    {{-- End of the fallback --}}

    {{-- Filament toasts (Notification::make()->send()). Rendered only on pages
         where a Filament table, form or action component mounted — the slot
         above has already rendered, so FilamentCsp knows — because those are
         the pages that run Livewire's full (non-CSP) bundle that Filament's
         Alpine needs. A notification flashed before a redirect therefore
         shows on the next Filament page. Styling: components/filament.css. --}}
    @if (class_exists(\Filament\Notifications\Livewire\Notifications::class) && \BoldlyGrow\Starstrux\Filament\FilamentCsp::isRelaxed())
        @livewire('notifications')
    @endif

    {{-- Toasts on every page (\BoldlyGrow\Starstrux\Toast, or the strux-toast event).
         On a Filament page they're handed to Filament's notifications above,
         so the page has one stack. Styling: components/toast.css. --}}
    <x-strux::toast.container :forward-to-filament="\BoldlyGrow\Starstrux\Filament\FilamentCsp::isRelaxed()" />

    {{-- Alpine components that Starstrux parts need even when the part first
         arrives in a Livewire update (an inline script inside it wouldn't run).
         Diagrams are opt-in: <x-strux::flow> brings its own script, and a page
         whose diagram first arrives in a Livewire update includes
         <x-strux::flow.script /> itself. --}}
    <x-strux::code-block.script />
    <x-strux::chart.script />
    {{-- The placement the tooltips, selects and menus below share --}}
    <x-strux::floating.script />
    <x-strux::tooltip.script />
    <x-strux::select.script />
    <x-strux::choice-list.script />
    <x-strux::data-table.script />
    <x-strux::drawer-tools.script />
    <x-strux::app-sidebar.script />
    <x-strux::code-chip.script />
    {{-- The dialog engine: modals, drawers and the profile pane (struxDialog),
         collapsible sidebar groups, and the data-strux-open / -close triggers. --}}
    <x-strux::overlay.script />
    <x-strux::dropdown.script />
    <x-strux::tabs.script />
    <x-strux::disclosure.script />
    <x-strux::dismiss.script />
    <x-strux::form-repeater.script />

    {{-- Loads Livewire's runtime, which bundles and starts Alpine. Required here
         because plain Blade pages on this layout (e.g. the CLI setup step) render
         no Livewire component, so Livewire's automatic script injection never
         fires — and app.js no longer starts Alpine itself. Mirrors the guest and
         marketing layouts. --}}
    @livewireScripts

</body>

</html>
