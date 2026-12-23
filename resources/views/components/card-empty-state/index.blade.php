{{--
    <x-strux::card-empty-state> — Centered empty state for "no data yet" panels.

    Renders inside a card body (or as the entire card body), centering an
    icon + title + description + optional action. Pure utility classes — no
    component CSS file needed.

    Props
        icon           icon name (Phosphor)                                'phosphor-folder-open'
        title          string — heading text                               null
        description    string — supporting text                            null
        as             'h2' … 'h6' | 'p': the title's element              'h2'
                       (or the level of the <x-strux::page-body level="…">
                       around it, like a card title)

    Slots
        default        Falls through to description when present.
        action         Trailing action area — e.g. one or two <x-strux::button>s.

    Notes
        - When `title` is null and the default slot is filled, the slot
          replaces the entire body — useful for fully custom empty states
          while keeping the centered layout shell.
        - Use inside <x-strux::card><x-strux::card.body flush>…</x-strux::card.body>… or
          stand-alone within any container.
        - Caller can pass class/wire:*/x-data via attributes — merged on root.
        - Heading level: the title is a card-level heading, an `h2` by
          default, because an empty state usually fills a page section or an
          untitled card under the page header's `h1`. Inside a card that has
          its own <x-strux::card.title>, pass `as="h3"` so it sits under that
          title. Before 2026-11 it was always an `h3`, which skipped a level
          under the page header (axe `heading-order`).

    Examples
        <x-strux::card-empty-state
            title="No Workspaces Yet"
            description="Workspaces appear here once a customer redeems a trial link." />

        <x-strux::card-empty-state
            icon="phosphor-users"
            title="No Members Yet"
            description="Invite the people who run Redshirt Systems, and they'll show here.">
            <x-slot:action>
                <x-strux::button text="Invite Member" prefixIcon="phosphor-plus" />
            </x-slot:action>
        </x-strux::card-empty-state>

        <x-strux::card>
            <x-strux::card-empty-state
                icon="phosphor-database"
                title="Nothing Synced Yet"
                description="Connect Okta or Workday, and its people appear after the first sync." />
        </x-strux::card>
--}}
@aware(['level' => null])
@props([
    'level' => null,
    'icon' => 'phosphor-folder-open',
    'title' => null,
    'description' => null,
    'as' => null,
])

@php
    $level = filter_var($level, FILTER_VALIDATE_INT, ['options' => ['min_range' => 2, 'max_range' => 6]]);
    $tag = in_array($as, ['h2', 'h3', 'h4', 'h5', 'h6', 'p'], true) ? $as : 'h' . ($level ?: 2);
@endphp

<!-- Card Empty State -->
<div {{ $attributes->class([
    'flex flex-col items-center justify-center text-center px-6 py-10',
]) }}>
    @if (filled($icon))
        <span
            class="inline-flex items-center justify-center size-12 rounded-full bg-muted text-muted-foreground"
            aria-hidden="true"
        >
            <x-icon :name="$icon" class="size-6" />
        </span>
    @endif

    @if (filled($title))
        <{{ $tag }} class="mt-4 text-lg font-bold leading-snug text-foreground">{{ $title }}</{{ $tag }}>
    @endif

    @if (filled($description))
        <p class="mt-1 max-w-sm text-sm text-muted-foreground">{{ $description }}</p>
    @endif

    @if (! filled($title) && ! filled($description) && trim($slot) !== '')
        <div class="mt-4 max-w-sm text-sm text-muted-foreground">
            {{ $slot }}
        </div>
    @endif

    @isset($action)
        <div class="mt-6 flex items-center justify-center gap-x-2">
            {{ $action }}
        </div>
    @endisset
</div>
<!-- End Card Empty State -->
