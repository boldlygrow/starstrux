{{--
    <x-strux::card-clipboard> — A prompt to copy, as a card that opens: its
    title, and on a click the text with a copy button, on code-block's
    surface. For one-click prompts (an AI tab's common workflows) and other
    text a person copies into another tool. A stack fits many: each shows
    only its title until opened.

    Props
        title      string — what the text is for                            required
        icon       icon name — before the title                              null
        open       bool — open when the page loads                           false
        group      string — cards with the same group open one at a time     null
        copyLabel  string — the copy button's name                          'Copy prompt: {title}'

    Slots
        default    the text to copy, as plain text (line breaks kept)

    Notes
        A native <details> and <summary>: a click, Enter or Space on the
        title opens and closes it, and screen readers announce it expanded
        or collapsed, with no script. `group` sets the `name` attribute, so
        opening one closes the rest. Title and text wrap; nothing is cut
        off.

        The copy button is code-block's (codeBlockCopy, registered by
        <x-strux::code-block.script>, which the app layout loads): the
        Clipboard API, with a fallback, under the strict CSP. On a copy its
        icon turns to a check and "Copied" shows beside the title for three
        seconds. It copies the text exactly as shown.

    Example
        <div class="flex flex-col gap-2">
            <x-strux::card-clipboard title="Summarize This Workspace" group="prompts">Summarize the Nordhavn Shipping workspace: its health, the deployments of the last seven days and anything that needs attention.</x-strux::card-clipboard>
            <x-strux::card-clipboard title="Explain Last Night's Failures" group="prompts">List the jobs that failed since 18:00 UTC yesterday and explain the likely cause of each.</x-strux::card-clipboard>
        </div>
--}}
@props([
    'title',
    'icon' => null,
    'open' => false,
    'group' => null,
    'copyLabel' => null,
])

<details
    x-data="codeBlockCopy"
    @if ($open) open @endif
    @if (filled($group)) name="{{ $group }}" @endif
    {{ $attributes->class(['group/clip bg-card text-default shadow-2xs rounded-md border border-card-line']) }}
>
    <summary class="hover:bg-muted flex cursor-pointer list-none items-start gap-2 rounded-md px-3 py-2.5 text-sm font-medium transition-colors duration-120 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control [&::-webkit-details-marker]:hidden">
        @if (filled($icon))
            <x-icon :name="$icon" class="text-icon-subtle mt-0.5 size-4 shrink-0" aria-hidden="true" />
        @endif
        <span class="min-w-0 flex-1">{{ $title }}</span>
        <span x-show="copied" x-cloak class="text-success shrink-0 text-xs font-medium">Copied</span>
        <x-icon name="phosphor-caret-down" class="text-icon-subtle mt-0.5 size-4 shrink-0 transition-transform duration-120 group-open/clip:rotate-180" aria-hidden="true" />
    </summary>
    <div class="border-card-line relative border-t px-3 pt-2.5 pb-3">
        <p x-ref="body" class="pe-9 font-mono text-xs leading-relaxed whitespace-pre-line wrap-anywhere">{{ trim($slot) }}</p>
        <x-strux::button size="sm" variant="secondary" class="btn-icon-only absolute end-1.5 top-1.5" :aria-label="$copyLabel ?? 'Copy prompt: ' . $title" x-on:click="copy()">
            <x-icon class="size-4" name="phosphor-copy" x-show="!copied" />
            <x-icon class="text-success size-4" name="phosphor-check" x-show="copied" x-cloak />
        </x-strux::button>
    </div>
</details>

{{-- codeBlockCopy is registered by code-block.script, which <x-strux::layouts.app> always loads; other layouts get it
     from here, once --}}
@once
    <x-strux::code-block.script />
@endonce
