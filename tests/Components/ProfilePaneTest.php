<?php

/*
 * <x-strux::profile-pane> and its parts: the struxDialog drawer and the struxCollapsible sections, the dialog's name, the
 * props and slots, and the docblock examples.
 */

$profilePaneExamples = function (string $file): string {
    $source = (string) file_get_contents(__DIR__ . '/../../resources/views/components/profile-pane/' . $file . '.blade.php');
    preg_match('/\n    Examples\n(.*?)\n--\}\}/s', $source, $match);

    return implode("\n", array_filter(
        explode("\n", $match[1] ?? ''),
        fn (string $line) => ! str_starts_with(ltrim($line), '//'),
    ));
};

$pane = <<<'BLADE'
    <x-strux::profile-pane id="customer-pane" title="Customer">
        <x-slot:header>
            <x-strux::profile-pane.header name="Dana Ruiz" subtitle="Admin at Northwind Labs" initials="DR">
                <x-strux::button size="sm" text="Send Email" />
            </x-strux::profile-pane.header>
        </x-slot:header>
        <x-strux::profile-pane.section title="Contact">
            <x-strux::profile-pane.row label="Email" value="dana@northwind.example" />
        </x-strux::profile-pane.section>
    </x-strux::profile-pane>
BLADE;

describe('profile-pane', function () use ($pane) {
    it('is a struxDialog drawer from the end edge that docks at 2xl', function () use ($pane) {
        $html = $this->render($pane);

        expect($html)
            ->toMatch('/<dialog\s+id="customer-pane"\s+data-slot="profile-pane"\s+data-strux-dialog\s+data-close-at="96rem"\s+x-data="struxDialog"/')
            ->toContain('wire:ignore.self')
            ->toContain('overlay-drawer overlay-drawer-end')
            ->toContain('2xl:block 2xl:translate-none')
            ->not->toMatch('/<dialog[^>]*\sopen[\s>]/');
    });

    it('is a dialog named by its title, which can take focus', function () use ($pane) {
        $html = $this->render($pane);

        expect($html)
            ->toContain('tabindex="-1"')
            ->toContain('aria-labelledby="customer-pane-label"')
            ->toMatch('/<h2\s+id="customer-pane-label"[^>]*>Customer<\/h2>/');
    });

    it('lets a caller name the dialog itself, once', function () {
        $html = $this->render('<x-strux::profile-pane id="p" aria-labelledby="own-title"><x-strux::profile-pane.section title="A">x</x-strux::profile-pane.section></x-strux::profile-pane>');

        expect(substr_count($html, 'aria-labelledby="'))->toBe(2) // the pane's, and the section region's
            ->and($html)->toContain('aria-labelledby="own-title"')
            ->not->toContain('aria-labelledby="p-label"');
    });

    it('has a close button that closes the pane', function () use ($pane) {
        $html = $this->render($pane);

        expect($html)->toMatch('/<button[^>]*aria-label="Close"[^>]*data-strux-close/');
    });

    it('defaults the title to Details and derives a stable id from it', function () {
        $first = $this->render('<x-strux::profile-pane>x</x-strux::profile-pane>');
        $second = $this->render('<x-strux::profile-pane>x</x-strux::profile-pane>');

        expect($first)->toBe($second)
            ->toContain('id="profile-pane-details"')
            ->toMatch('/<h2\s+id="profile-pane-details-label"[^>]*>Details<\/h2>/');
    });

    it('takes its id from the title when none is given', function () {
        expect($this->render('<x-strux::profile-pane title="Customer Record">x</x-strux::profile-pane>'))
            ->toContain('id="profile-pane-customer-record"')
            ->toContain('aria-labelledby="profile-pane-customer-record-label"');
    });

    it('renders a static pane as a named aside, without the overlay or the close button', function () {
        $html = $this->render('<x-strux::profile-pane static id="side" title="Customer" class="w-96">x</x-strux::profile-pane>');

        expect($html)
            ->toMatch('/<aside\s+id="side"\s+data-slot="profile-pane"/')
            ->toContain('aria-labelledby="side-label"')
            ->toContain('w-96')
            ->not->toContain('<dialog')
            ->not->toContain('struxDialog')
            ->not->toContain('tabindex="-1"')
            ->not->toContain('aria-label="Close"');
    });

    it('puts the sections after the header slot', function () use ($pane) {
        $html = $this->render($pane);

        expect($html)->toContain('<div data-slot="profile-pane-sections">')
            ->and(strpos($html, 'Dana Ruiz'))->toBeLessThan(strpos($html, 'profile-pane-sections'));
    });

    it('merges attributes onto the root', function () {
        expect($this->render('<x-strux::profile-pane id="p" class="my-pane" wire:key="pane">x</x-strux::profile-pane>'))
            ->toMatch('/<dialog[^>]*id="p"[^>]*class="[^"]*my-pane[^"]*"[^>]*wire:key="pane"/');
    });
});

describe('profile-pane.header', function () {
    it('shows the name as an h3 under the pane title, with the subtitle', function () {
        $html = $this->render('<x-strux::profile-pane.header name="Dana Ruiz" subtitle="Online" initials="DR" />');

        expect($html)
            ->toMatch('/<h3[^>]*>Dana Ruiz<\/h3>/')
            ->toMatch('/<p[^>]*text-subtle[^>]*>Online<\/p>/')
            ->toContain('DR');
    });

    it('leaves the subtitle and the actions row out when they are empty', function () {
        $html = $this->render('<x-strux::profile-pane.header name="Dana Ruiz" />');

        expect($html)->not->toContain('<p')->not->toContain('*:flex-1');
    });

    it('names the avatar image after the person, or after alt', function () {
        expect($this->render('<x-strux::profile-pane.header name="Dana Ruiz" avatar="/img/dana.jpg" />'))
            ->toContain('src="/img/dana.jpg"')->toContain('alt="Dana Ruiz"')
            ->and($this->render('<x-strux::profile-pane.header name="Dana Ruiz" avatar="/img/dana.jpg" alt="Dana, smiling" />'))
            ->toContain('alt="Dana, smiling"');
    });

    it('does not label initials that sit beside the name', function () {
        expect($this->render('<x-strux::profile-pane.header name="Dana Ruiz" initials="DR" />'))->not->toContain('aria-label');
    });

    it('swaps the avatar for the media slot', function () {
        $html = $this->render('<x-strux::profile-pane.header name="Dana Ruiz" initials="DR"><x-slot:media><span class="custom-media">M</span></x-slot:media></x-strux::profile-pane.header>');

        expect($html)->toContain('custom-media')->not->toContain('>DR<');
    });

    it('puts the actions in a row under the name', function () {
        $html = $this->render('<x-strux::profile-pane.header name="Dana Ruiz"><x-strux::button size="sm" text="Send Email" /></x-strux::profile-pane.header>');

        expect($html)->toContain('*:flex-1')
            ->and(strpos($html, 'Dana Ruiz'))->toBeLessThan(strpos($html, 'Send Email'));
    });
});

describe('profile-pane.section', function () {
    it('is a struxCollapsible section, open by default, with its ids from the title', function () {
        $html = $this->render('<x-strux::profile-pane.section title="User Details">Body</x-strux::profile-pane.section>');

        expect($html)
            ->toMatch('/<div\s+id="profile-pane-section-user-details"\s+x-data="struxCollapsible"\s+data-open="true"/')
            ->toMatch('/<h3>\s*<button/')
            ->toMatch('/<button[^>]*id="profile-pane-section-user-details-toggle"[^>]*x-on:click="toggle"[^>]*x-bind:aria-expanded="open"[^>]*aria-expanded="true"[^>]*aria-controls="profile-pane-section-user-details-collapse"/')
            ->toMatch('/<div\s+id="profile-pane-section-user-details-collapse"\s+role="region"\s+aria-labelledby="profile-pane-section-user-details-toggle"\s+x-show="open"\s+x-collapse\.duration\.200ms/')
            ->toContain('User Details')
            ->toContain('Body')
            ->toContain('group-aria-expanded/toggle:rotate-180')
            ->not->toContain('x-cloak');
    });

    it('starts closed with :open="false", hidden until Alpine starts', function () {
        $html = $this->render('<x-strux::profile-pane.section title="Files" :open="false">Body</x-strux::profile-pane.section>');

        expect($html)
            ->toContain('data-open="false"')
            ->toContain('aria-expanded="false"')
            ->toMatch('/x-show="open"\s+x-collapse\.duration\.200ms\s+x-cloak/');
    });

    it('draws the hairline under the section unless border is false', function () {
        expect($this->render('<x-strux::profile-pane.section title="A">x</x-strux::profile-pane.section>'))->toContain('border-b border-base')
            ->and($this->render('<x-strux::profile-pane.section title="A" :border="false">x</x-strux::profile-pane.section>'))->not->toContain('border-b');
    });

    it('takes an explicit id', function () {
        expect($this->render('<x-strux::profile-pane.section title="A" id="sec-1">x</x-strux::profile-pane.section>'))
            ->toContain('id="sec-1"')->toContain('id="sec-1-toggle"')->toContain('id="sec-1-collapse"');
    });

    it('needs a title', function () {
        $this->render('<x-strux::profile-pane.section>x</x-strux::profile-pane.section>');
    })->throws(ErrorException::class);
});

describe('profile-pane.row', function () {
    it('is a one-pair definition list with a decorative icon', function () {
        $html = $this->render('<x-strux::profile-pane.row icon="phosphor-envelope-simple" label="Email" value="dana@northwind.example" />');

        expect($html)
            ->toMatch('/<dl[^>]*>\s*<dt[^>]*>.*Email.*<\/dt>\s*<dd[^>]*>\s*dana@northwind\.example\s*<\/dd>\s*<\/dl>/s')
            ->toMatch('/<svg[^>]*aria-hidden="true"/');
    });

    it('lets the slot replace the value', function () {
        $html = $this->render('<x-strux::profile-pane.row label="Website" value="ignored"><a href="https://northwind.example">northwind.example</a></x-strux::profile-pane.row>');

        expect($html)->toContain('<a href="https://northwind.example">')->not->toContain('ignored');
    });

    it('renders no icon without one', function () {
        expect($this->render('<x-strux::profile-pane.row label="Email" value="x" />'))->not->toContain('<svg');
    });
});

it('renders the docblock examples', function (string $file, array $expect) use ($profilePaneExamples) {
    $html = $this->render($profilePaneExamples($file), [
        'user' => (object) ['email' => 'dana@northwind.example'],
        'src' => '/img/dana.jpg',
    ]);

    expect($html)->toContain(...$expect);
})->with([
    'pane' => ['index', ['id="customer-pane"', 'Northwind Labs', 'northwind.example', 'dana@northwind.example', '<aside']],
    'header' => ['header', ['Dana Ruiz', 'View Profile', 'Away', 'status']],
    'section' => ['section', ['Contact', 'Shared Files', 'eu-west-1']],
    'row' => ['row', ['dana.ruiz@northwind.example', 'northwind.example', 'Beta Program']],
]);
