{{--
    <x-strux::sidebar.group> — Section of the sidebar with a header label.

    Two modes:

      - Static (default)  Renders the label as an uppercase eyebrow with a
                          divider above (collapses cleanly when first child).
      - Collapsible       When `collapsible` is true, the header becomes a
                          toggle button and the body collapses under it.

    Props
        label         string                                              null
                      Text shown in the group header. Hidden when the
                      parent sidebar is minified.
        collapsible   bool                                                false
                      The header becomes a button that shows and hides the
                      rows, with a caret that turns while they're open.
        open          bool                                                true
                      Initial expanded state for collapsible groups.

    Attributes
        id            the root's id, which also names the toggle          'sidebar-group-{label slug}'
                      (`{id}-toggle`) and the rows (`{id}-content`)

    Notes
        Designed to host one or more `<x-strux::sidebar.item>` children. The
        underlying <ul> is auto-emitted so callers don't manage list
        markup themselves.

        Collapsible: the struxCollapsible Alpine component
        (<x-strux::overlay.script>). The toggle is a <button> with
        `aria-expanded` and `aria-controls`; Enter or Space toggles it, and
        the rows are a region named by it, animated open and shut in 200ms.
        A Livewire update keeps the state the user left it in.

        In a minified rail the label hides, and a collapsible group's
        toggle with it (`in-data-minified:hidden`), so only the items'
        icons remain; a shut group stays shut until the sidebar is
        expanded again.

    Examples
        <x-strux::sidebar.group label="Home">
            <x-strux::sidebar.item href="/" icon="phosphor-house" active>Dashboard</x-strux::sidebar.item>
        </x-strux::sidebar.group>

        <x-strux::sidebar.group label="Settings" collapsible>
            <x-strux::sidebar.item href="/settings/profile">Profile</x-strux::sidebar.item>
            <x-strux::sidebar.item href="/settings/billing">Billing</x-strux::sidebar.item>
        </x-strux::sidebar.group>

        // collapsed by default
        <x-strux::sidebar.group label="Archive" collapsible :open="false">
            <x-strux::sidebar.item href="/archive/posts">Posts</x-strux::sidebar.item>
        </x-strux::sidebar.group>
--}}
@props([
    'label' => null,
    'collapsible' => false,
    'open' => true,
])

@php
    // Stable across Livewire renders, so aria-controls keeps pointing at the rows after a morph
    $groupId = filled($attributes->get('id')) ? $attributes->get('id') : 'sidebar-group-' . (\Illuminate\Support\Str::slug((string) $label) ?: 'group');
    $contentId = $groupId . '-content';
@endphp

<div {{ $attributes->class(['border-sidebar-divider mt-3 flex flex-col border-t pt-3 first:mt-0 first:border-t-0 first:pt-0']) }}>
    @if ($collapsible)
        <div x-data="struxCollapsible" data-open="{{ $open ? 'true' : 'false' }}">
            @if (filled($label))
                <button id="{{ $groupId }}-toggle" class="eyebrow group/toggle in-data-minified:hidden hover:bg-sidebar-nav-hover focus:outline-hidden focus:bg-sidebar-nav-focus mb-2 flex w-full items-center gap-x-2 rounded-lg px-2.5 py-1 text-xs" type="button" x-on:click="toggle" x-bind:aria-expanded="open" aria-expanded="{{ $open ? 'true' : 'false' }}" aria-controls="{{ $contentId }}">
                    <span class="flex-1 text-start">{{ $label }}</span>
                    <x-icon class="group-aria-expanded/toggle:rotate-180 size-3 shrink-0 transition-transform duration-200" name="phosphor-caret-down" aria-hidden="true" />
                </button>
            @endif

            <div id="{{ $contentId }}" role="region" @if (filled($label)) aria-labelledby="{{ $groupId }}-toggle" @endif x-show="open" x-collapse.duration.200ms @unless ($open) x-cloak @endunless class="w-full">
                <ul class="flex flex-col">
                    {{ $slot }}
                </ul>
            </div>
        </div>
        @once
            <x-strux::overlay.script />
        @endonce
    @else
        @if (filled($label))
            <span class="eyebrow in-data-minified:hidden mt-1 mb-3 block ps-2.5 text-xs">
                {{ $label }}
            </span>
        @endif

        <ul class="flex flex-col">
            {{ $slot }}
        </ul>
    @endif
</div>
