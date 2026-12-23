{{--
    <x-strux::kanban.hidden> — The list of hidden columns at the end of a
    board, each a .hidden-item that brings its column back.

    Props
        title  string — the heading; the region is named "{title} columns" 'Hidden'

    Slots
        default  <x-strux::kanban.hidden-item> rows

    Notes
        Place it last in the board. It isn't shown in the narrow (tabbed)
        view. Its heading takes the column titles' level. Attributes merge
        onto the <section>.

    Examples
        <x-strux::kanban.hidden>
            <x-strux::kanban.hidden-item title="Cancelled" :count="14" icon="phosphor-x-circle" action="show('cancelled')" />
        </x-strux::kanban.hidden>
--}}
@aware(['level' => null])
@props([
    'level' => null,
    'title' => 'Hidden',
])

@php
    $heading = 'h'.(filter_var($level, FILTER_VALIDATE_INT, ['options' => ['min_range' => 2, 'max_range' => 5]]) ?: 2);
@endphp

<section aria-label="{{ $title }} columns" {{ $attributes->class(['flex w-56 shrink-0 flex-col gap-1 @max-[48rem]/kanban:hidden']) }}>
    <{{ $heading }} class="flex min-h-8 items-center gap-2 px-2 text-sm font-semibold">
        <x-icon name="phosphor-eye-slash" class="size-4 shrink-0 text-icon-subtle" aria-hidden="true" />
        {{ $title }}
    </{{ $heading }}>
    <ul class="flex flex-col gap-0.5">
        {{ $slot }}
    </ul>
</section>
