<div class="w-72 border border-base bg-subtle">
    <x-strux::app-sidebar.tabs id="tools" label="Workspace Tools">
        <x-slot:tabs>
            <x-strux::app-sidebar.tab name="navigate" icon="phosphor-compass" label="Navigate" />
            <x-strux::app-sidebar.tab name="search" icon="phosphor-magnifying-glass" label="Search" />
            <x-strux::app-sidebar.tab name="docs" icon="phosphor-book-open-text" label="Docs" />
        </x-slot:tabs>
        <x-strux::app-sidebar.tab-panel name="navigate"><p class="p-4">Pages</p></x-strux::app-sidebar.tab-panel>
        <x-strux::app-sidebar.tab-panel name="search"><x-strux::app-sidebar.search-panel url="/tests/Browser/fixtures/nav-search.json" :icons="['phosphor-compass', 'phosphor-cube']" /></x-strux::app-sidebar.tab-panel>
        <x-strux::app-sidebar.tab-panel name="docs"><p class="p-4">Guides</p></x-strux::app-sidebar.tab-panel>
    </x-strux::app-sidebar.tabs>
</div>
