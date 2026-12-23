{{--
    <x-strux::card-alert> — Card-styled alert (soft or outlined) per severity.

    Visual recipes live in resources/css/components/card-alerts.css; the
    wrapper emits `.card-alert .card-alert-{variant}-{severity}` class names
    so the color-mix tints can adapt to dark mode without `dark:` doublets.

    Props
        variant       'soft' | 'outlined'                                  'soft'
        severity      'info' | 'success' | 'warning' | 'danger'            'info'
                      | 'neutral' (a quiet note that isn't a status)
                      | 'primary' | 'brand'
                      (info = sky, the information colour; primary = the
                      brand-token tint, for emphasis that isn't a status;
                      brand = --color-brand, the theme's logo colour)
        icon          icon name (Phosphor) — leading icon                  null (auto-picked
                                                                            from severity)
        dismissible   bool — render a trailing X button                    false
        dismissLabel  string — the X button's accessible name              'Dismiss'
        title         string — bold heading line (optional)                null
        role          'alert' | 'status' | 'note' | '' — the ARIA role.     'alert'
                      Use 'note' for static content (a justification),
                      'status' for a polite update; '' for none. 'alert'
                      interrupts the screen reader on every render.

    Notes
        - Default icon is selected from severity unless `icon` is set:
            info     → phosphor-info
            success  → phosphor-check-circle
            warning  → phosphor-warning
            danger   → phosphor-warning-octagon
          Pass `icon=""` (empty string) to omit the icon entirely.
        - When `dismissible` is true, the wrapper renders an X button that
          hides the alert (`struxDismiss`, <x-strux::dismiss.script>,
          CSP-safe) and moves focus to the next control on the page, or the
          previous one at the end. A Livewire morph keeps it hidden, and a
          dismissible alert's root is the Alpine component, so don't pass
          x-data to it.
        - Body content goes in the default slot. For multi-line content with a
          title, set the `title` prop and put the description in the slot.
        - Caller can pass class/wire:* via attributes — merged on root.

    Examples
        <x-strux::card-alert>3 access requests are waiting for your approval.</x-strux::card-alert>

        <x-strux::card-alert severity="success" title="Settings Saved" dismissible>
            Every workspace picks them up within a minute.
        </x-strux::card-alert>

        <x-strux::card-alert variant="outlined" severity="warning"
                      icon="phosphor-clock"
                      title="Maintenance Window">
            Release 4.2.0 deploys at 03:00 UTC. Sign-ins pause for about 5 minutes.
        </x-strux::card-alert>

        <x-strux::card-alert severity="danger" :icon="''" title="Connection Lost">
            Reconnecting to Okta. Changes made now sync once it's back.
        </x-strux::card-alert>
--}}
@props([
    'variant' => 'soft',
    'severity' => 'info',
    'icon' => null,
    'dismissible' => false,
    'dismissLabel' => 'Dismiss',
    'title' => null,
    'role' => 'alert',
])

@php
    $defaultIconBySeverity = [
        'info' => 'phosphor-info',
        'success' => 'phosphor-check-circle',
        'warning' => 'phosphor-warning',
        'danger' => 'phosphor-warning-octagon',
        'primary' => 'phosphor-info',
        'brand' => 'phosphor-sparkle',
        'neutral' => 'phosphor-info',
    ];

    // `null` → auto-pick from severity. Empty string → no icon.
    $resolvedIcon = $icon === null ? $defaultIconBySeverity[$severity] ?? 'phosphor-info' : $icon;
@endphp

<!-- Card Alert -->
<div
    @if ($dismissible) x-data="struxDismiss" data-strux-dismiss x-bind:hidden="dismissHidden" @endif
    @if (filled($role)) role="{{ $role }}" @endif
    {{ $attributes->class(['card-alert', "card-alert-{$variant}-{$severity}"]) }}
>
    @if (filled($resolvedIcon))
        <span class="card-alert-icon" aria-hidden="true">
            <x-icon class="size-5" :name="$resolvedIcon" />
        </span>
    @endif

    <div class="card-alert-body text-left text-sm">
        @if (filled($title))
            <p class="font-semibold text-foreground">{{ $title }}</p>
            <div class="text-muted-foreground mt-1">{{ $slot }}</div>
        @else
            {{ $slot }}
        @endif
    </div>

    @if ($dismissible)
        <button class="card-alert-dismiss" type="button" aria-label="{{ $dismissLabel }}" x-on:click="dismissHide">
            <x-icon class="size-4" name="phosphor-x" aria-hidden="true" />
        </button>
    @endif
</div>
<!-- End Card Alert -->
@if ($dismissible)
    @once
        <x-strux::dismiss.script />
    @endonce
@endif
