<x-strux::describe-sidebar id="identity" label="Identity Details" class="h-[30rem] w-96">
    <x-slot:header>
        <x-strux::describe-sidebar.header initials="DR" title="Dana Ruiz" subtitle="IT Operations" />
    </x-slot:header>

    <x-slot:rail>
        <x-strux::describe-sidebar.rail-item name="details" icon="phosphor-identification-card" label="Details" active />
        <x-strux::describe-sidebar.rail-item name="access" icon="phosphor-squares-four" label="Access" :count="2" />
        <x-strux::describe-sidebar.rail-item name="activity" icon="phosphor-clock-counter-clockwise" label="Activity" />
    </x-slot:rail>

    <x-strux::describe-sidebar.panel name="details" active>
        <x-strux::describe-sidebar.section title="Identity">
            <x-strux::describe-sidebar.item label="Email" value="dana.ruiz@redshirt.example" />
            <x-strux::describe-sidebar.item label="Employee ID" value="EMP-44821" mono />
        </x-strux::describe-sidebar.section>
    </x-strux::describe-sidebar.panel>
    <x-strux::describe-sidebar.panel name="access">
        <x-strux::describe-sidebar.section title="Access" :count="2">
            <x-strux::describe-sidebar.item label="Slack" value="Failing" />
            <x-strux::describe-sidebar.item label="Salesforce" value="Pending" />
        </x-strux::describe-sidebar.section>
    </x-strux::describe-sidebar.panel>
    <x-strux::describe-sidebar.panel name="activity">
        <x-strux::describe-sidebar.section title="Activity">
            <x-strux::describe-sidebar.item label="Last Sign-In" value="2026-12-22 09:14" mono />
        </x-strux::describe-sidebar.section>
    </x-strux::describe-sidebar.panel>
</x-strux::describe-sidebar>
