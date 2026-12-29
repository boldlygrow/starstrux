<?php

/*
 * <x-strux::select>: a combobox button and a listbox over a hidden native <select>, run by the struxSelect Alpine
 * component; `native` renders the browser's own control. Behaviour is in tests/Browser/select.spec.js.
 */

/** The opening tag of the first element matching an attribute, e.g. tagOf($html, 'role="combobox"'). */
function tagOf(string $html, string $needle): string
{
    preg_match('/<[a-z]+\b[^>]*' . preg_quote($needle, '/') . '[^>]*>/s', $html, $m);

    return $m[0] ?? '';
}

function withSelectError(string $field, string $message): void
{
    view()->share('errors', (new \Illuminate\Support\ViewErrorBag)->put('default', new \Illuminate\Support\MessageBag([$field => [$message]])));
}

describe('select', function () {
    it('renders a combobox button, a listbox and a hidden native select, run by struxSelect', function () {
        $html = $this->render('<x-strux::select name="client" label="Client" :options="[\'1\' => \'Acme\', \'2\' => \'Globex\']" />');
        $button = tagOf($html, 'role="combobox"');
        $native = tagOf($html, 'x-ref="native"');

        expect($html)->toContain('x-data="struxSelect"')->not->toContain('data-hs-select')->not->toContain('hs-select')
            ->and($button)->toStartWith('<button')->toContain('id="select-client"')->toContain('aria-haspopup="listbox"')
            ->toContain('aria-expanded="false"')->toContain('aria-controls="select-client-listbox"')
            ->toContain('aria-labelledby="select-client-label"')->toContain('x-bind:aria-activedescendant="selectTriggerActive"')
            ->and($native)->toContain('name="client"')->toContain('id="select-client-value"')->toContain('aria-hidden="true"')->toContain('tabindex="-1"')
            ->and(tagOf($html, 'role="listbox"'))->toContain('id="select-client-listbox"')
            ->and(tagOf($html, 'popover="manual"'))->toContain('wire:ignore.self')
            ->and($html)->toContain('<label')->toContain('for="select-client"')
            ->toMatch('/<div\s+role="option"\s+id="select-client-option-0"\s+data-value="1"\s+data-label="Acme"/');
    });

    it('gives the button the same focus as every field: the control border plus a 1px ring', function () {
        $button = tagOf($this->render('<x-strux::select name="mode" :options="[\'a\' => \'Approval Needed\']" />'), 'role="combobox"');

        expect($button)->toContain('focus:border-control focus:ring-1 focus:ring-control');
    });

    it('shows the chosen option in the button, and marks it selected', function () {
        $html = $this->render('<x-strux::select name="client" value="2" :options="[\'1\' => \'Acme\', \'2\' => [\'label\' => \'Globex\', \'icon\' => \'phosphor-globe\', \'badge\' => \'Preview\']]" />');

        expect($html)->toMatch('/<span x-ref="display" wire:ignore[^>]*>\s*<span data-graphic class="[^"]*"><svg[^>]*>.*?<\/svg><\/span>\s*<span class="truncate">Globex<\/span>/s')
            ->and(tagOf($html, 'data-value="2"'))->toContain('aria-selected="true"')
            ->and(tagOf($html, 'data-value="1"'))->toContain('aria-selected="false"')
            ->and($html)->toContain('>Preview</span>')
            ->toMatch('/<option\s+value="2"\s+selected\s*>Globex<\/option>/');
    });

    it('marks a disabled option, renders groups and descriptions', function () {
        $html = $this->render('<x-strux::select name="region" :options="[\'a\' => [\'label\' => \'Alpha\', \'disabled\' => true], \'Europe\' => [\'options\' => [\'eu\' => [\'label\' => \'eu-west-1\', \'description\' => \'Ireland\']]]]" />');

        expect(tagOf($html, 'data-value="a"'))->toContain('aria-disabled="true"')
            ->and($html)->toContain('<optgroup label="Europe">')
            ->toMatch('/<div role="group" aria-labelledby="select-region-group-1"\s*>\s*<div role="presentation" id="select-region-group-1"[^>]*>Europe<\/div>/')
            ->and(tagOf($html, 'data-value="eu"'))->toContain('data-description="Ireland"')
            ->and($html)->toContain('>Ireland</span>');
    });

    it('builds the list from <option> children, with their data attributes', function () {
        $html = $this->render('<x-strux::select name="country"><option value="">None</option><optgroup label="Europe"><option value="gb" data-icon="phosphor-globe" data-badge="Home">United Kingdom</option></optgroup></x-strux::select>');

        expect($html)->toContain('<option value="">None</option><optgroup label="Europe">')
            ->and(tagOf($html, 'data-value=""'))->toContain('data-label="None"')
            ->and(tagOf($html, 'data-value="gb"'))->toContain('data-label="United Kingdom"')
            ->and($html)->toContain('>Home</span>')->toContain('<span class="truncate">None</span>');
    });

    it('puts aria attributes on the button, a caller\'s wire:key on the wrapper, and the rest on the native select', function () {
        $html = $this->render('<x-strux::select name="unit" aria-label="Duration unit" aria-describedby="unit-note" required wire:key="unit-1" wire:model.live="unit" :options="[\'d\' => \'Days\']" />');
        $button = tagOf($html, 'role="combobox"');
        $native = tagOf($html, 'x-ref="native"');

        expect($button)->toContain('aria-label="Duration unit"')->toContain('aria-describedby="unit-note"')->toContain('aria-required="true"')
            ->and($native)->toContain('wire:model.live="unit"')->toContain('required')->not->toContain('aria-label')->not->toContain('wire:key')
            ->and(tagOf($html, 'x-data="struxSelect"'))->toContain('wire:key="unit-1"')
            ->and($html)->not->toContain('wire:ignore wire:key');
    });

    it('names an unlabelled button from script, from a label element or its placeholder', function () {
        $button = tagOf($this->render('<x-strux::select name="plan" :options="[\'a\' => \'A\']" />'), 'role="combobox"');

        expect($button)->toContain('x-bind:aria-label="selectFallbackName"')->not->toContain('aria-labelledby');
    });

    it('marks itself invalid, with the destructive edge and the message linked', function () {
        withSelectError('client', 'Pick a client.');
        $html = $this->render('<x-strux::select name="client" helper-text="Who the work is for." aria-describedby="client-note" :options="[\'1\' => \'Acme\']" />');
        $button = tagOf($html, 'role="combobox"');

        expect($button)->toContain('aria-invalid="true"')->toContain('border-destructive!')
            ->toContain('aria-describedby="client-note select-client-helper"')
            ->and($html)->toMatch('/<p\s+id="select-client-helper"\s+class="mt-2 text-xs text-destructive"\s*>Pick a client\.<\/p>/');
    });

    it('turns the search field on, an editable combobox controlling the list', function () {
        $html = $this->render('<x-strux::select name="tz" label="Timezone" search search-placeholder="Search timezones..." :options="[\'utc\' => \'UTC\']" />');
        $search = tagOf($html, 'x-ref="search"');

        expect($search)->toContain('role="combobox"')->toContain('aria-autocomplete="list"')->toContain('aria-controls="select-tz-listbox"')
            ->toContain('placeholder="Search timezones..."')->toContain('aria-label="Search Timezone"')
            ->and(tagOf($html, 'data-value="utc"'))->toContain('x-bind:hidden="selectHiddenFor($el)"')
            ->and($html)->toContain('data-no-results="No results found"')->toContain('<p role="status" x-text="selectStatus"');
    });

    it('passes placement and an icon-only button to the script and the list', function () {
        $html = $this->render('<x-strux::select name="lang" placement="top" hide-toggle-title :options="[\'en\' => [\'label\' => \'English\', \'icon\' => \'phosphor-globe\']]" value="en" />');

        expect(tagOf($html, 'x-data="struxSelect"'))->toContain('data-placement="top"')
            ->and(tagOf($html, 'popover="manual"'))->toContain('min-w-72')
            ->and($html)->toContain('<span class="sr-only">English</span>');
    });
});

describe('select values', function () {
    it('loads the script once, and the app layout loads it on every page', function () {
        $html = $this->render('<x-strux::select name="a" :options="[\'1\' => \'One\']" /><x-strux::select name="b" :options="[\'1\' => \'One\']" />');
        $layout = (string) file_get_contents(__DIR__ . '/../../resources/views/components/layouts/app/index.blade.php');

        expect(substr_count($html, 'window.__struxSelect = true'))->toBe(1)
            ->and($html)->toContain("window.Alpine.data('struxSelect'")
            ->and($layout)->toContain('<x-strux::select.script />');
    });

    it('puts a placeholder option first when the bound value can match nothing yet', function () {
        $html = $this->render('<x-strux::select name="choice" wire:model="choice" placeholder="Pick One" :options="[\'a\' => \'Alpha\']" />');

        expect($html)->toMatch('/<select[^>]*>\s*<option value="" data-placeholder selected><\/option>\s*<option\s+value="a"/')
            ->toMatch('/<span class="truncate" data-placeholder>Pick One<\/span>/')
            ->and(tagOf($html, 'data-value="a"'))->toContain('aria-selected="false"');
    });

    it('puts a placeholder option first when the given value matches no option', function () {
        expect($this->render('<x-strux::select name="choice" value="zeta" :options="[\'a\' => \'Alpha\']" />'))->toContain('<option value="" data-placeholder selected></option>')
            ->and($this->render('<x-strux::select native name="choice" value="zeta" placeholder="Pick One" :options="[\'a\' => \'Alpha\']" />'))->toContain('<option value="" disabled selected>Pick One</option>');
    });

    it('leaves a plain select with no value submitting, and showing, its first option', function () {
        $html = $this->render('<x-strux::select name="choice" :options="[\'a\' => \'Alpha\', \'b\' => \'Beta\']" />');

        expect($html)->not->toContain('<option value=""')->toContain('<span class="truncate">Alpha</span>');
    });

    it('lists an option of its own with an empty value, and adds no placeholder beside it', function () {
        $html = $this->render('<x-strux::select name="owner" wire:model="owner" :options="[\'\' => \'Nobody yet\', \'7\' => \'Dana\']" />');

        expect($html)->not->toContain('data-placeholder selected')
            ->and(tagOf($html, 'data-value=""'))->toContain('role="option"')->toContain('data-label="Nobody yet"');
    });
});

describe('the id', function () {
    it('names the control a person uses: the button, or with `native` the <select> itself, which keeps it', function () {
        $custom = $this->render('<x-strux::select id="invoice-client" name="client" label="Client" helperText="Who pays." :options="[\'1\' => \'Acme\']" />');
        $native = $this->render('<x-strux::select native id="invoice-client" name="client" label="Client" helperText="Who pays." :options="[\'1\' => \'Acme\']" />');

        // By default the button is `id`, and the hidden <select> holding the value is `{id}-value`
        expect(tagOf($custom, 'role="combobox"'))->toStartWith('<button')->toContain('id="invoice-client"')
            ->and(tagOf($custom, 'x-ref="native"'))->toStartWith('<select')->toContain('id="invoice-client-value"')
            ->and($custom)->toContain('for="invoice-client"')->toContain('id="invoice-client-helper"');
        // With `native` the <select> is `id`, and nothing is `{id}-value`
        expect(tagOf($native, 'name="client"'))->toStartWith('<select')->toContain('id="invoice-client"')
            ->and($native)->not->toContain('invoice-client-value')
            ->toContain('for="invoice-client"')->toContain('id="invoice-client-helper"');
        // Without an id, both default to a slug of select-{name}
        expect(tagOf($this->render('<x-strux::select native name="client" :options="[\'1\' => \'Acme\']" />'), 'name="client"'))->toContain('id="select-client"')
            ->and(tagOf($this->render('<x-strux::select name="client" :options="[\'1\' => \'Acme\']" />'), 'role="combobox"'))->toContain('id="select-client"');
    });
});

describe('native select', function () {
    it('renders the browser\'s own select, with its label and options', function () {
        $html = $this->render('<x-strux::select native name="client" label="Client" value="2" wire:model.live="client" :options="[\'1\' => \'Acme\', \'2\' => [\'label\' => \'Globex\']]" />');

        expect($html)->not->toContain('struxSelect')->not->toContain('role="combobox"')
            ->toContain('id="select-client"')->toContain('for="select-client"')
            ->toContain('wire:model.live="client"')->toContain('appearance-none')
            ->toMatch('/<option\s+value="1"\s*>Acme<\/option>/')
            ->toMatch('/<option\s+value="2"\s+selected\s*>Globex<\/option>/');
    });

    it('links its helper text', function () {
        $html = $this->render('<x-strux::select native name="client" helperText="Who the work is for." :options="[\'1\' => \'Acme\']" />');

        expect($html)->toContain('aria-describedby="select-client-helper"')->toContain('id="select-client-helper"');
    });

    it('matches an input\'s box, without the forms plugin\'s arrow', function () {
        $html = $this->render('<x-strux::select native name="client" :options="[\'1\' => \'Acme\']" />');

        expect($html)->toContain('bg-none')->toContain('bg-card')->toContain('ps-3 pe-9')->not->toContain('bg-layer')->not->toContain('ps-4');
    });

    it('marks itself invalid with an error border when the field has an error', function () {
        withSelectError('client', 'Pick a client.');

        $html = $this->render('<x-strux::select native name="client" :options="[\'1\' => \'Acme\']" />');

        expect($html)->toContain('aria-invalid="true"')->toContain('!border-destructive')->toContain('Pick a client.');
    });

    it('prints aria-invalid once when the caller passes it too', function () {
        withSelectError('client', 'Pick a client.');

        $invalid = $this->render('<x-strux::select native name="client" aria-invalid="true" :options="[\'1\' => \'Acme\']" />');
        $other = $this->render('<x-strux::select native name="other" aria-invalid="true" :options="[\'1\' => \'Acme\']" />');

        expect(substr_count($invalid, 'aria-invalid='))->toBe(1)
            ->and($other)->toContain('aria-invalid="true"')->and(substr_count($other, 'aria-invalid='))->toBe(1);
    });

    it('merges a caller\'s aria-describedby with its helper\'s', function () {
        $html = $this->render('<x-strux::select native name="client" helperText="Who the work is for." aria-describedby="client-note" :options="[\'1\' => \'Acme\']" />');

        expect($html)->toContain('aria-describedby="client-note select-client-helper"')
            ->and(substr_count($html, 'aria-describedby='))->toBe(1);
    });

    it('dims the chevron and label with the select when disabled', function () {
        $html = $this->render('<x-strux::select native disabled name="client" label="Client" :options="[\'1\' => \'Acme\']" />');

        expect($html)->toMatch('/<select[^>]*class="peer /')
            ->and(substr_count($html, 'peer-disabled:opacity-50'))->toBe(2);
    });
});

describe('select wrappers', function () {
    it('makes select-search and select-expect the select with its search field', function (string $component) {
        $html = $this->render("<x-strux::{$component} name=\"region\" search-placeholder=\"Find a region\" wire:model=\"region\" :options=\"[['value' => 'eu', 'label' => 'eu-west-1', 'description' => 'Ireland']]\" />");

        expect($html)->toContain('x-data="struxSelect"')->toContain('id="select-region"')->toContain('placeholder="Find a region"')
            ->and(tagOf($html, 'x-ref="native"'))->toContain('wire:model="region"')
            ->and(tagOf($html, 'data-value="eu"'))->toContain('data-description="Ireland"');
    })->with(['select-search', 'select-expect']);

    it('makes select-scroll the select', function () {
        $html = $this->render('<x-strux::select-scroll name="tz" value="utc" :options="[\'utc\' => \'UTC\']" />');

        expect($html)->toContain('x-data="struxSelect"')->not->toContain('x-ref="search"')
            ->and(tagOf($html, 'data-value="utc"'))->toContain('aria-selected="true"');
    });
});
