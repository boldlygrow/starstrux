{{--
    <x-strux::flow.palette> — What can be added to an edit-mode <x-strux::flow>, in sections. Every item has two paths that
    call the same Livewire method: drag it onto a lane of the diagram (pointer), or pick the lane from its Add To… menu
    (keyboard). Items that don't go in a lane (a new lane itself) have an Add button instead.

        <x-strux::flow.palette
            add="addBlock"
            :targets="['rule-01hq…' => 'Rule 1', 'rule-01hr…' => 'Rule 2']"
            :sections="[
                'Conditions' => [
                    ['key' => 'attribute', 'label' => 'Attribute', 'icon' => 'phosphor-tag'],
                    ['key' => 'manager', 'label' => 'Manager', 'icon' => 'phosphor-tree-view'],
                ],
                'Rules' => [
                    ['key' => 'rule', 'label' => 'Add Rule', 'icon' => 'phosphor-plus', 'lane' => false],
                ],
            ]"
        />

    Props
        sections    array — section title → list of ['key', 'label', 'icon',              []
                    'description', 'lane' (bool, default true: the item goes
                    in a lane), 'disabled' (string reason, shown instead)]
        targets     array — lane ID → label, the Add To… choices. Pass the lanes'         []
                    normalized IDs (FlowGraph::normalizeId()); others are
                    dropped, and with none the menu shows "No Lanes Yet"
        add         string — the Livewire method: add(string $itemKey, ?string $laneId).  required
                    A plain method name, or no control renders. Add calls
                    it with null for the lane
        label       string — names the palette for screen readers                         'Add to the Diagram'

    Notes
        Dragging carries the item's key to the diagram, under the palette's own MIME type, so AlpineFlow's
        drag-from-sidebar never adds a node itself. The diagram works out the lane it was dropped on (or none) and
        calls its `node-add` method, so map `node-add` in the diagram's `wire-events` to the method `add` names. A
        disabled item shows its reason and can't be dragged or added ("Available With Access Control"). Item keys are
        cleaned to letters, digits, `_` and `-`. The items' Alpine component, `struxFlowPaletteItem`, is registered by
        <x-strux::flow.script>.
--}}
@props([
    'sections' => [],
    'targets' => [],
    'add',
    'label' => 'Add to the Diagram',
])

@php
    $add = preg_match('/^[A-Za-z_][A-Za-z0-9_]{0,63}$/', (string) $add) ? (string) $add : null;
    $targets = array_filter((array) $targets, fn ($label, $id) => preg_match('/^[A-Za-z0-9_-]{1,64}$/', (string) $id) === 1, ARRAY_FILTER_USE_BOTH);
    $clean = fn (string $key): string => (string) preg_replace('/[^A-Za-z0-9_-]/', '', $key);
@endphp

<nav data-slot="flow-palette" aria-label="{{ $label }}" {{ $attributes->class(['flex flex-col gap-5 text-sm text-default']) }}>
    @foreach ((array) $sections as $title => $items)
        <section class="flex flex-col gap-1.5">
            <h3 class="m-0 text-xs font-medium uppercase tracking-[0.06em] text-subtle">{{ $title }}</h3>
            <ul class="m-0 flex list-none flex-col gap-1.5 p-0">
                @foreach ((array) $items as $item)
                    @php
                        $key = $clean((string) ($item['key'] ?? ''));
                        $inLane = $item['lane'] ?? true;
                        $disabled = $item['disabled'] ?? null;
                    @endphp
                    @continue($key === '')
                    <li
                        data-flow-item="{{ $key }}"
                        @class(['strux-flow-palette-item flex items-center gap-2 rounded-md border border-base bg-base px-2.5 py-2', 'opacity-60' => $disabled])
                        @unless ($disabled) draggable="true" x-data="struxFlowPaletteItem" x-on:dragstart="start" @endunless
                    >
                        @if (! empty($item['icon']))
                            <x-icon :name="$item['icon']" class="size-4 shrink-0 text-icon-subtle" aria-hidden="true" />
                        @endif
                        <span class="flex min-w-0 flex-1 flex-col">
                            <span class="font-medium">{{ $item['label'] ?? $key }}</span>
                            @if ($disabled)
                                <span class="text-xs font-normal text-subtle">{{ $disabled }}</span>
                            @elseif (! empty($item['description']))
                                <span class="text-xs font-normal text-subtle">{{ $item['description'] }}</span>
                            @endif
                        </span>
                        @if (! $disabled && $add)
                            @if ($inLane)
                                <x-strux::dropdown trigger-label="Add To…" align="end" auto-close="inside" menu-class="min-w-48" :aria-label="'Add ' . ($item['label'] ?? $key) . ' To…'">
                                    @forelse ($targets as $laneId => $laneLabel)
                                        <x-strux::dropdown.item wire:click="{{ $add }}('{{ $key }}', '{{ $laneId }}')">{{ $laneLabel }}</x-strux::dropdown.item>
                                    @empty
                                        <x-strux::dropdown.item disabled>No Lanes Yet</x-strux::dropdown.item>
                                    @endforelse
                                </x-strux::dropdown>
                            @else
                                <x-strux::button size="sm" variant="secondary-outline" text="Add" :aria-label="'Add ' . ($item['label'] ?? $key)" wire:click="{{ $add }}('{{ $key }}', null)" />
                            @endif
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endforeach
</nav>
