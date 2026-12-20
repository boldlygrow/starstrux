<?php

/*
 * A card header puts its action at the right of the title's line, and moves it under the title only when it doesn't
 * fit beside 12rem of title: by content, not at a fixed width. With an icon the header is a grid, and below 24rem of
 * content the action moves under the text.
 */

it('puts the action on the title\'s line, the description at full width under both, and wraps by content', function () {
    $html = html_entity_decode($this->render(<<<'BLADE'
        <x-strux::card size="sm">
            <x-strux::card.header>
                <x-strux::card.title>Health</x-strux::card.title>
                <x-strux::card.description>2 checks need someone.</x-strux::card.description>
                <x-strux::card.action><x-strux::badge tone="warning" size="sm">Needs Attention</x-strux::badge></x-strux::card.action>
            </x-strux::card.header>
        </x-strux::card>
    BLADE));

    preg_match('/data-slot="card-header"\s+class="([^"]*)"/', $html, $header);
    expect($header[1] ?? '')->toContain('flex flex-wrap items-center')
        // lines 12px apart, the description pulled back to 4px under the title, so only a wrapped action gets 12px
        ->toContain('gap-y-3 [&>[data-slot=card-description]]:-mt-2')
        ->toContain('[&>[data-slot=card-title]]:grow [&>[data-slot=card-title]]:basis-48')
        ->toContain('[&>[data-slot=card-action]]:order-1')
        // the description, and anything else after the title, takes a full line after the action
        ->toContain('[&>:not([data-slot=card-title]):not([data-slot=card-action])]:basis-full')
        ->toContain('[&>[data-slot=card-title]~:not([data-slot=card-action])]:order-2')
        ->not->toContain('@max-xs/card-header')
        ->not->toContain('grid-cols');
});

it('keeps an icon header a grid whose action moves into the text column when narrow', function () {
    $html = html_entity_decode($this->render('<x-strux::card><x-strux::card.header icon="phosphor-briefcase"><x-strux::card.title>Engagements</x-strux::card.title><x-strux::card.action>Add</x-strux::card.action></x-strux::card.header></x-strux::card>'));

    expect($html)->toContain('@container/card-header')
        ->toContain('grid-cols-[auto_1fr]')
        ->toContain('@max-sm/card-header:not-has-[>[data-card-menu]]:[&>[data-slot=card-description]]:col-end-[-1]')
        // a card's "…" menu stays on the title's line; only another action moves under the text
        ->toContain('[&>[data-card-menu]]:row-1 [&>[data-card-menu]]:self-center')
        ->toContain('@max-sm/card-header:[&>[data-slot=card-action]:not([data-card-menu])]:col-start-2')
        ->toContain('@max-sm/card-header:[&>[data-slot=card-action]:not([data-card-menu])]:row-start-3')
        ->not->toContain('flex-wrap');
});
