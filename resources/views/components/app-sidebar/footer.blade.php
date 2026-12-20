{{--
    <x-strux::app-sidebar.footer> — A block at the bottom of the panel, such
    as an organization switcher, a plan summary or a notice. It stays at the
    bottom of the window when the nav above it is short.

    Props
        divider  bool — a hairline above the block                           true

    Slots
        default  the block's content

    Examples
        <x-strux::app-sidebar.footer>
            <x-strux::org-switcher name="Acme Corp" meta="Growth plan" />
        </x-strux::app-sidebar.footer>

        <x-strux::app-sidebar.footer :divider="false">
            <x-strux::org-switcher name="Acme Corp" meta="Trial, ends 2026-12-31" />
        </x-strux::app-sidebar.footer>
--}}
@props([
    'divider' => true,
])

<div {{ $attributes->class(['mt-auto shrink-0 p-3', 'border-t border-base' => $divider]) }}>
    {{ $slot }}
</div>
