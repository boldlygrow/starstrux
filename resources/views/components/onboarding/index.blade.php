{{--
    <x-strux::onboarding> — A setup guide in one card: the progress through
    the setup in a quiet panel on the left, and the steps on the right as
    collapsible rows, each with what it asks for.

    The default slot is an accordion holding <x-strux::onboarding.step>
    children. The `sidebar` slot holds an <x-strux::onboarding.progress>.
    The `footnote` slot sits at the bottom of the left column from md up.

    Props
        alwaysOpen   bool — steps open and close independently;             true
                     false opens one step at a time

    Slots
        sidebar      the progress: <x-strux::onboarding.progress>           required
        footnote     a note under it: <x-strux::onboarding.footnote>        optional
        default      <x-strux::onboarding.step> children                    required

    Subcomponents
        <x-strux::onboarding.shell>          The page around it: title, subtitle and a centred column.
        <x-strux::onboarding.progress>       "2 of 3 completed" and a checklist of the steps.
        <x-strux::onboarding.progress-item>  One checklist line: complete, current or upcoming.
        <x-strux::onboarding.step>           One collapsible step.
        <x-strux::onboarding.list>           A column of item and option rows.
        <x-strux::onboarding.item>           A row: icon, title, description, trailing action.
        <x-strux::onboarding.option>         A row with a checkbox (an integration to connect).
        <x-strux::onboarding.section>        A titled group inside a step.
        <x-strux::onboarding.nav>            Back and next buttons.
        <x-strux::onboarding.footnote>       A small note with an icon.

    Notes
        Behaviour: the WAI-ARIA accordion pattern, on the `struxAccordion`
        and `struxDisclosure` Alpine components
        (<x-strux::disclosure.script>, CSP-safe). Each step's title is a
        button in a heading; Enter or Space opens and closes the step, Up
        and Down move between the steps' buttons, Home and End go to the
        first and last. What someone opened survives a Livewire morph.

        State belongs to the page: the page or Livewire component decides
        which steps are complete and which start open.

        A <x-strux::card> underneath. Below md the progress stacks above the
        steps and the footnote is left out; from md up the progress stays in
        view while the steps scroll.

    Examples
        <x-strux::onboarding>
            <x-slot:sidebar>
                <x-strux::onboarding.progress :completed="1" :total="3">
                    <x-strux::onboarding.progress-item state="complete" title="Connect Your Identity Provider" />
                    <x-strux::onboarding.progress-item state="current" title="Create Your First Tenant" />
                    <x-strux::onboarding.progress-item state="upcoming" title="Invite Your Team" />
                </x-strux::onboarding.progress>
            </x-slot:sidebar>

            <x-slot:footnote>
                <x-strux::onboarding.footnote>
                    You can change any of this later in Settings.
                </x-strux::onboarding.footnote>
            </x-slot:footnote>

            <x-strux::onboarding.step title="Connect Your Identity Provider" complete
                description="Users sign in with the accounts they already have.">
                ...
            </x-strux::onboarding.step>
            <x-strux::onboarding.step title="Create Your First Tenant" open
                description="A tenant is one customer's isolated environment.">
                <x-strux::input name="tenant" label="Tenant Name" placeholder="e.g. acme-prod" />
            </x-strux::onboarding.step>
            <x-strux::onboarding.step title="Invite Your Team"
                description="Teammates get an email with a link to sign in.">
                ...
            </x-strux::onboarding.step>
        </x-strux::onboarding>

        // One step open at a time
        <x-strux::onboarding :always-open="false">
            <x-slot:sidebar>
                <x-strux::onboarding.progress>
                    <x-strux::onboarding.progress-item state="complete" title="Connect IDP" />
                    <x-strux::onboarding.progress-item state="current" title="Map Attributes" />
                    <x-strux::onboarding.progress-item title="Enable for Users" />
                </x-strux::onboarding.progress>
            </x-slot:sidebar>

            <x-strux::onboarding.step title="Map Attributes" open>...</x-strux::onboarding.step>
        </x-strux::onboarding>
--}}
@props([
    'alwaysOpen' => true,
])

<x-strux::card {{ $attributes }}>
    <div data-slot="onboarding-layout" class="grid gap-6 px-6 md:grid-cols-3 md:gap-8">
        @isset($sidebar)
            <div class="flex flex-col gap-4">
                <div class="rounded-lg bg-muted p-4 md:sticky md:top-4">
                    {{ $sidebar }}
                </div>

                @isset($footnote)
                    <div class="mt-auto hidden md:block">
                        {{ $footnote }}
                    </div>
                @endisset
            </div>
        @endisset

        <div
            @class([
                'flex flex-col divide-y divide-subtle',
                'md:col-span-2' => isset($sidebar),
                'md:col-span-3' => ! isset($sidebar),
            ])
            x-data="struxAccordion"
            data-strux-accordion
            @unless ($alwaysOpen) data-single @endunless
            x-on:strux-disclosure-open="accordionCloseOthers"
            x-on:keydown="accordionMove"
        >
            {{ $slot }}
        </div>
    </div>
</x-strux::card>
@once
    <x-strux::disclosure.script />
@endonce
