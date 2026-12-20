{{--
    <x-strux::flow.list> — Internal: the List view <x-strux::flow> renders beside every diagram, its text alternative
    (WCAG 1.1.1 and 1.3.1). One section per column, each node in reading order with its badges as text, its sentence,
    and every connection in words ("Leads to: Any Rule (212 People)"); a group's children are a nested list.

    In edit mode each block also has its keyboard path (WCAG 2.1.1): Move To… (the other lanes) and Remove, calling the
    same Livewire methods as dragging and the Delete key, plus whatever the page's `actions` callback adds.

    Props
        flow           BoldlyGrow\Starstrux\Flow\FlowPresenter                                   required
        headingLevel   int — the section headings' level                                 3
        mode           'static' | 'explore' | 'edit'                                     'static'
        wireEvents     array — the allow-listed events → Livewire methods                []
        actions        Closure(FlowNode): ?Htmlable — extra controls per item             null
--}}
@props([
    'flow',
    'headingLevel' => 3,
    'mode' => 'static',
    'wireEvents' => [],
    'actions' => null,
])

@php
    $tag = 'h' . max(2, min(6, (int) $headingLevel));
    $edit = $mode === 'edit' ? \BoldlyGrow\Starstrux\Flow\FlowPresenter::wireEvents((array) $wireEvents, 'edit') : [];
    $lanes = $edit === [] ? [] : $flow->lanes();
    $connections = fn (array $list) => implode('; ', array_map(function ($c) {
        $extra = array_values(array_filter([$c['edge'], $c['meaning']]));

        return $c['label'] . ($extra === [] ? '' : ' (' . implode(', ', $extra) . ')');
    }, $list));
@endphp

<div data-slot="flow-list" id="{{ $flow->domId('list') }}" {{ $attributes->class(['flex flex-col gap-4 text-sm']) }}>
    @foreach ($flow->listSections() as $section)
        <section class="flex flex-col gap-2">
            @if ($section['title'])
                <{{ $tag }} class="m-0 text-xs font-medium uppercase tracking-[0.06em] text-subtle">{{ $section['title'] }}</{{ $tag }}>
            @endif
            <ol class="m-0 flex list-none flex-col gap-2 p-0">
                @foreach ($section['items'] as $item)
                    <li data-node-id="{{ $item['id'] }}" class="flex flex-col gap-0.5 rounded-md border border-base bg-base px-3 py-2">
                        <x-strux::flow.list-item :item="$item" :connections="$connections" :edit="$edit" :lanes="$lanes" :actions="$actions" />
                        @if ($item['children'] !== [])
                            <ol class="m-0 mt-1.5 flex list-none flex-col gap-1.5 border-s border-base ps-3">
                                @foreach ($item['children'] as $child)
                                    <li data-node-id="{{ $child['id'] }}" class="flex flex-col gap-0.5">
                                        <x-strux::flow.list-item :item="$child" :connections="$connections" :edit="$edit" :lanes="$lanes" :actions="$actions" />
                                    </li>
                                @endforeach
                            </ol>
                        @endif
                    </li>
                @endforeach
            </ol>
        </section>
    @endforeach
</div>
