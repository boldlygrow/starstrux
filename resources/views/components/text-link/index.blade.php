{{--
    <x-strux::text-link> — Brand-colored inline hyperlink with hover/focus states.

    Inline cousin of <x-strux::card.link>. Use this for prose-embedded links;
    use <x-strux::card.link> for the "view more" CTA inside <x-strux::card>.

    Props
        href        string              required
        external    bool                false   opens in a new tab + adds
                                                rel="noopener noreferrer"
        showIcon    bool                false   appends a small trailing icon

    Notes
        Inside a paragraph, list item, table cell or caption the link is
        underlined at rest (components/text-link.css): accent alone isn't
        3:1 against the text around it (WCAG 1.4.1). On its own it isn't.

        $attributes merges onto the <a> so wire:click, x-on:*, id, aria-*,
        and additional classes flow through. The class string is
        display-utility-free until showIcon flips it to inline-flex, so
        the link sits naturally inside flowing prose by default.

        IMPORTANT: this file intentionally has no blank line before <a>,
        and the trailing @php @endphp is a sink for the editor's
        auto-inserted final newline (PHP consumes one newline immediately
        after a closing ?> tag). Both whitespace sources would otherwise
        render as text nodes — a stray space in prose, and an extra child
        in flex/grid containers. Don't remove the @php @endphp.

    Examples
        <x-strux::text-link href="/docs">Read the docs</x-strux::text-link>
        <x-strux::text-link href="https://laravel.com" external>Laravel</x-strux::text-link>
        <x-strux::text-link href="/users" showIcon>View all users</x-strux::text-link>
--}}
@props([
    'href',
    'external' => false,
])
<a href="{{ $href }}" data-slot="text-link" @if ($external) target="_blank" rel="noopener noreferrer" @endif {{ $attributes->class(['inline text-primary decoration-1 underline-offset-3 hover:text-primary-hover hover:underline hover:decoration-dashed focus:underline focus:outline-hidden focus:text-primary-focus disabled:opacity-50 disabled:pointer-events-none']) }}>{{ $slot }}</a>@php @endphp
