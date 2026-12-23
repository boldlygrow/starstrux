{{--
    <x-strux::popover> — A floating panel of rich content (a heading, a few
    lines, a link) that a button shows and hides beside itself.

    Props
        placement     'top' | 'bottom' | 'left' | 'right' | 'auto'        'top'
                      (the panel flips to the other side when there's no
                      room, and shifts to stay inside the window)
        on            'click' | 'hover' | 'focus' — what else opens it    'click'
                      besides a click (or Enter or Space) on the trigger:
                      'hover' the pointer, after 300ms, closing when it
                      leaves the trigger and the panel; 'focus' keyboard
                      focus on the trigger, closing when focus leaves both
        id            string — id on the wrapper; the panel is            null
                      `{id}-panel`. Without one, the panel's id comes
                      from the trigger and content, the same each render
        label         string — the trigger's accessible name, when the    null
                      trigger slot is an icon with no words

    Slots
        trigger       A <button>, or what goes inside one (text, an icon):
                      without a button of its own the slot is wrapped in
                      one, 24px at least, with the 2px accent focus ring.
        $slot         The panel's content. Compose with <x-strux::popover.title>
                      and <x-strux::popover.body>, or pass arbitrary markup.

    Subcomponents
        <x-strux::popover.title> — bold heading inside the popover panel.
        <x-strux::popover.body>  — body text region inside the popover panel.

    Behaviour (WAI-ARIA disclosure pattern)
        The trigger is a disclosure button: `aria-expanded` follows the
        panel, `aria-controls` names it. The panel is a native
        `popover="auto"` opened by the trigger's `popovertarget`, so the
        browser shows it in its top layer (above everything, never cut off
        by an overflow container), closes it on Escape and on a click
        outside, and keeps one open at a time. It follows the trigger in
        the tab order, so Tab moves from the trigger into the panel's links.
        When it closes with focus inside it, focus goes back to the trigger.

        Not a dialog: focus doesn't move into it, and it isn't modal. Use
        <x-strux::modal> for a task, <x-strux::dropdown> for a list of
        actions, <x-strux::tooltip> for a short hover hint.

        Runs in the `struxPopover` Alpine component
        (<x-strux::tooltip.script>, loaded by <x-strux::layouts.app> and once
        here), under the strict CSP; it places the panel (with
        `window.struxPlaceFloating`, from <x-strux::floating.script>) and
        keeps `aria-expanded`, through bindings a Livewire morph keeps.

    Examples
        <x-strux::popover>
            <x-slot:trigger>
                <x-strux::button variant="secondary-outline" size="sm" prefix-icon="phosphor-clock" text="Sync Schedule" />
            </x-slot:trigger>

            <x-strux::popover.title>Sync Schedule</x-strux::popover.title>
            <x-strux::popover.body>
                Redshirt syncs Okta every 15 minutes. The next sync starts at 09:45 UTC.
            </x-strux::popover.body>
        </x-strux::popover>

        <x-strux::popover placement="right" on="hover" label="About Sync">
            <x-slot:trigger>
                <x-icon name="phosphor-info" class="size-4" aria-hidden="true" />
            </x-slot:trigger>

            <x-strux::popover.body>
                Changes in Okta reach Redshirt within 15 minutes.
            </x-strux::popover.body>
        </x-strux::popover>

        <x-strux::popover placement="bottom" id="user-popover">
            <x-slot:trigger>
                <button type="button">Dana Ruiz</button>
            </x-slot:trigger>

            <x-strux::popover.title>Assigned To</x-strux::popover.title>
            <x-strux::popover.body>
                <dl>
                    <dt class="font-bold text-foreground">Dana Ruiz</dt>
                    <dd>Staff Engineer, Platform</dd>
                </dl>
            </x-strux::popover.body>
        </x-strux::popover>
--}}
@props([
    'placement' => 'top',
    'on' => 'click',
    'id' => null,
    'label' => null,
])

@php
    $placement = in_array($placement, ['top', 'bottom', 'left', 'right', 'auto'], true) ? $placement : 'top';
    $on = in_array($on, ['click', 'hover', 'focus'], true) ? $on : 'click';
    $triggerHtml = isset($trigger) ? (string) $trigger : '';
    $panelId = filled($id) ? $id . '-panel' : \BoldlyGrow\Starstrux\View\Support\TooltipToggle::id('strux-popover', $triggerHtml, (string) $slot);
    // The trigger's own <button> becomes the disclosure button; without one, the slot goes inside a button of ours
    $toggle = 'popovertarget="' . e($panelId) . '" aria-controls="' . e($panelId) . '" aria-expanded="false" x-bind:aria-expanded="popoverOpen" data-popover-trigger';
    $markedTrigger = \BoldlyGrow\Starstrux\View\Support\TooltipToggle::addTo($triggerHtml, $toggle);
@endphp

<div
    @if ($id) id="{{ $id }}" @endif
    x-data="struxPopover"
    data-placement="{{ $placement }}"
    data-on="{{ $on }}"
    x-on:mouseenter="popoverEnter"
    x-on:mouseleave="popoverLeave"
    x-on:focusin="popoverFocusIn"
    x-on:focusout="popoverFocusOut"
    {{ $attributes->class(['inline-block']) }}
>
    @if ($markedTrigger !== null)
        {!! $markedTrigger !!}
    @else
        <button
            type="button"
            popovertarget="{{ $panelId }}"
            aria-controls="{{ $panelId }}"
            aria-expanded="false"
            x-bind:aria-expanded="popoverOpen"
            data-popover-trigger
            @if (filled($label)) aria-label="{{ $label }}" @endif
            class="inline-flex min-h-6 min-w-6 items-center justify-center rounded-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control"
        >{{ $trigger ?? '' }}</button>
    @endif
    {{-- A native popover the browser shows and hides; struxPopover places it (`left` and `top`, through the
         binding as well so a Livewire morph keeps them). `inset-auto m-0 p-0` undo the browser's popover centring
         and padding. --}}
    <div
        id="{{ $panelId }}"
        popover="auto"
        x-on:beforetoggle="popoverToggle"
        x-bind:style="popoverStyle"
        class="fixed inset-auto m-0 p-0 max-w-xs overflow-visible bg-popover border border-popover-line text-start text-default rounded-lg shadow-md opacity-0 open:opacity-100 starting:open:opacity-0 transition-[opacity,display,overlay] transition-discrete duration-120"
    >
        {{ $slot }}
    </div>
    @once
        <x-strux::tooltip.script />
    @endonce
</div>
