{{--
    <x-strux::project-card.footer> — The bottom of a <x-strux::project-card>,
    below a rule: activity counts at the start and a slim completion bar
    with its percentage at the end.

    Props
        progress         int 0–100 — how complete the project is; null      null
                         leaves the bar out. Values outside 0–100 are
                         clamped
        progressColor    'success' | 'primary' | 'warning' | 'danger', or   'success'
                         a hex colour — the bar's fill

    Slots
        default    <x-strux::project-card.footer-stat> children             optional

    Notes
        A <x-strux::card.footer divider> underneath. It pushes itself to the
        bottom of the card, so footers line up across a row of cards of
        different heights.

        The bar is <x-strux::progress variant="bar" size="sm" showLabel>:
        role="progressbar" with aria-valuenow, named "38% complete". With
        no counts it takes the footer's full width.

        Other attributes merge onto the footer.

    Examples
        <x-strux::project-card.footer :progress="38">
            <x-strux::project-card.footer-stat icon="phosphor-chats" label="comments">2</x-strux::project-card.footer-stat>
            <x-strux::project-card.footer-stat icon="phosphor-paperclip" label="attachments">1</x-strux::project-card.footer-stat>
        </x-strux::project-card.footer>

        // Done: a full bar and no counts
        <x-strux::project-card.footer :progress="100" />

        // Behind schedule
        <x-strux::project-card.footer :progress="12" progress-color="warning" />
--}}
@props([
    'progress' => null,
    'progressColor' => 'success',
])

@php
    $progress = is_null($progress) ? null : max(0, min(100, (int) $progress));
    $hasCounts = $slot->isNotEmpty();
    $barWidth = $hasCounts ? 'ms-auto w-32 shrink-0' : 'w-full';
@endphp

<x-strux::card.footer divider {{ $attributes->class(['mt-auto gap-4']) }}>
    @if ($hasCounts)
        <div class="flex min-w-0 flex-wrap items-center gap-x-3 gap-y-1">
            {{ $slot }}
        </div>
    @endif

    @if (! is_null($progress))
        <x-strux::progress
            variant="bar"
            size="sm"
            :percentage="$progress"
            :color="$progressColor"
            showLabel
            class="{{ $barWidth }}"
            aria-label="{{ $progress }}% complete"
        />
    @endif
</x-strux::card.footer>
