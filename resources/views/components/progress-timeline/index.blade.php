{{--
    <x-strux::progress-timeline> — Vertical progress for a workflow with a known
    order (a joiner run, an onboarding wizard, a sync job). Each step shows
    whether it is complete, in progress, failed or still to come; the step in
    progress can list its sub-steps underneath.

    Subcomponents
        <x-strux::progress-timeline.step>     One step. Props: status, title,
                                            label, description, progress.
                                            Slot: <…substep> rows (optional).
        <x-strux::progress-timeline.substep>  One sub-step. Props: status, title,
                                            meta.

    Status (both levels)
        complete   green check in a solid ring; the line below it is solid green
        current    accent ring with a caret pointing at what is running (step
                   and sub-step); any icon via `icon`, or a live ring with
                   `progress`
        failed     red ✕ in a solid ring
        pending    dashed ring, title and text at reduced emphasis
        The line below a step is green when that step is complete and the quiet
        line colour otherwise (line-2 in dark mode, like the hairlines), so the
        green part of the rail shows how far the run got.

    Notes
        An <ol>: screen readers announce the count and order. Each node carries
        its status as visually hidden text, and the current step has
        aria-current="step". Attributes merge onto the root.

    Examples
        <x-strux::progress-timeline>
            <x-strux::progress-timeline.step status="complete" title="Identity Detected" label="Step 1" description="Okta directory sync · 09:02" />
            <x-strux::progress-timeline.step status="current" title="Provision Access" label="Step 3" description="2 of 5 apps done">
                <x-strux::progress-timeline.substep status="complete" title="Google Workspace Account" meta="09:03" />
                <x-strux::progress-timeline.substep status="current" title="Slack Workspace Invite" meta="Retrying · attempt 4" />
                <x-strux::progress-timeline.substep status="pending" title="GitHub Organization Invite" />
            </x-strux::progress-timeline.step>
            <x-strux::progress-timeline.step status="pending" title="Manager Approval" label="Step 4" description="Dana Ruiz" />
        </x-strux::progress-timeline>
--}}

<ol {{ $attributes->class(['flex flex-col text-foreground']) }}>
    {{ $slot }}
</ol>
