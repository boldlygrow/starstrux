{{--
    <x-strux::choice-list.group> — A titled group of choices in a
    <x-strux::choice-list>. The heading is a section title (with its rule);
    `toggle-all` adds buttons that tick or clear the whole group, one per
    column in a matrix.

    Props
        heading        string — the group's title                              null
        description    string — a line under the title                         null
        toggleAll      bool — add Toggle All: one button per column in a       false
                       matrix, one for the group otherwise
        bodyClass      string — classes for the wrapper around the items,      null
                       replacing the default: hairlines between matrix rows,
                       a 16px stack otherwise. E.g. 'grid sm:grid-cols-2
                       gap-x-10 gap-y-6' for two columns of switches

    Slots
        default        <x-strux::choice-list.item> children

    Notes
        Takes `columns` from the list around it (@aware); don't pass it here.

        The group is role="group", named by its heading, so screen readers
        announce it on entering.

        Toggle All ticks every enabled choice in the group (in its column, in
        a matrix), or clears them all when they're all ticked already, and
        sends each input it changes a bubbling `change` event so wire:model
        and x-model follow. It finds inputs by `data-strux-choice` and
        `data-strux-choice-col`. The behaviour is the `struxChoiceGroup`
        Alpine component in <x-strux::choice-list.script>, which a group with
        `toggle-all` includes once per page. In a matrix the buttons show
        from the md breakpoint, where the columns do.

    Examples
        <x-strux::choice-list.group heading="Webhooks" toggle-all>
            <x-strux::choice-list.item label="Delivery Failing"
                description="A webhook endpoint failed 5 times in a row."
                :controls="[['name' => 'webhooks_email', 'checked' => true], 'webhooks_desktop', 'webhooks_mobile']" />
        </x-strux::choice-list.group>

        // Two columns of switches
        <x-strux::choice-list.group heading="Product Email" description="What Redshirt sends to your inbox."
            body-class="grid items-start gap-y-6 sm:grid-cols-2 sm:gap-x-10">
            <x-strux::choice-list.item control="switch" name="weekly_summary" checked label="Weekly Summary" description="Sent on Mondays." />
            <x-strux::choice-list.item control="switch" name="release_notes" label="Release Notes" description="Sent at most once a month." />
        </x-strux::choice-list.group>
--}}
@aware([
    'columns' => [],
])

@props([
    'columns' => null,
    'heading' => null,
    'description' => null,
    'toggleAll' => false,
    'bodyClass' => null,
])

@php
    $cols = collect($columns)->map(fn ($col) => is_array($col) ? $col : ['label' => $col])->values()->all();
    $matrix = count($cols) > 0;

    $template = match (count($cols)) {
        1 => 'md:grid-cols-[minmax(0,1fr)_7rem]',
        2 => 'md:grid-cols-[minmax(0,1fr)_repeat(2,7rem)]',
        3 => 'md:grid-cols-[minmax(0,1fr)_repeat(3,7rem)]',
        4 => 'md:grid-cols-[minmax(0,1fr)_repeat(4,7rem)]',
        default => '',
    };

    $bodyClass ??= $matrix ? 'divide-y divide-subtle' : 'flex flex-col gap-4';

    // A link-style action on the card surface: accent text, 5.2:1 in light
    // mode and 5.9:1 in dark. 24px tall for the target size.
    $toggleClass = 'inline-flex h-6 shrink-0 items-center rounded-sm px-1 text-xs font-medium text-primary underline-offset-3 hover:text-primary-hover hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control';
@endphp

<div
    @if (filled($heading)) role="group" aria-label="{{ $heading }}" @endif
    @if ($toggleAll) x-data="struxChoiceGroup" @endif
    {{ $attributes->class(['flex flex-col']) }}
>
    @if ($matrix)
        <div class="grid grid-cols-1 items-center gap-x-4 {{ $template }}">
            <div class="min-w-0">
                @if (filled($heading))
                    <x-strux::divider-hr-labeled variant="section" as="h3" spacing="sm">{{ $heading }}</x-strux::divider-hr-labeled>
                @endif
                @if (filled($description))
                    <p class="mb-1 text-sm font-normal text-subtle">{{ $description }}</p>
                @endif
            </div>

            @foreach ($cols as $index => $col)
                <div class="hidden justify-center md:flex">
                    @if ($toggleAll)
                        <button type="button" class="{{ $toggleClass }}" x-on:click="toggleAll({{ $index }})">
                            Toggle All<span class="sr-only">: {{ $col['label'] ?? '' }}</span>
                        </button>
                    @endif
                </div>
            @endforeach
        </div>
    @elseif (filled($heading) || filled($description) || $toggleAll)
        <div class="mb-4 flex flex-col">
            @if (filled($heading))
                <x-strux::divider-hr-labeled variant="section" as="h3" spacing="sm">{{ $heading }}</x-strux::divider-hr-labeled>
            @endif

            @if (filled($description) || $toggleAll)
                <div class="flex items-start justify-between gap-4">
                    @if (filled($description))
                        <p class="text-sm font-normal text-subtle">{{ $description }}</p>
                    @endif
                    @if ($toggleAll)
                        <button type="button" class="{{ $toggleClass }} ms-auto" x-on:click="toggleAll()">Toggle All</button>
                    @endif
                </div>
            @endif
        </div>
    @endif

    <div class="{{ $bodyClass }}">
        {{ $slot }}
    </div>

    @if ($toggleAll)
        @once
            <x-strux::choice-list.script />
        @endonce
    @endif
</div>
