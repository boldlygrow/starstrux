{{--
    <x-strux::data-table.reply> — A quoted reply under a message: a caption
    ("You replied") over the quote. Made for <x-strux::data-table.cell-text>'s
    `footer` slot; works wherever a short quoted answer belongs.

    Props
        label       string — the caption over the quote                        'You replied with'
        icon        icon name — leads the caption                              'phosphor-arrow-elbow-down-right'

    Slots
        default     the quoted text                                            required

    Notes
        A <figure>: the caption is its <figcaption> and the quote a
        <blockquote>, so screen readers tie the two together.

    Examples
        <x-strux::data-table.reply>Thanks. We're adding the database steps next.</x-strux::data-table.reply>

        <x-strux::data-table.reply label="Support answered" icon="phosphor-chat-circle">
            The fix ships in release 4.2.0.
        </x-strux::data-table.reply>
--}}
@props([
    'label' => 'You replied with',
    'icon' => 'phosphor-arrow-elbow-down-right',
])

<figure {{ $attributes->class(['flex flex-col gap-1 text-sm']) }}>
    <figcaption class="flex items-center gap-1.5 font-medium text-default">
        @if (filled($icon))
            <x-icon :name="$icon" class="size-4 shrink-0 text-icon-subtle" aria-hidden="true" />
        @endif
        {{ $label }}
    </figcaption>
    <blockquote class="ms-2 border-s-2 border-strong ps-3.5 font-normal text-subtle">{{ $slot }}</blockquote>
</figure>
