<?php

use Illuminate\Support\Str;

/*
 * <x-strux::connection-card> and its parts. Structure and contract only (tags, attributes, the classes that carry a
 * prop's effect), so restyling doesn't break these. The card and the row take the same props, so most checks run on
 * both.
 */

$examples = function (string $view): string {
    $source = file_get_contents(dirname(__DIR__, 2) . "/resources/views/components/connection-card/{$view}.blade.php");
    preg_match('/\{\{--(.*?)--\}\}/s', $source, $doc);

    return Str::after($doc[1], "\n    Examples\n");
};

$variants = [
    'card' => ['connection-card', 'connection-card-'],
    'row' => ['connection-card.row', 'connection-row-'],
];

describe('connection-card and connection-card.row', function () use ($variants) {
    it('renders the name, organisation and count in a small card', function (string $tag) {
        $html = $this->render("<x-strux::{$tag} name=\"Anna Richter\" initials=\"AR\" title=\"Northwind Labs\" mutual=\"57 connections\" class=\"h-full\" />");

        expect($html)
            ->toMatch('/^\s*<div\s+data-slot="card"\s+data-size="sm"/')
            ->toContain('h-full')
            ->toContain('Anna Richter')
            ->toMatch('/<svg aria-hidden="true"[^>]*>.*<span class="truncate">Northwind Labs<\/span>/s')
            ->toContain('57 connections')
            ->not->toContain('<a ');
    })->with(array_map(fn ($v) => [$v[0]], $variants));

    it('links the name', function (string $tag) {
        $html = $this->render("<x-strux::{$tag} name=\"Anna Richter\" href=\"/people/anna\" />");

        expect($html)->toMatch('/<a\s+href="\/people\/anna"\s+class="[^"]*focus-visible:outline-2[^"]*"\s*>Anna Richter<\/a>/');
    })->with(array_map(fn ($v) => [$v[0]], $variants));

    it('draws initials as a decorative circle, and a photo with alt text', function (string $tag) {
        $initials = $this->render("<x-strux::{$tag} name=\"Rachel Doe\" initials=\"RD\" />");
        $photo = $this->render("<x-strux::{$tag} name=\"Rachel Doe\" avatar=\"/rachel.jpg\" />");
        $alt = $this->render("<x-strux::{$tag} name=\"Rachel Doe\" avatar=\"/rachel.jpg\" avatar-alt=\"Rachel in 2026\" />");

        expect($initials)->toMatch('/<span class="relative[^"]*"\s+aria-hidden="true">/')->toContain('rounded-full')->not->toContain('aria-label=')
            ->and($photo)->toContain('src="/rachel.jpg" alt="Rachel Doe"')
            ->and($alt)->toContain('alt="Rachel in 2026"');
    })->with(array_map(fn ($v) => [$v[0]], $variants));

    it('takes a title icon', function (string $tag) {
        $default = $this->render("<x-strux::{$tag} name=\"A\" title=\"Org\" />");
        $custom = $this->render("<x-strux::{$tag} name=\"A\" title=\"Org\" title-icon=\"phosphor-briefcase\" />");

        expect($default)->not->toBe($custom);
    })->with(array_map(fn ($v) => [$v[0]], $variants));

    it('labels presence in words, with the status tone', function (string $tag, string $status, string $label, string $palette) {
        $html = $this->render("<x-strux::{$tag} name=\"A\" status=\"{$status}\" />");

        expect($html)
            ->toMatch('/<span\s+class="[^"]*' . preg_quote($palette, '/') . '[^"]*"\s*>\s*<span class="size-1.5[^"]*" aria-hidden="true"><\/span>\s*<span>' . $label . '<\/span>/')
            ->not->toContain('role="status"');
    })->with(array_map(fn ($v) => [$v[0]], $variants))->with([
        ['online', 'Online', 'bg-green-100'],
        ['busy', 'Busy', 'bg-destructive/10'],
        ['away', 'Away', 'bg-yellow-100'],
        ['offline', 'Offline', 'bg-surface'],
    ]);

    it('takes a presence label, and shows none for no or an unknown status', function (string $tag) {
        $custom = $this->render("<x-strux::{$tag} name=\"A\" status=\"busy\" status-label=\"Unavailable\" />");
        $none = $this->render("<x-strux::{$tag} name=\"A\" />");
        $unknown = $this->render("<x-strux::{$tag} name=\"A\" status=\"vacation\" />");

        expect($custom)->toContain('<span>Unavailable</span>')->not->toContain('<span>Busy</span>')
            ->and($none)->not->toContain('size-1.5')
            ->and($unknown)->not->toContain('size-1.5')->not->toContain('Vacation');
    })->with(array_map(fn ($v) => [$v[0]], $variants));

    it('shows Connect, or Connected with a check, with custom labels', function (string $tag) {
        $off = $this->render("<x-strux::{$tag} name=\"A\" />");
        $on = $this->render("<x-strux::{$tag} name=\"A\" connected />");
        $custom = $this->render("<x-strux::{$tag} name=\"A\" connect-label=\"Follow\" />");
        $customOn = $this->render("<x-strux::{$tag} name=\"A\" connected connected-label=\"Following\" />");

        expect($off)->toMatch('/class="btn btn-secondary-outline btn-sm"\s*>\s*<span\s+class="contents"\s*>\s*Connect\s*<\/span>/')
            ->and($on)->toMatch('/<svg[^>]*>.*<\/svg>\s*Connected\s*<\/span>/s')
            ->and($custom)->toContain('Follow')->not->toMatch('/>\s*Connect\s*</')
            ->and($customOn)->toContain('Following');
    })->with(array_map(fn ($v) => [$v[0]], $variants));

    it('replaces the button with the action slot', function (string $tag) {
        $html = $this->render("<x-strux::{$tag} name=\"A\"><x-slot:action><button type=\"button\" wire:click=\"toggle\">Mine</button></x-slot:action></x-strux::{$tag}>");

        expect($html)->toContain('<button type="button" wire:click="toggle">Mine</button>')->not->toContain('btn-secondary-outline');
    })->with(array_map(fn ($v) => [$v[0]], $variants));

    it('adds a named menu with a stable id', function (string $tag, string $prefix) {
        $blade = "<x-strux::{$tag} name=\"Anna Richter\"><x-slot:menu><x-strux::dropdown.item as=\"button\">Hide Suggestion</x-strux::dropdown.item></x-slot:menu></x-strux::{$tag}>";
        $html = $this->render($blade);

        preg_match('/id="(' . preg_quote($prefix, '/') . '[0-9a-f]+-menu)"/', $html, $id);

        expect($id)->not->toBeEmpty()
            ->and($html)
            ->toContain('x-data="struxDropdown"')
            ->toMatch('/<button[^>]*data-dropdown-trigger/')
            ->toContain('aria-haspopup="menu"')
            ->toContain('aria-expanded="false"')
            ->toContain('aria-label="Actions for Anna Richter"')
            ->toContain('aria-labelledby="' . $id[1] . '"')
            ->toContain('Hide Suggestion')
            ->and($this->render($blade))->toContain('id="' . $id[1] . '"');
    })->with($variants);

    it('has no menu without the menu slot', function (string $tag) {
        expect($this->render("<x-strux::{$tag} name=\"A\" />"))->not->toContain('struxDropdown');
    })->with(array_map(fn ($v) => [$v[0]], $variants));
});

describe('connection-card', function () {
    it('puts the name in an h3 and the count and button in a ruled footer', function () {
        $html = $this->render('<x-strux::connection-card name="Anna Richter" mutual="57 connections" />');

        expect($html)
            ->toMatch('/<h3 data-slot="card-title"[^>]*>\s*Anna Richter\s*<\/h3>/')
            ->toMatch('/data-slot="card-footer"\s+data-button-size="auto"\s+class="[^"]*border-t[^"]*mt-auto/')
            ->toContain('size-15.5');
    });
});

describe('connection-card.row', function () {
    it('keeps the name in a paragraph and the controls at the row end', function () {
        $html = $this->render('<x-strux::connection-card.row name="Anna Richter" mutual="57 connections" />');

        expect($html)
            ->not->toContain('<h3')
            ->toMatch('/<p class="truncate[^"]*">\s*Anna Richter\s*<\/p>/')
            ->toMatch('/<div class="ms-auto[^"]*">\s*<p[^>]*>57 connections<\/p>/')
            ->toContain('size-11');
    });
});

describe('connection-card.group', function () {
    it('lays cards out in a grid by default', function () {
        $html = $this->render('<x-strux::connection-card.group class="mt-4"><div>Card</div></x-strux::connection-card.group>');

        expect($html)
            ->toMatch('/data-variant="grid"\s+class="grid grid-cols-\[repeat\(auto-fill,[^"]*mt-4"/')
            ->toContain('<div>Card</div>');
    });

    it('stacks rows in the list variant', function () {
        $html = $this->render('<x-strux::connection-card.group variant="list"><div>Row</div></x-strux::connection-card.group>');

        expect($html)->toMatch('/data-variant="list"\s+class="flex flex-col gap-3"/')->not->toContain('grid-cols');
    });
});

it('renders the docblock examples', function (string $view, array $expected) use ($examples) {
    $html = $this->render($examples($view), ['isConnected' => true]);

    foreach ($expected as $text) {
        expect($html)->toContain($text);
    }
})->with([
    'index' => ['index', ['Anna Richter', 'aria-label="Actions for Anna Richter"', 'Share Profile', '<span>Unavailable</span>', 'wire:click="toggleConnection(17)"']],
    'row' => ['row', ['data-variant="list"', 'Hide Suggestion', '<span>Online</span>', '24 connections']],
    'group' => ['group', ['data-variant="grid"', 'data-variant="list"', 'Contoso']],
]);
