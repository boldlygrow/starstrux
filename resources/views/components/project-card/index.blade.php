{{--
    <x-strux::project-card> — One project at a glance, for a grid of them: a
    header (logo, title, client, menu), a strip of counts, label/value rows
    (due date, owner, team) and a footer with activity counts and a
    completion bar. Every part is optional and they stack in the order
    written.

    A small <x-strux::card> (size="sm") underneath, so it sits beside other
    cards at the same padding and corner.

    Props
        none — other attributes (class, id, wire:*, x-data) merge onto the
        card root

    Subcomponents
        <x-strux::project-card.header>        Logo, title, client and a menu.
        <x-strux::project-card.stats>         A strip of 2 to 4 counts.
        <x-strux::project-card.stat>          One count and its label.
        <x-strux::project-card.meta>          The label/value rows.
        <x-strux::project-card.meta-row>      One row: text, a person, or any markup.
        <x-strux::project-card.category>      A category chip with a colour dot.
        <x-strux::project-card.footer>        Activity counts and the completion bar.
        <x-strux::project-card.footer-stat>   One activity count with its icon.

    Notes
        In a grid the cards stretch to the tallest in the row and the footer
        stays at the bottom. The title truncates to one line, with the full
        title in a tooltip.

        A team goes in a meta row as an <x-strux::avatar.group> (first
        example).

    Examples
        <x-strux::project-card>
            <x-strux::project-card.header title="Billing Migration" subtitle="Acme Corp">
                <x-slot:logo>
                    <x-icon name="phosphor-credit-card" class="size-6" aria-hidden="true" />
                </x-slot:logo>
                <x-slot:menu>
                    <x-strux::dropdown icon="phosphor-dots-three-vertical" align="end">
                        <x-strux::dropdown.item as="button" icon="phosphor-pencil-simple" wire:click="edit">Edit</x-strux::dropdown.item>
                        <x-strux::dropdown.item as="button" icon="phosphor-copy" wire:click="duplicate">Duplicate</x-strux::dropdown.item>
                        <x-strux::dropdown.item as="button" icon="phosphor-trash" class="text-destructive" wire:click="delete">Delete</x-strux::dropdown.item>
                    </x-strux::dropdown>
                </x-slot:menu>
            </x-strux::project-card.header>

            <x-strux::project-card.stats>
                <x-strux::project-card.stat value="34" label="Tasks" />
                <x-strux::project-card.stat value="19" label="In Progress" />
                <x-strux::project-card.stat value="14" label="Done" />
            </x-strux::project-card.stats>

            <x-strux::project-card.meta>
                <x-strux::project-card.meta-row label="Due Date" value="2026-07-12" />
                <x-strux::project-card.meta-row label="Category">
                    <x-strux::project-card.category color="purple">Infrastructure</x-strux::project-card.category>
                </x-strux::project-card.meta-row>
                <x-strux::project-card.meta-row label="Owner" value="Dana Reyes" initials="DR" />
                <x-strux::project-card.meta-row label="Team">
                    <x-strux::avatar.group surface="ring-card">
                        <x-strux::avatar initials="JC" alt="Jordan Cole" size="xs" />
                        <x-strux::avatar initials="SP" alt="Sam Patel" size="xs" />
                        <x-strux::avatar initials="+2" alt="2 more members" size="xs" />
                    </x-strux::avatar.group>
                </x-strux::project-card.meta-row>
            </x-strux::project-card.meta>

            <x-strux::project-card.footer :progress="38">
                <x-strux::project-card.footer-stat icon="phosphor-chats" label="comments">2</x-strux::project-card.footer-stat>
                <x-strux::project-card.footer-stat icon="phosphor-paperclip" label="attachments">1</x-strux::project-card.footer-stat>
            </x-strux::project-card.footer>
        </x-strux::project-card>

        // Header and progress only
        <x-strux::project-card>
            <x-strux::project-card.header title="Station Rollout" subtitle="Platform Team" />
            <x-strux::project-card.footer :progress="100" />
        </x-strux::project-card>
--}}
<x-strux::card size="sm" {{ $attributes }}>
    {{ $slot }}
</x-strux::card>
