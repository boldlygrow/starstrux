<?php

use Illuminate\Support\HtmlString;
use Livewire\Component;
use Livewire\Livewire;
use BoldlyGrow\Starstrux\Flow\FlowGraph;
use BoldlyGrow\Starstrux\Flow\FlowGraphTooLarge;
use BoldlyGrow\Starstrux\Flow\FlowPresenter;
use BoldlyGrow\Starstrux\Flow\InteractsWithFlow;
use BoldlyGrow\Starstrux\Flow\InvalidFlowGraph;
use BoldlyGrow\Starstrux\Flow\LayeredLayout;

/*
 * <x-strux::flow>: the graph contract, the layered layout, and the static SVG and List view. The layout is
 * deterministic, so its tests pin exact coordinates; a change to them is a visible change to every diagram.
 */

function rulesetGraph(): FlowGraph
{
    return FlowGraph::make()
        ->column('conditions', 'Conditions')
        ->column('rules', 'Rules')
        ->column('group', 'Group')
        ->node('rule-1', 'Rule 1 · Version 3', ['variant' => 'group', 'column' => 'conditions', 'sublabel' => 'All of These', 'badges' => [['text' => 'Live', 'tone' => 'success']]])
        ->node('c1', 'Department is Engineering', ['variant' => 'chip', 'parent' => 'rule-1', 'icon' => 'phosphor-tag'])
        ->node('c2', 'Country is United States', ['variant' => 'chip', 'parent' => 'rule-1', 'icon' => 'phosphor-tag'])
        ->node('rule-2', 'Rule 2 · Version 1', ['variant' => 'group', 'column' => 'conditions', 'style' => 'dashed', 'badges' => [['text' => 'Draft', 'tone' => 'info']]])
        ->node('c3', 'Jane Cooper', ['variant' => 'chip', 'parent' => 'rule-2', 'icon' => 'phosphor-user'])
        ->node('any', 'Any Rule', ['variant' => 'junction', 'column' => 'rules'])
        ->node('eng', 'eng-all', ['column' => 'group', 'sublabel' => 'Okta Group', 'href' => '/okta/groups/oktgrp_1', 'meta' => 'Okta group eng-all, 214 people granted'])
        ->edge('rule-1', 'any', ['label' => '212 People'])
        ->edge('rule-2', 'any', ['label' => '1 Person', 'style' => 'dashed'])
        ->edge('any', 'eng')
        ->legend('solid', 'Granted by a rule')
        ->legend('dashed', 'Draft');
}

describe('FlowGraph', function () {
    it('builds nodes and edges in the caller\'s order, with normalized IDs', function () {
        $graph = FlowGraph::make()
            ->node('rule:01HQ8', 'Rule 1')
            ->node('group/eng all', 'eng-all')
            ->edge('rule:01HQ8', 'group/eng all');

        expect(array_map(fn ($n) => $n->id, $graph->nodes()))->toBe(['rule-01HQ8', 'group-eng-all'])
            ->and($graph->edges()[0]->id)->toBe('e-rule-01HQ8-group-eng-all')
            ->and($graph->edges()[0]->source)->toBe('rule-01HQ8');
    });

    it('keeps long IDs unique when it shortens them', function () {
        $a = FlowGraph::normalizeId(str_repeat('a', 80) . '1');
        $b = FlowGraph::normalizeId(str_repeat('a', 80) . '2');

        expect(strlen($a))->toBe(64)->and($a)->not->toBe($b)->and($a)->toMatch('/^[A-Za-z0-9_-]+$/');
    });

    it('refuses a duplicate node ID', function () {
        FlowGraph::make()->node('a', 'A')->node('a', 'Again');
    })->throws(InvalidFlowGraph::class, 'Duplicate flow node ID [a]');

    it('refuses an edge to a node that isn\'t there', function () {
        FlowGraph::make()->node('a', 'A')->edge('a', 'b')->validate();
    })->throws(InvalidFlowGraph::class, "points at a node that isn't in the graph [b]");

    it('refuses a group inside a group', function () {
        FlowGraph::make()
            ->node('outer', 'Outer', ['variant' => 'group'])
            ->node('inner', 'Inner', ['variant' => 'group', 'parent' => 'outer'])
            ->validate();
    })->throws(InvalidFlowGraph::class, 'groups nest one level only');

    it('refuses a parent that isn\'t a group', function () {
        FlowGraph::make()->node('a', 'A')->node('b', 'B', ['parent' => 'a'])->validate();
    })->throws(InvalidFlowGraph::class, "has a parent that isn't a group");

    it('refuses unknown variants, styles, options and a node with no label', function (Closure $build) {
        $build();
    })->with([
        'variant' => fn () => FlowGraph::make()->node('a', 'A', ['variant' => 'circle']),
        'node style' => fn () => FlowGraph::make()->node('a', 'A', ['style' => 'wavy']),
        'edge style' => fn () => FlowGraph::make()->node('a', 'A')->node('b', 'B')->edge('a', 'b', ['style' => 'wavy']),
        'option' => fn () => FlowGraph::make()->node('a', 'A', ['labelHtml' => '<b>A</b>']),
        'no label' => fn () => FlowGraph::make()->node('a', '   '),
        'direction' => fn () => FlowGraph::make('rl'),
    ])->throws(InvalidFlowGraph::class);

    it('throws FlowGraphTooLarge above the node and edge limits', function () {
        $graph = FlowGraph::make();
        foreach (range(1, 4) as $i) {
            $graph->node("n{$i}", "Node {$i}");
        }

        expect(fn () => $graph->assertWithinLimits(maxNodes: 3))->toThrow(FlowGraphTooLarge::class)
            ->and(fn () => $graph->assertWithinLimits(maxNodes: 4))->not->toThrow(FlowGraphTooLarge::class);
    });

    it('reads its limits from ui.flow config, 300 nodes and 600 edges by default', function () {
        expect(FlowGraph::maxNodes())->toBe(300)->and(FlowGraph::maxEdges())->toBe(600);
        config(['ui.flow.max_nodes' => 10]);
        expect(FlowGraph::maxNodes())->toBe(10);
    });

    it('round-trips through toArray and fromArray, with the same hash', function () {
        $graph = rulesetGraph();
        $copy = FlowGraph::fromArray($graph->toArray());

        expect($copy->toArray())->toBe($graph->toArray())->and($copy->hash())->toBe($graph->hash());
    });

    it('keeps only same-site links', function (mixed $href, ?string $kept) {
        expect(FlowGraph::safeHref($href))->toBe($kept);
    })->with([
        'path' => ['/policy/rulesets/plcrst_1/flow', '/policy/rulesets/plcrst_1/flow'],
        'fragment' => ['#rules', '#rules'],
        'same origin' => ['http://localhost/okta/groups/1', 'http://localhost/okta/groups/1'],
        'javascript' => ['javascript:alert(1)', null],
        'javascript, mixed case' => ['JaVaScRiPt:alert(1)', null],
        'javascript, split by a tab' => ["java\tscript:alert(1)", null],
        'data' => ['data:text/html,<script>alert(1)</script>', null],
        'protocol relative' => ['//evil.example/x', null],
        'backslash' => ['/\\evil.example/x', null],
        'foreign origin' => ['https://evil.example/x', null],
        'same host, other port' => ['http://localhost:8080/x', null],
        'credentials' => ['http://user:pass@localhost/x', null],
        'relative without a slash' => ['okta/groups', null],
        'not a string' => [['/x'], null],
    ]);
});

describe('LayeredLayout', function () {
    it('lays out a chain left to right at fixed sizes and gaps', function () {
        $layout = LayeredLayout::for(FlowGraph::make()
            ->node('a', 'A')->node('b', 'B')->node('c', 'C')
            ->edge('a', 'b')->edge('b', 'c'));

        expect($layout->nodes['a'])->toBe(['x' => 16, 'y' => 16, 'width' => 240, 'height' => 64, 'layer' => 0])
            ->and($layout->nodes['b'])->toBe(['x' => 352, 'y' => 16, 'width' => 240, 'height' => 64, 'layer' => 1])
            ->and($layout->nodes['c']['x'])->toBe(688)
            ->and($layout->bounds)->toBe(['width' => 944, 'height' => 96])
            ->and($layout->edges['e-a-b']['path'])->toBe('M256 48 L352 48')
            ->and($layout->order)->toBe(['a', 'b', 'c'])
            ->and($layout->reversed)->toBe([]);
    });

    it('puts each fan-in label on its own source\'s stub, and widens the gap to fit the longest', function () {
        $layout = LayeredLayout::for(FlowGraph::make()
            ->node('r1', 'Rule 1', ['variant' => 'group'])->node('r2', 'Rule 2', ['variant' => 'group'])
            ->node('any', 'Any Rule', ['variant' => 'junction'])
            ->edge('r1', 'any', ['label' => '212 People'])
            ->edge('r2', 'any', ['label' => '18 People · +4 Only This Rule']));
        $wide = LayeredLayout::edgeLabelWidth('18 People · +4 Only This Rule');

        expect($layout->edges['e-r1-any']['labelY'])->toBe($layout->nodes['r1']['y'] + 32)
            ->and($layout->edges['e-r2-any']['labelY'])->toBe($layout->nodes['r2']['y'] + 32)
            ->and($layout->edges['e-r1-any']['labelX'])->toBe(256 + 8 + intdiv(LayeredLayout::edgeLabelWidth('212 People'), 2))
            ->and($layout->nodes['any']['x'])->toBe(256 + $wide + 16 + 48);
    });

    it('centres a fan-in on its target and routes each edge with rounded corners', function () {
        $layout = LayeredLayout::for(FlowGraph::make()
            ->node('a', 'A', ['variant' => 'chip'])->node('b', 'B', ['variant' => 'chip'])->node('c', 'C', ['variant' => 'chip'])
            ->node('any', 'Any', ['variant' => 'junction'])
            ->edge('a', 'any')->edge('b', 'any')->edge('c', 'any'));

        // Three 36px chips with 16px gaps stack 140px tall; the junction sits at its middle
        expect($layout->nodes['any']['y'] + 14)->toBe(16 + 70)
            ->and($layout->edges['e-a-any']['path'])->toBe('M216 34 L256 34 Q264 34 264 42 L264 78 Q264 86 272 86 L312 86')
            ->and($layout->edges['e-b-any']['path'])->toBe('M216 86 L312 86')
            // An unlabelled edge still names where a label would go: beside its source
            ->and($layout->edges['e-a-any']['labelX'])->toBe(224);
    });

    it('orders a fan-out to follow what it feeds, by barycenter', function () {
        // x feeds the bottom target and y the top one; the second layer reorders to avoid the crossing
        $layout = LayeredLayout::for(FlowGraph::make()
            ->node('x', 'X')->node('y', 'Y')
            ->node('p', 'P')->node('q', 'Q')
            ->edge('x', 'q')->edge('y', 'p'));

        expect($layout->nodes['q']['y'])->toBeLessThan($layout->nodes['p']['y'])
            ->and($layout->order)->toBe(['x', 'y', 'q', 'p']);
    });

    it('stacks a group\'s children inside it and sizes the group to fit', function () {
        $layout = LayeredLayout::for(rulesetGraph());
        $group = $layout->nodes['rule-1'];

        expect($group['width'])->toBe(240)
            ->and($group['height'])->toBe(48 + 36 + 8 + 36 + 12)
            ->and($layout->nodes['c1'])->toMatchArray(['x' => $group['x'] + 12, 'y' => $group['y'] + 48, 'width' => 200])
            ->and($layout->nodes['c2']['y'])->toBe($group['y'] + 48 + 36 + 8)
            ->and($layout->order)->toBe(['rule-1', 'c1', 'c2', 'rule-2', 'c3', 'any', 'eng'])
            ->and(array_column($layout->layers, 'title'))->toBe(['Conditions', 'Rules', 'Group']);
    });

    it('puts a node in its column, and drops columns with nothing in them', function () {
        $layout = LayeredLayout::for(FlowGraph::make()
            ->column('one', 'One')->column('empty', 'Empty')->column('three', 'Three')
            ->node('late', 'Late', ['column' => 'three'])
            ->node('early', 'Early', ['column' => 'one'])
            ->edge('early', 'late'));

        expect($layout->nodes['early']['layer'])->toBe(0)
            ->and($layout->nodes['late']['layer'])->toBe(1)
            ->and(array_column($layout->layers, 'title'))->toBe(['One', 'Three']);
    });

    it('breaks a cycle, reports the reversed edge, and still points its arrow at the target', function () {
        $layout = LayeredLayout::for(FlowGraph::make()
            ->node('a', 'eng')->node('b', 'eng-all')->node('c', 'everyone')
            ->edge('a', 'b')->edge('b', 'c')->edge('c', 'a', ['label' => 'Nested In']));

        expect($layout->reversed)->toBe(['e-c-a'])
            ->and($layout->nodes['a']['layer'])->toBe(0)
            ->and($layout->nodes['c']['layer'])->toBe(2)
            // The back edge leaves c's trailing side and goes around underneath to a's leading side
            ->and($layout->edges['e-c-a']['path'])->toStartWith('M928 48 L936 48 Q944 48 944 56')
            ->and($layout->edges['e-c-a']['path'])->toEndWith('L16 48');
    });

    it('lays out top to bottom when asked', function () {
        $layout = LayeredLayout::for(FlowGraph::make('tb')
            ->node('org', 'Organization')->node('folder', 'Folder Prod')->node('project', 'Project')
            ->edge('org', 'folder', ['label' => 'Inherited'])->edge('folder', 'project'));

        // The 72px gap widens to 82 to fit the "Inherited" label (18px plus 16) on the stub below Organization
        expect($layout->nodes['org'])->toMatchArray(['x' => 16, 'y' => 16])
            ->and($layout->nodes['folder'])->toMatchArray(['x' => 16, 'y' => 16 + 64 + 82])
            ->and($layout->nodes['project']['y'])->toBe(16 + 2 * (64 + 82) - 10)
            ->and($layout->edges['e-org-folder']['path'])->toBe('M136 80 L136 162')
            ->and($layout->edges['e-org-folder'])->toMatchArray(['labelX' => 136, 'labelY' => 97]);
    });

    it('gives the same layout for the same graph, in this process and another', function () {
        $first = LayeredLayout::for(rulesetGraph())->toArray();
        $second = LayeredLayout::for(rulesetGraph())->toArray();
        expect($first)->toBe($second);

        $script = tempnam(sys_get_temp_dir(), 'flow') . '.php';
        file_put_contents($script, '<?php require ' . var_export(realpath(__DIR__ . '/../vendor/autoload.php'), true) . ';'
            . 'use BoldlyGrow\Starstrux\Flow\FlowGraph; use BoldlyGrow\Starstrux\Flow\LayeredLayout;'
            . '$g = FlowGraph::fromArray(json_decode(' . var_export(json_encode(rulesetGraph()->toArray()), true) . ', true));'
            . 'echo json_encode(LayeredLayout::for($g)->toArray());');
        exec(escapeshellarg(PHP_BINARY ?: 'php') . ' ' . escapeshellarg($script) . ' 2>&1', $out, $code);
        unlink($script);

        expect($code)->toBe(0)->and(json_decode(implode('', $out), true))->toBe(json_decode(json_encode($first), true));
    });

    it('lays out 300 nodes quickly', function () {
        $graph = FlowGraph::make();
        foreach (range(0, 299) as $i) {
            $graph->node("n{$i}", "Node {$i}", ['variant' => 'chip']);
        }
        foreach (range(1, 299) as $i) {
            $graph->edge('n' . intdiv($i - 1, 3), "n{$i}");
            if ($i % 7 === 0) {
                $graph->edge('n' . intdiv($i, 2), "n{$i}");
            }
        }
        $start = hrtime(true);
        LayeredLayout::for($graph);

        expect((hrtime(true) - $start) / 1e6)->toBeLessThan(250);
    });

    it('truncates labels to fit their node, with an ellipsis', function () {
        $layout = LayeredLayout::for(FlowGraph::make()
            ->node('long', 'Department is Engineering and Product Management', ['variant' => 'chip'])
            ->node('short', 'Engineering', ['variant' => 'chip']));

        expect($layout->labels['long']['label'])->toEndWith('…')
            ->and(mb_strlen($layout->labels['long']['label']))->toBeLessThanOrEqual(25)
            ->and($layout->labels['short']['label'])->toBe('Engineering')
            ->and(LayeredLayout::truncate('abcdef', 7.2 * 4, 7.2))->toBe('abc…');
    });
});

describe('<x-strux::flow> static drawing', function () {
    it('draws an image named by its caption, with a title per node and an arrow marker per tone', function () {
        $graph = rulesetGraph()->node('x', 'Unmanaged', ['style' => 'dotted', 'tone' => 'warning'])
            ->edge('x', 'eng', ['style' => 'dotted', 'tone' => 'warning', 'label' => '12 Members No Rule Grants']);
        $html = $this->render('<x-strux::flow :graph="$graph" label="How access to eng-all is decided" id="rs" mode="static" />', ['graph' => $graph]);

        expect($html)
            ->toContain('data-slot="flow"')
            ->toContain('data-flow-mode="static"')
            ->not->toContain('x-data')
            ->not->toContain('<script')
            ->toMatch('/<figcaption id="rs-label"[^>]*>How access to eng-all is decided<\/figcaption>/')
            ->toMatch('/<svg[^>]*role="img"[^>]*aria-labelledby="rs-label"[^>]*aria-describedby="rs-desc"/s')
            ->toContain('<marker id="rs-arrow-neutral"')
            ->toContain('<marker id="rs-arrow-warning"')
            ->toContain('<symbol id="rs-icon-tag"')
            ->toContain('<use href="#rs-icon-tag"')
            ->toContain('<title>eng-all · Okta Group · Okta group eng-all, 214 people granted</title>')
            ->toContain('strux-flow-node--dotted')
            ->toContain('strux-flow-edge--dashed')
            ->toContain('>12 Members No Rule Grants</text>')
            ->toContain('>Conditions</text>');
    });

    it('describes the drawing by its summary first', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::flow :graph="$graph" label="Ruleset" id="rs" mode="static">
                <x-slot:summary>Three rules, 214 people granted.</x-slot:summary>
            </x-strux::flow>
        BLADE, ['graph' => rulesetGraph()]);

        expect($html)->toContain('aria-describedby="rs-summary rs-desc"')
            ->toMatch('/<p id="rs-summary"[^>]*>\s*Three rules, 214 people granted.\s*<\/p>/');
    });

    it('names each line style in the legend, in words', function () {
        $html = $this->render('<x-strux::flow :graph="$graph" label="Ruleset" />', ['graph' => rulesetGraph()]);

        expect($html)->toContain('data-slot="flow-legend"')
            ->toContain('<span class="sr-only">Dashed line: </span>Draft');
    });

    it('lists every node by column, with badges as text and each connection in words', function () {
        $html = $this->render('<x-strux::flow :graph="$graph" label="Ruleset" id="rs" :heading-level="2" />', ['graph' => rulesetGraph()]);
        $list = substr($html, strpos($html, 'data-slot="flow-list"'));

        expect($list)
            ->toMatch('/<h2[^>]*>Conditions<\/h2>.*<h2[^>]*>Rules<\/h2>.*<h2[^>]*>Group<\/h2>/s')
            ->toMatch('/Rule 1 · Version 3.*Live.*Department is Engineering.*Country is United States.*Rule 2 · Version 1/s')
            ->toContain('<a href="/okta/groups/oktgrp_1"')
            ->toContain('Okta group eng-all, 214 people granted')
            ->toMatch('/Leads to:<\/span> Any Rule \(212 People\)/')
            ->toMatch('/Comes from:<\/span> Rule 1 · Version 3 \(212 People\); Rule 2 · Version 1 \(1 Person, Draft\)/');
    });

    it('draws a label as text, never markup, and drops an unsafe link', function () {
        $graph = FlowGraph::make()->node('x', '<img src=x onerror=alert(1)>', ['href' => 'javascript:alert(1)', 'meta' => '<script>alert(1)</script>']);
        $html = $this->render('<x-strux::flow :graph="$graph" label="Unsafe" />', ['graph' => $graph]);

        expect($html)->not->toContain('<img src=x')
            ->not->toContain('<script>alert')
            ->not->toContain('javascript:')
            ->toContain('&lt;img src=x onerror=alert(1)&gt;');
    });

    it('shows the empty slot when the graph has no nodes', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::flow :graph="$graph" label="Ruleset"><x-slot:empty>No Rules Yet.</x-slot:empty></x-strux::flow>
        BLADE, ['graph' => FlowGraph::make()]);

        expect($html)->toContain('data-slot="flow-empty"')->toContain('No Rules Yet.')->not->toContain('<svg');
    });

    it('shows "Too Large to Draw" and the full List above the limits', function () {
        config(['ui.flow.max_nodes' => 5]);
        $graph = FlowGraph::make();
        foreach (range(1, 8) as $i) {
            $graph->node("n{$i}", "Okta App {$i}");
        }
        $html = $this->render('<x-strux::flow :graph="$graph" label="Apps" />', ['graph' => $graph]);

        expect($html)->toContain('Too Large to Draw')
            ->toContain('more than the')
            ->not->toContain('role="img"')
            ->toContain('Okta App 8');
    });

    it('accepts the graph as its array shape', function () {
        $html = $this->render('<x-strux::flow :graph="$graph" label="Ruleset" />', ['graph' => rulesetGraph()->toArray()]);

        expect($html)->toContain('role="img"')->toContain('Department is Engineering');
    });
});

function flowConfig(string $html): array
{
    preg_match('/<script type="application\/json" data-flow-config>(.*?)<\/script>/s', $html, $m);

    return json_decode($m[1] ?? 'null', true) ?? [];
}

describe('<x-strux::flow> explore mode', function () {
    it('is the default, and adds the frame component, the switch, the controls and the canvas template', function () {
        $html = $this->render('<x-strux::flow :graph="$graph" label="Ruleset" id="rs" />', ['graph' => rulesetGraph()]);

        expect($html)
            ->toContain('data-flow-mode="explore"')
            ->toContain('x-data="struxFlow"')
            ->toMatch('/wire:key="rs-[0-9a-f]{16}"/')
            ->toMatch('/data-slot="flow-switch"[^>]*hidden x-bind:hidden="switchHidden"/')
            ->toContain('x-on:click="showGraph"')
            ->toContain('x-bind:aria-pressed="graphPressed"')
            ->toContain('x-show="graphShown"')
            ->toContain('x-show="listShown"')
            ->toContain('x-show="staticShown"')
            ->toMatch('/role="toolbar" aria-label="Diagram Controls"/')
            ->toContain('aria-label="Zoom In"')
            ->toContain('aria-label="Zoom Out"')
            ->toContain('aria-label="Fit View"')
            ->toMatch('/data-flow-canvas-host[^>]*wire:ignore/')
            ->toContain('<template data-flow-template>')
            ->toContain('x-data="flowCanvas($struxFlowConfig)"')
            ->toContain('aria-describedby="rs-keys"')
            ->toContain('Tab moves between items. Enter opens one. Escape leaves the diagram.')
            ->toContain('Switch to the List view to read every item and connection.')
            ->toContain('<script nonce="test-nonce">');
    });

    it('has one node template per variant the graph uses, reading node data by dot access', function () {
        $html = $this->render('<x-strux::flow :graph="$graph" label="Ruleset" id="rs" />', ['graph' => rulesetGraph()]);

        expect($html)
            ->toContain('<template id="rs-node-group">')
            ->toContain('<template id="rs-node-chip">')
            ->toContain('<template id="rs-node-junction">')
            ->toContain('<template id="rs-node-card">')
            ->not->toContain('<template id="rs-node-more">')
            ->toContain('x-text="node.data.label"')
            ->toContain('x-bind:href="node.data.iconRef"')
            ->toContain('x-for="badge in node.data.badges"');
    });

    it('gives the canvas the PHP layout, read-only in explore mode', function () {
        $config = flowConfig($this->render('<x-strux::flow :graph="$graph" label="Ruleset" id="rs" />', ['graph' => rulesetGraph()]));
        $nodes = collect($config['nodes'])->keyBy('id');
        $layout = LayeredLayout::for(rulesetGraph());

        expect($config['mode'])->toBe('explore')
            ->and($config['ariaLabel'])->toBe('Ruleset')
            ->and($config['bounds'])->toBe($layout->bounds)
            ->and($config['fitViewOnInit'])->toBeFalse()
            ->and($config['nodeTypes'])->toMatchArray(['chip' => '#rs-node-chip', 'group' => '#rs-node-group'])
            ->and($config['keyboardShortcuts'])->toMatchArray(['delete' => null, 'copy' => null, 'paste' => null, 'cut' => null, 'undo' => null, 'redo' => null, 'moveNodes' => null])
            ->and($config['nodesConnectable'])->toBeFalse()
            ->and($config['wireEvents'])->toBe([])
            ->and($nodes['rule-1']['position'])->toBe(['x' => $layout->nodes['rule-1']['x'], 'y' => $layout->nodes['rule-1']['y']])
            // A child sits relative to its group
            ->and($nodes['c1']['position'])->toBe(['x' => 12, 'y' => 48])
            ->and($nodes['c1']['parentId'])->toBe('rule-1')
            ->and($nodes['c1']['draggable'])->toBeFalse()
            ->and($nodes['c1']['deletable'])->toBeFalse()
            ->and($nodes['c1']['data']['iconRef'])->toBe('#rs-icon-tag')
            ->and($nodes['eng']['data']['href'])->toBe('/okta/groups/oktgrp_1')
            ->and($nodes['eng']['ariaLabel'])->toBe('eng-all · Okta Group · Okta group eng-all, 214 people granted')
            ->and($nodes['rule-2']['class'])->toBe('strux-flow-cnode strux-flow-cnode--group strux-flow-tone--neutral strux-flow-node--dashed')
            // Labels sit on the source's stub, as in the SVG
            ->and(collect($config['edges'])->firstWhere('id', 'e-rule-2-any'))->toMatchArray([
                'type' => 'smoothstep',
                'labelStart' => '1 Person',
                'labelStartOffset' => 8 + intdiv(LayeredLayout::badgeTextWidth('1 Person'), 2),
                'class' => 'strux-flow-cedge strux-flow-edge--dashed strux-flow-tone--neutral',
                'markerEnd' => ['type' => 'arrowclosed', 'color' => 'var(--strux-flow-edge-neutral)', 'width' => 14, 'height' => 14],
            ])
            ->and(collect($config['edges'])->firstWhere('id', 'e-rule-2-any'))->not->toHaveKey('label');
    });

    it('never passes HTML, styles or caller keys to the canvas, and escapes labels in the JSON', function () {
        $graph = FlowGraph::make()->node('x', '<img src=x onerror=alert(1)>', ['href' => 'javascript:alert(1)']);
        $html = $this->render('<x-strux::flow :graph="$graph" label="Unsafe" id="u" />', ['graph' => $graph]);
        $config = flowConfig($html);
        $keys = array_merge(...array_map('array_keys', $config['nodes']), ...array_map('array_keys', array_column($config['nodes'], 'data')));

        expect($html)->not->toContain('<img src=x')
            ->toContain('\u003Cimg src=x onerror=alert(1)\u003E')
            ->and($keys)->not->toContain('labelHtml')
            ->and($keys)->not->toContain('style')
            ->and($config['nodes'][0])->not->toHaveKey('data.href')
            ->and($config['nodes'][0]['data'])->not->toHaveKey('href');
    });

    it('keeps only allow-listed events mapped to plain method names', function () {
        $html = $this->render('<x-strux::flow :graph="$graph" label="Ruleset" :wire-events="$events" />', ['graph' => rulesetGraph(), 'events' => [
            'node-activate' => 'openNode',
            'node-reparent' => 'moveBlock',
            'node-click' => 'anything',
            'node-delete' => 'alert(1)',
        ]]);

        expect(flowConfig($html)['activate'])->toBe('openNode')
            ->and(flowConfig($html)['wireEvents'])->toBe([])
            ->and(FlowPresenter::wireEvents(['node-delete' => 'alert(1)', 'node-reparent' => 'moveBlock'], 'edit'))->toBe(['node-reparent' => 'moveBlock']);
    });

    it('registers struxFlow and the $struxFlowConfig magic once, in a nonced script', function () {
        $html = $this->render('<x-strux::flow.script />');

        expect($html)->toStartWith('<script nonce="test-nonce">')
            ->toContain("window.Alpine.data('struxFlow'")
            ->toContain("window.Alpine.magic('struxFlowConfig'")
            ->toContain('window.__struxFlow')
            ->toContain('window.struxAlpineFlow')
            ->toContain('window.Alpine.plugin(module.default)')
            ->toContain("document.addEventListener('alpine:init', register)");
    });

    it('loads only on pages that opt in: the diagram brings it, the app layout doesn\'t', function () {
        $layout = (string) file_get_contents(__DIR__ . '/../resources/views/components/layouts/app/index.blade.php');
        $layout = (string) preg_replace('/\{\{--.*?--\}\}/s', '', $layout);

        expect($layout)->toContain('<x-strux::chart.script />')->not->toContain('<x-strux::flow.script />')
            ->and($this->render('<x-strux::flow :graph="$graph" label="Ruleset" />', ['graph' => rulesetGraph()]))
            ->toContain("window.Alpine.data('struxFlow'");
    });

    it('leaves the engine to the app: the starter publishes no package.json', function () {
        expect(file_exists(__DIR__ . '/../resources/stubs/package.json'))->toBeFalse();
    });

    it('stays static, with no script, when there\'s nothing to draw', function () {
        $html = $this->render('<x-strux::flow :graph="$graph" label="Ruleset" />', ['graph' => FlowGraph::make()]);

        expect($html)->not->toContain('x-data')->not->toContain('<script');
    });
});

function editGraph(): FlowGraph
{
    return FlowGraph::make()
        ->node('rule-a', 'Rule 1', ['variant' => 'group'])
        ->node('rule-b', 'Rule 2', ['variant' => 'group'])
        ->node('c1', 'Department is Engineering', ['variant' => 'chip', 'parent' => 'rule-a', 'draggable' => true, 'deletable' => true])
        ->node('c2', 'Country is US', ['variant' => 'chip', 'parent' => 'rule-b'])
        ->node('any', 'Any Rule', ['variant' => 'junction'])
        ->edge('rule-a', 'any')->edge('rule-b', 'any');
}

describe('<x-strux::flow> edit mode', function () {
    $events = ['node-reparent' => 'moveBlock', 'node-delete' => 'removeBlock', 'node-add' => 'addBlock', 'node-activate' => 'openBlock'];

    it('marks movable and removable blocks, and routes every edit through struxFlow to the page\'s methods', function () use ($events) {
        $config = flowConfig($this->render('<x-strux::flow :graph="$graph" label="Builder" id="b" mode="edit" :wire-events="$events" />', ['graph' => editGraph(), 'events' => $events]));
        $nodes = collect($config['nodes'])->keyBy('id');

        expect($config['mode'])->toBe('edit')
            ->and($config['edit'])->toBe(['reparent' => 'moveBlock', 'delete' => 'removeBlock', 'add' => 'addBlock'])
            ->and($config['activate'])->toBe('openBlock')
            ->and($config['wireEvents'])->toBe([])
            ->and($config['keyboardShortcuts'])->toMatchArray(['delete' => null, 'moveNodes' => null])
            ->and($nodes['c1'])->toMatchArray(['draggable' => true, 'deletable' => true])
            ->and($nodes['c1']['data'])->toMatchArray(['deletable' => true, 'removeLabel' => 'Remove Department is Engineering'])
            ->and($nodes['c2'])->toMatchArray(['draggable' => false, 'deletable' => false])
            ->and($nodes['c2']['data'])->not->toHaveKey('deletable');
    });

    it('gives removable nodes a Remove control only in edit mode', function () use ($events) {
        $edit = $this->render('<x-strux::flow :graph="$graph" label="Builder" id="b" mode="edit" :wire-events="$events" />', ['graph' => editGraph(), 'events' => $events]);
        $explore = $this->render('<x-strux::flow :graph="$graph" label="Builder" id="b" />', ['graph' => editGraph()]);

        expect($edit)->toContain('class="strux-flow-cremove nodrag" data-flow-remove')->toContain('x-bind:aria-label="node.data.removeLabel"')
            ->and($explore)->not->toContain('class="strux-flow-cremove');
    });

    it('gives every block in the List a keyboard path: Move To… another lane, and Remove', function () use ($events) {
        $html = $this->render('<x-strux::flow :graph="$graph" label="Builder" id="b" mode="edit" :wire-events="$events" />', ['graph' => editGraph(), 'events' => $events]);
        $list = substr($html, strpos($html, 'data-slot="flow-list"'));

        expect($list)->toContain('Move To…')
            ->toContain('wire:click="moveBlock(\'c1\', \'rule-a\', \'rule-b\')"')
            ->not->toContain("moveBlock('c1', 'rule-a', 'rule-a')")
            ->toContain('wire:click="removeBlock(\'c1\')"')
            ->toContain('aria-label="Remove Department is Engineering"')
            // c2 is neither draggable nor deletable
            ->not->toContain("moveBlock('c2'")
            ->not->toContain("removeBlock('c2')");
    });

    it('adds the page\'s own controls to each List item', function () use ($events) {
        $actions = fn ($node) => $node->variant === 'group' ? new HtmlString('<button type="button">Edit ' . e($node->label) . '</button>') : null;
        $html = $this->render('<x-strux::flow :graph="$graph" label="Builder" mode="edit" :wire-events="$events" :list-actions="$actions" />', ['graph' => editGraph(), 'events' => $events, 'actions' => $actions]);

        expect($html)->toContain('<button type="button">Edit Rule 1</button>')->not->toContain('Edit Department');
    });

    it('keeps the List read-only outside edit mode', function () use ($events) {
        $html = $this->render('<x-strux::flow :graph="$graph" label="Builder" :wire-events="$events" />', ['graph' => editGraph(), 'events' => $events]);

        expect($html)->not->toContain('Move To…')->not->toContain('removeBlock(');
    });
});

describe('<x-strux::flow.palette>', function () {
    it('offers each item by drag and by an Add To… menu that calls the same method', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::flow.palette add="addBlock" :targets="['rule-a' => 'Rule 1', 'rule-b' => 'Rule 2', 'bad id!' => 'Nope']" :sections="[
                'Conditions' => [['key' => 'attribute', 'label' => 'Attribute', 'icon' => 'phosphor-tag']],
                'Gates' => [['key' => 'device', 'label' => 'Require a Device', 'disabled' => 'Available With Access Control']],
                'Rules' => [['key' => 'rule', 'label' => 'Add Rule', 'lane' => false]],
            ]" />
        BLADE);

        expect($html)
            ->toMatch('/<nav data-slot="flow-palette" aria-label="Add to the Diagram"/')
            ->toMatch('/data-flow-item="attribute"[^>]*draggable="true" x-data="struxFlowPaletteItem" x-on:dragstart="start"/s')
            ->toContain('wire:click="addBlock(\'attribute\', \'rule-a\')"')
            ->toContain('wire:click="addBlock(\'attribute\', \'rule-b\')"')
            ->not->toContain('bad id!')
            ->toContain('wire:click="addBlock(\'rule\', null)"')
            ->toContain('Available With Access Control')
            ->not->toMatch('/data-flow-item="device"[^>]*draggable/s')
            ->not->toContain("addBlock('device'");
    });

    it('offers nothing to call when the method name isn\'t a plain identifier', function () {
        $html = $this->render('<x-strux::flow.palette add="alert(1)" :targets="[\'rule-a\' => \'Rule 1\']" :sections="[\'Conditions\' => [[\'key\' => \'attribute\', \'label\' => \'Attribute\']]]" />');

        expect($html)->not->toContain('wire:click')->not->toContain('alert(1)');
    });
});

describe('InteractsWithFlow', function () {
    it('sends the canvas a graph, a node to focus, or a fit, as AlpineFlow\'s flow:* events', function () {
        $component = new class extends Component
        {
            use InteractsWithFlow;

            public function replace(): void
            {
                $this->flowReplace(editGraph());
            }

            public function focus(): void
            {
                $this->flowFocus('rule:a');
            }

            public function fit(): void
            {
                $this->flowFitView();
            }

            public function render(): string
            {
                return '<div></div>';
            }
        };

        Livewire::test($component)
            ->call('replace')
            ->assertDispatched('flow:fromObject', fn (string $name, array $params) => collect($params['data']['nodes'])->pluck('id')->contains('c1')
                && collect($params['data']['nodes'])->every(fn ($node) => ! isset($node['labelHtml']) && ! isset($node['style'])))
            ->call('focus')
            ->assertDispatched('flow:focusNode', id: 'rule-a')
            ->call('fit')
            ->assertDispatched('flow:fitView');
    });
});

describe('the flow views and the strict CSP', function () {
    it('keeps every Alpine and Livewire attribute to expressions the CSP-safe build can parse', function () {
        $files = glob(__DIR__ . '/../resources/views/components/flow/*.blade.php');
        expect($files)->not->toBeEmpty();

        foreach ($files as $file) {
            $source = file_get_contents($file);
            // Strip Blade comments, which document examples rather than render them
            $source = preg_replace('/\{\{--.*?--\}\}/s', '', $source);
            preg_match_all('/\s((?:x-[\w:.-]+|:[\w.-]+|@[\w.-]+))="([^"]*)"/', $source, $attrs, PREG_SET_ORDER);
            foreach ($attrs as [, $name, $value]) {
                if (str_starts_with($name, ':') && ! str_contains($value, '$') && preg_match('/^[\w.]+$/', $value)) {
                    continue;
                }
                if (str_starts_with($name, ':')) {
                    // Blade component props (:graph="$graph") are PHP, not Alpine
                    continue;
                }
                expect($value)->not->toContain('=>', basename($file) . " {$name}")
                    ->not->toContain('`')
                    ->not->toContain('...')
                    ->not->toContain('JSON.')
                    ->not->toContain('Object.')
                    ->not->toMatch('/\w\[/');
            }
            expect($source)->not->toMatch('/\son[a-z]+="/', basename($file) . ' has an inline handler')
                ->not->toContain('x-html');
            preg_match_all('/<script(?![^>]*type="application\/json")[^>]*>/', $source, $scripts);
            foreach ($scripts[0] as $tag) {
                expect($tag)->toContain('@cspNonce');
            }
        }
    });
});

it('has a presenter that the canvas and tests share', function () {
    $flow = FlowPresenter::make(rulesetGraph(), 'rs');

    expect($flow->drawable())->toBeTrue()
        ->and(array_column($flow->svgNodes(), 'id'))->toBe(['rule-1', 'c1', 'c2', 'rule-2', 'c3', 'any', 'eng'])
        ->and($flow->markerTones())->toBe(['neutral'])
        ->and($flow->edgeSentence(rulesetGraph()->edges()[1]))->toBe('Rule 2 · Version 1 leads to Any Rule: 1 Person (Draft)');
});
