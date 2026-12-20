<?php

/*
 * <x-strux::member-list> and its parts: the list and rows, the status label, the count tile, the Preline role picker,
 * the members table and the members card.
 */

describe('member-list', function () {
    it('renders a header with the title, description and actions above the rows', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::member-list title="Workspace Members" description="People who can open this workspace." id="members">
                <x-slot:actions><button type="button">Invite</button></x-slot:actions>
                <div data-test="row">Row</div>
            </x-strux::member-list>
        BLADE);

        expect($html)
            ->toMatch('/<div id="members">/')
            ->toMatch('/<p[^>]*>Workspace Members<\/p>\s*<p[^>]*text-subtle[^>]*>People who can open this workspace\.<\/p>/')
            ->toMatch('/<button type="button">Invite<\/button>.*data-test="row"/s');
    });

    it('renders only the rows without a title, description or actions', function () {
        $html = $this->render('<x-strux::member-list><div data-test="row">Row</div></x-strux::member-list>');

        expect($html)->not->toContain('<p')->toContain('data-test="row"');
    });
});

describe('member-list.item', function () {
    it('shows the name, a note, the email and a decorative round avatar', function () {
        $html = $this->render('<x-strux::member-list.item name="Dana Whitfield" email="dana@northwind.example" avatar="/img/people/dana.jpg" meta="(you)" />');

        expect($html)
            ->toMatch('/<p[^>]*>\s*Dana Whitfield\s*<span[^>]*>\(you\)<\/span>/')
            ->toContain('dana@northwind.example')
            ->toMatch('/<span[^>]*aria-hidden="true">\s*<img class="[^"]*\brounded-full\b[^"]*" src="\/img\/people\/dana\.jpg" alt=""/');
    });

    it('takes initials from the first two words of the name when none are given', function () {
        expect($this->render('<x-strux::member-list.item name="  ravi   kumar menon " />'))->toMatch('/>\s*RK\s*</')
            ->and($this->render('<x-strux::member-list.item name="Émile Zola" />'))->toMatch('/>\s*ÉZ\s*</')
            ->and($this->render('<x-strux::member-list.item name="Mei" initials="MT" />'))->toMatch('/>\s*MT\s*</');
    });

    it('shows the role as text when the slot is empty', function () {
        expect($this->render('<x-strux::member-list.item name="Ravi Menon" role="Can view" />'))
            ->toMatch('/<span[^>]*>Can view<\/span>/');
    });

    it('lets the slot win over the role', function () {
        $html = $this->render('<x-strux::member-list.item name="Mei Tanaka" role="Can view"><button type="button">Remove</button></x-strux::member-list.item>');

        expect($html)->toContain('<button type="button">Remove</button>')->not->toContain('Can view');
    });

    it('merges attributes onto the row', function () {
        expect($this->render('<x-strux::member-list.item name="A" class="bg-muted" wire:key="m-1" />'))
            ->toMatch('/<div class="[^"]*\bbg-muted\b"[^>]*wire:key="m-1"/');
    });
});

describe('member-list.status', function () {
    it('reads active as the success tone and anything else as neutral, with a dot', function () {
        expect($this->render('<x-strux::member-list.status variant="active">Active</x-strux::member-list.status>'))
            ->toContain('bg-green-100')
            ->toMatch('/<span class="[^"]*\bbg-current\b[^"]*" aria-hidden="true"><\/span>/')
            ->toContain('Active')
            ->and($this->render('<x-strux::member-list.status>Inactive</x-strux::member-list.status>'))
            ->toContain('bg-surface')
            ->not->toContain('bg-green-100')
            ->and($this->render('<x-strux::member-list.status variant="suspended">Suspended</x-strux::member-list.status>'))
            ->not->toContain('bg-green-100');
    });

    it('passes attributes to the badge', function () {
        expect($this->render('<x-strux::member-list.status variant="active" class="ms-2" data-state="active">Active</x-strux::member-list.status>'))
            ->toMatch('/<span\s+class="[^"]*\bms-2\b"[^>]*data-state="active"/');
    });
});

describe('member-list.stat', function () {
    it('renders a small card with the label above the count', function () {
        $html = $this->render('<x-strux::member-list.stat count="12" label="Admins" class="min-w-40" />');

        expect($html)
            ->toMatch('/data-slot="card"\s+data-size="sm"[^>]*class="[^"]*\bmin-w-40\b/')
            ->toMatch('/<span>Admins<\/span>.*<p[^>]*\btabular-nums\b[^>]*>12<\/p>/s')
            ->not->toContain('struxTooltip');
    });

    it('explains the label through a focusable info button named by the tooltip', function () {
        $html = $this->render('<x-strux::member-list.stat count="5" label="Limited Access" tooltip="Limited access members only see the projects shared with them." />');

        expect($html)
            ->toContain('x-data="struxTooltip"')
            ->toMatch('/<button\s+type="button"\s+class="[^"]*"\s+aria-label="Limited access members only see the projects shared with them\."/')
            ->toMatch('/role="tooltip"[^>]*>\s*Limited access members only see the projects shared with them\./');
    });

    it('stacks the avatars slot in an avatar group', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::member-list.stat count="2" label="Admins">
                <x-slot:avatars>
                    <x-strux::avatar shape="circle" initials="DW" size="xs" />
                    <x-strux::avatar shape="circle" initials="RM" size="xs" />
                </x-slot:avatars>
            </x-strux::member-list.stat>
        BLADE);

        expect($html)->toContain('-space-x-2')->toContain('DW')->toContain('RM');
    });
});

describe('member-list.role-select', function () {
    // The opening tag of the first element carrying an attribute
    $tag = function (string $html, string $needle): string {
        preg_match('/<[a-z]+\b[^>]*' . preg_quote($needle, '/') . '[^>]*>/s', $html, $m);

        return $m[0] ?? '';
    };

    it('renders a combobox over a hidden native select, run by struxSelect', function () use ($tag) {
        $html = $this->render('<x-strux::member-list.role-select name="roles[dana]" />');

        expect($html)->toContain('x-data="struxSelect"')->toContain('data-align="end"')->not->toContain('data-hs-select')
            ->toMatch('/<select\s+x-ref="native"\s+name="roles\[dana\]"\s+aria-label="Change role"\s+aria-hidden="true"\s+tabindex="-1"/')
            ->toContain('<option value="" data-placeholder>Choose</option>')
            ->toContain('<option value="Can view" >Can view</option>')
            ->toContain('<option value="Can edit" >Can edit</option>')
            ->toContain('<option value="Admin" >Admin</option>')
            ->toContain('<span class="truncate" data-placeholder>Select option...</span>')
            ->and($tag($html, 'role="listbox"'))->toContain('id="role-select-roles-dana-listbox"')
            ->and($tag($html, 'data-value="Admin"'))->toContain('role="option"')->toContain('aria-selected="false"');
    });

    it('names the combobox with the hidden label; it reads its value itself', function () use ($tag) {
        $html = $this->render('<x-strux::member-list.role-select name="roles[dana]" />');

        expect($html)->toContain('<span id="role-select-roles-dana-label" class="sr-only">Change role</span>')
            ->and($tag($html, 'role="combobox"'))
            ->toContain('id="role-select-roles-dana-toggle"')
            ->toContain('aria-labelledby="role-select-roles-dana-label"')
            ->toContain('aria-expanded="false"')
            ->toContain('aria-controls="role-select-roles-dana-listbox"');
    });

    it('bases the ids on the select\'s own id when it has one', function () use ($tag) {
        $html = $this->render('<x-strux::member-list.role-select name="role" id="dana-role" />');

        expect($html)->toContain('id="dana-role-label"')->toContain('id="dana-role"')
            ->and($tag($html, 'role="combobox"'))->toContain('id="dana-role-toggle"')->toContain('aria-labelledby="dana-role-label"');
    });

    it('takes the label and placeholder from props, and still accepts viewport', function () {
        $html = $this->render('<x-strux::member-list.role-select name="role" label="Role for Dana" placeholder="Pick a role" viewport="#invite-members-body" />');

        expect($html)->toContain('aria-label="Role for Dana"')->toContain('>Role for Dana</span>')
            ->toContain('data-placeholder="Pick a role"')->not->toContain('invite-members-body');
    });

    it('accepts value and label pairs and selects the value', function () use ($tag) {
        $html = $this->render(
            '<x-strux::member-list.role-select name="role" :options="$options" value="editor" />',
            ['options' => ['viewer' => 'Can view', 'editor' => 'Can edit', 'admin' => 'Admin']],
        );

        expect($html)
            ->toContain('<option value="viewer" >Can view</option>')
            ->toContain('<option value="editor" selected>Can edit</option>')
            ->toContain('<option value="admin" >Admin</option>')
            ->toContain('<span class="truncate">Can edit</span>')
            ->and($tag($html, 'data-value="editor"'))->toContain('aria-selected="true"');
    });

    it('selects a plain-list option by its label, and nothing without a value', function () {
        expect($this->render('<x-strux::member-list.role-select name="role" value="Admin" />'))
            ->toContain('<option value="Admin" selected>Admin</option>')
            ->and($this->render('<x-strux::member-list.role-select name="role" :options="[0 => \'0\', 1 => \'1\']" />'))
            ->not->toMatch('/<option[^>]*\bselected\b/');
    });

    it('puts class on the wrapper and every other attribute on the select', function () {
        $html = $this->render('<x-strux::member-list.role-select name="role" class="ms-2" wire:model.live="roles.4" />');

        expect($html)
            ->toMatch('/<div\s+class="relative shrink-0 ms-2"\s+x-data="struxSelect"/')
            ->toMatch('/<select[^>]*x-on:focus="selectFocusTrigger"\s+wire:model\.live="roles\.4"/');
    });

    it('escapes text with quotes and markup', function () {
        $html = $this->render('<x-strux::member-list.role-select name="role" :placeholder="$text" />', ['text' => 'Who\'s this "role"? <b>&</b>']);

        expect($html)->not->toContain('<b>')->toContain('data-placeholder="Who&#039;s this &quot;role&quot;? &lt;b&gt;&amp;&lt;/b&gt;"');
    });
});

describe('member-list.table', function () {
    it('renders the default column headers with scope="col" and the rows in the body', function () {
        $html = $this->render('<x-strux::member-list.table aria-label="Members"><tr data-test="row"></tr></x-strux::member-list.table>');

        expect($html)
            ->toMatch('/<table class="[^"]*" aria-label="Members">/')
            ->toMatch('/<tbody[^>]*>\s*<tr data-test="row"><\/tr>\s*<\/tbody>/');

        preg_match_all('/<th scope="col"[^>]*>([^<]+)<\/th>/', $html, $headers);

        expect($headers[1])->toBe(['Member', 'Role', 'Email', 'Last activity', 'Status']);
    });

    it('takes the headers from columns', function () {
        $html = $this->render('<x-strux::member-list.table :columns="[\'Person\', \'Access\']" />');

        preg_match_all('/<th scope="col"[^>]*>([^<]+)<\/th>/', $html, $headers);

        expect($headers[1])->toBe(['Person', 'Access']);
    });
});

describe('member-list.table-row', function () {
    it('renders the cells in the table\'s column order', function () {
        $html = $this->render('<x-strux::member-list.table-row name="Dana Whitfield" role="Admin" email="dana@northwind.example" last-activity="Today" status="Active" status-variant="active" />');

        preg_match_all('/<td[^>]*>(.*?)<\/td>/s', $html, $cells);

        expect($cells[1])->toHaveCount(5)
            ->and($cells[1][0])->toContain('Dana Whitfield')->toContain('DW')
            ->and($cells[1][1])->toBe('Admin')
            ->and($cells[1][2])->toBe('dana@northwind.example')
            ->and($cells[1][3])->toBe('Today')
            ->and($cells[1][4])->toContain('Active')->toContain('bg-green-100');
    });

    it('shows an em dash for a missing role, email or last activity, and no status label', function () {
        $html = $this->render('<x-strux::member-list.table-row name="Owen Clarke" />');

        preg_match_all('/<td[^>]*>(.*?)<\/td>/s', $html, $cells);

        expect(array_slice($cells[1], 1, 3))->toBe(['—', '—', '—'])
            ->and(trim($cells[1][4]))->toBe('');
    });

    it('renders an inactive status by default and lets the status slot replace it', function () {
        expect($this->render('<x-strux::member-list.table-row name="A" status="Inactive" />'))
            ->toContain('Inactive')->not->toContain('bg-green-100')
            ->and($this->render(<<<'BLADE'
                <x-strux::member-list.table-row name="Mei Tanaka" status="Active">
                    <x-slot:status><span data-test="custom">Suspended</span></x-slot:status>
                </x-strux::member-list.table-row>
            BLADE))
            ->toContain('data-test="custom"')->not->toContain('Active');
    });

    it('draws a decorative round avatar from the image or the initials', function () {
        expect($this->render('<x-strux::member-list.table-row name="Dana Whitfield" avatar="/img/people/dana.jpg" />'))
            ->toMatch('/aria-hidden="true">\s*<img class="[^"]*\brounded-full\b[^"]*" src="\/img\/people\/dana\.jpg"/')
            ->and($this->render('<x-strux::member-list.table-row name="Dana Whitfield" initials="D" />'))
            ->toMatch('/>\s*D\s*</');
    });

    it('merges attributes onto the <tr>', function () {
        expect($this->render('<x-strux::member-list.table-row name="A" wire:key="row-1" />'))->toContain('<tr wire:key="row-1">');
    });
});

describe('member-list.page', function () {
    it('renders a card with an h1, a search landmark and the default search field', function () {
        $html = $this->render('<x-strux::member-list.page class="max-w-5xl"><div data-test="members"></div></x-strux::member-list.page>');

        expect($html)
            ->toMatch('/data-slot="card"[^>]*class="[^"]*\bmax-w-5xl\b/')
            ->toMatch('/<h1 data-slot="card-title"\s*>\s*Members\s*<\/h1>/')
            ->not->toContain('data-slot="card-description"')
            ->toContain('role="search"')
            ->toMatch('/<input\s+type="search"\s+name="search"/')
            ->toContain('placeholder="Search by name or email"')
            ->toContain('aria-label="Search by name or email"')
            ->toContain('data-test="members"');
    });

    it('takes the title, description and search field from props', function () {
        $html = $this->render('<x-strux::member-list.page title="Team" description="Who can change this workspace." search-name="q" search-placeholder="Find a person" />');

        expect($html)
            ->toMatch('/<h1[^>]*>\s*Team\s*<\/h1>/')
            ->toMatch('/data-slot="card-description"\s*>\s*Who can change this workspace\./')
            ->toContain('name="q"')
            ->toContain('placeholder="Find a person"')
            ->toContain('aria-label="Find a person"');
    });

    it('lets the search slot replace the default field, and renders actions and stats', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::member-list.page>
                <x-slot:search><input type="search" data-test="search" aria-label="Search"></x-slot:search>
                <x-slot:actions><button type="button" data-test="invite">Invite</button></x-slot:actions>
                <x-slot:stats><div data-test="stat"></div></x-slot:stats>
            </x-strux::member-list.page>
        BLADE);

        expect($html)
            ->toContain('data-test="search"')
            ->not->toContain('name="search"')
            ->toContain('data-test="invite"')
            ->toMatch('/<div class="grid[^"]*">\s*<div data-test="stat"><\/div>/');
    });
});

describe('member-list docblock examples', function () {
    it('renders the list examples', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::member-list title="Northwind">
                <x-strux::member-list.item name="Dana Whitfield" email="dana@northwind.example" avatar="/img/people/dana.jpg" meta="(you)">
                    <x-strux::member-list.role-select name="roles[dana]" value="Admin" />
                </x-strux::member-list.item>
                <x-strux::member-list.item name="Ravi Menon" email="ravi@northwind.example">
                    <x-strux::member-list.role-select name="roles[ravi]" value="Can view" />
                </x-strux::member-list.item>
            </x-strux::member-list>

            <x-strux::member-list title="Workspace Members" description="People who can open this workspace.">
                <x-slot:actions>
                    <x-strux::button text="Invite" size="sm" data-hs-overlay="#invite-members" />
                </x-slot:actions>
                <x-strux::member-list.item name="Mei Tanaka" email="mei@northwind.example" avatar="/img/people/mei.jpg" role="Can edit" />
                <x-strux::member-list.item name="Owen Clarke" email="owen@northwind.example" role="Can view" />
            </x-strux::member-list>
        BLADE);

        expect(substr_count($html, 'x-data="struxSelect"'))->toBe(2)
            ->and($html)->toContain('data-hs-overlay="#invite-members"')->toContain('Can edit');
    });

    it('renders the item, status and stat examples', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::member-list.item name="Mei Tanaka" email="mei@northwind.example">
                <x-strux::button text="Remove" variant="ghost" size="sm" wire:click="remove('mei')" />
            </x-strux::member-list.item>
            <x-strux::member-list.status variant="active">Active</x-strux::member-list.status>
            <x-strux::member-list.status>Inactive</x-strux::member-list.status>
            <x-strux::member-list.stat count="1" label="Admins">
                <x-slot:avatars>
                    <x-strux::avatar shape="circle" src="/img/people/dana.jpg" alt="Dana Whitfield" size="xs" />
                </x-slot:avatars>
            </x-strux::member-list.stat>
            <x-strux::member-list.stat count="5" label="Limited Access" tooltip="Limited access members only see the projects shared with them.">
                <x-slot:avatars>
                    <x-strux::avatar shape="circle" src="/img/people/ravi.jpg" alt="Ravi Menon" size="xs" />
                    <x-strux::avatar shape="circle" initials="MT" size="xs" />
                    <x-strux::avatar shape="circle" initials="+3" size="xs" />
                </x-slot:avatars>
            </x-strux::member-list.stat>
            <x-strux::member-list.stat count="0" label="Pending Invites" />
        BLADE);

        expect($html)->toContain('wire:click="remove(\'mei\')"')->toContain('+3')->toContain('Pending Invites');
    });

    it('renders the role-select examples', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::member-list.role-select
                name="roles[ravi]"
                value="Can view"
                :options="['Can view', 'Can edit', 'Admin', 'Remove']"
                viewport="#invite-members-body"
            />
            <x-strux::member-list.role-select
                name="role"
                wire:model.live="roles.{{ $member->id }}"
                :options="['viewer' => 'Can view', 'editor' => 'Can edit', 'admin' => 'Admin']"
                :value="$member->role"
            />
        BLADE, ['member' => (object) ['id' => 4, 'role' => 'admin']]);

        expect($html)
            ->toContain('<option value="Remove" >Remove</option>')
            ->toContain('wire:model.live="roles.4"')
            ->toContain('<option value="admin" selected>Admin</option>');
    });

    it('renders the table and page examples', function () {
        $html = $this->render(<<<'BLADE'
            <x-strux::member-list.page description="People in this workspace and what they can change.">
                <x-slot:actions>
                    <x-strux::button text="Export CSV" variant="secondary-outline" size="sm" prefixIcon="phosphor-download-simple" />
                    <x-strux::button text="Invite" size="sm" data-hs-overlay="#invite-members" />
                </x-slot:actions>

                <x-slot:stats>
                    <x-strux::member-list.stat count="1" label="Admins" />
                    <x-strux::member-list.stat count="5" label="Members" />
                    <x-strux::member-list.stat count="2" label="Limited Access" tooltip="Limited access members only see the projects shared with them." />
                    <x-strux::member-list.stat count="0" label="Pending Invites" />
                </x-slot:stats>

                <x-strux::member-list.table aria-label="Workspace members">
                    <x-strux::member-list.table-row name="Dana Whitfield" avatar="/img/people/dana.jpg" role="Admin" email="dana@northwind.example" last-activity="Today" status="Active" status-variant="active" />
                    <x-strux::member-list.table-row name="Ravi Menon" role="Can view" email="ravi@northwind.example" last-activity="2 days ago" status="Inactive" />
                    <x-strux::member-list.table-row name="Mei Tanaka" role="Can edit" email="mei@northwind.example" last-activity="2026-10-14">
                        <x-slot:status>
                            <x-strux::badge variant="plain" tone="warning" dot>Suspended</x-strux::badge>
                        </x-slot:status>
                    </x-strux::member-list.table-row>
                </x-strux::member-list.table>
            </x-strux::member-list.page>

            <x-strux::member-list.page>
                <x-slot:search>
                    <x-strux::input name="query" type="search" icon="phosphor-magnifying-glass" placeholder="Search by name or email" aria-label="Search by name or email" wire:model.live.debounce.300ms="query" />
                </x-slot:search>
                <x-strux::member-list.table :columns="['Person', 'Access', 'Email', 'Last Seen', 'State']" />
            </x-strux::member-list.page>
        BLADE);

        expect(substr_count($html, '<tr'))->toBe(5)
            ->and(preg_match_all('/data-slot="card"\s+data-size="sm"/', $html))->toBe(4)
            ->and($html)->toContain('Suspended')->toContain('wire:model.live.debounce.300ms="query"')->toContain('Last Seen');
    });
});
