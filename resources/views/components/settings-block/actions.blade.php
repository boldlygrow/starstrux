{{--
    <x-strux::settings-block.actions> — The Save and Cancel row of a settings
    section: at the end by default, or at the start. It can stick to the
    bottom of the window on a long form.

    Props
        align     'end' | 'start' — which side the buttons sit on              'end'
        sticky    bool — stay at the bottom of the window while the form       false
                  scrolls, on the canvas colour with a hairline above, so
                  content doesn't show through

    Slots
        default   the buttons: <x-strux::button>s, the main one last when      required
                  at the end, first when at the start

    Notes
        <x-strux::settings-block> renders this for its `actions` slot. Use it
        on its own at the end of a <form> whose one Save covers several
        blocks.

    Examples
        <x-strux::settings-block.actions>
            <x-strux::button variant="secondary" text="Cancel" />
            <x-strux::button type="submit" text="Save Changes" />
        </x-strux::settings-block.actions>

        // At the start, Save first
        <x-strux::settings-block.actions align="start">
            <x-strux::button type="submit" text="Save Changes" />
            <x-strux::button variant="secondary" text="Cancel" />
        </x-strux::settings-block.actions>

        // Kept in view on a long form
        <x-strux::settings-block.actions sticky>
            <x-strux::button variant="secondary" text="Cancel" />
            <x-strux::button type="submit" text="Save Changes" />
        </x-strux::settings-block.actions>
--}}
@props([
    'align' => 'end',
    'sticky' => false,
])

<div data-button-size="auto" {{ $attributes->class([
    'flex flex-wrap items-center gap-2',
    $align === 'end' ? 'justify-end' : 'justify-start',
    'pt-4' => ! $sticky,
    'sticky bottom-0 z-10 mt-4 border-t border-base bg-base py-3' => $sticky,
]) }}>
    {{ $slot }}
</div>
