{{--
    <x-strux::page-header.alt> — Older: the page header from before the 2026-11 design. Use <x-strux::page-header>.

    A 24px <h1> title, an optional grey subtitle, and the slot's actions at the right.

    Props
        title     string — the <h1>                      required
        subtitle  string — a grey line under the title   null

    Slots
        default  actions at the right of the title

    Notes
        Kept for old pages only. The design lint reports any use of it as an error ("Legacy .alt component"). New
        code uses <x-strux::page-header>. The new header sits in the layout's shell: a breadcrumb title, its main
        action joined to a "…" menu, and a bar of tabs, IDs and the record's state.
--}}
@props([
    'title',
    'subtitle' => null,
])

<div {{ $attributes->class('mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3') }}>
    <div class="min-w-0">
        <h1 class="text-2xl font-semibold text-gray-800">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1 text-sm text-gray-500">{{ $subtitle }}</p>
        @endif
    </div>
    @if ($slot->isNotEmpty())
        <div class="shrink-0 flex flex-wrap items-center gap-2">{{ $slot }}</div>
    @endif
</div>
