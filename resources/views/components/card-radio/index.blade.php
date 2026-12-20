{{--
    <x-strux::card-radio> — Selectable radio tile.

    A <button type="button"> with a leading radio-circle indicator, an active
    state (brand-tinted border + fill), a title row, and optional body copy.
    Use for "pick exactly one of these tiles" patterns (estimator pickers,
    commitment terms, plan selectors). `$attributes` merges onto the button so
    callers add wire:click, grid-placement classes, ARIA, data-* freely.

    Every textual part is a prop for the simple path OR a same-named slot for
    rich markup. As a prop the component applies its default typography; as a
    slot it renders verbatim so callers fully control the styling (e.g. the
    Essentials price tile's mono label, live-invoice price, and credits line).

    Props
        active       bool — brand fill + ring, sets aria-pressed             false
        indicator    bool — show the leading radio circle                     true
        disabled     bool — mute (opacity-60) + block clicks                  false
        tooltip      string — always-shown tooltip text                        null
        disabledTooltip string — tooltip shown only while disabled             null
                       (overrides `tooltip` while disabled; falls back to
                       `tooltip` when disabled with no disabledTooltip)
        accent       'primary' | 'brand' | 'emerald', the selected border,     'primary'
                       tint, hover border, and indicator colour. 'primary'
                       is the current sidebar item's look: a 15% accent
                       tint inside a 40% accent edge, accent indicator
        variant      'default' | 'price' | 'centered'                         'default'
                       default  → prose tile (h-full, gap-2)
                       price    → mono price tile (gap-1, font-mono)
                       centered → semibold title centered over a larger
                                  centered price (h-full, gap-1). Pair with
                                  :indicator="false". A price slot gets the
                                  price typography, so term-swapped spans
                                  inside it inherit the size, and the price
                                  and unit share one baseline row.
        title        string|slot — bold heading next to the indicator         null
        caption      string — muted "(parenthetical)" after a *prop* title    null
        aside        string|slot — right-aligned header content (price tag,    null
                       "Included", …), pushed to the far end of the title row
        price        string|slot — large value line                           null
        unit         string|slot, small muted suffix after the price          null
                       ("/mo"), centered variant only
        subtitle     string|slot — small secondary line                       null
        body         string|slot — prose paragraph                            null
        suggestion   string|slot — italic recap, pinned to the bottom         null

    Notes
        - Layout (h-full / gap / font) is owned by `variant`, not the caller —
          call sites stay clean. Genuine per-instance grid placement (e.g.
          col-span-3 on a featured tile) still rides in via class on $attributes.
        - When `title` is supplied as a slot, `caption` is ignored — fold the
          caption into your slot markup.
        - aria-pressed mirrors `active`. For radio-group semantics layer
          role="radio"/aria-checked on via $attributes if you need them.
        - The selected look follows the button's `aria-pressed` attribute and
          the disabled look follows `data-disabled`, so Alpine can drive both
          client-side: bind x-bind:aria-pressed, plus x-bind:disabled and
          x-bind:data-disabled together. The props set the server-rendered
          state. Livewire's wire:loading.attr="disabled" only sets the native
          attribute, so tiles don't flash the disabled look while loading.

    Examples
        // Centered price tiles, two across
        <div class="grid grid-cols-2 gap-2">
            <x-strux::card-radio variant="centered" :indicator="false" :active="true" title="Shared" price="Included" />
            <x-strux::card-radio variant="centered" :indicator="false" title="Dedicated" price="$1,500" />
        </div>

        // Simple prop tile
        <x-strux::card-radio
            wire:click="select('outcome')"
            :active="$estimator === 'outcome'"
            :title="$est['label']"
            :caption="$est['caption']"
            :body="$est['body']"
            :suggestion="$est['best_for']" />

        // Optional parts fall through when null; featured tile spans the grid
        <x-strux::card-radio
            wire:click="selectTerm('lifetime')"
            :active="$term === 'lifetime'"
            :title="$row['label']"
            :subtitle="$row['subtitle'] ?? null"
            class="col-span-3" />

        // Rich markup via slots (mono price tile)
        <x-strux::card-radio wire:click="selectPlan('byo')" :active="$plan === 'byo'" variant="price">
            <x-slot:title>
                <span class="eyebrow text-xs font-sans">BYO</span>
            </x-slot:title>
            <x-slot:price>${{ number_format($total, 0) }}<span class="text-muted-foreground text-sm font-normal">/mo</span></x-slot:price>
            <x-slot:subtitle>your own mix</x-slot:subtitle>
        </x-strux::card-radio>
--}}
@props([
    'active' => false,
    'indicator' => true,
    'disabled' => false,
    'tooltip' => null,
    'disabledTooltip' => null,
    'accent' => 'primary',
    'variant' => 'default',
    'title' => null,
    'caption' => null,
    'aside' => null,
    'price' => null,
    'unit' => null,
    'subtitle' => null,
    'body' => null,
    'suggestion' => null,
])

@php
    $variantClasses = match ($variant) {
        'price' => 'items-start gap-1 text-left font-mono tracking-tight',
        'centered' => 'h-full items-center justify-center gap-1 text-center',
        default => 'h-full items-start gap-2 text-left',
    };

    // Effective tooltip: disabledTooltip wins while disabled, otherwise tooltip.
    $effectiveTooltip = $disabled ? ($disabledTooltip ?? $tooltip) : $tooltip;

    // The accent colours the selected state, the hover border, and the filled
    // indicator.
    [$accentClasses, $indicatorColor] = match ($accent) {
        'brand' => ['hover:border-brand aria-pressed:border-brand/70 aria-pressed:bg-brand/10', 'text-brand'],
        'emerald' => ['hover:border-emerald-500 aria-pressed:border-emerald-500/70 aria-pressed:bg-emerald-600/10', 'text-emerald-500'],
        // The selected tile looks like the current sidebar item (.sidebar-item[aria-current]
        // in sidebar-item.css): a 15% accent tint inside a 40% accent edge.
        default => ['hover:border-primary/40 aria-pressed:border-primary/40 aria-pressed:bg-primary/15', 'text-primary'],
    };

    // Label + price stay foreground in every state. A disabled tile is
    // muted by the tile's own opacity; a darker label on top of that was
    // unreadable in dark mode, where the old navy grey was nearly the surface.
    $labelColor = 'text-foreground';
@endphp

<x-strux::tooltip :text="$effectiveTooltip" block :class="$variant === 'centered' ? 'h-full' : ''">
    <button
        type="button"
        @disabled($disabled)
        @if ($disabled) data-disabled @endif
        {{
            $attributes->class([
                'group/card-radio flex w-full flex-col rounded-md border px-3 py-2.5 text-sm transition-colors',
                $variantClasses,
                'border-card-line bg-black/5 aria-pressed:shadow-sm',
                $accentClasses,
                'data-disabled:pointer-events-none data-disabled:border-dashed',
            ])
        }}
        aria-pressed="{{ $active ? 'true' : 'false' }}"
    >
        <span @class(['flex w-full items-center gap-2', 'justify-center' => $variant === 'centered'])>
            @if ($indicator)
                <span class="inline-flex size-4 shrink-0 items-center justify-center">
                    <x-icon
                        name="phosphor-circle-fill"
                        class="{{ $indicatorColor }} hidden size-4 group-aria-pressed/card-radio:block"
                    />
                    <x-icon
                        name="phosphor-circle"
                        class="text-muted-foreground size-4 group-aria-pressed/card-radio:hidden"
                    />
                </span>
            @endif
            @if (filled($title))
                @if ($title instanceof \Illuminate\View\ComponentSlot)
                    {{ $title }}
                @else
                    <span
                        class="{{ $labelColor }} text-base {{ $variant === 'centered' ? 'font-semibold' : 'font-normal' }}"
                        >{{ $title }}
                        @if (filled($caption))
                            <span class="text-muted-foreground font-normal">({{ $caption }})</span>
                        @endif
                    </span>
                @endif
            @endif
            @if (filled($aside))
                <span class="ms-auto shrink-0 {{ $labelColor }}">
                    @if ($aside instanceof \Illuminate\View\ComponentSlot)
                        {{ $aside }}
                    @else
                        <span class="text-sm">{{ $aside }}</span>
                    @endif
                </span>
            @endif
        </span>

        @if (filled($price))
            @if ($variant === 'centered')
                <span
                    class="{{ $labelColor }} inline-flex items-baseline tabular-nums text-base font-normal leading-tight"
                    >{{ $price }}
                    @if (filled($unit))
                        <span class="text-muted-foreground text-xs font-normal">{{ $unit }}</span>
                    @endif
                </span>
            @elseif ($price instanceof \Illuminate\View\ComponentSlot)
                {{ $price }}
            @else
                <span class="text-foreground text-2xl leading-tight font-bold tabular-nums">{{ $price }}</span>
            @endif
        @endif

        @if (filled($subtitle))
            @if ($subtitle instanceof \Illuminate\View\ComponentSlot)
                {{ $subtitle }}
            @else
                <span class="eyebrow block text-xs">{{ $subtitle }}</span>
            @endif
        @endif

        @if (filled($body))
            @if ($body instanceof \Illuminate\View\ComponentSlot)
                {{ $body }}
            @else
                <span class="text-muted-foreground block text-sm leading-relaxed">{{ $body }}</span>
            @endif
        @endif

        @if (filled($suggestion))
            @if ($suggestion instanceof \Illuminate\View\ComponentSlot)
                {{ $suggestion }}
            @else
                <span class="text-muted-foreground mt-auto block text-sm leading-relaxed italic">{{ $suggestion }}</span>
            @endif
        @endif
    </button>
</x-strux::tooltip>
