{{--
    <x-strux::meta-panel.section-header> — The heading of a meta-panel section.
    <x-strux::meta-panel.section title="…"> renders one for you; use this
    directly when the heading shares a row with a count or a link.

    Props
        as       string — tag: 'h2' to 'h6', 'p' or 'div'                     'h2'
        muted    bool — quieter heading (secondary colour, light weight),     false
                 for a block that supports the page, such as help links

    Examples
        <x-strux::meta-panel.section-header>Organizations</x-strux::meta-panel.section-header>

        <x-strux::meta-panel.section-header muted>Help Topics</x-strux::meta-panel.section-header>

        // A heading with a link beside it, in a section without `title`
        <x-strux::meta-panel.section>
            <div class="flex items-center justify-between gap-3">
                <x-strux::meta-panel.section-header as="h3">Teammates</x-strux::meta-panel.section-header>
                <x-strux::text-link href="/people" class="text-sm">View All</x-strux::text-link>
            </div>
        </x-strux::meta-panel.section>
--}}
@props([
    'as' => 'h2',
    'muted' => false,
])

<{{ $as }}
    data-slot="meta-panel-heading"
    {{ $attributes->class([
        'text-sm',
        'font-medium text-default' => ! $muted,
        'font-normal text-subtle' => $muted,
    ]) }}
>
    {{ $slot }}
</{{ $as }}>
