{{--
    <x-strux::success-panel.row> — One fact in an <x-strux::success-panel>'s
    `summary`: the label on the start side, the value on the end, hairlines
    between rows.

    Props
        label    string — the term (<dt>)                                    required
        value    string — the value (<dd>); the default slot is used when    null
                 it's empty

    Slots
        default  rich value content, when `value` is empty

    Notes
        Each row is a <div> holding its <dt> and <dd>, which a <dl> allows.
        Other attributes go to that <div>. Long values wrap anywhere, so an
        ID or an address never pushes the panel wider.

    Examples
        <x-strux::success-panel.row label="Tenant" value="acme-prod" />

        <x-strux::success-panel.row label="Backup">
            <span class="font-mono">bk-2026-12-08-0200</span>
        </x-strux::success-panel.row>
--}}
@props([
    'label',
    'value' => null,
])

<div {{ $attributes->class(['flex items-baseline justify-between gap-4 px-4 py-2.5']) }}>
    <dt class="shrink-0 text-sm font-normal text-subtle">{{ $label }}</dt>
    <dd class="min-w-0 text-end text-sm font-medium text-default [overflow-wrap:anywhere]">{{ filled($value) ? $value : $slot }}</dd>
</div>
