{{--
    <x-strux::talent-card.tags> — A wrapping row of skill tags. Pass `tags`
    and, optionally, a `limit`: the tags past it are counted on a "+N"
    button that shows them in a small panel.

    Props
        tags     array — the tags' labels                                   null
        limit    int — how many tags show in the row; null shows them all   null
        id       string — id of the "+N" button, which names the panel      from the tags

    Slots
        default  <x-strux::talent-card.tag>s of your own, used when `tags`   optional
                 is null (no "+N" then)

    Notes
        The panel is a disclosure in the `struxDropdown` Alpine component
        (data-hover): it opens while the pointer is over the button, and on
        click, Enter or Space, so it works from the keyboard and on touch
        screens; Escape closes it and returns to the button. It opens in the
        top layer, so a card's edge never clips it. The button is named by
        its text plus a visually hidden "more tags" ("+2 more tags"), and the
        script keeps its aria-expanded current, through Livewire updates too.

    Examples
        <x-strux::talent-card.tags :tags="['Kubernetes', 'Terraform', 'PostgreSQL', 'Go', 'Incident Response', 'GCP']" :limit="4" />

        <x-strux::talent-card.tags :tags="['Cloud SQL', 'Backups']" />

        // Your own tags
        <x-strux::talent-card.tags>
            <x-strux::talent-card.tag>Kubernetes</x-strux::talent-card.tag>
            <x-strux::talent-card.tag>On Call</x-strux::talent-card.tag>
        </x-strux::talent-card.tags>
--}}
@props([
    'tags' => null,
    'limit' => null,
    'id' => null,
])

@php
    $all = $tags === null ? null : array_values((array) $tags);
    $shown = $all;
    $hidden = [];

    if ($all !== null && $limit !== null && count($all) > (int) $limit) {
        [$shown, $hidden] = [array_slice($all, 0, (int) $limit), array_slice($all, (int) $limit)];
    }

    // Stable across renders: from the tags
    $buttonId = filled($id) ? $id : 'talent-tags-' . substr(md5(implode('|', array_map('strval', $all ?? []))), 0, 10);
@endphp

<div {{ $attributes->class(['flex flex-wrap items-center gap-1.5']) }}>
    @if ($all === null)
        {{ $slot }}
    @else
        @foreach ($shown as $tag)
            <x-strux::talent-card.tag>{{ $tag }}</x-strux::talent-card.tag>
        @endforeach

        @if ($hidden !== [])
            <div x-data="struxDropdown" data-dropdown data-disclosure data-hover data-state="closed" data-placement="bottom-start" data-offset="6" class="relative inline-flex">
                <button
                    type="button"
                    id="{{ $buttonId }}"
                    data-dropdown-trigger
                    aria-expanded="false"
                    aria-controls="{{ $buttonId }}-more"
                    class="inline-flex h-7 items-center rounded-md border border-base px-2 text-xs font-medium text-default transition-colors hover:bg-muted-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control"
                >
                    +{{ count($hidden) }}<span class="sr-only"> more tags</span>
                </button>

                <div
                    id="{{ $buttonId }}-more"
                    data-dropdown-menu
                    data-state="closed"
                    popover="manual"
                    role="group"
                    aria-labelledby="{{ $buttonId }}"
                    class="m-0 max-w-64 rounded-lg border border-base bg-raised p-2 text-inherit opacity-0 shadow-md transition-[opacity,display,overlay] transition-discrete duration-120 open:opacity-100 starting:open:opacity-0"
                >
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($hidden as $tag)
                            <x-strux::talent-card.tag>{{ $tag }}</x-strux::talent-card.tag>
                        @endforeach
                    </div>
                </div>
                @once
                    <x-strux::dropdown.script />
                @endonce
            </div>
        @endif
    @endif
</div>
