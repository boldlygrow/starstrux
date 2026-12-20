{{--
    <x-strux::card.link> — Branded "view more" link with a trailing icon.

    Props
        href        string                   required
        icon        icon name                'phosphor-arrow-right'
        external    bool                     false — opens href in a new tab

    Examples
        <x-strux::card.link href="/users">View all users</x-strux::card.link>
        <x-strux::card.link href="/docs" icon="phosphor-arrow-up-right">Read more</x-strux::card.link>
        <x-strux::card.link href="https://example.com" external>External site</x-strux::card.link>
--}}
@props([
    'href',
    'icon' => 'phosphor-arrow-right',
    'external' => false,
])

<a
    href="{{ $href }}"
    @if ($external) target="_blank" rel="noopener noreferrer" @endif
    {{ $attributes->class([
        'flex items-center gap-x-1 text-sm font-semibold rounded-lg border border-transparent text-primary mt-auto decoration-1 underline-offset-4 decoration-dashed hover:underline hover:text-primary-hover focus:underline focus:outline-hidden focus:text-primary-focus disabled:opacity-50 disabled:pointer-events-none',
    ]) }}
>
    {{ $slot }}
    <x-icon name="{{ $icon }}" class="size-4 shrink-0" />
</a>
