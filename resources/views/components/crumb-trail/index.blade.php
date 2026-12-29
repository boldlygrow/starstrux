{{--
    <x-strux::crumb-trail> — A page title written as its breadcrumb: the
    parents as text links (<x-strux::text-link>, the accent), then the page itself
    in ink, separated by subtle slashes ("Okta / Groups / dept-eng").

    The content of a heading: <x-strux::page-header> puts it inside its
    <h1>, and a list page's Filament table heading renders it the same way, so
    the trail reads as the page's title, links and all.

    Props
        crumbs    list of ['label' => string, 'href' => ?string], outermost    []
                  first. A crumb without an href is plain text.

    Slot
        The page's own title.

    Notes
        The trail keeps to one line, and the page's own name stays whole:
        when room runs out the parents give way first. Each one shortens
        with an ellipsis, to no less than 24px so it stays a target, and
        when even that doesn't fit, the outermost go out of sight first.
        The title shortens only when it alone is wider than the heading.

        In a heading that's a container named `crumb-trail`
        (`@container/crumb-trail`, as the page header's <h1> is), while the
        heading is narrower than 24rem (on a phone, and beside the nav panel
        in a small window) only the nearest parent shows, as the way back
        one level up, and the whole trail steps down a size, to 14px
        (`text-base`) from the page header's 16px, its weights unchanged.

    Examples
        <h1 class="@container/crumb-trail text-h1 truncate">
            <x-strux::crumb-trail :crumbs="[['label' => 'Okta', 'href' => route('okta.overview')], ['label' => 'Groups', 'href' => route('okta.group.index')]]">dept-eng</x-strux::crumb-trail>
        </h1>
--}}
@props([
    'crumbs' => [],
])

@php
    // The nearest parent stays when the heading is narrow; the others give way
    $nearest = array_key_last($crumbs);
@endphp

{{-- One row: the parents shrink, the outermost clipped first (from the start edge), while the title keeps its width.
     A narrow heading sets the whole trail a size down. --}}
<span data-slot="crumb-trail" class="flex min-w-0 items-center @max-sm/crumb-trail:text-base">
    @if ($crumbs !== [])
        <span data-slot="crumb-trail-parents" class="flex min-w-0 items-center justify-end overflow-hidden">
            @foreach ($crumbs as $i => $crumb)
                @if (filled($crumb['href'] ?? null))
                    <x-strux::text-link :href="$crumb['href']" @class(['min-w-6 truncate font-medium', '@max-sm/crumb-trail:hidden' => $i !== $nearest])>{{ $crumb['label'] }}</x-strux::text-link>
                @else
                    <span @class(['text-subtle min-w-6 truncate font-medium', '@max-sm/crumb-trail:hidden' => $i !== $nearest])>{{ $crumb['label'] }}</span>
                @endif
                {{-- The spaces around the slash, which a flex row would drop, kept inside it at the heading's weight --}}
                <span @class(['shrink-0 whitespace-pre', '@max-sm/crumb-trail:hidden' => $i !== $nearest]) aria-hidden="true"> <span class="text-subtle px-1.5 font-normal">/</span> </span>
            @endforeach
        </span>
    @endif
    <span data-slot="crumb-trail-title" class="max-w-full shrink-0 truncate">{{ $slot }}</span>
</span>
