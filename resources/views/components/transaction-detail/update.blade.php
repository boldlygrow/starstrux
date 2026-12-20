{{--
    <x-strux::transaction-detail.update> — One update in a
    <x-strux::transaction-detail.timeline>: a node on the connector, then the
    time, an optional title, and what happened.

    Props
        time   string — when it happened, above the text                   required
        title  string|null — a short headline under the time               null
        icon   string — Phosphor icon in the node                          'phosphor-check'
        state  'default' | 'success' — success fills the node in green,     'default'
               for the step that completed the transaction

    Slots
        default  what happened                                             optional

    Notes
        An <li>, for the timeline's <ol>. The connector to the next update
        is drawn here and stops at the last one.

        The success node is the house "done" step recipe (emerald fill, in
        both modes). Colour isn't the only sign: say the outcome in `title`
        or the text ("Payment Sent").

    Examples
        <x-strux::transaction-detail.update time="2026-10-13 18:49 UTC">
            Transfer created
        </x-strux::transaction-detail.update>

        <x-strux::transaction-detail.update time="2026-10-13 18:52 UTC" state="success" title="Payment Sent">
            <span class="font-semibold">100.00 USD</span> paid to Northwind Labs
        </x-strux::transaction-detail.update>

        <x-strux::transaction-detail.update time="2026-10-13 19:00 UTC" icon="phosphor-clock">
            Waiting for the recipient's bank
        </x-strux::transaction-detail.update>
--}}
@props([
    'time',
    'title' => null,
    'icon' => 'phosphor-check',
    'state' => 'default',
])

@php
    // The house step states, verbatim from setup-step: "done" (emerald fill,
    // its icon white in light mode and emerald-950 in dark) and "to do".
    $node = $state === 'success'
        ? 'border-emerald-600 bg-emerald-600 text-white dark:border-emerald-500 dark:bg-emerald-500 dark:text-emerald-950'
        : 'border-base bg-base text-default';
@endphp

<li data-slot="transaction-detail-update" data-state="{{ $state === 'success' ? 'success' : 'default' }}" {{ $attributes->class(['group/update relative flex gap-3 pb-5 last:pb-0']) }}>
    <span class="absolute start-2.5 top-6 bottom-1 -translate-x-1/2 border-s border-base group-last/update:hidden" aria-hidden="true"></span>

    <span class="relative flex size-5 shrink-0 items-center justify-center rounded-full border {{ $node }}" aria-hidden="true">
        <x-icon :name="$icon" class="size-3" />
    </span>

    <div class="flex min-w-0 grow flex-col gap-0.5 text-sm">
        <p class="text-xs font-normal text-subtle">{{ $time }}</p>
        @if (filled($title))
            <p class="font-semibold">{{ $title }}</p>
        @endif
        @if ($slot->isNotEmpty())
            <div>{{ $slot }}</div>
        @endif
    </div>
</li>
