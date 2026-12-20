<?php

use Illuminate\Support\Str;

/*
 * <x-strux::form-section>: one titled group of fields, as its own card or under a numbered section rule.
 */

$examples = fn (string $view): string => preg_replace('~^\s*//.*$~m', '', Str::after(
    Str::betweenFirst((string) file_get_contents(dirname(__DIR__, 2) . "/resources/views/components/{$view}.blade.php"), '{{--', '--}}'),
    "\n    Examples",
));

describe('form-section, card variant', function () {
    it('is a card section labelled by its h2, with the fields area named after its id', function () {
        $html = $this->render('<x-strux::form-section id="workspace" title="Workspace" description="Shown on invoices."><p>Fields</p></x-strux::form-section>');

        expect($html)
            ->toMatch('/<section\s+data-slot="card"[^>]*aria-labelledby="workspace-title"/')
            ->toMatch('/<h2 data-slot="card-title" id="workspace-title">\s*Workspace\s*<\/h2>/')
            ->toMatch('/<p data-slot="card-description"\s*>\s*Shown on invoices\.\s*<\/p>/')
            ->toMatch('/<div\s+data-slot="card-content"\s+class="[^"]*px-6[^"]*flex flex-col gap-5" id="workspace-body"\s*>\s*<p>Fields<\/p>/');
    });

    it('rules off its header', function () {
        expect($this->render('<x-strux::form-section title="Workspace">A</x-strux::form-section>'))
            ->toMatch('/data-slot="card-header"\s+class="[^"]*border-b border-card-divider/');
    });

    it('makes up an id when given none, and the heading and region still match', function () {
        $html = $this->render('<x-strux::form-section title="Workspace">A</x-strux::form-section>');

        preg_match('/aria-labelledby="(form-section-[^"]+)-title"/', $html, $id);

        expect($id)->not->toBeEmpty()
            ->and($html)->toContain('id="' . $id[1] . '-title"')
            ->toContain('id="' . $id[1] . '-body"');
    });

    it('drops the header and the region label without a title, description or actions', function () {
        $html = $this->render('<x-strux::form-section id="plain"><p>Fields</p></x-strux::form-section>');

        expect($html)
            ->toMatch('/<section\s+data-slot="card"/')
            ->toContain('id="plain-body"')
            ->not->toContain('aria-labelledby')
            ->not->toContain('data-slot="card-header"');
    });

    it('adds the icon tile to the header', function () {
        expect($this->render('<x-strux::form-section title="Company" icon="phosphor-buildings">A</x-strux::form-section>'))
            ->toMatch('/data-slot="card-icon"\s+aria-hidden="true"/');
    });

    it('puts the actions at the end of the header', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::form-section title="Media">
                <x-slot:actions><button type="button">Upload from URL</button></x-slot:actions>
                A
            </x-strux::form-section>
        BLADE);

        expect($html)->toMatch('/<div data-slot="card-action" data-button-size="sm" class="[^"]*flex items-center gap-2">\s*<button type="button">Upload from URL<\/button>/');
    });

    it('shows a header for actions alone', function () {
        expect($this->render('<x-strux::form-section><x-slot:actions><button type="button">Add</button></x-slot:actions> A</x-strux::form-section>'))
            ->toContain('data-slot="card-header"')
            ->not->toContain('aria-labelledby');
    });

    it('puts the footer in a ruled row aligned to the end', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::form-section title="Workspace">
                A
                <x-slot:footer><button type="submit">Save changes</button></x-slot:footer>
            </x-strux::form-section>
        BLADE);

        expect($html)->toMatch('/data-slot="card-footer"\s+data-button-size="auto"\s+class="[^"]*border-t[^"]*justify-end gap-2"\s*>\s*<button type="submit">Save changes<\/button>/');
    });

    it('has no footer row without the slot', function () {
        expect($this->render('<x-strux::form-section title="Workspace">A</x-strux::form-section>'))->not->toContain('card-footer');
    });

    it('runs the fields edge to edge when not padded', function () {
        $html = $this->render('<x-strux::form-section id="t" title="Members" :padded="false"><table></table></x-strux::form-section>');

        expect($html)->toMatch('/data-slot="card-content"\s+class="(?![^"]*px-6)[^"]*" id="t-body"/');
    });

    it('passes attributes to the section', function () {
        expect($this->render('<x-strux::form-section title="Workspace" class="mt-6" wire:key="ws">A</x-strux::form-section>'))
            ->toMatch('/<section\s+data-slot="card"[^>]*class="[^"]*mt-6"[^>]*wire:key="ws"/');
    });
});

describe('form-section, divider variant', function () {
    it('titles the section with a numbered section rule instead of a card', function () {
        $html = $this->render('<x-strux::form-section variant="divider" number="2" id="sync" title="Sync" description="How often we sync."><p>Fields</p></x-strux::form-section>');

        expect($html)
            ->not->toContain('data-slot="card"')
            ->toMatch('/<section\s+class="[^"]*not-first:pt-4" aria-labelledby="sync-title" id="sync">/')
            ->toMatch('/<h2 class="[^"]*uppercase[^"]*" id="sync-title">/')
            ->toMatch('/>2<\/span>\s*<span>Sync<\/span>/')
            ->toMatch('/<p class="[^"]*text-subtle">How often we sync\.<\/p>/')
            ->toMatch('/<div id="sync-body" class="flex flex-col gap-5">\s*<p>Fields<\/p>/');
    });

    it('takes the first section\'s rule up to the top', function () {
        expect($this->render('<x-strux::form-section variant="divider" title="Sync">A</x-strux::form-section>'))
            ->toContain('group/form-section')
            ->toContain('group-first/form-section:mt-0');
    });

    it('puts the actions beside the description and the footer under the fields', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::form-section variant="divider" title="Sync">
                <x-slot:actions><button type="button">Test connection</button></x-slot:actions>
                A
                <x-slot:footer><button type="submit">Save changes</button></x-slot:footer>
            </x-strux::form-section>
        BLADE);

        expect($html)
            ->toMatch('/<div class="ms-auto[^"]*">\s*<button type="button">Test connection<\/button>/')
            ->toMatch('/<div data-button-size="auto" class="flex items-center justify-end gap-2 pt-6">\s*<button type="submit">Save changes<\/button>/');
    });

    it('is a plain section without a title', function () {
        $html = $this->render('<x-strux::form-section variant="divider" id="x">A</x-strux::form-section>');

        expect($html)->not->toContain('aria-labelledby')->not->toContain('<h2')->toContain('id="x-body"');
    });
});

describe('form-section label width', function () use ($examples) {
    it('hands its label width to the rows inside and keeps it off the markup', function () {
        $html = $this->render('<x-strux::form-section title="Sync" label-width="1/2"><x-strux::settings-row label="Region">A</x-strux::settings-row></x-strux::form-section>');

        expect($html)->toContain('<div class="sm:w-1/2 min-w-0 shrink-0">')->not->toContain('label-width');
    });

    it('renders its docblock examples', function () use ($examples) {
        $html = $this->render($examples('form-section/index'));

        expect($html)
            ->toMatch('/<h2 data-slot="card-title" id="form-section-[^"]+-title">\s*Workspace/')
            ->toContain('id="media-title"')
            ->toMatch('/<ul role="list" aria-label="Product Images"[^>]*>\s*<li/')
            ->toContain('Add up to 10 images.')
            ->toMatch('/>1<\/span>\s*<span>Connection<\/span>/')
            ->toContain('<div class="sm:w-1/4 min-w-0 shrink-0">');
    });
});
