{{--
    <x-strux::empty-data> — What a chart or data panel shows before it has
    data: a quiet illustration, a title, a line on why it's empty, and an
    optional action. It takes the place of the chart or list, with no card
    of its own.

    Props
        variant        'list' | 'donut' — the illustration                     'list'
                       list   three stacked skeleton rows, 12rem wide, for
                              wide panels and tab panels
                       donut  a 4rem ring in three greys, for chart cards
        title          string — what's missing                                 'No data'
        description    string — why it's empty and what fills it               null

    Slots
        default        the action, e.g. one <x-strux::button size="sm">        optional
        illustration   replaces the built-in illustration                      optional

    Notes
        Unlike <x-strux::empty-state> (an icon and a heading) and
        <x-strux::card-empty-state> (an icon in a circle, for a card body),
        this one sits exactly where the data would: inside a
        <x-strux::page-tabs.panel>, a <x-strux::location-card>, a
        <x-strux::marketshare-card>.

        The illustrations are drawn with surface and hairline tokens, so they
        follow light and dark mode, and are hidden from screen readers: the
        title and description say what they mean.

        It centres its content but sets no height: pass class="min-h-125" in
        a tab panel or class="h-full" to fill a card body.

    Examples
        <x-strux::empty-data
            class="min-h-125"
            title="No Usage Yet"
            description="Usage appears here once the first tenant on this plan signs in.">
            <x-strux::button size="sm" prefix-icon="phosphor-plus" text="Invite Tenant" />
        </x-strux::empty-data>

        <x-strux::empty-data
            variant="donut"
            class="h-full"
            description="The chart fills in after the first full day of traffic." />

        // Your own illustration
        <x-strux::empty-data title="No Results">
            <x-slot:illustration>
                <x-icon name="phosphor-chart-donut" class="mb-3 size-16 text-icon-subtle" aria-hidden="true" />
            </x-slot:illustration>
        </x-strux::empty-data>
--}}
@props([
    'variant' => 'list',
    'title' => 'No data',
    'description' => null,
])

@php
    // The skeleton rows step back as they stack: narrower and fainter.
    $rows = [
        'w-full',
        'w-11/12 opacity-70',
        'w-5/6 opacity-40',
    ];
@endphp

<div {{ $attributes->class(['flex flex-col items-center justify-center p-6 text-center']) }}>
    @isset($illustration)
        {{ $illustration }}
    @elseif ($variant === 'donut')
        <div class="mb-3 size-16 rotate-45 rounded-full border-8 border-base border-t-strong border-s-subtle" aria-hidden="true"></div>
    @else
        <div class="mb-5 flex w-48 flex-col items-center gap-1.5" aria-hidden="true">
            @foreach ($rows as $row)
                <div class="flex items-center gap-2.5 rounded-lg border border-base bg-base p-2 shadow-2xs {{ $row }}">
                    <span class="size-6 shrink-0 rounded-md bg-muted"></span>
                    <span class="flex flex-1 flex-col gap-1.5">
                        <span class="h-1.5 w-1/2 rounded-full bg-muted"></span>
                        <span class="h-1.5 w-5/6 rounded-full bg-muted"></span>
                    </span>
                </div>
            @endforeach
        </div>
    @endisset

    <p class="text-sm font-medium text-default">{{ $title }}</p>

    @if (filled($description))
        <p class="mt-1 max-w-sm text-sm font-normal text-subtle">{{ $description }}</p>
    @endif

    @if ($slot->isNotEmpty())
        <div class="mt-4 flex flex-wrap items-center justify-center gap-2">{{ $slot }}</div>
    @endif
</div>
