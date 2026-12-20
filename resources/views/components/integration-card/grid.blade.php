{{--
    <x-strux::integration-card.grid> — Lays integration cards out in as many
    columns of at least 16rem as the container fits, one on a phone.

    Props
        none — your classes go on the grid (a fixed count: class="xl:grid-cols-3!")

    Slots
        default  <x-strux::integration-card>s                                required

    Notes
        The columns follow the container's width, not the viewport's, so the
        grid works in a narrow column as well as a full page. Cards in a row
        share a height.

    Examples
        <x-strux::integration-card.grid>
            <x-strux::integration-card name="Slack" description="Post deploy and incident alerts to a Slack channel." />
            <x-strux::integration-card name="GitHub" description="Start a deploy when a release tag is pushed." />
            <x-strux::integration-card name="PagerDuty" description="Page the on-call engineer when a tenant goes down." />
        </x-strux::integration-card.grid>
--}}

<div data-slot="integration-grid" {{ $attributes->class(['grid grid-cols-[repeat(auto-fill,minmax(min(100%,16rem),1fr))] gap-4']) }}>
    {{ $slot }}
</div>
