{{--
    <x-strux::flow.canvas> — Internal: the explore and edit modes' canvas parts for <x-strux::flow>: the config, the
    canvas template the `struxFlow` component clones once AlpineFlow has loaded, one node template per variant the graph
    uses, and the zoom controls. Every expression here is dot access only, for the CSP-safe Alpine build.

    Props
        flow        BoldlyGrow\Starstrux\Flow\FlowPresenter                                      required
        config      array — FlowPresenter::canvasConfig()                                 required
--}}
@props([
    'flow',
    'config',
])

@php
    $edit = ($config['mode'] ?? null) === 'edit';
@endphp

<script type="application/json" data-flow-config>@json($config)</script>

{{-- The canvas, cloned into the frame by struxFlow. Marked data-flow-template, not data-flow-canvas: AlpineFlow's
     $flow magic looks up the closest [data-flow-canvas]. --}}
<template data-flow-template>
    <div x-data="flowCanvas($struxFlowConfig)" class="flow-container strux-flow-canvas" aria-describedby="{{ $flow->domId('keys') }}">
        <div x-flow-viewport>
            <template x-for="node in nodes" :key="node.id">
                <div x-flow-node="node"></div>
            </template>
        </div>
    </div>
</template>

@foreach ($flow->variants() as $variant)
    <template id="{{ $flow->domId('node-' . $variant) }}">
        @switch($variant)
            @case('junction')
                <div class="strux-flow-cbody" x-bind:title="node.data.title">
                    <span class="strux-flow-clabel" x-text="node.data.label"></span>
                </div>
                @break
            @case('more')
                <div class="strux-flow-cbody" x-bind:title="node.data.title">
                    <span class="strux-flow-clabel" x-text="node.data.label"></span>
                </div>
                @break
            @default
                <div class="strux-flow-cbody" x-bind:title="node.data.title">
                    <div class="strux-flow-cline">
                        <svg class="strux-flow-cicon" aria-hidden="true" focusable="false" x-show="node.data.iconRef"><use x-bind:href="node.data.iconRef"></use></svg>
                        <span class="strux-flow-clabel" x-text="node.data.label"></span>
                        @if ($variant === 'chip')
                            <span class="strux-flow-cbadges">
                                <template x-for="badge in node.data.badges"><span class="strux-flow-cbadge" x-bind:class="badge.toneClass" x-text="badge.text"></span></template>
                            </span>
                        @endif
                        @if ($edit)
                            {{-- Handled by struxFlow (a delegated click), which asks the page's Livewire method --}}
                            <button type="button" class="strux-flow-cremove nodrag" data-flow-remove x-show="node.data.deletable" x-bind:aria-label="node.data.removeLabel" x-bind:title="node.data.removeLabel">
                                <x-icon name="phosphor-x" class="size-3.5" aria-hidden="true" />
                            </button>
                        @endif
                    </div>
                    @if ($variant !== 'chip')
                        <div class="strux-flow-cline strux-flow-cline--second">
                            <span class="strux-flow-csublabel" x-text="node.data.sublabel"></span>
                            <span class="strux-flow-cbadges">
                                <template x-for="badge in node.data.badges"><span class="strux-flow-cbadge" x-bind:class="badge.toneClass" x-text="badge.text"></span></template>
                            </span>
                        </div>
                    @endif
                </div>
        @endswitch
    </template>
@endforeach
