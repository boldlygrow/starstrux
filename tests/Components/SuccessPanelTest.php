<?php

/*
 * <x-strux::success-panel>: the confirmation at the end of a flow, with its summary rows. Structure, the live region
 * and each slot.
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


// The first path of a Phosphor icon, to tell which icon rendered
$iconPath = fn (string $name): string => preg_match('/<path d="([^"]+)"/', \Illuminate\Support\Facades\Blade::render('<x-icon name="' . $name . '" />'), $m) ? $m[1] : '';

describe('success-panel', function () use ($iconPath) {
    it('announces itself as a status, with the outcome in an h1 under a decorative check', function () use ($iconPath) {
        $html = $this->render('<x-strux::success-panel title="Tenant Provisioned" />');

        expect($html)->toMatch('/^<div role="status" class="[^"]*\bmax-w-lg\b[^"]*\btext-center\b/')
            ->toMatch('/<span class="[^"]*\brounded-full\b[^"]*" aria-hidden="true">\s*<svg/')
            ->toContain($iconPath('phosphor-check'))
            ->toMatch('/<h1 class="[^"]*\bfont-semibold\b[^"]*">Tenant Provisioned<\/h1>/')
            ->not->toMatch('/<p[\s>]/')->not->toContain('<dl');
    });

    it('lowers the headline with `as`, and takes another icon', function () use ($iconPath) {
        $html = $this->render('<x-strux::success-panel title="Release Promoted" as="h2" icon="phosphor-rocket-launch" />');

        expect($html)->toMatch('/<h2 [^>]*>Release Promoted<\/h2>/')->not->toContain('<h1')
            ->toContain($iconPath('phosphor-rocket-launch'))->not->toContain($iconPath('phosphor-check'));
    });

    it('shows the description in the secondary grey, and the default slot in its place', function () {
        expect($this->render('<x-strux::success-panel title="Done" description="The first deploy finished in 6 minutes." />'))
            ->toMatch('/<p class="[^"]*\btext-subtle\b[^"]*">The first deploy finished in 6 minutes.<\/p>/')
            ->and($this->render('<x-strux::success-panel title="Done" description="Ignored">38 tenants move to <b>4.2.0</b>.</x-strux::success-panel>'))
            ->toMatch('/<div class="[^"]*\btext-subtle\b[^"]*">38 tenants move to <b>4.2.0<\/b>.<\/div>/')
            ->not->toContain('Ignored');
    });

    it('replaces the circle with an illustration', function () {
        $html = $this->render('<x-strux::success-panel title="Invitation Sent"><x-slot:illustration><img src="/sent.svg" alt=""></x-slot:illustration></x-strux::success-panel>');

        expect($html)->toContain('<img src="/sent.svg" alt="">')->not->toContain('rounded-full')->not->toContain('<svg');
    });

    it('lists the summary rows in a description list, then the actions', function () {
        $html = $this->render('<x-strux::success-panel title="Release Promoted"><x-slot:summary><x-strux::success-panel.row label="Release" value="4.2.0" /></x-slot:summary><x-slot:actions><a href="/r" id="next">View Rollout</a></x-slot:actions></x-strux::success-panel>');

        expect($html)->toMatch('/<dl class="[^"]*\bborder-base\b[^"]*"><div[^>]*>\s*<dt[^>]*>Release<\/dt>\s*<dd[^>]*>4.2.0<\/dd>\s*<\/div><\/dl>\s*<div class="[^"]*\bsm:flex-row\b[^"]*"><a href="\/r" id="next">View Rollout<\/a><\/div>/');
    });

    it('merges the caller\'s attributes onto the root', function () {
        expect($this->render('<x-strux::success-panel title="Done" class="py-12" wire:key="done" />'))
            ->toMatch('/^<div role="status" class="[^"]*\bpy-12" wire:key="done">/');
    });
});

describe('success-panel.row', function () {
    it('pairs a term in the secondary grey with its value', function () {
        $html = $this->render('<x-strux::success-panel.row label="Tenant" value="acme-prod" />');

        expect($html)->toMatch('/^<div class="[^"]*">\s*<dt class="[^"]*\btext-subtle\b[^"]*">Tenant<\/dt>\s*<dd class="[^"]*\btext-default\b[^"]*\[overflow-wrap:anywhere\][^"]*">acme-prod<\/dd>/');
    });

    it('takes rich content from the slot when value is empty, and the caller\'s attributes on the row', function () {
        expect($this->render('<x-strux::success-panel.row label="Backup" class="bg-muted" data-fact="backup"><span class="font-mono">bk-1</span></x-strux::success-panel.row>'))
            ->toMatch('/^<div class="[^"]*\bbg-muted" data-fact="backup">/')
            ->toMatch('/<dd[^>]*><span class="font-mono">bk-1<\/span><\/dd>/');
    });
});

describe('success-panel docblock examples', function () use ($examples) {
    it('renders', function (string $blade) {
        $html = $this->render($blade);

        expect(trim($html))->not->toBe('')->and($html)->not->toContain('<x-strux::');
    })->with(array_merge(...array_map($examples, ['success-panel/index', 'success-panel/row'])));
});
