{{--
    <x-strux::describe-card> — A small card of record details, label above
    value. Stack several in a side column (identity, about, groups), or use
    one inside a page. Room for chips, avatars and a clamped description.

    Props
        title   string|null — card title ("Identity")                   null
        fields  bool — wrap the items in a <dl>; false for other content true
        as      'h2' | 'h3' | 'h4' | 'p' — the title's element           'h3'
        A card with a title starts with a title row: the title on the left
        as an eyebrow (12px uppercase, 600, wider tracking, the subtle grey
        colour), and on the right the `meta`, `action` and `menu` slots. Its
        bottom line stops 12px from the card's edges and the content sits
        20px in. The title stays a heading (`as`). Pages fill the slots;
        they don't build their own title rows.

    Slots
        default  <x-strux::describe-card.item> rows
        meta     an ID (<x-strux::code-chip>), a count or badges, on the    optional
                 right of the title row
        action   a small button on the right of the title row, after the  optional
                 meta, for the card's one main action
        menu     <x-strux::dropdown.item> rows for the card's actions,      optional
                 behind a bordered "…" button at the end of the title row
        aside    a picture beside the details, top right, such as a       optional
                 person's photo (<x-strux::avatar size="xl">)

    Subcomponents
        <x-strux::describe-card.item>     label above value
        <x-strux::describe-card.profile>  the record's own card: avatar,
                                        title, subtitle and actions

    Examples
        <div class="flex w-96 flex-col gap-3">
            <x-strux::describe-card.profile initials="SM" title="Sarah Miller" subtitle="Senior Software Engineer · Platform">
                <x-slot:actions>
                    <x-strux::button variant="secondary-outline" icon="phosphor-envelope-simple" aria-label="Email" />
                    <x-strux::button variant="secondary-outline" prefix-icon="phosphor-pencil-simple" text="Edit" class="ms-auto" />
                </x-slot:actions>
            </x-strux::describe-card.profile>

            <x-strux::describe-card title="Identity">
                <x-strux::describe-card.item label="Email" value="sarah.miller@redshirt.example" />
                <x-strux::describe-card.item label="Status">
                    <x-strux::badge variant="plain" color="green" size="sm" rounded="md" dot>Active</x-strux::badge>
                </x-strux::describe-card.item>
                <x-strux::describe-card.item label="Note from HR" :clamp="3" more="/identities/44821/notes">Joins the platform team…</x-strux::describe-card.item>
            </x-strux::describe-card>
        </div>
--}}
@props([
    'title' => null,
    'fields' => true,
    'as' => 'h3',
])

@php
    $tag = in_array($as, ['h2', 'h3', 'h4', 'p'], true) ? $as : 'h3';
    $body = $fields ? 'dl' : 'div';
    $titleRow = filled($title) || isset($action) || (isset($menu) && $menu->isNotEmpty());
    $hasMeta = isset($meta) && $meta->isNotEmpty();
    $hasMenu = isset($menu) && $menu->isNotEmpty();
@endphp

<section {{ $attributes->class([
    'rounded-xl border border-border bg-card text-foreground shadow-2xs',
    // With a title row the content sits 20px in and the row's line 12px, so the line reaches a little past the text
    'px-5 py-4' => $titleRow,
    'p-4' => ! $titleRow,
]) }}>
    @if ($titleRow)
        {{-- 48px tall whatever it holds, so the rows of cards side by side line up. Its line stops 12px from the card's
             edges, like the sidebar's dividers, and the title sits 20px in, with the content. --}}
        <div class="-mx-2 -mt-4 mb-4 flex min-h-12 items-center justify-between gap-3 border-b px-2 py-1.5">
            @if (filled($title))
                <{{ $tag }} class="eyebrow min-w-0 truncate font-sans text-xs">{{ $title }}</{{ $tag }}>
            @else
                <span></span>
            @endif
            @if ($hasMeta || isset($action) || $hasMenu)
                <div class="flex shrink-0 items-center gap-2">
                    @if ($hasMeta)
                        {{ $meta }}
                    @endif
                    @isset($action)
                        <div class="flex items-center gap-2 text-xs">{{ $action }}</div>
                    @endisset
                    @if ($hasMenu)
                        <x-strux::dropdown align="end" :label="filled($title) ? $title . ' Actions' : 'More Actions'">
                            <x-slot:trigger>
                                <x-strux::tooltip :text="filled($title) ? $title . ' Actions' : 'More Actions'">
                                    <x-strux::button
                                        variant="secondary"
                                        size="sm"
                                        icon="phosphor-dots-three-vertical"
                                        data-dropdown-trigger
                                        aria-haspopup="menu"
                                        aria-expanded="false"
                                        :aria-label="filled($title) ? $title . ' Actions' : 'More Actions'"
                                    />
                                </x-strux::tooltip>
                            </x-slot:trigger>
                            {{ $menu }}
                        </x-strux::dropdown>
                    @endif
                </div>
            @endif
        </div>
    @endif
    @if (isset($aside) && $aside->isNotEmpty())
        {{-- Beside the details, not in them, so the <dl> stays valid --}}
        <div class="flex items-start gap-4">
            <{{ $body }} class="flex min-w-0 flex-1 flex-col gap-3.5">{{ $slot }}</{{ $body }}>
            <div class="shrink-0">{{ $aside }}</div>
        </div>
    @else
        <{{ $body }} class="flex flex-col gap-3.5">{{ $slot }}</{{ $body }}>
    @endif
</section>
