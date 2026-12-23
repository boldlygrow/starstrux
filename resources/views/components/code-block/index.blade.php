{{--
    <x-strux::code-block> — Monospace code block with copy-to-clipboard.

    Used for CLI install snippets, API examples, configuration samples. A primary
    copy button sits in the top-right corner and flips to a filled emerald check
    for three seconds on click.

    Props
        code        string — the code to display    required

    Notes
        v1 ships without syntax highlighting. If we need it later, add a
        Highlight.js pass in the component or pre-render server-side.

        Copy behavior is Alpine-driven. The `<pre>`
        preserves whitespace verbatim, so callers should provide already-
        formatted code (line breaks, indentation) without HTML escaping.

        The `<pre>` is focusable (tabindex="0") so keyboard users can scroll a
        long line sideways (WCAG scrollable-region-focusable). To wrap instead,
        pass `[&_pre]:whitespace-pre-wrap [&_pre]:wrap-anywhere` on the block.

    Examples
        // String prop form (preferred when the snippet comes from PHP):
        <x-strux::code-block :code="$installScript" />

        // Slot form (use when the snippet is literal markup):
        <x-strux::code-block>brew tap redshirt/tap
brew install redshirt-agent</x-strux::code-block>
--}}
@props([
    'code' => null,
])

@php
    $body = $code ?? trim($slot);
@endphp

<div x-data="codeBlockCopy" {{ $attributes->class(['bg-card shadow-2xs relative overflow-hidden rounded-lg border']) }}>
    <x-strux::button class="btn-icon-only absolute right-1.5 top-1.5 z-10" aria-label="Copy code" variant="secondary" size="sm" x-on:click="copy()">
        <x-icon class="size-4" name="phosphor-copy" x-show="!copied" />
        <x-icon class="size-4" name="phosphor-copy-fill" x-show="copied" x-cloak />
    </x-strux::button>
    <pre tabindex="0" class="text-foreground overflow-x-auto my-1 py-2.5 pl-4 pr-10 font-mono text-sm leading-tight focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" x-ref="body"><code>{{ trim($body) }}</code></pre>
</div>

{{-- x-data registered as a CSP-safe Alpine.data component (codeBlockCopy) — apps
     run under strict CSP (livewire.csp_safe=true) where @alpinejs/csp can't
     parse the copy() method in an x-data attribute. The registration lives in
     code-block.script, which <x-strux::layouts.app> always loads: a script inside
     this component never runs when the first code block on a page arrives in a
     Livewire update. Other layouts get it from here, once. --}}
@once
    <x-strux::code-block.script />
@endonce
