<div class="flex max-w-2xl flex-col gap-8">
    <x-strux::tabs id="account" label="Account Sections">
        <x-slot:tabs>
            <x-strux::tabs.tab name="profile" active>Profile</x-strux::tabs.tab>
            <x-strux::tabs.tab name="security" :badge="2">Security</x-strux::tabs.tab>
            <x-strux::tabs.tab name="api">API Tokens</x-strux::tabs.tab>
        </x-slot:tabs>

        <x-strux::tabs.panel name="profile" active><p>Your name and photo.</p></x-strux::tabs.panel>
        <x-strux::tabs.panel name="security"><x-strux::button text="Reset Password" size="sm" /></x-strux::tabs.panel>
        <x-strux::tabs.panel name="api"><p>No tokens yet.</p></x-strux::tabs.panel>
    </x-strux::tabs>

    <div class="w-96">
        <x-strux::kanban id="board" label="Tickets" :columns="[
            ['key' => 'todo', 'title' => 'To Do', 'count' => 1],
            ['key' => 'doing', 'title' => 'Doing', 'count' => 0],
            ['key' => 'done', 'title' => 'Done', 'count' => 0],
        ]">
            <x-strux::kanban.column key="todo" title="To Do" :count="1" headless>
                <li class="rounded-lg bg-base p-2 text-sm">Rotate the token</li>
            </x-strux::kanban.column>
            <x-strux::kanban.column key="doing" title="Doing" :count="0" headless />
            <x-strux::kanban.column key="done" title="Done" :count="0" headless />
        </x-strux::kanban>
    </div>
</div>
