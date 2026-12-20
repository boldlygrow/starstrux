{{--
    <x-strux::card.alt> — Older: the card from before the 2026-11 design. Use <x-strux::card>.

    A white card with a rounded-xl border, an optional header row (title, subtitle and actions) over a padded body,
    and an optional grey footer, in raw colours that ignore dark mode.

    Props
        title     string — the header's <h3>             null
        subtitle  string — a grey line under the title   null
        padded    bool — 20px padding around the body    true

    Slots
        default  the body
        actions  buttons at the right of the header row, when there is a title or subtitle
        header   more content at the end of the header row; shows the row without a title too
        footer   a grey bar under the body, with a top border

    Notes
        Kept for old pages only. The design lint reports any use of it as an error ("Legacy .alt component"). New
        code uses <x-strux::card>. Its parts there are sub-components: card.header, card.title, card.description,
        card.body and card.footer.
--}}
@props([
    'title' => null,
    'subtitle' => null,
    'padded' => true,
])

<div {{ $attributes->class('flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl') }}>
    @if ($title || $subtitle || isset($header))
        <div class="border-b border-gray-200 px-5 py-4 flex items-center justify-between gap-3">
            <div class="min-w-0">
                @if ($title)
                    <h3 class="text-base font-semibold text-gray-800">{{ $title }}</h3>
                @endif
                @if ($subtitle)
                    <p class="text-sm text-gray-500 mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="shrink-0 flex items-center gap-2">{{ $actions }}</div>
            @endisset
            @isset($header)
                {{ $header }}
            @endisset
        </div>
    @endif

    <div @class([
        'p-5' => $padded,
        'min-w-0' => true,
    ])>
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="border-t border-gray-200 px-5 py-4 bg-gray-50 rounded-b-xl">
            {{ $footer }}
        </div>
    @endisset
</div>
