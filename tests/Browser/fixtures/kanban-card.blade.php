<ul class="flex w-80 flex-col gap-3">
    <x-strux::kanban.card key="TC-201" title="Rotate the Okta API Token" overlay="ticket-drawer">
        <x-slot:menu>
            <x-strux::dropdown.title>Move to</x-strux::dropdown.title>
            <x-strux::dropdown.item as="button" id="move-review">In Review</x-strux::dropdown.item>
            <x-strux::dropdown.item as="button" id="move-done">Done</x-strux::dropdown.item>
        </x-slot:menu>
        <x-slot:footer>
            <x-strux::kanban.priority level="urgent" />
            <x-strux::kanban.date at="2026-10-20" due />
        </x-slot:footer>
    </x-strux::kanban.card>
</ul>

<x-strux::describe-sidebar id="ticket-drawer" overlay label="Ticket TC-201">
    <x-slot:header>
        <x-strux::describe-sidebar.header icon="phosphor-ticket" title="Rotate the Okta API Token" subtitle="TC-201 · IT Ops" />
    </x-slot:header>
    <x-strux::describe-sidebar.section title="Ticket">
        <x-strux::describe-sidebar.item label="Assignee" value="Dana Ruiz" />
    </x-strux::describe-sidebar.section>
</x-strux::describe-sidebar>
