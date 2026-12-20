<?php

/*
 * <x-strux::action-links>: a titled group of action rows, link or button rows, and switch rows. Structure, ARIA and the
 * attributes each part passes on.
 */

// The examples in a docblock's Examples section, with their // notes dropped. Examples are separated by blank lines;
// a blank line inside an example (its tags still open) doesn't end it.
$examples = function (string $view): array {
    $source = (string) file_get_contents(__DIR__ . '/../../resources/views/components/' . $view . '.blade.php');
    preg_match('/\{\{--(.*?)--\}\}/s', $source, $doc);
    $section = preg_split('/^\s*Examples?\s*$/m', $doc[1] ?? '', 2)[1] ?? '';
    $open = function (string $html): int {
        preg_match_all('~<(/?)([a-zA-Z][\w:.-]*)((?:[^>"\']|"[^"]*"|\'[^\']*\')*)>~', $html, $tags, PREG_SET_ORDER);
        $depth = 0;
        foreach ($tags as [, $closing, $name, $rest]) {
            if (! str_ends_with(trim($rest), '/') && ! in_array(strtolower($name), ['img', 'br', 'hr', 'input', 'meta', 'link'], true)) {
                $depth += $closing === '/' ? -1 : 1;
            }
        }

        return $depth;
    };
    $cases = [];
    $example = '';
    foreach (preg_split('/\n\s*\n/', $section) as $chunk) {
        $example = trim($example . "\n" . preg_replace('~^\s*//.*$~m', '', $chunk));
        if ($example !== '' && $open($example) === 0) {
            $cases[$view . ' #' . (count($cases) + 1)] = [$example];
            $example = '';
        }
    }
    if ($example !== '') {
        $cases[$view . ' #' . (count($cases) + 1)] = [$example];
    }

    return $cases;
};


describe('action-links', function () {
    it('titles the rows with a section heading, and makes them a group named by it', function () {
        $html = $this->render('<x-strux::action-links heading="Tenant Actions"><a href="/r" id="row">Restart</a></x-strux::action-links>');

        expect($html)->toMatch('/<h3 class="[^"]*\buppercase\b[^"]*" id="action-links-tenant-actions-heading">\s*<span[^>]*>\s*<span>Tenant Actions<\/span>/')
            ->toMatch('/<div\s+role="group" aria-labelledby="action-links-tenant-actions-heading"\s+class="[^"]*"\s*>\s*<a href="\/r" id="row">/');
    });

    it('takes the heading tag from `as`, and the heading id from the root id', function () {
        expect($this->render('<x-strux::action-links id="danger" heading="Danger Zone" as="h2">X</x-strux::action-links>'))
            ->toMatch('/^<div id="danger">\s*<h2 [^>]*id="danger-heading"/')
            ->toContain('aria-labelledby="danger-heading"');
    });

    it('renders no heading and no group role without a heading', function () {
        $html = $this->render('<x-strux::action-links>X</x-strux::action-links>');

        expect($html)->not->toContain('role="group"')->not->toContain('<h3')->not->toContain('aria-labelledby');
    });

    it('lays the rows out in one, two or three columns', function (int $columns, array $present, array $absent) {
        $html = $this->render('<x-strux::action-links :columns="$columns">X</x-strux::action-links>', ['columns' => $columns]);

        foreach ($present as $class) {
            expect($html)->toContain($class);
        }
        foreach ($absent as $class) {
            expect($html)->not->toContain($class);
        }
        expect($html)->toContain('grid-cols-1');
    })->with([
        'one' => [1, [], ['sm:grid-cols-2', 'md:grid-cols-3']],
        'two' => [2, ['sm:grid-cols-2'], ['md:grid-cols-3']],
        'three' => [3, ['sm:grid-cols-2', 'md:grid-cols-3'], []],
    ]);

    it('pulls the rows out by their padding unless bleed is off', function () {
        expect($this->render('<x-strux::action-links>X</x-strux::action-links>'))->toContain('-mx-3')
            ->and($this->render('<x-strux::action-links :bleed="false">X</x-strux::action-links>'))->not->toContain('-mx-3');
    });

    it('merges the caller\'s attributes onto the root', function () {
        expect($this->render('<x-strux::action-links class="mt-6" wire:key="actions">X</x-strux::action-links>'))
            ->toMatch('/^<div class="mt-6" wire:key="actions">/');
    });
});

describe('action-links.item', function () {
    it('is a button by default, with its label, a decorative icon tile and a caret', function () {
        $html = $this->render('<x-strux::action-links.item label="Restart Tenant" icon="phosphor-arrow-clockwise" data-hs-overlay="#restart" aria-haspopup="dialog" />');

        expect($html)->toMatch('/^<button\s+type="button"\s+class="[^"]*\bfocus-visible:outline-2\b[^"]*" data-hs-overlay="#restart" aria-haspopup="dialog"/')
            ->toMatch('/<span class="[^"]*\bsize-9\.5\b[^"]*" aria-hidden="true">\s*<svg/')
            ->toMatch('/<span class="[^"]*">Restart Tenant<\/span>/')
            ->toMatch('/<svg(?=[^>]*aria-hidden="true")[^>]*class="[^"]*\btext-icon-subtle\b/')
            ->not->toContain('outline-hidden');
    });

    it('is a link with `href`, opening in a new tab when external', function () {
        expect($this->render('<x-strux::action-links.item label="Rotate Credentials" href="/creds" />'))
            ->toMatch('/^<a\s+href="\/creds"\s+class=/')->not->toContain('target=')->not->toContain('type="button"')
            ->and($this->render('<x-strux::action-links.item label="Docs" href="https://docs.example.com" external />'))
            ->toContain('target="_blank" rel="noopener noreferrer"');
    });

    it('takes the label from the slot when the prop is empty, and shows a description under it', function () {
        $html = $this->render('<x-strux::action-links.item description="Stops the tenant\'s services.">Suspend <b>Tenant</b></x-strux::action-links.item>');

        expect($html)->toMatch('/<span class="[^"]*\btext-default\b[^"]*">Suspend <b>Tenant<\/b><\/span>\s*<span class="[^"]*\btext-subtle\b[^"]*">Stops the tenant&#039;s services.<\/span>/');
    });

    it('tints the tile with the danger tone for a destructive row, and the neutral one otherwise', function () {
        expect($this->render('<x-strux::action-links.item label="Delete" icon="phosphor-trash" variant="destructive" />'))->toContain('bg-red-500/10')
            ->and($this->render('<x-strux::action-links.item label="Restart" icon="phosphor-arrow-clockwise" />'))->not->toContain('bg-red-500/10');
    });

    it('drops the caret when chevron is off, and the tile without an icon', function () {
        expect(substr_count($this->render('<x-strux::action-links.item label="Restart" :chevron="false" />'), '<svg'))->toBe(0)
            ->and($this->render('<x-strux::action-links.item label="Restart" />'))->not->toContain('size-9.5');
    });

    it('passes disabled and Livewire attributes to the row', function () {
        expect($this->render('<x-strux::action-links.item label="Restart" disabled wire:click="restart" />'))
            ->toMatch('/<button[^>]*\bdisabled\b[^>]*wire:click="restart"/');
    });
});

describe('action-links.toggle', function () {
    it('pairs a labelled text side with a switch, named by the label and described by the description', function () {
        $html = $this->render('<x-strux::action-links.toggle name="notify_failed" label="Failed Deploys" description="Email the owners." icon="phosphor-bell" />');

        preg_match('/<input[^>]*>/s', $html, $input);
        expect($input[0])->toContain('type="checkbox"')->toContain('id="switch-notify-failed"')->toContain('name="notify_failed"')
            ->toContain('value="1"')->toContain('aria-labelledby="switch-notify-failed-title"')
            ->toContain('aria-describedby="switch-notify-failed-hint"')->not->toContain('checked')
            ->and($html)->toMatch('/<label\s+for="switch-notify-failed"[^>]*>.*<span id="switch-notify-failed-title"[^>]*>Failed Deploys<\/span>\s*<span id="switch-notify-failed-hint"[^>]*>Email the owners.<\/span>\s*<\/span>\s*<\/label>/s')
            ->toMatch('/<span class="[^"]*\bsize-9\.5\b[^"]*" aria-hidden="true">/');
    });

    it('shows the focus ring on the row while the switch has keyboard focus', function () {
        expect($this->render('<x-strux::action-links.toggle name="n" label="Notify" />'))
            ->toMatch('/^<div class="[^"]*\bhas-\[:focus-visible\]:outline-2\b[^"]*\bhas-\[:focus-visible\]:outline-control\b/');
    });

    it('takes an id, a value, and the checked and disabled states', function () {
        $html = $this->render('<x-strux::action-links.toggle name="n" label="Notify" id="notify" value="yes" checked disabled />');

        preg_match('/<input[^>]*>/s', $html, $input);
        expect($input[0])->toContain('id="notify"')->toContain('value="yes"')->toContain('checked')->toContain('disabled')
            ->toContain('aria-labelledby="notify-title"')->not->toContain('aria-describedby')
            ->and($html)->toMatch('/<label\s+for="notify"\s+class="[^"]*\bcursor-not-allowed\b/');
    });

    it('sends Livewire and Alpine bindings to the checkbox and everything else to the row', function () {
        $html = $this->render('<x-strux::action-links.toggle name="n" label="Notify" wire:model.live="settings.notify" x-model="on" class="border-t" data-row="n" />');

        preg_match('/<input[^>]*>/s', $html, $input);
        expect($input[0])->toContain('wire:model.live="settings.notify"')->toContain('x-model="on"')->not->toContain('data-row')
            ->and($html)->toMatch('/^<div class="[^"]*\bborder-t" data-row="n">/');
    });
});

describe('action-links docblock examples', function () use ($examples) {
    it('renders', function (string $blade) {
        $html = $this->render($blade);

        expect(trim($html))->not->toBe('')->and($html)->not->toContain('<x-strux::');
    })->with(array_merge(...array_map($examples, ['action-links/index', 'action-links/item', 'action-links/toggle'])));
});
