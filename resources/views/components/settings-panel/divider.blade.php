{{--
    <x-strux::settings-panel.divider> — A full-width rule between two sections
    of a <x-strux::settings-panel>, or of any stacked settings layout.

    Props
        none; classes pass through (e.g. class="my-2")

    Notes
        A real <hr>, so a screen reader announces the break. For a rule with
        a title in it use <x-strux::divider-hr-labeled variant="section">.

    Examples
        <x-strux::settings-panel title="Notifications">
            <div>...the notification matrix...</div>
            <x-strux::settings-panel.divider />
            <div>...email preferences...</div>
        </x-strux::settings-panel>
--}}
<hr {{ $attributes->class(['border-base']) }}>
