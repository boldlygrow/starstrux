<?php

namespace BoldlyGrow\Starstrux\Flow;

use RuntimeException;

/**
 * A graph above the drawing limits (`ui.flow.max_nodes`, 300, and `ui.flow.max_edges`, 600). `<x-strux::flow>` catches
 * it and shows a "Too Large to Draw" notice with the full List view, so callers only see it when they lay a graph out
 * themselves. Collapse above the limits instead, for example with a `more` node that links to the full table.
 */
class FlowGraphTooLarge extends RuntimeException
{
    public function __construct(public readonly int $nodes, public readonly int $edges, public readonly int $maxNodes, public readonly int $maxEdges)
    {
        parent::__construct("A flow graph can draw at most {$maxNodes} nodes and {$maxEdges} edges; this one has {$nodes} nodes and {$edges} edges.");
    }
}
