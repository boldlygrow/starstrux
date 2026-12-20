<?php

/*
 * The dismissible components on struxDismiss: <x-strux::card-alert>, <x-strux::alert.alt> and <x-strux::badge>. These
 * hold the contract (the Alpine root, the named button, no Preline), not class strings.
 */

it('makes a dismissible card alert a struxDismiss with a named close button', function () {
    $html = $this->render('<x-strux::card-alert severity="success" title="Saved" dismissible dismiss-label="Dismiss Saved">Done.</x-strux::card-alert>');

    expect($html)
        ->toMatch('/<div\s+x-data="struxDismiss" data-strux-dismiss x-bind:hidden="dismissHidden"\s+role="alert"\s+class="card-alert card-alert-soft-success"/')
        ->toMatch('/<button class="card-alert-dismiss" type="button" aria-label="Dismiss Saved" x-on:click="dismissHide">/')
        ->toContain("window.Alpine.data('struxDismiss'")
        ->not->toContain('data-hs-')
        ->and($this->render('<x-strux::card-alert>Note</x-strux::card-alert>'))->not->toContain('struxDismiss')->not->toMatch('/<div\s+id="card-alert-/');
});

it('makes a dismissible alert.alt a struxDismiss whose button is named and 24px', function () {
    $html = $this->render('<x-strux::alert.alt variant="warning" dismissible>Late.</x-strux::alert.alt>');

    expect($html)
        ->toMatch('/<div\s+x-data="struxDismiss" data-strux-dismiss x-bind:hidden="dismissHidden"/')
        ->toMatch('/<button\s+type="button"\s+class="[^"]*\bsize-6\b[^"]*focus-visible:outline-2[^"]*"\s+aria-label="Dismiss"\s+x-on:click="dismissHide"/')
        ->not->toContain('data-hs-');
});

it('makes a dismissible badge a struxDismiss with a 24px, focus-visible close button', function () {
    $html = $this->render('<x-strux::badge tone="warning" dismissible dismiss-label="Dismiss Pending Review">Pending review</x-strux::badge>');

    expect($html)
        ->toMatch('/^<span\s+x-data="struxDismiss" data-strux-dismiss x-bind:hidden="dismissHidden"/')
        ->toMatch('/<button\s+type="button"\s+class="[^"]*\bsize-6\b[^"]*focus-visible:outline-2[^"]*"\s+aria-label="Dismiss Pending Review"\s+x-on:click="dismissHide"/')
        ->not->toContain('data-hs-')
        ->not->toMatch('/id="badge-/')
        ->and($this->render('<x-strux::badge>Plain</x-strux::badge>'))->not->toContain('struxDismiss')->not->toContain('<script');
});
