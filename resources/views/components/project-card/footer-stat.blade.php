{{--
    <x-strux::project-card.footer-stat> — One activity count in a
    <x-strux::project-card.footer>: an icon and a number, with a word for
    screen readers so "2" reads as "2 comments".

    Props
        icon     string — Phosphor icon before the count (decorative)       null
        label    string — what the count is, for screen readers only        null
                 ("comments")

    Slots
        default    the count                                                required

    Notes
        Counts sit side by side with a gap; the footer spaces them. Other
        attributes merge onto the count.

    Examples
        <x-strux::project-card.footer-stat icon="phosphor-chats" label="comments">2</x-strux::project-card.footer-stat>
        <x-strux::project-card.footer-stat icon="phosphor-paperclip" label="attachments">1</x-strux::project-card.footer-stat>
--}}
@props([
    'icon' => null,
    'label' => null,
])

<span {{ $attributes->class(['inline-flex items-center gap-1 text-xs font-normal tabular-nums text-subtle']) }}>
    @if (filled($icon))
        <x-icon :name="$icon" class="size-4 shrink-0 text-icon-subtle" aria-hidden="true" />
    @endif
    {{ $slot }}
    @if (filled($label))
        <span class="sr-only">{{ $label }}</span>
    @endif
</span>
