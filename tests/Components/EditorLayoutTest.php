<?php

/*
 * <x-strux::editor-layout> and its panes: the height and width props, the slots, the tab and panel ids struxTabs
 * pairs up (through @aware), the ARIA on the tabs and the preview region, and the docblock examples.
 */

if (! function_exists('editorLayoutExamples')) {
    function editorLayoutExamples(string $file): string
    {
        $source = file_get_contents(__DIR__ . '/../../resources/views/components/editor-layout/' . $file);
        preg_match('/\{\{--(.*?)--\}\}/s', $source, $doc);
        $examples = substr($doc[1], strpos($doc[1], 'Examples') + strlen('Examples'));

        return collect(explode("\n", $examples))->reject(fn ($line) => str_starts_with(trim($line), '//'))->implode("\n");
    }
}

describe('editor-layout', function () {
    it('renders a card that fills the viewport under a top bar by default', function () {
        $html = $this->render('<x-strux::editor-layout><p>Panes</p></x-strux::editor-layout>');

        expect($html)
            ->toMatch('/<div class="h-\[calc\(100dvh-62px\)\] lg:h-full [^"]*lg:flex-row[^"]*">\s*<p>Panes<\/p>/')
            ->toContain('rounded-xl border border-base bg-base');
    });

    it('takes its height from the height prop and extra attributes on the root', function () {
        $html = $this->render('<x-strux::editor-layout height="h-[640px]" class="mt-4" data-test="editor" />');

        expect($html)->toContain('class="h-[640px] ')->toContain('mt-4')->toContain('data-test="editor"')->not->toContain('100dvh');
    });
});

describe('editor-layout.form', function () {
    it('renders the header, a labelled tab list with the form id, and the body', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::editor-layout.form id="release-notes">
                <x-slot:header><x-strux::editor-layout.meta label="Created" value="2026-11-18 09:40 UTC" /></x-slot:header>
                <x-slot:tabs>
                    <x-strux::editor-layout.tab name="content" active>Content</x-strux::editor-layout.tab>
                    <x-strux::editor-layout.tab name="settings">Settings</x-strux::editor-layout.tab>
                </x-slot:tabs>
                <x-strux::editor-layout.panel name="content" active>Body</x-strux::editor-layout.panel>
                <x-strux::editor-layout.panel name="settings">More</x-strux::editor-layout.panel>
            </x-strux::editor-layout.form>
        BLADE);

        expect($html)
            ->toContain('Created:')
            ->toMatch('/^<div\s+x-data="struxTabs" data-strux-tabs/')
            ->toMatch('/<div\s+id="release-notes"\s+role="tablist"\s+aria-label="Editor sections"\s+aria-orientation="horizontal"\s+x-on:keydown="tabsMove"/')
            ->toContain('window.Alpine.data(\'struxTabs\'')
            ->toContain('id="release-notes-tab-content"')
            ->toContain('id="release-notes-panel-settings"')
            ->toContain('Body');
    });

    it('takes the tab list name and the column width from props', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::editor-layout.form id="e" width="lg:w-96" tabs-label="Release sections">
                <x-slot:tabs><x-strux::editor-layout.tab name="a" active>A</x-strux::editor-layout.tab></x-slot:tabs>
            </x-strux::editor-layout.form>
        BLADE);

        expect($html)->toContain('aria-label="Release sections"')->toContain('lg:w-96')->not->toContain('lg:w-120');
    });

    it('defaults to a 120 column and leaves out the header and tabs when they are not given', function () {
        $html = $this->render('<x-strux::editor-layout.form><form>Fields</form></x-strux::editor-layout.form>');

        expect($html)->toContain('lg:w-120')->toContain('<form>Fields</form>')->not->toContain('role="tablist"')->not->toContain('Created');
    });

    it('pairs tabs and panels on the editor prefix when there is no id', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::editor-layout.form>
                <x-slot:tabs><x-strux::editor-layout.tab name="content" active>Content</x-strux::editor-layout.tab></x-slot:tabs>
                <x-strux::editor-layout.panel name="content" active>Body</x-strux::editor-layout.panel>
            </x-strux::editor-layout.form>
        BLADE);

        expect($html)
            ->toMatch('/id="editor"\s+role="tablist"/')
            ->toContain('id="editor-tab-content"')
            ->toContain('aria-controls="editor-panel-content"')
            ->toContain('id="editor-panel-content"')
            ->toContain('aria-labelledby="editor-tab-content"');
    });
});

describe('editor-layout.tab and panel', function () {
    it('renders a tab pointing at its panel, active or not, bound to struxTabs', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::editor-layout.form id="post">
                <x-slot:tabs>
                    <x-strux::editor-layout.tab name="content" active>Content</x-strux::editor-layout.tab>
                    <x-strux::editor-layout.tab name="seo">SEO</x-strux::editor-layout.tab>
                </x-slot:tabs>
            </x-strux::editor-layout.form>
        BLADE);

        expect($html)
            ->toMatch('/<button\s+type="button"\s+id="post-tab-content"\s+role="tab"\s+aria-selected="true"\s+aria-controls="post-panel-content"\s+tabindex="0"\s+x-on:click="tabsSelect"\s+x-bind:aria-selected="tabsAriaSelected"\s+x-bind:tabindex="tabsTabStop"/')
            ->toMatch('/id="post-tab-seo"\s+role="tab"\s+aria-selected="false"\s+aria-controls="post-panel-seo"\s+tabindex="-1"/')
            ->toContain('aria-selected:border-primary-active')
            ->not->toContain('hs-tab')
            ->toContain('Content')
            ->toContain('SEO');
    });

    it('renders panels labelled by their tab, hidden unless active', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::editor-layout.form id="post">
                <x-strux::editor-layout.panel name="content" active>Body</x-strux::editor-layout.panel>
                <x-strux::editor-layout.panel name="seo" data-test="seo">Meta</x-strux::editor-layout.panel>
            </x-strux::editor-layout.form>
        BLADE);

        expect($html)
            ->toMatch('/<div\s+id="post-panel-content"\s+role="tabpanel"\s+aria-labelledby="post-tab-content"[^>]*>\s*Body/')
            ->not->toMatch('/id="post-panel-content"[^>]*\shidden[\s>]/')
            ->toMatch('/<div\s+id="post-panel-seo"\s+role="tabpanel"\s+aria-labelledby="post-tab-seo"\s+hidden\s+x-bind:hidden="tabsPanelHidden"\s+x-bind:tabindex="tabsPanelStop"\s+class="[^"]*" data-test="seo"\s*>\s*Meta/');
    });
});

describe('editor-layout.preview, toolbar and meta', function () {
    it('renders the preview as a focusable region named Preview, with the default padding', function () {
        $html = $this->render('<x-strux::editor-layout.preview><h1>Release 4.2.0</h1></x-strux::editor-layout.preview>');

        expect($html)
            ->toContain('role="region"')
            ->toContain('aria-label="Preview"')
            ->toContain('tabindex="0"')
            ->toContain('lg:overflow-y-auto')
            ->toMatch('/<div class="p-4 lg:p-10 pt-0 lg:pt-0">\s*<h1>Release 4.2.0<\/h1>/');
    });

    it('takes its padding and its name from the caller', function () {
        $html = $this->render('<x-strux::editor-layout.preview padding="p-4" aria-label="Email preview">x</x-strux::editor-layout.preview>');

        expect($html)->toContain('<div class="p-4">')->toContain('aria-label="Email preview"')->not->toContain('aria-label="Preview"');
    });

    it('renders a sticky toolbar with the slot at the start and actions at the end', function () {
        $with = $this->render(<<<'BLADE'
            <x-strux::editor-layout.toolbar>
                <span>Lead</span>
                <x-slot:actions><span>Publish</span></x-slot:actions>
            </x-strux::editor-layout.toolbar>
        BLADE);
        $without = $this->render('<x-strux::editor-layout.toolbar><span>Lead</span></x-strux::editor-layout.toolbar>');

        expect($with)->toContain('sticky top-0')->toMatch('/<span>Lead<\/span>.*<div class="ms-auto[^"]*">\s*<span>Publish<\/span>/s')
            ->and($without)->not->toContain('ms-auto');
    });

    it('renders a label with a colon and a value, the slot winning over the value', function () {
        $value = $this->render('<x-strux::editor-layout.meta label="Status" value="Draft" />');
        $slot = $this->render('<x-strux::editor-layout.meta label="Status" value="Ignored"><b>Live</b></x-strux::editor-layout.meta>');

        expect($value)->toMatch('/<span class="font-normal text-subtle">Status:<\/span>\s*<span class="text-default">Draft<\/span>/')
            ->and($slot)->toContain('<b>Live</b>')->not->toContain('Ignored');
    });
});

it('renders the docblock examples', function (string $file) {
    expect($this->render(editorLayoutExamples($file)))->not->toBeEmpty();
})->with(['index.blade.php', 'form.blade.php', 'tab.blade.php', 'panel.blade.php', 'preview.blade.php', 'toolbar.blade.php', 'meta.blade.php']);
