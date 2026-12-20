<?php

/*
 * <x-strux::kanban> and its parts. These assert the contract a Livewire board relies on (ids, the data-kanban-* and
 * wire:sort hooks, Preline's tab, dropdown, tooltip and overlay attributes, ARIA and visible text), not class strings,
 * except for the classes that are hooks themselves (kanban-card, kanban-handle, kanban-icon-btn, the narrow view's
 * hidden panels) or that carry a documented state.
 */

/** The examples in a component's docblock, one renderable block each (lines starting // are notes) */
function kanbanDocExamples(string $view): array
{
    $source = file_get_contents(dirname(__DIR__, 2) . "/resources/views/components/{$view}.blade.php");
    preg_match('/\{\{--(.*?)--\}\}/s', $source, $docblock);
    $examples = preg_split('/^\s*Examples\s*$/m', $docblock[1] ?? '', 2)[1] ?? '';

    return array_values(array_filter(array_map(
        fn (string $block) => trim(implode("\n", array_filter(explode("\n", $block), fn (string $line) => ! str_starts_with(ltrim($line), '//')))),
        preg_split('/\n\s*\n/', $examples),
    )));
}

/** Data the docblock examples refer to */
function kanbanExampleData(): array
{
    return [
        'columns' => [['key' => 'todo', 'title' => 'To Do', 'count' => 3], ['key' => 'done', 'title' => 'Done', 'count' => 0]],
        'run' => (object) [
            'started_at' => '2026-10-01 08:00',
            'people' => [['name' => 'Dana Ruiz', 'initials' => 'DR'], ['name' => 'Jeff Martin', 'initials' => 'JM'], ['name' => 'Ana Lee', 'initials' => 'AL']],
        ],
    ];
}

describe('kanban', function () {
    it('renders a named board section with the board hook and the default id and label', function () {
        expect($this->render('<x-strux::kanban />'))
            ->toMatch('/^<section id="kanban" aria-label="Board" data-kanban-board\s+class="[^"]*@container\/kanban/')
            ->not->toContain('role="tablist"');
    });

    it('takes an id and a label, and merges attributes onto the section', function () {
        expect($this->render('<x-strux::kanban id="requests" label="Access Requests" class="h-full" wire:poll.10s />'))
            ->toMatch('/^<section id="requests" aria-label="Access Requests" data-kanban-board\s+class="[^"]*h-full"[^>]*wire:poll\.10s/');
    });

    it('renders the toolbar slot above the columns', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::kanban>
                <x-slot:toolbar><span>Toolbar</span></x-slot:toolbar>
                <x-strux::kanban.column key="todo" title="To Do" />
            </x-strux::kanban>
        BLADE);

        expect(strpos($html, '<span>Toolbar</span>'))->toBeLessThan(strpos($html, 'data-kanban-column'));
    });

    it('adds a tab per column for the narrow view, opening on the first column', function () {
        $html = $this->render('<x-strux::kanban id="t" :columns="$columns" />', ['columns' => [
            ['key' => 'todo', 'title' => 'To Do', 'count' => 3],
            ['key' => 'done', 'title' => 'Done'],
        ]]);

        expect($html)
            ->toMatch('/<section id="t" aria-label="Board" data-kanban-board\s+x-data="struxTabs" data-strux-tabs/')
            ->toMatch('/<div role="tablist" aria-label="Columns" aria-orientation="horizontal" x-on:keydown="tabsMove" class="[^"]*@min-\[48rem\]\/kanban:hidden">/')
            ->toMatch('/<button type="button" role="tab" id="t-tab-todo"\s+aria-controls="t-col-todo" aria-selected="true"\s+tabindex="0"\s+x-on:click="tabsSelect" x-bind:aria-selected="tabsAriaSelected" x-bind:tabindex="tabsTabStop"\s+class="[^"]*">\s*To Do\s*<span[^>]*group-aria-selected:[^>]*>3<\/span>/')
            ->toMatch('/<button type="button" role="tab" id="t-tab-done"\s+aria-controls="t-col-done" aria-selected="false"\s+tabindex="-1"[^>]*class="[^"]*aria-selected:[^"]*">\s*Done\s*<\/button>/')
            ->toContain("window.Alpine.data('struxTabs'")
            ->not->toContain('hs-tab');
    });

    it('opens the narrow view on the active column', function () {
        $html = $this->render('<x-strux::kanban id="t" :columns="$columns" active="done" />', ['columns' => [
            ['key' => 'todo', 'title' => 'To Do'],
            ['key' => 'done', 'title' => 'Done'],
        ]]);

        expect($html)
            ->toMatch('/id="t-tab-todo"\s+aria-controls="t-col-todo" aria-selected="false"/')
            ->toMatch('/id="t-tab-done"\s+aria-controls="t-col-done" aria-selected="true"/');
    });

    it('draws no tabs for swimlanes, and stacks the lanes', function () {
        expect($this->render('<x-strux::kanban lanes :columns="$columns" />', ['columns' => [['key' => 'todo', 'title' => 'To Do']]]))
            ->not->toContain('role="tablist"')
            ->toMatch('/<div class="[^"]*flex-col">/');
    });

    it('renders its docblock example', function () {
        $examples = kanbanDocExamples('kanban/index');

        expect($examples)->toHaveCount(1)
            ->and($this->render($examples[0], kanbanExampleData()))
            ->toContain('data-kanban-board')
            ->toContain('data-kanban-card="TC-201"');
    });
});

describe('kanban.column', function () {
    it('renders a labelled section with the column hook and its panel id', function () {
        $html = $this->render('<x-strux::kanban id="t"><x-strux::kanban.column key="todo" title="To Do" /></x-strux::kanban>');

        expect($html)
            ->toMatch('/<section id="t-col-todo" aria-label="To Do" data-kanban-column="todo"/')
            ->toMatch('/<h2 class="[^"]*">To Do<\/h2>/')
            ->toMatch('/<ol data-kanban-dropzone class="[^"]*"\s*>/')
            ->toContain('>No cards</p>');
    });

    it('takes kanban as the board id outside a board', function () {
        expect($this->render('<x-strux::kanban.column key="todo" title="To Do" />'))
            ->toContain('id="kanban-col-todo"');
    });

    it('swaps the empty text for the empty slot, and shows neither once there are cards', function () {
        expect($this->render('<x-strux::kanban.column key="todo" title="To Do"><x-slot:empty>Nothing waiting.</x-slot:empty></x-strux::kanban.column>'))
            ->toContain('>Nothing waiting.</p>')
            ->not->toContain('No cards')
            ->and($this->render('<x-strux::kanban.column key="todo" title="To Do"><x-strux::kanban.card title="Rotate the token" /></x-strux::kanban.column>'))
            ->not->toContain('No cards');
    });

    it('shows the count, zero included', function () {
        expect($this->render('<x-strux::kanban.column key="todo" title="To Do" :count="0" />'))
            ->toMatch('/<span class="[^"]*">0<\/span>/');
    });

    it('reads a limit as "count / limit", and says so in words once over it', function () {
        expect($this->render('<x-strux::kanban.column key="todo" title="To Do" :count="2" :limit="3" />'))
            ->toMatch('/>2 \/ 3<\/span>/')
            ->not->toContain('over the limit')
            ->and($this->render('<x-strux::kanban.column key="todo" title="To Do" :count="4" :limit="3" />'))
            ->toMatch('/<span class="[^"]*text-red-700[^"]*">4 \/ 3<span class="sr-only">, over the limit of 3<\/span><\/span>/')
            ->and($this->render('<x-strux::kanban.column key="todo" title="To Do" :limit="3" />'))
            ->toContain('>0 / 3</span>');
    });

    it('wires wire:sort in order: the method, the board group, the key, then the config', function () {
        expect($this->render('<x-strux::kanban id="t"><x-strux::kanban.column key="todo" title="To Do" sort="move" /></x-strux::kanban>'))
            ->toMatch('/<ol data-kanban-dropzone class="[^"]*"\s+wire:sort="move" wire:sort:group="t" wire:sort:group-id="todo"\s+wire:sort:config="\{ handle: &#039;\.kanban-handle&#039;, forceFallback: true, fallbackOnBody: true, fallbackTolerance: 4 \}"/');
    });

    it('keeps the browser drag without tilt, and takes a group of its own', function () {
        expect($this->render('<x-strux::kanban.column key="todo" title="To Do" sort="move" group="tickets" :tilt="false" />'))
            ->toContain('wire:sort:group="tickets"')
            ->toContain('wire:sort:config="{ handle: &#039;.kanban-handle&#039; }"')
            ->not->toContain('forceFallback');
    });

    it('has no wire:sort without a sort method', function () {
        expect($this->render('<x-strux::kanban.column key="todo" title="To Do" />'))
            ->not->toContain('wire:sort');
    });

    it('locks a column: put false, the lock hook, the reason in the heading and a focusable tooltip', function () {
        $html = $this->render('<x-strux::kanban id="t"><x-strux::kanban.column key="done" title="Done" sort="move" locked /></x-strux::kanban>');

        expect($html)
            ->toContain('group: { name: &#039;t&#039;, put: false }')
            ->toMatch('/<ol data-kanban-dropzone[^>]*data-kanban-locked/')
            ->toMatch('/<h2 class="[^"]*">Done<span class="sr-only">, locked\. Only the workflow moves cards here<\/span><\/h2>/')
            ->toMatch('/<span tabindex="0" role="img" aria-label="Locked" class="[^"]*"\s+aria-describedby="strux-tooltip-[0-9a-f]+"/')
            ->toMatch('/role="tooltip"[^>]*>\s*Only the workflow moves cards here\s*<\/span>/');
    });

    it('shows a lock reason it is given', function () {
        expect($this->render('<x-strux::kanban.column key="done" title="Done" locked="Approvals move cards here" />'))
            ->toContain(', locked. Approvals move cards here</span>')
            ->toMatch('/role="tooltip"[^>]*>\s*Approvals move cards here/');
    });

    it('adds cards through a Livewire action, in the header and at the foot', function () {
        $html = $this->render('<x-strux::kanban.column key="todo" title="To Do" add="create(\'todo\')" />');

        expect($html)
            ->toMatch('/<button type="button" wire:click="create\(&#039;todo&#039;\)" class="kanban-icon-btn" aria-label="Add a card to To Do">/')
            ->toMatch('/<button type="button" wire:click="create\(&#039;todo&#039;\)" class="[^"]*">\s*<svg[^>]*>.*<\/svg>Add card<\/button>/s');
    });

    it('adds cards through a link, which wins over an action', function () {
        $html = $this->render('<x-strux::kanban.column key="todo" title="To Do" add="create" add-href="/tickets/new" />');

        expect($html)
            ->toMatch('/<a href="\/tickets\/new" class="kanban-icon-btn" aria-label="Add a card to To Do">/')
            ->toMatch('/<a href="\/tickets\/new" class="[^"]*">\s*<svg[^>]*>.*<\/svg>Add card<\/a>/s')
            ->not->toContain('wire:click="create"');
    });

    it('opens its menu from a labelled trigger that the menu points back to', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::kanban id="t">
                <x-strux::kanban.column key="todo" title="To Do">
                    <x-slot:menu><x-strux::dropdown.item as="button">Hide Column</x-strux::dropdown.item></x-slot:menu>
                </x-strux::kanban.column>
            </x-strux::kanban>
        BLADE);

        expect($html)
            ->toMatch('/<button type="button" id="t-col-todo-menu" data-dropdown-trigger class="kanban-icon-btn"\s+aria-haspopup="menu" aria-expanded="false" aria-controls="t-col-todo-menu-menu" aria-label="To Do column actions">/')
            ->toMatch('/role="menu"\s+aria-orientation="vertical"\s+aria-labelledby="t-col-todo-menu"/')
            ->toContain('Hide Column');
    });

    it('follows a cap with a link to the full list once the count passes it', function () {
        expect($this->render('<x-strux::kanban.column key="done" title="Done" :count="120" :cap="20" more="/requests?status=done" />'))
            ->toMatch('/<a href="\/requests\?status=done" class="[^"]*">View all 120 in list<\/a>/')
            ->and($this->render('<x-strux::kanban.column key="done" title="Done" :count="20" :cap="20" more="/requests" />'))
            ->not->toContain('View all')
            ->and($this->render('<x-strux::kanban.column key="done" title="Done" :count="120" :cap="20" />'))
            ->not->toContain('View all');
    });

    it('collapses to a strip with an expand button and no card list', function () {
        $html = $this->render('<x-strux::kanban id="t"><x-strux::kanban.column key="done" title="Done" :count="7" collapsed toggle="expand(\'done\')" /></x-strux::kanban>');

        expect($html)
            ->toMatch('/<section id="t-col-done" aria-label="Done \(collapsed\)" data-kanban-column="done"/')
            ->toMatch('/<button type="button" class="kanban-icon-btn" aria-expanded="false" aria-label="Expand Done"\s+wire:click="expand\(&#039;done&#039;\)"/')
            ->toMatch('/<h2 class="[^"]*">Done<\/h2>/')
            ->toContain('>7</span>')
            ->not->toContain('data-kanban-dropzone');
    });

    it('drops the header when headless and keeps the list', function () {
        expect($this->render('<x-strux::kanban.column key="todo" title="To Do" headless />'))
            ->not->toContain('<header')
            ->not->toContain('<h2')
            ->toContain('data-kanban-dropzone');
    });

    it('hides all but the opening column until a tab picks one (struxTabs moves the class), on a narrow board only', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::kanban id="t" :columns="$columns">
                <x-strux::kanban.column key="todo" title="To Do" />
                <x-strux::kanban.column key="done" title="Done" />
                <x-strux::kanban.column key="later" title="Later" collapsed />
            </x-strux::kanban>
        BLADE, ['columns' => [['key' => 'todo', 'title' => 'To Do'], ['key' => 'done', 'title' => 'Done'], ['key' => 'later', 'title' => 'Later']]]);

        expect($html)
            ->toMatch('/id="t-col-todo"[^>]*\s+class="(?![^"]*\bhidden\b)[^"]*"/')
            ->toMatch('/id="t-col-done"[^>]*\s+class="[^"]*\bhidden @min-\[48rem\]\/kanban:flex"/')
            ->toMatch('/id="t-col-later"[^>]*\s+class="[^"]*\bhidden @min-\[48rem\]\/kanban:flex"/')
            ->and(substr_count($html, 'x-bind:class="tabsPanelClass"'))->toBe(3);
    });

    it('follows the level of the board around it', function () {
        expect($this->render('<x-strux::kanban level="4"><x-strux::kanban.column key="todo" title="To Do" collapsed /></x-strux::kanban>'))
            ->toMatch('/<h4 class="[^"]*">To Do<\/h4>/');
    });

    it('merges attributes onto the section', function () {
        expect($this->render('<x-strux::kanban.column key="todo" title="To Do" wire:key="col-todo" class="max-h-full" />'))
            ->toMatch('/<section id="kanban-col-todo" aria-label="To Do" data-kanban-column="todo"\s+class="[^"]*max-h-full" wire:key="col-todo">/');
    });

    it('renders its docblock examples', function () {
        $examples = kanbanDocExamples('kanban/column');

        expect($examples)->toHaveCount(3);
        foreach ($examples as $example) {
            expect($this->render($example))->toContain('data-kanban-column=');
        }
    });
});

describe('kanban.card', function () {
    it('renders a list item with the card hook, the sortable item and the drag class', function () {
        expect($this->render('<x-strux::kanban.card key="TC-201" title="Rotate the Okta API token" />'))
            ->toMatch('/^<li\s+data-kanban-card="TC-201"\s+wire:sort:item="TC-201"\s+class="kanban-card [^"]*list-none[^"]*text-default[^"]*">/')
            ->toMatch('/<h3 class="[^"]*">\s*Rotate the Okta API token\s*<\/h3>/')
            ->not->toContain('data-kanban-open');
    });

    it('renders a div with as="div", and an li for anything else', function () {
        expect(trim($this->render('<x-strux::kanban.card title="Rotate" as="div" />')))->toStartWith('<div ')->toEndWith('</div>')
            ->and($this->render('<x-strux::kanban.card title="Rotate" as="article" />'))->toStartWith('<li ');
    });

    it('makes the title a link with href', function () {
        expect($this->render('<x-strux::kanban.card key="1" title="Rotate" href="/tickets/1" />'))
            ->toMatch('/<h3 class="[^"]*">\s*<a href="\/tickets\/1" data-kanban-open class="[^"]*">Rotate<\/a>/')
            ->toContain('has-[[data-kanban-open]:focus-visible]:outline-2');
    });

    it('makes the title a button that runs an action and opens an overlay', function () {
        $html = $this->render('<x-strux::kanban.card key="1" title="Rotate" action="open(\'TC-201\')" overlay="ticket-drawer" />');

        expect($html)
            ->toMatch('/<button type="button" data-kanban-open class="[^"]*"\s+wire:click="open\(&#039;TC-201&#039;\)"\s+data-strux-open="ticket-drawer" aria-haspopup="dialog" aria-controls="ticket-drawer"\s*>Rotate<\/button>/')
            ->and($this->render('<x-strux::kanban.card title="Rotate" overlay="ticket-drawer" />'))
            ->not->toContain('wire:click')
            ->toContain('data-strux-open="ticket-drawer"');
    });

    it('rings the card on title focus only when the title opens something', function () {
        expect($this->render('<x-strux::kanban.card title="Rotate" />'))
            ->not->toContain('data-kanban-open');
    });

    it('shows the handle only on a card that can move, in a column that sorts', function () {
        $card = '<x-strux::kanban.card key="1" title="Rotate" />';

        expect($this->render('<x-strux::kanban.column key="todo" title="To Do" sort="move">' . $card . '</x-strux::kanban.column>'))
            ->toMatch('/<span wire:sort:handle class="kanban-icon-btn kanban-handle" aria-hidden="true">/')
            ->and($this->render('<x-strux::kanban.column key="todo" title="To Do">' . $card . '</x-strux::kanban.column>'))
            ->not->toContain('wire:sort:handle')
            ->toContain('wire:sort:item="1"');
    });

    it('stays put with :draggable="false" or without a key', function () {
        $column = fn (string $card) => '<x-strux::kanban.column key="todo" title="To Do" sort="move">' . $card . '</x-strux::kanban.column>';

        expect($this->render($column('<x-strux::kanban.card key="1" title="Rotate" :draggable="false" />')))
            ->toContain('data-kanban-card="1"')
            ->not->toContain('wire:sort:item')
            ->not->toContain('wire:sort:handle')
            ->and($this->render($column('<x-strux::kanban.card title="Rotate" />')))
            ->not->toContain('data-kanban-card')
            ->not->toContain('wire:sort:item')
            ->not->toContain('wire:sort:handle');
    });

    it('opens its menu from a labelled trigger with a stable id, outside the drag', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::kanban.card key="TC 201" title="Rotate the token">
                <x-slot:menu><x-strux::dropdown.item as="button">Move to Done</x-strux::dropdown.item></x-slot:menu>
            </x-strux::kanban.card>
        BLADE);

        expect($html)
            ->toMatch('/<div wire:sort:ignore>\s*<div\s+x-data="struxDropdown"/')
            ->toMatch('/<button type="button"\s+id="kanban-card-tc-201-menu"\s+data-dropdown-trigger class="kanban-icon-btn"\s+aria-haspopup="menu" aria-expanded="false" aria-label="Actions for Rotate the token">/')
            ->toContain('aria-labelledby="kanban-card-tc-201-menu"')
            ->toContain('Move to Done');
    });

    it('labels a keyless card menu by its own trigger only', function () {
        expect($this->render('<x-strux::kanban.card title="Rotate"><x-slot:menu><x-strux::dropdown.item>Edit</x-strux::dropdown.item></x-slot:menu></x-strux::kanban.card>'))
            ->toMatch('/<button type="button"\s+data-dropdown-trigger class="kanban-icon-btn"/')
            ->toContain('aria-label="Actions for Rotate"');
    });

    it('shows the status icon and the meta line', function () {
        expect($this->render('<x-strux::kanban.card title="Salesforce" icon="phosphor-hourglass" tone="warning" meta="REQ-1842 · Dana Ruiz" />'))
            ->toMatch('/<svg aria-hidden="true" class="[^"]*text-amber-700[^"]*"/')
            ->toMatch('/<p class="[^"]*text-subtle[^"]*">REQ-1842 · Dana Ruiz<\/p>/');
    });

    it('puts the lead slot in place of the icon', function () {
        expect($this->render('<x-strux::kanban.card title="Jeff Martin" icon="phosphor-hourglass"><x-slot:lead><span>JM</span></x-slot:lead></x-strux::kanban.card>'))
            ->toMatch('/<div class="shrink-0"><span>JM<\/span><\/div>/')
            ->not->toContain('<svg');
    });

    it('renders the body, the footer and the actions, in that order', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::kanban.card key="1" title="Rotate">
                <p>Body</p>
                <x-slot:footer><span>Footer</span></x-slot:footer>
                <x-slot:actions><x-strux::button size="sm" text="Keep" /></x-slot:actions>
            </x-strux::kanban.card>
        BLADE);

        expect($html)
            ->toMatch('/<div class="min-w-0"><p>Body<\/p><\/div>/')
            ->toMatch('/<div class="flex flex-wrap items-center gap-x-3 gap-y-2"><span>Footer<\/span><\/div>/')
            ->toMatch('/<div wire:sort:ignore class="[^"]*\[&_\.btn\]:h-8![^"]*">\s*<button/')
            ->and(strpos($html, 'Body'))->toBeLessThan(strpos($html, 'Footer'))
            ->and(strpos($html, 'Footer'))->toBeLessThan(strpos($html, 'Keep'));
    });

    it('draws a hairline above the footer when divided', function () {
        expect($this->render('<x-strux::kanban.card title="Rotate" divided><x-slot:footer>Footer</x-slot:footer></x-strux::kanban.card>'))
            ->toMatch('/<div class="[^"]*border-t border-subtle[^"]*">Footer<\/div>/');
    });

    it('needs no stacking for its menus and tooltips, which open in the top layer', function () {
        expect($this->render('<x-strux::kanban.card title="Rotate" />'))
            ->not->toContain('hs-dropdown')
            ->not->toContain('hs-tooltip');
    });

    it('titles cards one level under the columns', function () {
        expect($this->render('<x-strux::kanban level="3"><x-strux::kanban.column key="todo" title="To Do"><x-strux::kanban.card title="Rotate" /></x-strux::kanban.column></x-strux::kanban>'))
            ->toMatch('/<h4 class="[^"]*">\s*Rotate/')
            ->and($this->render('<x-strux::kanban level="9"><x-strux::kanban.column key="todo" title="To Do"><x-strux::kanban.card title="Rotate" /></x-strux::kanban.column></x-strux::kanban>'))
            ->toMatch('/<h3 class="[^"]*">\s*Rotate/');
    });

    it('merges attributes onto the root', function () {
        expect($this->render('<x-strux::kanban.card key="1" title="Rotate" wire:key="card-1" class="opacity-60" />'))
            ->toMatch('/^<li[^>]*class="kanban-card [^"]*opacity-60" wire:key="card-1">/');
    });

    it('renders its docblock examples', function () {
        $examples = kanbanDocExamples('kanban/card');

        expect($examples)->toHaveCount(3);
        foreach ($examples as $example) {
            expect($this->render($example))->toContain('class="kanban-card ');
        }
    });
});

describe('kanban.priority', function () {
    it('names the level for screen readers and lights its bars', function (string $level, string $name, int $lit) {
        $html = $this->render('<x-strux::kanban.priority :level="$level" />', ['level' => $level]);

        expect($html)
            ->toContain('<span class="sr-only">Priority: ' . $name . '</span>')
            ->toMatch('/<span class="inline-flex h-3 items-end gap-0\.5" aria-hidden="true">/')
            ->and(substr_count($html, 'bg-current'))->toBe($lit)
            ->and(substr_count($html, 'bg-(--border-strong)'))->toBe(3 - $lit);
    })->with([
        'urgent' => ['urgent', 'Urgent', 3],
        'high' => ['high', 'High', 3],
        'normal' => ['normal', 'Normal', 2],
        'low' => ['low', 'Low', 1],
        'none' => ['none', 'No priority', 0],
        'unknown' => ['critical', 'Normal', 2],
    ]);

    it('is normal by default, and red only when urgent', function () {
        expect($this->render('<x-strux::kanban.priority />'))
            ->toContain('Priority: Normal')
            ->not->toContain('text-red-700')
            ->and($this->render('<x-strux::kanban.priority level="urgent" />'))
            ->toMatch('/^<span class="[^"]*text-red-700/');
    });

    it('shows the name with label', function () {
        expect($this->render('<x-strux::kanban.priority level="high" label />'))
            ->toContain('<span>High</span>')
            ->not->toContain('sr-only');
    });

    it('renders its docblock examples', function () {
        $examples = kanbanDocExamples('kanban/priority');

        expect($examples)->toHaveCount(1)
            ->and($this->render($examples[0]))->toContain('Priority: High')->toContain('<span>Urgent</span>');
    });
});

describe('kanban.date', function () {
    it('shows the day in mono with the full UTC time in a tooltip', function () {
        $html = $this->render('<x-strux::kanban.date at="2026-10-20 14:05" />');

        expect($html)
            ->toMatch('/<time datetime="2026-10-20T14:05Z" class="font-mono">2026-10-20<\/time>/')
            ->toMatch('/role="tooltip"[^>]*>\s*2026-10-20 14:05 UTC\s*</')
            ->toMatch('/x-data="struxTooltip"[^>]*class="inline-block relative"/')
            ->not->toContain('sr-only');
    });

    it('converts to UTC', function () {
        expect($this->render('<x-strux::kanban.date :at="$at" />', ['at' => new DateTimeImmutable('2026-10-20 23:30', new DateTimeZone('America/Chicago'))]))
            ->toContain('datetime="2026-10-21T04:30Z"')
            ->toContain('>2026-10-21</time>')
            ->and($this->render('<x-strux::kanban.date at="2026-10-20T23:30:00-05:00" />'))
            ->toContain('2026-10-21 04:30 UTC');
    });

    it('works out a due date: overdue, due today, or due later', function () {
        $today = gmdate('Y-m-d');

        expect($this->render('<x-strux::kanban.date at="2020-01-02" due />'))
            ->toContain('Overdue · due 2020-01-02 00:00 UTC')
            ->toContain('<span class="sr-only">, overdue</span>')
            ->toMatch('/<span class="[^"]*text-red-700[^"]*">/')
            ->and($this->render('<x-strux::kanban.date :at="$at" due />', ['at' => $today . ' 09:00']))
            ->toContain('Due today · ' . $today . ' 09:00 UTC')
            ->toContain('<span class="sr-only">, due today</span>')
            ->toMatch('/<span class="[^"]*text-amber-700[^"]*">/')
            ->and($this->render('<x-strux::kanban.date at="2099-01-02" due />'))
            ->toContain('Due 2099-01-02 00:00 UTC')
            ->not->toContain('sr-only');
    });

    it('takes a state you set, and leaves dates that are not due alone', function () {
        expect($this->render('<x-strux::kanban.date at="2099-01-02" due state="today" />'))
            ->toContain('Due today · 2099-01-02')
            ->and($this->render('<x-strux::kanban.date at="2020-01-02" />'))
            ->not->toContain('Overdue')
            ->toMatch('/role="tooltip"[^>]*>\s*2020-01-02 00:00 UTC/');
    });

    it('starts the tooltip with a hint', function () {
        expect($this->render('<x-strux::kanban.date at="2026-10-01 08:00" hint="Started" />'))
            ->toMatch('/role="tooltip"[^>]*>\s*Started 2026-10-01 08:00 UTC/');
    });

    it('merges attributes onto the date', function () {
        expect($this->render('<x-strux::kanban.date at="2026-10-20" class="ms-auto" />'))
            ->toMatch('/<span class="inline-flex[^"]*ms-auto">/');
    });

    it('renders its docblock examples', function () {
        $examples = kanbanDocExamples('kanban/date');

        expect($examples)->toHaveCount(1)
            ->and(substr_count($this->render($examples[0], kanbanExampleData()), '<time '))->toBe(2);
    });
});

describe('kanban.assignees', function () {
    $people = [
        ['name' => 'Dana Ruiz', 'initials' => 'DR'],
        ['name' => 'Jeff Martin', 'initials' => 'JM', 'src' => '/img/jeff.jpg'],
        ['name' => 'Ana Lee', 'initials' => 'AL'],
        ['name' => 'Sam Ito', 'initials' => 'SI'],
        ['name' => 'Kim Park', 'initials' => 'KP'],
    ];

    it('is one image named for everyone, avatars hidden behind it with their names as titles', function () use ($people) {
        $html = $this->render('<x-strux::kanban.assignees :people="$people" />', ['people' => array_slice($people, 0, 2)]);

        expect($html)
            ->toMatch('/^<span role="img" aria-label="Assigned to Dana Ruiz, Jeff Martin" class="/')
            ->toMatch('/<span class="[^"]*rounded-full ring-2 ring-card" title="Dana Ruiz" aria-hidden="true">/')
            ->toMatch('/>\s*DR\s*<\/span>/')
            ->toContain('<img class="size-6 rounded-full object-cover" src="/img/jeff.jpg" alt="" />')
            ->not->toContain('+');
    });

    it('shows max avatars and a +N pill past one more than max, and names everyone', function () use ($people) {
        $html = $this->render('<x-strux::kanban.assignees :people="$people" />', ['people' => $people]);

        expect($html)
            ->toContain('aria-label="Assigned to Dana Ruiz, Jeff Martin, Ana Lee, Sam Ito, Kim Park"')
            ->toMatch('/<span aria-hidden="true" class="[^"]*">\+2<\/span>/')
            ->and(substr_count($html, ' title="'))->toBe(3);
    });

    it('shows a fourth avatar rather than "+1"', function () use ($people) {
        $html = $this->render('<x-strux::kanban.assignees :people="$people" />', ['people' => array_slice($people, 0, 4)]);

        expect(substr_count($html, ' title="'))->toBe(4)
            ->and($html)->not->toContain('+1');
    });

    it('takes a max and a ring', function () use ($people) {
        $html = $this->render('<x-strux::kanban.assignees :people="$people" :max="1" ring="ring-sidebar" />', ['people' => $people]);

        expect(substr_count($html, ' title="'))->toBe(1)
            ->and($html)->toContain('>+4</span>')
            ->toContain('ring-2 ring-sidebar')
            ->not->toContain('ring-card');
    });

    it('renders nothing for nobody', function () {
        expect(trim($this->render('<x-strux::kanban.assignees />')))->toBe('');
    });

    it('renders its docblock examples', function () {
        $examples = kanbanDocExamples('kanban/assignees');

        expect($examples)->toHaveCount(1)
            ->and(substr_count($this->render($examples[0], kanbanExampleData()), 'role="img"'))->toBe(2);
    });
});

describe('kanban.chip', function () {
    it('wraps its content in an outlined chip with an optional icon', function () {
        expect($this->render('<x-strux::kanban.chip>Dana Ruiz +2</x-strux::kanban.chip>'))
            ->toMatch('/^<span class="[^"]*h-7[^"]*border border-base[^"]*text-default">\s*Dana Ruiz \+2\s*<\/span>$/')
            ->and($this->render('<x-strux::kanban.chip icon="phosphor-user">Dana Ruiz</x-strux::kanban.chip>'))
            ->toMatch('/<svg aria-hidden="true" class="size-3\.5 shrink-0"/');
    });

    it('colours the text by tone', function (string $tone, string $ink) {
        expect($this->render('<x-strux::kanban.chip :tone="$tone">Overdue</x-strux::kanban.chip>', ['tone' => $tone]))
            ->toContain($ink);
    })->with([
        ['danger', 'text-red-700'],
        ['warning', 'text-amber-700'],
        ['success', 'text-emerald-700'],
        ['info', 'text-sky-700'],
        ['primary', 'text-primary-700'],
        ['neutral', 'text-default'],
    ]);

    it('renders its docblock examples', function () {
        $examples = kanbanDocExamples('kanban/chip');

        expect($examples)->toHaveCount(1)
            ->and($this->render($examples[0]))->toContain('Overdue')->toContain('<time ');
    });
});

describe('kanban.fields and kanban.field', function () {
    it('renders a description list of label and value rows', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::kanban.fields class="mt-1">
                <x-strux::kanban.field label="Role" icon="phosphor-shield" value="Okta Admin" />
                <x-strux::kanban.field label="Last Used" value="2026-07-02" mono />
            </x-strux::kanban.fields>
        BLADE);

        expect($html)
            ->toMatch('/^<dl class="[^"]*mt-1">/')
            ->toMatch('/<div class="[^"]*">\s*<dt class="[^"]*text-subtle[^"]*">\s*<svg aria-hidden="true"[^>]*>.*?<\/svg>\s*Role\s*<\/dt>\s*<dd class="[^"]*">Okta Admin<\/dd>\s*<\/div>/s')
            ->toMatch('/<dt class="[^"]*">\s*Last Used\s*<\/dt>\s*<dd class="[^"]*font-mono">2026-07-02<\/dd>/');
    });

    it('takes the value from the slot, and merges attributes onto the value', function () {
        expect($this->render('<x-strux::kanban.field label="Owner" value="ignored" id="owner"><b>Dana Ruiz</b></x-strux::kanban.field>'))
            ->toMatch('/<dd class="[^"]*" id="owner"><b>Dana Ruiz<\/b><\/dd>/')
            ->not->toContain('ignored');
    });

    it('renders their docblock examples', function () {
        expect(kanbanDocExamples('kanban/fields'))->toHaveCount(1)
            ->and($this->render(kanbanDocExamples('kanban/fields')[0]))->toContain('<dt ')
            ->and(kanbanDocExamples('kanban/field'))->toHaveCount(1)
            ->and(substr_count($this->render('<dl>' . kanbanDocExamples('kanban/field')[0] . '</dl>'), '<dd '))->toBe(3);
    });
});

describe('kanban.filter', function () {
    it('is a button named by its label', function () {
        expect($this->render('<x-strux::kanban.filter label="Assignee" />'))
            ->toMatch('/^<button class="[^"]*" type="button">/')
            ->toContain('<span>Assignee</span>')
            ->and(substr_count($this->render('<x-strux::kanban.filter label="Assignee" />'), '<svg'))->toBe(1);
    });

    it('shows the chosen value after the label', function () {
        expect($this->render('<x-strux::kanban.filter label="Priority" value="High" icon="phosphor-flag" />'))
            ->toMatch('/<span class="[^"]*">Priority:<\/span>\s*<span class="font-medium">High<\/span>/')
            ->and(substr_count($this->render('<x-strux::kanban.filter label="Priority" icon="phosphor-flag" />'), '<svg'))->toBe(2);
    });

    it('drops the caret, and merges attributes onto the button', function () {
        expect($this->render('<x-strux::kanban.filter label="Group" :caret="false" class="ms-1" data-dropdown-trigger aria-haspopup="menu" aria-expanded="false" type="submit" />'))
            ->toMatch('/^<button class="[^"]*ms-1" type="submit" data-dropdown-trigger="data-dropdown-trigger" aria-haspopup="menu" aria-expanded="false">/')
            ->not->toContain('type="button"')
            ->not->toContain('<svg');
    });

    it('renders its docblock examples', function () {
        $examples = kanbanDocExamples('kanban/filter');

        expect($examples)->toHaveCount(2);
        foreach ($examples as $example) {
            expect($this->render($example))->toContain('type="button"');
        }
    });
});

describe('kanban.progress', function () {
    it('shows done of total and the percentage over a named step bar', function () {
        $html = $this->render('<x-strux::kanban.progress :done="2" :total="5" />');

        expect($html)
            ->toMatch('/2\/5\s*<\/span>/')
            ->toContain('>40% complete</span>')
            ->toMatch('/role="progressbar"\s+aria-valuenow="2"\s+aria-valuemin="0"\s+aria-valuemax="5"\s+aria-label="2 of 5 done"/');
    });

    it('takes a label in place of the percentage', function () {
        expect($this->render('<x-strux::kanban.progress :done="3" :total="4" label="1 account left" />'))
            ->toContain('>1 account left</span>')
            ->not->toContain('% complete');
    });

    it('uses a continuous bar past 12 steps, and for nothing to do', function () {
        expect($this->render('<x-strux::kanban.progress :done="31" :total="40" />'))
            ->toMatch('/role="progressbar"\s+aria-valuenow="78"\s+aria-valuemin="0"\s+aria-valuemax="100"/')
            ->toContain('aria-label="31 of 40 done"')
            ->and($this->render('<x-strux::kanban.progress :done="0" :total="0" />'))
            ->toContain('>0% complete</span>')
            ->toContain('aria-label="0 of 0 done"');
    });

    it('holds done between zero and total', function () {
        expect($this->render('<x-strux::kanban.progress :done="9" :total="5" />'))->toMatch('/5\/5\s*<\/span>/')->toContain('100% complete')
            ->and($this->render('<x-strux::kanban.progress :done="-2" :total="5" />'))->toMatch('/0\/5\s*<\/span>/');
    });

    it('merges attributes onto the panel', function () {
        expect($this->render('<x-strux::kanban.progress :done="1" :total="2" id="run-7" />'))
            ->toMatch('/^<div class="[^"]*" id="run-7">/');
    });

    it('renders its docblock examples', function () {
        $examples = kanbanDocExamples('kanban/progress');

        expect($examples)->toHaveCount(1)
            ->and(substr_count($this->render($examples[0]), 'role="progressbar"'))->toBe(2);
    });
});

describe('kanban.search', function () {
    it('is a search field named by its placeholder', function () {
        expect($this->render('<x-strux::kanban.search />'))
            ->toMatch('/<input type="search" name="search" placeholder="Search cards"\s+class="[^"]*focus:ring-control[^"]*" aria-label="Search cards" \/>/')
            ->toMatch('/<svg aria-hidden="true" class="pointer-events-none/');
    });

    it('merges attributes onto the input, an aria-label included', function () {
        expect($this->render('<x-strux::kanban.search name="q" placeholder="Search requests" wire:model.live="search" aria-label="Search access requests" class="w-72" />'))
            ->toMatch('/<input type="search" name="q" placeholder="Search requests"\s+class="[^"]*w-72" aria-label="Search access requests" wire:model\.live="search" \/>/')
            ->and(substr_count($this->render('<x-strux::kanban.search aria-label="Find" />'), 'aria-label='))->toBe(1);
    });

    it('renders its docblock examples', function () {
        $examples = kanbanDocExamples('kanban/search');

        expect($examples)->toHaveCount(1)
            ->and(substr_count($this->render($examples[0]), '<input type="search"'))->toBe(2);
    });
});

describe('kanban.toolbar', function () {
    it('puts the slot at the start and the end slot at the end', function () {
        $html = $this->render('<x-strux::kanban.toolbar class="mb-2"><span>Start</span><x-slot:end><span>End</span></x-slot:end></x-strux::kanban.toolbar>');

        expect($html)
            ->toMatch('/^<div class="[^"]*mb-2">\s*<div class="[^"]*">\s*<span>Start<\/span>\s*<\/div>\s*<div class="[^"]*">\s*<span>End<\/span>\s*<\/div>\s*<\/div>$/');
    });

    it('leaves the end out when it is not given', function () {
        expect(substr_count($this->render('<x-strux::kanban.toolbar><span>Start</span></x-strux::kanban.toolbar>'), '<div'))->toBe(2);
    });

    it('renders its docblock examples', function () {
        $examples = kanbanDocExamples('kanban/toolbar');

        expect($examples)->toHaveCount(1)
            ->and($this->render($examples[0]))->toContain('aria-current="page"')->toContain('type="search"');
    });
});

describe('kanban.view-switch', function () {
    it('is a navigation named Views by default', function () {
        expect($this->render('<x-strux::kanban.view-switch />'))->toMatch('/^<nav aria-label="Views" class="/')
            ->and($this->render('<x-strux::kanban.view-switch label="Request Views" id="views" />'))
            ->toMatch('/^<nav aria-label="Request Views" class="[^"]*" id="views">/');
    });

    it('links to each view and marks the current one', function () {
        expect($this->render('<x-strux::kanban.view-switch-item href="/requests" icon="phosphor-list">List</x-strux::kanban.view-switch-item>'))
            ->toMatch('/^<a\s+href="\/requests"\s+class="[^"]*text-subtle[^"]*">\s*<svg aria-hidden="true"[^>]*>.*<\/svg>\s*List\s*<\/a>$/s')
            ->not->toContain('aria-current')
            ->and($this->render('<x-strux::kanban.view-switch-item active>Board</x-strux::kanban.view-switch-item>'))
            ->toMatch('/^<a\s+href="#"\s+aria-current="page"\s+class="[^"]*bg-primary\/10[^"]*">/');
    });

    it('renders a button for a Livewire switch, with attributes', function () {
        expect($this->render('<x-strux::kanban.view-switch-item as="button" wire:click="$set(\'view\', \'list\')">List</x-strux::kanban.view-switch-item>'))
            ->toMatch('/^<button\s+type="button"\s+class="[^"]*" wire:click="\$set\((&#039;|\')view(&#039;|\'), (&#039;|\')list(&#039;|\')\)">/')
            ->not->toContain('href');
    });

    it('renders their docblock examples', function () {
        expect(kanbanDocExamples('kanban/view-switch'))->toHaveCount(1)
            ->and($this->render(kanbanDocExamples('kanban/view-switch')[0]))->toContain('<nav ')
            ->and(kanbanDocExamples('kanban/view-switch-item'))->toHaveCount(1)
            ->and($this->render(kanbanDocExamples('kanban/view-switch-item')[0]))->toContain('aria-current="page"')->toMatch('/<button\s+type="button"/');
    });
});

describe('kanban.hidden and kanban.hidden-item', function () {
    it('lists hidden columns in a named region with a heading', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::kanban.hidden>
                <x-strux::kanban.hidden-item title="Cancelled" :count="14" action="show('cancelled')" />
            </x-strux::kanban.hidden>
        BLADE);

        expect($html)
            ->toMatch('/^<section aria-label="Hidden columns" class="[^"]*@max-\[48rem\]\/kanban:hidden">/')
            ->toMatch('/<h2 class="[^"]*">\s*<svg aria-hidden="true"[^>]*>.*?<\/svg>\s*Hidden\s*<\/h2>/s')
            ->toMatch('/<ul class="[^"]*">\s*<li>\s*<button\s+wire:click="show\(&#039;cancelled&#039;\)"\s+class="[^"]*" type="button">/')
            ->toMatch('/Cancelled<\/span>\s*<span class="[^"]*">14<\/span>/')
            ->toContain('<span class="sr-only">(hidden, show column)</span>');
    });

    it('takes a title, follows the board level, and merges attributes', function () {
        expect($this->render('<x-strux::kanban level="3"><x-strux::kanban.hidden title="Archived" id="archived" /></x-strux::kanban>'))
            ->toMatch('/<section aria-label="Archived columns" class="[^"]*" id="archived">/')
            ->toMatch('/<h3 class="[^"]*">.*Archived\s*<\/h3>/s');
    });

    it('renders an item without an action or count, attributes on its button', function () {
        expect($this->render('<x-strux::kanban.hidden-item title="Cancelled" wire:key="hidden-cancelled" />'))
            ->toMatch('/<button\s+class="[^"]*" type="button" wire:key="hidden-cancelled">/')
            ->not->toContain('wire:click')
            ->not->toMatch('/tabular-nums">/');
    });

    it('renders their docblock examples', function () {
        expect(kanbanDocExamples('kanban/hidden'))->toHaveCount(1)
            ->and($this->render(kanbanDocExamples('kanban/hidden')[0]))->toContain('Cancelled')
            ->and(kanbanDocExamples('kanban/hidden-item'))->toHaveCount(1)
            ->and($this->render(kanbanDocExamples('kanban/hidden-item')[0]))->toStartWith('<li>');
    });
});

describe('kanban.lane', function () {
    it('is a named region with a collapse button, a heading and its columns', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::kanban lanes>
                <x-strux::kanban.lane title="Dana Ruiz" initials="DR" :count="6" toggle="toggleLane('dana')">
                    <x-strux::kanban.column key="todo" title="To Do" />
                </x-strux::kanban.lane>
            </x-strux::kanban>
        BLADE);

        expect($html)
            ->toMatch('/<section aria-label="Dana Ruiz" class="[^"]*">/')
            ->toMatch('/<button type="button" class="kanban-icon-btn" aria-expanded="true"\s+aria-label="Collapse Dana Ruiz"\s+wire:click="toggleLane\(&#039;dana&#039;\)"\s*>/')
            ->toMatch('/<h2 class="[^"]*">Dana Ruiz<\/h2>/')
            ->toMatch('/>\s*DR\s*<\/span>/')
            ->toContain('>6</span>')
            ->toContain('data-kanban-column="todo"');
    });

    it('shows the header only when collapsed', function () {
        $html = $this->render('<x-strux::kanban.lane title="Unassigned" icon="phosphor-user-circle-dashed" collapsed><x-strux::kanban.column key="todo" title="To Do" /></x-strux::kanban.lane>');

        expect($html)
            ->toMatch('/aria-expanded="false"\s+aria-label="Expand Unassigned"/')
            ->not->toContain('data-kanban-column')
            ->not->toContain('wire:click');
    });

    it('follows the board level, and merges attributes', function () {
        expect($this->render('<x-strux::kanban lanes level="3"><x-strux::kanban.lane title="Ops" wire:key="lane-ops" /></x-strux::kanban>'))
            ->toMatch('/<section aria-label="Ops" class="[^"]*" wire:key="lane-ops">/')
            ->toMatch('/<h3 class="[^"]*">Ops<\/h3>/');
    });

    it('renders its docblock examples', function () {
        $examples = kanbanDocExamples('kanban/lane');

        expect($examples)->toHaveCount(2);
        foreach ($examples as $example) {
            expect($this->render($example))->toContain('aria-expanded=');
        }
    });
});
