{{--
    <x-strux::dropdown.endpoint> — An API endpoint in an <x-strux::dropdown> menu:
    its title, the request as it's sent for the record the page is about,
    then a bordered Docs button for its page in the API reference, and
    whatever the default slot adds after it (an app's JSON button, which
    shows what the endpoint returns).

    Props
        title    string — the endpoint's title in the API reference         required
                 ("Describe a Workspace")
        request  string|null — the request, e.g.                             null
                 "GET /v1/workspaces/rswks_01…"
        docs     string|null — the endpoint's docs page (new tab)            null

    Slots
        default  more icon buttons after Docs, each role="menuitem"      optional
                 tabindex="-1" in the bordered secondary look
                 (btn btn-secondary btn-sm btn-icon-only)

    Notes
        The row isn't a link itself: its buttons are the menu items, as in
        <x-strux::dropdown.command>. Long requests wrap rather than widen the
        menu past the screen; give the dropdown a menuClass width such as
        "min-w-96".

    Example
        <x-strux::dropdown align="end" auto-close="outside" menu-class="min-w-96">
            <x-strux::dropdown.endpoint
                title="Describe a Workspace"
                request="GET /v1/workspaces/rswks_01hq8xyz"
                docs="https://docs.example.com/api/workspaces/describe-a-workspace"
            >
                <button type="button" role="menuitem" class="btn btn-secondary btn-sm btn-icon-only" wire:click="openJson(0)" title="View JSON">…</button>
            </x-strux::dropdown.endpoint>
        </x-strux::dropdown>
--}}
@props([
    'title',
    'request' => null,
    'docs' => null,
])

<div {{ $attributes->class(['hover:bg-dropdown-item-hover flex items-center gap-x-2 rounded-lg py-1.5 ps-3 pe-1']) }}>
    <div class="min-w-0 flex-1">
        <span class="text-dropdown-item-foreground block text-sm">{{ $title }}</span>
        @if (filled($request))
            <code class="text-subtle block font-mono text-xs [overflow-wrap:anywhere]">{{ $request }}</code>
        @endif
    </div>
    @if (filled($docs))
        <a
            role="menuitem"
            tabindex="-1"
            href="{{ $docs }}"
            target="_blank"
            rel="noopener noreferrer"
            class="btn btn-secondary btn-sm btn-icon-only"
            aria-label="Docs for {{ $title }}"
            title="View Docs"
        >
            <x-icon name="phosphor-book-open-text" class="size-4" aria-hidden="true" />
        </a>
    @endif
    {{ $slot }}
</div>
