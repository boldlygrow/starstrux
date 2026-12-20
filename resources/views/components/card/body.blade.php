{{--
    <x-strux::card.body> — Main content area of a card.

    Props
        flush     bool — no side padding, so the content runs edge to edge    false
                  (tables). Otherwise the body pads px-6 (px-4 in a size="sm"
                  card); vertical spacing comes from the card itself.
        padded    deprecated, no effect. Before the card dropped its own side   true
                  padding, `:padded="false"` removed the body's padding so the
                  content sat at the card's inset. The body now provides that
                  inset itself, so `:padded="false"` still looks the same.
                  Use `flush` for edge-to-edge content.

    Examples
        <x-strux::card.body>1,247 active today</x-strux::card.body>
        <x-strux::card.body flush><table>...</table></x-strux::card.body>
--}}
@props([
    'flush' => false,
    'padded' => true,
])

<div
    data-slot="card-content"
    {{ $attributes->class([
        'text-foreground leading-normal text-base',
        'px-6 group-data-[size=sm]/card:px-4' => ! $flush,
    ]) }}
>
    {{ $slot }}
</div>
