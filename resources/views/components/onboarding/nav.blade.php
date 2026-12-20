{{--
    <x-strux::onboarding.nav> — Back and next buttons at the bottom of a
    step, for setups done in order. Next sits at the end of the row; back,
    when there is one, at the start.

    The props draw <x-strux::button>s: a secondary back button and the
    primary next button. The named slots take over when a button needs
    wire:click, another variant, or company.

    Props
        nextLabel   string — draws the next button                          null
        nextHref    string — makes next a link                              null
        backLabel   string — draws the back button                          null
        backHref    string — makes back a link                              null

    Slots
        back        your own back side (wins over backLabel)                optional
        next        your own next side (wins over nextLabel)                optional

    Notes
        The prop buttons are links or type="button" buttons. To submit a
        form, put an <x-strux::button type="submit"> in the `next` slot.
        Other attributes merge onto the row.

    Examples
        // Links between steps
        <x-strux::onboarding.nav
            backLabel="Back"
            :back-href="route('setup.step', 1)"
            nextLabel="Continue"
            :next-href="route('setup.step', 3)"
        />

        // The first step: next only
        <x-strux::onboarding.nav nextLabel="Get Started" :next-href="route('setup.step', 1)" />

        // Driven by Livewire
        <x-strux::onboarding.nav>
            <x-slot:back>
                <x-strux::button variant="secondary" text="Back" wire:click="previousStep" />
            </x-slot:back>
            <x-slot:next>
                <x-strux::button text="Continue" suffixIcon="phosphor-arrow-right" wire:click="nextStep" />
            </x-slot:next>
        </x-strux::onboarding.nav>
--}}
@props([
    'nextLabel' => null,
    'nextHref' => null,
    'backLabel' => null,
    'backHref' => null,
])

<div {{ $attributes->class(['mt-6 flex flex-wrap items-center gap-3']) }}>
    @if (isset($back))
        {{ $back }}
    @elseif (filled($backLabel))
        <x-strux::button
            variant="secondary"
            :text="$backLabel"
            prefixIcon="phosphor-arrow-left"
            :as="filled($backHref) ? 'a' : 'button'"
            :href="$backHref"
        />
    @endif

    @if (isset($next) || filled($nextLabel))
        <div class="ms-auto flex items-center gap-3">
            @if (isset($next))
                {{ $next }}
            @else
                <x-strux::button
                    :text="$nextLabel"
                    suffixIcon="phosphor-arrow-right"
                    :as="filled($nextHref) ? 'a' : 'button'"
                    :href="$nextHref"
                />
            @endif
        </div>
    @endif
</div>
