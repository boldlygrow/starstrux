{{--
    <x-strux::pagination> — Pagination as a bordered group of page buttons.

    Renders a <nav> of segmented buttons: Previous, page numbers (with ellipses
    when totalPages exceeds the visible window), and Next. Adjacent borders
    collapse via -space-x-px so the row reads as one segmented control.

    Three input modes (pick whichever fits the caller):

      1. Pass a Laravel paginator (most idiomatic for HTTP pages):
            <x-strux::pagination :paginator="$users" />
         currentPage / totalPages / per-page URLs are read off the paginator
         (via $paginator->url($page), which respects ->withQueryString()).

      2. Pass currentPage + totalPages + a urlPattern with a {page} placeholder
         for plain server-rendered pages:
            <x-strux::pagination :current-page="$page" :total-pages="$pages"
                          url-pattern="/users?page={page}" />

      3. Pass currentPage + totalPages + a linkResolver closure, e.g. when the
         URL needs route() with extra params:
            <x-strux::pagination :current-page="$page" :total-pages="$pages"
                          :link-resolver="fn ($p) => route('users.index', ['page' => $p])" />

      4. Pass currentPage + totalPages with no URL source — page numbers render
         as plain <button>s. Wire up navigation with wire:click on the root or
         on each button via $attributes (see Livewire example below).

    Props
        paginator       \Illuminate\Contracts\Pagination\LengthAwarePaginator|null    null
        currentPage     int                                                            1
        totalPages      int                                                            1
        urlPattern      string|null — substring "{page}" replaced with page #          null
        linkResolver    callable|null — fn (int $page): string                         null
        siblingCount    int — page links on each side of currentPage                   1
        boundaryCount   int — page links pinned at start/end                           1
        previousLabel   string — sm:block label next to the chevron                    'Previous'
        nextLabel       string — sm:block label next to the chevron                    'Next'

    Notes
        - Only renders when totalPages > 1 (or paginator->hasPages()). Otherwise
          the component is a no-op so callers don't need to guard the call site.
        - The bordered-group look is achieved with -space-x-px (collapse adjacent
          borders) plus first:rounded-s-lg / last:rounded-e-lg on each cell so
          only the outer corners stay rounded.
        - Disabled previous/next when on the boundary uses `disabled` +
          `aria-disabled="true"` on a <button>, or `aria-disabled="true"` +
          tabindex="-1" + pointer-events-none on an <a> (anchors can't be
          disabled with the disabled attribute).
        - The active page button carries aria-current="page".
        - $attributes are merged onto the root <nav> — pass wire:* / x-data /
          extra classes there. Per-button wire:click is handled below in
          button mode by emitting wire:click="gotoPage(N)" only when no URL
          source is provided AND a wire:click attribute pattern is requested.

    Examples
        // Eloquent paginator, controller-rendered page
        <x-strux::pagination :paginator="$users" />

        // URL pattern (plain Blade page, query-string pagination)
        <x-strux::pagination
            :current-page="$page"
            :total-pages="$pages"
            url-pattern="/audit-logs?page={page}"
        />

        // Closure resolver (route helper with extra params)
        <x-strux::pagination
            :current-page="$currentPage"
            :total-pages="$totalPages"
            :link-resolver="fn (int $p) => route('workspaces.show.users',
                ['workspace' => $workspace, 'page' => $p])"
        />

        // Livewire component — buttons, no URLs; caller defines gotoPage($page)
        <x-strux::pagination
            :current-page="$this->page"
            :total-pages="$this->totalPages"
            wire:click="gotoPage($event.target.dataset.page)"
        />

        // Or in a Livewire view backed by a paginator (paginator drives URLs;
        // for SPA-style nav prefer the buttons-only mode above):
        <x-strux::pagination :paginator="$this->users" class="mt-6" />
--}}
@props([
    'paginator' => null,
    'currentPage' => 1,
    'totalPages' => 1,
    'urlPattern' => null,
    'linkResolver' => null,
    'siblingCount' => 1,
    'boundaryCount' => 1,
    'previousLabel' => 'Previous',
    'nextLabel' => 'Next',
])

@php
    // Derive currentPage / totalPages / URL resolver from the paginator if given.
    if ($paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator) {
        $currentPage = (int) $paginator->currentPage();
        $totalPages = (int) $paginator->lastPage();
        $linkResolver ??= fn (int $page): string => $paginator->url($page);
    }

    $currentPage = max(1, (int) $currentPage);
    $totalPages = max(1, (int) $totalPages);

    // Single-page or empty paginator: render nothing so callers don't have to guard.
    $shouldRender = $totalPages > 1;

    // Resolve a URL for a given page, or null in buttons-only mode.
    $resolveUrl = function (int $page) use ($linkResolver, $urlPattern): ?string {
        if (is_callable($linkResolver)) {
            return (string) $linkResolver($page);
        }
        if (filled($urlPattern)) {
            return str_replace('{page}', (string) $page, $urlPattern);
        }
        return null;
    };

    // Build the visible page list with ellipses.
    // Strategy: always include first $boundaryCount + last $boundaryCount,
    // plus a window of $siblingCount around $currentPage. Insert '...' between
    // non-adjacent groups.
    $boundaryCount = max(0, (int) $boundaryCount);
    $siblingCount = max(0, (int) $siblingCount);

    $start = max(1, $currentPage - $siblingCount);
    $end = min($totalPages, $currentPage + $siblingCount);

    $pages = [];
    // Leading boundary
    for ($i = 1; $i <= min($boundaryCount, $totalPages); $i++) {
        $pages[] = $i;
    }
    // Gap between leading boundary and window
    if ($start > $boundaryCount + 1) {
        $pages[] = '...';
    } elseif ($start === $boundaryCount + 1) {
        // No gap — start adjacent to boundary; nothing to insert.
    }
    // Window
    for ($i = max($start, $boundaryCount + 1); $i <= min($end, $totalPages - $boundaryCount); $i++) {
        $pages[] = $i;
    }
    // Gap between window and trailing boundary
    if ($end < $totalPages - $boundaryCount) {
        $pages[] = '...';
    }
    // Trailing boundary
    for ($i = max($totalPages - $boundaryCount + 1, $end + 1); $i <= $totalPages; $i++) {
        $pages[] = $i;
    }

    // Shared per-cell classes (bordered-group look). first:/last: pin only the
    // outer corners; -space-x-px on the parent collapses shared borders.
    $cellBase = 'min-h-9.5 min-w-9.5 inline-flex justify-center items-center text-sm border border-line-2 text-foreground first:rounded-s-lg last:rounded-e-lg focus:outline-hidden disabled:opacity-50 disabled:pointer-events-none';
    $cellInteractive = 'hover:bg-muted-hover focus:bg-muted-focus';
    $cellChevron = 'gap-x-1.5 py-2 px-2.5';
    $cellNumber = 'py-2 px-3';
    $cellActive = 'bg-surface-1';
    $cellEllipsis = 'select-none cursor-default';

    $prevPage = max(1, $currentPage - 1);
    $nextPage = min($totalPages, $currentPage + 1);
    $prevDisabled = $currentPage <= 1;
    $nextDisabled = $currentPage >= $totalPages;

    $prevHref = $prevDisabled ? null : $resolveUrl($prevPage);
    $nextHref = $nextDisabled ? null : $resolveUrl($nextPage);
@endphp

@if ($shouldRender)
<!-- Pagination -->
<nav
    aria-label="Pagination"
    {{ $attributes->class(['flex items-center -space-x-px']) }}
>
    {{-- Previous --}}
    @if ($prevHref)
        <a
            href="{{ $prevHref }}"
            rel="prev"
            aria-label="Previous"
            data-page="{{ $prevPage }}"
            class="{{ $cellBase }} {{ $cellInteractive }} {{ $cellChevron }}"
        >
            <x-icon name="phosphor-caret-left" class="size-3.5 shrink-0" />
            <span class="hidden sm:block">{{ $previousLabel }}</span>
        </a>
    @else
        <button
            type="button"
            aria-label="Previous"
            data-page="{{ $prevPage }}"
            @disabled($prevDisabled)
            @if ($prevDisabled) aria-disabled="true" @endif
            class="{{ $cellBase }} {{ $cellInteractive }} {{ $cellChevron }}"
        >
            <x-icon name="phosphor-caret-left" class="size-3.5 shrink-0" />
            <span class="hidden sm:block">{{ $previousLabel }}</span>
        </button>
    @endif

    {{-- Page numbers + ellipses --}}
    @foreach ($pages as $entry)
        @if ($entry === '...')
            <span
                aria-hidden="true"
                class="{{ $cellBase }} {{ $cellNumber }} {{ $cellEllipsis }} text-muted-foreground"
            >&hellip;</span>
        @else
            @php $isActive = $entry === $currentPage; @endphp
            @php $href = $isActive ? null : $resolveUrl($entry); @endphp

            @if ($href)
                <a
                    href="{{ $href }}"
                    data-page="{{ $entry }}"
                    aria-label="Go to page {{ $entry }}"
                    class="{{ $cellBase }} {{ $cellInteractive }} {{ $cellNumber }}"
                >{{ $entry }}</a>
            @else
                <button
                    type="button"
                    data-page="{{ $entry }}"
                    @if ($isActive) aria-current="page" @endif
                    aria-label="{{ $isActive ? "Current page, page {$entry}" : "Go to page {$entry}" }}"
                    class="{{ $cellBase }} {{ $cellNumber }} {{ $isActive ? $cellActive : $cellInteractive }}"
                >{{ $entry }}</button>
            @endif
        @endif
    @endforeach

    {{-- Next --}}
    @if ($nextHref)
        <a
            href="{{ $nextHref }}"
            rel="next"
            aria-label="Next"
            data-page="{{ $nextPage }}"
            class="{{ $cellBase }} {{ $cellInteractive }} {{ $cellChevron }}"
        >
            <span class="hidden sm:block">{{ $nextLabel }}</span>
            <x-icon name="phosphor-caret-right" class="size-3.5 shrink-0" />
        </a>
    @else
        <button
            type="button"
            aria-label="Next"
            data-page="{{ $nextPage }}"
            @disabled($nextDisabled)
            @if ($nextDisabled) aria-disabled="true" @endif
            class="{{ $cellBase }} {{ $cellInteractive }} {{ $cellChevron }}"
        >
            <span class="hidden sm:block">{{ $nextLabel }}</span>
            <x-icon name="phosphor-caret-right" class="size-3.5 shrink-0" />
        </button>
    @endif
</nav>
<!-- End Pagination -->
@endif
