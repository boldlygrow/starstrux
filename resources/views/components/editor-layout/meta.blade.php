{{--
    <x-strux::editor-layout.meta> — A "Label: value" pair for the form pane's
    header (Created) and the preview toolbar (Status).

    Props
        label    string — the label; a colon is added after it        required
        value    string — the value (the slot wins when it's set)     null

    Slots
        default    a richer value, such as a badge                    optional

    Examples
        <x-strux::editor-layout.meta label="Created" value="2026-11-18 09:40 UTC" />
        <x-strux::editor-layout.meta label="Status" value="Draft" />

        // A badge as the value
        <x-strux::editor-layout.meta label="Status">
            <x-strux::badge tone="warning" size="sm">Draft</x-strux::badge>
        </x-strux::editor-layout.meta>
--}}
@props([
    'label',
    'value' => null,
])

<div {{ $attributes->class(['inline-flex items-center gap-x-1.5 text-sm']) }}>
    <span class="font-normal text-subtle">{{ $label }}:</span>
    <span class="text-default">@if ($slot->isNotEmpty()){{ $slot }}@else{{ $value }}@endif</span>
</div>
