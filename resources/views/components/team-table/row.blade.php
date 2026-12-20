{{--
    <x-strux::team-table.row> — One team in a <x-strux::team-table>: a <tr>
    whose four cells follow the table's headings.

    Props
        name          string — the team's name or handle                      ''
        href          string — makes the name a link                          null
        icon          string — Phosphor icon before the name                  null
                      ('phosphor-hash', 'phosphor-users-three')
        tags          array — strings, shown as quiet badges under the name   []
        description   string — what the team does (the slot is used when      null
                      this is empty)
        meta          string — a quieter line under the description           null
                      ("Updated 2026-11-30")
        avatars       array — the members, for <x-strux::avatar-group>; each  []
                      ['src' => ?string, 'alt' => string, 'initials' => ?string]
        maxAvatars    int — faces shown before the +N count                   4

    Slots
        default       the description, as markup, when `description` is empty
        members       replaces the members' faces
        actions       buttons before the menu (Join Team, Leave Team)
        menu          <x-strux::dropdown.item> rows; when set, an "Actions
                      for {name}" menu button ends the row

    Notes
        The menu is a <x-strux::dropdown> (its script keeps aria-expanded,
        and the menu opens in the top layer, clear of the table). Its trigger is named "Actions for {name}",
        and its id is derived from `name` and `href`, so it holds across
        Livewire renders. Give a destructive item class="text-destructive".

        Each member's `alt` is their name: screen readers get the list of
        names, every one including those behind the +N, and the faces are
        hidden from them.

        Attributes go on the <tr>: wire:key, class.

    Examples
        <x-strux::team-table.row
            name="support"
            href="/teams/support"
            icon="phosphor-hash"
            :tags="['Customers', 'Escalations']"
            description="Answers tenant tickets and runs the incident rota."
            :avatars="[
                ['initials' => 'AR', 'alt' => 'Anna Richter'],
                ['initials' => 'MC', 'alt' => 'Mark Colbert'],
                ['initials' => 'SK', 'alt' => 'Sara Kim'],
            ]"
        >
            <x-slot:actions>
                <x-strux::button text="Request Sent" variant="secondary-outline" size="sm" prefixIcon="phosphor-check" disabled disabledTooltip="A team lead reviews your request." />
            </x-slot:actions>
        </x-strux::team-table.row>

        <x-strux::team-table.row
            name="data"
            :tags="['Analytics', 'Warehouse']"
            description="Keeps the reporting warehouse and its exports running."
            meta="Created 2026-09-02"
            :avatars="[
                ['initials' => 'UN', 'alt' => 'Uma Nair'],
                ['initials' => 'LP', 'alt' => 'Liam Perez'],
                ['initials' => 'GT', 'alt' => 'Gia Tran'],
                ['initials' => 'KS', 'alt' => 'Ken Sato'],
                ['initials' => 'OB', 'alt' => 'Ola Berg'],
                ['initials' => 'PQ', 'alt' => 'Pat Quinn'],
            ]"
        >
            <x-slot:actions>
                <x-strux::button text="Join Team" variant="secondary-outline" size="sm" wire:click="join('data')" />
            </x-slot:actions>
            <x-slot:menu>
                <x-strux::dropdown.item as="button" icon="phosphor-pencil-simple" wire:click="edit('data')">Edit Team</x-strux::dropdown.item>
                <x-strux::dropdown.item as="button" icon="phosphor-archive" wire:click="archive('data')">Archive Team</x-strux::dropdown.item>
                <x-strux::dropdown.divider />
                <x-strux::dropdown.item as="button" icon="phosphor-trash" class="text-destructive" wire:click="delete('data')">Delete Team</x-strux::dropdown.item>
            </x-slot:menu>
        </x-strux::team-table.row>
--}}
@props([
    'name' => '',
    'href' => null,
    'icon' => null,
    'tags' => [],
    'description' => null,
    'meta' => null,
    'avatars' => [],
    'maxAvatars' => 4,
])

@php
    $avatars = is_array($avatars) ? $avatars : [];
    $tags = is_array($tags) ? $tags : [];

    // Names go to screen readers as text; the faces are drawn without alt
    // text (an initials avatar can't carry a name accessibly) and hidden.
    $memberNames = array_values(array_filter(array_map(fn ($member) => $member['alt'] ?? null, $avatars), 'filled'));
    $faces = array_map(fn ($member) => array_merge($member, ['alt' => '']), $avatars);

    // Same rule as avatar-group (no "+1": the last face shows instead), but
    // the count is drawn here in the secondary text colour
    $maxFaces = max(1, (int) $maxAvatars);
    $hiddenCount = count($faces) > $maxFaces + 1 ? count($faces) - $maxFaces : 0;
    $shownFaces = $hiddenCount ? array_slice($faces, 0, $maxFaces) : $faces;

    $menuId = 'team-row-' . substr(md5($name . '|' . $href), 0, 10) . '-menu';
    $menuLabel = filled($name) ? "Actions for {$name}" : 'Actions';
@endphp

<tr data-slot="team-table-row" {{ $attributes }}>
    {{-- Team --}}
    <td class="px-3 py-3 ps-4 align-top whitespace-nowrap">
        @if (filled($href))
            <a
                href="{{ $href }}"
                class="inline-flex items-center gap-1.5 rounded-sm font-medium text-default underline-offset-3 hover:text-primary-hover hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control"
            >
                @if (filled($icon))<x-icon :name="$icon" class="size-4 shrink-0 text-icon-subtle" aria-hidden="true" />@endif
                <span>{{ $name }}</span>
            </a>
        @else
            <span class="inline-flex items-center gap-1.5 font-medium text-default">
                @if (filled($icon))<x-icon :name="$icon" class="size-4 shrink-0 text-icon-subtle" aria-hidden="true" />@endif
                <span>{{ $name }}</span>
            </span>
        @endif

        @if (count($tags))
            <ul class="mt-1.5 flex flex-wrap gap-1">
                @foreach ($tags as $tag)
                    <li><x-strux::badge variant="plain">{{ $tag }}</x-strux::badge></li>
                @endforeach
            </ul>
        @endif
    </td>

    {{-- Description --}}
    <td class="px-3 py-3 align-top">
        <div class="max-w-lg min-w-64">
            @if (filled($description))
                <p class="font-normal text-subtle">{{ $description }}</p>
            @elseif ($slot->isNotEmpty())
                <div class="font-normal text-subtle">{{ $slot }}</div>
            @endif

            @if (filled($meta))
                <p class="mt-1 text-xs font-normal text-subtle">{{ $meta }}</p>
            @endif
        </div>
    </td>

    {{-- Members --}}
    <td class="px-3 py-3 align-top whitespace-nowrap">
        @isset($members)
            {{ $members }}
        @elseif (count($faces))
            <div class="flex items-center gap-1.5" @if (count($memberNames)) aria-hidden="true" @endif>
                <x-strux::avatar-group :avatars="$shownFaces" :max="count($shownFaces)" size="sm" ring="ring-card" />
                @if ($hiddenCount)
                    <span class="text-xs font-medium text-subtle tabular-nums">+{{ $hiddenCount }}</span>
                @endif
            </div>
            @if (count($memberNames))
                <span class="sr-only">{{ implode(', ', $memberNames) }}</span>
            @endif
        @endisset
    </td>

    {{-- Actions --}}
    <td class="px-3 py-3 pe-4 align-top text-end whitespace-nowrap">
        <div class="inline-flex items-center justify-end gap-2">
            @isset($actions)
                {{ $actions }}
            @endisset

            @isset($menu)
                <x-strux::dropdown :id="$menuId" align="end">
                    <x-slot:trigger>
                        <x-strux::button
                            :id="$menuId"
                            variant="ghost"
                            size="sm"
                            icon="phosphor-dots-three-vertical"
                            data-dropdown-trigger
                            aria-haspopup="menu"
                            aria-expanded="false"
                            :aria-controls="$menuId . '-menu'"
                            :aria-label="$menuLabel"
                        />
                    </x-slot:trigger>
                    {{ $menu }}
                </x-strux::dropdown>
            @endisset
        </div>
    </td>
</tr>
