{{--
    <x-strux::describe-card.item> — One detail in a describe-card: a small
    label above the value.

    Props
        label  string                                                   required
        value  string|null — used when the slot is empty                null
        mono   bool — IDs, dates and times in the mono face             false
        clamp  int|null — long text: light weight, cut to N lines       null
        more   string|null — with `clamp`, a "Show more" link here      null

    Slots
        default  The value: text, or inline pieces (avatar + name, badges,
                 a chip such as "UTC" or "in 7 days") — they wrap on one row.
        meta     small badges after the label, such as where the value
                 comes from (<x-strux::badge size="sm" variant="plain">Okta</…>)
        menu     <x-strux::dropdown.item> rows for this detail's actions,
                 behind a bordered "…" button at the end of the value row
--}}
@props([
    'label',
    'value' => null,
    'mono' => false,
    'clamp' => null,
    'more' => null,
])

@php
    $lines = is_numeric($clamp) ? max(1, min(6, (int) $clamp)) : null;
    $clampClass = match ($lines) {
        1 => 'line-clamp-1', 2 => 'line-clamp-2', 3 => 'line-clamp-3',
        4 => 'line-clamp-4', 5 => 'line-clamp-5', 6 => 'line-clamp-6',
        default => null,
    };
@endphp

@php
    $hasMeta = isset($meta) && $meta->isNotEmpty();
    $hasMenu = isset($menu) && $menu->isNotEmpty();
@endphp

<div {{ $attributes }}>
    <dt @class(['text-xs font-normal text-subtle', 'flex items-center gap-1.5' => $hasMeta])>{{ $label }}@if ($hasMeta){{ $meta }}@endif</dt>
    @if ($clampClass)
        <dd class="mt-0.5 text-sm font-normal">
            <span class="{{ $clampClass }}">{{ $slot->isNotEmpty() ? $slot : $value }}</span>
            @if (filled($more))
                <a href="{{ $more }}" class="mt-1 inline-block text-xs font-medium text-primary-700 underline underline-offset-4 hover:no-underline dark:text-primary-200">Show more</a>
            @endif
        </dd>
    @else
        <dd @class(['mt-1 flex flex-wrap items-center gap-2 text-sm font-medium [overflow-wrap:anywhere]', 'font-mono text-xs' => $mono])>
            {{ $slot->isNotEmpty() ? $slot : $value }}
            @if ($hasMenu)
                {{-- In the <dd>, so the <dl> stays valid: at the end of the value row --}}
                <x-strux::dropdown align="end" class="ms-auto" :label="$label . ' Actions'">
                    <x-slot:trigger>
                        <x-strux::button
                            variant="secondary"
                            size="sm"
                            icon="phosphor-dots-three-vertical"
                            data-dropdown-trigger
                            aria-haspopup="menu"
                            aria-expanded="false"
                            :aria-label="$label . ' Actions'"
                        />
                    </x-slot:trigger>
                    {{ $menu }}
                </x-strux::dropdown>
            @endif
        </dd>
    @endif
</div>
