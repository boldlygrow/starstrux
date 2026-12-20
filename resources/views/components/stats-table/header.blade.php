{{--
    <x-strux::stats-table.header> — The toolbar across the top of an
    <x-strux::stats-table>: a heading with an optional count and actions,
    then a row with search at the start and filters at the end.

    Both rows wrap on narrow screens. A hairline separates the toolbar from
    the panel below.

    Props
        title    string — the heading                                         required
        count    string|int — a total shown in a count pill after the         null
                 title (0 shows; null hides it)
        as       'h1' | 'h2' | 'h3' — the heading element                     'h2'

    Slots
        actions    buttons at the end of the heading row
                   (<x-strux::button size="sm">)
        search     a search control, e.g. <x-strux::input type="search">
                   with a magnifying-glass icon
        filters    filter controls at the end of the second row, e.g.
                   <x-strux::select>

    Notes
        The count is part of the heading's text ("Subscribers 1,810"), so
        it's read with the title. The second row only renders when there's
        a search or a filter.

    Examples
        <x-strux::stats-table.header title="Subscribers" count="1,810">
            <x-slot:actions>
                <x-strux::button size="sm" prefixIcon="phosphor-plus" text="Add Subscriber" as="a" href="/subscribers/create" />
            </x-slot:actions>

            <x-slot:search>
                <x-strux::input name="q" type="search" placeholder="Search subscribers" aria-label="Search subscribers" icon="phosphor-magnifying-glass" />
            </x-slot:search>

            <x-slot:filters>
                <x-strux::select name="state" placeholder="All states" :options="[
                    'active' => 'Active', 'paused' => 'Paused', 'pending' => 'Pending',
                ]" />
                <x-strux::select name="plan" placeholder="All plans" :options="[
                    'free' => 'Free', 'paid' => 'Paid',
                ]" />
            </x-slot:filters>
        </x-strux::stats-table.header>

        // Title only
        <x-strux::stats-table.header title="Audit Log" as="h1" />
--}}
@props([
    'title',
    'count' => null,
    'as' => 'h2',
])

@php
    $tag = in_array($as, ['h1', 'h2', 'h3'], true) ? $as : 'h2';
@endphp

<div {{ $attributes->class(['flex flex-col gap-3 border-b border-base px-4 py-3']) }}>
    <div class="flex flex-wrap items-center justify-between gap-2">
        <{{ $tag }} class="flex items-center gap-2 text-lg font-semibold text-default">
            {{ $title }}
            @if (! is_null($count))
                <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-surface px-1.5 text-xs font-semibold tabular-nums text-surface-foreground">{{ $count }}</span>
            @endif
        </{{ $tag }}>

        @isset($actions)
            <div class="flex flex-wrap items-center gap-2">
                {{ $actions }}
            </div>
        @endisset
    </div>

    @if (isset($search) || isset($filters))
        <div class="flex flex-wrap items-center gap-2">
            @isset($search)
                <div class="min-w-0">
                    {{ $search }}
                </div>
            @endisset

            @isset($filters)
                <div class="ms-auto flex flex-wrap items-center gap-2">
                    {{ $filters }}
                </div>
            @endisset
        </div>
    @endif
</div>
