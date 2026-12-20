{{--
    <x-strux::onboarding.footnote> — A small reassuring note with an icon,
    for the `footnote` slot of <x-strux::onboarding> (the bottom of the
    progress column, from md up).

    Props
        icon     string — Phosphor icon before the note                     'phosphor-info'

    Slots
        default  the note: a sentence                                       required

    Notes
        Supporting text: 12px, light, in the secondary grey. The icon is
        decorative. Other attributes merge onto the note.

    Examples
        <x-strux::onboarding.footnote>
            You can change any of this later in Settings.
        </x-strux::onboarding.footnote>

        <x-strux::onboarding.footnote icon="phosphor-lock-simple">
            Nothing is shared with your team until you invite them.
        </x-strux::onboarding.footnote>
--}}
@props([
    'icon' => 'phosphor-info',
])

<div {{ $attributes->class(['flex items-start gap-2 text-xs font-normal text-subtle']) }}>
    <x-icon :name="$icon" class="size-4 shrink-0 text-icon-subtle" aria-hidden="true" />
    <div class="min-w-0">{{ $slot }}</div>
</div>
