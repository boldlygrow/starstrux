{{--
    <x-strux::recipient-detail.header> — The top of a recipient's page: a large
    round avatar (photo or initials, with an optional mark on its corner), the
    recipient's name as the page heading, and the actions.

    Props
        name        string — the recipient's name                              required
        avatar      string | null — photo URL                                  null
        initials    string — letters shown when there's no photo               ''
        alt         string — the photo's alt text (defaults to `name`)         ''
        as          string — the name's heading tag                            'h1'

    Slots
        badge       a small mark on the avatar's bottom corner: the bank's or
                    provider's logo, a flag. Give its <img> an alt
        actions     the header's buttons: <x-strux::button>s

    Notes
        The avatar is <x-strux::avatar shape="circle" size="2xl"> (56px),
        whose `badge` slot holds the corner mark.

        The name beside the avatar is what screen readers read: without a
        photo the initials are decorative, and with no corner mark the whole
        avatar is hidden from them.

        The actions wrap under the name on narrow screens.

    Examples
        <x-strux::recipient-detail.header name="Isabella Cruz" initials="IC">
            <x-slot:actions>
                <x-strux::button text="Send Money" prefixIcon="phosphor-arrow-up-right" as="a" href="/payments/new?recipient=42" />
                <x-strux::button text="Request Money" variant="secondary-outline" prefixIcon="phosphor-arrow-down-left" as="a" href="/requests/new?recipient=42" />
            </x-slot:actions>
        </x-strux::recipient-detail.header>

        // A photo, with the bank's mark on its corner
        <x-strux::recipient-detail.header name="Costa Quinn" avatar="/img/people/costa-quinn.jpg">
            <x-slot:badge>
                <img class="w-4 shrink-0" src="/img/banks/northwind.svg" alt="Northwind Bank" />
            </x-slot:badge>
        </x-strux::recipient-detail.header>
--}}
@props([
    'name',
    'avatar' => null,
    'initials' => '',
    'alt' => '',
    'as' => 'h1',
])

@php
    $hasPhoto = filled($avatar);
    $hasBadge = isset($badge) && $badge->isNotEmpty();
@endphp

<div data-slot="recipient-detail-header" {{ $attributes->class(['flex flex-wrap items-center gap-x-6 gap-y-4']) }}>
    <div class="flex min-w-0 grow items-center gap-4">
        <x-strux::avatar
            shape="circle"
            size="2xl"
            :src="$avatar"
            :initials="$initials"
            :alt="$hasPhoto ? (filled($alt) ? $alt : $name) : ''"
            tint="bg-muted text-default"
            class="uppercase"
            :aria-hidden="! $hasPhoto && ! $hasBadge ? 'true' : null"
        >
            @if ($hasBadge)
                <x-slot:badge>{{ $badge }}</x-slot:badge>
            @endif
        </x-strux::avatar>

        <{{ $as }} class="min-w-0 truncate text-2xl font-semibold tracking-tight text-default">{{ $name }}</{{ $as }}>
    </div>

    @isset($actions)
        <div class="flex flex-wrap items-center gap-2">
            {{ $actions }}
        </div>
    @endisset
</div>
