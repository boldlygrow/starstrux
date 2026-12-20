{{--
    <x-strux::onboarding.list> — A column of <x-strux::onboarding.item> and
    <x-strux::onboarding.option> rows inside a step, with a hairline between
    each row and the next.

    Slots
        default    item and option rows                                     required

    Notes
        No props. Space it from the text above with a class (a step's body
        usually wants mt-5); other attributes merge onto the list too.

    Examples
        <x-strux::onboarding.list class="mt-5">
            <x-strux::onboarding.item title="Create a Tenant" icon="phosphor-buildings">
                <x-strux::button variant="secondary" size="sm" text="Done" disabled />
            </x-strux::onboarding.item>
            <x-strux::onboarding.item title="Run the First Deploy" icon="phosphor-rocket-launch">
                <x-strux::button variant="secondary" size="sm" text="Start" />
            </x-strux::onboarding.item>
        </x-strux::onboarding.list>
--}}
<div {{ $attributes->class(['flex flex-col divide-y divide-subtle']) }}>
    {{ $slot }}
</div>
