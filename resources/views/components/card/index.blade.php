{{--
    <x-strux::card> — Card container. Proportions follow shadcn/ui's Card so
    blocks copied from shadcnblocks keep their spacing.

    Padding model
        The card owns VERTICAL rhythm: py-5 top/bottom and gap-5 between its
        direct children. Each section (header, body, footer) owns its own
        HORIZONTAL padding (px-6). This lets header/footer dividers run edge
        to edge and lets a body go flush (tables) without negative margins.
        Content placed directly in the card, outside a section, has no
        horizontal padding — wrap it in <x-strux::card.body>.

    Subcomponents
        <x-strux::card.header>       Title area: the title, with the action at
                                   the right of its line, then the
                                   description; `divider` adds a bottom
                                   border; `icon` adds a 48px tile.
        <x-strux::card.title>        Heading text, dynamic tag via `as`.
        <x-strux::card.description>  Muted supporting line under the title.
        <x-strux::card.menu>         Every card's "…" menu, top right: where
                                   the card leads, what you can do, Copy
                                   Link to This Card. Takes the action's
                                   place, beside the card's one icon action.
        <x-strux::card.action>       Top-right slot in the header (a badge,
                                   or a control that isn't the menu).
        <x-strux::card.subtitle>     Eyebrow / uppercase label.
        <x-strux::card.body>         Main content; `flush` for edge to edge.
        <x-strux::card.footer>       Bottom row, optional `divider`.
        <x-strux::card.link>         Branded "view more" link. Older: a card's
                                   navigation goes in its card.menu.

    Props
        size      'default' | 'sm' — sm tightens to py-3.5 / gap-3.5 / px-4  'default'
        as        'div' | 'section' | 'article' — root tag                     'div'
        section   bool — top margin for a floating <x-strux::card.title          false
                  as="section"> pill
        glow      bool — brand border, tinted gradient, soft shadow; also      false
                  sets `data-glow` on the root
        bg        deprecated, no effect — cards are always solid now           false
                  (kept so existing callers don't break)
        muted     bool — dim and desaturate the card for an option that is     false
                  not available; sets `data-muted` and `inert` on the root, so
                  nothing inside can be clicked or focused

    Notes
        Don't override the card's padding or gap with classes — base and
        caller classes are appended, not merged, so the winner depends on
        CSS order. Use `size` instead, or `flush` on the body.
        Content placed straight in the card, outside a section, keeps a side
        inset for compatibility with cards built before sections owned their
        padding. Wrap new content in <x-strux::card.body> instead.
        The glow and muted styles key off the `data-glow` and `data-muted`
        attributes, so Alpine can toggle them client-side by binding the
        attributes directly (bind `inert` alongside `data-muted`). The props
        set the initial server-rendered state.

    Examples
        <x-strux::card>
            <x-strux::card.header>
                <x-strux::card.title>Active Users</x-strux::card.title>
                <x-strux::card.description>Signed in during the last 24 hours.</x-strux::card.description>
                <x-strux::card.action>
                    <x-strux::button variant="ghost" size="sm" text="Export CSV" />
                </x-strux::card.action>
            </x-strux::card.header>
            <x-strux::card.body>1,247</x-strux::card.body>
            <x-strux::card.footer divider>
                <x-strux::card.link href="/users">View All Users</x-strux::card.link>
            </x-strux::card.footer>
        </x-strux::card>

        // Flush table body
        <x-strux::card>
            <x-strux::card.header divider>
                <x-strux::card.title>Recent changes</x-strux::card.title>
            </x-strux::card.header>
            <x-strux::card.body flush><table>...</table></x-strux::card.body>
        </x-strux::card>

        // Spotlight one card in a row of plans
        <x-strux::card :glow="$plan === 'explorer'" size="sm">...</x-strux::card>

        // Grey out a plan that is not available
        <x-strux::card :muted="$users > 5000">...</x-strux::card>

        // Toggle both client-side from Alpine state
        <x-strux::card glow x-bind:data-glow="isRecommended" x-bind:data-muted="isUnavailable" x-bind:inert="isUnavailable">
--}}
@props([
    'size' => 'default',
    'as' => 'div',
    'section' => false,
    'glow' => false,
    'bg' => false,
    'muted' => false,
])

@php
    $tag = in_array($as, ['div', 'section', 'article'], true) ? $as : 'div';
    $size = $size === 'sm' ? 'sm' : 'default';
@endphp

<{{ $tag }}
    data-slot="card"
    data-size="{{ $size }}"
    @if ($glow) data-glow @endif
    @if ($muted) data-muted inert @endif
    {{ $attributes->class([
        'group/card flex flex-col rounded-xl border bg-card text-foreground shadow-2xs dark:inset-shadow-[0_1px_0_var(--card-highlight)] transition',
        'gap-5 py-5' => $size === 'default',
        'gap-3.5 py-3.5' => $size === 'sm',
        'mt-5 mb-5' => $section,
        'data-glow:border-brand/60 data-glow:bg-linear-to-b data-glow:from-brand/15 data-glow:to-transparent data-glow:ring-1 data-glow:ring-brand/30 data-glow:shadow-lg data-glow:shadow-brand/20',
        'data-muted:opacity-40 data-muted:grayscale',
    ]) }}
>
    {{ $slot }}
</{{ $tag }}>
