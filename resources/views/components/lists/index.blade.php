{{--
    <x-strux::lists> — Checked list (each item gets a leading check icon).

    Slot
        Pass <x-strux::lists.item> children for the ergonomic path. Raw <li> markup
        also works — the wrapper is just a styled <ul> — but you'll need to
        replicate the row layout and check icon yourself.

    Subcomponents
        <x-strux::lists.item> — single row with a leading phosphor-check icon.

    Notes
        Semantic-tokens only. The check icon defaults to text-success-primary
        if that token exists in the theme; otherwise it falls back to
        text-primary via the override on the icon's class slot.

    Examples
        <x-strux::lists>
            <x-strux::lists.item>Sync people from Okta and Workday</x-strux::lists.item>
            <x-strux::lists.item>Review who can reach each app, every quarter</x-strux::lists.item>
            <x-strux::lists.item>Invite your team</x-strux::lists.item>
        </x-strux::lists>

        <x-strux::lists class="text-sm">
            <x-strux::lists.item>Export the audit log as CSV</x-strux::lists.item>
        </x-strux::lists>
--}}

<ul {{ $attributes->class(['space-y-1 text-base text-foreground']) }}>
    {{ $slot }}
</ul>
