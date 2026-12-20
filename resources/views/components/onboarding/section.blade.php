{{--
    <x-strux::onboarding.section> — A titled group inside a step's body: a
    small label over whatever the step collects there (fields, a list).

    Props
        title    string — the group's label                                 null

    Slots
        default  the group's content                                        required

    Notes
        With a title the section is a named group (role="group",
        aria-label set to the title), so a field inside it is announced
        with the group's name ("Invite by Email, group"). Pass aria-label
        to name it differently. Other attributes merge onto the section.

    Examples
        // An invite field built from the form components
        <x-strux::onboarding.section title="Invite by Email" class="mt-5">
            <div class="flex flex-col gap-3 sm:flex-row">
                <x-strux::input name="invitees" type="email" placeholder="e.g. jordan@example.com" aria-label="Email addresses" />
                <x-strux::button variant="secondary" text="Send Invites" class="shrink-0" />
            </div>
        </x-strux::onboarding.section>

        <x-strux::onboarding.section title="Pending Invitations" class="mt-6">
            <x-strux::onboarding.list>
                <x-strux::onboarding.item title="Sam Patel" description="sam@example.com">
                    ...
                </x-strux::onboarding.item>
            </x-strux::onboarding.list>
        </x-strux::onboarding.section>
--}}
@props([
    'title' => null,
])

<div {{ filled($title) ? $attributes->merge(['role' => 'group', 'aria-label' => $title]) : $attributes }}>
    @if (filled($title))
        <p class="mb-2 text-sm font-medium text-default">{{ $title }}</p>
    @endif

    {{ $slot }}
</div>
