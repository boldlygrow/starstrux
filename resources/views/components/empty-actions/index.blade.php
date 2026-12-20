{{--
    <x-strux::empty-actions> — First steps for an empty page: a row of link
    tiles, each an icon, a title and one line on what it sets up.

    Props
        layout   'scroll' | 'grid' — one row of fixed-width tiles that
                 scrolls sideways, or a grid that fills the width          'scroll'

    Slots
        default  <x-strux::empty-actions.card> tiles

    Subcomponents
        <x-strux::empty-actions.card>  One tile; the whole tile is a link.

    Notes
        The tiles read `layout` from here (@aware), so set it on this root
        only. 'scroll' keeps every tile 16rem wide and snaps the row as it
        scrolls. 'grid' fits as many columns of 14rem or more as the element
        is wide (an auto-fill grid, so it follows the space it is given,
        not the viewport).
        Put it above, or instead of, an empty table or dashboard, with no
        more than five tiles. One action that matters more than the rest
        belongs in the empty state's own button.

    Examples
        <x-strux::empty-actions>
            <x-strux::empty-actions.card href="/apps/new" icon="phosphor-app-window"
                title="Add an App" description="Register the image each release is built from." />
            <x-strux::empty-actions.card href="/plans/new" icon="phosphor-receipt"
                title="Create a Plan" description="Set what a tenant gets and what it costs." />
            <x-strux::empty-actions.card href="/stations/new" icon="phosphor-hard-drives"
                title="Connect a Station" description="Link the Google Cloud project tenants run in." />
        </x-strux::empty-actions>

        // A grid that fills the width
        <x-strux::empty-actions layout="grid">
            <x-strux::empty-actions.card href="/billing" icon="phosphor-credit-card"
                title="Set Up Billing" description="Add the card that pays for your stations." />
            <x-strux::empty-actions.card href="/members/invite" icon="phosphor-user-plus"
                title="Invite Your Team" description="Members can deploy and manage tenants." />
        </x-strux::empty-actions>
--}}
@props([
    'layout' => 'scroll',
])

<div {{ $attributes->class([
    'grid grid-cols-[repeat(auto-fill,minmax(14rem,1fr))] gap-4' => $layout === 'grid',
    'flex snap-x snap-mandatory gap-4 overflow-x-auto pb-2' => $layout !== 'grid',
]) }}>
    {{ $slot }}
</div>
