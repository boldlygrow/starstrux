{{--
    <x-strux::talent-card> — A person's profile card for a directory of
    people: a cover strip, the avatar overlapping it with an optional plan
    badge and quick actions, the name with a few facts and skill tags, and
    a row of actions at the bottom. A small <x-strux::card>, so it sits in a
    grid of cards like any other.

    Props
        (none) — class, id, wire:* and x-data go to the card

    Slots
        default    the parts below, in this order: cover, avatar, body, footer

    Subcomponents
        <x-strux::talent-card.cover>    The 96px strip at the top: an image, your own
                                        markup or a tint.
        <x-strux::talent-card.avatar>   The 62px avatar over the cover's lower edge,
                                        a plan badge, and an `actions` slot.
        <x-strux::talent-card.action>   An icon button for the avatar's actions.
        <x-strux::talent-card.body>     The name, then the details and tags; grows so
                                        the footer stays at the bottom.
        <x-strux::talent-card.details>  A list of label and value rows.
        <x-strux::talent-card.detail>   One row: Role, Email, Time zone…
        <x-strux::talent-card.tags>     Skill tags, with the ones past a limit behind
                                        a "+N" button.
        <x-strux::talent-card.tag>      One tag.
        <x-strux::talent-card.footer>   The actions row: <x-strux::button>s that share
                                        its width.

    Notes
        The avatar is pulled up over the cover, so put the avatar straight
        after the cover. Cards of different heights in one grid row line up
        their footers, because the body grows.

    Examples
        <x-strux::talent-card>
            <x-strux::talent-card.cover color="teal" />

            <x-strux::talent-card.avatar src="/img/people/priya.jpg" alt="Priya Raman" badge="Lead">
                <x-slot:actions>
                    <x-strux::talent-card.action icon="phosphor-star" label="Add to Favorites" wire:click="favorite" />
                    <x-strux::dropdown align="end" id="priya-actions">
                        <x-slot:trigger>
                            <x-strux::talent-card.action
                                id="priya-actions"
                                icon="phosphor-dots-three-vertical"
                                label="More Actions"
                                :tooltip="false"
                                data-dropdown-trigger
                                aria-haspopup="menu"
                                aria-expanded="false"
                            />
                        </x-slot:trigger>
                        <x-strux::dropdown.item as="button" icon="phosphor-user-plus">Add to Team</x-strux::dropdown.item>
                        <x-strux::dropdown.item as="button" icon="phosphor-trash" class="text-destructive">Remove</x-strux::dropdown.item>
                    </x-strux::dropdown>
                </x-slot:actions>
            </x-strux::talent-card.avatar>

            <x-strux::talent-card.body name="Priya Raman">
                <x-strux::talent-card.details>
                    <x-strux::talent-card.detail label="Role" value="Site Reliability Engineer" />
                    <x-strux::talent-card.detail label="Email" value="priya.raman@redshirt.example" />
                    <x-strux::talent-card.detail label="Time Zone" value="UTC+05:30" />
                </x-strux::talent-card.details>

                <x-strux::talent-card.tags :tags="['Kubernetes', 'Terraform', 'PostgreSQL', 'Go', 'Incident Response', 'GCP']" :limit="4" />
            </x-strux::talent-card.body>

            <x-strux::talent-card.footer>
                <x-strux::button text="Message" variant="secondary" prefix-icon="phosphor-chat-circle" block wire:click="message" />
                <x-strux::button text="View Profile" block as="a" href="/people/priya" />
            </x-strux::talent-card.footer>
        </x-strux::talent-card>

        // Initials, a tinted cover, no badge
        <x-strux::talent-card>
            <x-strux::talent-card.cover color="indigo" />
            <x-strux::talent-card.avatar initials="MO" alt="Marcus Okafor" color="indigo" />
            <x-strux::talent-card.body name="Marcus Okafor" as="h3">
                <x-strux::talent-card.details>
                    <x-strux::talent-card.detail label="Role" value="Database Engineer" />
                </x-strux::talent-card.details>
                <x-strux::talent-card.tags :tags="['Cloud SQL', 'Backups']" />
            </x-strux::talent-card.body>
            <x-strux::talent-card.footer>
                <x-strux::button text="View Profile" block as="a" href="/people/marcus" />
            </x-strux::talent-card.footer>
        </x-strux::talent-card>
--}}
<x-strux::card size="sm" {{ $attributes }}>
    {{ $slot }}
</x-strux::card>
