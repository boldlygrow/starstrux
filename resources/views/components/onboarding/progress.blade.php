{{--
    <x-strux::onboarding.progress> — The setup's progress for the
    <x-strux::onboarding> sidebar: an optional "2 of 3 completed" line over
    an ordered checklist of <x-strux::onboarding.progress-item> lines.

    A checklist of the steps, each with its state.

    Props
        completed   int — steps done; with `total`, writes the line          null
        total       int — steps in all                                       null
        label       string — the line's text instead of "N of M completed"   null

    Slots
        default     <x-strux::onboarding.progress-item> children             required

    Notes
        The line shows when `label` is set, or when both `completed` and
        `total` are. The counts are the caller's: keep them in step with the
        items' states.

        A <section> named "Setup progress" (pass aria-label to rename it)
        holding an <ol>, so screen readers hear a list of steps in order.
        Other attributes merge onto the section.

    Examples
        <x-strux::onboarding.progress :completed="1" :total="3">
            <x-strux::onboarding.progress-item state="complete" title="Connect Your Identity Provider" />
            <x-strux::onboarding.progress-item state="current" title="Create Your First Tenant" />
            <x-strux::onboarding.progress-item state="upcoming" title="Invite Your Team" />
        </x-strux::onboarding.progress>

        // Own wording
        <x-strux::onboarding.progress label="One Step Left">
            <x-strux::onboarding.progress-item state="complete" title="Create Workspace" />
            <x-strux::onboarding.progress-item state="complete" title="Import Users" />
            <x-strux::onboarding.progress-item state="current" title="Invite Your Team" />
        </x-strux::onboarding.progress>
--}}
@props([
    'completed' => null,
    'total' => null,
    'label' => null,
])

@php
    $line = $label ?? (! is_null($completed) && ! is_null($total) ? "{$completed} of {$total} completed" : null);
@endphp

<section {{ $attributes->merge(['aria-label' => 'Setup progress']) }}>
    @if (filled($line))
        <p class="mb-3 text-sm font-medium text-default">{{ $line }}</p>
    @endif

    <ol role="list" class="flex flex-col">
        {{ $slot }}
    </ol>
</section>
