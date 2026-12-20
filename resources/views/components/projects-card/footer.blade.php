{{--
    <x-strux::projects-card.footer> — A link under the rows of a
    <x-strux::projects-card> ("View All Projects"), below a rule that runs
    the full width of the card. Put it in a panel after the list, or in the
    default slot after the list when the card has no tabs.

    Props
        href    string — where the link goes                                required
        icon    string — Phosphor icon after the text                       'phosphor-caret-right'

    Slots
        default    the link text                                            required

    Notes
        Other attributes merge onto the footer, not the link.

    Examples
        <x-strux::projects-card.footer href="/projects">View All Projects</x-strux::projects-card.footer>
        <x-strux::projects-card.footer href="/projects/closed" icon="phosphor-arrow-right">View Closed Projects</x-strux::projects-card.footer>
--}}
@props([
    'href',
    'icon' => 'phosphor-caret-right',
])

<div {{ $attributes->class(['mt-4 border-t border-subtle px-6 pt-4']) }}>
    <a href="{{ $href }}" class="inline-flex items-center gap-1 rounded-sm text-sm font-medium text-primary underline-offset-4 hover:text-primary-hover hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control">
        {{ $slot }}
        <x-icon :name="$icon" class="size-4 shrink-0" aria-hidden="true" />
    </a>
</div>
