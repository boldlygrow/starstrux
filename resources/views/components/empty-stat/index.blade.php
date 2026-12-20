{{--
    <x-strux::empty-stat> — A dashboard number tile that reads well at zero:
    the label, the figure (0 until data arrives), an optional icon tile and a
    supporting line. It stays the right tile once real numbers arrive.

    Props
        label    string — what is counted                                required
        value    string|int — the figure                                 '0'
        sub      string|null — the line under the figure: how the data
                 arrives, or the change since the last period            null
        icon     icon name|null — a neutral 38px tile at the end         null

    Slots
        default  more for the supporting line, after `sub`: a trend
                 <x-strux::badge>                                        optional

    Notes
        A small <x-strux::card> holding an <x-strux::stat>, so the label is an
        eyebrow and the figure mono with tabular digits, like every other
        number in the product. Use <x-strux::stat> on its own inside a surface
        you already have; use this when the tile is the surface. The icon is
        decorative. Attributes merge onto the card.

    Examples
        <x-strux::empty-stat label="Active Tenants" icon="phosphor-buildings"
            sub="Counted once a customer redeems a trial link." />

        <x-strux::empty-stat label="Deploys This Week" icon="phosphor-rocket-launch" />

        // Once data lands, with a trend badge
        <x-strux::empty-stat label="Open Requests" value="128" icon="phosphor-tray" sub="since 2026-10-01">
            <x-strux::badge tone="success" size="sm">+12%</x-strux::badge>
        </x-strux::empty-stat>
--}}
@props([
    'label',
    'value' => '0',
    'sub' => null,
    'icon' => null,
])

<x-strux::card size="sm" {{ $attributes }}>
    <x-strux::card.body class="flex items-start gap-3">
        <div class="flex min-w-0 grow flex-col gap-2">
            <x-strux::stat :value="$value" :label="$label" size="sm" />

            @if (filled($sub) || $slot->isNotEmpty())
                <div class="flex flex-wrap items-center gap-2">
                    @if (filled($sub))
                        <p class="text-xs font-normal text-subtle">{{ $sub }}</p>
                    @endif
                    {{ $slot }}
                </div>
            @endif
        </div>

        @if (filled($icon))
            <span class="flex size-9.5 shrink-0 items-center justify-center rounded-lg bg-muted text-icon" aria-hidden="true">
                <x-icon :name="$icon" class="size-5" />
            </span>
        @endif
    </x-strux::card.body>
</x-strux::card>
