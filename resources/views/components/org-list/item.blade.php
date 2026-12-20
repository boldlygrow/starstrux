{{--
    <x-strux::org-list.item> — One organization in an <x-strux::org-list>:
    its logo, its name (a link when `href` is set), a line about the
    membership, and an action at the end.

    The action is a Leave button that opens a confirmation dialog, or
    whatever the `actions` slot holds.

    Props
        name          string — the organization's name                        required
        href          string — the organization's page; without it the        null
                      name is plain text
        logoSrc       string — logo image URL, used when there's no logo      null
                      slot
        logoAlt       string — alt text for logoSrc ('' marks it decorative,  ''
                      right when the name sits beside it)
        initials      string — letters shown when there's no logo at all     null
        leaveModal    string — id of a confirmation dialog, e.g.              null
                      'leave-organization' (a leading '#' is fine). With no
                      `actions` slot, adds a Leave button that opens it
                      (data-strux-open)
        leaveLabel    string — the Leave button's text                       'Leave'

    Slots
        default       the membership line under the name, e.g. "Owner ·
                      4 projects"
        logo          a logo replacing logoSrc and initials (an inline <svg>
                      or <img>); drawn in a 32px box that sizes its direct
                      <svg> or <img> child, hidden from screen readers
        actions       controls at the row's end, replacing the Leave button

    Notes
        The logo comes from the `logo` slot, then logoSrc, then initials
        (an <x-strux::avatar>, hidden from screen readers since the name
        follows it).

        The Leave button is <x-strux::button variant="danger-outline"
        size="sm">: a record action that shouldn't shout. Its accessible
        name adds the organization ("Leave Northwind") and it says it opens
        a dialog (aria-haspopup="dialog"). It only opens `leaveModal`; put
        the confirm button inside that dialog.

    Examples
        <x-strux::org-list.item name="Northwind" href="/orgs/northwind" leave-modal="leave-organization">
            <x-slot:logo><svg viewBox="0 0 32 32">...</svg></x-slot:logo>
            Owner · 4 projects
        </x-strux::org-list.item>

        <x-strux::org-list.item name="Globex" href="/orgs/globex" logo-src="/img/orgs/globex.svg" leave-modal="leave-organization">
            Member · 1 project
        </x-strux::org-list.item>

        // No link, an initials mark and a custom action
        <x-strux::org-list.item name="Acme Corp" initials="AC">
            Admin · 12 projects
            <x-slot:actions>
                <x-strux::button text="Manage" variant="secondary-outline" size="sm" as="a" href="/orgs/acme/settings" />
            </x-slot:actions>
        </x-strux::org-list.item>
--}}
@props([
    'name',
    'href' => null,
    'logoSrc' => null,
    'logoAlt' => '',
    'initials' => null,
    'leaveModal' => null,
    'leaveLabel' => 'Leave',
])

<li {{ $attributes->class(['flex items-center gap-x-3 px-4 py-3']) }}>
    @isset($logo)
        <span class="flex size-8 shrink-0 items-center justify-center [&>img]:size-8 [&>svg]:size-8" aria-hidden="true">{{ $logo }}</span>
    @elseif (filled($logoSrc))
        <img src="{{ $logoSrc }}" alt="{{ $logoAlt }}" class="size-8 shrink-0 rounded-md object-contain" />
    @elseif (filled($initials))
        <x-strux::avatar :initials="$initials" size="sm" aria-hidden="true" />
    @endisset

    <div class="min-w-0 flex-1">
        <p class="truncate text-sm font-medium text-default">
            @if (filled($href))
                <a href="{{ $href }}" class="rounded-sm text-primary underline-offset-3 hover:text-primary-hover hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control">{{ $name }}</a>
            @else
                {{ $name }}
            @endif
        </p>
        @if ($slot->isNotEmpty())
            <p class="text-sm font-normal text-subtle">{{ $slot }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="flex shrink-0 items-center gap-2">
            {{ $actions }}
        </div>
    @elseif (filled($leaveModal))
        <x-strux::button
            size="sm"
            variant="danger-outline"
            :text="$leaveLabel"
            :data-strux-open="ltrim($leaveModal, '#')"
            aria-haspopup="dialog"
            :aria-label="$leaveLabel . ' ' . $name"
            class="shrink-0"
        />
    @endisset
</li>
