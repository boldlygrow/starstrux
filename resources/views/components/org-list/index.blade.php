{{--
    <x-strux::org-list> — The organizations a user belongs to, as one
    bordered list with a hairline between rows.

    Props
        (none: class, id and wire:* go on the <ul>)

    Subcomponents
        <x-strux::org-list.item>   One organization: logo, name, membership line, an action.

    Notes
        A real <ul> of <li> rows, with role="list" so Safari keeps
        announcing it as a list (and how many organizations it holds)
        without list markers. Put only <x-strux::org-list.item> inside.

    Examples
        <x-strux::org-list>
            <x-strux::org-list.item name="Redshirt Systems" href="/orgs/redshirt" logo-src="/img/orgs/redshirt.svg" leave-modal="#leave-organization">
                Owner · 4 projects
            </x-strux::org-list.item>
            <x-strux::org-list.item name="Globex" href="/orgs/globex" initials="GX" leave-modal="#leave-organization">
                Member · 1 project
            </x-strux::org-list.item>
        </x-strux::org-list>

        // A custom action in place of Leave
        <x-strux::org-list class="max-w-lg">
            <x-strux::org-list.item name="Acme Corp" href="/orgs/acme" initials="AC">
                Admin · 12 projects
                <x-slot:actions>
                    <x-strux::button text="Manage" variant="secondary-outline" size="sm" as="a" href="/orgs/acme/settings" />
                </x-slot:actions>
            </x-strux::org-list.item>
        </x-strux::org-list>
--}}
<ul role="list" {{ $attributes->class(['divide-y divide-subtle rounded-xl border border-base bg-base']) }}>
    {{ $slot }}
</ul>
