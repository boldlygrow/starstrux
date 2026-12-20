{{--
    <x-strux::crumb-trail> — A page title written as its breadcrumb: the
    parents as text links (<x-strux::text-link>, the accent), then the page itself
    in ink, separated by subtle slashes ("Okta / Groups / dept-eng").

    Inline content for a heading: <x-strux::page-header> puts it inside its
    <h1>, and a list page's Filament table heading renders it the same way, so
    the trail reads as the page's title, links and all.

    Props
        crumbs    list of ['label' => string, 'href' => ?string], outermost    []
                  first. A crumb without an href is plain text.

    Slot
        The page's own title.

    Examples
        <h1 class="text-h1 truncate">
            <x-strux::crumb-trail :crumbs="[['label' => 'Okta', 'href' => route('okta.overview')], ['label' => 'Groups', 'href' => route('okta.group.index')]]">dept-eng</x-strux::crumb-trail>
        </h1>
--}}
@props([
    'crumbs' => [],
])

@foreach ($crumbs as $crumb)
    @if (filled($crumb['href'] ?? null))
        <x-strux::text-link :href="$crumb['href']" class="font-medium">{{ $crumb['label'] }}</x-strux::text-link>
    @else
        <span class="text-subtle font-medium">{{ $crumb['label'] }}</span>
    @endif
    <span class="text-subtle px-1.5 font-normal" aria-hidden="true">/</span>
@endforeach
<span>{{ $slot }}</span>
