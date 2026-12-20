{{--
    <x-strux::timeline> — Vertical activity timeline with timestamps on the left, a
    connector line in the middle, and entry content on the right.

    Subcomponents
        <x-strux::timeline.item> — Single timeline entry. Props: time, title, icon.

    Notes
        Each item draws its own connector segment via :after; the last item
        hides the segment via `last:after:hidden`. No props on the root —
        styling is just a vertical stack. Caller can pass class/id/wire:* via
        attributes — merged onto the root.

    Examples
        <x-strux::timeline>
            <x-strux::timeline.item time="12:05PM" title='Created "Rotate the API Token" task'>
                Find more detailed instructions here.
            </x-strux::timeline.item>
            <x-strux::timeline.item time="12:05PM" title="Release v5.2.0 quick bug fix">
                Patch shipped to production.
            </x-strux::timeline.item>
        </x-strux::timeline>

        <x-strux::timeline>
            <x-strux::timeline.item time="Today" title="Audit log opened" icon="phosphor-shield-check">
                Two new policies were applied.
            </x-strux::timeline.item>
        </x-strux::timeline>
--}}

<!-- Timeline -->
<div {{ $attributes->class(['flex flex-col']) }}>
    {{ $slot }}
</div>
<!-- End Timeline -->
