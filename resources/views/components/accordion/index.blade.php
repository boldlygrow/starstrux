{{--
    <x-strux::accordion>: an accordion styled for FAQ lists, a column of
    card-styled rows that each open and close.

    One open at a time by default: opening one item closes the one that was
    open. Pass `alwaysOpen` to let several stay open at once.

    Props
        alwaysOpen   bool, items open and close independently               false

    Subcomponents
        <x-strux::accordion.item>: one collapsible row (a question and its answer)

    Notes
        - The WAI-ARIA accordion pattern, on the `struxAccordion` and
          `struxDisclosure` Alpine components (<x-strux::disclosure.script>,
          CSP-safe). Each item's title is a button with `aria-expanded` and
          `aria-controls`; Enter or Space opens and closes it. Up and Down
          move between the item buttons, Home and End go to the first and
          last. What someone opened survives a Livewire morph.
        - The older `data-hs-accordion-always-open` attribute still works,
          as `alwaysOpen`.

    Examples
        <x-strux::accordion>
            <x-strux::accordion.item title="Can I cancel at any time?">
                Yes. Month-to-month plans end with the current billing period.
            </x-strux::accordion.item>
            <x-strux::accordion.item title="Do you offer discounts?" active>
                Annual billing includes two months free.
            </x-strux::accordion.item>
        </x-strux::accordion>

        // Several items open at once
        <x-strux::accordion always-open>...</x-strux::accordion>
--}}
@props([
    'alwaysOpen' => false,
])

@php
    $alwaysOpen = $alwaysOpen || $attributes->has('data-hs-accordion-always-open');
@endphp

<div
    x-data="struxAccordion"
    data-strux-accordion
    @unless ($alwaysOpen) data-single @endunless
    x-on:strux-disclosure-open="accordionCloseOthers"
    x-on:keydown="accordionMove"
    {{ $attributes->except('data-hs-accordion-always-open')->class(['flex flex-col gap-3']) }}
>
    {{ $slot }}
</div>
@once
    <x-strux::disclosure.script />
@endonce
