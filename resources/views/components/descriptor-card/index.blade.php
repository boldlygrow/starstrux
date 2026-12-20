{{--
    <x-strux::descriptor-card> — A card that introduces a feature or a next
    step: an icon or illustration, a title, a short description and a link
    or button to act on it. The building block of welcome and getting-started
    pages.

    Props
        title          string — the heading                                    required
        description    string — one supporting sentence                        null
        as             'h2'…'h6' | 'div' — the title's element                 'h3'
        layout         'horizontal' | 'vertical' | 'centered'                  auto
                       'horizontal' when the media slot is filled,
                       otherwise 'vertical'
        icon           string — Phosphor icon name, shown in a tile above      null
                       the title
        ctaLabel       string — text of a link at the bottom; renders a        null
                       <x-strux::card.link> (the footer slot replaces it)
        ctaHref        string — where that link goes                           '#'
        ctaIcon        string — the link's trailing icon                       'phosphor-caret-right'
        dismissible    bool — a close button that hides the card in the        false
                       browser (Alpine)

    Slots
        default       more content under the description
        icon          a custom visual above the title, in place of the icon
                      prop (they share the name; the slot wins)
        media         an illustration beside the text (horizontal layout).
                      Its attributes go on the panel around it, which is
                      `bg-muted` unless the slot passes its own `bg-*` class
        footer        the call to action: a <x-strux::text-link>,
                      <x-strux::card.link> or <x-strux::button>. Replaces
                      ctaLabel and ctaHref
        decoration    a layer of absolutely positioned ornaments (avatars,
                      shapes). The card becomes `relative overflow-hidden`
                      and its content sits above the layer (`relative z-10`)

    Notes
        Built on <x-strux::card> and <x-strux::card.body>; the title and
        description are <x-strux::card.title> and <x-strux::card.description>.

        Horizontal puts the text first and the media panel second, side by
        side once the card is 32rem wide (a container query, so it holds in
        a narrow column too) and stacked below that. Centered centres
        everything and adds space above and below (an invitation card).

        Dismissing is client-side only (`x-data="{ open: true }"`, which the
        CSP-safe Alpine build can parse). Store the choice on the server if
        the card has to stay hidden on the next visit.

    Examples
        // Horizontal, with an illustration and a link
        <x-strux::descriptor-card
            title="Set Up Your First Blueprint"
            description="A blueprint decides which app, plan and region a new tenant gets."
            ctaLabel="Create Blueprint"
            ctaHref="/blueprints/create"
        >
            <x-slot:media>
                <img class="w-full ps-5 pt-5" src="/images/blueprint-preview.svg" alt="">
            </x-slot:media>
        </x-strux::descriptor-card>

        // A tinted media panel and a footer link
        <x-strux::descriptor-card
            title="Documentation"
            description="Guides for provisioning tenants, promoting releases and reading usage."
        >
            <x-slot:media class="bg-primary/10">
                <img class="w-full ps-5 pt-5" src="/images/docs-preview.svg" alt="">
            </x-slot:media>
            <x-slot:footer>
                <x-strux::card.link href="/docs" icon="phosphor-caret-right">Read the Docs</x-strux::card.link>
            </x-slot:footer>
        </x-strux::descriptor-card>

        // Centered, with a button and decorative avatars
        <x-strux::descriptor-card
            layout="centered"
            title="Invite Your Team"
            description="Members can provision tenants and promote releases."
        >
            <x-slot:footer>
                <x-strux::button text="Invite Members" variant="secondary" />
            </x-slot:footer>
            <x-slot:decoration>
                <div class="absolute top-5 inset-s-10 hidden sm:block">
                    <x-strux::avatar initials="SM" shape="circle" />
                </div>
                <div class="absolute top-20 inset-e-20 hidden sm:block">
                    <x-strux::avatar initials="JL" shape="circle" size="lg" />
                </div>
            </x-slot:decoration>
        </x-strux::descriptor-card>

        // Vertical, with an icon, dismissible
        <x-strux::descriptor-card
            title="Connect a Station"
            description="Tenants run in a station's Google Cloud project."
            icon="phosphor-plugs-connected"
            ctaLabel="Add Station"
            ctaHref="/stations/create"
            dismissible
        />
--}}
@props([
    'title',
    'description' => null,
    'as' => 'h3',
    'layout' => null,
    'icon' => null,
    'ctaLabel' => null,
    'ctaHref' => '#',
    'ctaIcon' => 'phosphor-caret-right',
    'dismissible' => false,
])

@php
    $hasMedia = isset($media) && $media->isNotEmpty();
    $hasFooter = isset($footer) && $footer->isNotEmpty();
    $hasDecoration = isset($decoration) && $decoration->isNotEmpty();

    // <x-slot:icon> arrives in the same $icon variable as the prop, as a slot instead of a string.
    $iconSlot = $icon instanceof \Illuminate\View\ComponentSlot ? $icon : null;
    $iconName = $iconSlot ? null : $icon;
    $hasIcon = $iconSlot ? $iconSlot->isNotEmpty() : filled($iconName);

    $layout = in_array($layout, ['horizontal', 'vertical', 'centered'], true) ? $layout : ($hasMedia ? 'horizontal' : 'vertical');
    $centered = $layout === 'centered';
    $split = $layout === 'horizontal' && $hasMedia;

    $titleTag = in_array($as, ['h2', 'h3', 'h4', 'h5', 'h6', 'div'], true) ? $as : 'h3';

    $mediaHasFill = $hasMedia && str_contains((string) $media->attributes->get('class'), 'bg-');

    // A component tag only forwards the $attributes bag itself, so the root's extras are merged into it here.
    $attributes = $attributes->class(['relative', 'overflow-hidden' => $hasDecoration]);
    if ($dismissible) {
        $attributes = $attributes->merge(['x-data' => '{ open: true }', 'x-show' => 'open']);
    }
@endphp

<x-strux::card {{ $attributes }}>
    @if ($dismissible)
        <x-strux::button
            icon="phosphor-x"
            variant="ghost"
            size="sm"
            aria-label="Dismiss"
            x-on:click="open = false"
            class="absolute end-3 top-3 z-20"
        />
    @endif

    <x-strux::card.body @class([
        'relative z-10' => $hasDecoration,
        '@container' => $split,
        'py-5 text-center' => $centered,
        'pe-12' => $dismissible && ! $centered,
    ])>
        <div @class([
            'flex flex-col gap-5 @lg:flex-row' => $split,
        ])>
            <div @class([
                'flex min-w-0 flex-col',
                'items-center' => $centered,
                'flex-1' => $split,
            ])>
                @if ($hasIcon)
                    <div class="mb-4">
                        @if ($iconSlot)
                            {{ $iconSlot }}
                        @else
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary ring-1 ring-inset ring-primary/25" aria-hidden="true">
                                <x-icon :name="$iconName" class="size-6" />
                            </span>
                        @endif
                    </div>
                @endif

                <x-strux::card.title :as="$titleTag">{{ $title }}</x-strux::card.title>

                @if (filled($description))
                    <x-strux::card.description class="mt-2">{{ $description }}</x-strux::card.description>
                @endif

                @if ($slot->isNotEmpty())
                    <div class="mt-4">{{ $slot }}</div>
                @endif

                @if ($hasFooter)
                    <div @class(['mt-auto flex flex-wrap items-center gap-2 pt-5', 'justify-center' => $centered])>
                        {{ $footer }}
                    </div>
                @elseif (filled($ctaLabel))
                    <div @class(['mt-auto flex pt-5', 'justify-center' => $centered])>
                        <x-strux::card.link :href="$ctaHref" :icon="$ctaIcon">{{ $ctaLabel }}</x-strux::card.link>
                    </div>
                @endif
            </div>

            @if ($split)
                <div {{ $media->attributes->class([
                    'overflow-hidden rounded-lg @lg:w-2/5 @lg:shrink-0',
                    'bg-muted' => ! $mediaHasFill,
                ]) }}>
                    {{ $media }}
                </div>
            @endif
        </div>
    </x-strux::card.body>

    @if ($hasDecoration)
        {{ $decoration }}
    @endif
</x-strux::card>
