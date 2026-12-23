<?php

/*
 * What bin/docs-screenshots.mjs captures for the documentation (`npm run docs:screenshots`).
 *
 * Every component page in docs/components/ gets a screenshot of the first example in its component's docblock, in
 * light and dark mode, written to docs/images/components/<page>-light.webp and -dark.webp, and bin/docs-components
 * puts it at the top of the page. A page is listed under `components` only when it needs more than that.
 *
 * Plain data: bin/docs-components reads it too (the captions, and the pages that skip), so keep closures and calls
 * out of it. Blade in `setup` and `blade` runs when the page renders.
 *
 *   skip       why the page has no screenshot: its component draws nothing. tests/DocsComponentsTest.php fails on a
 *              page without a screenshot that isn't skipped here.
 *   examples   the examples to render, by their place in the docblock's Examples (from 0), stacked. Default [0].
 *              Add one when it shows what the first doesn't (a variant, a state).
 *   setup      Blade before the examples: an @php block giving the variables they use, as a controller would.
 *   blade      Blade to render instead of the examples, when they can't render on their own ($this->table).
 *   file       the same, from a file in this folder.
 *   width      the frame's width in CSS pixels. Default 640, near the docs' text column; 1280 for a page-wide
 *              component, shown scaled down.
 *   full       the whole window, uncropped, for a layout that fills it (`viewport` sets its size).
 *   pose       steps run before the capture, in order: ['click', selector], ['hover', selector],
 *              ['focus', selector], ['press', key], ['event', name, detail] (a window CustomEvent), ['wait', ms].
 *              For the components whose open state is the point: a menu open, a dialog shown.
 *   crop       a selector: crop to what it finds, not to everything the example draws (a dialog, not its trigger).
 *   caption    the caption under the screenshot. Default: the rendered examples' own captions, or the tag's name.
 *
 * `pages` are whole pages, not components, each a Blade `file` in this folder, captured the same way to `out` on
 * every run. `split` names a file for light and dark in one picture, split on a diagonal.
 */

return [
    // The docs site's accent (docs/docs.json), so the screenshots match the page around them. The package's own
    // default is purple; a product picks its accent in config/starstrux.php.
    'accent' => 'blue',

    'components' => [
        // Components that draw nothing: no screenshot.
        'disclosure' => ['skip' => 'A script: the Alpine component behind disclosures. It draws nothing of its own.'],
        'dismiss' => ['skip' => 'A script: the close buttons\' Alpine component. It draws nothing of its own.'],
        'floating' => ['skip' => 'A script: the placement menus, tooltips, popovers and the select share. It draws nothing of its own.'],
        'overlay' => ['skip' => 'A script: the dialog engine behind every overlay. It draws nothing of its own.'],
        'theme' => ['skip' => 'A <style> tag of CSS variables. It draws nothing of its own.'],

        // Small parts, several examples side by side.
        'avatar' => ['examples' => [0, 1, 2, 3, 4], 'layout' => 'row', 'caption' => 'An image, initials, an online status, a busy dot and the generic person.'],
        'avatar-group' => ['class' => 'flex flex-col items-start gap-4'],
        'badge' => ['class' => 'flex flex-wrap items-center gap-2'],
        'button' => ['class' => 'flex flex-wrap items-center gap-3'],
        'breadcrumb' => ['examples' => [0, 1, 2]],
        'checkbox' => ['examples' => [0, 1, 3]],
        'logo' => ['class' => 'flex flex-wrap items-center gap-8', 'caption' => 'The app\'s name, larger, and the app\'s own wordmark in the slot.'],
        'text-link' => ['class' => 'flex flex-wrap items-center gap-6'],
        'range-slider' => ['examples' => [0, 1]],
        'code-block' => ['examples' => [0, 1]],
        'empty-stat' => ['examples' => [0, 1], 'layout' => 'row', 'width' => 720],
        'input' => ['examples' => [0, 1, 4, 5], 'width' => 420],
        'navs' => ['examples' => [0, 1, 2]],
        'progress' => ['examples' => [0, 1]],
        'radio' => ['examples' => [0, 1]],
        'switch' => ['examples' => [1, 2, 3]],
        'tabs' => ['examples' => [0, 1]],
        'textarea' => ['width' => 420],
        'select-expect' => [
            'width' => 420,
            'setup' => "@php \$users = [['value' => 1, 'label' => 'Dana Ruiz', 'description' => 'dana.ruiz@redshirt.example'], ['value' => 2, 'label' => 'Ravi Menon', 'description' => 'ravi@redshirt.example']]; @endphp",
        ],
        'select-scroll' => ['width' => 420],
        'select-search' => ['width' => 420],
        'layouts-error' => ['examples' => [1], 'width' => 960, 'full' => true, 'viewport' => [960, 600], 'caption' => 'The page for a status with none of its own: 402, Payment Required.'],
        'profile-pane' => ['examples' => [1], 'width' => 420],

        // Open: the menu, the dialog or the tip is the point.
        'dropdown' => ['pose' => [['click', '[aria-haspopup="menu"]']]],
        // The last of the example's selects, so its list hangs over the page, not over the next one.
        'select' => ['width' => 420, 'pose' => [['click', '#select-plan']]],
        // The whole window, the column's width: the dialog over the dimmed page, its trigger behind it.
        'modal' => ['pose' => [['click', '[data-strux-open="confirm-delete"]']], 'full' => true, 'viewport' => [712, 220], 'caption' => 'A confirmation, opened by its trigger, over the dimmed page.'],
        'tooltip' => ['pose' => [['hover', 'button'], ['wait', 400]], 'caption' => 'A tooltip on hover.'],
        'popover' => ['pose' => [['click', 'button']]],
        'mega-menu' => ['pose' => [['click', 'button']]],
        'org-switcher' => ['width' => 300, 'pose' => [['click', 'button']]],

        // Wider than the docs' column: a wider frame, shown scaled down.
        'data-table' => ['width' => 960],
        'detail-layout' => ['width' => 960],
        'editor-layout' => ['width' => 1024],
        'empty-actions' => ['width' => 960],
        'layouts-footer' => ['width' => 960],
        'settings-row' => ['width' => 900],
        'stats-table' => ['width' => 900],

        // The shell's columns run the window's height: a shorter window, cropped to them.
        'app-sidebar' => ['viewport' => [1280, 560], 'crop' => 'aside'],
        'sidebar' => ['viewport' => [1280, 420]],
        'sidebar-icon' => ['viewport' => [1280, 420]],

        // Page-wide: the page's width, shown scaled down.
        // The header alone at 960, not the page's 1280: a strip that wide shrinks its text past reading in the column.
        'page-header' => ['examples' => [2], 'width' => 960],
        'page-body' => ['file' => 'pages/record-page.blade.php', 'width' => 1280, 'full' => true, 'caption' => 'A record page: under its header, the page body holds its cards.'],
        'kanban' => ['width' => 1280],
        'page-tabs' => ['pose' => [['wait', 1500]]], // its open panel's chart animates in
        'layouts-guest' => [
            'width' => 960,
            'full' => true,
            'viewport' => [960, 640],
            'blade' => <<<'BLADE'
                <x-strux::layouts.guest title="Sign In">
                    <x-slot:content>
                        <x-strux::card>
                            <x-strux::card.header>
                                <x-strux::card.title>Sign In to Redshirt Systems</x-strux::card.title>
                                <x-strux::card.description>Use your work email. We'll send you a link.</x-strux::card.description>
                            </x-strux::card.header>
                            <x-strux::card.body class="flex flex-col gap-4">
                                <x-strux::input name="email" type="email" label="Work Email" value="dana.ruiz@redshirt.example" />
                                <x-strux::button text="Email Me a Link" block />
                            </x-strux::card.body>
                        </x-strux::card>
                    </x-slot:content>
                </x-strux::layouts.guest>
                BLADE,
        ],
        'layouts-app' => ['file' => 'pages/list-page.blade.php', 'width' => 1280, 'full' => true, 'caption' => 'The shell: the icon rail and section nav, then the page, here a list.'],

        // No examples in the docblock: the one in its notes, or the call an app makes.
        'chart' => [
            'blade' => <<<'BLADE'
                <x-strux::card>
                    <x-strux::card.header>
                        <x-strux::card.title>Joiners and Leavers</x-strux::card.title>
                        <x-strux::card.description>Last 30 days</x-strux::card.description>
                    </x-strux::card.header>
                    <x-strux::card.body>
                        <x-strux::chart
                            type="bar"
                            label="Joiners and leavers per week, last 30 days"
                            :labels="['Nov 23', 'Nov 30', 'Dec 7', 'Dec 14']"
                            :series="[
                                ['name' => 'Joiners', 'data' => [12, 9, 15, 7], 'color' => 'success'],
                                ['name' => 'Leavers', 'data' => [4, 6, 3, 5], 'color' => 'danger'],
                            ]"
                            integer
                        />
                    </x-strux::card.body>
                </x-strux::card>
                BLADE,
            'pose' => [['wait', 1500]], // Chart.js animates its redraw when the mode switches
            'caption' => 'A bar chart in a card: joiners and leavers per week.',
        ],
        'flow' => [
            'width' => 900,
            'blade' => <<<'BLADE'
                @php
                    $graph = \BoldlyGrow\Starstrux\Flow\FlowGraph::make()
                        ->column('conditions', 'Conditions')->column('rules', 'Rules')->column('group', 'Group')
                        ->node('c1', 'Department is Engineering', ['variant' => 'chip', 'column' => 'conditions', 'icon' => 'phosphor-tag'])
                        ->node('c2', 'Location is London', ['variant' => 'chip', 'column' => 'conditions', 'icon' => 'phosphor-map-pin'])
                        ->node('any', 'Any Rule', ['variant' => 'junction', 'column' => 'rules'])
                        ->node('eng', 'eng-all', ['column' => 'group', 'href' => '/groups/eng-all', 'badges' => [['text' => 'Writes All', 'tone' => 'success']]])
                        ->edge('c1', 'any', ['label' => '212 People'])
                        ->edge('c2', 'any', ['label' => '48 People'])
                        ->edge('any', 'eng')
                        ->legend('solid', 'Granted by a rule');
                @endphp
                <x-strux::flow :graph="$graph" label="How access to eng-all is decided" :height="360" mode="static">
                    <x-slot:summary>Two conditions, one rule, 260 people granted.</x-slot:summary>
                </x-strux::flow>
                BLADE,
            'caption' => 'A static diagram: two conditions feeding a rule that grants a group.',
        ],
        // The chart is the app's: the card's slot, filled the way a dashboard fills it.
        'marketshare-card' => [
            'blade' => <<<'BLADE'
                <x-strux::marketshare-card title="Tenants by Plan">
                    <x-strux::chart type="donut" label="Tenants by plan" :labels="['Scale', 'Growth', 'Starter']" :series="[['name' => 'Tenants', 'data' => [38, 44, 18]]]" :legend="false" :height="200" />
                    <x-slot:legend>
                        <x-strux::marketshare-card.legend-item color="primary">Scale</x-strux::marketshare-card.legend-item>
                        <x-strux::marketshare-card.legend-item color="6">Growth</x-strux::marketshare-card.legend-item>
                        <x-strux::marketshare-card.legend-item color="5">Starter</x-strux::marketshare-card.legend-item>
                    </x-slot:legend>
                    <x-slot:footer>
                        <x-strux::card.link href="/reports/plans">View Full Report</x-strux::card.link>
                    </x-slot:footer>
                </x-strux::marketshare-card>
                BLADE,
            'pose' => [['wait', 1500]], // Chart.js animates its redraw when the mode switches
            'caption' => 'Tenants by plan, with a donut chart in its slot.',
        ],
        // One embed; the screenshot draws a placeholder for the video, not the video's own frame.
        'video-embed' => [
            'blade' => '<x-strux::video-embed youtube="NRBbqUlSkMo" title="Product tour" />',
            'caption' => 'A YouTube embed, its frame and corners. The video is a placeholder here.',
        ],
        'toast' => [
            'blade' => '<x-strux::toast.container />',
            'pose' => [
                ['event', 'strux-toast', ['status' => 'success', 'title' => 'Settings Saved', 'persistent' => true]],
                ['event', 'strux-toast', ['status' => 'info', 'title' => 'Sync Started', 'body' => 'The first sync takes a few minutes.', 'persistent' => true]],
            ],
            'caption' => 'Two toasts: a success and an info with a body.',
        ],
    ],

    // Whole pages, not components: the docs home page's picture (docs/index.mdx), a record page in light and dark,
    // split on a diagonal. Its two captures stay in the build folder; the split is the image the page shows.
    'pages' => [
        'home' => [
            'file' => 'pages/record-page.blade.php',
            'width' => 1280,
            'full' => true,
            'out' => 'tests/Browser/build/screenshots/home/record',
            'split' => 'docs/images/home/record-split.webp',
        ],
    ],
];
