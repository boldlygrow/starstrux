{{--
    <x-strux::onboarding.progress-item> — One line of an
    <x-strux::onboarding.progress> checklist: a small state marker, a line
    down to the next marker, and the step's title.

    Props
        title    string — the step's name                                   required
        state    'complete' | 'current' | 'upcoming'; anything else is      'upcoming'
                 upcoming

    Notes
        complete   a filled green marker with a check, the title receding;
                   screen readers hear "Completed:" before it
        current    an accent ring with a dot and a medium-weight title;
                   the <li> carries aria-current="step"
        upcoming   a dashed ring

        Renders an <li>, so it belongs in an <x-strux::onboarding.progress>.
        The line to the next marker stops at the last item. Other
        attributes merge onto the <li>.

    Examples
        <x-strux::onboarding.progress-item state="complete" title="Connect Your Identity Provider" />
        <x-strux::onboarding.progress-item state="current" title="Create Your First Tenant" />
        <x-strux::onboarding.progress-item title="Invite Your Team" />
--}}
@props([
    'title',
    'state' => 'upcoming',
])

@php
    $state = in_array($state, ['complete', 'current', 'upcoming'], true) ? $state : 'upcoming';
@endphp

<li
    @if ($state === 'current') aria-current="step" @endif
    {{ $attributes->class(['group/progress flex gap-3']) }}
>
    <span class="flex flex-col items-center">
        <span @class([
            'flex size-5 shrink-0 items-center justify-center rounded-full border',
            'border-emerald-600 bg-emerald-600 text-inverse dark:border-emerald-500 dark:bg-emerald-500' => $state === 'complete',
            'border-primary bg-primary/10 text-primary-700 dark:bg-primary/18 dark:text-primary-200' => $state === 'current',
            'border-dashed border-foreground/25 dark:border-line-2' => $state === 'upcoming',
        ])>
            @if ($state === 'complete')
                <x-icon name="phosphor-check-bold" class="size-3" aria-hidden="true" />
                <span class="sr-only">Completed:</span>
            @elseif ($state === 'current')
                <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
            @endif
        </span>
        <span class="my-1 w-0 grow border-s border-base group-last/progress:hidden" aria-hidden="true"></span>
    </span>

    <span @class([
        'pb-5 text-sm group-last/progress:pb-0',
        'font-normal text-subtle' => $state === 'complete',
        'font-medium text-default' => $state === 'current',
        'text-default' => $state === 'upcoming',
    ])>{{ $title }}</span>
</li>
