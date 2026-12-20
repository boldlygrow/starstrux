{{--
    <x-strux::profile-pane.row> — One detail in a profile-pane section: an
    icon and label on the left, the value beside them. A one-pair <dl>, so
    each label stays tied to its value.

    Props
        label    string — what the value is ("Email"); add a trailing     required
                 colon yourself if you want one
        icon     string|null — Phosphor icon before the label            null
        value    string|null — the value as text; the slot wins          null

    Slots
        default  the value with markup (a link, badges, an avatar);       optional
                 takes the place of `value`

    Notes
        Labels sit in a fixed 7rem column, so values line up from row to
        row. Long values wrap rather than overflow. The icon is decorative
        (`aria-hidden`); the label carries the meaning.

    Examples
        <x-strux::profile-pane.row icon="phosphor-envelope-simple" label="Email" value="dana.ruiz@northwind.example" />

        // A link as the value
        <x-strux::profile-pane.row icon="phosphor-globe" label="Website">
            <x-strux::text-link href="https://northwind.example" external>northwind.example</x-strux::text-link>
        </x-strux::profile-pane.row>

        // Badges as the value
        <x-strux::profile-pane.row icon="phosphor-tag" label="Tags">
            <x-strux::badge size="sm">Enterprise</x-strux::badge>
            <x-strux::badge size="sm" tone="info">Beta Program</x-strux::badge>
        </x-strux::profile-pane.row>
--}}
@props([
    'label',
    'icon' => null,
    'value' => null,
])

<dl data-slot="profile-pane-row" {{ $attributes->class(['flex items-start gap-3 py-1 text-sm']) }}>
    <dt class="flex w-28 shrink-0 items-center gap-2 font-normal text-subtle">
        @if (filled($icon))
            <x-icon :name="$icon" class="size-4 shrink-0 text-icon-subtle" aria-hidden="true" />
        @endif
        <span class="min-w-0">{{ $label }}</span>
    </dt>
    <dd class="flex min-w-0 grow flex-wrap items-center gap-1.5 font-medium [overflow-wrap:anywhere]">
        @if ($slot->isNotEmpty())
            {{ $slot }}
        @else
            {{ $value }}
        @endif
    </dd>
</dl>
