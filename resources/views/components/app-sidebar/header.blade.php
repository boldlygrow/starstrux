{{--
    <x-strux::app-sidebar.header> — The panel's top row: 60px tall, level with
    the rail's logomark row, a hairline underneath, its items spread across.
    Holds help links (an <x-strux::navs variant="sidebar-icon">), an
    organization switcher.

    Slots
        default    the row's content

    Examples
        <x-strux::app-sidebar.header>
            <x-strux::navs variant="sidebar-icon" class="justify-between" aria-label="Help">
                <x-strux::navs.item href="https://docs.example.com" icon="phosphor-book-open-text" external>Read the Docs</x-strux::navs.item>
            </x-strux::navs>
        </x-strux::app-sidebar.header>

        <x-strux::app-sidebar.header>
            <x-strux::org-switcher name="Acme Corp" meta="Growth plan" />
        </x-strux::app-sidebar.header>
--}}
<div {{ $attributes->class(['flex h-15 w-full shrink-0 items-center justify-between gap-2 border-b border-base px-3']) }}>
    {{ $slot }}
</div>
