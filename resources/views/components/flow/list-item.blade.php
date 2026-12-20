{{--
    <x-strux::flow.list-item> — Internal: one node's entry in <x-strux::flow.list>: its label (a link when the node has
    one), sublabel, badges, sentence and connections. Edit mode adds the node's menu here (Edit, Move to…, Remove).

    Props
        item          one item of FlowPresenter::listSections()                           required
        connections   Closure turning a list of connections into one line of text        required
        edit          array — edit mode's events → Livewire methods ([] outside it)      []
        lanes         array — lane ID → label, the Move To… targets                       []
        actions       Closure(FlowNode): ?Htmlable — the page's own controls             null
--}}
@props([
    'item',
    'connections',
    'edit' => [],
    'lanes' => [],
    'actions' => null,
])

@php
    $node = $item['node'];
    // IDs are normalized to [A-Za-z0-9_-], so they're safe inside a quoted wire:click argument
    $targets = $node->draggable && isset($edit['node-reparent']) ? array_diff_key($lanes, [$node->id => true, (string) $node->parent => true]) : [];
    $extra = $actions instanceof \Closure ? $actions($node) : null;
@endphp

<div class="flex flex-wrap items-center gap-x-2 gap-y-1">
    @if ($node->href)
        <a href="{{ $node->href }}" @class(['font-medium text-accent underline-offset-2 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control', 'line-through' => $node->struck])>{{ $node->label }}</a>
    @else
        <span @class(['font-medium', 'line-through' => $node->struck])>{{ $node->label }}</span>
    @endif
    @if ($node->sublabel)
        <span class="font-normal text-subtle">{{ $node->sublabel }}</span>
    @endif
    @foreach ($node->badges as $badge)
        <x-strux::badge size="sm" rounded="md" :tone="$badge['tone']">{{ $badge['text'] }}</x-strux::badge>
    @endforeach
    {{ $slot }}
    @if ($targets !== [] || ($node->deletable && isset($edit['node-delete'])) || $extra)
        <span class="ms-auto flex items-center gap-1" data-slot="flow-item-actions">
            @if ($targets !== [])
                <x-strux::dropdown trigger-label="Move To…" align="end" auto-close="inside" menu-class="min-w-48">
                    @foreach ($targets as $laneId => $laneLabel)
                        <x-strux::dropdown.item wire:click="{{ $edit['node-reparent'] }}('{{ $node->id }}', '{{ $node->parent }}', '{{ $laneId }}')">{{ $laneLabel }}</x-strux::dropdown.item>
                    @endforeach
                </x-strux::dropdown>
            @endif
            @if ($node->deletable && isset($edit['node-delete']))
                <x-strux::button size="sm" variant="ghost" text="Remove" :aria-label="'Remove ' . $node->label" wire:click="{{ $edit['node-delete'] }}('{{ $node->id }}')" />
            @endif
            {{ $extra }}
        </span>
    @endif
</div>
@if ($node->meta)
    <p class="m-0 font-normal text-subtle">{{ $node->meta }}</p>
@endif
@if ($item['leadsTo'] !== [])
    <p class="m-0 font-normal text-subtle"><span class="font-normal text-default">Leads to:</span> {{ $connections($item['leadsTo']) }}</p>
@endif
@if ($item['comesFrom'] !== [])
    <p class="m-0 font-normal text-subtle"><span class="font-normal text-default">Comes from:</span> {{ $connections($item['comesFrom']) }}</p>
@endif
