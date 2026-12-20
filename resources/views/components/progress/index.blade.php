{{--
    <x-strux::progress> — Progress indicator. Three shapes via `variant`:
        • steps  — segmented horizontal bar showing N filled of M segments.
        • bar    — continuous horizontal bar filled to `percentage`.
        • gauge  — radial / circular ring with percentage in the center.

    Design choice (Option A): one component with a `variant` prop. All shapes share
    the same `color` / `percentage` semantics and the same root attributes contract,
    so a single entry point keeps the call site readable. Subcomponents would split
    a tiny surface in half for no real benefit.

    Props
        variant       'steps' | 'bar' | 'gauge'                                          'steps'
        percentage    int 0–100 — drives gauge/bar fill and steps progress when no       0
                      explicit `value`/`max` given. Clamped to [0, 100].
        value         int — completed steps (steps variant only). Falls back to          null
                      round(percentage / 100 * max) when null.
        max           int — total step count (steps variant only).                       4
        color         'primary' | 'success' | 'warning' | 'danger' — semantic            'primary'
                      preset, OR a hex string ('#ff0080') for full custom.
        size          'sm' | 'md' | 'lg' — controls bar height and ring stroke /         'md'
                      diameter. The bar variant runs slimmer than steps:
                      sm=h-1 (card hairline), md=h-1.5, lg=h-2.5 (usage meter).
        showLabel     bool — render the centered "%" label (gauge), the "N / M"          false
                      label (steps), or the trailing inline "%" (bar).

    Notes
        Semantic color tokens. The presets resolve to:
          primary  → bg-primary  / stroke="var(--primary)"
          success  → emerald 500
          warning  → amber 500
          danger   → bg-destructive / stroke="var(--destructive)"
        A hex value bypasses tokens and writes inline style — escape hatch only.

        The track uses `bg-surface-1` (steps) or stroke="var(--surface-1)" (gauge),
        both of which adapt automatically to dark mode.

        $attributes are merged onto the outermost element so callers can pass
        class, id, wire:*, x-data, ARIA, etc. The bar variant sizes to its
        container; when the root is itself a flex item, pass a width
        (class="w-1/2", "grow", …) or it will collapse.

        ARIA: each variant emits role="progressbar" with aria-valuenow / min / max
        — pass aria-label (or aria-labelledby) to name it for screen readers. It
        is the root for bar and gauge; for steps it is the row of segments, and
        the name is moved there for you.

    Examples
        <x-strux::progress :percentage="60" />

        <x-strux::progress variant="steps" :value="3" :max="5" color="success" showLabel aria-label="Setup steps done" />

        <x-strux::progress variant="bar" :percentage="38" size="sm" color="success" showLabel aria-label="38% complete" />

        <x-strux::progress variant="gauge" :percentage="72" size="lg" color="warning" showLabel />

        // Custom hex via prop
        <x-strux::progress variant="gauge" :percentage="40" color="#ec4899" />
--}}
@props([
    'variant' => 'steps',
    'percentage' => 0,
    'value' => null,
    'max' => 4,
    'color' => 'primary',
    'size' => 'md',
    'showLabel' => false,
])

@php
    $percentage = max(0, min(100, (int) $percentage));

    $isHex = is_string($color) && str_starts_with($color, '#');

    // Resolve color → Tailwind bg utility for steps and a stroke value for gauge.
    // Hex bypasses tokens (escape hatch).
    $bgClass = match (true) {
        $isHex => null,
        $color === 'success' => 'bg-emerald-500',
        $color === 'warning' => 'bg-amber-500',
        $color === 'danger' => 'bg-destructive',
        default => 'bg-primary',
    };

    $strokeColor = match (true) {
        $isHex => $color,
        $color === 'success' => '#10b981',
        $color === 'warning' => '#f59e0b',
        $color === 'danger' => 'var(--destructive)',
        default => 'var(--primary)',
    };

    $hexBgStyle = $isHex ? "background-color: {$color};" : '';
@endphp

@if ($variant === 'gauge')
    @php
        // Diameter, stroke width per size.
        [$diameter, $stroke, $textClass] = match ($size) {
            'sm' => [56, 4, 'text-xs'],
            'lg' => [120, 10, 'text-lg'],
            default => [88, 7, 'text-sm'],
        };

        $radius = ($diameter - $stroke) / 2;
        $circumference = 2 * M_PI * $radius;
        $offset = $circumference * (1 - $percentage / 100);
    @endphp

    <!-- Progress (gauge) -->
    <div
        {{ $attributes->class(['relative inline-flex items-center justify-center']) }}
        role="progressbar"
        aria-valuenow="{{ $percentage }}"
        aria-valuemin="0"
        aria-valuemax="100"
    >
        <svg
            class="-rotate-90"
            width="{{ $diameter }}"
            height="{{ $diameter }}"
            viewBox="0 0 {{ $diameter }} {{ $diameter }}"
            fill="none"
            aria-hidden="true"
        >
            <circle
                cx="{{ $diameter / 2 }}"
                cy="{{ $diameter / 2 }}"
                r="{{ $radius }}"
                stroke="var(--surface-1)"
                stroke-width="{{ $stroke }}"
            />
            <circle
                cx="{{ $diameter / 2 }}"
                cy="{{ $diameter / 2 }}"
                r="{{ $radius }}"
                stroke="{{ $strokeColor }}"
                stroke-width="{{ $stroke }}"
                stroke-linecap="round"
                stroke-dasharray="{{ $circumference }}"
                stroke-dashoffset="{{ $offset }}"
                style="transition: stroke-dashoffset 500ms ease-out;"
            />
        </svg>

        @if ($showLabel)
            <span class="absolute inset-0 flex items-center justify-center font-semibold text-foreground {{ $textClass }}">
                {{ $percentage }}%
            </span>
        @endif
    </div>
    <!-- End Progress -->
@elseif ($variant === 'bar')
    @php
        $heightClass = match ($size) {
            'sm' => 'h-1',
            'lg' => 'h-2.5',
            default => 'h-1.5',
        };
    @endphp

    <!-- Progress (bar) -->
    <div
        {{ $attributes->class(['flex items-center gap-x-1 whitespace-nowrap']) }}
        role="progressbar"
        aria-valuenow="{{ $percentage }}"
        aria-valuemin="0"
        aria-valuemax="100"
    >
        <div class="flex w-full {{ $heightClass }} bg-surface-1 rounded-full overflow-hidden">
            <div
                @class([
                    'flex flex-col justify-center rounded-full overflow-hidden transition duration-200',
                    $bgClass => filled($bgClass),
                ])
                style="width: {{ $percentage }}%;@if ($hexBgStyle) {{ $hexBgStyle }}@endif"
            ></div>
        </div>

        @if ($showLabel)
            <div class="w-10 text-end -mt-0.5">
                <span class="text-xs text-muted-foreground-1">{{ $percentage }}%</span>
            </div>
        @endif
    </div>
    <!-- End Progress -->
@else
    @php
        // Steps variant.
        $max = max(1, (int) $max);
        $value = $value !== null
            ? max(0, min($max, (int) $value))
            : (int) round($percentage / 100 * $max);

        $heightClass = match ($size) {
            'sm' => 'h-1',
            'lg' => 'h-3',
            default => 'h-2',
        };
    @endphp

    <!-- Progress (steps) -->
    {{-- The progressbar is the inner row (the label sits outside it), so its name moves there too. --}}
    <div {{ $attributes->except(['aria-label', 'aria-labelledby'])->class(['flex flex-col gap-y-1.5']) }}>
        <div
            class="flex w-full gap-x-1"
            role="progressbar"
            aria-valuenow="{{ $value }}"
            aria-valuemin="0"
            aria-valuemax="{{ $max }}"
            @if ($attributes->has('aria-label')) aria-label="{{ $attributes->get('aria-label') }}" @endif
            @if ($attributes->has('aria-labelledby')) aria-labelledby="{{ $attributes->get('aria-labelledby') }}" @endif
        >
            @for ($i = 1; $i <= $max; $i++)
                <div
                    class="flex-1 {{ $heightClass }} rounded-full overflow-hidden bg-surface-1"
                >
                    @if ($i <= $value)
                        <div
                            @class([
                                'h-full w-full rounded-full transition duration-200',
                                $bgClass => filled($bgClass),
                            ])
                            @if ($hexBgStyle) style="{{ $hexBgStyle }}" @endif
                        ></div>
                    @endif
                </div>
            @endfor
        </div>

        @if ($showLabel)
            <div class="text-end text-xs text-muted-foreground">
                {{ $value }} / {{ $max }}
            </div>
        @endif
    </div>
    <!-- End Progress -->
@endif
