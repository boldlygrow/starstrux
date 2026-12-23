<div class="flex flex-wrap items-center gap-3">
    <button id="before" type="button" class="btn btn-secondary-outline">Before</button>
    <x-strux::button id="open-ticket" data-strux-open="ticket-drawer" aria-haspopup="dialog" aria-controls="ticket-drawer" text="Open TC-201" variant="secondary-outline" />
</div>

<x-strux::describe-sidebar id="ticket-drawer" overlay label="Ticket TC-201">
    <x-slot:header>
        <x-strux::describe-sidebar.header icon="phosphor-ticket" title="Rotate the Okta API Token" subtitle="TC-201 · IT Ops" />
    </x-slot:header>
    <x-strux::describe-sidebar.section title="Ticket">
        <x-strux::describe-sidebar.item label="Assignee" value="Dana Ruiz" />
        <x-strux::describe-sidebar.item label="Due" value="2026-10-20" mono />
    </x-strux::describe-sidebar.section>
    <x-slot:footer>
        <div class="grid grid-cols-2 gap-3">
            <x-strux::button id="ticket-reassign" size="sm" variant="secondary-outline" text="Reassign" block />
            <x-strux::button id="ticket-done" size="sm" variant="secondary-outline" text="Mark Done" block />
        </div>
    </x-slot:footer>
</x-strux::describe-sidebar>

{{-- A deep link: rendered open, not modal --}}
<x-strux::describe-sidebar id="linked-drawer" overlay open label="Ticket TC-188">
    <x-slot:header>
        <x-strux::describe-sidebar.header icon="phosphor-ticket" title="Renew the Slack Seats" subtitle="TC-188 · IT Ops" />
    </x-slot:header>
    <x-strux::describe-sidebar.section title="Ticket">
        <x-strux::describe-sidebar.item label="Assignee" value="Jeff Martin" />
    </x-strux::describe-sidebar.section>
</x-strux::describe-sidebar>
