{{--
    <x-strux::dropdown.alt> — Older: use <x-strux::dropdown>. A menu with a
    trigger of your own (the `trigger` slot: its first button opens it) and
    the items in the default slot, in the `struxDropdown` Alpine component.

    Props
        align    'start' | 'end' — the trigger edge the menu lines up with    'end'
--}}
@props([
    'align' => 'end',
])

<div x-data="struxDropdown" data-dropdown data-state="closed" data-placement="{{ $align === 'start' ? 'bottom-start' : 'bottom-end' }}" {{ $attributes->class('relative inline-flex') }}>
    {{ $trigger }}
    <div data-dropdown-menu data-state="closed" popover="manual" tabindex="-1" class="m-0 opacity-0 open:opacity-100 starting:open:opacity-0 transition-[opacity,display,overlay] transition-discrete duration-120 min-w-60 bg-white text-inherit shadow-md rounded-lg p-2 border border-gray-200 focus:outline-hidden" role="menu">
        {{ $slot }}
    </div>
    @once
        <x-strux::dropdown.script />
    @endonce
</div>
