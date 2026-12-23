{{--
    <x-strux::settings-block> — One section of a settings page in two
    columns: the title and description on the left, the settings on a
    surface on the right. Blocks in a row are separated by a hairline, so a
    plain run of them inside a <form> makes the page.

    Props
        title          string — the section's title                            null
        description    string — what the section controls (a slot of the       null
                       same name takes rich content)
        as             the title's heading tag: 'h2', 'h3'…                    'h2'
        card           bool — put the settings on a surface. false for         true
                       content that brings its own, such as a <x-strux::card>
        padded         bool — pad the surface. false for lists and tables      true
                       that pad themselves, e.g. a divided list of
                       <x-strux::integration-card variant="row">
        labelWidth     '1/4' | '1/3' | '1/2' — the label column of every       null
                       <x-strux::settings-row> inside (rows default to 1/3)

    Slots
        default        the settings: fields, rows, a list
        description    rich left-column text (links, line breaks); wins over
                       the prop
        aside          more left-column content under the description, e.g.
                       a link to the docs
        actions        buttons under the surface, at its end, in a
                       <x-strux::settings-block.actions>

    Subcomponents
        <x-strux::settings-block.actions>    The Save and Cancel row: `align`
                                             ('end' | 'start'), `sticky`. Use it on
                                             its own when one row of buttons saves
                                             several blocks.

    Notes
        From the md breakpoint the left column takes a third of the width;
        below it the title and description stack over the settings. A block
        after another draws a hairline above itself; the first draws none.

        The surface is drawn like a card (8px corners, base hairline, the
        faint card shadow) with a card's 24px by 20px of padding, and stacks
        its children 20px apart.

        `label-width` set here reaches every <x-strux::settings-row> in the
        block (@aware), so their controls start at the same place; a row's
        own `label-width` still wins.

    Examples
        <form wire:submit="save">
            <x-strux::settings-block
                title="Invoice Details"
                description="Printed on every invoice: your company's legal name, address and tax ID."
            >
                <x-strux::field>
                    <x-strux::field.label for="textarea-invoice_details">Details</x-strux::field.label>
                    <x-strux::textarea name="invoice_details" rows="3" placeholder="e.g. Redshirt Systems Ltd, 12 Harbour Street, Leeds, VAT GB123456789" />
                </x-strux::field>

                <x-slot:actions>
                    <x-strux::button variant="secondary" text="Cancel" />
                    <x-strux::button type="submit" text="Save Changes" />
                </x-slot:actions>
            </x-strux::settings-block>
        </form>

        // Rows that line up, on a surface without padding
        <x-strux::settings-block title="Sync" description="When Redshirt copies data between stations." label-width="1/4" :padded="false">
            <div class="divide-y divide-subtle px-6 py-5">
                <x-strux::settings-row label="Region" for="sync-region">...</x-strux::settings-row>
                <x-strux::settings-row label="Schedule">...</x-strux::settings-row>
            </div>
        </x-strux::settings-block>

        // Content with its own surface
        <x-strux::settings-block title="Payout History" description="Every payout to this account." :card="false">
            <x-strux::card>...</x-strux::card>
        </x-strux::settings-block>
--}}
@props([
    'title' => null,
    'description' => null,
    'as' => 'h2',
    'card' => true,
    'padded' => true,
    'labelWidth' => null,
])

@php
    $descriptionSlot = $description instanceof \Illuminate\View\ComponentSlot;
    $hasDescription = $descriptionSlot ? $description->isNotEmpty() : filled($description);
@endphp

<div {{ $attributes->class(['grid grid-cols-1 gap-x-8 gap-y-4 py-8 not-first:border-t not-first:border-base md:grid-cols-3']) }}>
    <div class="flex flex-col gap-1.5">
        @if (filled($title))
            <{{ $as }} class="text-title text-default">{{ $title }}</{{ $as }}>
        @endif

        @if ($hasDescription)
            @if ($descriptionSlot)
                <div class="text-sm font-normal text-subtle">{{ $description }}</div>
            @else
                <p class="text-sm font-normal text-subtle">{{ $description }}</p>
            @endif
        @endif

        @isset($aside)
            <div class="mt-1.5">{{ $aside }}</div>
        @endisset
    </div>

    <div class="flex min-w-0 flex-col md:col-span-2">
        @if ($card)
            <div @class([
                'flex flex-col gap-5 rounded-xl border border-base bg-base text-default shadow-2xs',
                'px-6 py-5' => $padded,
            ])>
                {{ $slot }}
            </div>
        @else
            {{ $slot }}
        @endif

        @isset($actions)
            <x-strux::settings-block.actions>{{ $actions }}</x-strux::settings-block.actions>
        @endisset
    </div>
</div>
