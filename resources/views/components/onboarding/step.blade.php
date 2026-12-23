{{--
    <x-strux::onboarding.step> — One collapsible step in an
    <x-strux::onboarding>: a full-width heading button (the title, a
    "Complete" label when done, a caret) over the step's body, which opens
    with a short description.

    Props
        id            string — the step's DOM id                            slug of title
        title         string — the heading and toggle label                 ''
        description   string — a line at the top of the body                null
        open          bool — open on page load                              false
        complete      bool — adds a "Complete" label to the heading         false

    Slots
        default       the body: lists, options, sections, nav               required

    Notes
        Behaviour: the root is a `struxDisclosure`; the toggle is a button
        with `aria-expanded` and `aria-controls="{id}-body"`; the body has
        id `{id}-body` and is a region labelled by the toggle
        (`{id}-toggle`), its height animating over 200ms. A closed body
        carries x-cloak, so it stays hidden before Alpine starts. The parent
        <x-strux::onboarding> is the `struxAccordion` group.

        The toggle sits in a heading, and steps show up in a screen reader's
        list of headings: an h2, or the level a surrounding
        <x-strux::page-body level="…"> sets.

        Whether a step is open is the browser's to change once the page is
        up (a Livewire morph keeps it);
        whether it's complete is the server's. Set :open and :complete from
        Livewire so a full re-render lands right. Other attributes (class,
        wire:key) merge onto the root.

    Examples
        <x-strux::onboarding.step
            title="Connect Your Tools"
            description="Deploy events and alerts reach the tools your team already uses."
            open
            complete
        >
            <x-strux::onboarding.list class="mt-5">
                <x-strux::onboarding.option name="integrations[]" value="slack" title="Slack" checked />
            </x-strux::onboarding.list>
        </x-strux::onboarding.step>

        <x-strux::onboarding.step title="Invite Your Team"
            description="Teammates get an email with a link to sign in.">
            <x-strux::onboarding.section title="Invite by Email" class="mt-5">...</x-strux::onboarding.section>
        </x-strux::onboarding.step>
--}}
@aware(['level' => null])
@props([
    'level' => null,
    'id' => null,
    'title' => '',
    'description' => null,
    'open' => false,
    'complete' => false,
])

@php
    $id = $id ?? 'onboarding-step-' . (\Illuminate\Support\Str::slug($title) ?: substr(md5((string) $slot), 0, 8));

    // The page-body's level (2 to 6) sets the heading; anything else is ignored.
    $heading = 'h' . (filter_var($level, FILTER_VALIDATE_INT, ['options' => ['min_range' => 2, 'max_range' => 6]]) ?: 2);
@endphp

<div id="{{ $id }}" x-data="struxDisclosure" data-strux-disclosure @if ($open) data-open @endif {{ $attributes }}>
    <{{ $heading }} class="text-sm font-medium">
        <button
            type="button"
            id="{{ $id }}-toggle"
            class="group flex w-full items-center gap-3 rounded-lg py-4 text-start text-default transition-colors hover:text-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control disabled:pointer-events-none disabled:opacity-50"
            aria-expanded="{{ $open ? 'true' : 'false' }}"
            aria-controls="{{ $id }}-body"
            data-disclosure-trigger
            x-on:click="disclosureToggle"
            x-bind:aria-expanded="disclosureAriaExpanded"
        >
            <span class="min-w-0 grow">{{ $title }}</span>

            @if ($complete)
                <x-strux::badge variant="plain" tone="success" icon="phosphor-check-bold">Complete</x-strux::badge>
            @endif

            <x-icon name="phosphor-caret-down" class="size-4 shrink-0 text-icon-subtle transition-transform duration-200 group-aria-expanded:rotate-180" aria-hidden="true" />
        </button>
    </{{ $heading }}>

    {{-- The body clips its content while its height animates. It reaches
         6px into the card's gutter on each side, so the focus outline of a
         control at the body's edge isn't clipped with it. --}}
    <div
        id="{{ $id }}-body"
        role="region"
        aria-labelledby="{{ $id }}-toggle"
        class="-mx-1.5 overflow-hidden px-1.5"
        @unless ($open) x-cloak @endunless
        x-show="disclosureOpen"
        x-collapse.duration.200ms
    >
        <div class="pb-5">
            @if (filled($description))
                <p class="text-sm font-normal text-subtle">{{ $description }}</p>
            @endif

            {{ $slot }}
        </div>
    </div>
</div>
@once
    <x-strux::disclosure.script />
@endonce
