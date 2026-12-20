{{--
    <x-strux::dropdown.command> — A CLI command in an <x-strux::dropdown> menu,
    written out the way it's typed (with the flags for the record the page is
    about), then two bordered icon buttons, the secondary button's look: Docs
    opens the command's page in the docs, and the terminal button copies the
    whole command to paste into a shell.

    Props
        command  string — the whole command, e.g.                          required
                 "redshirt workspaces:describe --id=rswks_01…"
        docs     string|null — the command's docs page (new tab)           null
        name     string|null — what the buttons say they're for, e.g.      null
                 "redshirt workspaces:describe" (defaults to `command`)

    Notes
        The row isn't a link itself: its two buttons are the menu items. Copy
        runs in the `copyText` Alpine component (<x-strux::code-chip.script>,
        which <x-strux::layouts.app> loads), so it works under the strict CSP;
        the button flips to a check for two seconds and a polite live region
        says "Copied". Choosing an item closes the menu, so give the
        dropdown autoClose="outside" to keep the check in view.
        Long IDs wrap rather than widen the menu past the screen; give the
        dropdown a menuClass width such as "min-w-96".

    Example
        <x-strux::dropdown trigger-label="CLI" prefix-icon="phosphor-terminal" align="end" auto-close="outside" menu-class="min-w-96">
            <x-strux::dropdown.command
                command="redshirt workspaces:describe --id=rswks_01hq8xyz"
                docs="https://docs.example.com/cli/workspaces/describe"
            />
        </x-strux::dropdown>
--}}
@props([
    'command',
    'docs' => null,
    'name' => null,
])

@php
    $name ??= $command;
@endphp

<div
    x-data="copyText"
    data-copy-text="{{ $command }}"
    {{ $attributes->class(['hover:bg-dropdown-item-hover flex items-center gap-x-2 rounded-lg py-1 ps-3 pe-1']) }}
>
    <code class="text-dropdown-item-foreground min-w-0 flex-1 font-mono text-xs [overflow-wrap:anywhere]">{{ $command }}</code>
    @if (filled($docs))
        <a
            role="menuitem"
            tabindex="-1"
            href="{{ $docs }}"
            target="_blank"
            rel="noopener noreferrer"
            class="btn btn-secondary btn-sm btn-icon-only"
            aria-label="Docs for {{ $name }}"
            title="View Docs"
        >
            <x-icon name="phosphor-book-open-text" class="size-4" aria-hidden="true" />
        </a>
    @endif
    <button
        type="button"
        role="menuitem"
        tabindex="-1"
        class="btn btn-secondary btn-sm btn-icon-only"
        aria-label="Copy {{ $name }}"
        title="Copy Command"
        x-on:click="copy()"
    >
        <x-icon name="phosphor-terminal-window" class="size-4" aria-hidden="true" x-show="!copied" />
        <x-icon name="phosphor-check" class="size-4 text-emerald-600 dark:text-emerald-400" aria-hidden="true" x-show="copied" x-cloak />
    </button>
    <span class="sr-only" role="status" aria-live="polite"><span x-show="copied" x-cloak>Copied</span></span>
</div>
