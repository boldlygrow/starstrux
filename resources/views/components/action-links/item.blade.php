{{--
    <x-strux::action-links.item> — One action row: a 38px icon tile, the label,
    an optional description under it and a trailing caret. An <a> when
    `href` is set, otherwise a <button type="button"> (to open a modal, pass
    data-strux-open="id" and aria-haspopup="dialog").

    Props
        label        string — the row's label; the default slot is used     null
                     when it's empty
        description  string — a line under the label                        null
        icon         string — Phosphor icon in the tile                     null
        href         string — makes the row a link                          null
        external     bool — the link opens in a new tab                     false
        variant      'default' | 'destructive' — destructive tints the      'default'
                     tile with the danger tone
        chevron      bool — the trailing caret                              true

    Slots
        default      the label, when `label` is empty

    Notes
        The tile and the caret are decorative (aria-hidden); the label and
        description name the row. A button that opens a dialog
        (data-strux-open="id") should also get aria-haspopup="dialog" from
        the caller. Other attributes (disabled, wire:click, data-*) go to
        the row.

    Examples
        <x-strux::action-links.item label="Restart Tenant" icon="phosphor-arrow-clockwise" data-strux-open="restart-tenant" aria-haspopup="dialog" />

        <x-strux::action-links.item
            label="Suspend Tenant"
            description="Stops the tenant's services. Data is kept."
            icon="phosphor-pause"
            href="/tenants/acme-prod/suspend"
        />

        <x-strux::action-links.item
            label="Delete Tenant"
            description="Deletes the tenant's database after a final backup."
            icon="phosphor-trash"
            variant="destructive"
            data-strux-open="delete-tenant"
            aria-haspopup="dialog"
        />
--}}
@props([
    'label' => null,
    'description' => null,
    'icon' => null,
    'href' => null,
    'external' => false,
    'variant' => 'default',
    'chevron' => true,
])

@php
    $isLink = filled($href);

    // The neutral and danger fills of the shared tone recipe
    $tile = $variant === 'destructive'
        ? 'bg-red-500/10 text-red-700 dark:bg-red-400/14 dark:text-red-300'
        : 'bg-foreground/[0.06] text-foreground';
@endphp

<{{ $isLink ? 'a' : 'button' }}
    @if ($isLink)
        href="{{ $href }}"
        @if ($external) target="_blank" rel="noopener noreferrer" @endif
    @else
        type="button"
    @endif
    {{ $attributes->class([
        'flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-start transition-colors hover:bg-muted-hover',
        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control disabled:pointer-events-none disabled:opacity-50',
    ]) }}
>
    @if (filled($icon))
        <span class="flex size-9.5 shrink-0 items-center justify-center rounded-lg {{ $tile }}" aria-hidden="true">
            <x-icon :name="$icon" class="size-5" />
        </span>
    @endif

    <span class="flex min-w-0 grow flex-col gap-0.5">
        <span class="text-sm font-medium text-default">{{ filled($label) ? $label : $slot }}</span>
        @if (filled($description))
            <span class="text-sm font-normal text-subtle">{{ $description }}</span>
        @endif
    </span>

    @if ($chevron)
        <x-icon name="phosphor-caret-right" class="size-4 shrink-0 text-icon-subtle" aria-hidden="true" />
    @endif
</{{ $isLink ? 'a' : 'button' }}>
