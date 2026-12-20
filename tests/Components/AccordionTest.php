<?php

/*
 * <x-strux::accordion>: a struxAccordion group of struxDisclosure items. These hold the contract (ids, ARIA, the
 * Alpine bindings, what starts open), not class strings.
 */

describe('accordion', function () {
    it('is a struxAccordion that keeps one item open, unless alwaysOpen', function () {
        $one = $this->render('<x-strux::accordion class="mt-4">x</x-strux::accordion>');
        $many = $this->render('<x-strux::accordion always-open>x</x-strux::accordion>');
        $older = $this->render('<x-strux::accordion data-hs-accordion-always-open>x</x-strux::accordion>');

        expect($one)
            ->toMatch('/^<div\s+x-data="struxAccordion"\s+data-strux-accordion\s+data-single\s+x-on:strux-disclosure-open="accordionCloseOthers"\s+x-on:keydown="accordionMove"\s+class="flex flex-col gap-3 mt-4"/')
            ->toContain("window.Alpine.data('struxAccordion'")
            ->and($many)->not->toMatch('/^<div[^>]*\sdata-single\s/')
            ->and($older)->not->toMatch('/^<div[^>]*\sdata-single\s/')->not->toContain('data-hs-');
    });
});

describe('accordion.item', function () {
    it('wires a button to its region, open on load when active', function () {
        $html = $this->render('<x-strux::accordion.item title="Can I cancel?" active>Yes.</x-strux::accordion.item>');

        expect($html)
            ->toMatch('/^<div\s+id="accordion-item-can-i-cancel"\s+x-data="struxDisclosure"\s+data-strux-disclosure\s+data-open/')
            ->toMatch('/<button\s+type="button"\s+id="accordion-item-can-i-cancel-toggle"[^>]*aria-expanded="true"\s+aria-controls="accordion-item-can-i-cancel-content"\s+data-disclosure-trigger\s+x-on:click="disclosureToggle"\s+x-bind:aria-expanded="disclosureAriaExpanded"/')
            ->toMatch('/<div\s+id="accordion-item-can-i-cancel-content"\s+class="[^"]*"\s+role="region"\s+aria-labelledby="accordion-item-can-i-cancel-toggle"\s+x-show="disclosureOpen"\s+x-collapse\.duration\.200ms/')
            ->toContain('group-aria-expanded:rotate-180')
            ->not->toContain('hs-accordion');
    });

    it('starts closed behind x-cloak, with an id that holds across renders', function () {
        $first = $this->render('<x-strux::accordion.item title="Do you offer discounts?">Annual billing.</x-strux::accordion.item>');
        $again = $this->render('<x-strux::accordion.item title="Do you offer discounts?">Annual billing.</x-strux::accordion.item>');

        expect($first)->toBe($again)
            ->toContain('id="accordion-item-do-you-offer-discounts"')
            ->toContain('aria-expanded="false"')
            ->toMatch('/role="region"[^>]*\s+x-cloak\s+x-show="disclosureOpen"/')
            ->not->toMatch('/^<div[^>]*\sdata-open[\s>]/');
    });

    it('keeps a caller id', function () {
        expect($this->render('<x-strux::accordion.item id="faq-1" title="Q">A</x-strux::accordion.item>'))
            ->toContain('id="faq-1-toggle"')->toContain('aria-controls="faq-1-content"');
    });
});
