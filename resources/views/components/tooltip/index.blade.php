{{--
    <x-strux::tooltip> — A short hint beside what it wraps, shown on hover and
    on keyboard focus.

    Props
        text          string — tooltip text. If null, wrapper is a passthrough.    null
        placement     'top' | 'bottom' | 'left' | 'right' | 'auto'                 'top'
                      ('auto': above when it fits, else below)
        block         bool   — render as block w-full instead of inline-block.     false
                      Use when wrapping wide content (form fields, cards) so
                      the wrapper doesn't shrink to its content width.

    Behaviour (WAI-ARIA tooltip pattern, WCAG 1.4.13)
        Opens 300ms after the pointer enters the wrapper or the keyboard
        focuses something inside it (a click's focus doesn't open it), at
        once when another tooltip has just closed. Stays open while the
        pointer moves onto the bubble; closes when the pointer leaves both
        (after 100ms) and when focus leaves. Escape closes it and focus
        stays where it is; the same press doesn't also close a menu or
        dialog behind it. Pressing the trigger (click, Enter, Space, the
        arrows that open a menu) puts it away until the pointer and focus
        have left. One tooltip shows at a time.

        The bubble is a native `popover="manual"`, so it sits in the
        browser's top layer: above everything, dialogs included, and never
        cut off by an overflow container. It goes on the `placement` side,
        flips to the other side when there's no room, and shifts to stay 8px
        inside the window (`window.struxPlaceFloating`, from
        <x-strux::floating.script>). It's as wide as its text, up to 20rem;
        longer text wraps. Runs in the `struxTooltip` Alpine component
        (<x-strux::tooltip.script>, loaded by <x-strux::layouts.app> and once
        here), under the strict CSP.

    Accessibility
        The first focusable element inside (a link, a button, a form control,
        anything with a tabindex) gets `aria-describedby` pointing at the
        bubble (`role="tooltip"`), so a screen reader reads the tooltip after
        its name. An icon-only control whose `aria-label` is the tooltip's
        text is named by those words already and isn't described twice.
        Around a tab (`role="tab"`) the bubble is `aria-hidden`: a tab list
        may own only tabs, and the tab is named by its label.
        When nothing inside can take focus, the first disabled control is
        described instead, and hovering the wrapper still opens it. A
        disabled <x-strux::button> with a tooltip stays focusable
        (`aria-disabled`), so the keyboard reaches its reason; the tooltip
        stops its clicks. The bubble's id comes from its text and what it
        wraps, so it's the same on every render.

        When `text` is null/empty, nothing is added: the slot renders as is,
        so callers can wrap unconditionally and pass the text as a prop.

    Examples
        <x-strux::tooltip text="Saves without publishing">
            <x-strux::button variant="secondary-outline" text="Save Draft" />
        </x-strux::tooltip>

        <x-strux::tooltip text="Drag to reorder" placement="right">
            <span tabindex="0" class="cursor-grab">⋮⋮</span>
        </x-strux::tooltip>

        // Conditional tooltip via prop
        <x-strux::tooltip :text="$user->canEdit() ? null : 'Read-only access'">
            <x-strux::button text="Edit" :disabled="!$user->canEdit()" />
        </x-strux::tooltip>
--}}
@props([
    'text' => null,
    'placement' => 'top',
    'block' => false,
])

@php
    if (filled($text)) {
        $placement = in_array($placement, ['top', 'bottom', 'left', 'right', 'auto'], true) ? $placement : 'top';
        $slotHtml = (string) $slot;
        $tipId = \BoldlyGrow\Starstrux\View\Support\TooltipToggle::id('strux-tooltip', (string) $text, $slotHtml);
        $describedSlot = \BoldlyGrow\Starstrux\View\Support\TooltipToggle::describe($slotHtml, $tipId, (string) $text);
        // A tab list may own only tabs: beside a tab the bubble is for the eye, the tab being named by its label
        $bubbleHidden = \BoldlyGrow\Starstrux\View\Support\TooltipToggle::wrapsTab($slotHtml);
    }
@endphp

@if (filled($text))
    <div
        x-data="struxTooltip"
        data-placement="{{ $placement }}"
        x-on:mouseenter="tooltipEnter"
        x-on:mouseleave="tooltipLeave"
        x-on:focusin="tooltipFocusIn"
        x-on:focusout="tooltipFocusOut"
        x-on:keydown="tooltipKey"
        x-on:click.capture="tooltipGuard"
        x-on:click="tooltipPress"
        {{ $attributes->class([
            'inline-block' => ! $block,
            'block w-full' => $block,
        ]) }}
    >
        {!! $describedSlot !!}
        {{-- A native popover, shown in the top layer by struxTooltip; the browser keeps it hidden until then, so
             nothing flashes before Alpine starts. `inset-auto m-0` undo the browser's centring of a popover;
             struxTooltip sets `left` and `top`, through the binding as well so a Livewire morph keeps them. --}}
        <span
            id="{{ $tipId }}"
            role="tooltip"
            @if ($bubbleHidden) aria-hidden="true" @endif
            popover="manual"
            x-bind:style="tooltipStyle"
            class="fixed inset-auto m-0 w-max max-w-xs overflow-visible whitespace-normal break-words py-1 px-2 bg-tooltip border border-tooltip-line text-xs font-medium text-tooltip-foreground rounded-md shadow-sm opacity-0 open:opacity-100 starting:open:opacity-0 transition-[opacity,display,overlay] transition-discrete duration-120"
        >{{ $text }}</span>
        {{-- Inside the wrapper, after the bubble, so the wrapper stays the only element this tooltip adds where it
             sits: a parent's :first-child rules (a button group's corners) keep reaching it --}}
        @once
            <x-strux::tooltip.script />
        @endonce
    </div>
@else
    {{ $slot }}
@endif
