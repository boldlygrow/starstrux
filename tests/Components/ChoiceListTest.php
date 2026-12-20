<?php

namespace BoldlyGrow\Starstrux\Tests\Components\ChoiceList;

/**
 * The examples in a component's docblock, one Blade string each. An example
 * starts at the docblock's base indent after a blank line; `//` caption lines
 * are dropped.
 */
function examples(string $file): array
{
    $source = (string) file_get_contents(__DIR__ . '/../../resources/views/components/choice-list/' . $file . '.blade.php');
    preg_match('/\{\{--(.*?)--\}\}/s', $source, $doc);
    $examples = substr($doc[1], strpos($doc[1], "\n    Examples\n") + strlen("\n    Examples\n"));

    return array_map(
        fn (string $chunk) => trim((string) preg_replace('/^ {8}\/\/.*\n?/m', '', $chunk)),
        preg_split('/\n[ \t]*\n(?= {8}\S)/', rtrim($examples)),
    );
}

/** A three-column matrix around the given groups. */
function matrix(string $groups, string $props = ''): string
{
    return <<<BLADE
        <x-strux::choice-list heading="Notify me about" {$props} :columns="[
            ['label' => 'Email', 'icon' => 'phosphor-envelope-simple'],
            ['label' => 'Desktop', 'description' => 'Push notification'],
            'Mobile',
        ]">
            {$groups}
        </x-strux::choice-list>
        BLADE;
}

function inputs(string $html): array
{
    preg_match_all('/<input[^>]*>/s', $html, $m);

    return $m[0];
}

describe('choice-list', function () {
    it('lists groups with no column headers when it has no columns', function () {
        $html = $this->render('<x-strux::choice-list class="mt-6" heading="Ignored"><x-strux::choice-list.group heading="Billing"><x-strux::choice-list.item name="a" label="View Invoices" /></x-strux::choice-list.group></x-strux::choice-list>');

        expect($html)
            ->toMatch('/^\s*<div class="flex flex-col gap-6 mt-6">/')
            ->not->toContain('<h2')
            ->not->toContain('Ignored')
            ->toMatch('/<h3[^>]*>\s*<span[^>]*>\s*<span>Billing<\/span>/');
    });

    it('heads a matrix with its heading and one label per column, on a grid the rows share', function () {
        $html = $this->render(matrix('<x-strux::choice-list.group heading="Deploys"><x-strux::choice-list.item label="Failed" :controls="[\'a\', \'b\', \'c\']" /></x-strux::choice-list.group>'));

        expect($html)
            ->toMatch('/<div class="hidden items-start gap-x-4 border-b border-base pb-3 md:grid md:grid-cols-\[minmax\(0,1fr\)_repeat\(3,7rem\)\]">/')
            ->toContain('<h2 class="text-title text-default">Notify me about</h2>')
            ->toMatch('/<svg aria-hidden="true" class="mb-1 size-5[^"]*"/')
            ->toContain('<span class="text-sm font-medium text-default">Email</span>')
            ->toContain('<span class="text-xs font-normal text-subtle">Push notification</span>')
            ->toContain('<span class="text-sm font-medium text-default">Mobile</span>')
            ->and(substr_count($html, 'md:grid-cols-[minmax(0,1fr)_repeat(3,7rem)]'))->toBe(3);
    });

    it('keeps the column headers in view with sticky, at the offset given', function () {
        expect($this->render(matrix('', 'sticky offset="top-14"')))->toMatch('/class="hidden items-start[^"]*sticky z-10 bg-base pt-3 top-14"/')
            ->and($this->render(matrix('')))->not->toContain('sticky');
    });

    it('sizes the grid for one to four columns', function (int $count, string $class) {
        $columns = var_export(array_slice(['A', 'B', 'C', 'D'], 0, $count), true);

        expect($this->render("<x-strux::choice-list :columns=\"{$columns}\" />"))->toContain($class);
    })->with([
        [1, 'md:grid-cols-[minmax(0,1fr)_7rem]'],
        [2, 'md:grid-cols-[minmax(0,1fr)_repeat(2,7rem)]'],
        [4, 'md:grid-cols-[minmax(0,1fr)_repeat(4,7rem)]'],
    ]);

    it('renders its docblock examples', function (string $blade) {
        expect($this->render($blade))->toContain('data-strux-choice');
    })->with(fn () => examples('index'));
});

describe('choice-list.group', function () {
    it('is a group named by its heading, with a section title and description', function () {
        $html = $this->render('<x-strux::choice-list><x-strux::choice-list.group heading="Billing" description="Invoices and the plan." class="mb-2"><x-strux::choice-list.item name="a" label="View" /></x-strux::choice-list.group></x-strux::choice-list>');

        expect($html)
            ->toMatch('/<div\s+role="group" aria-label="Billing"\s+class="flex flex-col mb-2"\s*>/')
            ->toMatch('/<h3 class="[^"]*uppercase[^"]*">/')
            ->toContain('<p class="text-sm font-normal text-subtle">Invoices and the plan.</p>')
            ->toContain('<div class="flex flex-col gap-4">')
            ->not->toContain('x-data')
            ->not->toContain('<script');
    });

    it('is not a named group without a heading', function () {
        expect($this->render('<x-strux::choice-list.group><x-strux::choice-list.item name="a" label="View" /></x-strux::choice-list.group>'))
            ->not->toContain('role="group"')
            ->not->toContain('<h3');
    });

    it('divides matrix rows with hairlines, and takes its own body classes', function () {
        expect($this->render(matrix('<x-strux::choice-list.group heading="Deploys"><x-strux::choice-list.item label="Failed" :controls="[\'a\']" /></x-strux::choice-list.group>')))
            ->toContain('<div class="divide-y divide-subtle">')
            ->and($this->render('<x-strux::choice-list.group body-class="grid sm:grid-cols-2 gap-6"><x-strux::choice-list.item name="a" label="A" /></x-strux::choice-list.group>'))
            ->toContain('<div class="grid sm:grid-cols-2 gap-6">');
    });

    it('adds one Toggle All per column in a matrix, each calling the group component', function () {
        $html = $this->render(matrix('<x-strux::choice-list.group heading="Deploys" toggle-all><x-strux::choice-list.item label="Failed" :controls="[\'a\', \'b\', \'c\']" /></x-strux::choice-list.group>'));

        expect($html)
            ->toContain('x-data="struxChoiceGroup"')
            ->toMatch('/<button type="button" class="[^"]*" x-on:click="toggleAll\(0\)">\s*Toggle All<span class="sr-only">: Email<\/span>/')
            ->toContain('x-on:click="toggleAll(1)"')
            ->toMatch('/x-on:click="toggleAll\(2\)">\s*Toggle All<span class="sr-only">: Mobile<\/span>/');
    });

    it('adds one Toggle All for the group in a plain list', function () {
        $html = $this->render('<x-strux::choice-list.group heading="Billing" toggle-all><x-strux::choice-list.item name="a" label="View" /></x-strux::choice-list.group>');

        expect($html)->toContain('x-data="struxChoiceGroup"')
            ->toMatch('/<button type="button" class="[^"]*" x-on:click="toggleAll\(\)">Toggle All<\/button>/')
            ->and(substr_count($html, 'Toggle All'))->toBe(1);
    });

    it('draws Toggle All as accent text on the card surface, not on a tinted band', function () {
        $html = $this->render(matrix('<x-strux::choice-list.group heading="Deploys" toggle-all><x-strux::choice-list.item label="Failed" :controls="[\'a\']" /></x-strux::choice-list.group>'));

        expect($html)->not->toContain('bg-surface')
            ->toMatch('/<button type="button" class="[^"]*\btext-primary\b[^"]*focus-visible:outline-control[^"]*\bh-6\b|<button type="button" class="[^"]*\bh-6\b[^"]*\btext-primary\b[^"]*focus-visible:outline-control/');
    });

    it('keeps its Alpine expressions to a name or a call, for the CSP build', function () {
        $html = $this->render(matrix('<x-strux::choice-list.group heading="Deploys" toggle-all><x-strux::choice-list.item label="Failed" :controls="[\'a\', \'b\', \'c\']" /></x-strux::choice-list.group>'));
        preg_match_all('/\s(?:x-[\w:.-]+|@[\w.-]+)="([^"]*)"/', $html, $m);

        expect($m[1])->not->toBeEmpty()->each->toMatch('/^[A-Za-z_$][\w$.]*(\(\d*\))?$/');
    });

    it('brings its Alpine component once per page, nonced', function () {
        $html = $this->render('<x-strux::choice-list.group heading="A" toggle-all><x-strux::choice-list.item name="a" label="A" /></x-strux::choice-list.group><x-strux::choice-list.group heading="B" toggle-all><x-strux::choice-list.item name="b" label="B" /></x-strux::choice-list.group>');

        expect(substr_count($html, "Alpine.data('struxChoiceGroup'"))->toBe(1)
            ->and($html)->toContain('<script nonce="test-nonce">')
            ->toContain('window.__struxChoiceGroup')
            ->toContain("document.addEventListener('alpine:init', register)")
            ->toContain("input.dispatchEvent(new Event('change', { bubbles: true }))");
    });

    it('renders its docblock examples', function (string $blade) {
        // A matrix row needs the list's columns; a plain list doesn't.
        $columns = str_contains($blade, ':controls') ? ':columns="[\'Email\', \'Desktop\', \'Mobile\']"' : '';

        expect($this->render("<x-strux::choice-list {$columns}>{$blade}</x-strux::choice-list>"))->toContain('data-strux-choice');
    })->with(fn () => examples('group'));
});

describe('choice-list.item', function () {
    it('is a labelled checkbox in a plain list, passing state and bindings to the input', function () {
        $html = $this->render('<x-strux::choice-list.item name="perm_export" value="yes" label="Export Data" description="CSV and JSON." checked disabled wire:model="perms.export" />');
        $input = inputs($html)[0];

        expect($input)
            ->toContain('type="checkbox"')
            ->toContain('name="perm_export"')
            ->toContain('value="yes"')
            ->toMatch('/\schecked\s/')
            ->toMatch('/\sdisabled\s/')
            ->toContain('data-strux-choice')
            ->not->toContain('data-strux-choice-col')
            ->toContain('wire:model="perms.export"')
            ->and($html)->toContain('Export Data')->toContain('CSV and JSON.');
    });

    it('is a labelled switch with control="switch"', function () {
        $html = $this->render('<x-strux::choice-list.item control="switch" name="weekly" label="Weekly Summary" checked />');

        expect($html)->toContain('<label')->toContain('Weekly Summary')
            ->and(inputs($html)[0])->toContain('peer sr-only')->toContain('id="switch-weekly"')->toContain('data-strux-choice')->toMatch('/\schecked\s/');
    });

    it('puts one named control per column in a matrix row', function () {
        $html = $this->render(matrix('<x-strux::choice-list.group><x-strux::choice-list.item label="Mentions" description="Someone mentions you." :controls="[
            [\'name\' => \'m_email\', \'checked\' => true, \'value\' => \'on\'],
            \'m_desktop\',
            [\'name\' => \'m_mobile\', \'disabled\' => true],
        ]" /></x-strux::choice-list.group>'));
        $inputs = inputs($html);

        expect($inputs)->toHaveCount(3)
            ->and($inputs[0])->toContain('name="m_email"')->toContain('value="on"')->toMatch('/\schecked\s/')
            ->toContain('aria-label="Mentions — Email"')->toContain('data-strux-choice-col="0"')
            ->and($inputs[1])->toContain('name="m_desktop"')->toContain('value="1"')->toContain('aria-label="Mentions — Desktop"')->toContain('data-strux-choice-col="1"')
            ->and($inputs[2])->toMatch('/\sdisabled\s/')->toContain('data-strux-choice-col="2"')
            ->and($html)->toContain('<p class="text-sm font-medium text-default">Mentions</p>')
            ->toContain('<p class="text-sm font-normal text-subtle">Someone mentions you.</p>')
            ->toContain('<span class="text-sm font-normal text-subtle md:hidden" aria-hidden="true">Desktop</span>');
    });

    it('leaves a cell empty for a null control', function () {
        $html = $this->render(matrix('<x-strux::choice-list.group><x-strux::choice-list.item label="Mentions" :controls="[null, \'b\']" /></x-strux::choice-list.group>'));

        expect(inputs($html))->toHaveCount(1)
            ->and($html)->toContain('<div class="hidden md:block"></div>');
    });

    it('names a matrix control by its column alone when the row has no label', function () {
        expect($this->render(matrix('<x-strux::choice-list.group><x-strux::choice-list.item :controls="[\'a\']" /></x-strux::choice-list.group>')))
            ->toContain('aria-label="Email"');
    });

    it('passes each control its own bindings, for checkboxes and switches', function (string $control) {
        $html = $this->render(matrix('<x-strux::choice-list.group><x-strux::choice-list.item control="' . $control . '" label="Mentions" :controls="[[\'name\' => \'m_email\', \'attributes\' => [\'wire:model\' => \'prefs.m_email\']]]" /></x-strux::choice-list.group>'));

        expect(inputs($html)[0])->toContain('wire:model="prefs.m_email"')->toContain('data-strux-choice-col="0"');
    })->with(['checkbox', 'switch']);

    it('renders its docblock examples', function (string $blade) {
        expect($this->render('<x-strux::choice-list :columns="[\'Email\', \'Desktop\', \'Mobile\']"><x-strux::choice-list.group>' . $blade . '</x-strux::choice-list.group></x-strux::choice-list>'))
            ->toContain('data-strux-choice');
    })->with(fn () => [examples('item')[0]]);

    it('renders its plain-list docblock examples', function (string $blade) {
        expect($this->render($blade))->toContain('data-strux-choice');
    })->with(fn () => array_slice(examples('item'), 1));
});
