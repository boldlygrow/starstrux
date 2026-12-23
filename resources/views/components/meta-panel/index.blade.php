{{--
    <x-strux::meta-panel> — A column of facts about a person, team or record,
    beside the page's main content: details, related people or organisations,
    and links, in sections split by hairlines.

    Props
        as       'aside' | 'div' | 'section' — root tag                       'aside'
        side     null | 'start' | 'end' — the side of the content the panel    null
                 sits on. 'start' rules its end edge and pads before it,
                 'end' rules its start edge; null draws no edge (an overlay
                 or a card already separates it)
        label    string — accessible name for the panel (aria-label)           null

    Subcomponents
        <x-strux::meta-panel.section>         A block with an optional heading; sections are split by hairlines.
        <x-strux::meta-panel.section-header>  A section heading on its own (default or muted).
        <x-strux::meta-panel.detail>          Icon + value, with the value's name for screen readers.
        <x-strux::meta-panel.entity>          Avatar or logo, name, a meta line and an action.
        <x-strux::meta-panel.link-item>       A boxed link: icon tile, label and a caret.
        <x-strux::meta-panel.show-more>       A toggle that reveals the rest of a long list.

    Notes
        The caller sets the width (w-80 in a flex row, say) and decides what
        happens on small screens; the panel only stacks its sections.

        The edge and its padding use logical properties, so both sides work
        in right-to-left layouts.

        Put every block in a <x-strux::meta-panel.section>: the hairlines sit
        between the panel's children, and each section drops its own top
        padding when it's first and its bottom padding when it's last.

    Examples
        <div class="lg:flex">
            <x-strux::meta-panel side="start" label="Profile Details" class="shrink-0 lg:w-80">
                <x-strux::meta-panel.section title="About">
                    <x-strux::meta-panel.detail icon="phosphor-buildings" label="Organization">Redshirt Systems</x-strux::meta-panel.detail>
                    <x-strux::meta-panel.detail icon="phosphor-map-pin" label="Location">Leeds, United Kingdom</x-strux::meta-panel.detail>
                    <x-strux::meta-panel.detail icon="phosphor-envelope" label="Email" href="mailto:priya.natarajan@redshirt.example">priya.natarajan@redshirt.example</x-strux::meta-panel.detail>
                    <x-strux::meta-panel.detail icon="phosphor-link" label="Website" href="https://redshirt.example/" external>redshirt.example</x-strux::meta-panel.detail>
                </x-strux::meta-panel.section>

                <x-strux::meta-panel.section title="Teammates" gap="3">
                    <x-strux::meta-panel.entity name="Dana Ruiz" meta="Platform team" href="/people/dana-ruiz" initials="DR">
                        <x-strux::button variant="secondary-outline" size="sm" text="Message" />
                    </x-strux::meta-panel.entity>
                </x-strux::meta-panel.section>
            </x-strux::meta-panel>

            <main class="grow lg:ps-6">Priya's apps, groups and activity.</main>
        </div>

        // Right of the content
        <div class="lg:flex">
            <main class="grow lg:pe-6">Main content</main>

            <x-strux::meta-panel side="end" label="Help" class="shrink-0 lg:w-80">
                <x-strux::meta-panel.section title="Help Topics" muted gap="2">
                    <x-strux::meta-panel.link-item href="/docs/getting-started" icon="phosphor-book-open">Getting Started Guide</x-strux::meta-panel.link-item>
                    <x-strux::meta-panel.link-item href="/docs/permissions" icon="phosphor-shield-check">Roles and Permissions</x-strux::meta-panel.link-item>
                    <x-strux::meta-panel.link-item href="/support" icon="phosphor-lifebuoy" icon-class="text-icon-subtle">Contact Support</x-strux::meta-panel.link-item>
                </x-strux::meta-panel.section>
            </x-strux::meta-panel>
        </div>
--}}
@props([
    'as' => 'aside',
    'side' => null,
    'label' => null,
])

<{{ $as }}
    data-slot="meta-panel"
    @if (filled($label)) aria-label="{{ $label }}" @endif
    {{ $attributes->class([
        'flex flex-col divide-y divide-base text-default',
        'border-e border-base pe-6' => $side === 'start',
        'border-s border-base ps-6' => $side === 'end',
    ]) }}
>
    {{ $slot }}
</{{ $as }}>
