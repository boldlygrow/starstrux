{{--
    <x-strux::page-header.bookmark> — A page's bookmark toggle, at the right
    end of the page header's bar (its `trailing` slot), after the state and
    badges: a 28px icon button, the outline bookmark, or the filled one in the
    accent when the page is bookmarked (`aria-pressed`). The product wires
    it: a wire:click, or a form's button.

    Props
        active  bool — the page is bookmarked                                false
        label   string — its tooltip and accessible name, the same whether   'Bookmark Page'
                pressed or not (`aria-pressed` says which)

    Example
        <x-slot:trailing>
            <x-strux::page-header.bookmark :active="$bookmarked" wire:click="toggleBookmark" />
        </x-slot:trailing>
--}}
@props([
    'active' => false,
    'label' => 'Bookmark Page',
])

<x-strux::tooltip :text="$label" placement="bottom">
    <button
        type="button"
        aria-pressed="{{ $active ? 'true' : 'false' }}"
        aria-label="{{ $label }}"
        {{ $attributes->class([
            'grid size-7 place-items-center rounded-md transition-colors duration-120 hover:bg-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control',
            'text-icon-subtle hover:text-icon' => ! $active,
            'text-accent' => $active,
        ]) }}
    ><x-icon :name="$active ? 'phosphor-bookmark-simple-fill' : 'phosphor-bookmark-simple'" class="size-4.5" aria-hidden="true" /></button>
</x-strux::tooltip>
