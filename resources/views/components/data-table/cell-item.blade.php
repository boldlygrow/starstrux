{{--
    <x-strux::data-table.cell-item> — A thumbnail and a title, for a row that
    is a thing: a product, an app, a plan. The title links to the record when
    `href` is set.

    Props
        title       string — the item's name (the slot wins when filled)       null
        href        string — the record's URL; plain text when null            null
        image       string — thumbnail URL                                     null
        initials    string — letters shown when there's no image               ''
        alt         string — describes the image when it says more than the    null
                    title does. When null the thumbnail is decorative: the
                    title beside it already names the row

    Notes
        The thumbnail is a 38px <x-strux::avatar> square. With neither an
        image nor initials there's no thumbnail. The initials tile is hidden
        from screen readers, which read the title instead.

    Examples
        <x-strux::data-table.cell-item
            :image="$app->icon_url"
            :title="$app->name"
            :href="$app->url"
        />

        // Initials, no link
        <x-strux::data-table.cell-item initials="BI" title="Billing Insights" />
--}}
@props([
    'title' => null,
    'href' => null,
    'image' => null,
    'initials' => '',
    'alt' => null,
])

<x-strux::data-table.cell {{ $attributes }}>
    <div class="flex items-center gap-3">
        @if (filled($image))
            <x-strux::avatar :src="$image" :alt="$alt ?? ''" />
        @elseif (filled($initials))
            <x-strux::avatar :initials="$initials" aria-hidden="true" />
        @endif

        @if (filled($href))
            <a
                href="{{ $href }}"
                class="min-w-0 rounded-sm font-medium text-default underline-offset-3 hover:text-primary-hover hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control"
            >{{ $slot->isNotEmpty() ? $slot : $title }}</a>
        @else
            <span class="min-w-0 font-medium text-default">{{ $slot->isNotEmpty() ? $slot : $title }}</span>
        @endif
    </div>
</x-strux::data-table.cell>
