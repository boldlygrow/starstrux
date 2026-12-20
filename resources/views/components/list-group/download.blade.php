{{--
    <x-strux::list-group.download> — Right-aligned download link, intended to live
    inside an <x-strux::list-group.item> as a trailing action.

    Renders a small inline anchor with a leading download icon and the
    `download` HTML attribute set so browsers prompt for save instead of
    navigating. Pushes itself to the right edge with `ms-auto`.

    Props
        href          string — file URL                                            required
        icon          string — Blade icon name                                     'phosphor-download-simple'
        label         string — visible label (slot wins when slot is non-empty)    'Download'

    Notes
        Uses `$attributes->merge` so callers can override the `download`
        attribute (e.g. `download="invoice.pdf"`) or add `target="_blank"`.

    Examples
        <x-strux::list-group.download href="/files/report.pdf" />

        <x-strux::list-group.download href="/files/report.pdf" download="2026-Q1-Report.pdf">
            Save report
        </x-strux::list-group.download>
--}}
@props([
    'href',
    'icon' => 'phosphor-download-simple',
    'label' => 'Download',
])

<a
    href="{{ $href }}"
    {{ $attributes->merge([
        'download' => true,
        'class' => 'ms-auto flex items-center gap-x-2 text-muted-foreground-1 hover:text-primary-hover focus:outline-hidden focus:text-primary-focus whitespace-nowrap',
    ]) }}
>
    <x-icon name="{{ $icon }}" class="shrink-0 size-4" />
    {{ $slot->isEmpty() ? $label : $slot }}
</a>
