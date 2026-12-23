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
            <x-strux::timeline.item time="12:05 UTC" title='Created "Rotate the API Token" task'>
                Dana Ruiz assigned it to the platform team.
            </x-strux::timeline.item>
            <x-strux::timeline.item time="11:40 UTC" title="Release 5.2.1 deployed">
                Fixes the Slack invite retry. 38 tenants updated.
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
