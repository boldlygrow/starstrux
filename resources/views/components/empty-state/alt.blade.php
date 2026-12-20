{{--
    <x-strux::empty-state.alt> — Older: the empty state from before the 2026-11 design. Use <x-strux::empty-state>.

    A centred icon, title and description, with the slot's actions under them, in raw colours.

    Props
        icon         icon name — 48px, above the title   'phosphor-folder-open'
        title        string — the heading                required
        description  string — a line under the title     null

    Slots
        default  actions under the description

    Notes
        Kept for old pages only. The design lint reports any use of it as an error ("Legacy .alt component"). New
        code uses <x-strux::empty-state>. Inside a card, use <x-strux::card-empty-state>.
--}}
@props([
    'icon' => 'phosphor-folder-open',
    'title',
    'description' => null,
])

<div {{ $attributes->class('flex flex-col items-center justify-center text-center px-6 py-12') }}>
    <x-dynamic-component :component="$icon" class="size-12 text-gray-400" />
    <h3 class="mt-4 text-base font-semibold text-gray-800">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1 text-sm text-gray-500 max-w-md">{{ $description }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
