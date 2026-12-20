{{--
    <x-strux::stats-table.stat-card> — One block in an
    <x-strux::stats-table>'s stats column: a title, the period and how the
    figure changed, an optional link to the full report, then a body for
    legends, bars or plain numbers.

    Props
        title          string — what the block measures                       required
        subtitle       string — the period or context ("Last 7 days")         null
        delta          string — the change ("12.9%")                          null
        trend          'up' | 'down' — the change's direction: an arrow,      null
                       and the default tone (up is good, down is bad)
        tone           'positive' | 'negative' — override the tone when a     null
                       rise is bad news (churn, failures)
        actionLabel    string — a small button at the block's end             null
        actionHref     string — makes that button a link; without it, a       null
                       plain <button type="button">

    Slots
        default    the body, under the header: a two-column grid of
                   <x-strux::stats-table.stat-legend>, an
                   <x-strux::stats-table.split-bar>, an
                   <x-strux::stats-table.bar-list>, or <x-strux::stat> /
                   <x-strux::stat-cluster> for plain numbers

    Notes
        The change is text in the success or danger tone with an arrow;
        the arrow is hidden and a visually hidden "Up" or "Down" says the
        direction, so it isn't carried by colour alone.

        The action is <x-strux::button variant="ghost" size="sm"> with a
        trailing arrow. A link (actionHref) is the usual case; the button
        form does nothing by itself, so bind it from a wrapping element
        with Alpine (x-on:click) when you need it.

        Blocks have no edge of their own: <x-strux::stats-table.stat-group>
        draws the hairlines between them. The body's children are spaced
        12px apart.

    Examples
        <x-strux::stats-table.stat-card title="Plans" subtitle="Last 7 days"
            delta="12.9%" trend="down" actionLabel="View All" actionHref="/reports/plans">
            <div class="grid grid-cols-2 gap-2">
                <x-strux::stats-table.stat-legend value="1,301" label="Free" />
                <x-strux::stats-table.stat-legend value="509" label="Paid" swatch="striped" align="end" />
            </div>
            <x-strux::stats-table.split-bar :segments="[
                ['percent' => 72, 'label' => 'Free'],
                ['percent' => 28, 'label' => 'Paid', 'striped' => true],
            ]" />
        </x-strux::stats-table.stat-card>

        <x-strux::stats-table.stat-card title="Emails" subtitle="Last 7 days" delta="5%" trend="up">
            <div class="grid grid-cols-2 gap-2">
                <x-strux::stats-table.stat-legend value="89" label="Sent" swatch="bg-primary" />
                <x-strux::stats-table.stat-legend value="71" label="Opened" swatch="bg-surface-1" align="end" />
            </div>
            <x-strux::stats-table.split-bar variant="dots" :count="19" :filled="12" label="12 of 19 emails opened" />
        </x-strux::stats-table.stat-card>

        // Plain numbers through the stat components
        <x-strux::stats-table.stat-card title="Engagement">
            <x-strux::stat-cluster>
                <x-strux::stat-cluster.supporting value="1,810" label="Subscribers" />
                <x-strux::stat-cluster.primary value="86%" label="Open Rate" :threshold="86" />
            </x-strux::stat-cluster>
        </x-strux::stats-table.stat-card>
--}}
@props([
    'title',
    'subtitle' => null,
    'delta' => null,
    'trend' => null,
    'tone' => null,
    'actionLabel' => null,
    'actionHref' => null,
])

@php
    $negative = ($tone ?? ($trend === 'down' ? 'negative' : 'positive')) === 'negative';
    $deltaInk = $negative
        ? 'text-red-700 dark:text-red-300'
        : 'text-emerald-700 dark:text-emerald-300';
@endphp

<div {{ $attributes->class(['flex flex-col gap-3 p-4']) }}>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-sm font-medium text-default">{{ $title }}</p>

            @if (filled($subtitle) || filled($delta))
                <p class="mt-0.5 flex flex-wrap items-center gap-x-2 text-xs">
                    @if (filled($subtitle))
                        <span class="font-normal text-subtle">{{ $subtitle }}</span>
                    @endif

                    @if (filled($delta))
                        <span class="inline-flex items-center gap-0.5 font-medium tabular-nums {{ $deltaInk }}">
                            @if (filled($trend))
                                <x-icon :name="$trend === 'down' ? 'phosphor-arrow-down' : 'phosphor-arrow-up'" class="size-3.5 shrink-0" aria-hidden="true" />
                                <span class="sr-only">{{ $trend === 'down' ? 'Down' : 'Up' }}</span>
                            @endif
                            {{ $delta }}
                        </span>
                    @endif
                </p>
            @endif
        </div>

        @if (filled($actionLabel))
            <x-strux::button
                :as="filled($actionHref) ? 'a' : 'button'"
                :href="$actionHref"
                variant="ghost"
                size="sm"
                suffix-icon="phosphor-arrow-up-right"
                :text="$actionLabel"
                class="shrink-0"
            />
        @endif
    </div>

    {{ $slot }}
</div>
