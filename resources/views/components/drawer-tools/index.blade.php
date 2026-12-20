{{--
    <x-strux::drawer-tools> — The icon buttons a drawer shows beside its close
    button: View {Record}, a link to the record's own page, and Copy Link,
    which copies that page's address; or Download, for a drawer that shows a
    file (a record's JSON). Built for Filament slide-overs
    (RecordActions::preview() renders it at the top of the drawer's content);
    components/filament.css lifts it into the header row, beside the ✕.

    Props
        url            string|null — the record's page; without it there's
                       no View or Copy Link                              null
        recordLabel    string — what the record is ("User"), for the
                       "View User" label                                 'Record'
        download       string|null — a file to download, shown as a
                       cloud-arrow-down button                           null
        downloadLabel  string — the download button's name               'Download'

    Notes
        Copying runs in the `copyLink` Alpine component (registered by
        drawer-tools.script, which <x-strux::layouts.app> always loads, since a
        drawer arrives in a Livewire update). It works under the CSP-safe Alpine
        build: the markup only calls copy(). "Link Copied" shows for two
        seconds in a polite live region, so screen readers hear it too.

    Examples
        <x-strux::drawer-tools :url="route('directory.user.show', $user)" record-label="User" />
        <x-strux::drawer-tools :download="route('directory.user.json', $user)" download-label="Download JSON" />
--}}
@props([
    'url' => null,
    'recordLabel' => 'Record',
    'download' => null,
    'downloadLabel' => 'Download',
])

<div @if (filled($url)) x-data="copyLink" data-url="{{ $url }}" @endif {{ $attributes->class(['strux-drawer-tools']) }}>
    @if (filled($url))
        <span class="strux-drawer-tools-copied" role="status" aria-live="polite"><span x-show="copied" x-cloak>Link Copied</span></span>
    @endif
    @if (filled($download))
        <a href="{{ $download }}" class="kanban-icon-btn" aria-label="{{ $downloadLabel }}" title="{{ $downloadLabel }}" download>
            <x-icon name="phosphor-cloud-arrow-down" class="size-5" aria-hidden="true" />
        </a>
    @endif
    @if (filled($url))
        <a href="{{ $url }}" class="kanban-icon-btn" aria-label="View {{ $recordLabel }}" title="View {{ $recordLabel }}">
            <x-icon name="phosphor-frame-corners" class="size-5" aria-hidden="true" />
        </a>
        <button type="button" class="kanban-icon-btn" aria-label="Copy Link" title="Copy Link" x-on:click="copy()">
            <x-icon name="phosphor-link" class="size-5" aria-hidden="true" x-show="!copied" />
            <x-icon name="phosphor-check" class="size-5" aria-hidden="true" x-show="copied" x-cloak />
        </button>
    @endif
</div>

@once
    <x-strux::drawer-tools.script />
@endonce
