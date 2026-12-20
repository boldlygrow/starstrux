<?php

/*
 * <x-strux::modal> and the dialog engine behind every Starstrux overlay (<x-strux::overlay.script>): a native <dialog>
 * run by the struxDialog Alpine component, its name, its triggers, and the CSS that animates it.
 */

describe('modal', function () {
    it('is a native dialog run by struxDialog, named by its header title', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::modal id="change-mode">
                <x-strux::modal.header divider title="Change Mode" />
                <x-strux::modal.body>Body</x-strux::modal.body>
            </x-strux::modal>
        BLADE);

        expect($html)
            ->toMatch('/<dialog\s+id="change-mode"\s+data-slot="modal"\s+data-strux-dialog\s+data-backdrop="self"\s+x-data="struxDialog"/')
            ->toContain('x-on:close="closed"')
            ->toContain('x-on:keydown="keydown"')
            ->toContain('x-on:pointerdown="press"')
            ->toContain('x-on:click="release"')
            ->toContain('wire:ignore.self')
            ->toContain('tabindex="-1"')
            ->toContain('aria-labelledby="change-mode-label"')
            ->toContain('overlay-dialog overlay-modal')
            ->toMatch('/<h2\s+id="change-mode-label"[^>]*>Change Mode<\/h2>/')
            ->not->toMatch('/<dialog[^>]*\sopen[\s>]/');
    });

    it('lets a caller name the dialog with its own label, once', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::modal id="add-rule" aria-labelledby="add-rule-title">
                <x-strux::modal.header><h2 id="add-rule-title">Add Rule</h2></x-strux::modal.header>
            </x-strux::modal>
        BLADE);

        expect(substr_count($html, 'aria-labelledby='))->toBe(1)
            ->and($html)->toContain('aria-labelledby="add-rule-title"')
            ->and($html)->not->toContain('add-rule-label');
    });

    it('takes a role, such as alertdialog, from the caller', function () {
        expect($this->render('<x-strux::modal id="m" role="alertdialog">x</x-strux::modal>'))->toMatch('/<dialog[^>]*role="alertdialog"/');
    });

    it('keeps a header that writes its own heading', function () {
        $html = $this->render('<x-strux::modal id="m"><x-strux::modal.header><h2 id="m-label">Rename</h2></x-strux::modal.header></x-strux::modal>');

        expect(substr_count($html, '<h2'))->toBe(1)->and($html)->toContain('<h2 id="m-label">Rename</h2>');
    });

    it('sizes the panel', function (string $size, string $class) {
        expect($this->render('<x-strux::modal id="m" size="' . $size . '">x</x-strux::modal>'))->toContain($class);
    })->with([['sm', 'sm:max-w-sm'], ['md', 'sm:max-w-lg'], ['lg', 'sm:max-w-2xl'], ['xl', 'sm:max-w-4xl']]);

    it('keeps the legacy modal.alt opening and closing as a struxDialog', function () {
        $html = $this->render('<x-strux::modal.alt id="legacy" title="Old">Body</x-strux::modal.alt>');

        expect($html)->toMatch('/<dialog id="legacy" data-strux-dialog[^>]*x-data="struxDialog"/')
            ->toMatch('/<button[^>]*aria-label="Close"[^>]*data-strux-close>/');
    });
});

describe('overlay.script', function () {
    it('is loaded on the app layout and by the modal, with the CSP nonce', function () {
        $layout = (string) file_get_contents(__DIR__ . '/../../resources/views/components/layouts/app/index.blade.php');

        expect($layout)->toContain('<x-strux::overlay.script />')
            ->not->toContain('command-palette.script')
            ->and($this->render('<x-strux::modal id="m">x</x-strux::modal>'))->toContain('<script nonce="test-nonce">');
    });

    it('registers the Alpine components and the triggers, guarded so it runs once', function () {
        $script = $this->render('<x-strux::overlay.script />');

        expect($script)
            ->toContain("window.Alpine.data('struxDialog'")
            ->toContain("window.Alpine.data('struxCollapsible'")
            ->toContain("window.Alpine.data('struxMinify'")
            ->toContain('if (window.__struxDialog) {')
            ->toContain("document.addEventListener('alpine:init', registerComponents)")
            ->toContain('dialog.showModal()')
            ->toContain("closest('[data-strux-open]')")
            ->toContain("closest('[data-strux-close]')")
            ->toContain("closest('[data-hs-overlay]')")
            ->toContain("window.addEventListener('strux-open-dialog'")
            ->toContain("window.addEventListener('strux-close-dialog'")
            ->toContain("'strux-dialog-opened'")
            ->toContain("'strux-dialog-closed'")
            ->not->toContain('$hsOverlayCollection')
            ->not->toContain('.hs.overlay');
    });

    it('animates and dims with overlay.css, imported by the index', function () {
        $css = (string) file_get_contents(__DIR__ . '/../../resources/css/components/overlay.css');

        expect((string) file_get_contents(__DIR__ . '/../../resources/css/index.css'))->toContain("@import './components/overlay.css';")
            ->and($css)->toContain('.overlay-dialog::backdrop')
            ->toContain('@starting-style')
            ->toContain(':root:has(.overlay-dialog:modal)')
            ->toContain('prefers-reduced-motion')
            ->not->toMatch('/\b(2[0-9][1-9]|[3-9]\d\d)ms\b/');
    });
});

describe('triggers', function () {
    it('opens a dialog from the trigger components with data-strux-open', function () {
        expect($this->render('<x-strux::org-list.item name="Northwind" leave-modal="#leave" />'))->toContain('data-strux-open="leave"')
            ->and($this->render('<x-strux::action-links.item label="Restart" data-strux-open="restart" aria-haspopup="dialog" />'))
            ->toMatch('/<button\s+type="button"[^>]*data-strux-open="restart" aria-haspopup="dialog"/');
    });

    it('leaves no Preline overlay in the overlay family', function () {
        $files = ['modal/index', 'modal/header', 'modal/footer', 'modal/alt', 'sidebar/index', 'sidebar/group', 'sidebar/item',
            'sidebar-icon/index', 'profile-pane/index', 'profile-pane/section', 'action-links/index', 'action-links/item',
            'member-list/page', 'org-list/item', 'team-table/toolbar', 'video-card/index', 'layouts/error/index', 'layouts/guest'];
        foreach ($files as $file) {
            $source = (string) file_get_contents(__DIR__ . '/../../resources/views/components/' . $file . '.blade.php');
            // A docblock may name the deprecated trigger; the markup may not use Preline
            $markup = preg_replace('/\{\{--.*?--\}\}/s', '', $source);
            expect($markup)->not->toMatch('/hs-overlay|hs-accordion|data-hs-|--auto-close|--opened/', $file);
        }
    });
});
