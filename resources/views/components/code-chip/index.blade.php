{{--
    <x-strux::code-chip> — An ID (or any short value) in an inline code box with
    a copy button: the record IDs in a page header's meta row, an API key's
    prefix, a vendor's ID.

    Props
        value    string — the text shown and copied                        required
        label    string — what it is, for the button's name ("Copy ID")    'ID'
        prefix   string|null — the column the value comes from (`id`,      null
                 `handle`, `vendor_id`), in a segment of its own before
                 the value, like the first button of a button group

    Notes
        The same height and padding as a <x-strux::badge> (py-1 px-2.5, 12px
        mono, a 1px border: 28px), so chips and badges line up in a row.
        The copy button flips to a check for two seconds, and a polite live
        region says "Copied". Copying runs in the `copyText` Alpine component
        (<x-strux::code-chip.script>, loaded by <x-strux::layouts.app> and once
        here), so it works under the strict CSP.

        With a prefix, the chip is two segments in one border: the column in
        the subtle grey on the card's surface, then the value and its copy
        button on the muted one. The prefix is never copied.

        A value too long for its space truncates with an ellipsis and shows
        in full on hover; the copy button still copies all of it.

    Examples
        <x-strux::code-chip :value="$group->id" prefix="id" />
        <x-strux::code-chip :value="$group->vendor_id" prefix="vendor_id" label="Okta ID" />
--}}
@props([
    'value',
    'label' => 'ID',
    'prefix' => null,
])

<span
    x-data="copyText"
    data-copy-text="{{ $value }}"
    {{ $attributes->class(['inline-flex max-w-full min-w-0 items-stretch overflow-hidden rounded-md border border-border align-middle font-mono text-xs dark:border-line-2']) }}
>
    @if (filled($prefix))
        <span data-slot="code-chip-prefix" class="text-subtle bg-card flex shrink-0 items-center border-e border-border px-2 dark:border-line-2">{{ $prefix }}</span>
    @endif
    <span class="bg-muted flex min-w-0 items-center gap-x-1.5 py-1 ps-2.5 pe-1.5">
        <code class="truncate text-foreground" title="{{ $value }}">{{ $value }}</code>
        <button
            type="button"
            class="text-icon-subtle hover:text-default inline-flex size-4.5 shrink-0 items-center justify-center rounded-sm focus-visible:outline-2 focus-visible:outline-control"
            aria-label="Copy {{ $label }}"
            title="Copy {{ $label }}"
            x-on:click="copy()"
        >
            <x-icon name="phosphor-copy" class="size-3.5" aria-hidden="true" x-show="!copied" />
            <x-icon name="phosphor-check" class="size-3.5 text-emerald-600 dark:text-emerald-400" aria-hidden="true" x-show="copied" x-cloak />
        </button>
    </span>
    <span class="sr-only" role="status" aria-live="polite"><span x-show="copied" x-cloak>Copied</span></span>
</span>

@once
    <x-strux::code-chip.script />
@endonce
