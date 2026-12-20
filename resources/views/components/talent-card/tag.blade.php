{{--
    <x-strux::talent-card.tag> — One skill tag: a 28px chip with a hairline
    edge (the shared chip recipe). <x-strux::talent-card.tags> renders these
    for its `tags`, in the row and behind "+N"; use it directly in that
    component's slot.

    Slots
        default  the tag's text

    Examples
        <x-strux::talent-card.tag>Kubernetes</x-strux::talent-card.tag>
        <x-strux::talent-card.tag>Incident Response</x-strux::talent-card.tag>
--}}
<span {{ $attributes->class(['inline-flex h-7 items-center gap-1.5 rounded-md border border-base px-2 text-xs font-medium whitespace-nowrap text-default']) }}>
    {{ $slot }}
</span>
