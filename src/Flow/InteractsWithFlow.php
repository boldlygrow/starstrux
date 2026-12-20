<?php

namespace BoldlyGrow\Starstrux\Flow;

/**
 * For a Livewire component that hosts an edit-mode `<x-strux::flow>`: send the canvas a new graph, focus a node, or fit
 * the view, through the `flow:*` events AlpineFlow's canvas listens for when it finds `$wire`.
 *
 * A graph that changes shape re-renders whole (the figure is keyed by the graph's hash), so these are for the cases a
 * re-render doesn't cover: a refused move snaps back with `flowReplace()` of the unchanged graph, and a new block can
 * be brought into view with `flowFocus()`. Whatever is sent is built by the same {@see FlowPresenter} as the first
 * render, so it gets the same sanitizing. One diagram per component: the events reach every canvas in it.
 */
trait InteractsWithFlow
{
    /**
     * Replace the canvas's nodes and edges with the graph's, laid out afresh
     *
     * @param  array<string, string>  $wireEvents
     */
    protected function flowReplace(FlowGraph $graph, string $mode = 'edit', array $wireEvents = []): void
    {
        $config = FlowPresenter::make($graph, 'flow')->canvasConfig($mode, '', $wireEvents);
        $this->dispatch('flow:fromObject', data: ['nodes' => $config['nodes'] ?? [], 'edges' => $config['edges'] ?? []]);
    }

    /** Pan and zoom to a node */
    protected function flowFocus(string $nodeId): void
    {
        $this->dispatch('flow:focusNode', id: FlowGraph::normalizeId($nodeId));
    }

    /** Fit the whole diagram in its frame */
    protected function flowFitView(): void
    {
        $this->dispatch('flow:fitView');
    }
}
