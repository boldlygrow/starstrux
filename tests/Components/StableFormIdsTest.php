<?php

/*
 * Form controls default to ids derived from their props, the same on every render, so Livewire's morph and label
 * association survive an update.
 */

it('gives a checkbox the same id on every render, from its name and value', function () {
    $blade = '<x-strux::checkbox name="selected[]" value="42" label="Invoice 42" />';

    expect($this->render($blade))->toBe($this->render($blade))
        ->toContain('id="checkbox-selected-42"')->toContain('for="checkbox-selected-42"');
});

it('derives a nameless checkbox\'s id from its wire:model, then its label', function () {
    expect($this->render('<x-strux::checkbox wire:model.live="settings.notify" aria-label="Notify" />'))->toContain('id="checkbox-settingsnotify-1"')
        ->and($this->render('<x-strux::checkbox label="Remember Me" />'))->toContain('id="checkbox-remember-me"');
});

it('falls back to a random id only with nothing to derive one from', function () {
    expect($this->render('<x-strux::checkbox aria-label="Row" />'))->toMatch('/id="checkbox-[0-9a-f]{13}"/');
});

it('keeps an id that\'s passed', function () {
    expect($this->render('<x-strux::checkbox name="a" id="mine" />'))->toContain('id="mine"');
});

it('gives a select the same id on every render, from its name', function () {
    $blade = '<x-strux::select name="client_id" label="Client" :options="[\'1\' => \'Acme\']" />';

    expect($this->render($blade))->toBe($this->render($blade))
        ->toContain('id="select-client-id"')->toContain('for="select-client-id"');
});

it('leaves the name out of every form when there isn\'t one', function (string $blade) {
    expect($this->render($blade))->not->toContain('name=""')->not->toMatch('/<input[^>]*\sname=/');
})->with([
    'bare' => '<x-strux::checkbox wire:model="notify" aria-label="Notify" />',
    'labelled' => '<x-strux::checkbox wire:model="notify" label="Notify" />',
    'boxed' => '<x-strux::checkbox variant="boxed" wire:model="notify" label="Notify" />',
]);

it('keeps the name when there is one', function (string $blade) {
    expect($this->render($blade))->toContain('name="notify"');
})->with([
    'bare' => '<x-strux::checkbox name="notify" aria-label="Notify" />',
    'labelled' => '<x-strux::checkbox name="notify" label="Notify" />',
    'boxed' => '<x-strux::checkbox variant="boxed" name="notify" label="Notify" />',
]);
